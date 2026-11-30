# fluid plus – the complete fluid for REDAXO 6

[Deutsch](README.de.md)

[fluid](https://github.com/KLXM/fluid) is the core: editing on the website, for anyone who only wants that. **fluid
plus** adds everything else for complete websites: kits with elements and design, and step by step news, forms and
data lists (YForm), search, glossary, charts – addresses, domains and SEO
fields come from [yrewrite](https://github.com/yakamara/yrewrite).

General addons such as tiptap, image_editor, video_editor and meta_extras stay independent of fluid. fluid
plus uses them and docks onto fluid through its extension API.

## Installation

```bash
composer require klxm/fluid_plus
php bin/console migrate
```

fluid plus is the full package: this also installs fluid, yrewrite, YForm, tiptap, nav, meta_extras, glossary,
image_editor, video_editor and routes.

## Contents

| Part | State |
|---|---|
| Kit „NativeCSS“ with all elements (the former kit “fluid” has gone up in it) | available (one kit since 1.0.0-beta.8) |
| News as pages (news area) **or as records** (YForm table „News“), both in the element „Posts“ | available (records since 1.0.0-beta.19) |
| Search | available |
| Charts, MCP server (Backend → AddOns → fluid plus → MCP), connection to the addon glossary | available (1.0.0-beta.2 and .3) |
| YForm functions, hotspots | elements available, the technology still lives in fluid and moves step by step |

The kit is NativeCSS, namespace `Klxm\FluidPlus\Kit\Native` (the former kit “fluid” has gone up in it).
Own elements extend `Klxm\FluidPlus\Kit\Native\FluidBlock`.

## License

MIT, © KLXM Crossmedia GmbH
