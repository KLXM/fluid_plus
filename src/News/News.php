<?php

namespace Klxm\FluidPlus\News;

use Klxm\Fluid\Address;
use Klxm\Fluid\Http\Endpoints;
use Klxm\Fluid\ExtensionPoint\PageMetaResolved;
use Klxm\Fluid\Seo\PageMeta;
use Redaxo\Core\Addon\ExtensionPoint\AddonsBooted;
use Redaxo\Core\ExtensionPoint\ExtensionLevel;
use Redaxo\Core\Http\Request;
use Klxm\Fluid\Editing;
use Klxm\Fluid\PageSettings;
use Klxm\Fluid\Settings;
use DateTimeImmutable;
use Redaxo\Core\Content\Article;
use Redaxo\Core\Content\ArticleHandler;
use Redaxo\Core\Content\CategoryHandler;
use Redaxo\Core\Content\ExtensionPoint\ArticleAdded;
use Redaxo\Core\Content\ExtensionPoint\ArticleListOrder;
use Redaxo\Core\Core;
use Redaxo\Core\Content\Category;
use Redaxo\Core\Database\Exception\SqlException;
use Redaxo\Core\Database\Sql;
use Redaxo\Core\ExtensionPoint\Extension;
use Redaxo\Core\ExtensionPoint\ExtensionPoint;
use Redaxo\Core\Language\Language;
use Redaxo\Core\MediaManager\MediaManager;

use function array_slice;
use function count;
use function in_array;
use function Redaxo\Core\View\escape;

use const DATE_RSS;

/**
 * News: a category becomes a news area (meta field NewsArea, „News-Bereich“) – its pages are then posts. Posts are
 * normal articles (draft, versions, permissions, addresses, languages, search – all from the rest) with date, author
 * and tags as core meta fields (NewsPost). Teaser image = image for social networks, short text = description for
 * search engines. Order: date, newest first – also in the backend structure and the page tree (ArticleListOrder).
 * RSS at {area}?feed=rss.
 *
 *     News::posts($areaId, ['limit' => 3]);          // newest three posts
 *     News::areaOf(Article::getCurrent());           // ID of the news area if the page is a post
 */
final class News
{
    /** SQL order of posts: date (base table, all languages), then newest ID */
    public const string ORDER = 'COALESCE(a.meta_post_date, DATE(a.createdate)) DESC, a.id DESC';

    /** @var array<int, bool>|null */
    private static ?array $areas = null;

    /** Register with routing and SEO: RSS /{area}?feed=rss, feed link in the page head, schema.org Blog/BlogPosting */
    public static function boot(): void
    {
        TakeOver::run();
        // order: newest first – backend structure (core) and page tree on the website (fluid asks the same EP)
        Extension::register(ArticleListOrder::class, static fn (ArticleListOrder $ep): string => null !== $ep->category && self::isArea($ep->category->id)
            ? 'startarticle DESC, ' . self::ORDER : $ep->subject);
        // new post (backend, website, MCP): date today, author = the editor
        Extension::register(ArticleAdded::class, static function (ArticleAdded $ep): void {
            $a = $ep->article;
            if (null === self::areaOf($a) || null !== NewsPost::of($a)->postDate) {
                return;
            }
            $user = Editing::user() ?? Core::getUser();
            self::saveMeta($a, date('Y-m-d'), null !== $user ? ($user->name ?: $user->login) : '', '');
        });
        // page tree of fluid: posts of an area collapsed („12 Beiträge ▸“)
        Extension::register('FLUID_TREE_ENTRIES', static fn (ExtensionPoint $ep): bool => (bool) $ep->subject || self::isArea((int) $ep->getParam('category')));
        if (Core::isFrontend()) {
            Extension::register(AddonsBooted::class, static function (): void {
                $article = 'rss' === Request::get('feed', 'string', '') ? Article::getCurrent() : null;
                if (null !== $article && $article->isOnline() && $article->isStartArticle() && self::isArea($article->id)) {
                    Endpoints::respond(self::feed($article->id), 'application/rss+xml; charset=utf-8');
                }
            }, ExtensionLevel::Late);
        }
        // feed link in the page head of the overview and the posts
        Extension::register(PageMetaResolved::class, static function (PageMetaResolved $ep): PageMeta {
            $article = $ep->article;
            $area = self::isArea($article->id) && $article->isStartArticle() ? $article->id : self::areaOf($article);
            if ($area && ($b = Article::get($area, $article->languageId))) {
                $feed = self::feedUrl($area, $article->languageId);
                $ep->subject->tags['feed'] = '<link rel="alternate" type="application/rss+xml" title="' . escape($b->name) . '" href="' . escape($feed) . '">';
            }

            return $ep->subject;
        });
        // overview = Blog, post = BlogPosting (date, author, image)
        Extension::register('FLUID_STRUCTURED_DATA', static function (ExtensionPoint $ep): array {
            $data = (array) $ep->subject;
            $article = $ep->getParam('article');
            $url = (string) $ep->getParam('url');
            $org = (string) $ep->getParam('org');
            if (self::isArea($article->id) && $article->isStartArticle()) {
                $data['@graph'][] = ['@type' => 'Blog', '@id' => $url . '#news', 'url' => $url, 'name' => $article->name, 'mainEntityOfPage' => ['@id' => $url . '#webpage'], 'publisher' => ['@id' => $org]];
            } elseif (null !== ($area = self::areaOf($article)) && ($p = Post::get($article->id, $article->languageId))) {
                $data['@graph'][] = array_filter([
                    '@type' => 'BlogPosting', '@id' => $url . '#post', 'headline' => mb_substr($article->name, 0, 110), 'url' => $url,
                    'datePublished' => $p->date->format('Y-m-d'), 'dateModified' => $article->updateDate ? date('c', $article->updateDate) : null,
                    'author' => '' !== $p->author ? ['@type' => 'Person', 'name' => $p->author] : ['@id' => $org],
                    'publisher' => ['@id' => $org], 'description' => '' !== $p->excerpt ? $p->excerpt : null,
                    'image' => '' !== $p->image ? Address::absolute(MediaManager::getUrl('rex_media_large', $p->image)) : null,
                    'keywords' => $p->tags ? implode(', ', $p->tags) : null, 'inLanguage' => (string) $ep->getParam('lang'),
                    'mainEntityOfPage' => ['@id' => $url . '#webpage'], 'isPartOf' => ['@id' => Address::canonical($area, $article->languageId) . '#news'],
                ]);
            }

            return $data;
        });
    }

    /** Address of the RSS feed of a news area: {area}?feed=rss */
    public static function feedUrl(int $areaId, int $languageId): string
    {
        $url = Address::canonical($areaId, $languageId);

        return $url . (str_contains($url, '?') ? '&' : '?') . 'feed=rss';
    }

    /** Categories that are news areas: [ID => name] */
    public static function all(): array
    {
        $out = [];
        foreach (array_keys(self::ids()) as $id) {
            if ($c = Category::get($id)) {
                $out[$id] = $c->name;
            }
        }

        return $out;
    }

    private static function ids(): array
    {
        if (null === self::$areas) {
            self::$areas = [];
            try {
                foreach (Sql::factory()->getArray('SELECT id FROM rex_category WHERE meta_news = 1') as $r) {
                    self::$areas[(int) $r['id']] = true;
                }
            } catch (SqlException) {
                // meta column not created yet (before `migrate`)
            }
        }

        return self::$areas;
    }

    public static function isArea(int $categoryId): bool
    {
        return isset(self::ids()[$categoryId]);
    }

    /** News area if the page is a post (article, not a start article, in a news area) */
    public static function areaOf(?Article $a): ?int
    {
        return $a && !$a->isStartArticle() && $a->categoryId && self::isArea($a->categoryId) ? $a->categoryId : null;
    }

    public static function setArea(int $categoryId, bool $on): void
    {
        foreach (Language::getAll() as $l) {
            CategoryHandler::edit($categoryId, $l->id, [], ['news' => $on]);
        }
        self::$areas = null;
    }

    /** Date (all languages), author and tags (this language) of a post */
    public static function saveMeta(Article $a, string $date, string $author, string $tags): void
    {
        $date = preg_match('~^\d{4}-\d{2}-\d{2}$~', $date) ? new DateTimeImmutable($date) : null;
        ArticleHandler::edit($a->id, $a->languageId, [], ['post_date' => $date, 'author' => mb_substr(trim($author), 0, 120), 'tags' => mb_substr(implode(', ', self::splitTags($tags)), 0, 255)]);
    }

    /** @return list<string> */
    public static function splitTags(string $tags): array
    {
        $out = [];
        foreach (preg_split('~[,;]~', $tags) ?: [] as $t) {
            $t = trim(preg_replace('~\s+~u', ' ', $t) ?? '');
            if ('' !== $t && !in_array(mb_strtolower($t), array_map('mb_strtolower', $out), true)) {
                $out[] = mb_substr($t, 0, 40);
            }
        }

        return array_slice($out, 0, 12);
    }

    public static function tagSlug(string $tag): string
    {
        return Address::slugify($tag);
    }

    /**
     * Posts of a news area (0 = all areas), newest first; online only (except $drafts for the editorial team).
     *
     * @param array{limit?: int, offset?: int, tag?: string, drafts?: bool, language?: int, exclude?: int} $opt
     * @return array{total: int, posts: list<Post>}
     */
    public static function posts(int $areaId, array $opt = []): array
    {
        $lang = $opt['language'] ?? Language::getCurrentId();
        $areaIds = $areaId ? [$areaId] : array_keys(self::ids());
        if (!$areaIds) {
            return ['total' => 0, 'posts' => []];
        }
        $where = 'a.parent_id IN (' . implode(',', array_map('intval', $areaIds)) . ') AND a.id NOT IN (SELECT id FROM rex_category)';
        $params = [$lang];
        if (empty($opt['drafts'])) {
            $where .= ' AND t.status = 1';
        }
        if (!empty($opt['exclude'])) {
            $where .= ' AND a.id <> ' . (int) $opt['exclude'];
        }
        $tag = trim((string) ($opt['tag'] ?? ''));
        $sql = 'SELECT a.id, t.meta_tags AS tags FROM rex_article a JOIN rex_article_translation t ON t.article_id = a.id AND t.language_id = ?'
            . ' WHERE ' . $where . ' ORDER BY ' . self::ORDER;
        $rows = Sql::factory()->getArray($sql, $params);
        if ('' !== $tag) {
            $rows = array_values(array_filter($rows, static fn (array $r) => in_array($tag, array_map(self::tagSlug(...), self::splitTags((string) $r['tags'])), true)));
        }
        $total = count($rows);
        $rows = array_slice($rows, max(0, (int) ($opt['offset'] ?? 0)), ($opt['limit'] ?? 0) > 0 ? (int) $opt['limit'] : null);
        $posts = [];
        foreach ($rows as $r) {
            if ($p = Post::get((int) $r['id'], $lang)) {
                $posts[] = $p;
            }
        }

        return ['total' => $total, 'posts' => $posts];
    }

    /** Previous (older) and next (newer) post */
    public static function neighbors(Article $a): array
    {
        $area = self::areaOf($a);
        if (!$area) {
            return [null, null];
        }
        $all = self::posts($area, ['language' => $a->languageId])['posts'];
        $ids = array_map(static fn (Post $p) => $p->article->id, $all);
        $i = array_search($a->id, $ids, true);
        if (false === $i) {
            return [null, null];
        }

        return [$all[$i + 1] ?? null, $all[$i - 1] ?? null];
    }

    /** All tags of a news area with count: [slug => [name, count]] */
    public static function tags(int $areaId): array
    {
        $out = [];
        foreach (self::posts($areaId)['posts'] as $p) {
            foreach ($p->tags as $t) {
                $s = self::tagSlug($t);
                $out[$s] = [$out[$s][0] ?? $t, ($out[$s][1] ?? 0) + 1];
            }
        }
        uasort($out, static fn ($x, $y) => $y[1] <=> $x[1] ?: strcmp($x[0], $y[0]));

        return $out;
    }

    /** RSS 2.0 of a news area (language of the request) */
    public static function feed(int $areaId): string
    {
        $lang = Language::getCurrentId();
        $area = Article::get($areaId, $lang);
        $site = Settings::name();
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom"><channel>'
            . '<title>' . escape(($area->name ?? 'News') . ' – ' . $site) . '</title>'
            . '<link>' . escape(Address::canonical($areaId, $lang)) . '</link>'
            . '<description>' . escape((string) (PageSettings::get($areaId, $lang)['description'] ?: $site)) . '</description>'
            . '<language>' . escape(Language::get($lang)->code ?? 'de') . '</language>'
            . '<atom:link href="' . escape(self::feedUrl($areaId, $lang)) . '" rel="self" type="application/rss+xml"/>';
        foreach (self::posts($areaId, ['limit' => 30])['posts'] as $p) {
            $url = Address::canonical($p->article->id, $lang);
            $xml .= '<item><title>' . escape($p->article->name) . '</title><link>' . escape($url) . '</link><guid isPermaLink="true">' . escape($url) . '</guid>'
                . '<pubDate>' . $p->date->format(DATE_RSS) . '</pubDate>'
                . ('' !== $p->excerpt ? '<description>' . escape($p->excerpt) . '</description>' : '')
                . implode('', array_map(static fn ($t) => '<category>' . escape($t) . '</category>', $p->tags))
                . '</item>';
        }

        return (string) Extension::dispatch(new ExtensionPoint('FLUID_PLUS_NEWS_FEED', $xml . '</channel></rss>', ['area' => $areaId]));
    }
}
