<?php

use Redaxo\Core\Translation\I18n;
use Klxm\Fluid\Kit;

// The former kit „fluid“ has gone up in NativeCSS: its definition (base.php – blocks, text formats, style editor,
// asset mapping) is the base; NativeCSS lays its own over it (Kit::merge as for an inheriting kit).
$parent = (static fn (): array => require __DIR__ . '/base.php')();

/*
 * Kit „NativeCSS“ – inherits from kit fluid ($parent). Own page frame (template.view.php) and own views for
 * hero, cards, text + image, call to action and FAQ with the NativeCSS components; all other blocks come
 * from fluid and adopt colors, font, radii and shadows via the token bridge (assets/css/native.css).
 *
 * NativeCSS: https://github.com/skerbis/nativecss (MIT) – unchanged in assets/ncss/ (version: assets/ncss/VERSION.txt).
 */

// Defaults in NativeCSS style: deep blue, navy, blue-tinted surfaces, system font (no download).
// Light and dark checked against WCAG 2.2 AA (accent/background 8.9:1, text/background 15:1, secondary text/surface 6:1).
$colorKeys = ['accent', 'accent_strong', 'on_accent', 'highlight', 'ink', 'text', 'muted', 'background', 'surface', 'line', 'dark_section'];
$light = ['#154A86', '#0F3766', '#FFFFFF', '#DCEBFF', '#0D1726', '#1F2633', '#535B68', '#FFFFFF', '#EAF3FF', '#D7E3F3', '#0B1C33'];
$dark = ['#8DB6EE', '#B5D0F6', '#0A1628', '#1E3A5F', '#EEF2F8', '#D3DAE5', '#A3AFC0', '#0B1626', '#13233A', '#2A3B57', '#132B4A'];
$defaults = array_combine($colorKeys, $light) + [
    'secondary' => '#314164', 'on_secondary' => '#FFFFFF',
    'font_body' => 'system', 'font_head' => 'system', 'heading_weight' => 700, 'heading_tracking' => -1,
    'radius' => 12, 'buttons' => 'solid', 'cards' => 'outlined', 'shadow' => 'soft', 'eyebrow' => 'plain',
];
$darkDefaults = array_combine($colorKeys, $dark) + ['secondary' => '#9DB0D8', 'on_secondary' => '#0A1628'];

$n = static fn (string $key): string => I18n::rawMsg('fluid_native_' . $key);

$design = $parent['design'];
$p = static fn (string $key): string => I18n::rawMsg('fluid_plus_design_' . $key);
// Group „Kopf & Fuß“ with what the NativeCSS frame implements (template.view.php, CSS in native.css): header variants
// on .ncss-topbar, sticky / hide on scroll (.ncss-hide-on-scroll of NativeCSS), background, menu style, height, logo
// size, info bar, footer variants, colour and line, footer density. Not: banner and menu tree of the old sidebar.
$navKeep = ['header', 'header_scroll', 'header_sticky', 'header_bg', 'nav_style', 'topbar', 'header_height', 'logo_size',
    'footer', 'footer_density', 'footer_bg', 'footer_line', 'footer_line_color', 'footer_line_width'];
$headerOptions = ['inline', 'centered', 'split', 'floating', 'minimal', 'sidebar'];
foreach ($design['groups'] as &$g) {
    if ('navigation' !== ($g['id'] ?? '')) {
        continue;
    }
    $tokens = [];
    foreach ((array) $g['tokens'] as $tok) {
        $name = (string) ($tok['name'] ?? '');
        if (!in_array($name, $navKeep, true)) {
            continue;
        }
        if ('header' === $name) {
            $tok['options'] = array_intersect_key((array) $tok['options'], array_flip($headerOptions));
            $tok['options']['sidebar'] = $p('header_sidebar');
            $tok['thumbs'] = ['inline' => 'left', 'centered' => 'center', 'split' => 'split', 'floating' => 'floating', 'minimal' => 'left', 'sidebar' => 'sidebar'];
        }
        $tokens[] = $tok;
        if ('nav_style' === $name) {
            // submenus: list, mega menu or automatic (template.view.php → $navItem), depth of the main menu
            $tokens[] = ['name' => 'nav_dropdown', 'label' => $p('nav_dropdown'), 'type' => 'choice', 'default' => 'auto',
                'options' => ['auto' => $p('nav_dropdown_auto'), 'list' => $p('nav_dropdown_list'), 'mega' => $p('nav_dropdown_mega')], 'help' => $p('nav_dropdown_help')];
            $tokens[] = ['name' => 'nav_depth', 'label' => $p('nav_depth'), 'type' => 'choice', 'default' => 'all',
                'options' => ['2' => $p('nav_depth_2'), '3' => $p('nav_depth_3'), '4' => $p('nav_depth_4'), 'all' => $p('nav_depth_all')], 'help' => $p('nav_depth_help')];
        }
        if ('header_sticky' === $name) {
            $tokens[] = ['name' => 'header_scroll', 'label' => $p('header_scroll'), 'type' => 'choice', 'class' => 'hsc-{value}', 'default' => 'stay',
                'options' => ['stay' => $p('header_scroll_stay'), 'hide' => $p('header_scroll_hide')], 'help' => $p('header_scroll_help')];
        }
    }
    $g['tokens'] = $tokens;
}
unset($g);
foreach ($design['groups'] as &$group) {
    foreach ($group['tokens'] as &$token) {
        $name = (string) ($token['name'] ?? '');
        if (array_key_exists($name, $defaults)) {
            $token['default'] = $defaults[$name];
        }
        if (array_key_exists($name, $darkDefaults) && 'color' === ($token['type'] ?? '')) {
            $token['dark'] = $darkDefaults[$name];
        }
    }
    unset($token);
}
unset($group);

$values = static function (array $l, array $d, array $rest) use ($colorKeys): array {
    $v = array_combine($colorKeys, $l);
    foreach ($colorKeys as $i => $k) {
        $v[$k . '@dark'] = $d[$i];
    }

    return $v + $rest;
};
// IBM Plex Mono for labels, figures and code (installed on demand by klxm/fonts) – preset „Oranje“
$design['fonts']['ibm-plex-mono'] = ['label' => 'IBM Plex Mono', 'stack' => '"IBM Plex Mono",ui-monospace,SFMono-Regular,Menlo,Consolas,monospace',
    'fontsource' => 'ibm-plex-mono', 'variable' => false, 'weights' => [400, 500]];
$design['presets'] = [
    // „Oranje“: white and warm sand, orange and night blue, Inter like NativeCSS (word mark in Dancing Script) – with a fluid touch
    // (section background „Fließend“, wave dividers). Checked AA light and dark.
    'oranje' => ['label' => $n('preset_oranje'), 'description' => $n('preset_oranje_desc'),
        'values' => $values(
            ['#C2410C', '#9A3412', '#FFFFFF', '#FFEDD5', '#1F1A17', '#3D3631', '#6B625B', '#FFFFFF', '#F7F1EA', '#EADFD3', '#1C1410'],
            ['#FB923C', '#FDBA74', '#1A0E05', '#3B2414', '#F7F2EC', '#DDD5CC', '#A89E94', '#14110F', '#1E1915', '#3A3029', '#0E0B09'],
            ['secondary' => '#F2600C', 'on_secondary' => '#1F1A17', 'secondary@dark' => '#FFB38A', 'on_secondary@dark' => '#1A0E05',
                'font_body' => 'inter', 'font_head' => 'inter', 'font_mono' => 'ibm-plex-mono', 'heading_weight' => 800, 'heading_tracking' => -2,
                'radius' => 16, 'eyebrow' => 'plain', 'dividers' => 'wave', 'logo_size' => 'large'])],
    'native' => ['label' => 'NativeCSS', 'description' => $n('preset_native_desc'),
        'values' => $values($light, $dark, ['secondary' => '#314164', 'on_secondary' => '#FFFFFF', 'secondary@dark' => '#9DB0D8', 'on_secondary@dark' => '#0A1628',
            'font_body' => 'system', 'font_head' => 'system', 'heading_weight' => 700, 'heading_tracking' => -1, 'radius' => 12, 'eyebrow' => 'plain'])],
] + $design['presets'];
// Ten presets that differ clearly (colour, font, frame) and together show every header variant – the others of the former kit
// fluid are left out (stored website designs stay as they are)
$keepPresets = ['oranje', 'native', 'kanzlei', 'handwerk', 'agentur', 'restaurant', 'kultur', 'gesundheit', 'verband', 'brutal'];
$design['presets'] = array_replace(array_flip($keepPresets), array_intersect_key($design['presets'], array_flip($keepPresets)));
// „Kultur“ had the narrow rail of fluid – now the sidebar of NativeCSS
if (isset($design['presets']['kultur']['values'])) {
    $design['presets']['kultur']['values']['header'] = 'sidebar';
}

$t = static fn (string $key): string => I18n::rawMsg('fluid_rich_' . $key);

return Kit::merge($parent, [
    'label' => 'NativeCSS',
    // class for visually hidden text (notices fluid adds for accessibility, Klxm\Fluid\Accessibility)
    'sr_only' => 'sr-only',
    // „Fließend“: soft drifting color fields behind the section (aurora of NativeCSS, see native.css) – light background
    'backgrounds' => ['fluid' => $n('bg_fluid')],
    // Text formats: those of fluid plus the lists and buttons of NativeCSS (components/lists.css, helpers/forms.css)
    'text' => [
        'headings' => ['ncss-text-gradient-brand' => $t('ncss_gradient')],
        'lists' => ['ncss-list--dot' => ['label' => $t('ncss_dot'), 'list' => 'ul'], 'ncss-list--dash' => ['label' => $t('ncss_dash'), 'list' => 'ul'],
            'ncss-list--divided' => $t('ncss_divided'), 'ncss-list--steps' => ['label' => $t('ncss_steps'), 'list' => 'ol']],
        'links' => ['btn btn--primary' => false, 'btn btn--secondary' => false,
            'ncss-btn ncss-btn--primary' => $t('btn'), 'ncss-btn ncss-btn--secondary' => $t('btn_secondary'), 'ncss-btn ncss-btn--ghost' => $t('ncss_ghost')],
    ],
    // Bridge design bar → NativeCSS and styling of frame and blocks (layer „native“)
    'css' => ['css/native.css'],
    'design' => $design,
    // Options with their own stylesheet from fluid that also apply here (not header/footer – own frame)
    'design_css' => array_values(array_diff((array) $parent['design_css'], ['header', 'footer', 'footer_density'])),
    // Hero, cards, text + image, call to action, FAQ, key figures, logos (marquee), scrollytelling, video & audio,
    // before/after: own views with NativeCSS – their CSS is in native.css.
    // Variants without own view (hero „Karten“, „Skala“, „Collage“, „Vergleich“, cards „Band“) use those of fluid.
    // Reveal effects for sections (section → „Einblend-Effekt“, default „Keiner“) – .ncss-reveal of NativeCSS, once
    // on scrolling into view; „Bewegung reduzieren“ shows the section at once (NativeCSS CSS), „Dezente Animationen“ off in
    // the design turns all off (Block::revealOption()). On pages with effect: css/ncss-reveal.css and ncss/js/reveal.js (@reveal).
    'reveal' => [
        'fade' => ['label' => $n('reveal_fade'), 'class' => 'ncss-reveal ncss-reveal--fade ncss-reveal--once', 'attr' => 'data-ncss-reveal'],
        'rise' => ['label' => $n('reveal_rise'), 'class' => 'ncss-reveal ncss-reveal--slide-up ncss-reveal--once', 'attr' => 'data-ncss-reveal'],
        'circle' => ['label' => $n('reveal_circle'), 'class' => 'ncss-reveal ncss-reveal--circle ncss-reveal--once', 'attr' => 'data-ncss-reveal'],
        'curtain' => ['label' => $n('reveal_curtain'), 'class' => 'ncss-reveal ncss-reveal--split ncss-reveal--once', 'attr' => 'data-ncss-reveal'],
    ],
    // Additional display only in this kit (missing from the select in kit fluid; saved blocks show „Abwechselnd“ there)
    'blocks' => [
        // Scroll storytelling (views/cards-story.php, views/quote.php)
        'cards' => [
            'variants' => ['stack' => $n('cards_stack'), 'scroll' => $n('cards_scroll')],
            'variant_help' => ['stack' => $n('cards_stack_help'), 'scroll' => $n('cards_scroll_help')],
        ],
        'quote' => [
            'variants' => ['reveal' => $n('quote_reveal')],
            'variant_help' => ['reveal' => $n('quote_reveal_help')],
        ],
        'media_text' => [
            'variants' => ['morph' => $n('media_text_morph')],
            'variant_help' => ['morph' => $n('media_text_morph_help')],
        ],
        'video' => [
            'variants' => ['morph' => $n('video_morph')],
            'variant_help' => ['morph' => $n('video_morph_help')],
        ],
    ],
    'assets' => [
        // NativeCSS only on pages that need it (not in css/ncss-base.css, see Kit\Native\NcssUpdate::ON_DEMAND)
        // Before/after and scrollytelling come from NativeCSS here – script and CSS of fluid only for its own output
        'css/hx-compare.css' => ['hero:compare'], 'js/compare.js' => ['hero:compare'], 'js/scrolly.js' => [],
        'css/ncss-reveal.css' => ['@reveal'], 'ncss/js/reveal.js' => ['@reveal'],
        'css/ncss-morph.css' => ['media_text:@morph', 'video:@morph'],
        // Storytelling: cards „Gestapelt“ (scroll-stack.css is in the base; JS for browsers without scroll timelines),
        // cards „Querlauf“, quote „Aufdecken“
        'ncss/js/scroll-stack-fallback.js' => ['cards:@stack'],
        'css/ncss-scroll-horizontal.css' => ['cards:@scroll'], 'ncss/js/scroll-horizontal.js' => ['cards:@scroll'],
        'css/ncss-text-reveal.css' => ['quote:@reveal'], 'ncss/js/text-reveal.js' => ['quote:@reveal'],
        // Round 2: tables, filter, timeline, testimonials, pricing table, price list, language switch from 3 languages –
        // not the kit fluid's own files for this (css/tables.css, css/filter.css)
        'css/tables.css' => [], 'css/filter.css' => [],
        'css/ncss-scroll-shadow.css' => ['@table'],
        'css/ncss-table-sort.css' => ['@tablesort'], 'ncss/js/table-sort.js' => ['@tablesort'],
        'css/ncss-filter.css' => ['@filter'], 'ncss/js/filter.js' => ['@filter'],
        'css/ncss-timeline.css' => ['steps:@timeline'],
        'css/ncss-testimonial.css' => ['quote:@testimonial'],
        'css/ncss-pricing.css' => ['pricing:@plans'],
        'css/ncss-leaders.css' => ['pricing:@leaders'],
        'css/ncss-dropdown.css' => ['@dropdown'],
        'css/ncss-count-up.css' => ['stats:@count'], 'ncss/js/count-up.js' => ['stats:@count'],
        'css/ncss-marquee.css' => ['logos:@marquee'], 'ncss/js/marquee.js' => ['logos:@marquee'],
        'css/ncss-scrolly.css' => ['scrolly'], 'ncss/js/scrolly.js' => ['scrolly'],
        'css/ncss-compare.css' => ['compare'], 'ncss/js/compare.js' => ['compare'],
        // Players of NativeCSS: not used – video and audio play in Video.js (klxm/videojs, assets only on pages with a player)
        'ncss/js/media-core.js' => [], 'css/ncss-video-player.css' => [], 'ncss/js/video-player.js' => [],
        'css/ncss-audio-player.css' => [], 'ncss/js/audio-player.js' => [],
        // Background video: toggle and script of fluid (css/video-toggle.css, js/hero-video.js via @videotoggle) instead of
        // js/video-bg.js of NativeCSS (its toggle is a text button without icon)
        'css/ncss-video-bg.css' => [], 'ncss/js/video-bg.js' => [],
        'css/hero-x.css' => ['hero:cards'],
        'css/b-cards.css' => ['cards:reel'],
        'css/b-media-text.css' => ['media_text:split', 'media_text:overlap'],
        'css/b-cta.css' => ['cta:split', 'cta:big'],
        'css/b-faq.css' => [],
        // Round 3 (elements on NativeCSS): tabs, code, downloads, gallery, slider
        'css/ncss-tabs.css' => ['tabs'], 'css/nv-tabs.css' => ['tabs'], 'ncss/js/tabs.js' => ['tabs'],
        // code-block.css is in the base; Prism (HTML, CSS, JavaScript, terminal) with manual start, then copy button
        'css/nv-code.css' => ['code'],
        'js/prism-manual.js' => ['code'], 'ncss/vendor/prismjs/prism-core.min.js' => ['code'], 'ncss/vendor/prismjs/prism-markup.min.js' => ['code'],
        'ncss/vendor/prismjs/prism-css.min.js' => ['code'], 'ncss/vendor/prismjs/prism-clike.min.js' => ['code'],
        'ncss/vendor/prismjs/prism-javascript.min.js' => ['code'], 'ncss/vendor/prismjs/prism-bash.min.js' => ['code'], 'ncss/js/code-block.js' => ['code'],
        'css/nv-downloads.css' => ['downloads'],
        'css/nv-gallery.css' => ['gallery'], 'css/ncss-lightbox.css' => ['gallery'], 'ncss/js/lightbox.js' => ['gallery'],
        'css/nv-slider.css' => ['slider'], 'ncss/js/slideshow.js' => ['slider'],
        // Header „Beim Runterscrollen ausblenden“: .ncss-hide-on-scroll (helpers/scroll.css, in the base) – script only for browsers without scroll-state queries
        'ncss/js/hide-on-scroll-fallback.js' => ['@hidescroll'],
    ],
]);
