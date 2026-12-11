<?php

namespace Klxm\FluidPlus\Kit\Native;

use function Redaxo\Core\View\escape;

/**
 * Texts of the visitor panel <ncss-preferences> (NativeCSS) in the language of the page: source German (formal, like the
 * other website texts), translated with lt() – lang/site/{code}.php of the kit or extension point FLUID_SITE_TRANSLATIONS.
 * Written as data-label-… attributes, so every language of the website can be translated.
 */
final class PrefsLabels
{
    /** Key of NativeCSS (TEXTS in js/preferences.js) => German source text */
    public const array TEXTS = [
        'button' => 'Darstellung',
        'profilesTitle' => 'Wie lesen Sie am besten?',
        'profilesIntro' => 'Wählen Sie, was Ihnen hilft. Sie können alles jederzeit ändern.',
        'profile' => 'Profil',
        'profileDevice' => 'Wie mein Gerät',
        'profileDeviceInfo' => 'Farbe, Kontrast und Bewegung vom System',
        'profileSee' => 'Besser sehen',
        'profileRead' => 'Leichter lesen',
        'profileCalm' => 'Ruhige Seite',
        'profileKeyboard' => 'Mit Tastatur',
        'adjusted' => 'angepasst',
        'custom' => 'Selbst einstellen',
        'changeProfile' => 'Profil wechseln',
        'groupColor' => 'Farbe',
        'groupText' => 'Text',
        'groupControl' => 'Bedienung',
        'system' => 'System',
        'theme' => 'Farbschema',
        'themeShort' => 'Schema',
        'light' => 'Hell',
        'dark' => 'Dunkel',
        'contrast' => 'Kontrast',
        'normal' => 'Normal',
        'more' => 'Erhöht',
        'motion' => 'Bewegung',
        'reduce' => 'Reduziert',
        'full' => 'Voll',
        'motionHint' => 'Ihr Gerät wünscht reduzierte Bewegung – „Voll“ hebt das nur für diese Website auf.',
        'text' => 'Schriftgröße',
        'textShort' => 'Größe',
        'font' => 'Schrift',
        'fontDefault' => 'Standard',
        'spacing' => 'Größere Text- und Zeilenabstände',
        'links' => 'Links immer unterstreichen',
        'focus' => 'Fokus-Rahmen verstärken',
        'infoContrast' => 'Kontrast erhöht',
        'infoMotion' => 'Bewegung reduziert',
        'infoSpacing' => 'größere Abstände',
        'infoLinks' => 'Links unterstrichen',
        'infoFocus' => 'Fokus-Rahmen verstärkt',
        'resetAll' => 'Alles zurücksetzen',
        'resetDone' => 'Alle Einstellungen zurückgesetzt, es gelten die Einstellungen Ihres Geräts.',
        'on' => 'an',
        'off' => 'aus',
        'close' => 'Schließen',
    ];

    /** Attributes for <ncss-preferences>: formal address and all texts in the language of the page */
    public static function attributes(): string
    {
        $attrs = ' tone="formal"';
        foreach (self::TEXTS as $key => $text) {
            $name = strtolower((string) preg_replace('/[A-Z]/', '-$0', $key));
            $attrs .= ' data-label-' . $name . '="' . escape(\lt($text)) . '"';
        }

        return $attrs;
    }
}
