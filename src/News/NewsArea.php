<?php

namespace Klxm\FluidPlus\News;

use Klxm\Fluid\Extension\AsFluidPanel;
use Redaxo\Core\Form\Field\Checkbox;
use Redaxo\Core\MetaInfo\AsMetaSchema;
use Redaxo\Core\MetaInfo\MetaEntity;
use Redaxo\Core\MetaInfo\MetaSchema;
use Redaxo\Core\Translation\Translatable;

/**
 * Meta field of categories: the category is a news area – its pages are news posts (column `meta_news`, the same for
 * all languages). On the website in the page settings (fluid panels), in the backend at the category.
 *
 *     NewsArea::of($category)->news;
 *     CategoryHandler::edit($id, $languageId, [], ['news' => true]);
 */
#[AsFluidPanel(label: new Translatable('fluid_plus_news_panel_area'))]
#[AsMetaSchema(MetaEntity::Category)]
final class NewsArea extends MetaSchema
{
    #[Checkbox(new Translatable('fluid_plus_news_area'), note: new Translatable('fluid_plus_news_area_note'))]
    public bool $news = false;
}
