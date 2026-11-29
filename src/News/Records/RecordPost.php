<?php

namespace Klxm\FluidPlus\News\Records;

use DateTimeImmutable;
use Yakamara\YForm\Data\Record;
use Yakamara\YForm\Table\Table;

// Only with YForm (fluid also runs without it)
if (!class_exists(Table::class)) {
    return;
}

/**
 * A post of a news table (RecordNews) – for lists, detail view, feed and own templates.
 */
final readonly class RecordPost
{
    /** @param list<string> $tags */
    public function __construct(
        public Table $table,
        public Record $record,
        public int $id,
        public string $title,
        public DateTimeImmutable $date,
        public string $author,
        public array $tags,
        public string $image,
        public string $excerpt,
        /** visible for visitors: online and the date has come */
        public bool $visible,
        /** draft | scheduled | online */
        public string $state,
        /** detail view (empty if no page shows the table) */
        public string $url,
    ) {}
}
