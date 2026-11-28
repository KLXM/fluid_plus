# Changelog

## 1.0.0-beta.2 – 2026-11-28

- Diagramme (`Klxm\FluidPlus\Chart`, ECharts) und MCP-Server (`Klxm\FluidPlus\Mcp`, Backend-Seite für Zugangsschlüssel) aus fluid übernommen. Die Tabelle `rex_fluid_mcp_token` gehört jetzt fluid_plus, ihre Einträge bleiben.

## 1.0.0-beta.1 – 2026-11-28

- Erste Fassung: die Kits „fluid“ und „NativeCSS“ aus fluid übernommen (Elemente, Ansichten, Template, Design,
  Assets, Demo-Inhalte), dazu der Selbsttest der Elemente (`#[AsFluidSelfTest('Blocks')]`) und `fluid:kit:ncss-update`.
- **Bruch:** Namensräume `Klxm\FluidPlus\Kit\Fluid` und `Klxm\FluidPlus\Kit\Native` (vorher `Klxm\Fluid\Kit\…`).
- Verlangt fluid ab 1.0.0-beta.26.
