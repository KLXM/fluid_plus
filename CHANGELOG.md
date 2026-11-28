# Changelog

## 1.0.0-beta.6 – 2026-11-28

- **Website-Suche** (`Klxm\FluidPlus\Search\Search`, Loupe, `fluid:search-index`) aus fluid übernommen; Index unter `data/addons/fluid_plus/search`, Neuaufbau bei `FLUID_CONTENT_CHANGED`.

## 1.0.0-beta.5 – 2026-11-28

- **Dialoge von image_editor und video_editor** (`Klxm\FluidPlus\Dialog\…`, `assets/dialogs/`): bisher in den beiden AddOns selbst, die jetzt autark sind.

## 1.0.0-beta.4 – 2026-11-28

- Behoben: Die Backend-Seite „fluid plus → MCP“ brach ab (fehlende `pages/index.php`).

## 1.0.0-beta.3 – 2026-11-28

- **Anbindung an das AddOn glossary** (`GlossaryBridge`): Schnellglossar im Editor, Element „Glossar“ als Übersichtsseite, Erklärung aus fluid-Blöcken, Tooltips mit CSS und JS des Kits, kein Markieren beim Bearbeiten, Begriffe in interaktiven Bildern.

## 1.0.0-beta.2 – 2026-11-28

- Diagramme (`Klxm\FluidPlus\Chart`, ECharts) und MCP-Server (`Klxm\FluidPlus\Mcp`, Backend-Seite für Zugangsschlüssel) aus fluid übernommen. Die Tabelle `rex_fluid_mcp_token` gehört jetzt fluid_plus, ihre Einträge bleiben.

## 1.0.0-beta.1 – 2026-11-28

- Erste Fassung: die Kits „fluid“ und „NativeCSS“ aus fluid übernommen (Elemente, Ansichten, Template, Design,
  Assets, Demo-Inhalte), dazu der Selbsttest der Elemente (`#[AsFluidSelfTest('Blocks')]`) und `fluid:kit:ncss-update`.
- **Bruch:** Namensräume `Klxm\FluidPlus\Kit\Fluid` und `Klxm\FluidPlus\Kit\Native` (vorher `Klxm\Fluid\Kit\…`).
- Verlangt fluid ab 1.0.0-beta.26.
