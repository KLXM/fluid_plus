<?php

use Klxm\Fluid\Block;
use Klxm\Fluid\Kit;
use Klxm\VideoEditor\VideoEditor;
use Klxm\VideojsBase\Player;
use Redaxo\Core\Language\Language;
use Redaxo\Core\MediaManager\MediaManager;
use Redaxo\Core\MediaPool\Media;
use Redaxo\Core\Translation\I18n;

/**
 * Video & audio in the kit „NativeCSS“ – player: Video.js (klxm/videojs), stylesheet and module only on pages with a player:
 *   wide/text/cinema  own video file (web versions, poster and subtitles from video_editor or the block), YouTube/Vimeo
 *                     with consent_kit in its placeholder, otherwise fluid's two-click solution. Markup: fluid_video_embed().
 *   audio             cover, one player per file (chapters as track), title and artist above each player.
 * Colours: --videojs-* from the kit tokens (css/native.css), the design page of Video.js can override them.
 * @var Block $b  @var array $d
 */
if ('audio' === $b->variant()):
    $tracks = fluid_audio_tracks((array) ($d['audio'] ?? []));
    $cover = !empty($d['poster']) ? media((string) $d['poster']) : null;
    $coverUrl = $cover ? media_url($cover, 600) : '';
    $lang = Language::getCurrent()->code;
?>
<div class="wrap nv-audio">
  <?= fluid_head($b) ?>
  <?php if ($tracks): ?>
  <figure class="nv-audio__fig<?= '' !== $coverUrl ? ' nv-audio__fig--cover' : '' ?>">
    <?php if ('' !== $coverUrl): ?><img class="nv-audio__cover" src="<?= e($coverUrl) ?>" alt=""><?php endif ?>
    <ol class="nv-audio__list" role="list">
      <?php foreach ($tracks as $t):
          $player = Player::for($t['url'])->title(trim($t['title'] . ('' !== $t['artist'] ? ' – ' . $t['artist'] : '')))->audio()->preload('metadata');
          if ('' !== $t['chapters']) {
              $player->chapters($t['chapters'], $lang, lt('Kapitel'));
          } ?>
      <li class="nv-audio__item">
        <p class="nv-audio__title"><?= e($t['title']) ?><?php if ('' !== $t['artist']): ?> <span class="nv-audio__artist"><?= e($t['artist']) ?></span><?php endif ?></p>
        <?= $player->html() ?>
      </li>
      <?php endforeach ?>
    </ol>
    <?php if ('' !== trim(strip_tags((string) ($d['audio_transcript'] ?? '')))): ?>
    <details class="vtranscript"><summary><?= e(lt('Text zum Audio')) ?></summary><div class="vtranscript__body prose"><?= rich((string) $d['audio_transcript']) ?></div></details>
    <?php endif ?>
    <?php if ('' !== trim((string) $d['caption']) || is_editing()): ?><figcaption class="video__cap"<?= $b->edit('caption') ?>><?= fluid_title((string) $d['caption']) ?></figcaption><?php endif ?>
  </figure>
  <?php elseif (is_editing()): ?><p class="empty-hint"><?= I18n::msg('fluid_kit_empty_audio') ?></p><?php endif ?>
</div>
<?php return; endif;

// „Video mit Morphing beim Scrollen“ (this kit only): own file muted in a loop in .ncss-morph, play/pause toggle and
// loading/pausing as with the background video (fluid_video_toggle(), js/hero-video.js: never with reduced motion/data saver).
// The class ncss-video-bg-toggle makes NativeCSS's morph.css carry the toggle along with the media's corner.
// While editing and without own file: like „Video mit Text daneben“.
if ('morph' === $b->variant()) {
    $mv = !empty($d['video_file']) ? media((string) $d['video_file']) : null;
    $mv = $mv && str_starts_with((string) $mv['mime'], 'video/') ? $mv : null;
    if ($mv && !is_editing()) {
        Kit::active()->markUsed('video', '@morph');
        $mm = MediaManager::class;
        $posterFile = (string) ($d['poster'] ?? '');
        $posterUrl = '' !== $posterFile && Media::get($posterFile) ? $mm::getUrl('fluid_poster', $posterFile) : (class_exists(VideoEditor::class) ? (string) VideoEditor::frameUrl((string) $mv['file']) : '');
        echo '<div class="wrap nv-morph"><div class="ncss-morph ncss-morph--card"><div class="ncss-morph-stage">'
            . '<div class="ncss-morph-media nv-morph__media" data-hero-video-box><video data-hero-video muted loop playsinline preload="none" disablepictureinpicture tabindex="-1" aria-hidden="true"' . ('' !== $posterUrl ? ' poster="' . e($posterUrl) . '"' : '') . '>'
            . '<source data-src="' . e(media_url($mv)) . '" type="' . e((string) $mv['mime']) . '"></video>' . fluid_video_toggle('ncss-video-bg-toggle nv-morph__toggle') . '</div>'
            . '<div class="ncss-morph-content">' . fluid_head($b)
            . ('' !== trim(strip_tags((string) $d['text'])) ? '<div class="prose">' . rich((string) $d['text']) . '</div>' : '')
            . ('' !== trim((string) $d['caption']) ? '<p class="video__cap">' . fluid_title((string) $d['caption']) . '</p>' : '')
            . '</div></div></div></div>';

        return;
    }
}

// Video: Video.js for own files (and YouTube/Vimeo with consent_kit), see fluid_video_embed()
$embed = fluid_video_embed((string) $d['video_url'], (string) $d['video_file'], (string) $d['poster'], (string) ($d['ratio'] ?: '16-9'), strip_emphasis(trim((string) $d['title'])),
    (array) ($d['tracks'] ?? []), !empty($d['cc_on']), !empty($d['transcript']));
$v = 'morph' === $b->variant() ? 'text' : (in_array($b->variant(), ['wide', 'text', 'cinema'], true) ? $b->variant() : 'wide');
$fig = '<figure class="video">' . $embed
    . (('' !== trim((string) $d['caption']) || is_editing()) ? '<figcaption class="video__cap"' . $b->edit('caption') . '>' . fluid_title((string) $d['caption']) . '</figcaption>' : '')
    . '</figure>' . fluid_caption_hint($d);
?>
<?php if ('text' === $v): ?>
<div class="wrap video-split">
  <div class="video-split__text">
    <?= fluid_head($b) ?>
    <?php if ('' !== trim(strip_tags((string) $d['text'])) || is_editing()): ?><div class="prose"<?= $b->edit('text', 'rich') ?>><?= rich((string) $d['text']) ?></div><?php endif ?>
  </div>
  <?= $fig ?>
</div>
<?php else: ?>
<div class="wrap<?= 'cinema' === $v ? ' video-cinema' : '' ?>">
  <?= fluid_head($b, 'cinema' === $v ? 'sec-head--center' : '') ?>
  <?= $fig ?>
</div>
<?php endif;
