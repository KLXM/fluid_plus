# fluid plus – das vollständige fluid für REDAXO 6

[English](README.md)

[fluid](https://github.com/KLXM/fluid) ist der Kern: Bearbeiten auf der Website, für alle, die nur das wollen. **fluid
plus** bringt alles Weitere für vollständige Websites mit: Kits mit Elementen und Design und nach und nach Blog,
Formulare und Datenlisten (YForm), Suche, Glossar, Diagramme und die Anbindung an [routes](https://github.com/KLXM/routes)
(Websites, Domains, eine Anmeldung für alle Domains, SEO und GEO).

Allgemeine AddOns wie routes, tiptap, image_editor, video_editor und meta_extras bleiben unabhängig von fluid. fluid
plus nutzt sie und dockt über die Erweiterungs-API an fluid an.

## Installation

```bash
composer require klxm/fluid_plus
php bin/console migrate
```

Damit kommen auch fluid, routes, tiptap, navigation_array und meta_extras.

## Inhalt

| Teil | Stand |
|---|---|
| Kit „NativeCSS“ mit allen Elementen (das frühere Kit „fluid“ ist darin aufgegangen) | da (ein Kit seit 1.0.0-beta.8) |
| News als Seiten (News-Bereich) **oder als Datensätze** (YForm-Tabelle „News“), beide im Element „Beiträge“ | da (Datensätze seit 1.0.0-beta.19) |
| Suche | da |
| Diagramme, MCP-Server (Backend → AddOns → fluid plus → MCP), Anbindung an das AddOn glossary | da (1.0.0-beta.2 und .3) |
| YForm-Funktionen, Hotspots, Anbindung an routes | Elemente da, die Technik liegt noch in fluid und zieht nach und nach um |

Das Kit ist NativeCSS, Namensraum `Klxm\FluidPlus\Kit\Native` (das frühere Kit „fluid“ ist darin aufgegangen).
Eigene Elemente erweitern `Klxm\FluidPlus\Kit\Native\FluidBlock`.

## Lizenz

MIT, © KLXM Crossmedia GmbH
