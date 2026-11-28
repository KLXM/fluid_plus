<?php

namespace Klxm\FluidPlus\Dialog;

use Klxm\FluidPlus\FluidPlusAddon;
use Klxm\VideoEditor\VideoEditorAddon;

use Klxm\Fluid\Extension\AsFluidDialog;
use Redaxo\Core\Filesystem\Url;
use Redaxo\Core\Security\User;
use Redaxo\Core\Translation\I18n;

/**
 * Addon video_editor as a dialog of fluid: „Video bearbeiten“ in media fields with videos opens the video in the media
 * pool (only if video_editor is installed). Contract: Klxm\Fluid\Extension\AsFluidDialog.
 */
#[AsFluidDialog('video_editor', targets: ['video'])]
final class VideoEditorDialog
{
    /** @return array<string, mixed>|null null ohne Recht auf den Video-Editor */
    public static function config(User $user): ?array
    {
        if (!class_exists(VideoEditorAddon::class) || !VideoEditorAddon::allowed($user)) {
            return null;
        }
        $addon = FluidPlusAddon::instance();

        return [
            'script' => $addon->getAssetsUrl('dialogs/video-editor.js') . '?v=' . (string) @filemtime($addon->getPath('assets/dialogs/video-editor.js')),
            // wie VideoEditor::editUrlTemplate(), aber für den übergebenen Benutzer (auf der Website ist Core::getUser() leer)
            'url' => Url::backendPage('mediapool/media', ['file_name' => '__FILE__']),
            'actions' => [
                ['key' => 'edit', 'label' => I18n::rawMsg('fluid_plus_video_edit'), 'hint' => I18n::rawMsg('fluid_plus_video_edit_hint'), 'icon' => 'fa-solid fa-film'],
            ],
        ];
    }
}
