# Elemente auf NativeCSS – Arbeitsliste

Stand 28.11.2026. Ziel (Thomas): NativeCSS kann alles, was das Kit „fluid“ konnte. Jedes Element baut auf
NativeCSS-Komponenten auf; fehlt eine, entsteht sie in NativeCSS selbst (Pull Request in skerbis/nativecss), damit
alle sie nutzen können. Elemente ohne saubere NativeCSS-Darstellung werden umgebaut oder gestrichen.

## Schon auf NativeCSS (19)

cards, compare, cta, datalist, faq, hero, logos, media_text, pricing, quote, scrolly, stats, steps, video

Seit beta.9 (28.11.): tabs (`ncss-tabs`), slider (`ncss-slideshow`, dafür skerbis/nativecss#15: fade, loop, arrows, dots),
gallery (`ncss-grid`/`ncss-masonry`/`ncss-justified` aus #15, `lightbox`), code (`code-block` + Prism), downloads
(`downloads`, serverseitig gerendert)

## Noch mit fluid-CSS über die Token-Brücke (12)

| Element | Zustand heute | NativeCSS-Komponente | Weg |
|---|---|---|---|
| map | über klxm/maps (`<vectormap>`) | – | erledigt (maps) |
| search | sauber | `search`, `livesearch` | umbauen |
| form | sauber | Formular-Helfer, `floating-label`, `input-group` | YForm-Theme auf NativeCSS |
| features | sauber | `tile`, `card` | umbauen |
| contact | sauber | `card`, `tile`, `map` | umbauen |
| posts | sauber | `card`, `pagination`, `pill-group` | umbauen |
| richtext | sauber | Grundtypografie, `marginnote` | prüfen, Prose angleichen |
| layout | sauber | Raster-Helfer | prüfen |
| bento | sauber | `.ncss-bento` (`--hero`, `--mosaic`) – gibt es schon | umbauen |
| glossary | sauber | – (`search`, `pill-group` als Teile) | **neue Komponente in NativeCSS** |
| hotspots | sauber | – | **neue Komponente in NativeCSS** |
| chart | Farben fest (Blau/Orange) | – (ECharts) | Farben aus den Tokens der Vorlage |

## Danach

- Schriften bei Bedarf von fontsource (wie KLXM Studio `Core\Fonts`): Kit/Vorlage nennt Schriften und Stärken.
- 10 stark unterschiedliche Vorlagen für NativeCSS.
