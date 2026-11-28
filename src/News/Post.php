<?php

namespace Klxm\FluidPlus\News;

use DateTimeImmutable;
use Klxm\Fluid\PageSettings;
use Redaxo\Core\Content\Article;

/**
 * A post (article in a news area) with its data – for overviews, feed and post header.
 */
final readonly class Post
{
    /** @param list<string> $tags */
    public function __construct(
        public Article $article,
        public DateTimeImmutable $date,
        public string $author,
        public array $tags,
        public string $image,
        public string $excerpt,
        public string $url,
    ) {}

    public static function get(int $id, int $languageId): ?self
    {
        $a = Article::get($id, $languageId);
        if (!$a) {
            return null;
        }
        $s = PageSettings::get($id, $languageId);
        $m = NewsPost::of($a);
        $date = $m->postDate ?? new DateTimeImmutable('@' . $a->createDate);

        return new self($a, $date, trim($m->author), News::splitTags($m->tags),
            (string) $s['image'], trim((string) $s['description']), $a->getUrl());
    }
}
