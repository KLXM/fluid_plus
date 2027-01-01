<?php
/**
 * Downloads – single files or all files of a media category (media pool). PDFs optionally with „Ansehen“.
 * Download list of NativeCSS (components/downloads.css), rendered on the server – js/downloads.js (JSON source) is
 * not needed. Each link has a unique name with type, title and size (WCAG 2.4.4).
 * @var Block $b  @var array $d
 */
use Klxm\Fluid\Block;
use Redaxo\Core\MediaPool\Media;
use Redaxo\Core\MediaPool\MediaCategory;
use Redaxo\Core\Translation\I18n;

$rows = [];
if (($d['source'] ?? 'manual') === 'collection' && '' !== (string) ($d['collection'] ?? '')) {
    $cat = MediaCategory::get((int) $d['collection']);
    foreach ($cat ? $cat->getMedia() : [] as $m) {
        $rows[] = ['m' => $m, 'label' => $m->title ?: $m->originalFileName, 'note' => '', 'path' => null];
    }
} else {
    foreach ($d['files'] as $i => $f) {
        $m = !empty($f['file']) ? Media::get((string) $f['file']) : null;
        if (!$m && !is_editing()) {
            continue;
        }
        $rows[] = ['m' => $m, 'label' => trim((string) ($f['label'] ?? '')) ?: ($m ? ($m->title ?: $m->originalFileName) : I18n::rawMsg('fluid_kit_choose_file')),
            'note' => (string) ($f['note'] ?? ''), 'path' => "files.$i.label"];
    }
}
?>
<div class="wrap">
  <?= fluid_head($b) ?>
  <?php if ($rows): ?>
  <div class="ncss-downloads">
    <ul class="ncss-downloads-list" role="list">
      <?php foreach ($rows as $row): $m = $row['m'];
      $type = $m ? strtoupper($m->getExtension()) : '';
      $size = $m ? $m->getFormattedSize() : '';
      $pdf = $m && 'application/pdf' === $m->type;
      $name = strip_emphasis((string) $row['label']) ?>
      <li class="ncss-downloads-item">
        <span class="ncss-downloads-type" aria-hidden="true"><?= e('' !== $type ? $type : '↓') ?></span>
        <div class="ncss-downloads-body">
          <p class="ncss-downloads-title"<?= $row['path'] ? $b->edit($row['path']) : '' ?>><?= fluid_title((string) $row['label']) ?></p>
          <?php if ('' !== trim($row['note'])): ?><p class="ncss-text-sm ncss-text-muted"><?= e($row['note']) ?></p><?php endif ?>
          <?php if ('' !== $size): ?><p class="ncss-text-sm ncss-text-muted"><?= e($size) ?></p><?php endif ?>
        </div>
        <?php if ($m): ?>
        <span class="nv-downloads-actions">
          <?php if ($pdf && !empty($d['show_viewer'])): ?><a class="ncss-btn ncss-btn--ghost ncss-downloads-action" href="<?= e($m->getUrl()) ?>" target="_blank" rel="noopener" aria-label="<?= e(lt('Ansehen') . ': ' . $name . ' ' . \Klxm\Fluid\Accessibility::newWindow()) ?>"><?= e(lt('Ansehen')) ?></a><?php endif ?>
          <a class="ncss-btn ncss-btn--secondary ncss-downloads-action" href="<?= e($m->getUrl()) ?>" download aria-label="<?= e(lt('Herunterladen') . ': ' . $name . ', ' . $type . ', ' . $size) ?>"><?= e(lt('Herunterladen')) ?></a>
        </span>
        <?php endif ?>
      </li>
      <?php endforeach ?>
    </ul>
  </div>
  <?php elseif (is_editing()): ?><p class="empty-hint"><?= I18n::msg('fluid_kit_empty_downloads') ?></p><?php endif ?>
</div>
