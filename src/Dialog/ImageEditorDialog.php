<?php

namespace Klxm\FluidPlus\Dialog;

use Klxm\FluidPlus\FluidPlusAddon;
use Klxm\ImageEditor\ImageEditor;
use Klxm\ImageEditor\ImageEditorAddon;

use Klxm\Fluid\Extension\AsFluidDialog;
use Redaxo\Core\Security\User;
use Redaxo\Core\Translation\I18n;

/**
 * Addon image_editor as a dialog of fluid: edit images on the website and in media fields (only if image_editor is
 * installed). The image editor itself knows nothing about fluid. Contract: Klxm\Fluid\Extension\AsFluidDialog.
 */
#[AsFluidDialog('image_editor', targets: ['image'])]
final class ImageEditorDialog
{
    /** @return array<string, mixed>|null */
    public static function config(User $user): ?array
    {
        if (!class_exists(ImageEditorAddon::class)) {
            return null;
        }
        $addon = FluidPlusAddon::instance();

        return ImageEditorAddon::config() + [
            'script' => $addon->getAssetsUrl('dialogs/image-editor.js') . '?v=' . (string) @filemtime($addon->getPath('assets/dialogs/image-editor.js')),
            'texts' => ImageEditorAddon::texts(),
            'actions' => [
                ['key' => 'edit', 'label' => I18n::rawMsg('fluid_plus_image_edit'), 'hint' => I18n::rawMsg('fluid_plus_image_edit_hint'), 'icon' => 'fa-solid fa-crop-simple', 'symbol' => '✎'],
                ['key' => 'adjust', 'label' => I18n::rawMsg('fluid_plus_image_adjust'), 'hint' => I18n::rawMsg('fluid_plus_image_adjust_hint'), 'icon' => 'fa-solid fa-sliders', 'symbol' => '◐'],
                ['key' => 'crop', 'label' => I18n::rawMsg('fluid_plus_image_crop'), 'hint' => I18n::rawMsg('fluid_plus_image_crop_hint'), 'icon' => 'fa-solid fa-crop', 'symbol' => '⬚', 'needs' => 'ratio'],
            ],
        ];
    }

    /** Vorschau so, wie das Bild auf der Website erscheint (mit Bearbeitung) */
    public static function thumb(string $file, int $width): ?string
    {
        return class_exists(ImageEditor::class) ? ImageEditor::url($file, $width) : null;
    }
}
