---
name: fluid-mcp
description: MCP-Zugang von fluid plus einrichten, mit Claude Code oder anderen KI-Werkzeugen verbinden und testen – Server einschalten, Schlüssel erzeugen, Tabellen freigeben, öffentlichen Zugang setzen, Werkzeuge per curl prüfen. Verwenden, wenn eine Website mit fluid plus per KI gelesen oder bearbeitet werden soll oder am MCP-Server (src/Mcp) gearbeitet wird.
---

# MCP-Server von fluid plus

`Klxm\FluidPlus\Mcp\Server` – Model Context Protocol über „Streamable HTTP“, zustandslos, nur `POST`, JSON-Antworten.

- Endpunkt: `https://example.org/fluid-mcp` (ohne schöne Adressen `…/index.php?fluid_mcp=1`; `#[AsRoutesEndpoint]`).
- Anmeldung: `Authorization: Bearer fluid_…` (alternativ `X-Api-Key`). In `rex_fluid_mcp_token` steht nur der Hash.
- Ein Schlüssel handelt als REDAXO-Benutzer: dessen Struktur- und Modulrechte gelten, Aktivität und Versionen nennen ihn.
- Alles ist aus, bis ein Admin es einschaltet. Grenzen: 300 Anfragen je 5 Minuten und Schlüssel, 60 öffentlich je IP.

## 1. Einrichten (Backend → AddOns → fluid plus → MCP, nur Admins)

1. **MCP-Server: einschalten.** Die Seite zeigt die Adresse des Endpunkts.
2. Optional **Öffentlicher Zugang** („ohne Schlüssel lesbar“) mit Seiten, Suche, News-Beiträge – nur veröffentlichte
   Inhalte, nie Entwürfe, nie schreiben. Öffentliche Datentabellen nur ohne persönliche Daten.
3. **Datentabellen für Schlüssel** (nur mit YForm): je Tabelle „kein Zugriff“, „lesen“ oder „lesen und ändern“ –
   z. B. die News-Tabelle `rex_fluid_news`. Postfach-Tabellen mit Anfragen nur, wenn es sein muss.
4. Optional **Hinweise für die KI** (max. 1000 Zeichen) – landen in den `instructions` beim `initialize`.
5. **Neuer Schlüssel:** Name, „Handelt als Benutzer“, Darf (nur lesen / lesen und ändern), Gültig bis, „darf
   veröffentlichen“ (wirkt nur mit „lesen und ändern“ und dem Recht `version[live_version]` des Benutzers).
   Der Schlüssel erscheint **nur einmal**, zusammen mit dem fertigen Befehl für Claude Code und JSON für andere Programme.

Möglichst einen eigenen Benutzer mit passenden Rechten anlegen statt eines Admins; Schlüssel mit Ablaufdatum.

## 2. Verbinden

```bash
claude mcp add --transport http fluid https://example.org/fluid-mcp --header "Authorization: Bearer $FLUID_MCP_TOKEN"
```

Andere Programme (Cursor, Claude Desktop …):

```json
{"mcpServers": {"fluid": {"type": "http", "url": "https://example.org/fluid-mcp", "headers": {"Authorization": "Bearer …"}}}}
```

Den Schlüssel nie in ein Repository, eine Doku oder einen Commit schreiben – Umgebungsvariable oder lokale Konfiguration.

## 3. Testen ohne KI-Werkzeug

```bash
URL=https://example.org/fluid-mcp
H=(-H "Authorization: Bearer $FLUID_MCP_TOKEN" -H "Content-Type: application/json")
curl -s $URL "${H[@]}" -d '{"jsonrpc":"2.0","id":1,"method":"initialize","params":{"protocolVersion":"2025-06-18","clientInfo":{"name":"curl","version":"1"}}}'
curl -s $URL "${H[@]}" -d '{"jsonrpc":"2.0","id":2,"method":"tools/list"}'
curl -s $URL "${H[@]}" -d '{"jsonrpc":"2.0","id":3,"method":"tools/call","params":{"name":"site_overview","arguments":{}}}'
```

Erwartet: 404 bei ausgeschaltetem Server, 401 ohne bzw. mit ungültigem Schlüssel, 405 bei `GET`, 429 bei zu vielen Anfragen.

## 4. Werkzeuge (`src/Mcp/Tools.php`)

Die Liste hängt vom Zugang ab – was nicht erlaubt ist, erscheint gar nicht.

| Werkzeug | Zweck | Zugang |
|---|---|---|
| `site_overview` | Name, Adresse, Sprachen, News-Bereiche (`blogs`), Tabellen, Rechte – zuerst aufrufen | alle |
| `list_pages`, `get_page` | Seitenbaum; Seite mit Blöcken (Entwurf oder `version: live`) | Schlüssel, öffentlich falls frei |
| `search` | Volltextsuche über veröffentlichte Seiten | Schlüssel, öffentlich falls frei |
| `list_posts` | Beiträge eines News-Bereichs (News als Seiten) | Schlüssel, öffentlich falls frei |
| `list_block_types` | Elemente mit Feldern – vor `add_block`/`update_block` | Schlüssel |
| `list_entries`, `get_entry` | Einträge freigegebener YForm-Tabellen (auch News als Datensätze) | Tabelle freigegeben |
| `save_entry` | Eintrag anlegen/ändern, YForm prüft; wird direkt gespeichert, Feld `status` regelt Entwurf/online | „lesen und ändern“ |
| `add_block`, `update_block`, `move_block`, `set_block_online`, `delete_block`, `create_page` | Seiten bearbeiten – immer im **Entwurf** | „lesen und ändern“ |
| `publish_page` | Entwurf veröffentlichen | „darf veröffentlichen“ |

## 5. Am Server arbeiten

- `Server::initialize()` (`instructions`) und die Beschreibungen in `Tools::all()` sind Anweisungen für LLMs: englisch,
  knapp, passend zum Stand (Seiten aus Blöcken, Entwurf → Veröffentlichen, News als Seiten und als Datensätze).
- Schreiben nur über `Content` mit den Wegen des Editors (Entwurf, Versionen, Aktivität); öffentlicher Zugang nie schreibend.
- Fehler der Werkzeuge als `ApiError` (kommt als `isError` zurück), Meldungen englisch.
- Danach: `php -l src/Mcp/*.php`, `php tools/check-optional.php`, curl-Test wie oben mit Schlüssel „nur lesen“,
  „lesen und ändern“ und öffentlich.
