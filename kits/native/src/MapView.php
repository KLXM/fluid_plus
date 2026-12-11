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

    /**
     * @param array{location?: string, point?: string, label?: string, address?: string, zoom?: int|string, height?: string,
     *     style?: string, theme?: string, route?: bool, fullscreen?: bool} $d
     */
    public static function render(array $d): string
    {
        if (!Geo::maps()) {
            return '';
        }
        $site = 'custom' !== ($d['location'] ?? 'site');
        $p = $site ? Geo::site() : Geo::parse($d['point'] ?? '');
        if (!$p) {
            return Editing::active() ? '<p class="map-block__empty">' . I18n::msg('fluid_plus_map_no_location') . '</p>' : '';
        }
        $label = trim((string) ($d['label'] ?? '')) ?: ($site ? Settings::name() : '');
        $address = trim((string) ($d['address'] ?? '')) ?: ($site ? Geo::siteAddress() : '');
        $popup = implode('<br>', array_filter(['' !== $label ? '<strong>' . escape($label) . '</strong>' : '', escape($address)]));
        $marker = ['lat' => $p[0], 'lng' => $p[1]] + ('' !== $popup ? ['popup' => $popup] : []);
        $route = !empty($d['route']);

        $map = \Klxm\Maps\Maps::tag([
            'lat' => $p[0],
            'lng' => $p[1],
            'zoom' => max(3, min(18, (int) ($d['zoom'] ?? 15))),
            'height' => self::HEIGHTS[$d['height'] ?? ''] ?? self::HEIGHTS['m'],
            'map-style' => (string) ($d['style'] ?? '') ?: null,
            'theme' => !in_array($theme = (string) ($d['theme'] ?? 'auto'), ['', 'auto'], true) ? $theme : null,
            'theme-colors' => 'auto' === $theme ? ($auto = self::autoColors())[0] : null,
            'theme-colors-dark' => 'auto' === $theme ? $auto[1] : null,
            'language' => Language::getCurrent()->code,
            'markers' => [$marker],
            'fullscreen' => !empty($d['fullscreen']),
            'map-apps' => $route,
            'map-apps-target' => $route ? Geo::format($p) : null,
            'map-apps-label' => $route ? lt('Route planen') : null,
            'aria-label' => lt('Karte: {label}', ['label' => '' !== $label ? $label : Geo::format($p)]),
        ]);
        $cap = '' !== $label || '' !== $address
            ? '<figcaption class="map-block__cap">' . ('' !== $label ? '<strong>' . escape($label) . '</strong>' : '') . ('' !== $label && '' !== $address ? ' · ' : '') . escape($address) . '</figcaption>'
            : '';

        return '<figure class="map-block">' . $map . $cap . '</figure>';
    }
}
