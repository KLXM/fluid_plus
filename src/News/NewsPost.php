<?php

namespace Klxm\FluidPlus\News;

use DateTimeImmutable;
use Override;
use Redaxo\Core\Content\Article;
use Redaxo\Core\Database\Sql;
use Klxm\Fluid\Extension\AsFluidPanel;
use Redaxo\Core\Form\Field\DatePicker;
use Redaxo\Core\Form\Field\Text;
use Redaxo\Core\MetaInfo\AsMetaSchema;
use Redaxo\Core\MetaInfo\MetaContext;
use Redaxo\Core\MetaInfo\MetaEntity;
use Redaxo\Core\MetaInfo\MetaSchema;
use Redaxo\Core\MetaInfo\Translated;
use Redaxo\Core\Translation\Translatable;

/**
 * Meta fields of a news post (article in a news area): date, author, tags – only offered inside news areas. The date
 * applies to all languages and sets the order (newest first, see News::order()); author and tags per language.
 *
 *     NewsPost::of($article)->postDate;
 *     ArticleHandler::edit($id, $languageId, [], ['post_date' => new DateTimeImmutable('2026-11-28')]);
 */
#[AsFluidPanel(label: new Translatable('fluid_plus_news_panel_post'))]
#[AsMetaSchema(MetaEntity::Article)]
final class NewsPost extends MetaSchema
{
    #[DatePicker(new Translatable('fluid_plus_news_date'), note: new Translatable('fluid_plus_news_date_note'))]
    public ?DateTimeImmutable $postDate = null;

    #[Text(new Translatable('fluid_plus_news_author'), maxLength: 120)]
    #[Translated]
    public string $author = '';

    #[Text(new Translatable('fluid_plus_news_tags'), note: new Translatable('fluid_plus_news_tags_note'), maxLength: 255)]
    #[Translated]
    public string $tags = '';

    #[Override]
    public static function isFieldAllowed(string $property, MetaContext $context): bool
    {
        // only for pages in a news area, not for the area's own start page
        $subject = $context->subject;
        $id = match (true) {
            $subject instanceof Article => $subject->id,
            $subject instanceof Sql => (int) $subject->getValue('id'),
            default => 0,
        };
        $start = null !== $context->category && $id === $context->category->id;

        return null !== $context->category && !$start && News::isArea($context->category->id);
    }
}
