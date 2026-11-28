<?php

use Klxm\Fluid\Block;
use Redaxo\Core\MediaPool\Media;
use Redaxo\Core\Translation\I18n;

/**
 * Slider with <ncss-slideshow> of NativeCSS (components/slideshow.css, js/slideshow.js): scroll snap, swipeable and
 * scrollable without JavaScript; arrows and/or dots (native where the browser can, otherwise from the script), endless
 * (loop), crossfading (.ncss-slideshow--fade) and – only if enabled – automatic advancing with a pause button (stops on
 * hover/focus, never with „reduce motion“). Text on the slide: own layout (css/nv-slider.css). While editing: a plain
 * scrollable track without script. Variants: slide · fade. @var Block $b  @var array $d.
 */
$height = in_array($d['height'] ?? '', ['16:9', '21:9', '3:2', '4:3', 'screen'], true) ? $d['height'] : '16:9';
$fade = 'fade' === $b->variant();
$slides = [];
foreach (array_values((array) ($d['slides'] ?? [])) as $i => $s) {
    $file = (string) ($s['image'] ?? '');
    if ('' === $file || !str_starts_with((string) Media::get($file)?->type, 'image/')) {
        continue;
    }
    $slides[] = [
        'file' => $file, 'i' => $i,
        'eyebrow' => trim((string) ($s['eyebrow'] ?? '')), 'title' => trim((string) ($s['title'] ?? '')), 'text' => trim((string) ($s['text'] ?? '')),
        'button_label' => trim((string) ($s['button_label'] ?? '')), 'button_link' => trim((string) ($s['button_link'] ?? '')),
        'position' => in_array($s['position'] ?? '', ['bottom-left', 'bottom-center', 'center-left', 'center', 'top-left'], true) ? $s['position'] : 'bottom-left',
        'overlay' => in_array($s['overlay'] ?? '', ['dark', 'light', 'box', 'none'], true) ? $s['overlay'] : 'dark',
    ];
}
$total = count($slides);
$editing = is_editing();
$title = trim((string) ($d['title'] ?? ''));
$hTag = '' !== $title ? 'h3' : 'h2';
$bleed = 'screen' === $height;
$arrows = !empty($d['arrows']) && $total > 1;
$dots = !empty($d['dots']) && $total > 1;
$cls = ['ncss-slideshow', 'nv-slider', 'nv-slider--h-' . str_replace(':', '-', $height)];
if ($bleed) {
    $cls[] = 'nv-slider--bleed';
}
if (!$editing) {
    if ($fade) {
        $cls[] = 'ncss-slideshow--fade';
    }
    $cls[] = match (true) {
        $arrows && $dots => 'ncss-slideshow--controls',
        $arrows => 'ncss-slideshow--arrows',
        $dots => 'ncss-slideshow--dots',
        default => '',
    };
}
$attrs = '';
if (!$editing && $total > 1) {
    $attrs .= !empty($d['loop']) ? ' loop' : '';
    $attrs .= !empty($d['autoplay']) ? ' autoplay="' . max(4, (int) ($d['interval'] ?? 6)) * 1000 . '"' : '';
}
$labels = ['prev' => lt('Vorherige Folie'), 'next' => lt('Nächste Folie'), 'dots' => lt('Folie wählen'), 'dot' => lt('Folie {n} von {total}', ['n' => '{n}', 'total' => '{total}']),
    'play' => lt('Automatisches Weiterblättern starten'), 'pause' => lt('Automatisches Weiterblättern anhalten')];
$sizes = $bleed ? '100vw' : '(min-width: 1280px) 1200px, 100vw';
$tag = $editing ? 'div' : 'ncss-slideshow';
$head = fluid_head($b);
?>
<?php if ($bleed): ?><?php if ('' !== $head): ?><div class="wrap"><?= $head ?></div><?php endif ?>
<?php else: ?><div class="wrap">
  <?= $head ?>
<?php endif ?>
  <?php if ($slides): ?>
  <<?= $tag ?> class="<?= e(implode(' ', array_filter($cls))) ?>"<?= $attrs ?>
       role="region" aria-roledescription="<?= e(lt('Karussell')) ?>" aria-label="<?= e('' !== $title ? lt('Bildfolge: {title}', ['title' => strip_emphasis($title)]) : lt('Bilder')) ?>">
    <ul class="ncss-slideshow-track ncss-slideshow-track--no-scrollbar" tabindex="0" aria-label="<?= e(lt('Bilder')) ?>"<?php foreach ($labels as $k => $v): ?> data-label-<?= $k ?>="<?= e($v) ?>"<?php endforeach ?>>
      <?php foreach ($slides as $n => $s): $p = 'slides.' . $s['i'];
      $hasText = '' !== $s['eyebrow'] || '' !== $s['title'] || '' !== $s['text'] || '' !== $s['button_label'] ?>
      <li class="ncss-slideshow-item nv-slide nv-slide--<?= e($s['position']) ?> nv-slide--ov-<?= e($hasText ? $s['overlay'] : 'none') ?>"
          role="group" aria-roledescription="<?= e(lt('Folie')) ?>" aria-label="<?= e(lt('{n} von {total}', ['n' => $n + 1, 'total' => $total])) ?>">
        <div class="nv-slide__media"><?= img($s['file'], $sizes, ['ratio' => $bleed ? null : $height, 'eager' => 0 === $n && Block::firstImage()]) ?></div>
        <?php if ($hasText): ?>
        <div class="nv-slide__body<?= $bleed ? ' wrap' : '' ?>"><div class="nv-slide__box">
          <?php if ('' !== $s['eyebrow']): ?><p class="nv-slide__eyebrow"<?= $b->edit("$p.eyebrow") ?>><?= e($s['eyebrow']) ?></p><?php endif ?>
          <?php if ('' !== $s['title']): ?><<?= $hTag ?> class="nv-slide__title"<?= $b->edit("$p.title") ?>><?= fluid_title($s['title']) ?></<?= $hTag ?>><?php endif ?>
          <?php if ('' !== $s['text']): ?><p class="nv-slide__text"<?= $b->edit("$p.text", 'lines') ?>><?= nl2br(e($s['text']), false) ?></p><?php endif ?>
          <?php if ('' !== $s['button_label'] && '' !== $s['button_link']): ?><p class="nv-slide__cta"><a class="btn btn--primary" <?= fluid_link_attrs($s['button_link']) ?>><span<?= $b->edit("$p.button_label") ?>><?= e($s['button_label']) ?></span></a></p><?php endif ?>
        </div></div>
        <?php endif ?>
      </li>
      <?php endforeach ?>
    </ul>
  </<?= $tag ?>>
  <?php elseif ($editing): ?>
  <p class="empty-hint"><?= I18n::msg('fluid_kit_empty_slider') ?></p>
  <?php endif ?>
<?php if (!$bleed): ?></div><?php endif ?>
