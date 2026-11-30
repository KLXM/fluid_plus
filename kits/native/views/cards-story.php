<?php

use Klxm\Fluid\Block;
use Klxm\Fluid\InlineStyle;
use Klxm\Fluid\Kit;

/**
 * Cards as scroll storytelling in the kit „NativeCSS“ (website only; while editing cards.php shows a plain grid):
 *   stack   „Gestapelt“ – one stage stays pinned, the cards slide over each other (components/scroll-stack.css; without
 *           animation-timeline the JS fallback, with reduced motion simply one below the other)
 *   scroll  „Querlauf“ – the row moves sideways while scrolling down (components/scroll-horizontal.css + js; without
 *           support or with reduced motion a swipeable row)
 * @var Block $b  @var array $d  @var string $v
 */
$items = array_values(array_filter((array) ($d['items'] ?? []), static fn ($i) => '' !== trim((string) ($i['title'] ?? ''))));
if ([] === $items) {
    return;
}
$tag = fluid_htag($d);
$ratio = (string) ($d['ratio'] ?? '') ?: '3:2';
$card = static function (array $it, int $i, string $class, string $sizes) use ($b, $tag, $ratio): string {
    $link = trim((string) ($it['link'] ?? ''));
    $label = trim((string) ($it['link_label'] ?? ''));
    $pic = fluid_image(!empty($it['image']) ? (string) $it['image'] : null, $sizes, $ratio);
    $h = '<article class="' . e($class) . '">';
    if ('' !== $pic) {
        $h .= '<div class="nv-story-card__media">' . $pic . '</div>';
    }
    $h .= '<div class="nv-story-card__body">';
    if ('' !== trim((string) ($it['eyebrow'] ?? ''))) {
        $h .= '<p class="nv-card__eyebrow">' . e($it['eyebrow']) . '</p>';
    }
    $h .= '<' . $tag . ' class="nv-story-card__title">' . e((string) $it['title']) . '</' . $tag . '>';
    if ('' !== trim((string) ($it['text'] ?? ''))) {
        $h .= '<p class="nv-story-card__text">' . nl2br(e((string) $it['text']), false) . '</p>';
    }
    if ('' !== $link) {
        $h .= '<p class="nv-story-card__more"><a class="ncss-btn ncss-btn--secondary" ' . fluid_link_attrs($link) . '>' . e('' !== $label ? $label : lt('Mehr erfahren')) . '</a></p>';
    }

    return $h . '</div></article>';
};
?>
<div class="wrap"><?= fluid_head($b) ?></div>
<?php if ('stack' === $v):
    Kit::active()->markUsed('cards', '@stack'); ?>
<div class="ncss-stack-section nv-stack <?= e(InlineStyle::class('--ncss-stack-count:' . count($items))) ?>">
  <div class="ncss-stack-stage">
    <?php foreach ($items as $i => $it): ?>
    <?= $card($it, $i, 'ncss-stack-card nv-story-card ' . InlineStyle::class('--ncss-stack-index:' . $i), '(min-width: 1080px) 440px, 90vw') ?>
    <?php endforeach ?>
  </div>
</div>
<?php else:
    Kit::active()->markUsed('cards', '@scroll'); ?>
<section class="ncss-scroll-horizontal nv-hscroll" data-ncss-scroll-horizontal aria-label="<?= e((string) ($d['title'] ?? '') ?: lt('Karten')) ?>">
  <div class="ncss-scroll-horizontal-viewport">
    <div class="ncss-scroll-horizontal-track" role="list">
      <?php foreach ($items as $i => $it): ?>
      <div role="listitem"><?= $card($it, $i, 'nv-story-card nv-story-card--h ncss-border ncss-radius-lg', '(min-width: 1080px) 420px, 80vw') ?></div>
      <?php endforeach ?>
    </div>
  </div>
</section>
<?php endif ?>
