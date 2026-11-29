<?php

namespace Klxm\FluidPlus\News\Records;

use Yakamara\YForm\Attribute\AsTable;
use Yakamara\YForm\Table\Table;

// Only with YForm (fluid also runs without it)
if (!class_exists(Table::class)) {
    return;
}

/**
 * The news table fluid plus ships (`rex_fluid_news`): ready right after `console migrate` – element „Beiträge“ on a
 * page, source „News (Tabelle)“, done. Further blogs: own tables of the kind NewsTable.
 */
#[AsTable('rex_fluid_news', label: 'translate:fluid_plus_news_rec_table', icon: 'fa-newspaper')]
final class NewsEntryTable extends NewsTable {}
