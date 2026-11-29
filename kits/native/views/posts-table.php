<?php
/**
 * Element „Beiträge“ with a news table as source (RecordNews, from views/posts.php): list as cards · list · featured
 * and the detail view of a post on the same page (/seite/titel-ID). Same markup as the posts of a news area (pages).
 * Edit mode: „+ Neuer Beitrag“ creates a record, drafts and scheduled posts are visible and marked; in the detail view
 * title, short text, date, author, tags and image are edited on the page, the content as blocks, status and versions
 * in the bar above (fluid's general record parts).
 * @var Block $b  @var array $d  @var NewsTable $t  @var string $layout
 */
use Klxm\Fluid\Block;
use Klxm\Fluid\Data\RecordApi;
use Klxm\Fluid\Data\RecordBlocks;
use Klxm\Fluid\Data\RecordInline;
use Klxm\Fluid\Data\YFormBridge;
use Klxm\Fluid\Live;
use Klxm\FluidPlus\News\News;
use Klxm\FluidPlus\News\Records\NewsTable;
use Klxm\FluidPlus\News\Records\RecordNews;
use Klxm\FluidPlus\News\Records\RecordPost;
use Redaxo\Core\Content\Article;
use Redaxo\Core\Filesystem\Url;
use Redaxo\Core\Http\Request;
use Redaxo\Core\Http\Response;
use Redaxo\Core\Language\Language;
use Redaxo\Core\Translation\I18n;

$lang = Language::getCurrentId();
$here = Url::article($b->articleId, $lang);
$preview = YFormBridge::canPreview($t);
$editing = is_editing() && $preview;
$badge = static fn (RecordPost $p) => 'online' === $p->state || !$editing ? ''
    : ' <span class="fluid-record-badge fluid-record-badge--' . e($p->state) . '">' . e('draft' === $p->state ? I18n::rawMsg('fluid_status_draft') : I18n::rawMsg('fluid_record_scheduled', fluid_date($p->date))) . '</span>';

// ------------------------------------------------------------------ Detail view
$entry = Request::get('eintrag', 'int', 0);
if ($entry > 0) {
    $p = RecordNews::post($t, $entry, $preview, $lang);
    if (null === $p) {
        Response::setStatus(Response::HTTP_NOT_FOUND);
        echo '<div class="wrap"><p class="dl-empty">' . e(lt('Diesen Eintrag gibt es nicht mehr.')) . ' <a href="' . e($here) . '">' . e(lt('Zur Übersicht')) . '</a></p></div>';

        return;
    }
    $r = $p->record;
    $in = static fn (string $f) => $t->hasField($f) ? RecordInline::attrs($t, $r, $t->getField($f)) : '';
    $img = '' !== $p->image ? img($p->image, '(min-width: 1280px) 1200px, 100vw', ['eager' => true]) : '';
    $imgIn = $in('image');
    $imgBtn = '' !== $imgIn ? '<button type="button" class="fdl-recimg"' . $imgIn . '>' . e('' !== $img ? I18n::rawMsg('fluid_kit_change_image') : I18n::rawMsg('fluid_kit_choose_image')) . '</button>' : '';
    $tags = '';
    foreach ($p->tags as $tag) {
        $tags .= '<li><a href="' . e($here . '?tag=' . rawurlencode(News::tagSlug($tag))) . '">' . e($tag) . '</a></li>';
    }
    [$older, $newer] = RecordNews::neighbors($p);
    $nav = static fn (?RecordPost $n, string $label, string $cls) => $n
        ? '<a class="post-nav__link ' . $cls . '" href="' . e($n->url) . '"><span class="post-nav__label">' . e(lt($label)) . '</span><span class="post-nav__title">' . e($n->title) . '</span></a>'
        : '<span></span>';
    $page = Article::get($b->articleId, $lang);
    ?>
<article class="post-detail">
  <header class="post-head"><div class="wrap">
    <p class="post-head__back"><a href="<?= e($here) ?>">← <?= e($page->name ?? lt('Zur Übersicht')) ?></a></p>
    <?= RecordApi::bar($t, $r) ?>
    <h1 class="h1 post-head__title"<?= $in('title') ?>><?= e($p->title) ?></h1>
    <p class="post-head__meta"><time datetime="<?= e($p->date->format('Y-m-d')) ?>"<?= $in('date') ?>><?= e(fluid_date($p->date)) ?></time><?php if ('' !== $p->author || '' !== $in('author')): ?> · <span class="post-author"<?= $in('author') ?>><?= e($p->author) ?></span><?php endif ?><?= $badge($p) ?></p>
    <?php if ('' !== $tags): ?><ul class="post-tags" role="list"><?= $tags ?></ul><?php endif ?>
    <?php if ($editing): ?><p class="post-head__tags-edit"<?= $in('tags') ?>><?= e(implode(', ', $p->tags)) ?></p><?php endif ?>
    <?php if ('' !== $p->excerpt || '' !== $in('teaser')): ?><p class="post-lead__text"<?= $in('teaser') ?>><?= e($p->excerpt) ?></p><?php endif ?>
    <?php if ('' !== $img): ?><div class="post-head__img ratio-16-9"><?= $img ?><?= $imgBtn ?></div><?php elseif ('' !== $imgBtn): ?><p class="df-img-empty"><?= $imgBtn ?></p><?php endif ?>
  </div></header>
  <?php if ($t->hasField('content')): ?><div class="df-blocks"><?= RecordBlocks::render($t, $r, $t->getField('content'), $b->articleId) ?></div><?php endif ?>
  <?php if ($older || $newer): ?>
  <nav class="post-nav" aria-label="<?= e(lt('Weitere Beiträge')) ?>"><div class="wrap post-nav__grid"><?= $nav($older, 'Älterer Beitrag', 'post-nav__link--prev') . $nav($newer, 'Neuerer Beitrag', 'post-nav__link--next') ?></div></nav>
  <?php endif ?>
</article>
<?php
    return;
}

// ------------------------------------------------------------------ List
$limit = max(1, min(60, (int) ($d['limit'] ?? 9) ?: 9));
$pager = !empty($d['pager']);
$pageNo = $pager ? max(1, Request::get('seite', 'int', 1)) : 1;
$tag = !empty($d['tags']) ? preg_replace('~[^a-z0-9-]~', '', Request::get('tag', 'string', '')) : '';
$res = RecordNews::posts($t, ['limit' => $limit, 'offset' => ($pageNo - 1) * $limit, 'tag' => $tag, 'drafts' => $editing, 'language' => $lang]);
$q = static fn (array $p) => $here . ([] !== ($p = array_filter($p)) ? '?' . http_build_query($p) : '') . '#' . $b->domId();
$cols = ['s' => 4, 'm' => 3, 'l' => 2][$d['size'] ?? 'm'] ?? 3;
$top = null === $b->prev;
$pageH1 = $top && '' === trim((string) ($d['title'] ?? '')) ? '<h1 class="h1 dl-head">' . e(Article::getCurrent()?->name ?? '') . '</h1>' : '';
$hTag = !$top && '' !== trim((string) ($d['title'] ?? '')) ? 'h3' : 'h2';
$posts = $res['posts'];
$first = 'featured' === $layout && 1 === $pageNo && $posts ? array_shift($posts) : null;
$meta = static fn (RecordPost $p, bool $author = true) => '<time datetime="' . e($p->date->format('Y-m-d')) . '">' . e(fluid_date($p->date)) . '</time>'
    . ($author && '' !== $p->author ? ' · <span class="post-author">' . e($p->author) . '</span>' : '');
$card = static function (RecordPost $p, string $sizes) use ($hTag, $meta, $badge) {
    $img = '' !== $p->image ? img($p->image, $sizes, ['ratio' => '16:10']) : '';

    return '<li class="dl-item post-card">'
        . ('' !== $img ? '<div class="dl-img ratio-16-10">' . $img . '</div>' : '')
        . '<div class="dl-body"><p class="dl-meta">' . $meta($p, false) . $badge($p) . '</p>'
        . '<' . $hTag . ' class="dl-name"><a href="' . e($p->url) . '" class="dl-link">' . e($p->title) . '</a></' . $hTag . '>'
        . ('' !== $p->excerpt ? '<div class="dl-f dl-clamp dl-clamp-3"><p>' . e($p->excerpt) . '</p></div>' : '')
        . '</div></li>';
};
$pages = (int) ceil($res['total'] / $limit);
$reload = ($pager && $pages > 1) || !empty($d['tags']) ? Live::region($b) : '';
?>
<div class="wrap dl dl--<?= e('list' === $layout ? 'list' : 'cards') ?> posts posts--<?= e($layout) ?>"<?= $reload ?>>
  <?= '' !== $pageH1 ? $pageH1 : fluid_head($b, 'dl-head', $top ? 'h1' : 'h2') ?>
  <?php if (!empty($d['tags']) && ($all = RecordNews::tags($t))): ?>
  <ul class="post-tags post-tags--filter" role="list" aria-label="<?= e(lt('Nach Schlagwort filtern')) ?>">
    <li><a href="<?= e($q([])) ?>" data-live-nav<?= '' === $tag ? ' aria-current="true"' : '' ?>><?= e(lt('Alle')) ?></a></li>
    <?php foreach ($all as $slug => [$name, $n]): ?><li><a href="<?= e($q(['tag' => $slug])) ?>" data-live-nav<?= $slug === $tag ? ' aria-current="true"' : '' ?>><?= e($name) ?> <span class="post-tags__n"><?= $n ?></span></a></li><?php endforeach ?>
  </ul>
  <?php endif ?>
  <?php if ($editing): ?>
  <p class="posts-new"><button type="button" class="btn btn--primary btn--sm" data-fluid-new-record="<?= e($t->definition->name) ?>" data-field="title" data-label="<?= e(I18n::rawMsg('fluid_kit_new_post')) ?>">+ <?= e(I18n::rawMsg('fluid_kit_new_post')) ?></button></p>
  <?php endif ?>
  <?php if (!$res['posts']): ?>
  <p class="dl-empty"><?= e(trim((string) ($d['empty_text'] ?? '')) ?: lt('Noch keine Beiträge.')) ?></p>
  <?php else: ?>
  <?php if ($first): $img = '' !== $first->image ? img($first->image, '(min-width: 1080px) 700px, 100vw', ['ratio' => '16:9']) : '' ?>
  <article class="post-lead">
    <?php if ('' !== $img): ?><div class="post-lead__img ratio-16-9"><?= $img ?></div><?php endif ?>
    <div class="post-lead__body">
      <p class="dl-meta"><?= $meta($first) . $badge($first) ?></p>
      <<?= $hTag ?> class="h2 post-lead__title"><a href="<?= e($first->url) ?>" class="dl-link"><?= e($first->title) ?></a></<?= $hTag ?>>
      <?php if ('' !== $first->excerpt): ?><p class="post-lead__text"><?= e($first->excerpt) ?></p><?php endif ?>
    </div>
  </article>
  <?php endif ?>
  <?php if ($posts): ?>
  <ul class="dl-items<?= 'list' !== $layout ? ' dl-cols-' . $cols : '' ?>" role="list">
    <?php foreach ($posts as $p) {
    echo $card($p, 'list' === $layout ? '(min-width: 1080px) 320px, 40vw' : '(min-width: 1080px) 400px, 100vw');
    } ?>
  </ul>
  <?php endif ?>
  <?php endif ?>
  <?php if ($pager && $pages > 1): ?>
  <nav class="posts-pager" aria-label="<?= e(lt('Blättern')) ?>">
    <?php if ($pageNo > 1): ?><a href="<?= e($q(['tag' => $tag, 'seite' => $pageNo > 2 ? $pageNo - 1 : null])) ?>" data-live-nav rel="prev">← <?= e(lt('Neuere')) ?></a><?php else: ?><span></span><?php endif ?>
    <span class="posts-pager__n" data-live-count><?= e(lt('Seite {n} von {total}', ['n' => $pageNo, 'total' => $pages])) ?></span>
    <?php if ($pageNo < $pages): ?><a href="<?= e($q(['tag' => $tag, 'seite' => $pageNo + 1])) ?>" data-live-nav rel="next"><?= e(lt('Ältere')) ?> →</a><?php else: ?><span></span><?php endif ?>
  </nav>
  <?php endif ?>
  <?php if ('' !== trim((string) ($d['more'] ?? ''))): ?><p class="posts-more"><a class="btn" <?= fluid_link_attrs((string) $d['more']) ?>><?= e(lt('Alle Beiträge')) ?> →</a></p><?php endif ?>
</div>
<?= '' !== $reload ? Live::assets() : '' ?>
