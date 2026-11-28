<?php

namespace Klxm\FluidPlus\News;

use DateTimeImmutable;
use Redaxo\Core\Config;
use Redaxo\Core\Content\Article;
use Redaxo\Core\Content\ArticleHandler;
use Redaxo\Core\Content\Category;
use Redaxo\Core\Content\CategoryHandler;
use Redaxo\Core\Database\Sql;
use Throwable;

use function array_column;
use function in_array;

/**
 * Takes over the blog data of fluid ≤ 1.0.0-beta.32 (table rex_fluid_page: blog, post_date, author, tags) into the
 * core meta fields of NewsArea and NewsPost – once, at the first boot after the update. The old columns stay untouched.
 *
 * @internal
 */
final class TakeOver
{
    private const string FLAG = 'news_took_over_blog';

    public static function run(): void
    {
        if (Config::get('fluid_plus', self::FLAG, false)) {
            return;
        }
        try {
            $sql = Sql::factory();
            $cols = array_column($sql->getArray('SHOW COLUMNS FROM rex_fluid_page'), 'Field');
            $meta = array_column($sql->getArray('SHOW COLUMNS FROM rex_article'), 'Field');
            if (!in_array('meta_post_date', $meta, true)) {
                return;   // meta columns not created yet (next request)
            }
            if (in_array('blog', $cols, true)) {
                foreach ($sql->getArray('SELECT article_id, language_id FROM rex_fluid_page WHERE blog = 1') as $r) {
                    if (null !== Category::get((int) $r['article_id'], (int) $r['language_id'])) {
                        CategoryHandler::edit((int) $r['article_id'], (int) $r['language_id'], [], ['news' => true]);
                    }
                }
                foreach ($sql->getArray('SELECT article_id, language_id, post_date, author, tags FROM rex_fluid_page WHERE post_date IS NOT NULL OR author <> \'\' OR tags <> \'\'') as $r) {
                    if (null === Article::get((int) $r['article_id'], (int) $r['language_id'])) {
                        continue;
                    }
                    ArticleHandler::edit((int) $r['article_id'], (int) $r['language_id'], [], [
                        'post_date' => !empty($r['post_date']) ? new DateTimeImmutable((string) $r['post_date']) : null,
                        'author' => (string) ($r['author'] ?? ''),
                        'tags' => (string) ($r['tags'] ?? ''),
                    ]);
                }
            }
        } catch (Throwable) {
            return;   // table of fluid missing (fresh install): nothing to take over
        }
        Config::set('fluid_plus', self::FLAG, true);
    }
}
