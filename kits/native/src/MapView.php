<?php

namespace Klxm\FluidPlus\Kit\Native;

use Klxm\Fluid\Editing;
use Klxm\Fluid\Design;
use Klxm\Fluid\Geo;
use Klxm\Fluid\Kit;
use Klxm\Fluid\Settings;
use Redaxo\Core\Language\Language;
use Redaxo\Core\Translation\I18n;

use function in_array;
use function Redaxo\Core\View\escape;

/**
 * Map of the elements „Karte“ and „Kontakt“ – output by the addon klxm/maps (<vectormap>, all requests via the own
 * server). Without maps there is no map (the element „Karte“ is then missing from the picker).
 */
final class MapView
{
    /** Height of the map per choice of the element */
    public const array HEIGHTS = ['s' => '240px', 'm' => '340px', 'l' => '480px'];

    /** Width of the map as image (SVG; scales with the column, the height of the choice is the height at this width) */
    public const int IMAGE_WIDTH = 960;

    /** @return array<string, string> */
    public static function heights(): array
    {
        return array_combine(array_keys(self::HEIGHTS), array_map(static fn (string $k): string => I18n::rawMsg('fluid_plus_map_height_' . $k), array_keys(self::HEIGHTS)));
    }

    /** @return array<string, string> map styles of klxm/maps (key → label) */
    public static function styles(): array
    {
        return Geo::maps() ? \Klxm\Maps\Maps::styles() : [];
    }

    /** @return array<string, string> „auto“ (colours of the website), none, then the themes of klxm/maps */
    public static function themes(): array
    {
        return Geo::maps()
            ? ['auto' => I18n::rawMsg('fluid_plus_map_theme_auto'), '' => I18n::rawMsg('fluid_plus_map_theme_none')] + \Klxm\Maps\Maps::themes()
            : [];
    }

    /**
     * Map colours from the design of the active kit (light and dark) – keys of klxm/maps, missing ones derives maps.
     *
     * @return array{0: array<string, string>, 1: array<string, string>}
     */
    public static function autoColors(): array
    {
        $v = Design::for(Kit::active())->values();
        $pick = static function (string $suffix) use ($v): array {
            $c = static fn (string $k): ?string => Design::color($v[$k . $suffix] ?? $v[$k] ?? null);

            // keys of Klxm\Maps\Theme; water, green, roads … are derived by Theme::derive() from land and label
            return array_filter([
                'land' => $c('background'),
                'label' => $c('ink'),
                'label_halo' => $c('background'),
                'outline' => $c('line'),
                'accent' => $c('accent'),
            ]);
        };

        return [$pick(''), $pick('@dark')];
    }

    /** @return array<string, string> map profiles of klxm/maps (key → label), first entry „no profile“; [] without profile support */
    public static function profiles(): array
    {
        return self::profilesAvailable()
            ? ['' => I18n::rawMsg('fluid_plus_map_profile_none')] + \Klxm\Maps\Profile\Profiles::choices()
            : [];
    }

    /** @return array<string, string> interactive map, or an image (SVG from the server) if klxm/maps can render one */
    public static function displays(): array
    {
        return ['interactive' => I18n::rawMsg('fluid_plus_map_display_interactive')]
            + (self::imageAvailable() ? ['image' => I18n::rawMsg('fluid_plus_map_display_image')] : []);
    }

    /** Profiles came with klxm/maps 1.0 (older versions: the field stays empty) */
    public static function profilesAvailable(): bool
    {
        return Geo::maps() && class_exists(\Klxm\Maps\Profile\Profiles::class);
    }

    /** Map as SVG image (Maps::staticImage) – newer versions of klxm/maps only */
    public static function imageAvailable(): bool
    {
        return Geo::maps() && method_exists(\Klxm\Maps\Maps::class, 'staticImage') && class_exists(\Klxm\Maps\Point::class);
    }

    /**
     * @param array{location?: string, point?: string, label?: string, address?: string, zoom?: int|string, height?: string,
     *     style?: string, theme?: string, route?: bool, fullscreen?: bool, profile?: string, display?: string} $d
     */
    public static function render(array $d): string
    {
        if (!Geo::maps()) {
            return '';
        }
        $profile = trim((string) ($d['profile'] ?? ''));
        $profile = '' !== $profile && self::profilesAvailable() && \Klxm\Maps\Profile\Profiles::exists($profile) ? $profile : '';
        $image = 'image' === ($d['display'] ?? 'interactive') && self::imageAvailable();
        $site = 'custom' !== ($d['location'] ?? 'site');
        $p = $site ? Geo::site() : Geo::parse($d['point'] ?? '');
        // with a profile (interactive) the own place is optional: the map fits to the places of the profile
        if (!$p && ('' === $profile || $image)) {
            return Editing::active() ? '<p class="map-block__empty">' . I18n::msg('fluid_plus_map_no_location') . '</p>' : '';
        }
        $label = trim((string) ($d['label'] ?? '')) ?: ($site && $p ? Settings::name() : '');
        $address = trim((string) ($d['address'] ?? '')) ?: ($site && $p ? Geo::siteAddress() : '');
        $zoom = max(3, min(18, (int) ($d['zoom'] ?? 15)));
        $height = self::HEIGHTS[$d['height'] ?? ''] ?? self::HEIGHTS['m'];
        $theme = (string) ($d['theme'] ?? 'auto');
        $cap = '' !== $label || '' !== $address
            ? '<figcaption class="map-block__cap">' . ('' !== $label ? '<strong>' . escape($label) . '</strong>' : '') . ('' !== $label && '' !== $address ? ' · ' : '') . escape($address) . '</figcaption>'
            : '';

        if ($image && $p) {
            return '<figure class="map-block">' . self::image($p, $zoom, (int) $height, $theme, $label) . $cap . '</figure>';
        }

        $attributes = [
            'profile' => '' !== $profile ? $profile : null,
            'height' => $height,
            'map-style' => (string) ($d['style'] ?? '') ?: null,
            'theme' => !in_array($theme, ['', 'auto'], true) ? $theme : null,
            'theme-colors' => 'auto' === $theme ? ($auto = self::autoColors())[0] : null,
            'theme-colors-dark' => 'auto' === $theme ? $auto[1] : null,
            'language' => Language::getCurrent()->code,
            'fullscreen' => !empty($d['fullscreen']) ?: null,
        ];
        if ($p) {
            $popup = implode('<br>', array_filter(['' !== $label ? '<strong>' . escape($label) . '</strong>' : '', escape($address)]));
            $route = !empty($d['route']);
            $attributes += [
                'lat' => $p[0],
                'lng' => $p[1],
                // with a profile the map fits to all places, the zoom only applies to a single place
                'zoom' => '' === $profile ? $zoom : null,
                'markers' => [['lat' => $p[0], 'lng' => $p[1]] + ('' !== $popup ? ['popup' => $popup] : []) + ('' !== $label ? ['title' => $label] : [])],
                'map-apps' => $route ?: null,
                'map-apps-target' => $route ? Geo::format($p) : null,
                'map-apps-label' => $route ? lt('Route planen') : null,
            ];
        }
        $name = '' !== $label ? $label : ($p ? Geo::format($p) : (\Klxm\Maps\Profile\Profiles::get($profile)?->displayLabel() ?? ''));
        $attributes['aria-label'] = lt('Karte: {label}', ['label' => $name]);

        // unset values must not override the profile (its attributes are the base, the element's win)
        $attributes = array_filter($attributes, static fn (mixed $v): bool => null !== $v);

        return '<figure class="map-block">' . \Klxm\Maps\Maps::tag($attributes) . $cap . '</figure>';
    }

    /**
     * The map as image (SVG rendered by the server, no JavaScript): light and dark version via prefers-color-scheme.
     *
     * @param array{0: float, 1: float} $p
     */
    private static function image(array $p, int $zoom, int $height, string $theme, string $label): string
    {
        $point = new \Klxm\Maps\Point($p[0], $p[1]);
        // „auto“ = colours of the design (the dark version derives maps from them), „“ (original style) = default theme of maps
        $colors = 'auto' === $theme ? self::autoColors()[0] : ('' === $theme ? 'auto' : $theme);
        $marker = ['lat' => $p[0], 'lng' => $p[1]] + ('' !== $label ? ['title' => $label, 'label' => $label] : []);
        $alt = lt('Karte: {label}', ['label' => '' !== $label ? $label : Geo::format($p)]);

        return \Klxm\Maps\Maps::staticImage($point, $zoom, self::IMAGE_WIDTH, max(160, $height), $colors, [$marker], [
            'dark' => 'auto',
            'alt' => $alt,
            'title' => $alt,
            'class' => 'map-block__img',
            'language' => Language::getCurrent()->code,
        ]);
    }
}
