---
name: nativecss-element
description: Neues Element im Kit „NativeCSS“ von fluid plus anlegen – Modulklasse mit Attributen in kits/native/src/Module, View in kits/native/views, CSS in kits/native/assets/css, Zuordnung in kit.php, Texte in lang. Verwenden, wenn ein Element für alle Websites mit fluid plus dazukommen soll (für ein einzelnes Projekt reicht ein Block im Projekt, siehe fluid docs/entwickler.md „Ein eigener Block“).
---

# Neues Element im Kit „NativeCSS“

Ein Element ist ein Modul des Cores: Klasse mit Feld-Attributen, Ausgabe in der View des Kits. Der Typ ist der Teil des
Modulschlüssels nach dem letzten Punkt (`fluid.notice` → `notice` → `views/notice.php`). Vorher
`docs/nativecss-elemente.md` lesen: Elemente bauen auf Komponenten von NativeCSS (`kits/native/assets/ncss/`) auf.

Beispiel: Element „Hinweis“ (`notice`, erfunden), Aufbau wie `Stats.php`/`Quote.php`.

## 1. Klasse – `kits/native/src/Module/Notice.php`

```php
<?php

namespace Klxm\FluidPlus\Kit\Native\Module;

use Klxm\Fluid\Field\AsFluidBlock;
use Klxm\Fluid\Field\Text;
use Klxm\Fluid\Field\Textarea;
use Klxm\FluidPlus\Kit\Native\FluidBlock;
use Redaxo\Core\Content\AsModule;
use Redaxo\Core\Translation\Translatable;

#[AsModule('fluid.notice', new Translatable('fluid_plus_block_notice'))]
#[AsFluidBlock(
    icon: 'info',
    group: new Translatable('fluid_block_group_content'),   // Kopf, Inhalt, Medien, Website, Daten, Layout
    help: new Translatable('fluid_plus_block_notice_help'),
    variants: [
        'info' => new Translatable('fluid_plus_block_notice_variant_info'),   // erste = Standard
        'warn' => new Translatable('fluid_plus_block_notice_variant_warn'),
    ],
    nestable: true,   // darf in eine Spalte von „Layout“ (oder nur bestimmte Darstellungen: ['info'])
)]
final class Notice extends FluidBlock
{
    #[Text(new Translatable('fluid_field_title'), maxLength: 110)]
    public string $title = '';

    #[Textarea(new Translatable('fluid_plus_block_notice_text'), maxLength: 400, rows: 3)]
    public string $text = '';
}
```

- Felder aus `Klxm\Fluid\Field\…` (gleiche Namen wie im Core, zusätzlich `width: 'half'`, `variants: [...]`, `placeholder`).
  Wiederholgruppen: `#[Collection(…, item: NoticeItem::class)]` mit einer Klasse in `Module/Item/` (wie `StatsItem`).
- Braucht das Element YForm: `requires: 'yform'` (siehe `Form.php`, `Datalist.php`); Klassen, die von YForm erben,
  zusätzlich mit `class_exists`-Guard.

## 2. View – `kits/native/views/notice.php`

```php
<?php

use Klxm\Fluid\Block;

/**
 * Notice in the kit „NativeCSS“: info or warning box (.nv-notice).
 * @var Block $b  @var array $d
 */
$v = $b->variant() ?: 'info';
?>
<div class="wrap nv-notice nv-notice--<?= e($v) ?>">
  <h2 class="h3"<?= $b->edit('title') ?>><?= e($d['title'] ?? '') ?></h2>
  <p<?= $b->edit('text', 'lines') ?>><?= nl2br(e((string) ($d['text'] ?? '')), false) ?></p>
</div>
```

- `$b->edit('feld')` macht ein Feld auf der Seite bearbeitbar (`'lines'`, `'rich'`; in Listen `items.0.title`).
- Jede Ausgabe mit `e()`; Rich-Text kommt fertig gefiltert. **Kein `style=`, kein `<script>`** (CSP) – dynamische Werte
  über `InlineStyle::class('…')` (siehe `views/stats.php`) oder `data-`Attribute plus Skript.
- Kein Code hinter einem `//`-Kommentar in einer `<?php … ?>`-Zeile (`php tools/check-views.php` meldet das).
- Feinere Asset-Schlüssel setzt die View: `Kit::active()->markUsed('notice', '@icon')`.

## 3. CSS – `kits/native/assets/css/b-notice.css`

Mit den Tokens des Kits (`--f-…`, siehe `native.css`) bzw. Komponenten von NativeCSS, hell und dunkel. Klassen mit
Präfix `nv-` für eigene Ausgaben des Kits. Komponenten im Grund-CSS (`css/ncss-base.css`) sind immer da. Soll eine
NativeCSS-Komponente nur mit diesem Element laden: kleiner Wrapper `css/ncss-x.css` mit
`@import url("../ncss/components/x.css") layer(components);`, den Namen in `Kit\Native\NcssUpdate::ON_DEMAND`
aufnehmen und im Repo `php tools/ncss-update.php --tag=v1.5.0` (Stand aus `assets/ncss/VERSION.txt`) neu laufen
lassen – baut `ncss-base.css` ohne sie. Lokale Änderungen in `VERSION.txt` bleiben erhalten.

## 4. Zuordnung – `kits/native/kit.php` → `assets`

```php
'css/b-notice.css' => ['notice'],            // nur auf Seiten mit dem Element
// 'css/b-notice-x.css' => ['notice:warn'],  // nur bei dieser Darstellung; ['notice:@icon'] für markUsed-Schlüssel
// 'ncss/js/x.js' => ['notice'],             // Skripte genauso
```

Beim Bearbeiten lädt fluid alle CSS-Dateien, aber keine Skripte der Elemente – die Ausgabe muss ohne JS bestehen.

## 5. Texte – `lang/de_de.lang` und `lang/en_gb.lang`

```
fluid_plus_block_notice = Hinweis
fluid_plus_block_notice_help = Kurzer Hinweis in einem Kasten, als Information oder Warnung.
fluid_plus_block_notice_variant_info = Info
fluid_plus_block_notice_variant_warn = Warnung
fluid_plus_block_notice_text = Text
```

Neue Schlüssel mit `fluid_plus_` (die vorhandenen `fluid_block_…` stammen aus fluid). Englisch in `en_gb.lang` gleich
mitpflegen. Feste Texte für Besucher in der View mit `lt('Deutscher Text')` und Übersetzung in
`kits/native/lang/site/en.php`. Für Nutzer heißt es „Element“.

## 6. Prüfen

```bash
php -l kits/native/src/Module/Notice.php kits/native/views/notice.php
php tools/check-views.php && php tools/check-optional.php
# in der Testinstallation:
composer reinstall klxm/fluid_plus && bin/console migrate     # Klasse finden, Assets nach assets/fluid-kits/native/
bin/console fluid:selftest
REDAXO_BOOTSTRAP=/pfad/zum/projekt/.tools/bootstrap.php vendor/bin/phpunit -c phpunit.dist.xml   # ElementsTest: Definition, Standardwerte
```
Im Browser: Element einfügen, jede Darstellung, hell/dunkel, in einer Layout-Spalte (falls `nestable`), schmal.
Zum Schluss `docs/nativecss-elemente.md`, `CHANGELOG.md` (neue Version) und ggf. Demo (`kits/native/demo-redaxo6.php`
und `.en.php`) nachziehen.
