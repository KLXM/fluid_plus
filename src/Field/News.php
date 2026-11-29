<?php

namespace Klxm\FluidPlus\Field;

use Attribute;
use Klxm\Fluid\Field\FluidField;
use Redaxo\Core\Form\Field\Choice as CoreChoice;
use Redaxo\Core\Translation\Translatable;
use Redaxo\Core\View\Renderable;

/**
 * Choice of a news area (category with „News-Bereich“) or a news table (records, value table:{name}); empty = all areas. A core Choice – in other forms it
 * behaves exactly like one.
 */
#[Attribute(Attribute::TARGET_PROPERTY)]
class News extends CoreChoice implements FluidField
{
    /**
     * @param 'half'|null $width fluid: half width in the form
     * @param list<string>|null $variants fluid: only in these variants of the block
     */
    public function __construct(
        string|Renderable $label,
        string|Renderable|null $note = null,
        bool $required = false,
        ?string $key = null,
        public readonly ?string $width = null,
        /** @var list<string>|null */
        public readonly ?array $variants = null,
    ) {
        parent::__construct($label, static fn (): array => \Klxm\FluidPlus\News\News::all() + (class_exists(\Klxm\FluidPlus\News\Records\RecordNews::class) ? \Klxm\FluidPlus\News\Records\RecordNews::sources() : []), placeholder: new Translatable('fluid_plus_news_all'), note: $note, required: $required, key: $key);
    }

    public function fluid(): array
    {
        return array_filter(['width' => $this->width, 'variants' => $this->variants], static fn ($v) => null !== $v);
    }
}
