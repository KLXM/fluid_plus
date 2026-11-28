<?php

use Klxm\Fluid\Block;
use Klxm\Fluid\Kit;
use Redaxo\Core\Translation\I18n;

/**
 * Quote / testimonials in the kit „NativeCSS“: „Groß“ as a featured testimonial (.ncss-testimonial--featured), „Raster“ as
 * a grid of equal-height cards with an aligned person row (.ncss-testimonial-grid) – figure/blockquote/figcaption, the
 * name as text (not <cite>). „Aufdecken“: one statement revealed word by word while scrolling. „Wischbares Band“ and
 * „Laufband“ come from the kit fluid.
 * @var Block $b  @var array $d
 */
$v = $b->variant() ?: 'single';
// „Aufdecken“: one statement, word by word while scrolling (components/text-reveal.css + js/text-reveal.js); while editing plain
if ('reveal' === $v) {
    $it = array_values(array_filter((array) ($d['items'] ?? []), static fn ($i) => '' !== trim((string) ($i['text'] ?? '')) || is_editing()))[0] ?? null;
    if (null === $it) {
        return;
    }
    $edit = is_editing();
    if (!$edit) {
        Kit::active()->markUsed('quote', '@reveal');
    }
    $by = trim(implode(', ', array_filter([trim((string) ($it['name'] ?? '')), trim((string) ($it['role'] ?? ''))])));
    echo '<div class="wrap nv-statement">' . fluid_head($b, 'sec-head--center')
        . '<blockquote class="nv-statement__quote"><p class="nv-statement__text' . ($edit ? '' : ' ncss-text-reveal') . '"' . ($edit ? $b->edit('items.0.text') : ' data-ncss-text-reveal') . '>'
        . nl2br(e((string) ($it['text'] ?? '')), false) . '</p></blockquote>'
        . ('' !== $by ? '<p class="nv-statement__by">' . e($by) . '</p>' : '') . '</div>';

    return;
}
if (!in_array($v, ['single', 'grid'], true)) {
    require Kit::get('fluid')->view('quote');

    return;
}
Kit::active()->markUsed('quote', '@testimonial');
$items = array_values(array_filter((array) ($d['items'] ?? []), static fn ($i) => '' !== trim((string) ($i['text'] ?? ''))));
if ('single' === $v && count($items) > 1 && !is_editing()) {
    $items = [$items[0]];
}
$fig = static function (array $it, int $i, string $mod) use ($b): string {
    $pic = !empty($it['image']) ? img((string) $it['image'], '48px', ['ratio' => '1:1', 'alt' => '', 'class' => 'nv-quote__avatar']) : '';
    $by = '' !== trim(($it['name'] ?? '') . ($it['role'] ?? ''))
        ? '<figcaption class="ncss-testimonial-author">' . $pic . '<span class="ncss-testimonial-person">'
            . '<span class="ncss-testimonial-name"' . $b->edit("items.$i.name") . '>' . e($it['name'] ?? '') . '</span>'
            . (($it['role'] ?? '') !== '' ? '<span class="ncss-testimonial-role"' . $b->edit("items.$i.role") . '>' . e($it['role']) . '</span>' : '')
            . '</span></figcaption>'
        : '';

    return '<figure class="ncss-testimonial' . $mod . '"><blockquote class="ncss-testimonial-quote"><p' . $b->edit("items.$i.text") . '>'
        . nl2br(e($it['text']), false) . '</p></blockquote>' . $by . '</figure>';
};
?>
<div class="wrap nv-quotes">
  <?= fluid_head($b, 'single' === $v ? 'sec-head--center' : '') ?>
  <?php if ($items && 'single' === $v): ?>
  <?= $fig($items[0], 0, ' ncss-testimonial--featured') ?>
  <?php elseif ($items): ?>
  <ul class="ncss-testimonial-grid" role="list">
    <?php foreach ($items as $i => $it): ?><li data-reveal><?= $fig($it, $i, '') ?></li><?php endforeach ?>
  </ul>
  <?php elseif (is_editing()): ?><p class="empty-hint"><?= I18n::msg('fluid_kit_empty_quote') ?></p><?php endif ?>
</div>
