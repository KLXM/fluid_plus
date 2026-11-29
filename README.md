# fluid plus – the complete fluid for REDAXO 6

[Deutsch](README.de.md)

[fluid](https://github.com/KLXM/fluid) is the core: editing on the website, for anyone who only wants that. **fluid
plus** adds everything else for complete websites: kits with elements and design, and step by step news, forms and
data lists (YForm), search, glossary, charts and the connection to [routes](https://github.com/KLXM/routes) (websites,
domains, one login for all domains, SEO and GEO).

General addons such as routes, tiptap, image_editor, video_editor and meta_extras stay independent of fluid. fluid
plus uses them and docks onto fluid through its extension API.

## Installation

```bash
composer require klxm/fluid_plus
php bin/console migrate
```

This also installs fluid, routes, tiptap, navigation_array and meta_extras.

## Contents

| Part | State |
|---|---|
| Kit „fluid“ (elements, views, template, design) | moved from fluid (1.0.0-beta.1) |
| Kit „NativeCSS“ | moved from fluid (1.0.0-beta.1) |
| News as pages (news area) **or as records** (YForm table „News“), both in the element „Posts“ | available (records since 1.0.0-beta.19) |
| Search | available |
| YForm functions, glossary, charts, hotspots, routes connection, MCP tools | follow step by step |

The kit is NativeCSS, namespace `Klxm\FluidPlus\Kit\Native` (the former kit “fluid” has gone up in it).
Own elements extend `Klxm\FluidPlus\Kit\Native\FluidBlock`.

## License

MIT, © KLXM Crossmedia GmbH
