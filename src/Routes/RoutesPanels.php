<?php

namespace Klxm\FluidPlus\Routes;

use DateTimeImmutable;
use InvalidArgumentException;
use Klxm\Fluid\ApiError;
use Klxm\Fluid\Editing;
use Klxm\Fluid\Extension\AsFluidApi;
use Klxm\Routes\Advice;
use Klxm\Routes\Shortlinks;
use Klxm\Routes\Sso;
use Klxm\Routes\Website;
use Redaxo\Core\Content\Article;
use Redaxo\Core\ExtensionPoint\AsExtension;
use Redaxo\Core\ExtensionPoint\ExtensionPoint;
use Redaxo\Core\Http\Request;
use Redaxo\Core\Language\Language;
use Redaxo\Core\Security\User;
use Redaxo\Core\Translation\I18n;

use function class_exists;
use function count;
use function ltrim;
use function preg_match;
use function Redaxo\Core\View\escape;

use const PHP_URL_PATH;

/**
 * klxm/routes in the editor (optional): „SEO & KI“, shortlinks in the page settings and switching the domain.
 *
 * @internal
 */
final class RoutesPanels
{
    public static function on(): bool
    {
        return class_exists(Website::class);
    }

    #[AsExtension('FLUID_EDITOR_CONFIG')]
    public static function config(ExtensionPoint $ep): array
    {
        $config = (array) $ep->subject;
        $user = $ep->getParam('user');
        if (!self::on() || Editing::isGuest() || !$user instanceof User) {
            return $config;
        }
        $config['seo'] = true;
        $path = (string) parse_url((string) Request::server('REQUEST_URI', 'string', '/'), PHP_URL_PATH);
        $domains = [];
        foreach (Sso::enabled() ? Sso::domains($user) : [] as $d) {
            if (!$d['current']) {
                $names = array_map(static fn (int $id): string => Language::get($id)->name ?? '', $d['languages']);
                $domains[] = ['label' => implode(', ', array_filter($names)) ?: $d['host'], 'host' => $d['host'], 'url' => Sso::switchUrl($d['host'], $path), 'loggedIn' => $d['loggedIn']];
            }
        }
        $config['domains'] = [] !== $domains ? $domains : null;

        return $config;
    }

    #[AsExtension('FLUID_PAGE_SETTINGS')]
    public static function pageSettings(ExtensionPoint $ep): string
    {
        $article = $ep->getParam('article');
        $user = $ep->getParam('user');

        return (string) $ep->subject . (self::on() && $article instanceof Article && self::mayShortlink($user) ? self::shortlinkField($article) : '');
    }

    #[AsFluidApi('seo_advice')]
    public static function apiAdvice(Article $article, User $user): array
    {
        self::requireRoutes();

        return ['html' => self::advice($article, Request::post('mode', 'string', 'page'))];
    }

    #[AsFluidApi('shortlink_add')]
    public static function apiShortlinkAdd(Article $article, User $user): array
    {
        return self::guardedShortlink($article, $user, 'shortlink_add');
    }

    #[AsFluidApi('shortlink_delete')]
    public static function apiShortlinkDelete(Article $article, User $user): array
    {
        return self::guardedShortlink($article, $user, 'shortlink_delete');
    }

    private static function guardedShortlink(Article $article, User $user, string $action): array
    {
        self::requireRoutes();
        if (!self::mayShortlink($user)) {
            throw new ApiError(I18n::rawMsg('fluid_error_no_permission'), 403);
        }

        return self::shortlinkAction($article, $action);
    }

    private static function mayShortlink(mixed $user): bool
    {
        return $user instanceof User && ($user->admin || $user->hasPerm('routes[redirects]'));
    }

    private static function requireRoutes(): void
    {
        if (!self::on()) {
            throw new ApiError(I18n::rawMsg('fluid_error_no_permission'), 403);
        }
    }

    // ------------------------------------------------------------------ Shortlinks

    private static function shortlinkField(Article $article, bool $open = false): string
    {
        $items = '';
        foreach (Shortlinks::forTarget(self::shortlinkTarget($article)) as $link) {
            $url = Website::absolute($link->path);
            $meta = I18n::msg('fluid_shortlink_hits', $link->hits)
                . (null !== $link->expires ? ' · ' . I18n::msg($link->isExpired() ? 'fluid_shortlink_expired' : 'fluid_shortlink_until', $link->expires->format('d.m.Y')) : '');
            $items .= '<li class="shortlinks__item' . ($link->isExpired() ? ' is-expired' : '') . '"><span><code>' . escape($url) . '</code><small>' . $meta . '</small></span>'
                . '<button type="button" class="btn btn--icon" data-copy="' . escape($url) . '" aria-label="' . I18n::msg('fluid_shortlink_copy') . '" title="' . I18n::msg('fluid_shortlink_copy') . '">⧉</button>'
                . '<button type="button" class="btn btn--icon" data-shortlink-delete="' . $link->id . '" data-shortlink-source="' . escape($link->path) . '" aria-label="' . I18n::msg('fluid_shortlink_delete') . '" title="' . I18n::msg('fluid_shortlink_delete') . '">✕</button></li>';
        }

        return '<details class="blocks-form__sec shortlinks" data-shortlinks' . ($open || '' !== $items ? ' open' : '') . '><summary>' . I18n::msg('fluid_shortlinks') . '</summary><div class="blocks-form__sec-body">'
            . ('' !== $items ? '<ul class="shortlinks__list" role="list">' . $items . '</ul>' : '')
            . '<div class="shortlinks__add"><span class="blocks-slug__base">' . '/' . '</span>'
            . '<input class="form-control" type="text" data-shortlink-path maxlength="60" spellcheck="false" placeholder="' . I18n::msg('fluid_shortlink_placeholder') . '" aria-label="' . I18n::msg('fluid_shortlink_path') . '">'
            . '<input class="form-control" type="date" data-shortlink-expires aria-label="' . I18n::msg('fluid_shortlink_expires') . '" title="' . I18n::msg('fluid_shortlink_expires') . '">'
            . '<button type="button" class="btn" data-shortlink-add>' . I18n::msg('fluid_shortlink_add') . '</button></div>'
            . '<p class="help-block">' . I18n::msg('fluid_shortlink_help') . '</p></div></details>';
    }

    /** @return array{html: string, message: string, copy?: string, wish?: string} */
    private static function shortlinkAction(Article $article, string $action): array
    {
        $target = self::shortlinkTarget($article);
        if ('shortlink_delete' === $action) {
            $path = Request::post('path', 'string', '');
            $id = '' !== $path ? Shortlinks::find($path, $target)?->id ?? 0 : Request::post('id', 'int', 0);
            Shortlinks::delete($id, $target);

            return ['html' => self::shortlinkField($article, true), 'message' => I18n::rawMsg('fluid_shortlink_deleted')];
        }
        $expires = Request::post('expires', 'string', '');
        $date = 1 === preg_match('~^\d{4}-\d{2}-\d{2}$~', $expires) ? new DateTimeImmutable($expires) : null;
        if (null !== $date && $date < new DateTimeImmutable('today')) {
            throw new ApiError(I18n::rawMsg('fluid_shortlink_past'));
        }
        $wish = trim(Request::post('path', 'string', ''), "/ \t");
        try {
            $link = Shortlinks::create('' === $wish ? '' : $wish, $target, $date);
        } catch (InvalidArgumentException $e) {
            throw new ApiError(I18n::rawMsg('fluid_shortlink_taken', $e->getMessage()));
        }

        $url = Website::absolute($link->path);

        // repeating the action gives the same shortlink (fluid_demo)
        $wish = ltrim($link->path, '/');

        return ['html' => self::shortlinkField($article, true), 'message' => I18n::rawMsg('fluid_shortlink_created', $url), 'copy' => $url, 'wish' => $wish];
    }

    private static function shortlinkTarget(Article $article): string
    {
        return 'redaxo://' . $article->id . '@' . $article->languageId;
    }

    // ------------------------------------------------------------------ „SEO & KI“

    private static function advice(Article $article, string $mode): string
    {
        return 'site' === $mode ? self::adviceSite($article) : self::advicePage($article);
    }

    private static function advicePage(Article $article): string
    {
        $a = Advice::page($article);
        $count = static fn (string $level): int => count(array_filter($a['hints'], static fn (array $x): bool => $x['level'] === $level));
        $todo = $count('todo');
        $tip = $count('tip');
        // head: score with bar and a short summary; hints grouped and collapsible (open: what is still to do)
        $h = self::score($a['score'])
            . '<p class="advice__summary">' . (0 === $todo + $tip ? I18n::msg('fluid_seo_summary_none') : I18n::msg('fluid_seo_summary', $todo, $tip)) . '</p>'
            . '<p class="site-intro">' . I18n::msg('fluid_seo_intro') . '</p>';
        $groups = ['todo' => I18n::msg('fluid_seo_todo'), 'tip' => I18n::msg('fluid_seo_tips'), 'ok' => I18n::msg('fluid_seo_ok')];
        foreach ($groups as $level => $label) {
            $items = array_values(array_filter($a['hints'], static fn (array $x): bool => $x['level'] === $level));
            if ([] === $items) {
                continue;
            }
            $list = '<ul class="advice" role="list">';
            foreach ($items as $x) {
                $list .= '<li class="advice__item is-' . $level . '"><b>' . escape($x['topic']) . '</b> ' . escape($x['text']) . '</li>';
            }
            $h .= '<details class="advice__group"' . ('todo' === $level ? ' open' : '') . '><summary>' . $label . ' (' . count($items) . ')</summary>' . $list . '</ul></details>';
        }

        return $h . '<p class="advice__actions"><button type="button" class="btn" data-seo-settings>' . I18n::msg('fluid_seo_page_settings') . '</button></p>';
    }

    private static function adviceSite(Article $article): string
    {
        $rows = Advice::site(Website::domain(), $article->languageId);
        if ([] === $rows) {
            return '<p class="site-intro">' . I18n::msg('fluid_seo_site_done') . '</p>';
        }
        $h = '<p class="site-intro">' . I18n::msg('fluid_seo_site_intro', count($rows)) . '</p><ul class="site-list" role="list">';
        foreach ($rows as $r) {
            $parts = array_filter([[] !== $r['open'] ? I18n::rawMsg('fluid_seo_todo_list', implode(', ', $r['open'])) : '', [] !== $r['tipTopics'] ? I18n::rawMsg('fluid_seo_tips_list', implode(', ', $r['tipTopics'])) : '']);
            $h .= '<li class="site-list__item"><a class="site-list__main advice__row" href="' . escape($r['url']) . '"><span><b>' . escape($r['name']) . '</b>'
                . '<small>' . escape(implode(' · ', $parts)) . '</small></span>' . self::badge($r['score']) . '</a></li>';
        }

        return $h . '</ul>';
    }

    private static function score(int $score): string
    {
        $word = I18n::rawMsg($score >= 85 ? 'fluid_seo_score_great' : ($score >= 65 ? 'fluid_seo_score_good' : 'fluid_seo_score_poor'));

        $level = $score >= 85 ? 'ok' : ($score >= 65 ? 'tip' : 'todo');

        return '<div class="advice__score" data-level="' . $level . '"><span>' . $score . '</span><small>' . I18n::msg('fluid_seo_score', $word) . '</small></div>'
            . '<progress class="advice__bar" data-level="' . $level . '" max="100" value="' . $score . '">' . $score . '/100</progress>';
    }

    private static function badge(int $score): string
    {
        return '<span class="advice__badge" data-level="' . ($score >= 85 ? 'ok' : ($score >= 65 ? 'tip' : 'todo')) . '">' . $score . '</span>';
    }
}
