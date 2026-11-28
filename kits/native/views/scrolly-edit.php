<?php

use Klxm\Fluid\Block;
use Klxm\Fluid\Kit;
use Redaxo\Core\Translation\I18n;

/**
 * Scrollytelling while editing (kit „NativeCSS“): no pinned stage, no script – each section in a row with its own image
 * beside it, so every text and every image can be edited in place. Sections without an image show where the previous
 * image keeps standing.
 * @var Block $b  @var array $d
 */
$ratio = (string) ($d['ratio'] ?? '') ?: '4:5';
$items = array_values((array) ($d['items'] ?? []));
$tag = fluid_htag($d);
$right = 'right' === $b->variant();
?>
<div class="wrap nv-scrolly-edit<?= $right ? ' nv-scrolly-edit--right' : '' ?>">
  <?= fluid_head($b) ?>
  <?php if ($items): ?>
  <ol class="nv-scrolly-edit__steps" role="list">
    <?php foreach ($items as $i => $it): ?>
    <li class="nv-scrolly-edit__step">
      <div class="nv-scrolly-edit__media">
        <?php if (!empty($it['image'])): ?><?= fluid_image((string) $it['image'], '(min-width: 1080px) 420px, 90vw', 'auto' === $ratio ? '' : $ratio, 'nv-scrolly-edit__img') ?>
        <?php else: ?><p class="nv-scrolly-edit__keep"><?= e(lt('Bild bleibt vom vorigen Abschnitt')) ?></p><?php endif ?>
      </div>
      <div class="nv-scrolly-edit__body">
        <span class="nv-scrolly-edit__num" aria-hidden="true"><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
        <p class="eyebrow"<?= $b->edit("items.$i.eyebrow") ?>><?= fluid_title((string) ($it['eyebrow'] ?? '')) ?></p>
        <<?= $tag ?> class="nv-scrolly__title"<?= $b->edit("items.$i.title") ?>><?= fluid_title((string) ($it['title'] ?? '')) ?></<?= $tag ?>>
        <?php $text = (string) ($it['text'] ?? '');
        if ('' === trim($text) || fluid_is_plain_text($text)): ?><p<?= $b->edit("items.$i.text") ?>><?= nl2br(fluid_title($text), false) ?></p>
        <?php else: Kit::active()->markUsed('@rich') ?><div class="prose"<?= $b->edit("items.$i.text", 'rich') ?>><?= fluid_rich_below(rich($text), (int) $tag[1]) ?></div><?php endif ?>
      </div>
    </li>
    <?php endforeach ?>
  </ol>
  <?php else: ?><p class="empty-hint"><?= I18n::msg('fluid_kit_empty_scrolly') ?></p><?php endif ?>
</div>
