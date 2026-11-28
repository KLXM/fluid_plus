<?php

use Klxm\Fluid\Block;
use Redaxo\Core\Translation\I18n;

/**
 * Tabs with <ncss-tabs> of NativeCSS (components/tabs.css, js/tabs.js, WAI-ARIA APG „Tabs“). Without JavaScript: a list
 * of jump links above the sections, each with its heading. „Reiter links“: .ncss-tabs--vertical (list on the left,
 * below each other when space is short). While editing: all sections below each other, headings editable.
 * @var Block $b  @var array $d
 */
$items = array_values(array_filter((array) $d['items'], static fn ($i) => '' !== trim((string) ($i['label'] ?? ''))));
$id = $b->domId();
$editing = is_editing();
$label = '' !== trim((string) $d['title']) ? strip_emphasis((string) $d['title']) : lt('Reiter');
?>
<div class="wrap">
  <?= fluid_head($b) ?>
  <?php if ($items): ?>
  <<?= $editing ? 'div' : 'ncss-tabs' ?> class="ncss-tabs ncss-tabs--slide nv-tabs<?= 'side' === $b->variant() ? ' ncss-tabs--vertical' : '' ?><?= $editing ? ' nv-tabs--edit' : '' ?>"<?= $editing ? '' : ' animate="fade"' ?>>
    <?php if (!$editing): ?>
    <div class="ncss-tabs-list" aria-label="<?= e($label) ?>">
      <?php foreach ($items as $i => $it): ?><a href="#<?= e("$id-tab-$i") ?>"><?= fluid_title((string) $it['label']) ?></a><?php endforeach ?>
    </div>
    <?php endif ?>
    <?php foreach ($items as $i => $it):
        $pic = !empty($it['image']) ? fluid_image((string) $it['image'], '(min-width: 1080px) 480px, 100vw', '4:3', 'nv-tabs__media') : '' ?>
    <section class="ncss-tabs-panel<?= '' !== $pic ? ' nv-tabs__panel--media' : '' ?>" id="<?= e("$id-tab-$i") ?>">
      <div class="nv-tabs__text">
        <h3 class="ncss-tabs-heading"<?= $b->edit("items.$i.label") ?>><?= fluid_title((string) $it['label']) ?></h3>
        <div class="prose"<?= $b->edit("items.$i.text", 'rich') ?>><?= rich((string) ($it['text'] ?? '')) ?></div>
      </div>
      <?= $pic ?>
    </section>
    <?php endforeach ?>
  </<?= $editing ? 'div' : 'ncss-tabs' ?>>
  <?php elseif ($editing): ?><p class="empty-hint"><?= I18n::msg('fluid_kit_empty_tabs') ?></p><?php endif ?>
</div>
