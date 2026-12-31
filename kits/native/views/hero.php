<?php

use Klxm\Fluid\Block;
use Klxm\Fluid\Kit;

/**
 * Intro (H1) in the kit „NativeCSS“:
 *   split     text beside image (.ncss-split, stacks via container query)
 *   centered  centred, image below
 *   compact   page header without image (subpages)
 *   type      large lettering, emphasis *word* in the brand gradient (.ncss-text-gradient-brand), label as .ncss-badge
 *   fullbleed image/video full-bleed with text on top (.ncss-hero)
 * The other variants (cards, scale, collage, compare) come from the kit fluid.
 * @var Block $b  @var array $d
 */
$v = $b->variant() ?: 'split';
if (!in_array($v, ['split', 'centered', 'compact', 'type', 'fullbleed'], true)) {
    require __DIR__ . '/base/hero.php';

    return;
}
$ratio = (string) ($d['ratio'] ?? '') ?: '4:5';
$points = fluid_lines($d['points'] ?? '');
$text = trim((string) $d['text']);
$eager = ['eager' => true];
// Background „fluid“: a lava lamp – blobs rise, merge and part (SVG goo filter, light from above). The view box has
// room below the lowest blob for its motion and glow, as the mask of the lamp cuts off anything outside. Shown by CSS only
// in sections with .bg-fluid (display="none" keeps it hidden where the kit CSS is missing, e.g. the backend preview);
// motion only with .has-motion and without „Bewegung reduzieren“.
$goo = 'nv-goo-' . $b->titleId();
$lava = '<svg class="nv-lava" viewBox="0 0 400 480" display="none" aria-hidden="true" focusable="false"><defs>'
    . '<linearGradient id="' . e($goo) . '-c" gradientUnits="userSpaceOnUse" x1="0" y1="20" x2="0" y2="400">'
    . '<stop class="nv-lava__s1" offset="0"/><stop class="nv-lava__s2" offset=".55"/><stop class="nv-lava__s3" offset="1"/></linearGradient>'
    . '<filter id="' . e($goo) . '" x="-20%" y="-20%" width="140%" height="140%" color-interpolation-filters="sRGB">'
    . '<feGaussianBlur in="SourceGraphic" stdDeviation="16" result="blur"/>'
    . '<feColorMatrix in="blur" values="1 0 0 0 0  0 1 0 0 0  0 0 1 0 0  0 0 0 24 -10" result="goo"/>'
    . '<feGaussianBlur in="goo" stdDeviation="7" result="soft"/>'
    . '<feSpecularLighting in="soft" surfaceScale="7" specularConstant=".85" specularExponent="22" lighting-color="#fff" result="spec"><fePointLight x="120" y="-80" z="260"/></feSpecularLighting>'
    . '<feComposite in="spec" in2="goo" operator="in" result="shine"/>'
    . '<feComposite in="goo" in2="shine" operator="arithmetic" k1="0" k2="1" k3=".6" k4="0" result="lit"/>'
    . '<feGaussianBlur in="goo" stdDeviation="20" result="halo"/><feColorMatrix in="halo" values="1 0 0 0 0  0 1 0 0 0  0 0 1 0 0  0 0 0 .45 0" result="glow"/>'
    . '<feMerge><feMergeNode in="glow"/><feMergeNode in="lit"/></feMerge>'
    . '</filter></defs><g filter="url(#' . e($goo) . ')" fill="url(#' . e($goo) . '-c)">'
    . '<circle class="nv-lava__b nv-lava__b--1" cx="200" cy="330" r="92"/>'
    . '<circle class="nv-lava__b nv-lava__b--2" cx="150" cy="250" r="58"/>'
    . '<circle class="nv-lava__b nv-lava__b--3" cx="255" cy="215" r="50"/>'
    . '<circle class="nv-lava__b nv-lava__b--4" cx="205" cy="160" r="42"/>'
    . '<circle class="nv-lava__b nv-lava__b--5" cx="175" cy="170" r="30"/>'
    . '</g></svg>';
$eyebrow = trim((string) ($d['eyebrow'] ?? ''));

$textHtml = static function (string $titleClass = 'h1') use ($b, $d, $text, $points, $eyebrow, $v): string {
    $h = '';
    if ('' !== $eyebrow || is_editing()) {
        $h .= '<p class="' . ('type' === $v ? 'ncss-badge nv-hero__badge' : 'eyebrow') . '"' . $b->edit('eyebrow') . '>' . e($eyebrow) . '</p>';
    }
    $h .= '<h1 id="' . e($b->titleId()) . '" class="' . $titleClass . ' nv-hero__title"' . $b->edit('title') . '>' . fluid_title((string) $d['title']) . '</h1>';
    if ('' !== $text || is_editing()) {
        $h .= '<p class="ncss-text-lead nv-hero__lead"' . $b->edit('text') . '>' . nl2br(e($text), false) . '</p>';
    }

    return $h . fluid_buttons($b, 'nv-hero__actions') . fluid_checks($points, 'nv-hero__points');
};

if ('fullbleed' === $v):
    $vid = !empty($d['video']) ? media((string) $d['video']) : null;
    $vid = $vid && str_starts_with((string) $vid['mime'], 'video/') ? $vid : null;
    $overlay = in_array($d['overlay'] ?? '', ['strong', 'medium', 'gradient'], true) ? $d['overlay'] : 'strong';
    $poster = !empty($d['image']) ? media((string) $d['image']) : null;
    // Background video (fluid's js/hero-video.js): loads only on playback, plays only when visible and never with „Bewegung
    // reduzieren“, „Daten sparen“ or contrast mode – with a play/pause toggle (fluid_video_toggle(), WCAG 2.2.2).
    // Without JavaScript and while editing: only the still image.
?>
<div class="ncss-hero nv-hero nv-hero--bleed nv-hero--<?= e($overlay) ?>"<?= $vid ? ' data-hero-video-box' : '' ?>>
  <div class="ncss-hero-media" aria-hidden="true">
    <?= !empty($d['image']) ? img((string) $d['image'], '100vw', ['eager' => true, 'alt' => '']) : '' ?>
    <?php if ($vid): ?><video class="nv-hero__video" data-hero-video muted loop playsinline preload="none" disablepictureinpicture tabindex="-1" aria-hidden="true"<?= $poster ? ' poster="' . e(media_url($poster, 1600)) . '"' : '' ?>><source data-src="<?= e(media_url($vid)) ?>" type="<?= e((string) $vid['mime']) ?>"></video><?php endif ?>
  </div>
  <div class="ncss-hero-content ncss-hero-content--<?= 'gradient' === $overlay ? 'transparent' : 'filled' ?>">
    <?= $textHtml() ?>
  </div>
  <?= $vid ? fluid_video_toggle('nv-hero__toggle', (string) ($d['video_toggle'] ?? 'icon')) : '' ?>
</div>
<?php elseif ('type' === $v): ?>
<div class="wrap nv-hero nv-hero--type">
  <?= $lava ?>
  <div class="nv-hero__text"><?= $textHtml('nv-hero__display') ?></div>
  <?= fluid_image($d['image'] ?? null, '(min-width: 1280px) 1280px, 100vw', '21:9' === $ratio ? '21:9' : '16:9', 'nv-hero__media ncss-radius-lg', $eager) ?>
</div>
<?php elseif ('split' === $v):
    $media = fluid_image($d['image'] ?? null, '(min-width: 1080px) 600px, 100vw', $ratio, 'nv-hero__media', $eager);
?>
<div class="wrap">
  <div class="ncss-split-container">
    <div class="ncss-split nv-hero nv-hero--split<?= '' !== $media ? ' nv-hero--media' : '' ?>">
      <?= $lava ?>
      <div class="ncss-split-content nv-hero__text"><?= $textHtml() ?></div>
      <?php if ('' !== $media): ?><div class="ncss-split-media"><?= $media ?></div><?php endif ?>
    </div>
  </div>
</div>
<?php else:
    $media = 'compact' === $v ? '' : fluid_image($d['image'] ?? null, '(min-width: 1280px) 1280px, 100vw', '16:9', 'nv-hero__media', $eager);
?>
<div class="wrap nv-hero nv-hero--<?= e($v) ?>">
  <?= $lava ?>
  <div class="nv-hero__text"><?= $textHtml() ?></div>
  <?= $media ?>
</div>
<?php endif;
