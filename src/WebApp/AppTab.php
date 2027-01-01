<?php

namespace Klxm\FluidPlus\WebApp;

use Klxm\Fluid\ApiError;
use Klxm\Routes\Website;
use Klxm\WebApp\ExtensionPoint\AppName;
use Klxm\WebApp\Settings;
use Redaxo\Core\ExtensionPoint\AsExtension;
use Redaxo\Core\ExtensionPoint\ExtensionPoint;
use Redaxo\Core\MediaPool\Media;
use Redaxo\Core\Translation\I18n;

use function array_filter;
use function array_keys;
use function in_array;
use function array_values;
use function class_exists;
use function mb_substr;
use function preg_match;
use function strtolower;
use function trim;

/**
 * Tab „App & Icon“ of the website settings: favicon, app icon and web app of the current domain. The values live in
 * klxm/webapp (one source, also shown in its backend page „Web-App & Icons“); fluid only shows them here.
 *
 * @internal
 */
final class AppTab
{
    /** fluid field => webapp property */
    private const array FIELDS = [
        'app_active' => 'active', 'app_mode' => 'mode', 'app_text' => 'text', 'app_image' => 'image', 'app_shape' => 'shape',
        'app_bg' => 'bg', 'app_fg' => 'fg', 'app_dot' => 'dot', 'app_dot_color' => 'dotColor', 'app_theme' => 'theme',
        'app_manifest' => 'manifest', 'app_offline' => 'offline',
    ];

    #[AsExtension('FLUID_SETTINGS_SCHEMA')]
    public static function schema(ExtensionPoint $ep): array
    {
        $schema = (array) $ep->subject;
        if (!self::on()) {
            return $schema;
        }
        // the favicon of fluid gives way to the icons of webapp
        foreach ($schema as $key => $tab) {
            $schema[$key]['fields'] = array_values(array_filter((array) ($tab['fields'] ?? []), static fn (array $f): bool => 'favicon' !== ($f['name'] ?? '')));
        }
        $domain = Website::domain();
        $s = Settings::app($domain->getName());
        $l = Settings::appLanguage($domain->getName(), $domain->getStartClang());
        $m = static fn (string $key): string => I18n::rawMsg('fluid_plus_app_' . $key);
        $schema['app'] = ['label' => $m('tab'), 'fields' => [
            ['name' => 'app_active', 'label' => $m('active'), 'type' => 'bool', 'switch' => true, 'default' => $s->active,
                'help' => I18n::rawMsg('fluid_plus_app_active_help', $domain->getName())],
            ['name' => 'app_mode', 'label' => $m('mode'), 'type' => 'select', 'required' => true, 'width' => 'half', 'default' => $s->mode,
                'options' => ['letters' => $m('mode_letters'), 'image' => $m('mode_image')]],
            ['name' => 'app_shape', 'label' => $m('shape'), 'type' => 'select', 'required' => true, 'width' => 'half', 'default' => $s->shape,
                'options' => ['rounded' => $m('shape_rounded'), 'circle' => $m('shape_circle'), 'square' => $m('shape_square')]],
            ['name' => 'app_text', 'label' => $m('text'), 'type' => 'text', 'max' => 2, 'width' => 'half', 'default' => $s->text, 'help' => $m('text_help')],
            ['name' => 'app_image', 'label' => $m('image'), 'type' => 'media', 'width' => 'half', 'default' => $s->image?->fileName ?? '',
                'types' => ['svg', 'png', 'jpg', 'jpeg', 'webp'], 'help' => $m('image_help')],
            ['name' => 'app_bg', 'label' => $m('bg'), 'type' => 'color', 'width' => 'half', 'default' => $s->bg],
            ['name' => 'app_fg', 'label' => $m('fg'), 'type' => 'color', 'width' => 'half', 'default' => $s->fg],
            ['name' => 'app_dot', 'label' => $m('dot'), 'type' => 'bool', 'width' => 'half', 'default' => $s->dot],
            ['name' => 'app_dot_color', 'label' => $m('dot_color'), 'type' => 'color', 'width' => 'half', 'default' => $s->dotColor],
            ['name' => 'app_theme', 'label' => $m('theme'), 'type' => 'color', 'width' => 'half', 'default' => $s->theme, 'help' => $m('theme_help')],
            ['name' => 'app_name', 'label' => $m('name'), 'type' => 'text', 'max' => 80, 'width' => 'half', 'default' => $l->name, 'help' => $m('name_help')],
            ['name' => 'app_manifest', 'label' => $m('manifest'), 'type' => 'bool', 'switch' => true, 'default' => $s->manifest, 'help' => $m('manifest_help')],
            ['name' => 'app_offline', 'label' => $m('offline'), 'type' => 'bool', 'switch' => true, 'default' => $s->offline,
                'help' => $m('offline_help')],
        ]];

        return $schema;
    }

    /** Saves the tab into klxm/webapp and keeps nothing of it in fluid's settings */
    #[AsExtension('FLUID_SETTINGS_SAVED')]
    public static function saved(ExtensionPoint $ep): array
    {
        $all = (array) $ep->subject;
        if ('app' !== $ep->getParam('tab') || !self::on()) {
            return $all;
        }
        $domain = Website::domain();
        $s = clone Settings::app($domain->getName());
        foreach (self::FIELDS as $field => $property) {
            $value = $all[$field] ?? null;
            match ($property) {
                'active', 'dot', 'manifest', 'offline' => $s->$property = (bool) $value,
                'image' => $s->image = '' !== trim((string) $value) ? Media::get(trim((string) $value)) : null,
                'mode' => $s->mode = 'image' === $value ? 'image' : 'letters',
                'shape' => $s->shape = in_array($value, ['rounded', 'circle', 'square'], true) ? (string) $value : 'rounded',
                'text' => $s->text = mb_substr(trim((string) $value), 0, 2),
                default => $s->$property = self::color((string) $value, (string) $s->$property),
            };
        }
        if ('image' === $s->mode && null === $s->image) {
            throw new ApiError(I18n::rawMsg('fluid_plus_app_no_image'));
        }
        Settings::saveApp($domain->getName(), $s);
        $l = clone Settings::appLanguage($domain->getName(), $domain->getStartClang());
        $l->name = mb_substr(trim((string) ($all['app_name'] ?? '')), 0, 80);
        Settings::saveAppLanguage($domain->getName(), $domain->getStartClang(), $l);

        foreach ([...array_keys(self::FIELDS), 'app_name'] as $field) {
            unset($all[$field]);
        }

        return $all;
    }

    /** webapp serves favicon and app icons of the domain: no favicon of fluid next to them */
    #[AsExtension('FLUID_FAVICON')]
    public static function favicon(ExtensionPoint $ep): string
    {
        return self::active() ? '' : (string) $ep->subject;
    }

    /** Does webapp serve the icons of the current domain? */
    public static function active(): bool
    {
        return self::on() && Settings::app(Website::domain()->getName())->active;
    }

    /** Name of the web app: without a name in webapp the name of the website (fluid settings) */
    #[AsExtension(AppName::class)]
    public static function name(AppName $ep): string
    {
        $name = (string) $ep->subject;

        return $ep->set ? $name : (trim(\Klxm\Fluid\Settings::name()) ?: $name);
    }

    /** klxm/webapp and klxm/routes (domains) available */
    private static function on(): bool
    {
        return class_exists(Settings::class) && class_exists(Website::class);
    }

    private static function color(string $value, string $fallback): string
    {
        $value = strtolower(trim($value));

        return 1 === preg_match('~^#[0-9a-f]{6}$~', $value) ? $value : $fallback;
    }
}
