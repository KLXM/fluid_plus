<?php

use Redaxo\Core\MediaPool\Media;
use Redaxo\Core\Translation\I18n;

/**
 * Image gallery with NativeCSS: grid (.ncss-grid, same ratio) · masonry (.ncss-masonry, original ratio) · justified
 * (.ncss-justified, flush rows; ratio per image as class ar-N → --ncss-ar in css/nv-gallery.css, no style attribute
 * because of the CSP). Lightbox of NativeCSS (components/lightbox.css, js/lightbox.js, one group per block) – without
 * JavaScript the images link to the large version. @var \Klxm\Fluid\Block $b  @var array $d.
 */
$layout = in_array($b->variant(), ['grid', 'masonry', 'justified'], true) ? $b->variant() : 'grid';
$cols = in_array((string) ($d['columns'] ?? ''), ['2', '3', '4', '5'], true) ? (string) $d['columns'] : '3';
$ratio = (string) ($d['ratio'] ?? '4:3');
$lightbox = !empty($d['lightbox']) && !is_editing();
$group = $b->domId();
$items = [];
foreach (array_values((array) ($d['images'] ?? [])) as $i => $it) {
    $file = (string) ($it['image'] ?? '');
    if ('' !== $file && str_starts_with((string) Media::get($file)?->type, 'image/')) {
        $items[] = ['file' => $file, 'caption' => trim((string) ($it['caption'] ?? '')), 'i' => $i];
    }
}
$sizes = [
    '2' => '(min-width: 1280px) 600px, (min-width: 640px) 50vw, 100vw',
    '3' => '(min-width: 1280px) 400px, (min-width: 640px) 50vw, 100vw',
    '4' => '(min-width: 1280px) 300px, (min-width: 860px) 25vw, 50vw',
    '5' => '(min-width: 1280px) 240px, (min-width: 860px) 20vw, 50vw',
][$cols];
if ('justified' === $layout) {
    $sizes = '(min-width: 860px) 40vw, 100vw';
}
$r = 'r-' . str_replace(':', '-', $ratio);
$list = ['grid' => 'ncss-grid', 'masonry' => 'ncss-masonry', 'justified' => 'ncss-justified'][$layout];
// exactly one image: editors choose the size – like the gallery (one column), medium or large in the original ratio
$singleSize = in_array($d['single_size'] ?? '', ['grid', 'medium', 'large'], true) ? $d['single_size'] : 'grid';
$single = 1 === count($items) && 'grid' !== $singleSize;
$link = static function (array $it, int $n, string $pic, string $cls) use ($lightbox, $group): string {
    if (!$lightbox) {
        return '<div class="' . e($cls) . '">' . $pic . '</div>';
    }
    return '<a class="' . e($cls) . '"' . fluid_lightbox_link($it['file'], $it['caption']) . ' data-ncss-lightbox="' . e($group) . '">' . $pic
        . '<span class="sr-only">' . e(lt('Bild {n} vergrößern', ['n' => $n])) . '</span></a>';
};
?>
<div class="wrap">
  <?= fluid_head($b) ?>
  <?php if ($single):
      $it = $items[0];
      $pic = img($it['file'], 'medium' === $singleSize ? '(min-width: 760px) 704px, 100vw' : '(min-width: 1280px) 1280px, 100vw');
      $cap = !empty($d['captions']) ? $it['caption'] : '';
  ?>
  <figure class="nv-gallery nv-gallery--single nv-gallery--single-<?= e($singleSize) ?> nv-gallery__fig">
    <?= $link($it, 1, $pic, 'nv-gallery__link') ?>
    <?php if ('' !== $cap || (is_editing() && !empty($d['captions']))): ?><figcaption class="nv-gallery__cap"<?= $b->edit('images.' . $it['i'] . '.caption') ?>><?= e($cap) ?></figcaption><?php endif ?>
  </figure>
  <?php elseif ($items): ?>
  <ul class="<?= e($list) ?> nv-gallery nv-gallery--<?= e($layout) ?> cols-<?= e($cols) ?>" role="list">
    <?php foreach ($items as $n => $it):
        $pic = img($it['file'], $sizes, 'grid' === $layout ? ['ratio' => $ratio] : []);
        $cap = !empty($d['captions']) ? $it['caption'] : '';
    ?>
    <li class="nv-gallery__item<?= 'justified' === $layout ? ' ' . fluid_aspect_class($it['file']) : '' ?>">
      <figure class="nv-gallery__fig">
        <?= $link($it, $n + 1, $pic, 'nv-gallery__link' . ('grid' === $layout ? ' ' . $r : '')) ?>
        <?php if ('' !== $cap || (is_editing() && !empty($d['captions']))): ?><figcaption class="nv-gallery__cap"<?= $b->edit('images.' . $it['i'] . '.caption') ?>><?= e($cap) ?></figcaption><?php endif ?>
      </figure>
    </li>
    <?php endforeach ?>
  </ul>
  <?php elseif (is_editing()): ?>
  <p class="empty-hint"><?= I18n::msg('fluid_kit_empty_gallery') ?></p>
  <?php endif ?>
</div>
