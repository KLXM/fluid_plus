<?php

use Klxm\Fluid\Block;
use Klxm\Fluid\Kit;

/**
 * Logos in the kit „NativeCSS“: „Laufband“ with .ncss-marquee of NativeCSS – soft edges, pauses on hover/focus, stands
 * still with „Bewegung reduzieren“ (then horizontally scrollable) and has a visible button „Laufband anhalten“
 * (WCAG 2.2.2; js/marquee.js). While editing and with „Dezente Animationen“ off: calm grid. „Raster“ comes from fluid.
 * @var Block $b  @var array $d
 */
$motion = false !== (bool) (Kit::active()->design()->get('motion') ?? true);
if ('marquee' !== $b->variant() || is_editing() || !$motion) {
    require __DIR__ . '/base/logos.php';

    return;
}
Kit::active()->markUsed('logos', '@marquee');
$items = array_values((array) ($d['items'] ?? []));
$id = $b->domId() . '-marquee';
$render = static function () use ($items): string {
    $h = '';
    foreach ($items as $it) {
        $link = trim((string) ($it['link'] ?? ''));
        $name = trim((string) ($it['name'] ?? ''));
        // the logo names the company (name, otherwise its alt text); as the only content of a link never empty (F89)
        $pic = !empty($it['image']) ? img((string) $it['image'], '200px', ['alt' => '' !== $name ? $name : null, 'link' => '' !== $link ? 'only' : '', 'label' => $name]) : '';
        $inner = '' !== $pic ? $pic : '<span class="logos__name">' . e($it['name']) . '</span>';
        $h .= '<li class="logos__item' . ('' !== $pic ? ' logos__item--img' : '') . '">' . ('' !== $link ? '<a class="logos__link" ' . fluid_link_attrs($link) . '>' . $inner . '</a>' : $inner) . '</li>';
    }

    return $h;
};
?>
<div class="wrap nv-logos">
  <?= fluid_head($b, 'sec-head--center') ?>
  <?php if ($items): ?>
  <div class="ncss-marquee ncss-marquee--fade nv-logos__marquee" id="<?= e($id) ?>" data-ncss-marquee>
    <ul class="ncss-marquee-group" role="list"><?= $render() ?></ul>
  </div>
  <p class="nv-logos__pause"><button type="button" class="ncss-btn ncss-btn--secondary nv-logos__toggle" data-ncss-marquee-toggle aria-controls="<?= e($id) ?>" aria-pressed="false"><?= e(lt('Laufband anhalten')) ?></button></p>
  <?php endif ?>
</div>
