<?php

namespace Klxm\FluidPlus\News\Records;

use DateTimeImmutable;
use Klxm\Fluid\Data\FluidBlocks;
use Klxm\Fluid\Data\FluidLanguage;
use Klxm\Fluid\Data\FluidStatus;
use Klxm\Fluid\Editing;
use Override;
use Redaxo\Core\Core;
use Redaxo\Core\Translation\I18n;
use Yakamara\YForm\Data\Record;
use Yakamara\YForm\Field\DateTime;
use Yakamara\YForm\Field\Media;
use Yakamara\YForm\Field\Text;
use Yakamara\YForm\Field\Textarea;
use Yakamara\YForm\Table\ListConfig;
use Yakamara\YForm\Table\Table;

// Only with YForm (fluid also runs without it)
if (!class_exists(Table::class)) {
    return;
}

/**
 * Table kind „News“ (fluid plus): posts as records – title, date, author, tags, short text, image, content from blocks
 * (field „Fluid-Blöcke“), status and language. Built from fluid's general record parts: field „Status“ with the date
 * (a later date = scheduled), versions on every save, editing on the website. fluid plus ships one table of this kind
 * (NewsEntryTable, „News“); more blogs = more tables in the project:
 *
 *     #[AsTable('rex_yf_presse', label: 'Presse', icon: 'fa-newspaper')]
 *     final class PresseTable extends NewsTable {}
 *
 * Output: element „Beiträge“ with the table as source – list and detail view /{seite}/{titel}-{id} on one page, RSS,
 * schema.org. Data: RecordNews.
 * Custom fields: override fields() with `yield from parent::fields();`.
 */
abstract class NewsTable extends Table
{
    /** @return list<string> blocks in the content (empty = all) */
    public function contentBlocks(): array
    {
        return [];
    }

    public function fields(): iterable
    {
        yield Text::new('title')->label('translate:fluid_plus_news_rec_title')->required()->maxLength(191)->filterable();
        yield DateTime::new('date')->label('translate:fluid_plus_news_rec_date')->notice(I18n::rawMsg('fluid_plus_news_rec_date_notice'))->filterable();
        yield Text::new('author')->label('translate:fluid_plus_news_rec_author')->maxLength(120);
        yield Text::new('tags')->label('translate:fluid_plus_news_rec_tags')->maxLength(255)->notice(I18n::rawMsg('fluid_plus_news_rec_tags_notice'));
        yield Textarea::new('teaser')->label('translate:fluid_plus_news_rec_teaser')->rows(3);
        yield Media::new('image')->label('translate:fluid_plus_news_rec_image')->types('jpg', 'jpeg', 'png', 'webp', 'avif', 'gif');
        $content = FluidBlocks::new('content')->label('translate:fluid_plus_news_rec_content');
        yield [] !== $this->contentBlocks() ? $content->blocks(...$this->contentBlocks()) : $content;
        yield FluidStatus::new('status')->scheduledBy('date');
        yield FluidLanguage::new('lang');
    }

    public function list(ListConfig $list): ListConfig
    {
        return $list->columns('id', 'title', 'date', 'status', 'lang')->sortBy('date', 'desc');
    }

    /** New post: date now, author = the editor (website, backend, MCP) */
    #[Override]
    public function beforeSave(Record $record, bool $isNew): void
    {
        if (null === $record->get('date')) {
            $record->set('date', new DateTimeImmutable());
        }
        if ($isNew && '' === trim((string) $record->get('author'))) {
            $user = Editing::user() ?? Core::getUser();
            $record->set('author', null !== $user ? mb_substr($user->name ?: $user->login, 0, 120) : '');
        }
    }

}
