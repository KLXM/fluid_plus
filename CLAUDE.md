@AGENTS.md

# fluid plus – Orientierung für Claude Code

- **Einstieg:** `src/FluidPlusAddon.php` (`boot()`), dann das Kit: `kits/native/kit.php` (über `base.php` und
  `design.php`), ein Element in `kits/native/src/Module/` und seine View in `kits/native/views/`.
- **Kern oder fluid plus?** Editor, Felder, Kit-System, Datensätze (`Klxm\Fluid\Data\…`) liegen in fluid. Hier liegt alles
  mit Kit, Elementen, News, Suche, Diagrammen, Glossar-Anbindung und MCP. Neues, das jedes Projekt ohne Kit braucht,
  gehört in fluid.
- **Doku zuerst lesen:** `docs/entwickler.md` von fluid (Abschnitte „Ein eigener Block“, „NativeCSS im Kit NativeCSS“,
  „News (fluid_plus)“, „MCP-Server“), hier `docs/nativecss-elemente.md` (Stand der Elemente) und `CHANGELOG.md`.
- **Demo:** `bin/console fluid:demo --set=redaxo6` (einzelne Seiten mit `--page=slug`, Beispielzeilen der YForm-Tabellen mit `--yform`, Übersetzung mit `--lang=en`);
  Inhalte in `kits/native/demo-redaxo6.php` und `.en.php` – beide gleich halten.
- **Lokale Testinstallation:** eine REDAXO-6-Installation, in die fluid und fluid plus als Composer-Pfad-Repositories
  eingebunden sind (als Kopie, nicht als Symlink). Nach Änderungen dort `composer reinstall klxm/fluid_plus` und
  `bin/console migrate`, danach `bin/console fluid:selftest` und die Tests mit `REDAXO_BOOTSTRAP=…/.tools/bootstrap.php`.
- **Skills** in `.claude/skills/`: `nativecss-element` (neues Element im Kit), `news-tabelle` (eigene News-Tabelle mit
  YForm), `fluid-mcp` (MCP-Zugang einrichten und testen).
