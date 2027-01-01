# Changelog

## 1.0.0-beta.59 – 2027-01-02

- Kit „NativeCSS“, Mega-Menü: Lange Spalten verteilen sich auf Unterspalten statt gekürzt zu werden – bis 24 Einträge steht alles im Menü. Erst darüber endet die Spalte in einem Link, der sagt, wohin er führt („Alle 30 Seiten von ‚KLXM AddOns‘ →“ statt „Alle 30 anzeigen“). NativeCSS 1.9.1.

## 1.0.0-beta.58 – 2027-01-01

- Kit „NativeCSS“: Die per `@import` geladenen NativeCSS-Dateien tragen jetzt eine Version (`?v=…`). Nach einem Update bekommen Besucher so sofort die neuen Dateien statt alter aus dem Browser-Cache – mit beta.57 konnte das neue Menü bei wiederkehrenden Besuchern kaputt aussehen.

## 1.0.0-beta.57 – 2027-01-01

- Kit „NativeCSS“: Menüs mit vielen Seiten sind bedienbar. **Untermenüs** (Design → Navigation): „Automatisch“ (Standard) öffnet bei einem Menüpunkt mit dritter Ebene oder mehr als 8 Unterseiten ein **Mega-Menü** mit Spalten über die ganze Kopfleiste – je Unterseite mit eigenen Seiten eine Spalte, lange Spalten zeigen 8 Einträge und „Alle {n} anzeigen →“; sonst eine Liste. Dazu „Liste“ und „Mega-Menü“ fest.
- Die Liste ist so breit wie ihr Inhalt (ohne Trennung mitten im Wort), nie höher als das Fenster und scrollt in sich – auch bei fixierter Kopfleiste ist das Ende erreichbar.
- Jede Ebene lässt sich auf- und zuklappen (Link bleibt Link, daneben ein eigener Schalter): im Menü-Blatt auf dem Handy, in Listen-Untermenüs und im Kopfbereich „Seitenleiste“ und „Nur Menü-Knopf“ (dort als Baum ab der ersten Ebene). Der Zweig der aktuellen Seite ist offen.
- **Menütiefe** (Design → Navigation): 2, 3, 4 oder alle Ebenen (Standard: alle, bisher fest 3).
- NativeCSS mit Zweigen (`.ncss-nav-branch`), Mega-Menü über die ganze Breite (`.ncss-nav-dropdown--mega`) und scrollbaren Untermenüs – NativeCSS 1.9.0.

## 1.0.0-beta.56 – 2027-01-01

- Kit NativeCSS: Der versteckte Hinweis „(öffnet in neuem Tab)“ in Navigation, Social-Links, Downloads und Videos passt jetzt auch auf Seiten in Sprachen, für die das Kit keine Übersetzung hat (vorher blieb er dort deutsch). **Verlangt** fluid ≥ 1.0.0-beta.71.

## 1.0.0-beta.55 – 2027-01-01

- Kit „NativeCSS“ barrierefrei von selbst: Links auf eigene Domains (auch andere yrewrite-Domains der Installation) öffnen nicht mehr in neuem Tab; Links, die das tun (Navigation, Buttons, Social Media), haben einen versteckten Hinweis „(öffnet in neuem Tab)“.
- Seiten ohne Überschrift erster Ordnung bekommen eine versteckte `h1` mit dem Seitennamen.
- Logos: verlinkte Logos haben immer einen Alternativtext (Name, sonst Titel), nicht verlinkte dekorative Kopien des Laufbands `alt=""`. `img()` kennt die Optionen `link` (`text` oder `only`) und `label`; ein Dateiname wird nie Alternativtext.
- `kit.php`: `sr_only` nennt die Klasse für versteckten Text (`sr-only`). **Verlangt** fluid ≥ 1.0.0-beta.70.

## 1.0.0-beta.54 – 2027-01-01

- Element „Scrollytelling“: Die Bilder der Schritte haben ihren Alternativtext aus dem Medienpool; bisher war die ganze Bildspalte für Screenreader ausgeblendet und jedes Bild hatte `alt=""`. Nur ein Schritt ohne eigenes Bild, der das vorige wiederholt, bleibt ausgeblendet.

## 1.0.0-beta.53 – 2027-01-01

- Kit „NativeCSS“: Definitionslisten im Fließtext (`<dl>`) sind gestaltet – Begriff fett, Erklärung eingerückt mit feiner Linie; gilt auf der Website und beim Bearbeiten. Das Werkzeug „Definitionsliste“ bringt fluid ≥ 1.0.0-beta.69 mit tiptap ≥ 1.0.0-beta.24.

## 1.0.0-beta.52 – 2027-01-01

- Menü auf dem Handy: Beim Öffnen ist das Untermenü mit der aktuellen Seite aufgeklappt und die Seite im Bild; bisher war nach jedem Seitenaufruf alles zugeklappt. Der Menüpunkt über der aktuellen Seite ist auch zugeklappt hervorgehoben. NativeCSS 1.8.2.
- Keine Seiten mehr im AddOn: Die Demo-Inhalte samt Bildern (16 MB) sind ausgezogen. Eine kleine übliche Website zum Loslegen liefert **fluid starter** ([klxm/fluid_starter](https://github.com/KLXM/fluid_starter) (`fluid:demo --set=starter`)), die Inhalte von fluid.klxm.de liegen in [klxm/fluid_website](https://github.com/KLXM/fluid_website).
- **Verlangt** fluid ≥ 1.0.0-beta.68 (Inhalts-Sets mit `#[AsFluidDemo]`).

## 1.0.0-beta.51 – 2027-01-01

- Reiter „App & Icon“ nutzt das neue AddOn [klxm/webapp](https://github.com/KLXM/webapp) (Favicon, App-Icons, Web-App) statt routes; fluid plus verlangt es. Die Migration, die das Favicon der Website-Einstellungen nach routes übernahm, entfällt – Icons jetzt unter Web-App & Icons oder im Reiter einstellen. Klasse `Klxm\FluidPlus\Routes\AppTab` heißt jetzt `Klxm\FluidPlus\WebApp\AppTab`. **Verlangt** routes ≥ 1.0.0-beta.18 und webapp ≥ 1.0.0-beta.1.

## 1.0.0-beta.50 – 2027-01-01

- **Reiter „App & Icon“** in den Website-Einstellungen (mit klxm/routes): Favicon und App-Icon der aktuellen Domain aus Buchstaben oder einem Bild, Form, Farben, Name der App, installierbar als Web-App, Offline-Modus. Die Werte stehen in routes (Backend „App und Icon“ mit weiteren Einstellungen); fluid gibt sein Favicon dann ab (`FLUID_FAVICON`), der Name der Website wird Name der App. Die Markierung im Kopf des Kits „NativeCSS“ (ohne Logo) zeigt das App-Icon.
- Migration: Ein Favicon (SVG oder PNG) aus den Website-Einstellungen wird für alle Domains ohne eigene Einstellungen das App-Icon in routes. Das Feld „Favicon“ entfällt in den Website-Einstellungen, solange routes installiert ist. **Verlangt** fluid ≥ 1.0.0-beta.67 und routes ≥ 1.0.0-beta.17.
- **Suche als eigenes AddOn** [klxm/search](https://github.com/KLXM/search): Index, Konsole und API liegen jetzt dort, fluid plus verlangt es. Das Element „Suche“ und das MCP-Werkzeug `search` nutzen `Klxm\Search\Search` (das MCP-Werkzeug fand die Klasse nach dem Umzug in fluid plus nicht mehr). Der Befehl heißt `search:index` (vorher `fluid:search-index`), der Extension Point `Klxm\Search\ExtensionPoint\SearchDocument` (vorher `FLUID_SEARCH_DOCUMENT`); `Klxm\FluidPlus\Search\Search` entfällt. Der alte Index unter `data/addons/fluid_plus/search` wird nicht mehr gebraucht und kann gelöscht werden.
- Demo „REDAXO 6“: Bereich „REDAXO 6“ auf den Stand des Cores vom Dezember 2026 gebracht (deutsch und englisch) – View-Komponenten statt Fragmente, Extension Points als Klassen mit `#[AsExtension]` (mit Beispiel), der neu gebaute Medienpool und die Arbeitsversion, die einen Artikel als Ganzes veröffentlicht; Gegenüberstellung REDAXO 5/6 um diese Punkte ergänzt, Labels im Markup-Beispiel stehen über den Feldern. Neue Backend-Screenshots (`redaxo6-backend-*.jpg`).
- Hero mit Hintergrund „fluid“: Die Lavalampe bleibt ohne das CSS des Kits verborgen – in der Vorschau eines Blocks im Backend erschien sie bisher als großer schwarzer Fleck.
- Kit „NativeCSS“, Hauptmenü: drei Ebenen statt zwei – Unterseiten einer Seite im Aufklappmenü stehen eingerückt darunter (auch im Menü auf dem Handy). Bisher fehlte die dritte Ebene im Menü ganz.
- News-Beiträge: Im Bearbeiten-Modus öffnet ein Klick auf den Kopf des Beitrags (Titel, Datum, Autor, Tags, Bild) die Seiteneinstellungen mit den Bereichen „Beitrag“, „Soziale Netzwerke“ (Teaserbild) und „Suchmaschinen“ (Kurztext). Verlangt fluid mit `data-fluid-page`.
- Kit „NativeCSS“: Beim Bearbeiten von Text direkt auf der Seite behalten Absätze, Listen und Initiale ihre Abstände (die Regeln von `.prose` gelten auch im Editor). Verlangt für Code-Auszeichnungen fluid mit Inline-Code im Profil `tiptap.fluid`.
- Hintergrund „fluid“: Im Hero steht statt des Tropfens eine Lavalampe – Blasen in der Akzentfarbe steigen und sinken, verschmelzen und reißen wieder ab, mit Glanz, Glut und einem Verlauf von hell nach kräftig (im hellen Modus ohne Abdunklung; SVG-Filter, CSP-tauglich). Zum Text hin und nach oben blendet sie aus, auf schmalen Bildschirmen tritt sie weit zurück und der Text bekommt einen leichten Hof – Kontrast nach WCAG AA in hell und dunkel zu jedem Zeitpunkt der Animation geprüft. Mit reduzierter Bewegung steht sie still. Heros ohne die neue Ausgabe behalten den Tropfen, der jetzt gleichmäßig fließt.
- Demo „REDAXO 6“, Seite „Native Module“: Vergleich „fluid-Element oder normales Modul?“ als Tabelle und Hinweis, dass Texte normaler Module direkt auf der Seite getippt werden (deutsch und englisch).
- Demo „REDAXO 6“: News-Beitrag „Ho ho ho: fluid und fluid plus sind komplett“ (deutsch und englisch) – normale Module auf der Seite, Rückgängig und Wiederholen, Feinschliff; Bilder `fluid-weihnachten-2026.jpg`, `fluid-module-inline.jpg` und `fluid-rueckgaengig.jpg`.
- Demo „REDAXO 6“: News-Beitrag „Vom Modul zum Element – Schritt für Schritt“ (deutsch und englisch) – Unterschied zwischen Modul und Element mit der Vergleichstabelle, Umbau in vier Schritten mit Code; Bild `fluid-modul-zu-element.jpg`.

## 1.0.0-beta.49 – 2026-12-23

- An den REDAXO-Core angepasst (#6906, typisierte Extension Points für Start, Ausgabe und Sitzung): News und News als Datensätze starten über `AddonsBooted`. **Verlangt** REDAXO-Core 6.x ab #6906.

## 1.0.0-beta.48 – 2026-12-23

- An den REDAXO-Core angepasst (#6892, typisierte Extension Points des Backend-Layouts): die MCP-Seite unter fluid hängt an `BackendPagesPrepared`. **Verlangt** REDAXO-Core 6.x ab #6892.

## 1.0.0-beta.47 – 2026-12-22

- Kit NativeCSS: Schriften des Style-Editors als Textformate – „Wie Überschriften“, „Wie Fließtext“, „Wie Code“ im Menü „Textformat“ (Gruppe „Schrift“), sie ändern sich mit dem Design (fluid ≥ 1.0.0-beta.63).
- Demo: neuer Beitrag „Schriften und Farben des Designs im Texteditor“ (deutsch und englisch).
- Kit NativeCSS: Die Textfarben (Akzent, zweite Markenfarbe, gedämpft, Erfolg, Warnung, Gefahr) zeigen im Menü einen Farbkreis, Akzent und Markenfarben in den Werten des Designs.

## 1.0.0-beta.46 – 2026-12-22

- Demo „REDAXO 6“: neuer News-Beitrag „Der neue Medienpool im Core – und unsere AddOns ziehen mit“ (deutsch und englisch), Bilder `fluid-medienpool-core.jpg`, `fluid-medienpool-fokus.jpg` und `fluid-quickbar-mediensuche.jpg`.
- **Verlangt** klxm/fluid ≥ 1.0.0-beta.62.
- Suche: „nicht indexieren“ aus yrewrite gilt je Sprache (yrewrite #640, `rex_article_translation`).
- Demo „REDAXO 6“: neuer News-Beitrag „Neu: ein Proxy für alles Externe, Schriften vom eigenen Server – und fluid auf dem neuen Core“ (deutsch und englisch), Bilder `fluid-proxy-system.jpg` und `fluid-backend-spalten-core.jpg`.
- Schriften des Kits NativeCSS kommen über das neue AddOn klxm/fonts (mit fluid ≥ 1.0.0-beta.62): geladen erst, wenn sie gebraucht werden, ausgeliefert von der eigenen Domain.
- Demo „REDAXO 6“: neue Seite **„Schriften“** im Bereich plus (deutsch und englisch) – Schriftsuche im Style-Editor mit Live-Vorschau, eigene Schriften mit Web-Prüfung, *System › Schriften*; Bilder `fluid-schriften-suche.jpg` und `fluid-schriften-system.jpg`. Die Übersicht „plus“ verlinkt sie.

## 1.0.0-beta.45 – 2026-12-16

- Demo „REDAXO 6“: News „Neu seit Ende November: Karten, PDF, Video.js – und die Arbeitsversion im Core“ (deutsch und englisch) mit Bild `fluid-karten.jpg`.

## 1.0.0-beta.44 – 2026-12-12

- MCP: Schreiben startet die Arbeitsversion mit dem Live-Stand (`ArticleRevision::prepare()`), „unveröffentlichte Änderungen“ kommen vom Core (`ArticleRevision::hasChanges()`). Verlangt fluid ≥ 1.0.0-beta.61 (Arbeitsversion des Cores, REDAXO-Core #6852).
- Demo „REDAXO 6“, Seite „Karten“: Knopf „maps auf GitHub“ und Link „pdf auf GitHub“.
- Element „Karte“: neues Feld **Kartenprofil** (Profile von maps, z. B. mit Orten aus einer Datenquelle, Suche, Filter und Liste). Mit Profil ist der eigene Ort optional – ohne ihn passt sich die Karte den Orten des Profils an; Höhe, Kartenstil und Farben kommen weiter vom Element.
- Element „Karte“: **Darstellung „Bild (SVG, ohne JavaScript)“** – der Server zeichnet die Karte mit `Maps::staticImage()`, hell und dunkel nach dem Farbschema des Geräts, in den Farben des Designs. Gut für schnelle oder druckfertige Einbindungen.
- Beides nur, wenn die installierte Version von maps es kann (`class_exists`/`method_exists`); vorhandene Inhalte bleiben unverändert.
- Demo „REDAXO 6“, Seite „Karten“: Abschnitte „Viele Orte: suchen, filtern, in der Nähe“ (Profil `fluid_demo.places` aus fluid_demo), „Karte als Bild“, Barrierefreiheit/Export/Offline/Formen, „Karten im PDF“ (nur mit fluid_demo und klxm/pdf) und weitere Code-Beispiele (Datenquelle, Profil, SVG) – deutsch und englisch.

## 1.0.0-beta.43 – 2026-12-11

- **Karten über das neue AddOn [maps](https://github.com/KLXM/maps)** (`klxm/maps`, jetzt Abhängigkeit). Das Element „Karte“ und die Karte im Element „Kontakt“ geben `<vectormap>` von maps aus: alle Anfragen über den eigenen Server, Kartenstile von maps, neu ein Farb-Theme, ein Knopf „Vollbild“ und „Route planen“ als Auswahl der Karten-Apps (Google Maps, Apple Karten, OpenStreetMap, Waze). Die Option „Erst nach Klick laden“ entfällt – die Karte lädt ohnehin erst, wenn sie ins Bild kommt, und ohne Kontakt zu Dritten.
- Karten-Theme „Passend zur Website“ (Standard): Die Karte übernimmt die Farben des Designs (Hintergrund, Linien, Text, Akzent; Wasser, Grün und Straßen leitet maps daraus ab) – hell und dunkel, sie wechselt mit dem Farbschema der Seite. Im Element lässt sich stattdessen jedes Theme von maps oder der Original-Kartenstil wählen; die Karte im Element „Kontakt“ nutzt immer die Website-Farben.
- Ohne maps fehlt das Element „Karte“ in der Auswahl (`requires: 'maps'`).
- NativeCSS 1.7.1: „Größere Text- und Zeilenabstände“ (Profil „Leichter lesen“) gilt nur noch für Lesetext – Kopfzeile, Navigation, Knöpfe und das Fenster „Darstellung“ bleiben unverändert.
- Verlangt fluid ≥ 1.0.0-beta.60 (`Klxm\Fluid\Geo`).

## 1.0.0-beta.42 – 2026-12-11

- Kit NativeCSS: Das Fenster „Darstellung“ (Einstellungen für Besucher) kommt mit NativeCSS 1.7.0. Es ist kompakter und beginnt mit Profilen: „Wie mein Gerät“, „Besser sehen“, „Leichter lesen“, „Ruhige Seite“ und „Mit Tastatur“. Unter „Selbst einstellen“ lassen sich Farbe, Text und Bedienung einzeln anpassen; ein angepasstes Profil ist markiert.
- Die Texte des Fensters stehen deutsch in der Sie-Form und laufen über `lt()`: Englisch liegt in `kits/native/lang/site/en.php`, weitere Sprachen über `lang/site/{code}.php` oder den Extension Point `FLUID_SITE_TRANSLATIONS`.
- NativeCSS 1.7.0 liegt im Kit (`assets/ncss`), darunter die neue Morph-Variante `ncss-morph--auto` (noch ohne Element).

## 1.0.0-beta.41 – 2026-12-08

- Backend fluid → MCP: Neue Zugangsschlüssel legt man über den Knopf „Neuer Schlüssel“ im Kopf der Schlüssel-Liste an. Das Formular öffnet im Dialog des Kerns statt in einem eigenen Bereich unten auf der Seite.

## 1.0.0-beta.40 – 2026-12-08

- Backend: Die Zugangsschlüssel des MCP-Servers stehen jetzt als Reiter „MCP“ unter AddOns → fluid. fluid plus hat keinen eigenen Menüeintrag mehr.

## 1.0.0-beta.39 – 2026-12-08

- Demo: Das Markdown-Beispiel (Quelltext und Block zum Ausprobieren) steht jetzt auf der Seite „fluid-Projekt“ hinter „Ein eigener Block“ statt bei „Native Module“ – es ist ein fluid-Block, kein gewöhnliches Modul.

## 1.0.0-beta.38 – 2026-12-08

- Demo „Native Module“: Die Einleitung zum Markdown-Beispiel sagt jetzt, wo man klickt (in den Text unter dem Quelltext) und dass „Quelltext“ in der Werkzeugleiste das Markdown zeigt. Die Taste kommt mit klxm/tiptap 1.0.0-beta.18.

## 1.0.0-beta.37 – 2026-12-08

- Demo „Native Module“: Beispielblock „Markdown-Text“ mit Quelltext – Text als Markdown gespeichert, direkt auf der Seite bearbeitbar (deutsch und englisch). Verlangt fluid ≥ 1.0.0-beta.55.

## 1.0.0-beta.36 – 2026-12-08

- Darstellungs-Menü für Besucher: Auf schmalen Bildschirmen öffnet es als Overlay mittig über der Seite (abgedunkelter Hintergrund, scrollbar), statt am Knopf im Menü zu hängen, wo es breiter als das Menü war und unten abgeschnitten wurde.

## 1.0.0-beta.35 – 2026-12-03

- **Video.js** spielt Videos und Audio im Element „Video & Audio“ (neue Abhängigkeit `klxm/videojs`): eigene Dateien mit Webfassungen, Standbild und Untertiteln aus video_editor oder dem Element, YouTube und Vimeo mit consent_kit hinter dessen Platzhalter (Standbild vom eigenen Server). Ohne consent_kit bleibt für YouTube/Vimeo die Zwei-Klick-Lösung von fluid.
- Audio: Cover und je Datei ein Player mit Titel und Interpret, Kapitel als Spur.
- Farben, Fokus und Ecken des Players kommen aus dem Kit. Die Gestaltungsseite von Video.js kann sie überschreiben.
- Die Player von NativeCSS lädt das Kit nicht mehr, Stylesheet und Skript von Video.js nur auf Seiten mit Player.

## 1.0.0-beta.34 – 2026-11-30

- Der Editor bietet nur Elemente an, die das gewählte Kit ausgibt: mit View des Kits oder mit eigenem `output()` in der Klasse. Verlangt fluid ≥ 1.0.0-beta.52.

## 1.0.0-beta.33 – 2026-11-30

- Bilder in „Scrollytelling“ und gestapelten Karten laden anderthalb Bildschirmhöhen vorher, statt erst beim Erscheinen.
- NativeCSS 1.5.3.

## 1.0.0-beta.32 – 2026-11-30

- **yrewrite statt routes:** Adressen und SEO-Felder kommen von yrewrite (Pflicht, verlangt fluid ≥ 1.0.0-beta.50). RSS-Feeds stehen unter `{Seite}?feed=rss`.
- **Das volle Paket:** YForm, image_editor, video_editor und routes kommen jetzt mit. routes (≥ 1.0.0-beta.13) ergänzt yrewrite und bringt „SEO & KI“, Kurzlinks und den Domainwechsel in den Editor.
- Datenliste und News als Datensätze nutzen die frei definierbaren Adressen von fluid (`RecordUrls`).
- Demo: Beitrag „fluid setzt auf yrewrite“, Seite „Adressen“ neu, Texte auf dem aktuellen Stand.

## 1.0.0-beta.31 – 2026-11-30

- **Navigation mit [nav](https://github.com/KLXM/nav) statt navigation_array:** Das Menü des Kits kommt aus nav. Start der Website, Ausschluss anderer Websites (klxm/routes) und Einträge von Datenlisten (fluid) liefert nav jetzt selbst – das Template rechnet nichts mehr nach.
- **Menütitel und Link-Ziel:** Kopf-, Handy- und Fußmenü zeigen „Titel in der Navigation“ und öffnen Menüpunkte mit „Link in neuem Fenster öffnen“ in einem neuen Fenster (Metafelder von nav, Backend → Kategorie → Metadaten).
- Demo: Seite „Navigation“ und Installationsbefehle auf nav umgestellt (deutsch und englisch).
- Verlangt fluid ≥ 1.0.0-beta.49 und routes ≥ 1.0.0-beta.11.

## 1.0.0-beta.30 – 2026-11-30

- Demo: Beiträge nennen das neue Kennzeichen für Module – ein gelbes „M“ statt „Modul“.
- Verlangt fluid ≥ 1.0.0-beta.46.

## 1.0.0-beta.29 – 2026-11-30

- Demo: Seite „Native Module“, News „Neu: normale Module …“ und Schritt 4 der Anleitung „fluid ohne fluid plus“ beschreiben den neuen Stand: Module haben auf der Website alles, was sie im Backend können – bearbeiten, verschieben, online/offline, kopieren, ausschneiden, duplizieren, löschen und einfügen, auch Module mit eigenem `input()`. Die Leiste zeigt das Kennzeichen „Modul“. Neue Screenshots (deutsch und englisch).
- Verlangt fluid ≥ 1.0.0-beta.45.

## 1.0.0-beta.28 – 2026-11-30

- Demo: News „Neu: normale Module bearbeiten, verschieben und löschen – direkt auf der Seite“ (deutsch und englisch) zu fluid 1.0.0-beta.43, mit Verweis auf die Anleitung „fluid ohne fluid plus“.

## 1.0.0-beta.27 – 2026-11-29

- Beitrag „fluid ohne fluid plus“: Normale Module haben jetzt die Leiste von fluid (Bearbeiten, verschieben, löschen, „+“) – Text und Screenshot in Schritt 4 entsprechend, Stand fluid 1.0.0-beta.43.
- Verlangt fluid ≥ 1.0.0-beta.43.

## 1.0.0-beta.26 – 2026-11-29

- **Demo:** neuer Beitrag „fluid ohne fluid plus: Schritt für Schritt zur eigenen kleinen Website“ (deutsch und englisch) – Installation, Template, Seiten, Modul, Element, Link, Spalten, Seitenkopf und eigenes Design im Design-Editor, mit Screenshots aus einer Installation nur mit fluid.
- **Element „Code“:** Lange Zeilen machen die Seite nicht mehr breiter als das Fenster – sie scrollen im Code-Block.
- Verlangt fluid ≥ 1.0.0-beta.42 (der Beitrag beschreibt dessen Verhalten).

## 1.0.0-beta.25 – 2026-11-29

- NativeCSS 1.5.2 übernommen: der iOS-Fix für Video und Audio mit Untertiteln ist jetzt offiziell in NativeCSS (bisher lokal), dazu die Korrektur für Listen in rechtsbündigen Einträgen der abwechselnden Zeitleiste (1.5.1).

## 1.0.0-beta.24 – 2026-11-29

- **Video mit Untertiteln auf dem iPhone:** Die eigentliche Ursache war ein Fehler in iOS 18: Ein Video mit mehreren Untertitelspuren (`<track>`) lässt sich dort nicht abspielen. Der Player von NativeCSS lädt die Untertitel jetzt selbst und hängt sie per Skript ein – Untertitel-Menü, Standardsprache und Vollbild funktionieren wie bisher. Vorab übernommen aus NativeCSS (PR skerbis/nativecss#17).

## 1.0.0-beta.23 – 2026-11-29

- **Videoplayer auf dem iPhone:** Der Trailer ließ sich auf dem iPhone nicht abspielen („Dieses Video konnte nicht geladen werden“, Vollbild ging nicht). Der Player von NativeCSS hängt das Video in seine Bühne um; iOS brach dabei die Quellauswahl ab. Jetzt startet er sie danach neu. Scheitert eine Quelle trotzdem, übernimmt die normale Steuerung des Browsers statt einer Fehlermeldung. Vorab übernommen aus NativeCSS (PR skerbis/nativecss#17).

## 1.0.0-beta.22 – 2026-11-29

- **Anweisungen für KI-Assistenten:** `AGENTS.md` (Regeln für Menschen und KI), `CLAUDE.md` und Skills für Entwickler unter `.claude/skills/`: `nativecss-element` (eigenes Element im Kit NativeCSS), `news-tabelle` (eigene News-Tabelle), `fluid-mcp` (MCP-Zugang einrichten).
- MCP-Server: Die Anweisungen für KI-Werkzeuge nennen News als Seiten und als Datensätze; `save_entry` speichert direkt (Sichtbarkeit über das Feld Status). `serverInfo` meldet die Version von fluid_plus.
- README: Inhaltstabelle auf aktuellem Stand (Diagramme, MCP, Glossar vorhanden; Kit „fluid“ in NativeCSS aufgegangen).
- CI: Prüfungen `check-optional` und `check-views` bei jedem Push.

## 1.0.0-beta.21 – 2026-11-29

- Link-Felder der Elemente (Knöpfe, Karten, „Mehr“): Ein eingetippter Pfad (`/news`) führt in jeder Sprache zur passenden Fassung der Seite.
- Demo: News auf der Startseite („Neu bei fluid.“), Beitrag „Neu: eigener Stil je Bereich, News als Datensätze und mehr“, Titelbilder für alle Beiträge, Karte „Stil je Bereich“ auf „plus“.
- Verlangt klxm/routes ≥ 1.0.0-beta.8.

## 1.0.0-beta.20 – 2026-11-29

- Seitenrahmen von NativeCSS: **Logo je Seite oder Bereich** (Design → „Gilt für“, fluid 1.0.0-beta.36). Ohne eigenes Logo bleibt das der Website.
- Verlangt fluid ≥ 1.0.0-beta.36.

## 1.0.0-beta.19 – 2026-11-29

- **News als Datensätze** – parallel zu News als Seiten: Tabellen der Art „News“ (`News\Records\NewsTable`, mitgeliefert `rex_fluid_news`, weitere Blogs = weitere Tabellen im Projekt) mit Titel, Datum, Autor, Schlagworten, Kurztext, Bild, Inhalt aus Blöcken, Status und Sprache. Das Element „Beiträge“ wählt als Quelle einen News-Bereich (Seiten) oder eine News-Tabelle.
  - Liste wie bisher (Karten, Liste, Aufmacher; Blättern, Schlagworte), Detailansicht auf derselben Seite unter `/seite/titel-ID` mit Kopf, Schlagworten, Bild, Blöcken und „Älterer/Neuerer Beitrag“, RSS unter `/seite/feed.xml`, schema.org `Blog`/`BlogPosting`, Sitemap.
  - Bearbeiten auf der Website mit den allgemeinen Bausteinen von fluid 1.0.0-beta.35: „+ Neuer Beitrag“ legt einen Datensatz an, Titel, Datum, Autor, Schlagworte, Kurztext und Bild direkt auf der Seite, Inhalt als Blöcke, Leiste mit Status (Entwurf, Online, geplant) und Versionen.
  - Demo (`fluid:demo --set=redaxo6 --page=news-tabelle`, dann `--yform`): Seite „News als Datensätze“ unter Daten mit Beispielbeiträgen.
- Verlangt fluid ≥ 1.0.0-beta.35.

## 1.0.0-beta.18 – 2026-11-29

- **Zehn Vorlagen statt 24**, die sich in Farbe, Schrift und Rahmen klar unterscheiden und zusammen jede Kopf-Variante zeigen: Oranje, NativeCSS, Kanzlei, Handwerk, Agentur, Restaurant, Kultur (jetzt mit Seitenleiste), Gesundheit, Verband, Brutal. Gespeicherte Designs von Websites bleiben unverändert.

## 1.0.0-beta.17 – 2026-11-29

- **Infoleiste und Fuß-Varianten wieder da** (Design → Kopf & Fuß), im Seitenrahmen von NativeCSS: Infoleiste über dem Kopf (Telefon, E-Mail, Social Media, kurzer Text; Fläche, Akzent, Zweitfarbe oder dunkel), Fußbereich Spalten, Einfach, Zentriert oder Statement (großer Satz mit Handlungsaufruf), Hintergrund des Fußbereichs und Linie darüber (Linie, Schatten, Prägung, Farbband).
- Kontakt im Fußbereich: Symbol neben Telefon und E-Mail statt darüber.

## 1.0.0-beta.16 – 2026-11-29

- **Kopf-Varianten wieder da** (Design → Kopf & Fuß), jetzt im Seitenrahmen von NativeCSS: Leiste, Zentriert, Geteilt, Schwebend (Pille), Minimal, Seitenleiste (Logo und Menü links ab 64rem, Unterseiten im Fluss, darunter normale Leiste mit Menüknopf). Dazu Kopf beim Scrollen sichtbar halten, **neu: beim Runterscrollen ausblenden, beim Hochscrollen zeigen** (`.ncss-hide-on-scroll` von NativeCSS, Skript nur für Browser ohne scroll-state), Hintergrund des Kopfbereichs, Menüpunkte (Unterstrich, Pille, Versalien, Punkt), Höhe und Logo-Größe.
- Auf Akzent- oder Zweitfarbe erscheint das Logo als weiße Silhouette, auf dunklem Kopf die Dunkel-Variante.

## 1.0.0-beta.15 – 2026-11-29

- Hintergrund „Fließend“ im Dunkelmodus: Tropfen und Wellen leuchten in der Akzentfarbe statt schmutzig braun, Glanzpunkt in Orange statt Grau (Farben mit Transparenz statt mit dem Seitenhintergrund gemischt).
- Einstieg „Großer Schriftzug“: Der freie Bildplatz ist beim Bearbeiten ein schmaler Streifen statt einer 16:9-Fläche.

## 1.0.0-beta.14 – 2026-11-29

- Kopfleiste: Pfeil des Handlungsaufrufs dicht am Text.

## 1.0.0-beta.13 – 2026-11-29

- **Vorlage „Oranje“: Zweitfarbe Rennorange** (`#F2600C`, dunkle Schrift darauf; im Dunkelmodus Pfirsich `#FFB38A`) statt Marineblau – Verläufe und Flächen bleiben in der Orange-Familie.
- **Ruhigere Kopfleiste:** „Darstellung“ ohne Rahmen, Handlungsaufruf im Kopf als Link mit Pfeil statt voller Knopf.
- **NativeCSS 1.5.0** (offizielles Release, enthält #14 und #15); der iOS-Fix im Videoplayer bleibt lokal.

## 1.0.0-beta.12 – 2026-11-28

- Abschnittstrennungen (Welle, Bogen, Schräge, Zickzack) greifen jetzt auch nach einem Abschnitt mit Hintergrund „Fließend“ (vorher harte Kante).

## 1.0.0-beta.11 – 2026-11-28

- **Hintergrund „Fließend“ neu:** statt des blassen Verlaufs zwei Lagen Wellen am unteren Rand, die gegeneinander laufen und nach unten ausblenden; im Einstieg zusätzlich ein großer, glänzender Tropfen, der langsam seine Form ändert. Nur `transform`/Form-Animation, steht bei „Bewegung reduzieren“ still, im Hochkontrastmodus aus.

## 1.0.0-beta.10 – 2026-11-28

- Behoben: „Älterer/Neuerer Beitrag“ am Ende eines Beitrags rutschte nach einem farbigen Abschnitt in dessen Trennwelle (Kacheln oben beschnitten). Der Abstand rechnet jetzt die Höhe der Abschnittstrennung ein.

## 1.0.0-beta.9 – 2026-11-28

- **Reiter, Slider, Galerie, Code und Downloads bauen auf NativeCSS auf.** Reiter mit `<ncss-tabs>`, Slider mit `<ncss-slideshow>` (Überblenden, endlos, nur Pfeile oder nur Punkte, automatisch mit Pause-Knopf), Galerie mit `.ncss-grid`, `.ncss-masonry` und `.ncss-justified` und der Lightbox von NativeCSS, Code mit dem Code-Block von NativeCSS (Kopierknopf, Hervorhebung mit Prism für HTML, CSS, JavaScript und Terminal), Downloads mit der Dateiliste von NativeCSS. Die alten Dateien des Kits fluid (`b-media.css`, `media.css`, `media.js`, `b-tabs.css`, `tabs.js`, `b-code.css`, `code.js`, `b-downloads.css`) und `fluid_lightbox()` sind entfernt.
- **NativeCSS aktualisiert:** main mit skerbis/nativecss#14 (Navigation) und skerbis/nativecss#15 (Slideshow: `--fade`, `loop`, `--arrows`, `--dots`; Layout `.ncss-justified`). Dazu Prism aus `vendor/prismjs` von NativeCSS; `NcssUpdate` kopiert es mit. Der iOS-Fix im Videoplayer bleibt lokal erhalten.

## 1.0.0-beta.8 – 2026-11-28

- **Das Kit „fluid“ ist in NativeCSS aufgegangen.** Ein Kit: NativeCSS (Schlüssel `native`). Elemente, Ansichten (`views/`, frühere Varianten in `views/base/`), Grund-CSS (`css/site.css` als Layer „fluid“), Style-Editor (`design.php`), Funktionen, Symbole und Demo-Inhalte liegen in `kits/native/`. Websites mit „fluid“ nutzen beim ersten Start NativeCSS und behalten ihre Design-Werte. **Bricht:** Namensraum `Klxm\FluidPlus\Kit\Fluid` → `Klxm\FluidPlus\Kit\Native` (z. B. `FluidBlock`); der Template-Schlüssel `fluid` bleibt.
- NativeCSS: Karten „Gestapelt“ und „Querlauf“, Zitat „Aufdecken“, Hintergrund „Fließend“, Vorlage „Oranje“, Logo-Größe, eigene Bearbeitungsansicht für Scrollytelling, Navigation mit nur einem offenen Untermenü (skerbis/nativecss#14), kein falscher Ladefehler im Videoplayer auf iOS.
- News (Beiträge mit Datum, Autor, Schlagworten; Sortierung nach Datum) – siehe beta.7.

## 1.0.0-beta.7 – 2026-11-28

- **News** (vorher Blog in fluid): Ein Bereich und seine Beiträge sind Meta-Felder des Cores (`NewsArea`, `NewsPost`: Datum, Autor, Schlagworte). Sie stehen im Backend beim Artikel und auf der Website in den Seiteneinstellungen.
- **Sortierung nach Datum, neueste zuerst**, überall gleich: in der Struktur im Backend und im Seitenbaum (`ArticleListOrder`) sowie in Übersichten und Feed.
- Neue Beiträge bekommen Datum und Autor automatisch (`ArticleAdded`, auch im Backend und über MCP). Die Daten aus fluid übernimmt das AddOn beim ersten Start. Feld `Klxm\FluidPlus\Field\News`, EP `FLUID_PLUS_NEWS_FEED`.
- Braucht fluid 1.0.0-beta.33.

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
