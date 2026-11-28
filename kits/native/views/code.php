<?php

use Klxm\Fluid\Block;

/**
 * Code – one or more files as a code sample, output escaped (no HTML from the field). Code block of NativeCSS
 * (components/code-block.css, js/code-block.js): copy button, highlighting with Prism (vendor/prismjs of NativeCSS) for
 * HTML, CSS, JavaScript and terminal; other languages stay plain text. File name above it.
 * @var Block $b  @var array $d
 */
$langs = ['php' => 'PHP', 'bash' => 'Terminal', 'env' => '.env', 'json' => 'JSON', 'yaml' => 'YAML', 'html' => 'HTML', 'css' => 'CSS', 'js' => 'JavaScript', 'text' => 'Text'];
// Prism grammars of NativeCSS (markup, css, clike, javascript, bash) – the rest without highlighting
$prism = ['bash' => 'bash', 'env' => 'bash', 'html' => 'markup', 'css' => 'css', 'js' => 'javascript', 'json' => 'javascript'];
$items = array_values(array_filter((array) ($d['items'] ?? []), static fn ($i) => '' !== trim((string) ($i['code'] ?? ''))));
?>
<div class="wrap">
  <?= fluid_head($b) ?>
  <div class="nv-code-files">
    <?php foreach ($items as $i => $it): $lang = (string) ($it['lang'] ?? 'text');
    $file = trim((string) ($it['file'] ?? '')) ?>
    <figure class="nv-code">
      <figcaption class="nv-code__head">
        <span class="nv-code__file"<?= $b->edit("items.$i.file") ?>><?= e('' !== $file ? $file : ($langs[$lang] ?? $lang)) ?></span>
        <?php if ('' !== $file && $file !== ($langs[$lang] ?? $lang)): ?><span class="nv-code__lang"><?= e($langs[$lang] ?? $lang) ?></span><?php endif ?>
      </figcaption>
      <pre><code class="language-<?= e($prism[$lang] ?? 'none') ?>" tabindex="0"><?= e(rtrim((string) $it['code'])) ?></code></pre>
    </figure>
    <?php endforeach ?>
  </div>
  <?php if ('' !== trim((string) ($d['note'] ?? ''))): ?><p class="nv-code__note"<?= $b->edit('note') ?>><?= e($d['note']) ?></p><?php endif ?>
</div>
