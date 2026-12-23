<?php

namespace Klxm\FluidPlus\News\Records;

use Klxm\Fluid\Address;
use Klxm\Fluid\Http\Endpoints;
use Klxm\Fluid\ExtensionPoint\PageMetaResolved;
use Klxm\Fluid\Seo\PageMeta;
use Redaxo\Core\Addon\ExtensionPoint\AddonsBooted;
use Redaxo\Core\Core;
use Redaxo\Core\ExtensionPoint\ExtensionLevel;
use DateTimeImmutable;
use DateTimeInterface;
use Klxm\Fluid\BlockModule;
use Klxm\Fluid\Data\Detail;
use Klxm\Fluid\Data\YFormBridge;
use Klxm\Fluid\Settings;
use Klxm\FluidPlus\News\News;
use Redaxo\Core\Content\Article;
use Redaxo\Core\Content\ArticleRevision;
use Redaxo\Core\Database\Sql;
use Redaxo\Core\ExtensionPoint\Extension;
use Redaxo\Core\ExtensionPoint\ExtensionPoint;
use Redaxo\Core\Http\Request;
use Redaxo\Core\Language\Language;
use Redaxo\Core\MediaManager\MediaManager;
use Yakamara\YForm\Data\Query;
use Yakamara\YForm\Data\Record;
use Yakamara\YForm\Table\Table;
use Yakamara\YForm\Table\Tables;

use function array_key_exists;
use function array_slice;
use function count;
use function in_array;
use function Redaxo\Core\View\escape;

use const DATE_RSS;

// Only with YForm (fluid plus also runs without it)
if (!class_exists(Table::class)) {
    return;
}

/**
 * News as records – the second way next to news as pages (News): tables of the kind NewsTable, shown by the element
 * „Beiträge“ with the source „table:{name}“. Built on fluid's general record parts: field „Status“ (draft, online,
 * scheduled), versions, editing on the website (title, fields, blocks), detail view /{seite}/{titel}-{id} (Data\Detail
 * via FLUID_DETAIL_CONFIG). fluid plus adds RSS at {seite}?feed=rss and schema.org Blog/BlogPosting.
 *
 *     $res = RecordNews::posts($table, ['limit' => 3]);       // ['total' => …, 'posts' => list<RecordPost>]
 *     echo BlockData::render($post->record->get('content'));  // content in own templates
 */
final class RecordNews
{
    /** Value of the field „Quelle“ of the element „Beiträge“: table:{name} */
    public const string PREFIX = 'table:';
    public const string MODULE = 'fluid.posts';
    private const int FEED_ITEMS = 30;

    /** @var array<string, ?int> */
    private static array $pages = [];

    public static function boot(): void
    {
        // detail view of the posts (address, page head, sitemap, toolbar) like a data list
        Extension::register('FLUID_DETAIL_CONFIG', static function (ExtensionPoint $ep): mixed {
            if (null !== $ep->subject || null === ($t = self::tableOfPage((int) $ep->getParam('article_id'), (int) $ep->getParam('language_id')))) {
                return $ep->subject;
            }
            $n = $t->definition->name;

            return ['table' => $n, 'title_field' => $n . '.title', 'text_field' => $n . '.teaser', 'image_field' => $n . '.image'];
        });
        // RSS: ?feed=rss of a page whose element „Beiträge“ shows a table
        if (Core::isFrontend()) {
            Extension::register(AddonsBooted::class, static function (): void {
                $article = 'rss' === Request::get('feed', 'string', '') ? Article::getCurrent() : null;
                if (null !== $article && $article->isOnline() && null !== ($t = self::tableOfPage($article->id, $article->languageId))) {
                    Endpoints::respond(self::feed($t, $article->id, $article->languageId), 'application/rss+xml; charset=utf-8');
                }
            }, ExtensionLevel::Late);
        }
        Extension::register(PageMetaResolved::class, static function (PageMetaResolved $ep): PageMeta {
            $a = $ep->article;
            if (null !== self::tableOfPage($a->id, $a->languageId)) {
                $ep->subject->tags['feed'] = '<link rel="alternate" type="application/rss+xml" title="' . escape($a->name) . '" href="' . escape(self::feedUrl($a->id, $a->languageId)) . '">';
            }

            return $ep->subject;
        });
        // schema.org: overview = Blog, detail view = BlogPosting
        Extension::register('FLUID_STRUCTURED_DATA', static function (ExtensionPoint $ep): array {
            $data = (array) $ep->subject;
            $a = $ep->getParam('article');
            if (!$a instanceof Article || null === ($t = self::tableOfPage($a->id, $a->languageId))) {
                return $data;
            }

            return self::jsonLd($data, $t, $a, (string) $ep->getParam('url'), (string) $ep->getParam('org'), (string) $ep->getParam('lang'));
        });
    }

    public static function is(?Table $t): bool
    {
        return $t instanceof NewsTable;
    }

    /** Tables of the kind „News“ as sources of the element „Beiträge“: [table:{name} => label] */
    public static function sources(): array
    {
        if (!YFormBridge::available()) {
            return [];
        }
        $out = [];
        foreach (Tables::all() as $name => $t) {
            if (self::is($t)) {
                $out[self::PREFIX . $name] = $t->label();
            }
        }

        return $out;
    }

    /** Table of a source value („table:rex_fluid_news“) – null for news areas (pages) */
    public static function table(string $source): ?NewsTable
    {
        if (!str_starts_with($source, self::PREFIX)) {
            return null;
        }
        $t = YFormBridge::table(substr($source, strlen(self::PREFIX)));

        return $t instanceof NewsTable ? $t : null;
    }

    // ------------------------------------------------------------------ Data

    /** Posts newest first – visible ones only unless $drafts */
    public static function query(Table $t, bool $drafts = false, ?int $languageId = null): Query
    {
        return YFormBridge::published($t, YFormBridge::inLanguage($t, $t::query(), $languageId), $drafts)
            ->orderBy('date', 'DESC')->orderBy('id', 'DESC');
    }

    /**
     * @param array{limit?: int, offset?: int, tag?: string, drafts?: bool, language?: int} $opt
     * @return array{total: int, posts: list<RecordPost>}
     */
    public static function posts(Table $t, array $opt = []): array
    {
        $q = self::query($t, !empty($opt['drafts']), $opt['language'] ?? null);
        $tag = trim((string) ($opt['tag'] ?? ''));
        $limit = max(0, (int) ($opt['limit'] ?? 0));
        $offset = max(0, (int) ($opt['offset'] ?? 0));
        if ('' === $tag) {
            $total = (clone $q)->count();
            $rows = iterator_to_array($q->limit($limit > 0 ? $limit : 10000, $offset)->find());
        } else {
            // tags are free text („Team, Termine“): compare the slugs in PHP
            $rows = array_values(array_filter(iterator_to_array($q->limit(2000)->find()),
                static fn (Record $r) => in_array($tag, array_map(News::tagSlug(...), News::splitTags((string) $r->get('tags'))), true)));
            $total = count($rows);
            $rows = array_slice($rows, $offset, $limit > 0 ? $limit : null);
        }

        return ['total' => $total, 'posts' => array_values(array_map(static fn (Record $r) => self::of($t, $r, $opt['language'] ?? null), $rows))];
    }

    /** One post – null if it does not exist or is not visible (drafts only with $drafts) */
    public static function post(Table $t, int $id, bool $drafts = false, ?int $languageId = null): ?RecordPost
    {
        $r = self::query($t, $drafts, $languageId)->where('id', $id)->first();

        return $r ? self::of($t, $r, $languageId) : null;
    }

    public static function of(Table $t, Record $r, ?int $languageId = null): RecordPost
    {
        $date = $r->get('date');
        $date = $date instanceof DateTimeInterface ? DateTimeImmutable::createFromInterface($date) : new DateTimeImmutable();
        $state = YFormBridge::state($t, $r) ?: 'online';
        $title = trim((string) $r->get('title'));
        $lang = $languageId ?? Language::getCurrentId();
        $page = self::page($t, $lang);

        return new RecordPost($t, $r, (int) $r->id, $title, $date, trim((string) $r->get('author')), News::splitTags((string) $r->get('tags')),
            (string) $r->get('image'), trim((string) $r->get('teaser')), 'online' === $state, $state,
            null !== $page ? Detail::url(Address::url($page, $lang), $title, (int) $r->id, ['table' => $t->definition->name, '_article' => $page, '_language' => $lang]) : '');
    }

    /** Older and newer visible post: [older, newer] */
    public static function neighbors(RecordPost $p): array
    {
        $side = static fn (string $op) => static fn (Query $g) => $g->where('date', $op, $p->date)
            ->whereRaw($g->column('date') . ' = ? AND ' . $g->column('id') . ' ' . $op . ' ?', [$p->date, $p->id]);
        $older = self::query($p->table)->whereAny($side('<'))->first();
        $newer = self::query($p->table)->resetOrder()->whereAny($side('>'))->orderBy('date')->orderBy('id')->first();

        return [$older ? self::of($p->table, $older) : null, $newer ? self::of($p->table, $newer) : null];
    }

    /** Tags of the visible posts with count: [slug => [name, count]] */
    public static function tags(Table $t): array
    {
        $out = [];
        foreach (self::query($t)->limit(2000)->find() as $r) {
            foreach (News::splitTags((string) $r->get('tags')) as $tag) {
                $s = News::tagSlug($tag);
                $out[$s] = [$out[$s][0] ?? $tag, ($out[$s][1] ?? 0) + 1];
            }
        }
        uasort($out, static fn ($x, $y) => $y[1] <=> $x[1] ?: strcmp($x[0], $y[0]));

        return $out;
    }

    // ------------------------------------------------------------------ Pages

    /** Table shown by the element „Beiträge“ on a page (live version) */
    public static function tableOfPage(int $articleId, int $languageId): ?NewsTable
    {
        static $cache = [];
        $key = $articleId . '/' . $languageId;
        if (!array_key_exists($key, $cache)) {
            $cache[$key] = null;
            $rows = Sql::factory()->getArray('SELECT data FROM rex_article_slice WHERE article_id = ? AND language_id = ? AND revision = ? AND status = 1 AND module = ? ORDER BY priority',
                [$articleId, $languageId, ArticleRevision::LIVE, self::MODULE]);
            foreach ($rows as $r) {
                if (null !== ($t = self::table((string) (BlockModule::stored($r['data'])['values']['blog'] ?? '')))) {
                    $cache[$key] = $t;
                    break;
                }
            }
        }

        return $cache[$key];
    }

    /** Page that shows a table (first page with the element „Beiträge“ for it, online pages first) */
    public static function page(Table $t, int $languageId): ?int
    {
        $key = $t->definition->name . '/' . $languageId;
        if (!array_key_exists($key, self::$pages)) {
            self::$pages[$key] = null;
            $rows = Sql::factory()->getArray('SELECT s.article_id, s.data FROM rex_article_slice s JOIN rex_article_translation a ON a.article_id = s.article_id AND a.language_id = s.language_id'
                . ' WHERE s.language_id = ? AND s.revision = ? AND s.status = 1 AND s.module = ? ORDER BY a.status DESC, s.article_id, s.priority',
                [$languageId, ArticleRevision::LIVE, self::MODULE]);
            foreach ($rows as $r) {
                if (self::PREFIX . $t->definition->name === (string) (BlockModule::stored($r['data'])['values']['blog'] ?? '')) {
                    self::$pages[$key] = (int) $r['article_id'];
                    break;
                }
            }
        }

        return self::$pages[$key];
    }

    /** Post of the detail view in the current request (pretty address or ?eintrag=), null on the overview */
    public static function current(Table $t, int $languageId): ?RecordPost
    {
        $id = Request::get(Detail::PARAM, 'int', 0);

        return $id > 0 ? self::post($t, $id, YFormBridge::canPreview($t), $languageId) : null;
    }

    public static function feedUrl(int $articleId, int $languageId): string
    {
        $url = Address::canonical($articleId, $languageId);

        return $url . (str_contains($url, '?') ? '&' : '?') . 'feed=rss';
    }

    // ------------------------------------------------------------------ Feed, schema.org

    /** RSS 2.0 of a news table (visible posts, newest first) */
    public static function feed(Table $t, int $articleId, int $languageId): string
    {
        $page = Article::get($articleId, $languageId);
        $site = Settings::name();
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom"><channel>'
            . '<title>' . escape(($page->name ?? $t->label()) . ' – ' . $site) . '</title>'
            . '<link>' . escape(Address::canonical($articleId, $languageId)) . '</link>'
            . '<description>' . escape($site) . '</description>'
            . '<language>' . escape(Language::get($languageId)->code ?? 'de') . '</language>'
            . '<atom:link href="' . escape(self::feedUrl($articleId, $languageId)) . '" rel="self" type="application/rss+xml"/>';
        foreach (self::posts($t, ['limit' => self::FEED_ITEMS, 'language' => $languageId])['posts'] as $p) {
            $url = Address::absolute($p->url);
            $xml .= '<item><title>' . escape($p->title) . '</title><link>' . escape($url) . '</link><guid isPermaLink="true">' . escape($url) . '</guid>'
                . '<pubDate>' . $p->date->format(DATE_RSS) . '</pubDate>'
                . ('' !== $p->excerpt ? '<description>' . escape($p->excerpt) . '</description>' : '')
                . implode('', array_map(static fn ($tag) => '<category>' . escape($tag) . '</category>', $p->tags))
                . '</item>';
        }

        return (string) Extension::dispatch(new ExtensionPoint('FLUID_PLUS_NEWS_FEED', $xml . '</channel></rss>', ['table' => $t, 'article' => $articleId]));
    }

    /**
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    private static function jsonLd(array $data, NewsTable $t, Article $a, string $url, string $org, string $lang): array
    {
        $page = Address::canonical($a->id, $a->languageId);
        $p = self::current($t, $a->languageId);
        if (null === $p || !$p->visible) {
            $data['@graph'][] = ['@type' => 'Blog', '@id' => $page . '#news', 'url' => $page, 'name' => $a->name, 'mainEntityOfPage' => ['@id' => $page . '#webpage'], 'publisher' => ['@id' => $org]];

            return $data;
        }
        $data['@graph'][] = array_filter([
            '@type' => 'BlogPosting', '@id' => $url . '#post', 'headline' => mb_substr($p->title, 0, 110), 'url' => $url,
            'datePublished' => $p->date->format('c'),
            'author' => '' !== $p->author ? ['@type' => 'Person', 'name' => $p->author] : ['@id' => $org],
            'publisher' => ['@id' => $org], 'description' => '' !== $p->excerpt ? $p->excerpt : null,
            'image' => '' !== $p->image ? Address::absolute(MediaManager::getUrl('rex_media_large', $p->image)) : null,
            'keywords' => $p->tags ? implode(', ', $p->tags) : null, 'inLanguage' => '' !== $lang ? $lang : null,
            'mainEntityOfPage' => ['@id' => $url . '#webpage'], 'isPartOf' => ['@id' => $page . '#news'],
        ]);

        return $data;
    }
}
