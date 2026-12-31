# AGENTS.md – Regeln für Beiträge (Menschen und KI)

**fluid plus** (`klxm/fluid_plus`, Namensraum `Klxm\FluidPlus`) ist das vollständige fluid für REDAXO 6: Kit „NativeCSS“
mit allen Elementen, News (als Seiten und als Datensätze), Formulare und Datenlisten mit YForm, Suche (`klxm/search`),
Glossar-Anbindung, Diagramme und MCP-Server. Verlangt `redaxo/core` 6, `klxm/fluid` (Kern: Bearbeiten auf der Website,
Kit-System, Felder), `yakamara/yrewrite` (Adressen, SEO-Felder), `klxm/tiptap`, `klxm/nav`, `klxm/meta_extras`,
`klxm/glossary`, `klxm/maps` (Karten), `klxm/search` (Suche). YForm, image_editor und video_editor sind optional (`suggest`). fluid plus dockt über die
Erweiterungs-API an fluid an – fluid kennt fluid plus nicht. Doku: `README.md`/`README.de.md`, `CHANGELOG.md`,
`docs/nativecss-elemente.md`; die Referenz für Blöcke, Kits, News und MCP steht in `docs/entwickler.md` von fluid.

## Aufbau

| Pfad | Inhalt |
|---|---|
| `src/FluidPlusAddon.php` | AddOn-Klasse: `boot()` (Suche, News, News als Datensätze, Glossar), Schema `rex_fluid_mcp_token`, Backend-Seite |
| `kits/native/` | Kit „NativeCSS“ (`#[AsFluidKit('native')]` in `src/NativeKit.php`, Namensraum `Klxm\FluidPlus\Kit\Native`) |
| `kits/native/src/Module/` | Elemente: Klassen mit `#[AsModule('fluid.typ')]` + `#[AsFluidBlock]`, Basis `FluidBlock`; Einträge in `Module/Item/` |
| `kits/native/views/` | Ausgabe je Elementtyp (`views/{typ}.php`, `$b` Block, `$d` Werte); frühere Varianten des Kits fluid in `views/base/` |
| `kits/native/kit.php`, `base.php`, `design.php` | Kit-Definition: Textformate, Design, Vorlagen, Darstellungen, **CSS/JS je Element** (`assets`) |
| `kits/native/assets/` | `css/`, `js/`, `icons/`, `ncss/` (NativeCSS, Stand in `ncss/VERSION.txt`, Update mit `tools/ncss-update.php`) |
| `kits/native/demo-redaxo6.php`, `.en.php` | Demo-Inhalte (`fluid:demo --set=redaxo6`), deutsch und englisch |
| `src/News/` | News als Seiten (`News`, Meta-Felder `NewsArea`, `NewsPost`); `Records/` News als Datensätze (`NewsTable`, `rex_fluid_news`, `RecordNews`) |
| `src/Chart/`, `src/Glossary/`, `src/Dialog/`, `src/Field/News.php` | Diagramme (`#[AsFluidChartEngine]`, `#[AsFluidChartSource]`), Glossar, Dialoge der Editoren, Feld News-Quelle |
| `src/Mcp/` | MCP-Server `/fluid-mcp` (`Server`, `Tools`, `Content`, `Access`, `Tokens`); Backend-Seite `src/Backend/McpPage.php` |
| `src/Console/` | `fluid:kit:ncss-update` (Suchindex: `search:index` aus klxm/search) |
| `src/BlockSelfTest.php` | Selbsttest der Elemente (`#[AsFluidSelfTest('Blocks')]`, läuft in `fluid:selftest`) |
| `lang/` | `de_de.lang`, `en_gb.lang` (Schlüssel `fluid_plus_…`); `kits/native/lang/site/en.php` Website-Texte (`lt()`) |
| `tools/` | `check-optional.php`, `check-views.php`, `ncss-update.php` |

Eigene Extension Points beginnen mit `FLUID_PLUS_` (z. B. `FLUID_PLUS_NEWS_FEED`); dazu bedient fluid plus die `FLUID_…`
von fluid. Viele Texte der Elemente (`fluid_block_…`, `fluid_kit_…`, `fluid_native_…`) liegen noch in den lang-Dateien von fluid.

## Regeln

- **Anmeldung über Attribut-Klassen** wie im Core: Elemente mit `#[AsModule]` + `#[AsFluidBlock]`, Endpunkte mit
  `#[AsFluidEndpoint]`, Tabellen mit `#[AsTable]`. Neue eigene Attribute tragen den AddOn-Namen.
- **Texte nur über lang-Dateien**, beide pflegen. Oberfläche für die Redaktion in der Sprache ihres Profils,
  Website-Texte in der Sprache der Seite (`lt('Deutscher Text')` + `kits/native/lang/site/en.php`), **Konsole,
  Selbsttests, MCP-Texte englisch**. Code-Kommentare und Commit-Texte englisch; `CHANGELOG.md` und Doku deutsch.
- **Redaktion arbeitet auf der Website**, nicht im Backend. Das Backend hat nur die MCP-Seite für Admins.
- **Backend** nur mit Komponenten und Styles des Cores; alle KLXM-AddOns einheitlich aufgebaut.
- Für Nutzer heißen Blöcke **„Elemente“** (nicht Bausteine/Baukasten).
- **YForm ist optional:** Dateien, die YForm-Klassen erweitern oder implementieren, beginnen nach den `use`-Zeilen mit
  `if (!class_exists(Table::class)) { return; }`; Elemente mit YForm `requires: 'yform'`; Aufrufe mit `class_exists`-Guard
  (siehe `FluidPlusAddon::boot()`). `php tools/check-optional.php` muss grün sein.
- **Elemente bauen auf NativeCSS auf** (`docs/nativecss-elemente.md`). Fehlt eine Komponente, entsteht sie in NativeCSS
  selbst; `assets/ncss/` nie von Hand ändern, sondern mit `php tools/ncss-update.php` (bzw. `fluid:kit:ncss-update`).
- **CSP:** keine Inline-Skripte, keine `style`-Attribute, keine Event-Handler im Frontend-HTML. Jede Ausgabe mit `e()`
  bzw. `escape()`. CSS und JS eines Elements nur auf Seiten, die es brauchen (`kit.php` → `assets`).
- **MCP:** `instructions` (`Server::initialize`) und Tool-Beschreibungen (`Tools::all`) sind Anweisungen für LLMs –
  bei Änderungen an Seiten, News oder Datensätzen mitziehen. Schreiben geht immer über die Wege des Editors (Entwurf).
- Testdateien des Cores (`tests/`, `.tools/fixtures` von redaxo/core) nie ändern.
- Paketnamen auf Packagist nie umbenennen; veröffentlichte Tags nie verschieben – neue Version hochzählen
  (`1.0.0-beta.N`), Release auf GitHub mit dem Text aus `CHANGELOG.md`. Neue Mindestversionen in `composer.json` → `conflict`.
- GitHub-Beschreibung beginnt mit „REDAXO 6 AddOn :: “; README in Deutsch und Englisch gleich halten.
- Keine Geheimnisse, Zugangsdaten, Serveradressen oder Kundendaten in Code, Tests, Demo-Inhalten und Commits
  (Beispiele: `example.org`, `example.test`, „Musterstadt“). MCP-Schlüssel (`fluid_…`) nie in Dateien.

## Prüfen vor dem Commit

- `php -l` auf geänderte PHP-Dateien.
- `php tools/check-optional.php` und `php tools/check-views.php` (Views: kein Code hinter `//`-Kommentaren).
- Tests (`phpunit.dist.xml`: `tests/Unit`, `tests/Integration/ElementsTest.php`) brauchen eine REDAXO-Installation mit
  fluid und fluid plus: `REDAXO_BOOTSTRAP=/pfad/zum/projekt/.tools/bootstrap.php vendor/bin/phpunit -c phpunit.dist.xml`.
- In der Installation: `bin/console migrate` (veröffentlicht die Kit-Assets nach `assets/fluid-kits/native/`),
  `bin/console fluid:selftest` grün, betroffene Seiten im Browser ansehen (hell, dunkel, beim Bearbeiten).
- Neue Texte in beiden lang-Dateien; Eintrag in `CHANGELOG.md` (Abschnitt der neuen Version); README/Doku nachziehen.
- Commits klein, Betreff englisch; Commits von KI-Assistenten enden mit einer `Co-Authored-By:`-Zeile.
  Kein Push und kein Release ohne Auftrag.
