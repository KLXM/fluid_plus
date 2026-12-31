<?php

/*
 * English texts of the demo „REDAXO 6“ – German → English, for `php bin/console fluid:demo --set=redaxo6 --lang=en`.
 * Keys are the German texts from demo-redaxo6.php (if a text changes there, update it here).
 */

return [
    // REDAXO 6 section, update December 2026
    'Ausgabe: von Fragmenten zu View-Komponenten' => 'Output: from fragments to view components',
    'REDAXO 5: rex_fragment mit Dateien im Ordner fragments. REDAXO 6: Komponenten als Klassen – Section, Alert, Button, Grid … – mit einer View-Datei daneben. Die letzten Fragmente fallen vor 6.0 weg.' => 'REDAXO 5: rex_fragment with files in the fragments folder. REDAXO 6: components as classes – Section, Alert, Button, Grid … – with a view file next to them. The last fragments will be removed before 6.0.',
    'Extension Points: von Namen zu Klassen' => 'Extension points: from names to classes',
    'REDAXO 5: rex_extension::register(\'OUTPUT_FILTER\', …). REDAXO 6: Jeder Extension Point ist eine Klasse, etwa ResponseOutputFilter. Eine Methode mit #[AsExtension] meldet sich an – der Typ ihres Parameters sagt, wofür.' => 'REDAXO 5: rex_extension::register(\'OUTPUT_FILTER\', …). REDAXO 6: every extension point is a class, such as ResponseOutputFilter. A method with #[AsExtension] registers itself – the type of its parameter says for what.',
    'Medienpool: neu gebaut' => 'Media pool: rebuilt',
    'Kategoriebaum mit Anzahl, Reiter je Dateiart, Liste oder Kacheln, Suche auch in Originalnamen und Beschreibungen, Hochladen mehrerer Dateien per Drag and Drop und ein Fokuspunkt für Bilder. Die Seite „Synchronisieren“ gibt es nicht mehr.' => 'Category tree with counts, tabs per kind of file, list or tiles, a search that also covers original file names and descriptions, uploading several files by drag and drop and a focus point for images. The “Synchronize” page is gone.',
    'Arbeitsversion: als Ganzes veröffentlichen' => 'Work version: publish as a whole',
    'Ein Artikel wird im Entwurf bearbeitet und als Ganzes veröffentlicht oder verworfen – mit Leiste für Status, Vorschau, Verwerfen und Veröffentlichen. Die Struktur listet alle Artikel mit offenen Änderungen, die Historie stellt in die Arbeitsversion zurück.' => 'An article is edited as a draft and published or discarded as a whole – with a bar for status, preview, discard and publish. The structure lists all articles with unpublished changes, the history restores into the work version.',
    'Ausgabe-Bausteine' => 'Output building blocks',
    'rex_fragment, Dateien im Ordner fragments
View-Komponenten als Klassen (Section, Alert, Grid …)' => 'rex_fragment, files in the fragments folder
View components as classes (Section, Alert, Grid …)',
    'Extension Points' => 'Extension points',
    'rex_extension::register(\'OUTPUT_FILTER\', …)
Klassen wie ResponseOutputFilter, Methode mit #[AsExtension]' => 'rex_extension::register(\'OUTPUT_FILTER\', …)
Classes such as ResponseOutputFilter, method with #[AsExtension]',
    'Popup-Fenster, Kategorie-Auswahl, Synchronisieren
Overlay, Kategoriebaum, Kacheln, Upload per Drag and Drop, Fokuspunkt' => 'Popup window, category select, synchronize
Overlay, category tree, tiles, drag-and-drop upload, focus point',
    'Plugin version: Umschalter Arbeits-/Liveversion
im Core: Entwurf als Ganzes veröffentlichen oder verwerfen, Liste offener Änderungen' => 'Plugin version: switch between work and live version
In the core: publish or discard the draft as a whole, list of unpublished changes',
    'Ein Extension Point als Klasse' => 'An extension point as a class',
    'Statt eines Namens als Zeichenkette steht die Klasse des Extension Points im Parameter. REDAXO findet die Methode von selbst.' => 'Instead of a name as a string, the class of the extension point is the parameter type. REDAXO finds the method by itself.',
    'Der Rückgabewert ersetzt den Inhalt – wie bisher beim OUTPUT_FILTER.' => 'The return value replaces the content – as before with OUTPUT_FILTER.',
    'Komponenten statt Fragmente' => 'Components instead of fragments',
    'Kästen, Knöpfe, Hinweise, Tabellen und Raster sind Klassen mit eigener View – die Fragmente aus REDAXO 5 fallen vor 6.0 weg.' => 'Boxes, buttons, alerts, tables and grids are classes with their own view – the fragments from REDAXO 5 will be removed before 6.0.',
    // Post „Vom Modul zum Element“
    'Vom Modul zum Element – Schritt für Schritt' => 'From module to element – step by step',
    'Was ein fluid-Element von einem normalen REDAXO-Modul unterscheidet – und wie aus dem Modul in vier kleinen Schritten ein Element wird.' => 'What sets a fluid element apart from an ordinary REDAXO module – and how the module becomes an element in four small steps.',
    '<p class="t-lead">Normale REDAXO-Module laufen mit fluid ohne Änderung: Leiste, Seitenleiste, Texte direkt tippen, Rückgängig. Wozu also Elemente? Hier steht, was sie unterscheidet – und wie aus einem Modul in vier kleinen Schritten ein Element wird.</p>' => '<p class="t-lead">Ordinary REDAXO modules work with fluid without any change: bar, sidebar, typing texts right on the page, undo. So why elements? Here is what sets them apart – and how a module becomes an element in four small steps.</p>',
    '<h2>Modul und Element – was ist der Unterschied?</h2><p>Technisch ist ein Element ein ganz normales Modul des Cores: eine Klasse mit Feldern als Attributen und einer Ausgabe in <code>output()</code>. Der Core speichert, prüft und versioniert beide gleich, mit denselben Rechten. Der Unterschied: Ein Element meldet sich bei fluid an und erzählt mehr über sich – welches Symbol es hat, in welche Gruppe es gehört, ob es in eine Spalte darf, welche Felder sich direkt auf der Seite bearbeiten lassen. Daraus macht fluid Spalten, Abschnitte, Darstellungen und eine Ausgabe, die sich jedem Kit anpasst.</p><p>Ein Modul dagegen bleibt für fluid eine Ausgabe, die es nicht gestalten kann: fluid bearbeitet, verschiebt und speichert es und lässt einfache Texte direkt tippen – mehr weiß es über das Modul nicht.</p>' => '<h2>Module and element – what is the difference?</h2><p>Technically an element is a perfectly ordinary core module: a class with fields as attributes and its output in <code>output()</code>. The core saves, validates and versions both the same way, with the same permissions. The difference: an element registers with fluid and tells it more about itself – its icon, its group, whether it may go into a column, which fields can be edited right on the page. From that fluid builds columns, sections, display variants and an output that adapts to every kit.</p><p>A module, on the other hand, stays an output fluid cannot style: fluid edits, moves and saves it and lets you type simple texts right on the page – that is all it knows about the module.</p>',
    '<h2>Ausgangspunkt: ein normales Modul</h2><p>Ein kleiner Hinweis mit Überschrift und Text – so, wie er in jedem REDAXO-6-Projekt stehen könnte. fluid kennt ihn nicht; auf der Website hat er die Leiste der Module mit dem gelben <strong>M</strong>.</p>' => '<h2>Starting point: an ordinary module</h2><p>A small notice with a heading and text – as it could be in any REDAXO 6 project. fluid does not know it; on the website it has the module bar with the yellow <strong>M</strong>.</p>',
    '<h2>1. Schlüssel mit „fluid.“</h2><p>Aus <code>#[AsModule(\'hinweis\', …)]</code> wird <code>#[AsModule(\'fluid.hinweis\', …)]</code>. Am Präfix erkennt fluid seine Elemente. Der Name hinter dem Punkt ist frei, er sollte im Projekt nur einmal vorkommen.</p>'
        . '<h2>2. Als Element anmelden</h2><p>Das Attribut <code>#[AsFluidBlock]</code> an der Klasse stellt das Element in die Auswahl auf der Website:</p><ul><li><code>icon</code>, <code>group</code>, <code>help</code> – Symbol, Gruppe und Hilfetext in der Auswahl</li><li><code>nestable: true</code> – das Element darf in eine Layout-Spalte</li><li><code>variants</code> – Darstellungen, zwischen denen die Redaktion wählt (die erste ist der Standard)</li><li><code>requires</code> – nur anbieten, wenn ein AddOn da ist, z. B. <code>\'yform\'</code></li></ul>'
        . '<h2>3. Andere Basisklasse</h2><p>Die Klasse erbt von <code>Klxm\\Fluid\\BlockModule</code> statt von <code>Module</code>. Das genügt für fluid ohne fluid plus. Mit fluid plus nimmt man <code>FluidBlock</code> aus dem Kit: Lässt man dort <code>output()</code> weg, gibt das Element die View des Kits aus und passt sich so jedem Kit an. Felder und <code>output()</code> bleiben, wie sie sind.</p>'
        . '<h2>4. Direkt auf der Seite bearbeiten</h2><p><code>$this-&gt;edit(\'feld\')</code> am HTML-Element macht das Feld auf der Seite bearbeitbar. Mit <code>\'lines\'</code> darf der Text mehrere Zeilen haben, mit <code>\'rich\'</code> gibt es den Texteditor mit Formatierung. In Listen zeigt der Pfad auf den Eintrag, z. B. <code>items.0.title</code>. Besucher sehen davon nichts.</p>' => '<h2>1. Key with “fluid.”</h2><p><code>#[AsModule(\'hinweis\', …)]</code> becomes <code>#[AsModule(\'fluid.hinweis\', …)]</code>. fluid recognises its elements by the prefix. The name after the dot is up to you; it should be unique in the project.</p>'
        . '<h2>2. Register as an element</h2><p>The attribute <code>#[AsFluidBlock]</code> on the class puts the element into the picker on the website:</p><ul><li><code>icon</code>, <code>group</code>, <code>help</code> – icon, group and help text in the picker</li><li><code>nestable: true</code> – the element may go into a layout column</li><li><code>variants</code> – display variants the editors choose from (the first is the default)</li><li><code>requires</code> – only offer it if an addon is present, e.g. <code>\'yform\'</code></li></ul>'
        . '<h2>3. Another base class</h2><p>The class extends <code>Klxm\\Fluid\\BlockModule</code> instead of <code>Module</code>. That is enough for fluid without fluid plus. With fluid plus you use <code>FluidBlock</code> from the kit: leave out <code>output()</code> there and the element renders the kit\'s view, so it adapts to every kit. Fields and <code>output()</code> stay as they are.</p>'
        . '<h2>4. Edit right on the page</h2><p><code>$this-&gt;edit(\'field\')</code> on the HTML element makes the field editable on the page. With <code>\'lines\'</code> the text may have several lines, with <code>\'rich\'</code> you get the text editor with formatting. In lists the path points to the entry, e.g. <code>items.0.title</code>. Visitors see none of this.</p>',
    'Vier Änderungen, die Ausgabe ist dieselbe.' => 'Four changes, the output is the same.',
    'Die vollständigen Beispiele liegen in examples/module und examples/block des AddOns fluid.' => 'The complete examples are in examples/module and examples/block of the fluid addon.',
    '<h2>5. Optional: die Seitenleiste verfeinern</h2><p>Die Felder des Cores funktionieren unverändert. fluid hat dieselben Felder unter gleichem Namen in <code>Klxm\\Fluid\\Field</code>, mit ein paar Extras für die schmale Seitenleiste: <code>width: \'half\'</code> setzt zwei Felder nebeneinander, <code>placeholder</code> zeigt einen Platzhalter, <code>variants</code> blendet Felder nur in bestimmten Darstellungen ein. Dazu kommen Felder, die nur fluid hat – etwa <code>Link</code> für Seiten, Anker, Adressen, E-Mail und Telefon – und <code>#[VisibleIf]</code> für Felder, die erst erscheinen, wenn sie gebraucht werden.</p>' => '<h2>5. Optional: refine the sidebar</h2><p>The core fields work unchanged. fluid has the same fields under the same names in <code>Klxm\\Fluid\\Field</code>, with a few extras for the narrow sidebar: <code>width: \'half\'</code> puts two fields side by side, <code>placeholder</code> shows a placeholder, <code>variants</code> shows fields only in certain display variants. On top come fields only fluid has – such as <code>Link</code> for pages, anchors, URLs, email and phone – and <code>#[VisibleIf]</code> for fields that only appear when they are needed.</p>',
    '<h2>6. Und die vorhandenen Inhalte?</h2><p>Mit dem Schlüssel ändert sich der Typ: Was schon auf den Seiten steht, bleibt beim alten Schlüssel und damit ein normales Modul. Lass das alte Modul deshalb im Projekt, solange es noch Inhalte gibt – beide dürfen nebeneinander bestehen. Neue Inhalte kommen mit dem Element, alte ersetzt du nach und nach.</p>'
        . '<h2>Wann lohnt sich der Umbau?</h2><p>Für feste Ausgaben und bestehende Projekte reicht das Modul. Soll es in Spalten stehen, sich jedem Kit anpassen, Bilder und Listen direkt auf der Seite bearbeiten lassen oder in YForm-Datensätzen vorkommen, wird es zum Element. Mehr dazu in der Entwickler-Referenz von fluid (docs/entwickler.md, „Ein eigener Block“).</p>' => '<h2>6. And the existing content?</h2><p>Changing the key changes the type: whatever is already on the pages keeps the old key and so stays an ordinary module. Keep the old module in the project as long as there is content – both may live side by side. New content uses the element, old content you replace bit by bit.</p>'
        . '<h2>When is the switch worth it?</h2><p>For fixed output and existing projects the module is enough. If it should go into columns, adapt to every kit, let images and lists be edited right on the page or appear in YForm records, it becomes an element. More in fluid\'s developer reference (docs/entwickler.md, “Ein eigener Block”).</p>',
    // Post „Module wie Elemente“
    '<p class="t-lead">Normale REDAXO-Module fühlen sich auf der Website jetzt an wie fluid-Elemente: bearbeiten, verschieben, löschen und danach einfügen – direkt auf der Seite, ohne Umweg ins Backend.</p><p>fluid pflegt schon lange auch Module, die es nicht kennt: Ihre Felder erscheinen in der Seitenleiste. Verschieben und Löschen ging bisher aber nur im Backend. Mit fluid 1.0.0-beta.45 bekommen normale Module dieselbe Leiste wie die Elemente.</p>' => '<p class="t-lead">Ordinary REDAXO modules now feel like fluid elements on the website: edit, move, delete and insert after – right on the page, without a detour to the backend.</p><p>fluid has long maintained modules it does not know: their fields appear in the sidebar. Moving and deleting, however, only worked in the backend. With fluid 1.0.0-beta.45 ordinary modules get the same bar as the elements.</p>',
    'Die Leiste am Modul' => 'The bar on the module',
    '<p>Das gelbe <strong>M</strong> zeigt, dass hier ein normales REDAXO-Modul steht – Elemente haben keins.</p><ul><li><strong>Bearbeiten</strong> öffnet das Formular des Moduls in der Seitenleiste – bei Modulen mit eigenem <code>input()</code> das Formular des Cores.</li><li><strong>↑ ↓</strong> verschiebt das Modul.</li><li><strong>Online</strong> schaltet es offline und wieder online.</li><li><strong>⋯</strong> kopiert, schneidet aus oder dupliziert – Einfügen geht auch zwischen Modulen und Elementen.</li><li><strong>✕</strong> löscht es – im Entwurf, live erst nach dem Veröffentlichen.</li><li>Das runde <strong>+</strong> fügt danach ein weiteres Modul oder Element ein, auch Module mit eigenem <code>input()</code>.</li></ul><p>Kurz: Alles, was ein Modul im Backend kann, geht jetzt auch auf der Website.</p>' => '<p>The yellow <strong>M</strong> shows that an ordinary REDAXO module sits here – elements have none.</p><ul><li><strong>Bearbeiten</strong> opens the module’s form in the sidebar – for modules with their own <code>input()</code> the core’s form.</li><li><strong>↑ ↓</strong> moves the module.</li><li><strong>Online</strong> switches it offline and back online.</li><li><strong>⋯</strong> copies, cuts or duplicates – pasting also works between modules and elements.</li><li><strong>✕</strong> deletes it – in the draft, live only after publishing.</li><li>The round <strong>+</strong> inserts another module or element after it, including modules with their own <code>input()</code>.</li></ul><p>In short: everything a module can do in the backend now works on the website too.</p>',
    '<h2>Für wen das wichtig ist</h2><p>Für alle, die fluid ohne fluid plus einsetzen: mit eigenen Modulen und Templates, im eigenen Design. Eine bestehende REDAXO-Website lässt sich so auf der Seite pflegen, ohne ein Modul umzuschreiben. Wer mehr möchte – Text direkt auf der Seite tippen, Spalten, Abschnitte –, macht aus einem Modul mit wenigen Zeilen ein fluid-Element.</p><h2>Außerdem für fluid ohne fluid plus</h2><ul><li>„Erste Schritte“ bietet Beispielseiten nur an, wenn ein Kit sie mitbringt, und die leere Startseite nutzt das Template des Projekts.</li><li>Ein Element, das nach einem Modul eingefügt wird, landet dort – nicht mehr ganz oben.</li><li>Bei Spalten verdeckt die Leiste nicht mehr „+ Block in diese Spalte“.</li><li>„Design“ erscheint nur, wenn es etwas zu gestalten gibt; ein kleines eigenes Kit macht die Farben des eigenen Templates im Design-Editor änderbar.</li><li>Der Selbsttest läuft auch ohne fluid plus.</li></ul><p>Wie das alles zusammenspielt, zeigt die Anleitung <a href="/news/fluid-ohne-fluid-plus-schritt-fuer-schritt-zur-eigenen-kleinen-website">fluid ohne fluid plus: Schritt für Schritt zur eigenen kleinen Website</a>.</p>' => '<h2>Who this matters for</h2><p>Everyone using fluid without fluid plus: with own modules and templates, in their own design. An existing REDAXO website can thus be maintained on the page without rewriting a module. If you want more – typing text right on the page, columns, sections –, a few lines turn a module into a fluid element.</p><h2>Also for fluid without fluid plus</h2><ul><li>“First steps” only offers sample pages when a kit brings them, and the empty start page uses the project’s template.</li><li>An element inserted after a module lands there – no longer at the top.</li><li>With columns the bar no longer covers “+ Block in diese Spalte”.</li><li>“Design” only appears when there is something to style; a small own kit makes the colours of your own template editable in the style editor.</li><li>The self-test also runs without fluid plus.</li></ul><p>How it all fits together is shown in the guide <a href="/news/fluid-ohne-fluid-plus-schritt-fuer-schritt-zur-eigenen-kleinen-website">fluid without fluid plus: step by step to your own small website</a>.</p>',
    'Neu: normale Module bearbeiten, verschieben und löschen – direkt auf der Seite' => 'New: edit, move and delete ordinary modules – right on the page',
    'fluid, Module, Neu' => 'fluid, modules, new',
    'Gewöhnliche REDAXO-Module bekommen auf der Website die Leiste der fluid-Elemente – ohne eine Zeile Code zu ändern.' => 'Ordinary REDAXO modules get the bar of fluid elements on the website – without changing a line of code.',
    // Post „fluid ohne fluid plus“
    '<p class="t-lead">fluid läuft auch ohne fluid plus. Dann bearbeitest du die Module und Templates deines eigenen Projekts direkt auf der Website – ohne Kit, ohne fertige Elemente, in deinem eigenen Design. Diese Anleitung baut Schritt für Schritt eine kleine Website: die „Gärtnerei Musterstadt“ mit Startseite, Angebot und Kontakt.</p><p>Jeden Schritt haben wir in einer frischen Installation nur mit fluid nachgebaut; die Screenshots stammen von dort. Die fertigen Dateien liegen im AddOn fluid unter <code>examples/ohne-kit/</code>.</p><h2>Die Schritte</h2><ol><li>REDAXO 6 und fluid installieren</li><li>Ein Template anlegen</li><li>Seiten anlegen</li><li>Ein einfaches Modul</li><li>Anreichern: vom Modul zum fluid-Element</li><li>Ein Element mit Link</li><li>Spalten</li><li>Den Seitenkopf fluid überlassen</li><li>Das eigene Design im Design-Editor</li></ol><p class="t-warn"><strong>In Entwicklung:</strong> REDAXO 6 entsteht im Branch 6.x von redaxo/core. Die Anleitung entspricht fluid 1.0.0-beta.45 vom November 2026 – Namen und Details können sich noch ändern.</p>' => '<p class="t-lead">fluid also runs without fluid plus. Then you edit the modules and templates of your own project right on the website – without a kit, without ready-made elements, in your own design. This guide builds a small website step by step: the “Musterstadt Nursery” with home page, products and contact.</p><p>We rebuilt every step in a fresh installation with fluid only; the screenshots come from there. The finished files are in the fluid add-on under <code>examples/ohne-kit/</code>.</p><h2>The steps</h2><ol><li>Install REDAXO 6 and fluid</li><li>Create a template</li><li>Create pages</li><li>A simple module</li><li>Enrich it: from module to fluid element</li><li>An element with a link</li><li>Columns</li><li>Let fluid write the page head</li><li>Your own design in the style editor</li></ol><p class="t-warn"><strong>In development:</strong> REDAXO 6 is being built in the 6.x branch of redaxo/core. This guide matches fluid 1.0.0-beta.45 from November 2026 – names and details may still change.</p>',
    '<h2>1. REDAXO 6 und fluid installieren</h2><p>Am schnellsten geht es mit dem Installationsskript von fluid: <code>--core</code> nimmt nur fluid, ohne fluid plus. In einem bestehenden REDAXO-6-Projekt genügt Composer. fluid bringt nur tiptap (Text-Editor) mit. Für schöne Adressen und SEO-Felder installierst du yrewrite dazu. Wie du Menüs baust und ob du Alternativtexte mit meta_extras pflegst, entscheidest du selbst – fluid plus bringt alles mit.</p>' => '<h2>1. Install REDAXO 6 and fluid</h2><p>The quickest way is fluid’s install script: <code>--core</code> takes fluid only, without fluid plus. In an existing REDAXO 6 project Composer is enough. fluid only brings tiptap (text editor). For clean addresses and SEO fields you add yrewrite. How you build menus and whether you maintain alt texts with meta_extras is up to you – fluid plus brings everything.</p>',
    'Installieren' => 'Install',
    'Neues Projekt' => 'New project',
    'Bestehendes Projekt' => 'Existing project',
    'Erste Schritte' => 'First steps',
    '<p>Solange es keine Seiten gibt, zeigt fluid angemeldeten Admins „Willkommen bei fluid“. <strong>Leere Startseite anlegen</strong> legt die Startseite mit dem Standard-Template des Projekts an und öffnet den Bearbeiten-Modus. Besucher sehen bis dahin „Diese Website wird gerade eingerichtet“.</p>' => '<p>As long as there are no pages, fluid shows logged-in admins “Willkommen bei fluid”. <strong>Leere Startseite anlegen</strong> creates the start page with the project’s default template and opens edit mode. Until then visitors see “This website is being set up”.</p>',
    '<h2>2. Ein Template anlegen</h2><p>Ein Template ist in REDAXO 6 eine Klasse mit <code>#[AsTemplate]</code>; das Markup steht in einer View-Datei daneben. Das Projekt bringt <code>src/Template/DefaultTemplate.php</code> schon mit – wir ändern nur die View und legen ein Stylesheet an. fluid braucht kein eigenes Template: Die Leiste zum Bearbeiten hängt sich an jede Seite. Das Menü zeigt alle Hauptkategorien, die online sind.</p>' => '<h2>2. Create a template</h2><p>In REDAXO 6 a template is a class with <code>#[AsTemplate]</code>; the markup lives in a view file next to it. The project already has <code>src/Template/DefaultTemplate.php</code> – we only change the view and add a stylesheet. fluid needs no template of its own: the editing bar attaches itself to every page. The menu shows all main categories that are online.</p>',
    'Template und Design' => 'Template and design',
    'Das Menü zeigt alle Hauptkategorien, die online sind.' => 'The menu shows all main categories that are online.',
    '3. Seiten anlegen' => '3. Create pages',
    '<p>Seiten legst du wie gewohnt in der Struktur an – oder auf der Website über <strong>⋯ → Seiten</strong>. Neue Kategorien sind offline; ein Klick auf „offline“ schaltet sie online. Dann stehen sie im Menü, die Adressen wie <code>/angebot</code> kommen von yrewrite.</p>' => '<p>Create pages in the structure as usual – or on the website via <strong>⋯ → Seiten</strong>. New categories are offline; a click on “offline” switches them online. Then they appear in the menu; addresses such as <code>/angebot</code> come from yrewrite.</p>',
    '<h2>4. Ein einfaches Modul</h2><p>Module sind in REDAXO 6 Klassen: Felder als Eigenschaften mit den Feld-Attributen des Cores, die Ausgabe in <code>output()</code>. fluid kennt dieses Modul nicht – und kann es trotzdem auf der Website pflegen.</p>' => '<h2>4. A simple module</h2><p>In REDAXO 6 modules are classes: fields as properties with the core’s field attributes, the output in <code>output()</code>. fluid does not know this module – and can still maintain it on the website.</p>',
    'Modul „Text“' => 'Module “Text”',
    'Einfügen' => 'Insert',
    '<p>Im Bearbeiten-Modus öffnet <strong>Ersten Block einfügen</strong> die Auswahl. Unter „REDAXO-Module“ stehen die Module des Projekts.</p>' => '<p>In edit mode <strong>Ersten Block einfügen</strong> opens the picker. The project’s modules are listed under “REDAXO-Module”.</p>',
    'Ausfüllen' => 'Fill in',
    '<p>Die Felder des Moduls erscheinen in der Seitenleiste – dasselbe Formular wie im Backend. <strong>Übernehmen</strong> legt das Modul im Entwurf an, <strong>Veröffentlichen</strong> bringt es live.</p>' => '<p>The module’s fields appear in the sidebar – the same form as in the backend. <strong>Übernehmen</strong> adds the module to the draft, <strong>Veröffentlichen</strong> makes it live.</p>',
    'Auf der Seite' => 'On the page',
    '<p>Auch ein normales Modul bekommt die Leiste von fluid, erkennbar am gelben <strong>M</strong>: <strong>Bearbeiten</strong> öffnet sein Formular, ↑ ↓ verschiebt es, <strong>Online</strong> schaltet es offline, ⋯ kopiert, schneidet aus oder dupliziert, ✕ löscht, das runde <strong>+</strong> fügt danach ein. Alles, was ein Modul im Backend kann.</p>' => '<p>An ordinary module gets fluid’s bar too, marked with the yellow <strong>M</strong>: <strong>Bearbeiten</strong> opens its form, ↑ ↓ moves it, <strong>Online</strong> switches it offline, ⋯ copies, cuts or duplicates, ✕ deletes, the round <strong>+</strong> inserts after it. Everything a module can do in the backend.</p>',
    '<h2>5. Anreichern: vom Modul zum fluid-Element</h2><p>Ein fluid-Element ist ein Modul mit anderer Basisklasse. Drei Änderungen:</p><ol><li><strong>Klasse:</strong> erbt von <code>Klxm\\Fluid\\BlockModule</code> statt <code>Module</code>, der Schlüssel beginnt mit <code>fluid.</code>, dazu <code>#[AsFluidBlock]</code> für die Auswahl.</li><li><strong>Kit:</strong> <code>kit()</code> gibt <code>Kit::active()</code> zurück – ohne fluid plus und ohne eigenes Kit ist das <code>BareKit</code>: kein Kit, die Ausgabe schreibst du selbst.</li><li><strong>Bearbeiten auf der Seite:</strong> In <code>output()</code> macht <code>$this-&gt;edit(\'feld\')</code> ein Feld direkt auf der Seite bearbeitbar, mit <code>\'rich\'</code> als formatierten Text.</li></ol><p>Die Felder bleiben die des Cores. fluid hat gleichnamige mit Zusätzen (z. B. <code>width: \'half\'</code>) und eigene wie <code>RichText</code> (formatierter Text mit TipTap) und <code>Link</code>.</p>' => '<h2>5. Enrich it: from module to fluid element</h2><p>A fluid element is a module with another base class. Three changes:</p><ol><li><strong>Class:</strong> extends <code>Klxm\\Fluid\\BlockModule</code> instead of <code>Module</code>, the key starts with <code>fluid.</code>, plus <code>#[AsFluidBlock]</code> for the picker.</li><li><strong>Kit:</strong> <code>kit()</code> returns <code>Kit::active()</code> – without fluid plus and without an own kit that is <code>BareKit</code>: no kit, you write the output yourself.</li><li><strong>Editing on the page:</strong> in <code>output()</code>, <code>$this-&gt;edit(\'field\')</code> makes a field editable right on the page, with <code>\'rich\'</code> as formatted text.</li></ol><p>The fields stay the core’s. fluid has fields of the same name with additions (e.g. <code>width: \'half\'</code>) and its own such as <code>RichText</code> (formatted text with TipTap) and <code>Link</code>.</p>',
    'Element „Text & Bild“' => 'Element “Text & Bild”',
    'Elemente in der Auswahl' => 'Elements in the picker',
    '<p>Das Element erscheint in der Auswahl neben dem Modul. Gegenüber dem Modul kommt dazu: Text direkt auf der Seite tippen und in der Seitenleiste der Reiter „Abschnitt“ (Hintergrund, Abstände, Sprungmarke).</p>' => '<p>The element appears in the picker next to the module. Compared with the module it adds typing text right on the page and the tab “Abschnitt” in the sidebar (background, spacing, anchor).</p>',
    'Direkt auf der Seite' => 'Right on the page',
    '<p>Dank <code>edit()</code> tippst du Überschrift und Text direkt auf der Seite. <strong>Speichern</strong> legt den Entwurf ab, die Besucher sehen ihn erst nach dem Veröffentlichen.</p>' => '<p>Thanks to <code>edit()</code> you type heading and text right on the page. <strong>Speichern</strong> stores the draft; visitors only see it once it is published.</p>',
    '<h2>6. Ein Element mit Link</h2><p>Das Feld <code>Link</code> wählt eine Seite, ein Medium oder eine Adresse; gespeichert wird z. B. <code>redaxo://3</code>. <code>RichText::linkUrl()</code> macht daraus die Adresse der Seite – auch nachdem sie umbenannt wurde.</p>' => '<h2>6. An element with a link</h2><p>The field <code>Link</code> picks a page, a medium or an address; it stores e.g. <code>redaxo://3</code>. <code>RichText::linkUrl()</code> turns it into the page’s address – even after the page was renamed.</p>',
    'Element „Aufruf“' => 'Element “Aufruf”',
    'Link wählen' => 'Choose a link',
    '<p>In der Seitenleiste öffnet der Link-Knopf die Auswahl der Seiten; ebenso gehen Medien, E-Mail und eine freie Adresse.</p>' => '<p>In the sidebar the link button opens the page picker; media, e-mail and a free address work as well.</p>',
    '<h2>7. Spalten</h2><p>Für Spalten bringt fluid <code>LayoutBlock</code> mit – eine kleine Klasse genügt. Das Raster schreibt fluid (<code>.lay-grid</code>, <code>.lay-col</code>); ohne Kit kommt das CSS von dir. In die Spalten passen Elemente mit <code>nestable: true</code>.</p>' => '<h2>7. Columns</h2><p>For columns fluid brings <code>LayoutBlock</code> – a small class is enough. fluid writes the grid (<code>.lay-grid</code>, <code>.lay-col</code>); without a kit the CSS is yours. Elements with <code>nestable: true</code> fit into the columns.</p>',
    'Element „Spalten“' => 'Element “Spalten”',
    'public/css/site.css (Ergänzung)' => 'public/css/site.css (addition)',
    'Raster und Spalten' => 'Grid and columns',
    '<p><strong>Layout (Spalten)</strong> einfügen, ein Raster wählen, dann <strong>+ Block in diese Spalte</strong>. Die Breite ziehst du am Griff zwischen den Spalten.</p>' => '<p>Insert <strong>Layout (Spalten)</strong>, choose a grid, then <strong>+ Block in diese Spalte</strong>. Drag the handle between the columns to change their width.</p>',
    'Gefüllt' => 'Filled',
    '<p>Zwei Elemente „Text &amp; Bild“ nebeneinander. Auf schmalen Bildschirmen stehen die Spalten untereinander.</p>' => '<p>Two elements “Text &amp; Bild” side by side. On narrow screens the columns stack.</p>',
    '<h2>8. Den Seitenkopf fluid überlassen</h2><p>Zwei Zeilen im Template, und fluid schreibt den Seitenkopf: Titel, Canonical, hreflang, Open Graph und strukturierte Daten (JSON-LD) – gepflegt in den Seiteneinstellungen auf der Website. Ein eigenes <code>&lt;title&gt;</code> entfällt; das eigene Stylesheet steht davor. Den Namen der Website änderst du auf der Website unter <strong>⋯ → Website</strong>.</p>' => '<h2>8. Let fluid write the page head</h2><p>Two lines in the template, and fluid writes the page head: title, canonical, hreflang, Open Graph and structured data (JSON-LD) – maintained in the page settings on the website. An own <code>&lt;title&gt;</code> is no longer needed; your stylesheet comes before it. Change the website’s name on the website under <strong>⋯ → Website</strong>.</p>',
    'Template mit KitHead' => 'Template with KitHead',
    'src/Template/DefaultTemplate.view.php (Kopf)' => 'src/Template/DefaultTemplate.view.php (head)',
    '<h2>9. Das eigene Design im Design-Editor</h2><p>Ohne Kit gibt es nichts zu gestalten – der Knopf „Design“ fehlt dann. Damit der Design-Editor die Farben und Formen deines Templates ändert, genügt ein Kit ohne Ansichten: eine Klasse mit <code>#[AsFluidKit]</code> und daneben eine <code>kit.php</code>. Jeder Wert darin wird eine CSS-Variable, die <code>site.css</code> schon nutzt (<code>--accent</code>, <code>--radius</code> …). Das Kit ist automatisch aktiv – es ist das einzige. Weil <code>site.css</code> vor <code>KitHead::render()</code> steht, gewinnen die Werte des Design-Editors.</p>' => '<h2>9. Your own design in the style editor</h2><p>Without a kit there is nothing to style – the “Design” button is missing then. For the style editor to change your template’s colours and shapes, a kit without views is enough: a class with <code>#[AsFluidKit]</code> and a <code>kit.php</code> next to it. Each value becomes a CSS variable that <code>site.css</code> already uses (<code>--accent</code>, <code>--radius</code> …). The kit is active automatically – it is the only one. Because <code>site.css</code> comes before <code>KitHead::render()</code>, the style editor’s values win.</p>',
    'Kit nur für das Design' => 'A kit for the design only',
    'In site.css stehen dieselben Variablen mit ihren Startwerten; das Stylesheet steht im Template vor KitHead::render(), damit die Werte des Design-Editors gewinnen.' => 'site.css holds the same variables with their initial values; the stylesheet comes before KitHead::render() in the template, so the style editor’s values win.',
    'Farben und Ecken' => 'Colours and corners',
    '<p><strong>Design</strong> zeigt genau die Werte aus <code>kit.php</code>, mit Kontrastprüfung. Änderungen wirken sofort auf der Seite; <strong>Speichern</strong> schreibt sie als CSS-Datei, die <code>KitHead</code> einbindet.</p>' => '<p><strong>Design</strong> shows exactly the values from <code>kit.php</code>, with a contrast check. Changes show on the page right away; <strong>Speichern</strong> writes them as a CSS file that <code>KitHead</code> includes.</p>',
    'Für Besucher' => 'For visitors',
    '<p>Akzent in Terrakotta, eckige Flächen – ohne eine Zeile CSS zu ändern. „Gilt für“ erlaubt auch einen eigenen Stil für eine Seite oder einen Bereich.</p>' => '<p>Terracotta accent, square surfaces – without changing a line of CSS. “Gilt für” also allows an own style for a page or a section.</p>',
    '<p><strong>Design-Bereich abschalten:</strong> Soll niemand das Design auf der Website ändern, entfällt der Knopf über den Erweiterungspunkt <code>FLUID_EDITOR_CONFIG</code>. Ohne Design-Werte (kein Kit) fehlt er ohnehin; die Gestaltung von Abschnitten steuern die Optionen der Rolle.</p>' => '<p><strong>Switching the design area off:</strong> if nobody should change the design on the website, the button goes away via the extension point <code>FLUID_EDITOR_CONFIG</code>. Without design values (no kit) it is missing anyway; styling of sections is controlled by the role’s options.</p>',
    'Design abschalten' => 'Switch design off',
    'Das Ergebnis' => 'The result',
    '<p>Startseite mit Modul, Element und Aufruf, Angebot mit Spalten, ein Menü und schöne Adressen – alles im eigenen Design und auf der Website bearbeitbar, mit Entwurf, Versionen und Rechten von REDAXO.</p>' => '<p>Home page with module, element and call to action, products with columns, a menu and clean addresses – all in your own design and editable on the website, with REDAXO’s drafts, versions and permissions.</p>',
    '<h2>Und fluid plus?</h2><p>Wer fertige Elemente, Design-Vorlagen, Formulare, Datenlisten, News oder die Suche möchte, nimmt <a href="https://github.com/KLXM/fluid_plus">fluid plus</a> dazu. Die eigenen Module und Elemente laufen weiter; ein Element zeigt sich dann im Kit, sobald es <code>kit()</code> auf <code>Kit::active()</code> umstellt. Ohne fluid plus fehlt nichts, was diese kleine Website braucht.</p>' => '<h2>And fluid plus?</h2><p>If you want ready-made elements, design presets, forms, data lists, news or search, add <a href="https://github.com/KLXM/fluid_plus">fluid plus</a>. Your own modules and elements keep working; an element shows up in the kit once its <code>kit()</code> returns <code>Kit::active()</code>. Without fluid plus nothing is missing that this small website needs.</p>',
    'fluid ohne fluid plus: Schritt für Schritt zur eigenen kleinen Website' => 'fluid without fluid plus: step by step to your own small website',
    'fluid, Anleitung, Module' => 'fluid, guide, modules',
    'Template, Modul, Element, Spalten: wie du mit fluid allein und eigenem Design eine kleine Website baust und sie direkt auf der Seite pflegst.' => 'Template, module, element, columns: how to build a small website with fluid alone and your own design, and maintain it right on the page.',
    'Stil je Bereich' => 'Style per section',
    'Eigene Farben, Schriften und Logo für eine Seite oder einen Bereich – wie hier bei „plus“.' => 'Own colours, fonts and logo for a page or a section – like here in “plus”.',
    'Neu bei fluid.' => 'New in fluid.',
    'Neu: eigener Stil je Bereich, News als Datensätze und mehr' => 'New: own style per section, news as records and more',
    'Ein Bereich der Website in eigenen Farben und mit eigenem Logo, News aus einer YForm-Tabelle, Kopf- und Fuß-Varianten und Elemente auf NativeCSS 1.5.' => 'A section of the website in its own colours and with its own logo, news from a YForm table, header and footer variants and elements on NativeCSS 1.5.',
    'fluid, fluid plus, Design' => 'fluid, fluid plus, design',
    '<p class="t-lead">Schauen Sie sich den Bereich „plus“ dieser Website an: gleicher Aufbau, aber blau und mit eigenem Logo. Das ist die wichtigste Neuerung der letzten Tage.</p><h2>Eigener Stil je Seite oder Bereich</h2><p>Im Style-Editor steht oben jetzt „Gilt für“. Dort wählen Sie die ganze Website, nur die aktuelle Seite oder ihre Hauptkategorie mit allen Seiten darin. Ein Bereich bekommt eigene Farben, Schriften, Kopf- und Fuß-Varianten und auf Wunsch ein eigenes Logo, hell und dunkel. „Eigenen Stil entfernen“ führt zurück zum Design der Website. Das passt zu Marken unter einem Dach, zu Aktionen oder zu einem Bereich für ein Produkt.</p><h2>News als Datensätze</h2><p>Beiträge müssen keine Seiten sein. Eine YForm-Tabelle der Art „News“ trägt Titel, Datum, Schlagworte, Bild und Blöcke. Auf der Website lässt sie sich genauso bearbeiten: mit Entwurf, geplanter Veröffentlichung und Versionen. Das Element „Beiträge“ zeigt entweder Seiten oder Datensätze. Die Grundlage dafür steckt im Kern von fluid und gilt für jede YForm-Tabelle.</p><h2>Kopf und Fuß nach Wahl</h2><p>Der Kopf ist einzeilig, zentriert, geteilt, schwebend als Pille, minimal oder als Seitenleiste. Auf Wunsch blendet er sich beim Scrollen aus. Darüber kann eine Infoleiste stehen. Den Fußbereich gibt es in Spalten, einfach, zentriert oder als Statement. Zehn Design-Vorlagen zeigen, was zusammenpasst.</p><h2>Elemente auf NativeCSS 1.5</h2><p>Reiter, Slider, Galerie, Lightbox, Code und Downloads nutzen jetzt die Komponenten von NativeCSS. Der Slider kann überblenden und endlos laufen, die Galerie zeigt Raster, Mauerwerk oder bündige Reihen, und Code wird für HTML, CSS, JavaScript und das Terminal hervorgehoben.</p>' => '<p class="t-lead">Take a look at the section “plus” of this website: the same structure, but blue and with its own logo. That is the most important news of the last few days.</p><h2>Own style per page or section</h2><p>The style editor now starts with “Applies to”. There you choose the whole website, only the current page, or its main category with all its pages. A section gets its own colours, fonts, header and footer variants and, if you like, its own logo, light and dark. “Remove own style” returns to the website’s design. This suits brands under one roof, campaigns or a section for a product.</p><h2>News as records</h2><p>Posts don’t have to be pages. A YForm table of the kind “News” holds title, date, tags, image and blocks. On the website it is edited the same way: with drafts, scheduled publishing and versions. The element “Posts” shows either pages or records. The basis for this is in fluid’s core and works for any YForm table.</p><h2>Header and footer of your choice</h2><p>The header is one row, centred, split, floating as a pill, minimal or a sidebar. If you like, it hides while scrolling. An info bar can sit above it. The footer comes in columns, simple, centred or as a statement. Ten design presets show what goes together.</p><h2>Elements on NativeCSS 1.5</h2><p>Tabs, slider, gallery, lightbox, code and downloads now use NativeCSS components. The slider can cross-fade and loop, the gallery shows a grid, masonry or justified rows, and code is highlighted for HTML, CSS, JavaScript and the terminal.</p>',
    'Weiter mit fluid' => 'Going further with fluid',
    'Vom nativen Modul zum fluid-Block' => 'From native module to fluid block',
    '<p>Ein natives Modul funktioniert mit fluid ohne Änderung. Soll es sich anfühlen wie die Blöcke von fluid, sind es drei Schritte:</p><ol><li><strong>Klasse:</strong> erbt von <code>FluidBlock</code> statt von <code>Module</code>; der Schlüssel beginnt mit <code>fluid.</code>.</li><li><strong>Felder:</strong> bleiben, wie sie sind – die Attribute des Cores samt <code>Collection</code>. Wer mag, nimmt die gleichnamigen aus <code>Klxm\\Fluid\\Field</code>: dieselben Parameter, dazu optional <code>width</code>, <code>variants</code> oder <code>placeholder</code> für die Seitenleiste. Felder nur von fluid: <code>Link</code>, <code>RichText</code>, <code>Icon</code> und andere.</li><li><strong>Ausgabe:</strong> <code>output()</code> bleibt <code>output()</code>; <code>$this-&gt;edit(\'feld\')</code> macht ein Feld direkt auf der Seite bearbeitbar.</li></ol><p><strong>Was man gewinnt:</strong> Texte direkt auf der Seite, Vorschau beim Tippen, der Block erscheint in der Blockauswahl der Website, Hintergrund und Abstände je Abschnitt, Layout-Spalten, Kopieren und Einfügen, Greifer – und die Gestaltung kommt aus dem Kit, auch beim Wechsel der Design-Vorlage.</p><p><strong>Gut zu wissen:</strong> Der Schlüssel ändert sich, vorhandene Slices des nativen Moduls werden nicht von selbst zu Blöcken. Beides darf nebeneinander bestehen – neue Inhalte mit dem Block, alte bleiben, bis sie ersetzt sind.</p>' => '<p>A native module works with fluid unchanged. If it should feel like fluid’s blocks, it takes three steps:</p><ol><li><strong>Class:</strong> extends <code>FluidBlock</code> instead of <code>Module</code>; the key starts with <code>fluid.</code>.</li><li><strong>Fields:</strong> stay as they are – the core’s attributes including <code>Collection</code>. If you like, use the ones of the same name from <code>Klxm\\Fluid\\Field</code>: the same parameters, plus optional <code>width</code>, <code>variants</code> or <code>placeholder</code> for the sidebar. Fields only fluid has: <code>Link</code>, <code>RichText</code>, <code>Icon</code> and others.</li><li><strong>Output:</strong> <code>output()</code> stays <code>output()</code>; <code>$this-&gt;edit(\'field\')</code> makes a field editable right on the page.</li></ol><p><strong>What you gain:</strong> text right on the page, preview while typing, the block appears in the block library on the website, background and spacing per section, layout columns, copy and paste, handles – and the look comes from the kit, also when switching the design preset.</p><p><strong>Good to know:</strong> the key changes, so existing slices of the native module do not become blocks by themselves. Both can coexist – new content with the block, old content stays until it is replaced.</p>',
    'Derselbe Hinweis als fluid-Block' => 'The same notice as a fluid block',
    'Diesen Text direkt hier auf der Seite ändern – alle Felder stehen wie bei jedem Block in der Seitenleiste.' => 'Change this text right here on the page – as with every block, all fields are in the sidebar.',
    'Text als Markdown' => 'Text as Markdown',
    'Ein Feld RichText mit dem TipTap-Profil „tiptap.markdown“ speichert Markdown statt HTML. Zum Ausprobieren in den Text unter dem Quelltext klicken – „Quelltext“ in der Werkzeugleiste zeigt das Markdown.' => 'A RichText field with the TipTap profile “tiptap.markdown” stores Markdown instead of HTML. To try it, click into the text below the source code – “Source” in the toolbar shows the Markdown.',
    'Mehr dazu in der Entwickler-Referenz (docs/entwickler.md, „Eigenes Profil je Feld“).' => 'More in the developer reference (docs/entwickler.md, “Eigenes Profil je Feld”).',
    "### Markdown zum Ausprobieren\n\nDieser Text ist als **Markdown** gespeichert. Angemeldet auf „Bearbeiten“ tippen und hier hineinklicken: Der Editor zeigt ihn formatiert, gespeichert wird wieder Markdown.\n\n- Überschriften, Listen und *Hervorhebungen*\n- Links wie [REDAXO](https://redaxo.org)\n- dieselbe Ausgabe im Backend und auf der Website" => "### Markdown to try out\n\nThis text is stored as **Markdown**. Sign in, tap “Edit” and click in here: the editor shows it formatted, and Markdown is saved again.\n\n- headings, lists and *emphasis*\n- links like [REDAXO](https://redaxo.org)\n- the same output in the backend and on the website",
    'Eine Klasse: Felder als Attribute, Ausgabe in output() – wie das Modul, nur mit anderer Basisklasse.' => 'One class: fields as attributes, output in output() – like the module, just with another base class.',
    'Mehr dazu in der Entwickler-Referenz (docs/entwickler.md, „Ein eigener Block“) und auf der Seite „Eigenes Kit“.' => 'More in the developer reference (docs/entwickler.md, “Ein eigener Block”) and on the page “Custom kit”.',
    'Ausprobieren' => 'Try it',
    'Native Module' => 'Native modules',
    'Native Module auf der Website' => 'Native modules on the website',
    'fluid-Element oder normales Modul?' => 'fluid element or ordinary module?',
    'Im Alltag unterscheiden sich beide kaum noch: Leiste, Einfügen, Seitenleiste, Texte direkt tippen, Rückgängig, Versionen und Rechte gelten für beide. Der Unterschied liegt bei Gestaltung, Spalten und Komfort.' => 'Day to day, the two barely differ any more: the bar, inserting, the sidebar, typing texts on the page, undo, versions and permissions apply to both. The difference lies in design, columns and comfort.',
    'fluid-Element' => 'fluid element',
    'Normales Modul' => 'Ordinary module',
    'Faustregel: Ein normales Modul reicht für feste Ausgaben und bestehende Projekte. Soll es in Spalten stehen, sich jedem Kit anpassen oder Bilder und Listen direkt auf der Seite bearbeiten lassen, wird es zum Element – meist mit #[AsFluidBlock] an der Klasse und $this->edit() in der Ausgabe. Die Felder bleiben dieselben.' => 'Rule of thumb: an ordinary module is enough for fixed output and existing projects. If it should sit in columns, adapt to every kit or let images and lists be edited on the page, make it an element – usually with #[AsFluidBlock] on the class and $this->edit() in the output. The fields stay the same.',
    'Direkt tippen' => 'Typing on the page',
    'Jedes Feld an jeder Stelle, auch Einträge in Listen' . "\n" . 'Text, Textarea und Editor, wenn der Wert unverändert im Text steht' => 'Every field in every place, list entries too' . "\n" . 'Text, Textarea and Editor if the value appears unchanged in the text',
    'Bilder' => 'Images',
    'Direkt am Bild tauschen, Fokus und Ausschnitt' . "\n" . 'In der Seitenleiste' => 'Swap right on the image, focus and crop' . "\n" . 'In the sidebar',
    'Live-Vorschau' => 'Live preview',
    'Sofort beim Ändern in der Seitenleiste' . "\n" . 'Nach dem Speichern' => 'Instantly while changing the sidebar' . "\n" . 'After saving',
    'In Layout-Spalten' => 'In layout columns',
    'Gestaltung' => 'Design',
    'Darstellungen, Abschnitt mit Hintergrund und Abständen, Stil je Bereich' . "\n" . 'Was das Modul selbst ausgibt' => 'Variants, section with background and spacing, style per area' . "\n" . 'Whatever the module outputs',
    'Kits' => 'Kits',
    'Ausgabe über die View des Kits – passt zu jedem Kit' . "\n" . 'Feste Ausgabe des Moduls' => 'Output through the kit’s view – fits every kit' . "\n" . 'Fixed output of the module',
    'Auswahl' => 'Picker',
    'Mit Symbol, Gruppe und Hilfetext' . "\n" . 'Gruppe „REDAXO-Module“' => 'With icon, group and help text' . "\n" . 'Group “REDAXO modules”',
    'In YForm-Datensätzen' => 'In YForm records',
    'ja' . "\n" . 'nein' => 'yes' . "\n" . 'no',
    'Gewöhnliche REDAXO-Module – ohne fluid-Felder – lassen sich mit fluid auf der Website pflegen: in derselben Seitenleiste wie die Blöcke.' => 'Ordinary REDAXO modules – without fluid fields – can be maintained on the website with fluid: in the same sidebar as the blocks.',
    '<p class="t-warn"><strong>In Entwicklung:</strong> REDAXO 6 entsteht im Branch 6.x von redaxo/core. Die Beispiele entsprechen dem Stand vom Dezember 2026 – Namen und Details können sich bis zur Veröffentlichung noch ändern.</p><p>„Native Module“ sind hier gewöhnliche Module von REDAXO 6: eine Klasse mit <code>#[AsModule]</code>, Feldern als Attributen und <code>output()</code> – ohne etwas von fluid. Sie stehen neben den fluid-Blöcken auf derselben Seite und lassen sich auf der Website genauso pflegen wie die Blöcke.</p><h3>So geht fluid damit um</h3><ul><li>Im Bearbeiten-Modus bekommt ein Modul dieselbe Leiste wie die Blöcke: bearbeiten, verschieben, online/offline, kopieren, ausschneiden, duplizieren, löschen und das runde „+“ zum Einfügen danach.</li><li>Die Seitenleiste zeigt seine Felder im Formular von fluid – Text, Textbereich, E-Mail, Internetadresse, Zahl, Ja/Nein, Auswahl, Datum, Uhrzeit, Bild aus dem Medienpool und Seitenlink.</li><li><strong>Texte direkt auf der Seite:</strong> Felder mit <code>Text</code>, <code>Textarea</code> und dem TipTap-Feld <code>Editor</code> tippst du wie bei den Elementen direkt auf der Seite – sofern das Modul den Wert unverändert ausgibt. Alles andere bleibt in der Seitenleiste.</li><li>„Übernehmen“ prüft wie das Backend (Pflichtfelder, Länge, gültige Werte, <code>validate()</code> des Moduls), speichert in den Entwurf und erneuert die Ausgabe auf der Seite. Sichtbar für Besucher wird es mit „Veröffentlichen“.</li><li>Baut ein Modul sein Formular mit eigenem <code>input()</code> oder nutzt es andere Feldtypen (z. B. Wiederholgruppen, Mehrfachauswahl), zeigt die Seitenleiste das Formular des Cores.</li><li>Das Template „fluid“ erlaubt gewöhnliche Module neben den Blöcken des Kits. Hinzufügen lassen sie sich auch auf der Website: Die Auswahl zeigt sie unter „REDAXO-Module“ – erst kommt ihr Formular, nach „Übernehmen“ steht das Modul auf der Seite. Module mit eigenem <code>input()</code> zeigen dabei das Formular des Cores in der Seitenleiste.</li></ul><p><strong>Ausprobieren:</strong> Angemeldet oben auf „Bearbeiten“ tippen und mit der Maus auf die beiden Beispiele unten zeigen. Im Demo-Zugang ohne Anmeldung ist das nicht möglich.</p>' => '<p class="t-warn"><strong>In development:</strong> REDAXO 6 is being developed in the 6.x branch of redaxo/core. The examples reflect the state of December 2026 – names and details may still change before the release.</p><p>“Native modules” here are ordinary REDAXO 6 modules: a class with <code>#[AsModule]</code>, fields as attributes and <code>output()</code> – nothing from fluid. They sit next to the fluid blocks on the same page and can be maintained on the website just like the blocks.</p><h3>How fluid handles them</h3><ul><li>In edit mode a module gets the same bar as the blocks: edit, move, online/offline, copy, cut, duplicate, delete and the round “+” to insert after it.</li><li>The sidebar shows its fields in fluid’s form – text, text area, email, web address, number, yes/no, choice, date, time, image from the media pool and page link.</li><li><strong>Texts right on the page:</strong> fields with <code>Text</code>, <code>Textarea</code> and the TipTap field <code>Editor</code> are typed right on the page like those of elements – as long as the module outputs the value unchanged. Everything else stays in the sidebar.</li><li>“Übernehmen” checks like the backend (required fields, length, valid values, the module’s <code>validate()</code>), saves to the draft and refreshes the output on the page. Visitors see it after “Veröffentlichen”.</li><li>If a module builds its form with its own <code>input()</code> or uses other field types (e.g. repeaters, multiple choice), the sidebar shows the core’s form.</li><li>The “fluid” template allows ordinary modules next to the kit’s blocks. They can be added on the website too: the library lists them under “REDAXO-Module” – their form comes first, after “Übernehmen” the module is on the page. Modules with their own <code>input()</code> show the core’s form in the sidebar.</li></ul><p><strong>Try it:</strong> When logged in, tap “Bearbeiten” at the top and hover over the two examples below. This is not available in the demo access without login.</p>',
    'Ein natives Modul zum Ausprobieren' => 'A native module to try out',
    'Dieses Modul kennt fluid nicht – es ist eine gewöhnliche Modulklasse. Im Bearbeiten-Modus öffnet „Bearbeiten“ in der Leiste seine Felder in der Seitenleiste.' => 'fluid does not know this module – it is an ordinary module class. In edit mode, “Bearbeiten” in the bar opens its fields in the sidebar.',
    'Modul mit eigenem Formular' => 'Module with its own form',
    'Sein input() baut das Formular selbst – die Seitenleiste zeigt dafür das Formular des Cores.' => 'Its input() builds the form itself – so the sidebar shows the core’s form.',
    'Das Beispielmodul' => 'The example module',
    'Felder als Eigenschaften mit den Feld-Attributen des Cores, die Ausgabe in output(). Mehr braucht fluid nicht.' => 'Fields as properties with the core’s field attributes, the output in output(). That is all fluid needs.',
    'Die vollständigen Beispiele liegen in examples/module des AddOns fluid.' => 'The complete examples are in examples/module of the fluid addon.',
    'Eigenes Formular' => 'Own form',
    'Mit eigenem input() bestimmt das Modul den Aufbau seines Formulars – dann zeigt fluid das Formular des Cores.' => 'With its own input() the module decides how its form is built – then fluid shows the core’s form.',
    'Gewöhnliche Module auf der Website pflegen – in der Seitenleiste von fluid.' => 'Maintain ordinary modules on the website – in fluid’s sidebar.',
    'fluid in fünf Minuten' => 'fluid in five minutes',
    'Englische Texte im Bild, deutsche Untertitel. Foto Frankfurt: Leonhard Niederwimmer / Pixabay' => 'Photo Frankfurt: Leonhard Niederwimmer / Pixabay',
    'Seit 2004 · MIT-Lizenz
Module als PHP-Klassen
Bearbeiten im Kontext' => 'Since 2004 · MIT license
Modules as PHP classes
In-context editing',
    'Start' => 'Home',
    'REDAXO 6 · in Entwicklung' => 'REDAXO 6 · in development',
    'fluid {fluid-version} · REDAXO 6 in Entwicklung' => 'fluid {fluid-version} · REDAXO 6 in development',
    'REDAXO im Frontend, *einfach*.' => 'REDAXO on the website, *simply*.',
    'REDAXO 6 räumt unter der Haube auf: PHP 8.5, Composer, Module und Templates als PHP-Klassen. Das macht etwas möglich, das in REDAXO lange gefehlt hat – Seiten direkt auf der Website bearbeiten, mit echten Slices. REDAXO 6 ist noch in Entwicklung – es kann sich noch einiges ändern.' => 'REDAXO 6 cleans up under the hood: PHP 8.5, Composer, modules and templates as PHP classes. That makes something possible REDAXO has long been missing – editing pages directly on the website, with real slices. REDAXO 6 is still in development – some things may still change.',
    'Was sich ändert' => 'What changes',
    'Bearbeiten auf der Website' => 'Editing on the website',
    'Bilder in Form bringen' => 'Getting images into shape',
    '<p>Unter „Bearbeiten“ wählen Sie beim Bild das Format (16:9, 4:3, quadratisch …), die Darstellung (Bild links, rechts, randlos geteilt) und ziehen die Aufteilung zwischen Bild und Text direkt auf der Seite.</p>' => '<p>In “Edit” you choose the image format (16:9, 4:3, square …) and the layout (image left, right, split edge to edge), and drag the split between image and text right on the page.</p>',
    'Bildformat in der Seitenleiste
Aufteilung per Ziehen am Bildrand
Darstellung oben im Block wählen' => 'Image format in the sidebar
Split by dragging the image edge
Choose the layout at the top of the block',
    'Unter der Haube' => 'Under the hood',
    'Was REDAXO 6 mitbringt' => 'What REDAXO 6 brings',
    'Ein modernes Fundament – vertraut für alle, die REDAXO kennen, und ohne Altlasten.' => 'A modern foundation – familiar to everyone who knows REDAXO, and free of legacy.',
    'Composer von Anfang an' => 'Composer from the start',
    'Der Core ist das Paket redaxo/core, ein Projekt entsteht mit composer create-project. AddOns sind Composer-Pakete – installiert heißt aktiv.' => 'The core is the package redaxo/core, a project starts with composer create-project. AddOns are Composer packages – installed means active.',
    'Module und Templates als Klassen' => 'Modules and templates as classes',
    'Mit #[AsModule] und #[AsTemplate] liegen sie als PHP-Dateien im Projekt – versioniert im Git statt als Code in der Datenbank.' => 'With #[AsModule] and #[AsTemplate] they live as PHP files in the project – versioned in Git instead of stored as code in the database.',
    'Ein Befehl bringt die Datenbank auf den Stand des Codes: Tabellen werden beschrieben statt per SQL geändert, einmalige Schritte laufen als Migrationen.' => 'One command brings the database in line with the code: tables are described instead of altered by SQL, one-off steps run as migrations.',
    'Struktur im Core' => 'Structure in the core',
    'Kategorien, Artikel, Slices, Arbeitsversion und Historie gehören zum Kern – kein AddOn „structure“ mehr.' => 'Categories, articles, slices, work version and history are part of the core – no more “structure” AddOn.',
    'Anmelden am Backend ohne Passwort – mit Fingerabdruck, Gesichtserkennung oder Sicherheitsschlüssel (WebAuthn).' => 'Sign in to the backend without a password – with fingerprint, face recognition or a security key (WebAuthn).',
    'Betriebsmodi' => 'Operating modes',
    'dev, live und hardened über .env: ausführliche Fehler in der Entwicklung, gehärtetes Backend auf dem Server.' => 'dev, live and hardened via .env: detailed errors during development, a hardened backend on the server.',
    'In Zahlen' => 'In numbers',
    'REDAXO auf einen Blick' => 'REDAXO at a glance',
    'erste Version' => 'first version',
    'Content-Management seit über 20 Jahren' => 'Content management for more than 20 years',
    'PHP mindestens' => 'PHP at least',
    'für REDAXO 6' => 'for REDAXO 6',
    'Lizenz' => 'License',
    'frei nutzbar, auch kommerziell' => 'free to use, also commercially',
    'Entwicklungszweig' => 'Development branch',
    'redaxo/core auf GitHub' => 'redaxo/core on GitHub',
    'Warum jetzt' => 'Why now',
    'Zeit für ein neues Bearbeiten' => 'Time for a new way of editing',
    '<p>In REDAXO 5 war ein Modul freier PHP-Code: Eingabe und Ausgabe ganz in der Hand der Entwickler. Das ist flexibel – aber kein Editor weiß, welche Felder ein Modul hat.</p><p>In REDAXO 6 ist ein Modul eine <strong>Klasse</strong>. Damit kann es ein <strong>Feldschema</strong> mitbringen – und aus dem Schema entstehen Backend-Formular, Bearbeiten auf der Website und Live-Vorschau.</p>' => '<p>In REDAXO 5 a module was free PHP code: input and output entirely in the hands of the developers. That is flexible – but no editor knows which fields a module has.</p><p>In REDAXO 6 a module is a <strong>class</strong>. So it can bring a <strong>field schema</strong> – and the schema produces the backend form, editing on the website and the live preview.</p>',
    'Die Redaktion sieht, was sie ändert – und die Entwickler behalten Module, Templates und Daten im Griff.' => 'Editors see what they change – and developers keep modules, templates and data under control.',
    'fluid für REDAXO 6' => 'fluid for REDAXO 6',
    'Diese Seite ist mit REDAXO 6 und fluid gebaut.' => 'This site is built with REDAXO 6 and fluid.',
    'Anmelden, auf „Bearbeiten“ tippen – und jeden Text, jedes Bild und das ganze Design direkt hier ändern.' => 'Sign in, tap “Edit” – and change every text, every image and the whole design right here.',
    'Wie Bearbeiten funktioniert' => 'How editing works',
    'Nächster Schritt' => 'Next step',
    'Text anklicken, ändern, fertig.' => 'Click the text, change it, done.',
    'So fühlt sich Bearbeiten auf der Website an – mit Vorschau beim Tippen und der Arbeitsversion im Hintergrund.' => 'This is what editing on the website feels like – with a preview while typing and the working version in the background.',
    'fluid auf GitHub' => 'fluid on GitHub',
    'Ein Element ist eine kleine Klasse.' => 'An element is a small class.',
    'Felder als Attribute, Ausgabe in output() – Seitenleiste, Vorschau und Speichern erledigt fluid.' => 'Fields as attributes, output in output() – fluid takes care of the sidebar, preview and saving.',
    'Vom Modul zum Element' => 'From module to element',
    'Zum Anschauen' => 'Take a look',
    'Ein ganzes Kit in klein: Bulma.' => 'A whole kit in small: Bulma.',
    'Das Beispiel-Kit zeigt, wie wenig Code eine eigene Gestaltung braucht – kommentiert und zum Nachbauen.' => 'The example kit shows how little code a design of your own needs – commented and easy to rebuild.',
    'fluid plus' => 'fluid plus',
    'Alle Elemente auf einen Blick.' => 'All elements at a glance.',
    'Über 30 Elemente, ein Style-Editor und Design-Vorlagen – alles direkt auf der Seite bearbeitbar.' => 'More than 30 elements, a style editor and design presets – all editable right on the page.',
    'Das Design ändern Sie auf der Seite.' => 'You change the design on the page.',
    'Farben, Schriften, Kopf und Fuß im Style-Editor – für die ganze Website oder nur für einen Bereich.' => 'Colours, fonts, header and footer in the style editor – for the whole website or just one section.',
    'Datensätze pflegen wie Seiten.' => 'Edit records like pages.',
    'YForm-Tabellen auf der Website bearbeiten – mit Entwurf, geplanter Veröffentlichung und Versionen.' => 'Edit YForm tables on the website – with drafts, scheduled publishing and versions.',
    'Beispiele ansehen' => 'See examples',
    'REDAXO 6' => 'REDAXO 6',
    'Lieber gleich selbst ausprobieren?' => 'Rather try it yourself right away?',
    'Ein Projekt ist in wenigen Minuten angelegt: composer, ein Befehl für die Datenbank, fertig.' => 'A project is set up in a few minutes: composer, one command for the database, done.',
    'Schritt für Schritt' => 'Step by step',
    'Der Umstieg muss nicht auf einmal passieren.' => 'The move doesn’t have to happen all at once.',
    'Erst ein kleines Projekt, dabei die eigene Vorlage für Module und Templates finden – der Rest folgt.' => 'Start with a small project, find your own pattern for modules and templates along the way – the rest follows.',
    'Weiterlesen' => 'Read on',
    'Es gibt noch mehr Neues.' => 'There is more news.',
    'Alle Beiträge rund um fluid, die KLXM AddOns und REDAXO 6.' => 'All posts about fluid, the KLXM addons and REDAXO 6.',
    'Alle News' => 'All news',
    'Mitmachen' => 'Get involved',
    'Und jetzt Sie.' => 'Now it’s your turn.',
    'fluid ist frei unter MIT-Lizenz: installieren, ausprobieren, Fehler melden, mitbauen.' => 'fluid is free under the MIT licence: install it, try it, report bugs, build along.',
    'Technik ansehen' => 'See the technology',
    'Technik' => 'Technology',
    'Das Fundament von REDAXO 6' => 'The foundation of REDAXO 6',
    'Was im Branch 6.x von redaxo/core steckt – und wie ein Projekt entsteht.' => 'What is in the 6.x branch of redaxo/core – and how a project comes together.',
    'Ablauf' => 'Steps',
    'Vom leeren Ordner zur Website' => 'From an empty folder to a website',
    'Schritt 1' => 'Step 1',
    'Das Projekt-Skelett redaxo/project holt den Core als Abhängigkeit.' => 'The project skeleton redaxo/project pulls in the core as a dependency.',
    'Schritt 2' => 'Step 2',
    'Datenbank (DATABASE_URL), Modus (dev, live, hardened) und Name der Installation.' => 'Database (DATABASE_URL), mode (dev, live, hardened) and name of the installation.',
    'Schritt 3' => 'Step 3',
    'Einrichtung samt Admin-Konto – auch ohne Browser.' => 'Setup including the admin account – without a browser, too.',
    'Schritt 4' => 'Step 4',
    'Bei jedem Update: Datenbank auf den Stand von Core, AddOns und Projekt bringen.' => 'After every update: bring the database in line with core, AddOns and project.',
    'Die wichtigsten Komponenten' => 'The key components',
    'Stand: Branch 6.x' => 'As of: 6.x branch',
    '<h3>Namespaces statt rex_-Klassen</h3><p>Alle Klassen des Cores liegen unter <code>Redaxo\\Core\\…</code> – etwa <code>Redaxo\\Core\\Content\\Article</code> oder <code>Redaxo\\Core\\Database\\Sql</code>. Die Datenbank-Klasse hat typisierte Getter wie <code>getIntValue()</code>.</p><h3>Module und Templates als PHP-Klassen</h3><p>Ein Modul erbt von <code>Module</code> und trägt das Attribut <code>#[AsModule(\'key\', \'Name\')]</code>, mit den Methoden <code>input()</code> und <code>output()</code>. Templates erben von <code>Template</code>, rendern sich selbst und legen fest, welche Module in welchem Inhaltsbereich erlaubt sind. REDAXO findet die Klassen automatisch.</p><h3>AddOns sind Composer-Pakete</h3><p>Ein Paket vom Typ <code>redaxo-addon</code> ist installiert und aktiv – ohne zusätzlichen Schalter. Seine Tabellen beschreibt es in <code>install()</code>; das läuft bei jedem <code>console migrate</code> und muss deshalb wiederholbar sein. Einmalige Schritte sind Migrationen mit eigenem Protokoll.</p><h3>Extension Points als Klassen</h3><p>Erweiterungen hängen sich weiter über Extension Points ein – nur ist jeder jetzt eine eigene Klasse: <code>ResponseOutputFilter</code> statt <code>OUTPUT_FILTER</code>, <code>ArticleContentUpdated</code> für jede Änderung an Inhalten, <code>ArticleWorkVersionPublished</code> beim Veröffentlichen. Eine Methode mit <code>#[AsExtension]</code> meldet sich an; welcher Extension Point gemeint ist, ergibt sich aus dem Typ ihres ersten Parameters. Die alten Namen als Zeichenketten gibt es im Core nicht mehr.</p><h3>View-Komponenten statt Fragmente</h3><p>Das Backend baut seine Ausgabe aus Komponenten: kleine Klassen wie <code>Section</code>, <code>Alert</code>, <code>Button</code> oder <code>Grid</code>, jede mit einer View-Datei daneben. Templates nutzen dasselbe Prinzip über <code>HasView</code>. Die Fragmente aus REDAXO 5 sind als veraltet markiert und fallen vor der Veröffentlichung von 6.0 weg.</p><h3>Symfony-Komponenten</h3><p>Konsole, Mailer, HTTP-Client, HTML-Sanitizer, Dotenv und Runtime kommen aus Symfony 8 – bewährte Komponenten statt Eigenbau.</p>' => '<h3>Namespaces instead of rex_ classes</h3><p>All core classes live under <code>Redaxo\\Core\\…</code> – such as <code>Redaxo\\Core\\Content\\Article</code> or <code>Redaxo\\Core\\Database\\Sql</code>. The database class has typed getters like <code>getIntValue()</code>.</p><h3>Modules and templates as PHP classes</h3><p>A module extends <code>Module</code> and carries the attribute <code>#[AsModule(\'key\', \'Name\')]</code>, with the methods <code>input()</code> and <code>output()</code>. Templates extend <code>Template</code>, render themselves and define which modules are allowed in which content section. REDAXO finds the classes automatically.</p><h3>AddOns are Composer packages</h3><p>A package of type <code>redaxo-addon</code> is installed and active – no extra switch. It describes its tables in <code>install()</code>; that runs on every <code>console migrate</code> and must therefore be repeatable. One-off steps are migrations with their own log.</p><h3>Extension points as classes</h3><p>Extensions still hook in via extension points – only each one is now a class of its own: <code>ResponseOutputFilter</code> instead of <code>OUTPUT_FILTER</code>, <code>ArticleContentUpdated</code> for every change to content, <code>ArticleWorkVersionPublished</code> on publishing. A method with <code>#[AsExtension]</code> registers itself; which extension point it means follows from the type of its first parameter. The old string names no longer exist in the core.</p><h3>View components instead of fragments</h3><p>The backend builds its output from components: small classes such as <code>Section</code>, <code>Alert</code>, <code>Button</code> or <code>Grid</code>, each with a view file next to it. Templates use the same principle via <code>HasView</code>. The fragments from REDAXO 5 are marked deprecated and will be removed before the 6.0 release.</p><h3>Symfony components</h3><p>Console, mailer, HTTP client, HTML sanitizer, Dotenv and Runtime come from Symfony 8 – proven components instead of home-grown code.</p>',
    'Fragen' => 'Questions',
    'Häufige Fragen zu REDAXO 6' => 'Frequently asked questions about REDAXO 6',
    'Ist REDAXO 6 schon fertig?' => 'Is REDAXO 6 finished yet?',
    '<p>Nein. REDAXO 6 entsteht im Branch 6.x von redaxo/core. Für laufende Projekte ist REDAXO 5 der gepflegte Zweig.</p>' => '<p>No. REDAXO 6 is being built in the 6.x branch of redaxo/core. For running projects, REDAXO 5 is the maintained branch.</p>',
    'Welche PHP-Version brauche ich?' => 'Which PHP version do I need?',
    '<p>REDAXO 6 setzt PHP 8.5 voraus.</p>' => '<p>REDAXO 6 requires PHP 8.5.</p>',
    'Wo liegen Module und Templates?' => 'Where do modules and templates live?',
    '<p>Als PHP-Klassen im Projekt (bzw. in AddOns) – nicht mehr als Code in der Datenbank. So lassen sie sich versionieren, prüfen und deployen wie jeder andere Code.</p>' => '<p>As PHP classes in the project (or in AddOns) – no longer as code in the database. So they can be versioned, checked and deployed like any other code.</p>',
    'Überblick' => 'Overview',
    'REDAXO 6 kennenlernen' => 'Getting to know REDAXO 6',
    'Backend, Projekt, Module, Templates, YForm und Navigation – mit Screenshots und Codebeispielen zum Nachbauen.' => 'Backend, project, modules, templates, YForm and navigation – with screenshots and code examples to follow along.',
    '<p class="t-warn"><strong>In Entwicklung:</strong> REDAXO 6 entsteht im Branch 6.x von redaxo/core. Die Beispiele entsprechen dem Stand vom Dezember 2026 – Namen und Details können sich bis zur Veröffentlichung noch ändern.</p><p>Hier steht, wie ein Projekt mit REDAXO 6 entsteht und wie die wichtigsten Teile aussehen – und was sich gegenüber REDAXO 5 ändert.</p>' => '<p class="t-warn"><strong>In development:</strong> REDAXO 6 is being built in the 6.x branch of redaxo/core. The examples reflect the state of December 2026 – names and details may still change before the release.</p><p>This section shows how a project with REDAXO 6 comes together and what the key parts look like – and what changes compared to REDAXO 5.</p>',
    'Themen' => 'Topics',
    'Die Seiten in diesem Bereich' => 'The pages in this section',
    'REDAXO 5 und 6 im Vergleich: Module, Templates, AddOns, Komponenten statt Fragmente, Extension Points, Medienpool, Arbeitsversion.' => 'REDAXO 5 and 6 compared: modules, templates, AddOns, components instead of fragments, extension points, media pool, work version.',
    'Vergleichen' => 'Compare',
    'Rundgang mit Screenshots – hell und dunkel, Medienpool, Linkmap, auf dem Telefon.' => 'A tour with screenshots – light and dark, media pool, linkmap, on the phone.',
    'Ansehen' => 'View',
    'Projekt anlegen' => 'Create a project',
    'Von composer create-project bis zum ersten migrate.' => 'From composer create-project to the first migrate.',
    'Lesen' => 'Read',
    'Module und Templates' => 'Modules and templates',
    'PHP-Klassen mit Feldern als Attributen und Templates mit Inhaltsbereichen.' => 'PHP classes with fields as attributes and templates with content sections.',
    'Tabellen als Klassen im Projekt und Daten mit wenigen Zeilen abfragen.' => 'Tables as classes in the project and querying data in a few lines.',
    'Menü, Brotkrumen und strukturierte Daten als Array – wie navigation_array.' => 'Menu, breadcrumbs and structured data as an array – like navigation_array.',
    'fluid-Projekt' => 'fluid project',
    'fluid einbinden, Demo anlegen und eigene Blöcke bauen.' => 'Add fluid, set up the demo and build your own blocks.',
    'Was sich gegenüber REDAXO 5 ändert' => 'What changes compared to REDAXO 5',
    'Vertraute Ideen, neues Fundament: Struktur, Slices und Module bleiben – nur sauberer gebaut.' => 'Familiar ideas, new foundation: structure, slices and modules stay – just built more cleanly.',
    'Bisher und jetzt' => 'Before and now',
    'Module: von Code in der Datenbank zu PHP-Klassen' => 'Modules: from code in the database to PHP classes',
    'REDAXO 5: Ein- und Ausgabe als PHP im Backend gespeichert. REDAXO 6: Klasse mit #[AsModule], input() und output() – im Projekt versioniert.' => 'REDAXO 5: input and output stored as PHP in the backend. REDAXO 6: a class with #[AsModule], input() and output() – versioned in the project.',
    'Templates: von Datenbank-Code zu Klassen mit Inhaltsbereichen' => 'Templates: from database code to classes with content sections',
    'Ein Template erbt von Template, rendert sich selbst und legt fest, welche Module in welchem Bereich erlaubt sind.' => 'A template extends Template, renders itself and defines which modules are allowed in which section.',
    'AddOns: vom Installer zu Composer' => 'AddOns: from the installer to Composer',
    'REDAXO 5: herunterladen, installieren, aktivieren. REDAXO 6: Composer-Paket – im Projekt eingetragen heißt aktiv.' => 'REDAXO 5: download, install, activate. REDAXO 6: a Composer package – listed in the project means active.',
    'Struktur: vom AddOn zum Core' => 'Structure: from AddOn to core',
    'Struktur, Inhalte, Arbeitsversion und Historie waren das AddOn „structure“ mit Plugins – jetzt sind sie Teil des Kerns.' => 'Structure, content, work version and history used to be the “structure” AddOn with plugins – now they are part of the core.',
    'Klassen: von rex_article zu Redaxo\\Core\\Content\\Article' => 'Classes: from rex_article to Redaxo\\Core\\Content\\Article',
    'Namespaces, Typen und Attribute statt globaler rex_-Klassen.' => 'Namespaces, types and attributes instead of global rex_ classes.',
    'Konfiguration: .env und Betriebsmodi' => 'Configuration: .env and operating modes',
    'Datenbank und Modus kommen aus der Umgebung – dev, live oder hardened.' => 'Database and mode come from the environment – dev, live or hardened.',
    'Slices bleiben Slices. Was sich ändert, ist, was man mit ihnen machen kann.' => 'Slices stay slices. What changes is what you can do with them.',
    'Blöcke für REDAXO 6' => 'Blocks for REDAXO 6',
    'Das neue Backend von REDAXO 6' => 'The new backend of REDAXO 6',
    'Ein Rundgang mit Screenshots: Struktur, Blöcke, Medienpool, Linkmap, hell und dunkel, auf dem Telefon.' => 'A tour with screenshots: structure, blocks, media pool, linkmap, light and dark, on the phone.',
    '<p class="t-warn"><strong>Noch in Arbeit:</strong> Das Backend von REDAXO 6 wird gerade gebaut. Texte und Bilder zeigen den Stand vom Dezember 2026 (Branch 6.x von redaxo/core) – Aussehen und Details können sich bis zur Veröffentlichung noch ändern.</p><p>Lange lief auch das Backend von REDAXO 6 noch auf Bootstrap 3 und jQuery. Seit dem Umbau Ende Oktober 2026 ist es frei davon: eigene Komponenten, Farben über CSS-Variablen, ohne Sass.</p>' => '<p class="t-warn"><strong>Work in progress:</strong> The backend of REDAXO 6 is being built right now. Texts and screenshots show the state of December 2026 (6.x branch of redaxo/core) – look and details may still change before the release.</p><p>For a long time the REDAXO 6 backend still ran on Bootstrap 3 and jQuery. Since the rebuild at the end of October 2026 it is free of both: its own components, colors via CSS variables, no Sass.</p>',
    'Struktur' => 'Structure',
    'Vertraut, nur aufgeräumter' => 'Familiar, just tidier',
    '<p>Kategorien und Artikel, Sprachen, Status und Funktionen stehen da, wo REDAXO-Nutzer sie erwarten. Neu sind ruhigere Flächen, klare Linien und die Navigation mit Hauptmenü, AddOns und eigenen Bereichen.</p>' => '<p>Categories and articles, languages, status and functions are where REDAXO users expect them. New are calmer surfaces, clear lines and the navigation with main menu, AddOns and sections of their own.</p>',
    'Inhalte' => 'Content',
    'Vertraute Block-Einpflege' => 'Familiar block editing',
    '<p>Inhalte werden gepflegt wie bisher: Ein Artikel besteht aus Blöcken (Slices), „Block hinzufügen“ öffnet die Auswahl der erlaubten Module, und jeder Block hat seine Leiste zum Bearbeiten, Löschen, Online/Offline und Verschieben – nur im neuen Erscheinungsbild.</p><p>Neu ist die Arbeitsversion im Core: Man bearbeitet einen Entwurf, eine Leiste zeigt den Status und bietet Vorschau, Verwerfen und Veröffentlichen. Veröffentlicht wird der Artikel als Ganzes; die Struktur listet alle Artikel mit offenen Änderungen.</p>' => '<p>Content is maintained as before: an article consists of blocks (slices), “Add block” opens the choice of allowed modules, and every block has its bar for editing, deleting, online/offline and moving – just in the new look.</p><p>New is the work version in the core: you edit a draft, a bar shows the status and offers preview, discard and publish. The article is published as a whole; the structure lists all articles with unpublished changes.</p>',
    'Arbeitsversion: Vorschau, Verwerfen, Veröffentlichen
Historie stellt in den Entwurf zurück
Metadaten in der Seitenleiste' => 'Work version: preview, discard, publish
History restores into the draft
Metadata in the sidebar',
    'Hell und dunkel' => 'Light and dark',
    'Ein Backend, zwei Farbschemata' => 'One backend, two color schemes',
    'Das Backend folgt der Einstellung des Systems – oder jeder legt im eigenen Profil hell oder dunkel fest. Hier dasselbe Formular eines Blocks in beiden Varianten.' => 'The backend follows the system setting – or everyone picks light or dark in their own profile. Here the same block form in both variants.',
    'Hell' => 'Light',
    'Block bearbeiten: Felder, Hinweise und Knöpfe im hellen Schema.' => 'Editing a block: fields, notes and buttons in the light scheme.',
    'Dunkel' => 'Dark',
    'Dasselbe Formular im dunklen Schema – mit gedämpftem Grün für Bearbeiten-Bereiche.' => 'The same form in the dark scheme – with a muted green for edit sections.',
    'Medienpool' => 'Media pool',
    'Der neue Medienpool' => 'The new media pool',
    '<p>Der Medienpool ist neu gebaut: links ein Kategoriebaum mit der Anzahl der Dateien und „Alle Medien“, oben Reiter je Dateiart, die Dateien als Liste oder Kacheln, dazu eine Suche, die auch Originalnamen und Beschreibungen findet. Er öffnet sich als Overlay statt in einem eigenen Fenster; Titel und Beschreibungen gibt es je Sprache.</p>' => '<p>The media pool has been rebuilt: on the left a category tree with the number of files and “All media”, at the top tabs per kind of file, the files as a list or tiles, plus a search that also finds original file names and descriptions. It opens as an overlay instead of a separate window; titles and descriptions exist per language.</p>',
    'Kategoriebaum, Reiter je Dateiart, Liste oder Kacheln
Mehrere Dateien per Drag and Drop hochladen
Fokuspunkt für Bilder
Titel und Alt-Text je Sprache' => 'Category tree, tabs per kind of file, list or tiles
Upload several files by drag and drop
Focus point for images
Title and alt text per language',
    'Seiten wählen in zwei Spalten' => 'Choosing pages in two columns',
    '<p>Auch die Linkmap kommt als Overlay: links die Kategorien, rechts die Artikel der gewählten Kategorie. Overlays lassen sich stapeln – etwa der Medienpool aus einem Formular in einem Overlay heraus.</p>' => '<p>The linkmap comes as an overlay, too: categories on the left, the articles of the chosen category on the right. Overlays can be stacked – for instance the media pool opened from a form inside an overlay.</p>',
    'Unterwegs' => 'On the go',
    'Auch auf dem Telefon bedienbar' => 'Usable on the phone as well',
    '<p>Auf schmalen Bildschirmen klappt das Menü ein, Leisten werden zu Menüs, und Tabellen stellen ihre Zeilen untereinander dar. So lassen sich Struktur und Inhalte auch auf dem Telefon pflegen.</p>' => '<p>On narrow screens the menu collapses, toolbars turn into menus and tables show their rows stacked. So structure and content can be maintained on the phone, too.</p>',
    'Was technisch neu ist' => 'What is new technically',
    'Ohne Bootstrap und jQuery' => 'No Bootstrap, no jQuery',
    'Eigene Komponenten mit eigenem JavaScript – seit dem Umbau Ende Oktober 2026 ohne Bootstrap, jQuery und Sass.' => 'Own components with own JavaScript – since the rebuild at the end of October 2026 without Bootstrap, jQuery and Sass.',
    'Farben als CSS-Variablen' => 'Colors as CSS variables',
    'Hell und dunkel aus denselben Variablen – AddOns nutzen sie und passen sich automatisch an.' => 'Light and dark from the same variables – AddOns use them and adapt automatically.',
    'Overlays statt Popups' => 'Overlays instead of popups',
    'Medienpool, Linkmap und andere Seiten öffnen sich in gestapelten Dialogen im selben Fenster.' => 'Media pool, linkmap and other pages open in stacked dialogs within the same window.',
    'Content-Security-Policy' => 'Content Security Policy',
    'Die Backend-Seiten senden eine CSP: Skripte und Styles nur aus erlaubten Quellen.' => 'Backend pages send a CSP: scripts and styles only from allowed sources.',
    'Anmelden mit Passkey' => 'Sign in with a passkey',
    'Neben dem Passwort geht die Anmeldung auch mit Passkeys (WebAuthn).' => 'Besides the password, signing in also works with passkeys (WebAuthn).',
    'Übergang für AddOns' => 'Transition for AddOns',
    'AddOns mit Bootstrap-Markup können übergangsweise eine Kompatibilitätsschicht laden – sie entfällt mit REDAXO 7.' => 'AddOns with Bootstrap markup can load a compatibility layer for the time being – it goes away with REDAXO 7.',
    'Für Entwickler' => 'For developers',
    'Module und Formulare gestalten' => 'Styling modules and forms',
    '<p>Das Backend bringt fertige Elemente mit: Feldzeilen, Eingaben, Knöpfe, Kästen, Tabellen und ein Raster. Wer sie nutzt, muss fast nichts selbst gestalten – und bekommt hell, dunkel, Tastaturbedienung und Barrierefreiheit gleich mit.</p><ul><li><strong>Am einfachsten:</strong> Felder als Attribute im Modul – das Formular kommt komplett vom Core.</li><li><strong>Eigenes Markup:</strong> die Klassen des Cores (<code>rex-field</code>, <code>rex-input</code>, <code>rex-button</code> …) statt eigener.</li><li><strong>Eigene Komponenten:</strong> mit eigenem Präfix und den Farb-Variablen des Cores (<code>--rex-color-…</code>).</li><li><strong>Nicht:</strong> Klassen des Cores überschreiben, <code>style="…"</code>, Inline-Skripte oder <code>onclick</code> – die Content-Security-Policy blockiert sie.</li></ul>' => '<p>The backend comes with ready-made elements: field rows, inputs, buttons, boxes, tables and a grid. Whoever uses them hardly has to style anything – and gets light, dark, keyboard support and accessibility for free.</p><ul><li><strong>Easiest:</strong> fields as attributes in the module – the form comes entirely from the core.</li><li><strong>Own markup:</strong> the classes of the core (<code>rex-field</code>, <code>rex-input</code>, <code>rex-button</code> …) instead of your own.</li><li><strong>Own components:</strong> with your own prefix and the color variables of the core (<code>--rex-color-…</code>).</li><li><strong>Don’t:</strong> override core classes, use <code>style="…"</code>, inline scripts or <code>onclick</code> – the Content Security Policy blocks them.</li></ul>',
    'Felder als Attribute, eigene Anordnung' => 'Fields as attributes, custom arrangement',
    'Ohne input() stehen alle Felder untereinander. Mit input() lassen sich einzelne Zeilen ins Raster setzen; $form->rest() gibt die übrigen aus.' => 'Without input() all fields are stacked. With input() individual rows can be placed in the grid; $form->rest() outputs the remaining ones.',
    'Weitere Helfer: $form->widget() (nur die Eingabe), $form->label() (nur das Label).' => 'More helpers: $form->widget() (only the input), $form->label() (only the label).',
    'Eigenes Markup mit den Klassen des Cores' => 'Own markup with the classes of the core',
    'So sieht das Markup aus, das der Core selbst erzeugt. Das Label steht immer über dem Feld.' => 'This is the markup the core generates itself. The label always sits above the field.',
    'data-confirm fragt vor dem Absenden nach – ohne eigenes JavaScript.' => 'data-confirm asks before submitting – without any JavaScript of your own.',
    'Kästen und Tabellen auf eigenen Seiten' => 'Boxes and tables on your own pages',
    'Eigene Komponente, eigene Dateien' => 'Own component, own files',
    'Stile und Skripte kommen als Dateien ins Backend. Rundungen wie der Core: Felder und Kästen eckig, nur Knöpfe und Dialoge leicht gerundet.' => 'Styles and scripts come into the backend as files. Corners like the core: fields and boxes square, only buttons and dialogs slightly rounded.',
    'JavaScript für Markup, das später kommt' => 'JavaScript for markup that comes later',
    'Overlays und Wiederholgruppen fügen Markup nachträglich ein. Der Core meldet das mit dem Ereignis rex:ready am neuen Element – kein jQuery nötig.' => 'Overlays and repeater groups insert markup afterwards. The core announces it with the event rex:ready on the new element – no jQuery needed.',
    'Fragen zum neuen Backend' => 'Questions about the new backend',
    'Ist das Backend fertig?' => 'Is the backend finished?',
    '<p>Nein. Es entsteht im Branch 6.x von redaxo/core und ändert sich laufend. Diese Seite zeigt einen Zwischenstand.</p>' => '<p>No. It is being built in the 6.x branch of redaxo/core and changes constantly. This page shows an interim state.</p>',
    'Laufen meine AddOns aus REDAXO 5 im neuen Backend?' => 'Do my REDAXO 5 AddOns run in the new backend?',
    '<p>AddOns müssen für REDAXO 6 ohnehin angepasst werden (Namespaces, Composer). Für Backend-Seiten mit Bootstrap-Markup gibt es übergangsweise eine Kompatibilitätsschicht; besser ist es, gleich die Komponenten des Cores zu nutzen.</p>' => '<p>AddOns have to be adapted for REDAXO 6 anyway (namespaces, Composer). For backend pages with Bootstrap markup there is a temporary compatibility layer; it is better to use the components of the core right away.</p>',
    'Wo kann ich mitreden?' => 'Where can I have a say?',
    '<p>Im Repository redaxo/core auf GitHub – mit Issues und Pull Requests gegen den Branch 6.x.</p>' => '<p>In the redaxo/core repository on GitHub – with issues and pull requests against the 6.x branch.</p>',
    'Ein Projekt anlegen' => 'Create a project',
    'Composer, eine .env-Datei und zwei Konsolenbefehle – dann läuft REDAXO 6.' => 'Composer, an .env file and two console commands – and REDAXO 6 is running.',
    '<p class="t-warn"><strong>In Entwicklung:</strong> REDAXO 6 entsteht im Branch 6.x von redaxo/core. Die Beispiele entsprechen dem Stand vom Dezember 2026 – Namen und Details können sich bis zur Veröffentlichung noch ändern.</p><p>Voraussetzungen: PHP 8.5, Composer und eine MySQL- oder MariaDB-Datenbank. Der Webserver zeigt auf den Ordner <code>public</code>.</p>' => '<p class="t-warn"><strong>In development:</strong> REDAXO 6 is being built in the 6.x branch of redaxo/core. The examples reflect the state of December 2026 – names and details may still change before the release.</p><p>Requirements: PHP 8.5, Composer and a MySQL or MariaDB database. The web server points to the <code>public</code> folder.</p>',
    '1. Projekt holen' => '1. Get the project',
    'Das Projekt-Skelett redaxo/project holt den Core als Abhängigkeit. Solange es keine stabile Version gibt, ist :6.x-dev nötig.' => 'The project skeleton redaxo/project pulls in the core as a dependency. As long as there is no stable version, :6.x-dev is required.',
    '2. Verbindung und Modus' => '2. Connection and mode',
    'Die Einstellungen kommen aus der Umgebung. Die Vorlage .env beschreibt alle Variablen; eigene Werte gehören in .env.local.' => 'The settings come from the environment. The .env template describes all variables; your own values belong in .env.local.',
    'Modi: dev (Entwicklung), live (öffentlich erreichbar) und hardened (wie live, zusätzlich gehärtet).' => 'Modes: dev (development), live (publicly reachable) and hardened (like live, additionally hardened).',
    '3. Einrichten' => '3. Set up',
    'Die Einrichtung geht ganz ohne Browser.' => 'Setup works entirely without a browser.',
    'So sieht das Projekt aus' => 'What the project looks like',
    'Kein PHP-Code mehr in der Datenbank: Module und Templates liegen im Projekt, versioniert wie jeder andere Code.' => 'No more PHP code in the database: modules and templates live in the project, versioned like any other code.',
    '<p class="t-warn"><strong>In Entwicklung:</strong> REDAXO 6 entsteht im Branch 6.x von redaxo/core. Die Beispiele entsprechen dem Stand vom Dezember 2026 – Namen und Details können sich bis zur Veröffentlichung noch ändern.</p><p>Ein Modul erbt von <code>Module</code> und trägt das Attribut <code>#[AsModule]</code>. Seine Felder sind Eigenschaften mit Feldtypen als Attributen – daraus baut REDAXO das Formular im Backend, speichert die Werte als JSON im Slice und füllt die Eigenschaften für die Ausgabe. REDAXO findet die Klassen von selbst.</p>' => '<p class="t-warn"><strong>In development:</strong> REDAXO 6 is being built in the 6.x branch of redaxo/core. The examples reflect the state of December 2026 – names and details may still change before the release.</p><p>A module extends <code>Module</code> and carries the attribute <code>#[AsModule]</code>. Its fields are properties with field types as attributes – from these REDAXO builds the backend form, stores the values as JSON in the slice and fills the properties for the output. REDAXO finds the classes on its own.</p>',
    'Ein Modul' => 'A module',
    'Text, Textarea, Bild aus dem Medienpool und ein Link auf einen Artikel.' => 'Text, textarea, an image from the media pool and a link to an article.',
    'Weitere Feldtypen: Number, Email, Url, Checkbox, Choice, DatePicker, Collection (Wiederholgruppe) …' => 'More field types: Number, Email, Url, Checkbox, Choice, DatePicker, Collection (repeater group) …',
    'Ein Template mit zwei Inhaltsbereichen' => 'A template with two content sections',
    'Das Template legt fest, welche Inhaltsbereiche es gibt und welche Module darin erlaubt sind. Das Markup steht in einer View-Datei daneben.' => 'The template defines which content sections exist and which modules are allowed in them. The markup lives in a view file next to it.',
    'Standard-Template festlegen' => 'Set the default template',
    'Die Klasse Project ist der Einstieg ins eigene Projekt – für Konfiguration, Start und eigene Tabellen.' => 'The Project class is the entry point into your own project – for configuration, boot and your own tables.',
    'YForm: Tabellen als Klassen' => 'YForm: tables as classes',
    'Tabellen, Felder und Listen stehen im Projekt – migrate legt die Tabellen an, das Backend zeigt sie unter „Daten“.' => 'Tables, fields and lists live in the project – migrate creates the tables, the backend shows them under “Data”.',
    '<p class="t-warn"><strong>In Entwicklung:</strong> REDAXO 6 entsteht im Branch 6.x von redaxo/core. Die Beispiele entsprechen dem Stand vom Dezember 2026 – Namen und Details können sich bis zur Veröffentlichung noch ändern.</p><p>YForm 6 ist noch nicht stabil und kommt bis dahin direkt von GitHub. Eine Tabelle ist eine Klasse mit <code>#[AsTable]</code>; ihre Felder liefert <code>fields()</code>, die Spalten der Liste im Backend <code>list()</code>.</p>' => '<p class="t-warn"><strong>In development:</strong> REDAXO 6 is being built in the 6.x branch of redaxo/core. The examples reflect the state of December 2026 – names and details may still change before the release.</p><p>YForm 6 is not stable yet and comes directly from GitHub until then. A table is a class with <code>#[AsTable]</code>; <code>fields()</code> provides its fields, <code>list()</code> the columns of the list in the backend.</p>',
    'YForm installieren' => 'Install YForm',
    'Eine Tabelle' => 'A table',
    'Daten abfragen' => 'Querying data',
    'Abfragen beginnen bei der Tabellenklasse. Datumsfelder liefern DateTimeImmutable.' => 'Queries start at the table class. Date fields return DateTimeImmutable.',
    'Navigation als Array' => 'Navigation as an array',
    'Navigation als Baum' => 'Navigation as a tree',
    'Menüs, Brotkrumen und strukturierte Daten – mit der API von navigation_array aus REDAXO 5.' => 'Menus, breadcrumbs and structured data – with the API of navigation_array from REDAXO 5.',
    '<p class="t-warn"><strong>In Entwicklung:</strong> REDAXO 6 entsteht im Branch 6.x von redaxo/core. Die Beispiele entsprechen dem Stand vom Dezember 2026 – Namen und Details können sich bis zur Veröffentlichung noch ändern.</p><p>Für REDAXO 5 gibt es das AddOn <a href="https://github.com/FriendsOfREDAXO/navigation_array">navigation_array</a>. fluid bringt die gleiche Idee für REDAXO 6 mit: <code>NavigationArray</code> liefert die Struktur als Array (catId, catName, url, active, current, children …) und lässt die Ausgabe ganz bei dir. Offline-Kategorien und solche ohne Recht fehlen. Die Klasse ist eigenständig gebaut und soll später ein eigenes AddOn werden.</p>' => '<p class="t-warn"><strong>In development:</strong> REDAXO 6 is being built in the 6.x branch of redaxo/core. The examples reflect the state of December 2026 – names and details may still change before the release.</p><p>For REDAXO 5 there is the AddOn <a href="https://github.com/FriendsOfREDAXO/navigation_array">navigation_array</a>. fluid brings the same idea to REDAXO 6: <code>NavigationArray</code> returns the structure as an array (catId, catName, url, active, current, children …) and leaves the output entirely to you. Offline categories and those without permission are left out. The class is built to stand on its own and is meant to become an AddOn of its own later.</p>',
    'Menü, Brotkrumen und JSON-LD' => 'Menu, breadcrumbs and JSON-LD',
    'Weitere Methoden: setStart(), setIgnore(), setCategoryFilterCallback(), setCustomDataCallback(), setIncludeArticles(), walk(), getCategory().' => 'More methods: setStart(), setIgnore(), setCategoryFilterCallback(), setCustomDataCallback(), setIncludeArticles(), walk(), getCategory().',
    'Ein Projekt mit fluid' => 'A project with fluid',
    'Bearbeiten direkt auf der Website: fluid einbinden, Demo anlegen, eigene Blöcke bauen.' => 'Editing directly on the website: add fluid, set up the demo, build your own blocks.',
    '<p class="t-warn"><strong>In Entwicklung:</strong> REDAXO 6 entsteht im Branch 6.x von redaxo/core. Die Beispiele entsprechen dem Stand vom Dezember 2026 – Namen und Details können sich bis zur Veröffentlichung noch ändern.</p><p>fluid ist ein AddOn für REDAXO 6 und noch nicht auf Packagist. Composer holt es – wie YForm 6 – direkt von GitHub. YForm ist optional; ohne fehlen nur Formulare, Datenlisten und das Postfach.</p>' => '<p class="t-warn"><strong>In development:</strong> REDAXO 6 is being built in the 6.x branch of redaxo/core. The examples reflect the state of December 2026 – names and details may still change before the release.</p><p>fluid is an AddOn for REDAXO 6 and not on Packagist yet. Composer fetches it – like YForm 6 – directly from GitHub. YForm is optional; without it only forms, data lists and the inbox are missing.</p>',
    'fluid einbinden' => 'Add fluid',
    'Mit der Demo starten' => 'Start with the demo',
    'Alternativ auf der Website „Erste Schritte“ nutzen.' => 'Alternatively use “First steps” on the website.',
    'Ein eigener Block' => 'A block of your own',
    'Felder als Attribute wie bei jedem Modul des Cores, Ausgabe in output(). Formular im Backend, Bearbeiten auf der Website und Vorschau kommen von fluid.' => 'Fields as attributes like in any core module, output in output(). Backend form, editing on the website and preview come from fluid.',
    'Mit $b->edit() wird ein Feld direkt auf der Website bearbeitbar.' => 'With $b->edit() a field becomes editable directly on the website.',
    'Bearbeiten' => 'Editing',
    'Bearbeiten direkt auf der Website' => 'Editing directly on the website',
    'Ein Feldschema je Block – daraus entstehen Backend-Formular, Bearbeiten im Kontext, Live-Vorschau und Ausgabe.' => 'One field schema per block – it produces the backend form, in-context editing, live preview and output.',
    'Blöcke in Datensätzen' => 'Blocks in records',
    '<p>Auch Einträge aus YForm-Tabellen bekommen Blöcke – bearbeitet direkt in der Detailansicht, mit derselben Seitenleiste wie auf jeder Seite.</p>' => '<p>Entries of YForm tables get blocks, too – edited right in the detail view, with the same sidebar as on every page.</p>',
    'Formulare zum Zusammenklicken' => 'Forms by point and click',
    '<p>Felder, Schritte, Bestätigung: Formulare entstehen in der Seitenleiste und speichern über YForm.</p>' => '<p>Fields, steps, confirmation: forms come together in the sidebar and are saved via YForm.</p>',
    'Im Alltag' => 'Day to day',
    'Was die Redaktion kann' => 'What editors can do',
    'Text direkt ändern' => 'Change text directly',
    'Überschriften und Texte an Ort und Stelle – formatiert mit fett, kursiv, Marker, Farben, Listen und Links.' => 'Headings and texts in place – formatted with bold, italic, highlighter, colors, lists and links.',
    'Alle Felder in der Seitenleiste' => 'All fields in the sidebar',
    'Darstellung, Bilder aus dem Medienpool, Links über die Linkmap – mit Vorschau beim Tippen.' => 'Layout, images from the media pool, links via the linkmap – with a preview while typing.',
    'Blöcke in Spalten' => 'Blocks in columns',
    'Layout wählen, Blöcke in die Spalten stellen – auf dem Telefon automatisch untereinander.' => 'Choose a layout, put blocks into the columns – stacked automatically on the phone.',
    'Design mit Vorlagen' => 'Design with presets',
    'Farben, Schriften, Formen, Kopf und Fuß – live auf der Seite, mit Prüfung des Kontrasts.' => 'Colors, fonts, shapes, header and footer – live on the page, with a contrast check.',
    'Entwurf und Veröffentlichen' => 'Draft and publish',
    'Änderungen landen in der Arbeitsversion – „Veröffentlichen“ bringt sie auf die Website.' => 'Changes land in the work version – “Publish” puts them on the website.',
    'Online/Offline, verschieben, löschen' => 'Online/offline, move, delete',
    'Jeder Block hat seine Leiste – auch Blöcke in Spalten.' => 'Every block has its bar – blocks in columns, too.',
    'Im Vergleich' => 'Compared',
    'Was fluid anders macht als MForm, MBlock und blÖcks' => 'What fluid does differently from MForm, MBlock and blÖcks',
    '<p>Die bewährten AddOns lösen je eine Aufgabe im Backend: <strong>MForm</strong> baut Eingabeformulare für Module, <strong>MBlock</strong> macht Feldgruppen innerhalb eines Slices wiederholbar, <strong>blÖcks</strong> ergänzt die Slice-Liste um Verschieben, Kopieren und Online/Offline.</p><p><strong>fluid</strong> setzt eine Ebene tiefer an – beim Modul selbst:</p><ul><li><strong>Felder wie im Core:</strong> Ein Block ist ein Modul des Cores mit Feld-Attributen. Daraus entstehen das Formular im Backend, das Bearbeiten auf der Website, die Vorschau und die Werte der Ausgabe.</li><li><strong>Echte Slices:</strong> Jeder Block ist ein Slice – auch die Blöcke in Layout-Spalten. Modulrechte, Arbeitsversion, Historie, Online/Offline und das Backend gelten wie immer.</li><li><strong>Native Werte:</strong> Gespeichert wird wie bei jedem Modul des Cores in der JSON-Spalte data des Slices (je Feld unter seinem Schlüssel, dazu der Abschnitt). Keine eigenen Tabellen, nichts neben REDAXO vorbei.</li><li><strong>Wiederholgruppen mit Collection:</strong> dem Feld des Cores statt MBlock – Einträge hinzufügen, sortieren, entfernen, im Backend und in der Seitenleiste gleich.</li><li><strong>Medienpool und Linkmap:</strong> Die Auswahl öffnet Medienpool und Linkmap des Cores als Overlay; Links auf Artikel bleiben als redaxo://ID gültig, auch wenn der Artikel umzieht.</li><li><strong>Kit mit Design-System:</strong> Blöcke, Template und CSS gehören zusammen – mit Style-Editor und Vorlagen.</li></ul>' => '<p>The proven AddOns each solve one task in the backend: <strong>MForm</strong> builds input forms for modules, <strong>MBlock</strong> makes groups of fields within a slice repeatable, <strong>blÖcks</strong> adds moving, copying and online/offline to the slice list.</p><p><strong>fluid</strong> starts one level deeper – at the module itself:</p><ul><li><strong>Fields like in the core:</strong> A block is a core module with field attributes. They produce the backend form, editing on the website, the preview and the values for the output.</li><li><strong>Real slices:</strong> Every block is a slice – the blocks in layout columns, too. Module permissions, work version, history, online/offline and the backend apply as always.</li><li><strong>Native values:</strong> Stored like any core module in the JSON column data of the slice (each field under its key, plus the section). No tables of its own, nothing bypassing REDAXO.</li><li><strong>Repeating groups with Collection:</strong> the core field instead of MBlock – add, sort, remove entries, the same in the backend and in the sidebar.</li><li><strong>Media pool and linkmap:</strong> Selection opens the media pool and linkmap of the core as overlays; links to articles stay valid as redaxo://ID even when the article moves.</li><li><strong>Kit with design system:</strong> Blocks, template and CSS belong together – with style editor and presets.</li></ul>',
    'Ein Block = eine kleine Klasse' => 'One block = one small class',
    'Felder ins Kit, Ausgabe als View-Datei, fertig. Formular, Speichern und Bearbeiten auf der Website kommen von fluid.' => 'Fields into the kit, output as a view file, done. Form, saving and editing on the website come from fluid.',
    'Für die Redaktion' => 'For editors',
    'Sehen, was man ändert' => 'See what you change',
    'Kein Rätselraten mehr zwischen Formular und Ergebnis – bearbeitet wird dort, wo der Text steht.' => 'No more guessing between form and result – editing happens where the text is.',
    'Zur Startseite' => 'To the home page',
    'Suche' => 'Search',
    'Durchsucht alle veröffentlichten Seiten – auch mit Tippfehlern.' => 'Searches all published pages – typos included.',
    'Daten' => 'Data',
    'Daten und Formulare aus *YForm*' => 'Data and forms from *YForm*',
    'Zwei Blöcke verbinden fluid mit den Tabellen von YForm: eine Datenliste mit Detailansicht und ein Formular, das Einträge speichert. Felder und Prüfungen kommen aus dem Table Manager.' => 'Two blocks connect fluid with the tables of YForm: a data list with detail view and a form that saves entries. Fields and validation come from the table manager.',
    'Datenliste' => 'Data list',
    'Termine' => 'Events',
    'Beispieldaten aus der YForm-Tabelle rex_yf_termin – nur Einträge mit „Online“, nach Datum sortiert. Das Suchfeld nutzt den Suchfilter von YForm: Work* beginnt mit, !Workshop schließt aus.' => 'Sample data from the YForm table rex_yf_termin – only entries marked “Online”, sorted by date. The search box uses YForm’s search filter: Work* starts with, !Workshop excludes.',
    'Formular' => 'Form',
    'Schreiben Sie uns' => 'Write to us',
    'Das Formular ist eine Klasse im Projekt (#[AsForm]): Felder, Prüfungen und Aktionen – speichern, Mail, Bestätigung – legt YForm fest. Einträge landen in „Anfragen“.' => 'The form is a class in the project (#[AsForm]): fields, validation and actions – save, mail, confirmation – are defined by YForm. Entries end up in “Inquiries”.',
    'Ihre Angaben verwenden wir nur zur Beantwortung.' => 'We only use your details to answer you.',
    'Presse' => 'Press',
    'Projekte' => 'Projects',
    'Referenzen' => 'References',
    'Projekte, die *für sich sprechen*' => 'Projects that *speak for themselves*',
    'Jedes Projekt ist ein YForm-Eintrag – die Fallstudie darin besteht aus Blöcken und lässt sich direkt auf der Website gestalten.' => 'Every project is a YForm entry – the case study inside consists of blocks and can be designed directly on the website.',
    'Anmeldung' => 'Registration',
    'Formulare' => 'Forms',
    'Zum Workshop anmelden' => 'Register for the workshop',
    'Ein Formular, auf der Website zusammengestellt: drei Schritte, Prüfregeln und Datei-Upload von YForm, gespeichert in „Formular-Eingänge“, per E-Mail an das Team und mit Bestätigung an Sie.' => 'A form put together on the website: three steps, validation rules and file upload from YForm, saved in “Form submissions”, sent to the team by email and with a confirmation to you.',
    'Anmeldung von {name}' => 'Registration from {name}',
    'Ihre Anmeldung ist angekommen' => 'Your registration has arrived',
    'Hallo {name}, danke für Ihre Anmeldung zum Workshop „{workshop}“.' => 'Hello {name}, thank you for registering for the workshop “{workshop}”.',
    'Verbindlich anmelden' => 'Register now',
    'Danke! Ihre Anmeldung ist angekommen – die Bestätigung kommt per E-Mail.' => 'Thank you! Your registration has arrived – the confirmation is on its way by email.',
    'Kontakt' => 'Contact',
    'Beispiel – Ihre Angaben dienen nur der Anmeldung.' => 'Example – your details are only used for the registration.',
    'E-Mail' => 'Email',
    'Telefon' => 'Phone',
    'Für Rückfragen, optional' => 'For questions, optional',
    'Teilnahme' => 'Participation',
    'Interessen' => 'Interests',
    'Wunschtermin' => 'Preferred date',
    'Ab heute, höchstens ein Jahr im Voraus' => 'From today, at most one year ahead',
    'Unterlagen (optional)' => 'Documents (optional)',
    'PDF oder Bild, höchstens 2 MB – geht als Anhang an das Team' => 'PDF or image, up to 2 MB – sent to the team as an attachment',
    'Abschluss' => 'Finish',
    'Ihre Frage vorab' => 'Your question in advance',
    'Ich bin mit der Verarbeitung meiner Angaben zur Anmeldung einverstanden.' => 'I agree to the processing of my details for the registration.',
    'Neuigkeiten' => 'News',
    'Bearbeiten direkt auf der Website – mit Blöcken als echten Slices, Arbeitsversion und Rechten wie im Backend.' => 'Editing directly on the website – with blocks as real slices, work version and permissions as in the backend.',
    '<p>fluid bringt das Bearbeiten auf der Website nach REDAXO 6. Jeder Abschnitt ist ein Block mit Feldschema – und ein echter Slice.</p><h2>Was neu ist</h2><ul><li>Texte direkt auf der Seite ändern</li><li>Entwurf speichern, dann veröffentlichen</li><li>Seiten, Sprachen und Domains im Seitenbaum und unter „Website“</li></ul><p>Dieser Beitrag ist selbst ein Beispiel: eine normale Seite im Blog „Neuigkeiten“.</p>' => '<p>fluid brings editing on the website to REDAXO 6. Every section is a block with a field schema – and a real slice.</p><h2>What is new</h2><ul><li>Change texts directly on the page</li><li>Save a draft, then publish</li><li>Pages, languages and domains in the page tree and under “Website”</li></ul><p>This post is an example itself: a normal page in the “News” blog.</p>',
    'So funktioniert der Blog' => 'How the blog works',
    'Redaktion' => 'Editorial team',
    'Anleitung' => 'Guide',
    'Eine Menüseite wird zum Blog, ihre Seiten zu Beiträgen – mit Datum, Autor und Schlagworten.' => 'A menu page becomes a blog, its pages become posts – with date, author and tags.',
    '<h2>In drei Schritten</h2><ol><li>Bei einer Menüseite in den Seiteneinstellungen „Blog / News“ anhaken.</li><li>Dort den Block „Beiträge“ einfügen.</li><li>„+ Neuer Beitrag“ – Titel eingeben, schreiben, veröffentlichen.</li></ol><p>Datum, Autor und Schlagworte stehen in den Seiteneinstellungen des Beitrags. Teaserbild und Kurztext sind das Bild für soziale Netzwerke und die Beschreibung für Suchmaschinen.</p>' => '<h2>In three steps</h2><ol><li>On a menu page, tick “Blog / News” in the page settings.</li><li>Insert the block “Posts” there.</li><li>“+ New post” – enter a title, write, publish.</li></ol><p>Date, author and tags are in the page settings of the post. Teaser image and short text are the image for social networks and the description for search engines.</p>',
    'Rückblick: Sommerfest' => 'Review: summer party',
    'Veranstaltung' => 'Event',
    'Grill, Musik und viele Gäste – ein Beispielbeitrag mit Schlagwort „Veranstaltung“.' => 'Barbecue, music and lots of guests – a sample post with the tag “Event”.',
    '<p>Ein Beispielbeitrag, damit Übersicht, Schlagworte und „Älterer/Neuerer Beitrag“ etwas zu zeigen haben.</p>' => '<p>A sample post, so that the overview, tags and “Older/Newer post” have something to show.</p>',
    'Elemente' => 'Elements',
    'Elemente für jede Seite' => 'Elements for every page',
    'Jeder Abschnitt ist ein Element – ein REDAXO-Modul mit kleinen Extras von fluid, gespeichert als echter Slice. Eigene Elemente sind Modulklassen, gewöhnliche Module laufen mit.' => 'Every section is an element – a REDAXO module with a few extras from fluid, stored as a real slice. Your own elements are module classes, ordinary modules work alongside.',
    'Gebaut auf bewährter Technik' => 'Built on proven technology',
    'Auf einen Blick' => 'At a glance',
    'Was fluid mitbringt' => 'What fluid brings',
    'Bearbeiten im Kontext' => 'In-context editing',
    'Texte, Bilder und Design direkt auf der Seite ändern.' => 'Change texts, images and design right on the page.',
    'Mit Live-Vorschau, Arbeitsversion und Veröffentlichen.' => 'With live preview, work version and publishing.',
    'Design-Vorlagen' => 'Design presets',
    'Von der Kanzlei bis zum Startup.' => 'From law firm to startup.',
    'Layout mit Spalten' => 'Layout with columns',
    'Spalten-Blöcke sind echte Slices.' => 'Column blocks are real slices.',
    'Style-Editor live auf der Seite' => 'Live style editor on the page',
    'Farben, Schriften, Formen – mit Kontrastprüfung.' => 'Colors, fonts, shapes – with a contrast check.',
    'Bilder bearbeiten' => 'Editing images',
    'Zuschneiden, Drehen, Entzerren – das Original bleibt.' => 'Crop, rotate, straighten – the original stays.',
    'Composer-Pakete' => 'Composer packages',
    'fluid und image_editor als AddOns.' => 'fluid and image_editor as AddOns.',
    'Für wen' => 'For whom',
    'Ein System, drei Blickwinkel' => 'One system, three perspectives',
    '<p>Sehen, was man ändert: Text direkt auf der Seite, alle Felder in der Seitenleiste, Bilder aus dem Medienpool, Links über die Linkmap. Änderungen landen im Entwurf – erst „Veröffentlichen“ bringt sie live.</p>' => '<p>See what you change: text directly on the page, all fields in the sidebar, images from the media pool, links via the linkmap. Changes land in the draft – only “Publish” takes them live.</p>',
    'Entwicklung' => 'Development',
    '<p>Ein Block ist eine kleine Klasse: Felder ins Kit, Ausgabe als View-Datei. Formular, Speichern und Bearbeiten auf der Website kommen von fluid. Daten liegen nativ in der Spalte data des Slices – keine eigenen Tabellen.</p>' => '<p>A block is a small class: fields into the kit, output as a view file. Form, saving and editing on the website come from fluid. Data is stored natively in the data column of the slice – no tables of its own.</p>',
    'Agentur' => 'Agency',
    '<p>Kits mit Design-System und Vorlagen: ein Projekt schnell auf das Erscheinungsbild der Kundschaft bringen – und die Redaktion pflegt danach selbst.</p>' => '<p>Kits with design system and presets: bring a project to the client’s look quickly – and the editors maintain it themselves afterwards.</p>',
    'Drei Wege zu fluid' => 'Three ways to fluid',
    'Open Source unter MIT-Lizenz – Beispielwege, keine Preisliste.' => 'Open source under the MIT license – example paths, not a price list.',
    '0 €' => '€0',
    'MIT-Lizenz' => 'MIT license',
    'Lokal mit REDAXO 6 installieren und die Demo durchklicken.' => 'Install locally with REDAXO 6 and click through the demo.',
    'REDAXO 6
fluid:demo legt alles an
Keine Anmeldung nötig' => 'REDAXO 6
fluid:demo sets up everything
No sign-up needed',
    'Empfohlen' => 'Recommended',
    'Ideen, Fehlerberichte und Blöcke beisteuern.' => 'Contribute ideas, bug reports and blocks.',
    'Issues und Pull Requests
Eigene Kits und Blöcke
Übersetzungen' => 'Issues and pull requests
Own kits and blocks
Translations',
    'sobald stabil' => 'once stable',
    'In Projekten nutzen, wenn REDAXO 6 erscheint.' => 'Use in projects once REDAXO 6 is released.',
    'Composer-Paket
Arbeitsversion und Historie
Rechte wie gewohnt' => 'Composer package
Work version and history
Permissions as usual',
    'REDAXO im Frontend, einfach.' => 'REDAXO on the website, simply.',
    // Sample records (YForm)
    'Online-Demo: Bearbeiten auf der Website' => 'Online demo: editing on the website',
    'Eine Stunde fluid live: Texte direkt auf der Seite ändern, Blöcke einfügen, Design anpassen und veröffentlichen.

Beispieltermin – zeigt, wie eine YForm-Tabelle als Datenliste erscheint.' => 'One hour of fluid live: change texts right on the page, insert blocks, adjust the design and publish.

Sample event – shows how a YForm table appears as a data list.',
    'Workshop: Eigene Blöcke bauen' => 'Workshop: building your own blocks',
    'Ein Block ist eine Modulklasse: Felder als Attribute, Ausgabe in output(). Wir bauen gemeinsam einen Block mit Bild, Text und Wiederholgruppe.' => 'A block is a module class: fields as attributes, output in output(). Together we build a block with image, text and a repeater group.',
    'Sprechstunde: Von REDAXO 5 nach 6' => 'Office hour: from REDAXO 5 to 6',
    'Fragen zu Composer, Modulen als Klassen und console migrate – mitbringen, was im eigenen Projekt ansteht.' => 'Questions about Composer, modules as classes and console migrate – bring whatever is coming up in your own project.',
    'Entwurf: noch nicht veröffentlicht' => 'Draft: not published yet',
    'Dieser Eintrag ist offline und erscheint nicht in der Liste.' => 'This entry is offline and does not appear in the list.',
    'Stadtwerke Musterstadt: Portal in drei Sprachen' => 'Musterstadt public utility: a portal in three languages',
    'Ein Portal, drei Sprachen, eine Redaktion: Tarife, Störungsmeldungen und Neuigkeiten – gepflegt direkt auf der Website.' => 'One portal, three languages, one editorial team: tariffs, outage reports and news – maintained directly on the website.',
    'Ergebnis' => 'Result',
    'Ein Jahr danach' => 'One year later',
    'Sprachen' => 'Languages',
    'Deutsch, Englisch, Türkisch' => 'German, English, Turkish',
    'Pflegeaufwand' => 'Maintenance effort',
    'Texte direkt auf der Seite statt im Backend' => 'Texts directly on the page instead of in the backend',
    'Redakteure' => 'Editors',
    'mit eigenen Rechten je Bereich' => 'with their own permissions per section',
    'Die Aufgabe' => 'The task',
    '<p>Die alte Website war über Jahre gewachsen: drei Systeme, doppelte Inhalte, lange Wege für jede Änderung. Ziel war <strong>eine</strong> Website, die das Team selbst pflegt – ohne Schulung, ohne Agentur für jeden Tippfehler.</p><h3>Der Ansatz</h3><ul><li>REDAXO 6 mit fluid: Bearbeiten direkt auf der Seite</li><li>Tarife und Meldungen als YForm-Tabellen</li><li>Mehrsprachig mit „Inhalt übernehmen“</li></ul>' => '<p>The old website had grown over the years: three systems, duplicate content, long paths for every change. The goal was <strong>one</strong> website the team maintains itself – without training, without an agency for every typo.</p><h3>The approach</h3><ul><li>REDAXO 6 with fluid: editing directly on the page</li><li>Tariffs and reports as YForm tables</li><li>Multilingual with “Copy content”</li></ul>',
    'Wir ändern heute Texte in Minuten – genau dort, wo Besucher sie lesen.' => 'Today we change texts in minutes – exactly where visitors read them.',
    'Online-Redaktion' => 'Online editorial team',
    'Störungen in Echtzeit' => 'Outages in real time',
    '<p>Meldungen kommen aus einer YForm-Tabelle und erscheinen sofort auf der Startseite – mit eigener Adresse je Meldung.</p>' => '<p>Reports come from a YForm table and appear on the home page right away – with an address of their own for each report.</p>',
    'Kulturverein: Programm, Anmeldung, Archiv' => 'Cultural association: program, registration, archive',
    'Veranstaltungen als Datenliste, Anmeldung mit mehrstufigem Formular und ein Archiv, das von selbst wächst.' => 'Events as a data list, registration with a multi-step form and an archive that grows by itself.',
    'Was der Verein nutzt' => 'What the association uses',
    'Programm' => 'Program',
    'Termine aus YForm, nach Datum sortiert, mit Blättern.' => 'Events from YForm, sorted by date, with paging.',
    'Formular in drei Schritten, mit Bestätigung.' => 'Form in three steps, with confirmation.',
    'Archiv' => 'Archive',
    'Vergangene Termine wandern automatisch ins Archiv.' => 'Past events move to the archive automatically.',
    'Häufige Fragen' => 'Frequently asked questions',
    'Wer pflegt die Termine?' => 'Who maintains the events?',
    '<p>Der Vorstand – über die YForm-Maske oder direkt auf der Website.</p>' => '<p>The board – via the YForm form or directly on the website.</p>',
    'Brauchen Mitglieder ein Konto?' => 'Do members need an account?',
    '<p>Nein. Die Anmeldung geht ohne Konto, die Daten landen im Postfach.</p>' => '<p>No. Registration works without an account, the data ends up in the inbox.</p>',
    'Praxis Dr. Beispiel: ruhig, klar, barrierearm' => 'Dr. Example’s practice: calm, clear, accessible',
    'Eine Praxis-Website mit großer Schrift, hohem Kontrast und Öffnungszeiten, die sich selbst aktualisieren.' => 'A practice website with large type, high contrast and opening hours that update themselves.',
    'Entwurf: noch nicht freigegeben' => 'Draft: not approved yet',
    'Offline – erscheint nicht.' => 'Offline – does not appear.',
    'REDAXO 6: Module und Templates als Klassen' => 'REDAXO 6: modules and templates as classes',
    'Im Branch 6.x sind Module und Templates PHP-Klassen mit Attribut – auffindbar per ClassDiscovery.' => 'In the 6.x branch, modules and templates are PHP classes with an attribute – found via ClassDiscovery.',
    'Beispielmeldung aus der YForm-Tabelle rex_yf_news.

Die Datenliste zeigt sie nach Datum sortiert, mit eigener Adresse je Meldung.' => 'Sample report from the YForm table rex_yf_news.

The data list shows them sorted by date, with an address of their own for each report.',
    'YForm 6: Tabellen und Formulare im Projekt' => 'YForm 6: tables and forms in the project',
    'Tabellen und Formulare sind Klassen im Projekt (#[AsTable], #[AsForm]); console migrate legt die Tabellen an.' => 'Tables and forms are classes in the project (#[AsTable], #[AsForm]); console migrate creates the tables.',
    'Beispielmeldung – Felder, Prüfungen und Aktionen legt die Klasse fest.' => 'Sample report – the class defines fields, validation and actions.',
    'fluid: Bearbeiten auf der Website' => 'fluid: editing on the website',
    'Blöcke als echte Slices, Arbeitsversion, Rechte wie im Backend – direkt auf der Seite.' => 'Blocks as real slices, work version, permissions as in the backend – right on the page.',
    'Beispielmeldung mit Bild.' => 'Sample report with image.',
    'Medien: Video-Vorschaubilder und Untertitel' => 'Media: video thumbnails and subtitles',
    'Standbild per ffmpeg über den Media Manager, Untertitel aus dem Medienpool.' => 'Still frame via ffmpeg through the media manager, subtitles from the media pool.',
    'Beispielmeldung.' => 'Sample report.',
    // navigation_array for REDAXO 6
    '<p class="t-warn"><strong>In Entwicklung:</strong> REDAXO 6 entsteht im Branch 6.x von redaxo/core. Die Beispiele entsprechen dem Stand vom Dezember 2026 – Namen und Details können sich bis zur Veröffentlichung noch ändern.</p><p>Das AddOn <a href="https://github.com/KLXM/navigation_array">navigation_array</a> gibt es jetzt auch für REDAXO 6 – mit derselben API wie in REDAXO 5: <code>BuildArray</code> liefert die Struktur als Array (catId, catName, url, active, current, children …) und lässt die Ausgabe ganz bei dir. Offline-Kategorien und solche ohne Recht fehlen. fluid baut sein Menü selbst damit.</p>' => '<p class="t-warn"><strong>In development:</strong> REDAXO 6 is being built in the 6.x branch of redaxo/core. The examples reflect the state of December 2026 – names and details may still change before the release.</p><p>The AddOn <a href="https://github.com/KLXM/navigation_array">navigation_array</a> is now available for REDAXO 6, too – with the same API as in REDAXO 5: <code>BuildArray</code> returns the structure as an array (catId, catName, url, active, current, children …) and leaves the output entirely to you. Offline categories and those without permission are left out. fluid builds its own menu with it.</p>',
    'Menüs, Seitennavigation, Brotkrumen und strukturierte Daten – mit nav, dem Nachfolger von navigation_array.' => 'Menus, side navigation, breadcrumbs and structured data – with nav, the successor of navigation_array.',
    'Menü, Brotkrumen und strukturierte Daten – mit nav.' => 'Menu, breadcrumbs and structured data – with nav.',
    'nav installieren' => 'Install nav',
    'Weitere Methoden: setStart(), setIgnore(), setCategoryFilterCallback(), setCustomDataCallback(), setIncludeArticles(), walk(), getCategory(), toJson().' => 'More methods: setStart(), setIgnore(), setCategoryFilterCallback(), setCustomDataCallback(), setIncludeArticles(), walk(), getCategory(), toJson().',
    '<p class="t-warn"><strong>In Entwicklung:</strong> REDAXO 6 entsteht im Branch 6.x von redaxo/core. Die Beispiele entsprechen dem Stand vom Dezember 2026 – Namen und Details können sich bis zur Veröffentlichung noch ändern.</p><p>Das AddOn <a href="https://github.com/KLXM/nav">nav</a> ist der Nachfolger von navigation_array für REDAXO 6: <code>Nav</code> liefert die Struktur als typisierte Einträge (<code>NavItem</code>: label, url, active, current, children …) und Werkzeuge, sie aufzulösen – <code>walk()</code>, <code>flatten()</code>, <code>branch()</code>, <code>siblings()</code>, Brotkrumen. Die Ausgabe ist dein Code. Offline-Kategorien, solche ohne Recht und – mit yrewrite – die anderen Domains fehlen; Datensätze mit Detailseite können als Einträge unter ihrer Übersicht stehen. fluid baut sein Menü selbst damit.</p>' => '<p class="t-warn"><strong>In development:</strong> REDAXO 6 is being built in the 6.x branch of redaxo/core. The examples reflect the state of December 2026 – names and details may still change before the release.</p><p>The AddOn <a href="https://github.com/KLXM/nav">nav</a> is the successor of navigation_array for REDAXO 6: <code>Nav</code> returns the structure as typed items (<code>NavItem</code>: label, url, active, current, children …) and tools to resolve it – <code>walk()</code>, <code>flatten()</code>, <code>branch()</code>, <code>siblings()</code>, breadcrumbs. The output is your code. Offline categories, those without permission and – with yrewrite – the other domains are left out; records with a detail page can appear as items below their overview. fluid builds its own menu with it.</p>',
    'Optionen: start, depth, activeOnly, ignoreOffline, exclude, filter, data, articles, languageId, hidden. Werkzeuge: items(), walk(), flatten(), find(), branch(), siblings(), prev(), next(), breadcrumb(), jsonLd(), toArray(); einfache Ausgaben NavMenu und NavBreadcrumb.' => 'Options: start, depth, activeOnly, ignoreOffline, exclude, filter, data, articles, languageId, hidden. Tools: items(), walk(), flatten(), find(), branch(), siblings(), prev(), next(), breadcrumb(), jsonLd(), toArray(); simple outputs NavMenu and NavBreadcrumb.',
    // Custom kit
    'Eigenes Kit' => 'Custom kit',
    'Was ein Kit ist und wie man eins baut – vererbt von fluid, mit eigenen Views und eigenem CSS.' => 'What a kit is and how to build one – inherited from fluid, with its own views and CSS.',
    'Ein eigenes Kit bauen' => 'Building your own kit',
    'Was ein Kit ist, wann man eins braucht – und wie es Schritt für Schritt entsteht.' => 'What a kit is, when you need one – and how it comes together step by step.',
    'Was ist ein Kit?' => 'What is a kit?',
    '<p class="t-warn"><strong>In Entwicklung:</strong> REDAXO 6 entsteht im Branch 6.x von redaxo/core. Die Beispiele entsprechen dem Stand vom Dezember 2026 – Namen und Details können sich bis zur Veröffentlichung noch ändern.</p><p>Ein <strong>Kit</strong> bestimmt, wie die ganze Website aussieht: den Seitenrahmen mit Kopf, Menü und Fuß, das CSS, die Ausgabe jedes Blocks (Views) und die Möglichkeiten der Design-Leiste. Es legt auch fest, welche Darstellungen und Hintergründe ein Block anbietet.</p><p>Die <strong>Inhalte</strong> gehören zu keinem Kit. Ein Block „Handlungsaufruf“ bleibt ein Slice mit denselben Feldern – das Kit entscheidet nur, wie er aussieht. Darum lässt sich das Kit unter <em>Website → Kit</em> wechseln, ohne eine Seite anzufassen.</p><p>Jedes Kit <strong>erbt</strong> von einem anderen (Standard: <code>fluid</code>) und bringt nur mit, was es ändert. Alle Blöcke sind also immer da, und Updates von fluid kommen beim eigenen Kit mit an. Das mitgelieferte Kit „NativeCSS“ ist so gebaut: eigener Seitenrahmen und eigene Views für einige Blöcke, alles andere von <code>fluid</code>.</p>' => '<p class="t-warn"><strong>In development:</strong> REDAXO 6 is being built in the 6.x branch of redaxo/core. The examples reflect the state of December 2026 – names and details may still change before the release.</p><p>A <strong>kit</strong> defines how the whole website looks: the page frame with header, menu and footer, the CSS, the output of every block (views) and what the design bar offers. It also defines which layouts and backgrounds a block provides.</p><p>The <strong>content</strong> belongs to no kit. A “Call to action” block stays a slice with the same fields – the kit only decides how it looks. That is why the kit can be switched under <em>Website → Kit</em> without touching a single page.</p><p>Every kit <strong>inherits</strong> from another one (default: <code>fluid</code>) and brings only what it changes. So all blocks are always there, and updates of fluid reach your own kit, too. The bundled kit “NativeCSS” is built this way: its own page frame and its own views for some blocks, everything else from <code>fluid</code>.</p>',
    'Abwägen' => 'Weighing up',
    'Braucht es ein Kit?' => 'Do you need a kit?',
    'Drei Wege, die Website zu gestalten – vom einfachsten zum gründlichsten.' => 'Three ways to shape the website – from the simplest to the most thorough.',
    'Design-Leiste' => 'Design bar',
    'Farben, Schriften, Formen, Kopf und Fuß – direkt auf der Seite, ohne Code. Reicht für die meisten Websites.' => 'Colors, fonts, shapes, header and footer – right on the page, without code. Enough for most websites.',
    'Eigener Block' => 'Custom block',
    'Ein neuer Inhaltstyp mit eigenen Feldern – im Projekt, ohne das Kit zu ändern.' => 'A new content type with its own fields – in the project, without changing the kit.',
    'So geht es' => 'How it works',
    'Anderes Markup und CSS für die ganze Website, eigene Darstellungen und Hintergründe – vererbt von fluid.' => 'Different markup and CSS for the whole website, own layouts and backgrounds – inherited from fluid.',
    '1. Kit anlegen' => '1. Create the kit',
    'Der Befehl legt das Kit im Projekt an. Mit --view kopiert er Views des Eltern-Kits zum Anpassen, mit --template den Seitenrahmen.' => 'The command creates the kit in the project. With --view it copies views of the parent kit for you to adapt, with --template the page frame.',
    '2. Die Kit-Klasse' => '2. The kit class',
    'Das Attribut #[AsFluidKit] meldet das Kit an – Schlüssel, Name und Eltern-Kit. Die Klasse selbst bleibt leer.' => 'The attribute #[AsFluidKit] registers the kit – key, name and parent kit. The class itself stays empty.',
    '3. Die Definition: nur, was anders ist' => '3. The definition: only what differs',
    '$parent ist die Definition des Eltern-Kits. backgrounds und assets werden je Schlüssel ergänzt, css wird angehängt; blocks legt sich über die Blockklassen (Darstellungen kommen hinzu). Alles andere wird ersetzt.' => '$parent is the definition of the parent kit. backgrounds and assets are extended per key, css is appended; blocks is laid over the block classes (layouts are added). Everything else is replaced.',
    '4. Eigenes CSS' => '4. Own CSS',
    'Geladen nach dem CSS von fluid. Die Variablen der Design-Leiste (--f-…) gelten weiter – darauf aufbauen statt Farben fest einzutragen.' => 'Loaded after the CSS of fluid. The variables of the design bar (--f-…) still apply – build on them instead of hard-coding colors.',
    '5. Eine View ersetzen' => '5. Replacing a view',
    'Eine Datei views/{typ}.php ersetzt die Ausgabe dieses Blocks. $b ist der Block, $d seine Daten – wie beim eigenen Block.' => 'A file views/{type}.php replaces the output of that block. $b is the block, $d its data – as with a custom block.',
    'Der Handlungsaufruf im Kit „Nature“' => 'The call to action in the “Nature” kit',
    '<p>Hintergrund „Sand“ und Darstellung „Mit Blatt“ stehen jetzt in der Seitenleiste zur Auswahl. Alle anderen Blöcke, die Design-Leiste und der Seitenrahmen kommen unverändert von fluid.</p>' => '<p>The background “Sand” and the layout “With leaf” can now be chosen in the sidebar. All other blocks, the design bar and the page frame come unchanged from fluid.</p>',
    'Ausgewählt unter Website → Kit
Inhalte bleiben beim Wechsel
Design-Werte speichert jedes Kit für sich' => 'Chosen under Website → Kit
Content stays when switching
Every kit keeps its own design values',
    'Was ein Kit ersetzen kann' => 'What a kit can replace',
    '<ul><li><strong><code>views/{typ}.php</code></strong> – die Ausgabe eines Blocktyps</li><li><strong><code>template.view.php</code></strong> – der Seitenrahmen mit Kopf, Menü und Fuß</li><li><strong><code>assets/…</code></strong> – einzelne Dateien, z. B. <code>assets/css/b-cards.css</code> statt der von fluid</li><li><strong><code>functions.php</code></strong> – zusätzliche Hilfsfunktionen für Views</li><li><strong><code>kit.php</code></strong> – die Definition: Hintergründe, Design-Leiste, zusätzliche Darstellungen der Blöcke (ihre Felder stehen in den Blockklassen)</li></ul><p><strong>Design-Werte</strong> speichert jedes Kit für sich; solange ein neues Kit keine eigenen hat, übernimmt es die des Eltern-Kits. <strong>Assets</strong> veröffentlicht fluid bei <code>console migrate</code> – auf dem Server also den Kit-Ordner mit ausliefern und <code>migrate</code> ausführen. Ein Kit je Domain wählt der Extension Point <code>FLUID_KIT</code>.</p>' => '<ul><li><strong><code>views/{type}.php</code></strong> – the output of a block type</li><li><strong><code>template.view.php</code></strong> – the page frame with header, menu and footer</li><li><strong><code>assets/…</code></strong> – single files, e.g. <code>assets/css/b-cards.css</code> instead of the one from fluid</li><li><strong><code>functions.php</code></strong> – additional helper functions for views</li><li><strong><code>kit.php</code></strong> – the definition: backgrounds, design bar, additional layouts of blocks (their fields live in the block classes)</li></ul><p><strong>Design values</strong> are stored per kit; as long as a new kit has none of its own, it takes those of its parent kit. fluid publishes <strong>assets</strong> on <code>console migrate</code> – so on the server, deploy the kit folder and run <code>migrate</code>. The extension point <code>FLUID_KIT</code> chooses a kit per domain.</p>',
    'Als Composer-Paket für mehrere Projekte' => 'As a Composer package for several projects',
    'Ein Kit für mehrere Projekte ist ein AddOn: REDAXO sucht Klassen mit #[AsFluidKit] nur im Projekt und in aktiven AddOns. Die Dateien des Kits liegen neben der Kit-Klasse in src/.' => 'A kit for several projects is an AddOn: REDAXO looks for classes with #[AsFluidKit] only in the project and in active AddOns. The files of the kit sit next to the kit class in src/.',
    'Nach composer require und console migrate steht das Kit in der Auswahl.' => 'After composer require and console migrate the kit is available for selection.',
    'filterable() zeigt ein Feld in der Suche neben der Liste im Backend – ohne filterable() gibt es dort keine Suche.' => 'filterable() shows a field in the search next to the list in the backend – without filterable() there is no search there.',
    // Overview fluid, tile technology
    'AddOn für REDAXO 6' => 'AddOn for REDAXO 6',
    'fluid: Bearbeiten direkt auf der Website' => 'fluid: editing directly on the website',
    'Was die Redaktion damit kann, welche Blöcke es gibt – und wie Entwickler eigene Blöcke und Kits bauen.' => 'What editors can do with it, which blocks there are – and how developers build their own blocks and kits.',
    'Texte, Bilder, Blöcke und Design direkt auf der Seite – mit Entwurf und Veröffentlichen.' => 'Texts, images, blocks and design right on the page – with draft and publishing.',
    'Weitere Elemente des Kits: Logos, Bento, Reiter, Preise und mehr.' => 'More elements of the kit: logos, bento, tabs, pricing and more.',
    'Das Fundament: Namespaces, Module und Templates als Klassen, Extension Points als Klassen, View-Komponenten, AddOns mit Composer.' => 'The foundation: namespaces, modules and templates as classes, extension points as classes, view components, AddOns with Composer.',
    // URLs (routing)
    'Adressen' => 'Addresses',
    'Schöne Adressen – für Seiten und Daten' => 'Clean addresses – for pages and data',
    '<p class="t-warn"><strong>In Entwicklung:</strong> REDAXO 6 entsteht im Branch 6.x von redaxo/core. Die Beispiele entsprechen dem Stand vom Dezember 2026 – Namen und Details können sich bis zur Veröffentlichung noch ändern.</p><h3>Feste Adressen</h3><p>Jede Seite bekommt je Sprache einen Slug aus ihrem Namen – beim Anlegen, nicht bei jedem Umbenennen. Die Adresse ist der Weg durch die Elternseiten, etwa <code>/leistungen/beratung</code>. Ändern lässt sie sich in den Seiteneinstellungen; die alte leitet danach von selbst weiter.</p><h3>Eine Adresse je Seite</h3><p>Andere Schreibweisen – Großbuchstaben, Schrägstrich am Ende, eine andere Endung, <code>/EN/</code> statt <code>/en/</code>, alte Links mit <code>?article_id=</code> – leiten per 301 auf die eine richtige Adresse. Suchmaschinen sehen nie zwei Fassungen derselben Seite.</p><h3>Endung nach Wahl</h3><p>Ohne Endung, mit Schrägstrich, mit <code>.html</code>, gemischt (Menüpunkte mit <code>/</code>, Seiten mit <code>.html</code>) oder eine eigene – auf der Website unter „Website → Adressen“, mit Beispielen echter Seiten. Bisherige Schreibweisen leiten danach per 301 um.</p><h3>Adressen gestalten</h3><p>In den Seiteneinstellungen: „Eigene Adresse“ ganz ohne übergeordnete Seiten, auch mit Schrägstrich wie <code>angebot/sommer</code>. Für Menüpunkte „In den Adressen der Unterseiten ausblenden“ – aus <code>/leistungen/beratung</code> wird <code>/beratung</code>, in allen Sprachen. Umlaute und Akzente werden umschrieben: <code>Café Müller</code> wird <code>cafe-mueller</code>.</p><h3>Kurzlinks</h3><p>Für Plakate, Flyer und soziale Medien: eine Wunschadresse wie <code>/sommerfest</code> oder ein kurzer Code ohne verwechselbare Zeichen. Kurzlinks zählen Klicks, können ablaufen und führen auch zu anderen Websites. Angelegt werden sie auf der Website – ohne Backend.</p><h3>Sprachen und Domains</h3><p>Weitere Sprachen haben ein Präfix (<code>/en/…</code>). Weitere Domains leiten auf die Hauptadresse, Landing-Domains zeigen eine einzelne Seite unter eigener Adresse.</p><h3>Alles aus einer Hand</h3><p>Aus denselben Adressen entstehen <code>sitemap.xml</code> mit Sprachfassungen und Bildern, <code>robots.txt</code>, Canonical, hreflang, Open Graph und schema.org – für Seiten und für Einträge.</p><h3>Mehr als Seiten</h3><p>News, Termine oder Produkte bekommen eine eigene Adresse unter ihrer Seite – aus einer Tabelle nur mit Attributen, oder aus einer eigenen Quelle. Der Rewriter speichert die Adressen, hält sie eindeutig und leitet nach einer Änderung weiter.</p><h3>Im Code oder auf der Website</h3><p>Wie REDAXO 6 selbst: Einstellungen in <code>Project::configure()</code>, Quellen und Endpunkte als Attribute, Erweiterungen über Extension Points – etwa für Kurzlinks und Weiterleitungen. Was die Redaktion braucht, stellt sie auf der Website ein; legt das Projekt etwas im Code fest, gilt der Code. Ein Backend braucht es dafür nicht.</p>' => '<p class="t-warn"><strong>In development:</strong> REDAXO 6 is being built in the 6.x branch of redaxo/core. The examples reflect the state of December 2026 – names and details may still change before the release.</p><h3>Fixed addresses</h3><p>Every page gets a slug per language from its name – when it is created, not on every rename. The address is the path through the parent pages, such as <code>/services/consulting</code>. It can be changed in the page settings; the old one then redirects by itself.</p><h3>One address per page</h3><p>Other spellings – capital letters, a trailing slash, another ending, <code>/EN/</code> instead of <code>/en/</code>, old links with <code>?article_id=</code> – redirect with 301 to the one correct address. Search engines never see two versions of the same page.</p><h3>The ending of your choice</h3><p>No ending, a trailing slash, <code>.html</code>, mixed (menu items with <code>/</code>, pages with <code>.html</code>) or your own – on the website under “Website → Adressen”, with examples from real pages. Previous spellings then redirect with 301.</p><h3>Shaping addresses</h3><p>In the page settings: “Eigene Adresse” without any parent pages, also with a slash such as <code>offer/summer</code>. For menu items “In den Adressen der Unterseiten ausblenden” – <code>/services/consulting</code> becomes <code>/consulting</code>, in all languages. Umlauts and accents are transliterated: <code>Café Müller</code> becomes <code>cafe-mueller</code>.</p><h3>Short links</h3><p>For posters, flyers and social media: a desired address such as <code>/summer</code> or a short code without look-alike characters. Short links count clicks, can expire and also lead to other websites. They are created on the website – no backend needed.</p><h3>Languages and domains</h3><p>Further languages have a prefix (<code>/en/…</code>). Further domains redirect to the main address, landing domains show a single page under an address of its own.</p><h3>All from one source</h3><p>The same addresses produce <code>sitemap.xml</code> with language versions and images, <code>robots.txt</code>, canonical, hreflang, Open Graph and schema.org – for pages and for entries.</p><h3>More than pages</h3><p>News, events or products get an address of their own below their page – from a table with attributes only, or from a source of your own. The rewriter stores the addresses, keeps them unique and redirects after a change.</p><h3>In code or on the website</h3><p>Like REDAXO 6 itself: settings in <code>Project::configure()</code>, sources and endpoints as attributes, extensions via extension points – for example for short links and redirects. What editors need, they set on the website; if the project sets something in code, the code wins. No backend is needed for it.</p>',
    'Adressformat und Seitenkopf einstellen' => 'Setting the address format and page head',
    'Startseiten (/ und /en/) haben nie eine Endung.' => 'Start pages (/ and /en/) never have an ending.',
    'Einträge einer Tabelle als Adressen' => 'Entries of a table as addresses',
    'Nur Attribute: Tabelle, Seite und Spalten. Die Klasse bleibt leer – REDAXO findet sie selbst.' => 'Attributes only: table, page and columns. The class stays empty – REDAXO finds it by itself.',
    'Titel, Beschreibung, Bild und Adresse eines Eintrags lassen sich auf der Website in den Seiteneinstellungen der Detailseite bearbeiten.' => 'Title, description, image and address of an entry can be edited on the website in the page settings of the detail page.',
    'Adresse erzeugen und neu berechnen' => 'Creating and rebuilding addresses',
    'Gleiche Titel werden durchnummeriert, Einträge weichen Seiten aus (-2, -3 …).' => 'Equal titles are numbered, entries make way for pages (-2, -3 …).',
    'Eine eigene Quelle' => 'A source of your own',
    'Für alles, was keine einfache Tabelle ist: entries() liefert die Einträge, meta() die Angaben für den Seitenkopf.' => 'For anything that is not a simple table: entries() returns the entries, meta() the details for the page head.',
    'Ein Slug darf „/“ enthalten – jeder Teil wird wie ein Seitenname bereinigt.' => 'A slug may contain “/” – every part is cleaned up like a page name.',
    'Eigene Adressen und Tags im Seitenkopf' => 'Own addresses and tags in the page head',
    'Von X/Twitter kommt nur twitter:card – Titel, Text und Bild liest X aus Open Graph.' => 'From X/Twitter only twitter:card is used – X reads title, text and image from Open Graph.',
    // Switching from REDAXO 5
    'Umstieg von REDAXO 5' => 'Moving from REDAXO 5',
    'Umstieg von REDAXO 5: vergleichen und planen' => 'Moving from REDAXO 5: compare and plan',
    'Was in REDAXO 6 anders ist – und wie ein Projekt Schritt für Schritt hinüberkommt.' => 'What is different in REDAXO 6 – and how a project moves across step by step.',
    '<p class="t-warn"><strong>In Entwicklung:</strong> REDAXO 6 entsteht im Branch 6.x von redaxo/core. Die Beispiele entsprechen dem Stand vom Dezember 2026 – Namen und Details können sich bis zur Veröffentlichung noch ändern.</p><p>REDAXO 6 ist kein Update, das man im Backend einspielt. Der Core ist neu gebaut: Module und Templates werden Klassen, AddOns kommen per Composer, die Datenbank beschreibt der Code. Ein fertiges Werkzeug für den Umstieg von 5.x gibt es noch nicht – plane ihn deshalb wie einen Umzug in ein neues Projekt.</p><p>Die gute Nachricht: Inhalte, Medien und YForm-Daten ziehen mit. Neu geschrieben wird vor allem Code – und der wird dabei meist kürzer.</p>' => '<p class="t-warn"><strong>In development:</strong> REDAXO 6 is being built in the 6.x branch of redaxo/core. The examples reflect the state of December 2026 – names and details may still change before the release.</p><p>REDAXO 6 is not an update you install in the backend. The core has been rebuilt: modules and templates become classes, AddOns come via Composer, the code describes the database. There is no ready-made tool for moving from 5.x yet – so plan it like a move into a new project.</p><p>The good news: content, media and YForm data come along. What gets rewritten is mainly code – and it usually gets shorter on the way.</p>',
    'Gegenüberstellung' => 'Comparison',
    'REDAXO 5 und REDAXO 6' => 'REDAXO 5 and REDAXO 6',
    'Die wichtigsten Unterschiede auf einen Blick.' => 'The key differences at a glance.',
    'Stand: Branch 6.x von redaxo/core, Dezember 2026.' => 'As of: branch 6.x of redaxo/core, December 2026.',
    'Planen' => 'Plan',
    'So planst du den Umstieg' => 'How to plan the move',
    'Die REDAXO-5-Website bleibt online, bis die neue fertig ist.' => 'The REDAXO 5 website stays online until the new one is ready.',
    'Aufwand' => 'Effort',
    'Was leicht geht – und was Arbeit macht' => 'What is easy – and what takes work',
    'AddOn fehlt?' => 'AddOn missing?',
    'Erst prüfen, ob YForm oder fluid es schon können' => 'First check whether YForm or fluid already do it',
    'Viele AddOns aus REDAXO 5 lösen Aufgaben, die in REDAXO 6 mit YForm oder fluid erledigt sind.' => 'Many REDAXO 5 AddOns solve tasks that YForm or fluid already cover in REDAXO 6.',
    'Mehr' => 'More',
    'Tipps aus der Praxis' => 'Tips from practice',
    '<ul><li><strong>Klein anfangen:</strong> erst ein überschaubares Projekt umziehen, dabei eine eigene Vorlage für Module und Templates entwickeln.</li><li><strong>Nicht 1:1 übertragen:</strong> Module, die kaum genutzt werden, nicht neu bauen. Was mehrere Module ähnlich machen, wird ein Block mit Darstellungen.</li><li><strong>Inhalte einfrieren:</strong> für die Übernahme einen Stichtag festlegen; Änderungen danach direkt in der neuen Website pflegen.</li><li><strong>Adressen sichern:</strong> eine Liste aller alten Adressen (Sitemap) mitnehmen und jede auf die neue Adresse weiterleiten.</li><li><strong>Code ins Git:</strong> Module, Templates, YForm-Tabellen und Meta-Infos liegen jetzt als Dateien im Projekt – versioniert und mit dem Deploy ausgerollt.</li><li><strong>Deploy üben:</strong> composer install, console migrate und cache:clear gehören in jeden Ablauf, der eine neue Fassung live stellt.</li></ul>' => '<ul><li><strong>Start small:</strong> move a manageable project first and develop your own pattern for modules and templates along the way.</li><li><strong>Don’t port 1:1:</strong> do not rebuild modules that are hardly used. What several modules do in a similar way becomes one block with variants.</li><li><strong>Freeze content:</strong> set a cut-off date for the transfer; changes after that go straight into the new website.</li><li><strong>Keep addresses:</strong> take a list of all old addresses (sitemap) along and redirect each one to its new address.</li><li><strong>Code in Git:</strong> modules, templates, YForm tables and meta info now live as files in the project – versioned and rolled out with the deploy.</li><li><strong>Practise the deploy:</strong> composer install, console migrate and cache:clear belong in every process that puts a new release live.</li></ul>',
    'Gegenüberstellung und Fahrplan: was anders ist, was leicht geht – und wann YForm oder fluid ein AddOn ersetzen.' => 'Comparison and roadmap: what is different, what is easy – and when YForm or fluid replace an AddOn.',
    'Installation' => 'Installation',
    'ZIP hochladen, Setup im Browser
composer create-project, console setup' => 'Upload ZIP, setup in the browser
composer create-project, console setup',
    'Konfiguration' => 'Configuration',
    'config.yml im Datenordner
.env: Datenbank, Modus, Mailer' => 'config.yml in the data folder
.env: database, mode, mailer',
    'Betrieb' => 'Operation',
    'Debug-Modus und Live-Modus in der config.yml
Modi dev, live und hardened über REX_MODE in der .env' => 'Debug mode and live mode in config.yml
Modes dev, live and hardened via REX_MODE in .env',
    'AddOns' => 'AddOns',
    'Installer: laden, installieren, aktivieren
Composer-Paket = installiert und aktiv' => 'Installer: download, install, activate
Composer package = installed and active',
    'Updates' => 'Updates',
    'Im Backend über den Installer
composer update und console migrate' => 'In the backend via the installer
composer update and console migrate',
    'Datenbank' => 'Database',
    'install.php und update.php je AddOn
install() beschreibt Tabellen, Migrationen für Einmaliges' => 'install.php and update.php per AddOn
install() describes tables, migrations for one-off steps',
    'Module' => 'Modules',
    'PHP-Code in der Datenbank, REX_VALUE
Klasse mit #[AsModule], Felder als Attribute' => 'PHP code in the database, REX_VALUE
Class with #[AsModule], fields as attributes',
    'Templates' => 'Templates',
    'Code in der Datenbank
Klasse mit #[AsTemplate] und Inhaltsbereichen' => 'Code in the database
Class with #[AsTemplate] and content sections',
    'Slice-Daten' => 'Slice data',
    'value1–20, media, link
eine Spalte data je Slice' => 'value1–20, media, link
one data column per slice',
    'eine Artikelzeile je Sprache
Artikel plus Übersetzung je Sprache' => 'one article row per language
article plus translation per language',
    'Meta-Infos' => 'Meta info',
    'Felder im Backend anlegen
Klassen mit #[AsMetaSchema]' => 'Fields created in the backend
Classes with #[AsMetaSchema]',
    'Media Manager' => 'Media manager',
    'Typen und Effekte im Backend
Typen als Klassen mit #[AsMediaType]' => 'Types and effects in the backend
Types as classes with #[AsMediaType]',
    'Cronjobs' => 'Cronjobs',
    'AddOn cronjob im Backend
#[AsCronjob], console cronjob:run' => 'AddOn cronjob in the backend
#[AsCronjob], console cronjob:run',
    'AddOn PHPMailer
Symfony Mailer, MAILER_DSN' => 'AddOn PHPMailer
Symfony Mailer, MAILER_DSN',
    'Klassen' => 'Classes',
    'rex_article, rex_sql …
Redaxo\\Core\\Content\\Article …' => 'rex_article, rex_sql …
Redaxo\\Core\\Content\\Article …',
    'Backend' => 'Backend',
    'Bootstrap 3, be_style
eigene Komponenten, hell und dunkel, CSP' => 'Bootstrap 3, be_style
own components, light and dark, CSP',
    'Sicherung' => 'Backup',
    'AddOn backup (Backend, Cronjob)
kein Backup-AddOn: mariadb-dump mit console db:connection-options' => 'AddOn backup (backend, cronjob)
no backup AddOn: mariadb-dump with console db:connection-options',
    'Code im Git' => 'Code in Git',
    'teilweise (Developer-AddOn)
vollständig: Module, Templates, Schema' => 'partly (developer AddOn)
completely: modules, templates, schema',
    'Bestand aufnehmen' => 'Take stock',
    'AddOns, Module, Templates, Meta-Infos, Media-Manager-Typen, Cronjobs, YForm-Tabellen und eigener Code mit rex_-Klassen und Extension Points.' => 'AddOns, modules, templates, meta info, media manager types, cronjobs, YForm tables and own code with rex_ classes and extension points.',
    'AddOns prüfen' => 'Check the AddOns',
    'Gibt es eine Version für REDAXO 6? Wenn nicht: Ersatz suchen – oder prüfen, ob YForm oder fluid die Aufgabe schon erledigen.' => 'Is there a version for REDAXO 6? If not: look for a replacement – or check whether YForm or fluid already do the job.',
    'Neues Projekt aufsetzen' => 'Set up a new project',
    'composer create-project, .env, console setup – von Anfang an im Git.' => 'composer create-project, .env, console setup – in Git from the start.',
    'Module und Templates neu schreiben' => 'Rewrite modules and templates',
    'Als Klassen mit Feldern als Attributen – oder gleich als Blöcke von fluid.' => 'As classes with fields as attributes – or straight away as fluid blocks.',
    'Schritt 5' => 'Step 5',
    'YForm übernehmen' => 'Bring YForm along',
    'Jede Tabelle wird eine Klasse mit fields(). Die Tabellen mit den Daten bleiben.' => 'Every table becomes a class with fields(). The tables holding the data stay.',
    'Schritt 6' => 'Step 6',
    'Inhalte übernehmen' => 'Transfer content',
    'Struktur, Sprachen und Medien übernehmen, Slices den neuen Feldern zuordnen.' => 'Transfer structure, languages and media, map slices to the new fields.',
    'Schritt 7' => 'Step 7',
    'Testen und umstellen' => 'Test and switch',
    'Alte Adressen auf neue weiterleiten, Sitemap prüfen, Deploy mit composer und console migrate.' => 'Redirect old addresses to new ones, check the sitemap, deploy with composer and console migrate.',
    'YForm: meist einfach' => 'YForm: mostly easy',
    'Die Definition aus der Tabellenverwaltung wird eine Klasse mit fields() und list(). Die Daten-Tabellen bleiben, Abfragen über die Record-API.' => 'The definition from the table manager becomes a class with fields() and list(). The data tables stay, queries go through the record API.',
    'AddOns: nur mit Version für 6' => 'AddOns: only with a version for 6',
    'AddOns kommen per Composer. Fehlt eine Version für REDAXO 6, nach Alternativen suchen – oft reicht YForm oder fluid.' => 'AddOns come via Composer. If there is no version for REDAXO 6, look for alternatives – YForm or fluid are often enough.',
    'Module und Templates: Handarbeit' => 'Modules and templates: handwork',
    'Kein 1:1-Umbau: Module werden Klassen mit Feldern als Attributen. Eine gute Gelegenheit, Altlasten loszuwerden.' => 'No 1:1 conversion: modules become classes with fields as attributes. A good chance to get rid of legacy.',
    'Inhalte: Struktur zuerst' => 'Content: structure first',
    'Kategorien, Artikel, Sprachen und Medien lassen sich übernehmen. Slices brauchen eine Zuordnung von value1–20 zu den neuen Feldern.' => 'Categories, articles, languages and media can be transferred. Slices need a mapping from value1–20 to the new fields.',
    'Eigener Code: Namespaces' => 'Own code: namespaces',
    'rex_-Klassen werden Klassen unter Redaxo\\Core\\…, Extension Points werden Klassen mit #[AsExtension], Fragmente werden View-Komponenten.' => 'rex_ classes become classes under Redaxo\\Core\\…, extension points become classes with #[AsExtension], fragments become view components.',
    'Adressen: weiterleiten' => 'Addresses: redirect',
    'Alte Adressen sauber auf die neuen leiten, damit Suchmaschinen und Links nichts verlieren.' => 'Redirect old addresses cleanly to the new ones so search engines and links lose nothing.',
    'Formulare' => 'Forms',
    'YForm 6 – auf der Website mit dem Block „Formular“ von fluid und Postfach.' => 'YForm 6 – on the website with fluid’s “Form” block and inbox.',
    'News, Termine, Referenzen' => 'News, events, references',
    'Eine YForm-Tabelle und der Block „Datenliste“ mit Detailseiten und eigener Adresse.' => 'A YForm table and the “Data list” block with detail pages and their own address.',
    'Blog' => 'Blog',
    'Der Blog von fluid: Seiten einer Kategorie mit Datum, Autor, Schlagworten und RSS.' => 'fluid’s blog: pages of a category with date, author, tags and RSS.',
    'Adressen und SEO' => 'Addresses and SEO',
    'Stand 30.11.2026: yrewrite 3.x, auch mit fluid. Ein URL-AddOn für REDAXO 6 gibt es noch nicht; für Datensätze lassen sich die Adressen in fluid vorläufig festlegen.' => 'As of 30 November 2026: yrewrite 3.x, with fluid too. There is no URL addon for REDAXO 6 yet; for now, addresses of records can be set in fluid.',
    'Die Suche von fluid mit Index über alle Sprachen – ohne eigene Datenbank.' => 'fluid’s search with an index across all languages – no database of its own.',
    'Karten' => 'Maps',
    'Das Element „Karte“ mit dem AddOn maps: alle Anfragen über den eigenen Server, Besucher verbinden sich nie mit Dritten.' => 'The “Map” element with the addon maps: all requests via your own server, visitors never connect to third parties.',
    'MBlock, MForm' => 'MBlock, MForm',
    'Ersetzt durch den Core: Modulfelder als Attribute statt MForm, das Feld Collection für Wiederholgruppen statt MBlock. Mit fluid zusätzlich auf der Website bearbeitbar – als Block oder gewöhnliches Modul.' => 'Replaced by the core: module fields as attributes instead of MForm, the Collection field for repeating groups instead of MBlock. With fluid also editable on the website – as a block or an ordinary module.',
    'image_editor: zuschneiden, drehen, Fokuspunkt – das Original bleibt.' => 'image_editor: crop, rotate, focal point – the original stays.',
    'Navigation' => 'Navigation',
    'nav: die Navigation für REDAXO 6.' => 'nav: the navigation for REDAXO 6.',
    'Konsole' => 'Console',
    'package:install/activate, install:download, config:set
migrate (auch :status, :make, :cleanup), content:rebuild-references, mailer:test, system:check' => 'package:install/activate, install:download, config:set
migrate (also :status, :make, :cleanup), content:rebuild-references, mailer:test, system:check',
    // Switching: publishing
    'Deployment' => 'Deployment',
    'Veröffentlichen: So kommt ein Projekt auf den Server' => 'Publishing: how a project gets onto the server',
    '<p>In REDAXO 5 kamen AddOns über den Installer und Änderungen an der Datenbank per Hand oder mit ydeploy auf den Server. In REDAXO 6 liegt alles im Code: Composer bringt Core und AddOns, <code>console migrate</code> bringt die Datenbank auf den Stand des Codes. Jeder Weg auf den Server macht im Kern dasselbe – nur wo Composer und <code>migrate</code> laufen, unterscheidet sich.</p><h3>Mit Shell auf dem Server</h3><p>Neuen Stand holen, <code>composer install --no-dev</code>, <code>cache:clear</code>, <code>migrate</code> – siehe unten. Einfach und schnell; nötig sind SSH und Composer beim Hoster.</p><h3>Deployer, z. B. mit ydeploy</h3><p><a href="https://deployer.org">Deployer</a> legt jede Fassung in einen eigenen Ordner und schaltet per Symlink um – mit Rollback. ydeploy von Yakamara bringt dafür eine Konfiguration für REDAXO und gleicht die Datenbank per <code>ydeploy:diff</code> und <code>ydeploy:migrate</code> ab. Stand 10.11.2026 ist ydeploy für REDAXO 5 (ab 5.13). In REDAXO 6 übernimmt <code>console migrate</code> den Abgleich der Datenbank; Deployer selbst lässt sich genauso nutzen.</p><h3>Nur SFTP oder FTP: klxm_deploy</h3><p>Für Webspaces ohne Shell und Composer: klxm_deploy baut den Stand lokal mit <code>composer install --no-dev</code>, lädt nur geänderte Dateien hoch (viele auf einmal als ZIP) und gleicht danach die Datenbank über den Web-Zugang des Cores an (<code>REX_MIGRATE_TOKEN</code>, nicht im Modus hardened). Es läuft nur lokal, im Backend und in der Konsole. klxm_deploy ist in Entwicklung und noch nicht veröffentlicht.</p><h3>Automatisch per CI</h3><p>Dieselben Schritte als Pipeline (GitHub Actions, Gitea …): bei jedem Push auf den Hauptzweig bauen, testen und ausrollen.</p>' => '<p>In REDAXO 5, AddOns came to the server via the installer and database changes by hand or with ydeploy. In REDAXO 6, everything lives in the code: Composer brings the core and AddOns, <code>console migrate</code> brings the database in line with the code. Every way to the server does essentially the same – only where Composer and <code>migrate</code> run differs.</p><h3>With a shell on the server</h3><p>Fetch the new state, <code>composer install --no-dev</code>, <code>cache:clear</code>, <code>migrate</code> – see below. Simple and fast; it needs SSH and Composer at the host.</p><h3>Deployer, e.g. with ydeploy</h3><p><a href="https://deployer.org">Deployer</a> puts every release into its own folder and switches via symlink – with rollback. ydeploy by Yakamara brings a configuration for REDAXO and syncs the database with <code>ydeploy:diff</code> and <code>ydeploy:migrate</code>. As of 10 November 2026, ydeploy is for REDAXO 5 (from 5.13). In REDAXO 6, <code>console migrate</code> takes over syncing the database; Deployer itself can be used the same way.</p><h3>SFTP or FTP only: klxm_deploy</h3><p>For web spaces without shell and Composer: klxm_deploy builds the state locally with <code>composer install --no-dev</code>, uploads only changed files (many at once as a ZIP) and then syncs the database via the core’s web access (<code>REX_MIGRATE_TOKEN</code>, not in hardened mode). It runs only locally, in the backend and on the console. klxm_deploy is in development and not released yet.</p><h3>Automatically via CI</h3><p>The same steps as a pipeline (GitHub Actions, Gitea …): build, test and roll out on every push to the main branch.</p>',
    'Ein Deploy mit Shell' => 'A deploy with a shell',
    'Die Reihenfolge, die auch diese Demo nutzt.' => 'The order this demo uses, too.',
    'Im Modus hardened ist der Web-Zugang für migrate abgeschaltet – dann nur über die Konsole.' => 'In hardened mode, web access for migrate is switched off – then only via the console.',
    // Switching: agent
    'Empfehlung' => 'Recommendation',
    'Den Umstieg von einem Agenten erledigen lassen' => 'Let an agent do the move',
    '<p>Ein großer Teil des Umstiegs ist Handwerk mit klaren Regeln: Module und Templates in Klassen umschreiben, YForm-Tabellen beschreiben, Inhalte übertragen, Adressen weiterleiten. Genau das kann ein KI-Agent (z. B. Claude Code) zügig und gründlich erledigen – mit dir als Prüfer.</p><ul><li><strong>Kontext geben:</strong> das Projekt in REDAXO 5, ein frisches Projekt in REDAXO 6, diese Seite und die Anleitung für Agenten, die der Core mitbringt (<code>AGENTS.md</code> in redaxo/core).</li><li><strong>Erst planen lassen:</strong> Bestand aufnehmen, für jedes AddOn einen Ersatz oder YForm/fluid vorschlagen – du entscheidest, bevor Code entsteht.</li><li><strong>In kleinen Schritten, im Git:</strong> je Modul, Template oder Tabelle ein Commit. So bleibt jeder Schritt nachvollziehbar und umkehrbar.</li><li><strong>Vergleichen statt glauben:</strong> alle Adressen der alten Sitemap auf beiden Websites abrufen und die Ausgaben vergleichen lassen – Abweichungen sind die Liste der offenen Punkte.</li><li><strong>Grenzen ziehen:</strong> lokal und auf einer Kopie der Daten arbeiten lassen; Zugangsdaten, Server und Veröffentlichen bleiben bei dir.</li></ul>' => '<p>A large part of the move is craft with clear rules: rewriting modules and templates as classes, describing YForm tables, transferring content, redirecting addresses. That is exactly what an AI agent (e.g. Claude Code) can do quickly and thoroughly – with you as the reviewer.</p><ul><li><strong>Give context:</strong> the REDAXO 5 project, a fresh REDAXO 6 project, this page and the guide for agents that the core ships (<code>AGENTS.md</code> in redaxo/core).</li><li><strong>Let it plan first:</strong> take stock, suggest a replacement or YForm/fluid for every AddOn – you decide before any code is written.</li><li><strong>In small steps, in Git:</strong> one commit per module, template or table. Every step stays traceable and reversible.</li><li><strong>Compare instead of trusting:</strong> have it fetch all addresses of the old sitemap on both websites and compare the output – the differences are the list of open items.</li><li><strong>Draw the lines:</strong> let it work locally and on a copy of the data; credentials, servers and publishing stay with you.</li></ul>',
    // Collection instead of MBlock
    'Statt MBlock' => 'Instead of MBlock',
    'Wiederholgruppen mit Collection' => 'Repeating groups with Collection',
    'Ein Feld des Cores für Listen von Einträgen: Jeder Eintrag ist ein Objekt einer kleinen Klasse mit eigenen Feldern.' => 'A core field for lists of entries: every entry is an object of a small class with its own fields.',
    'Gespeichert wird eine Liste der Werte je Feldschlüssel in der Spalte data des Slices.' => 'Stored as a list of values per field key in the data column of the slice.',
    'Was Collection gegenüber MBlock bringt' => 'What Collection offers over MBlock',
    '<ul><li><strong>Kein Zusatz-AddOn:</strong> <code>Collection</code> gehört zum Core – Felder, Formular, Speichern und Prüfen wie bei jedem anderen Feld.</li><li><strong>Felder des Cores je Eintrag:</strong> Text, Auswahl, Bild, Seite, Datum … mit Pflichtfeldern und Längen. Ist ein Eintrag ungültig, zeigt das Formular den Fehler am Eintrag.</li><li><strong>Werte als Objekte:</strong> <code>$this->slides</code> ist eine Liste von <code>Slide</code> – mit <code>?Media</code> und <code>?Article</code> statt Dateinamen und IDs aus einem JSON.</li><li><strong>Verweise inklusive:</strong> Bilder und Seiten in den Einträgen kennt der Core – Löschschutz im Medienpool und „Verwendet in“ funktionieren.</li><li><strong>Hinzufügen, sortieren, entfernen</strong> mit <code>min</code> und <code>max</code>, per Tastatur bedienbar. Mit fluid auch in der Seitenleiste auf der Website.</li></ul><p><strong>Umstieg von MBlock:</strong> MBlock speichert die Einträge als JSON in einem <code>REX_VALUE</code>. <code>Collection</code> speichert eine Liste von Einträgen mit Werten je Feldschlüssel in der Spalte <code>data</code> des Slices – die alten Daten lassen sich deshalb mit einem kleinen Skript übernehmen: Schlüssel der MBlock-Felder auf die Eigenschaften der Eintragsklasse abbilden.</p>' => '<ul><li><strong>No extra AddOn:</strong> <code>Collection</code> is part of the core – fields, form, saving and validation like any other field.</li><li><strong>Core fields per entry:</strong> text, choice, image, page, date … with required fields and lengths. If an entry is invalid, the form shows the error at that entry.</li><li><strong>Values as objects:</strong> <code>$this->slides</code> is a list of <code>Slide</code> – with <code>?Media</code> and <code>?Article</code> instead of file names and IDs from a JSON.</li><li><strong>References included:</strong> the core knows the images and pages in the entries – delete protection in the media pool and “used in” work.</li><li><strong>Add, sort, remove</strong> with <code>min</code> and <code>max</code>, usable by keyboard. With fluid also in the sidebar on the website.</li></ul><p><strong>Moving from MBlock:</strong> MBlock stores the entries as JSON in a <code>REX_VALUE</code>. <code>Collection</code> stores a list of entries with values per field key in the <code>data</code> column of the slice – so the old data can be taken over with a small script: map the keys of the MBlock fields to the properties of the entry class.</p>',
    'Beispiel' => 'Example',
    'Von MBlock zu Collection' => 'From MBlock to Collection',
    'Wiederholgruppen werden zum Feld Collection des Cores: ein Modul mit einer Eintragsklasse wie auf der Seite „Module und Templates“. Die Daten aus MBlock lassen sich beim Übernehmen der Inhalte direkt umsetzen.' => 'Repeating groups become the core’s Collection field: a module with an entry class as on the page “Modules and templates”. The MBlock data can be converted directly while transferring the content.',
    'Für jedes Modul mit MBlock einmal die Zuordnung der Felder festlegen – den Rest erledigt eine Schleife über alle Slices.' => 'Define the field mapping once per module with MBlock – a loop over all slices does the rest.',
    // Diagrams
    'Diagramme' => 'Charts',
    'Balken, Linie, Torte – von Hand oder live aus Daten, mit austauschbarer Engine.' => 'Bar, line, pie – entered by hand or live from data, with a swappable engine.',
    'Diagramme mit *austauschbarer Engine*' => 'Charts with a *swappable engine*',
    'Balken, Linie, Fläche, Torte und Ring – beschrieben in einem schlichten Format, gezeichnet von einer Engine, die das Projekt wählt. Standard ist Apache ECharts, selbst gehostet.' => 'Bar, line, area, pie and donut – described in a plain format, drawn by an engine the project chooses. The default is Apache ECharts, self-hosted.',
    'Werte von Hand' => 'Values by hand',
    'Anfragen je Monat' => 'Enquiries per month',
    'Zwei Reihen, Beschriftungen je Zeile, Werte mit Semikolon getrennt.' => 'Two series, one label per line, values separated by semicolons.',
    "Jan\nFeb\nMär\nApr\nMai\nJun" => "Jan\nFeb\nMar\nApr\nMay\nJun",
    'Anfragen je Monat über Website und Telefon, höchster Wert im Mai' => 'Enquiries per month via website and phone, highest value in May',
    'Live aus der Datenbank' => 'Live from the database',
    'Was auf dieser Website steht' => 'What this website is made of',
    'Eine Datenquelle des Kits zählt die Blöcke dieser Website – bei jedem Aufruf frisch. Eigene Quellen meldet ein AddOn oder das Projekt mit #[AsFluidChartSource] an.' => 'A data source of the kit counts the blocks of this website – fresh on every request. AddOns or the project register their own sources with #[AsFluidChartSource].',
    'Besuche gestapelt' => 'Visits, stacked',
    "Mo\nDi\nMi\nDo\nFr\nSa\nSo" => "Mon\nTue\nWed\nThu\nFri\nSat\nSun",
    'Neu' => 'New',
    'Wiederkehrend' => 'Returning',
    'Neue und wiederkehrende Besuche je Wochentag' => 'New and returning visits per weekday',
    'Anteil der Geräte' => 'Share of devices',
    'Anteil' => 'Share',
    "Smartphone\nDesktop\nTablet" => "Smartphone\nDesktop\nTablet",
    'Smartphone 58 %, Desktop 36 %, Tablet 6 %' => 'Smartphone 58 %, desktop 36 %, tablet 6 %',
    'So arbeiten die Diagramme' => 'How the charts work',
    'Ein Diagramm ausgeben' => 'Rendering a chart',
    'Aus jedem Template, Modul oder AddOn – gleiche Ausgabe wie der Block.' => 'From any template, module or AddOn – the same output as the block.',
    'Torte und Ring zeigen eine Reihe; Stapeln gilt für Balken und Fläche.' => 'Pie and donut show one series; stacking applies to bar and area.',
    'Eine Datenquelle anmelden' => 'Registering a data source',
    'Eine statische Methode mit #[AsFluidChartSource] erscheint im Block unter „Daten“. Diese Quelle liefert das Diagramm oben.' => 'A static method with #[AsFluidChartSource] appears in the block under “Daten”. This source feeds the chart above.',
    'Die Engine tauschen' => 'Swapping the engine',
    'Eine Klasse mit #[AsFluidChartEngine] nennt das ES-Modul, die Konfiguration wählt es – wie die Policies von REDAXO 6.' => 'A class with #[AsFluidChartEngine] names the ES module, the configuration picks it – like the policies of REDAXO 6.',
    'Vorlage für eine eigene Engine: resources/js/charts-echarts.mjs in fluid.' => 'Template for an engine of your own: resources/js/charts-echarts.mjs in fluid.',
    '<h3>Eigenes Format statt Bibliothek</h3><p>Blöcke und AddOns beschreiben ein Diagramm mit <code>type</code>, <code>labels</code> und <code>series</code> – nie im Format einer Bibliothek. Wer die Engine tauscht, ändert keinen Aufrufer.</p><h3>Erst laden, wenn es sichtbar wird</h3><p>Der Lader (<code>charts.mjs</code>, wenige KB) holt die Engine erst, wenn ein Diagramm in Sichtweite kommt. Seiten ohne Diagramm laden nichts.</p><h3>Barrierearm</h3><p>Jedes Diagramm hat einen Satz für Screenreader und die Werte als Tabelle („Als Tabelle anzeigen“). Ohne JavaScript bleibt die Tabelle stehen.</p><h3>Farben aus dem Kit</h3><p>Reihenfarben kommen aus CSS-Variablen (<code>--chart-1</code> … <code>--chart-8</code>), Text und Linien aus der Umgebung – hell wie dunkel, auch in dunklen Abschnitten.</p><h3>Bearbeiten auf der Website</h3><p>Der Block „Diagramm“ hat gewöhnliche Felder des Cores: Beschriftungen, Reihen als Collection, Art, Zahlenformat. Werte ändern sich in der Seitenleiste und erscheinen sofort.</p>' => '<h3>Own format instead of a library</h3><p>Blocks and AddOns describe a chart with <code>type</code>, <code>labels</code> and <code>series</code> – never in the format of a library. Swapping the engine changes no caller.</p><h3>Loaded when it becomes visible</h3><p>The loader (<code>charts.mjs</code>, a few KB) fetches the engine only when a chart comes into view. Pages without a chart load nothing.</p><h3>Accessible</h3><p>Every chart has a sentence for screen readers and the values as a table (“Show as table”). Without JavaScript the table remains.</p><h3>Colours from the kit</h3><p>Series colours come from CSS variables (<code>--chart-1</code> … <code>--chart-8</code>), text and lines from the surroundings – light and dark, also in dark sections.</p><h3>Editing on the website</h3><p>The “Diagramm” block has ordinary core fields: labels, series as a collection, type, number format. Values change in the sidebar and appear at once.</p>',
    // Gallery and slider
    'Slider' => 'Slider',
    'fluid in Bildern' => 'fluid in pictures',
    'Barrierearm nach dem Muster „Carousel“ von WAI-ARIA: Pfeile, Punkte, Tastatur und Wischen. Automatisch weiter nur mit Pause-Knopf – Halt bei Maus und Fokus, aus bei „Bewegung reduzieren“.' => 'Accessible, following the WAI-ARIA “Carousel” pattern: arrows, dots, keyboard and swiping. Automatic advance only with a pause button – it stops on hover and focus and stays off with “reduce motion”.',
    'Direkt auf der *Website*' => 'Right on the *website*',
    'Texte und Bilder dort ändern, wo Besucher sie sehen.' => 'Change text and images where visitors see them.',
    'Design' => 'Design',
    'Farben und Schriften live' => 'Colours and fonts live',
    'Mit Kontrastprüfung und Vorlagen.' => 'With contrast check and presets.',
    'Beiträge wie Seiten' => 'Posts like pages',
    'YForm' => 'YForm',
    'Datensätze im Kontext' => 'Records in context',
    'Bildergalerie' => 'Image gallery',
    'Das Backend von REDAXO 6' => 'The REDAXO 6 backend',
    'Raster, Mosaik oder bündige Zeilen. Ein Klick öffnet das Bild groß – mit Tastatur, Wischen und Esc.' => 'Grid, masonry or justified rows. A click opens the image large – with keyboard, swiping and Esc.',
    'Linkmap' => 'Link map',
    'Block, hell' => 'Block, light',
    'Block, dunkel' => 'Block, dark',
    // Sections & columns
    'Abschnitte & Spalten' => 'Sections & columns',
    'Hintergründe, Spalten, Raster und flexible Kacheln – mit Beispielen.' => 'Backgrounds, columns, grids and flexible tiles – with examples.',
    'Abschnitte, Spalten und *Raster*' => 'Sections, columns and *grids*',
    'Eine Seite besteht aus Abschnitten. Ein Abschnitt kann Spalten enthalten, viele Blöcke ordnen sich selbst im Raster an. So sieht das aus – und so baut man es.' => 'A page consists of sections. A section can contain columns, many blocks arrange themselves in a grid. This is how it looks – and how to build it.',
    'Abschnitt · Dunkel' => 'Section · Dark',
    'Jeder Block ist ein Abschnitt' => 'Every block is a section',
    'Hintergrund, Abstand oben und unten und eine Sprungmarke – unter „Abschnitt“ in jedem Block.' => 'Background, spacing above and below and an anchor – under “Abschnitt” in every block.',
    'Hintergründe' => 'Backgrounds',
    'Standard, getönt, Akzent hell, Akzent, zweite Markenfarbe, dunkel' => 'Default, tinted, light accent, accent, second brand colour, dark',
    'Abstände' => 'Spacing',
    'kein, klein, normal, groß – oben und unten getrennt' => 'none, small, normal, large – above and below separately',
    'Sprungmarke' => 'Anchor',
    'für Links innerhalb der Seite' => 'for links within the page',
    'Wechselnde Hintergründe geben der Seite Rhythmus – ohne dass die Redaktion etwas gestalten muss.' => 'Alternating backgrounds give the page rhythm – without editors having to design anything.',
    'Abschnitt · Akzent hell' => 'Section · Light accent',
    'Hintergrund im Abschnitt des Blocks' => 'Background in the block’s section settings',
    'Spalten · ½ + ½' => 'Columns · ½ + ½',
    'Zwei Spalten, mittig ausgerichtet' => 'Two columns, centred vertically',
    '<p>Der Block „Layout (Spalten)“ teilt einen Abschnitt in zwei bis vier Spalten. In jede Spalte kommen gewöhnliche Blöcke – hier Text links, ein Diagramm rechts.</p><p>„Ausrichtung vertikal: Mitte“ setzt beide Spalten auf eine Höhe.</p>' => '<p>The “Layout (Spalten)” block splits a section into two to four columns. Each column holds ordinary blocks – here text on the left, a chart on the right.</p><p>“Vertical alignment: centre” lines both columns up.</p>',
    "Text\nBild\nDiagramm" => "Text\nImage\nChart",
    'Beispiel: Anteile von Text, Bild und Diagramm' => 'Example: shares of text, image and chart',
    'Spalte 1' => 'Column 1',
    'Spalte 2' => 'Column 2',
    'Spalte 3' => 'Column 3',
    'Spalte 4' => 'Column 4',
    'Drei gleiche Spalten' => 'Three equal columns',
    'Raster ⅓ × 3, „Gestreckt“: alle Spalten gleich hoch.' => 'Grid ⅓ × 3, “stretched”: all columns the same height.',
    'Hintergrund macht die Karte' => 'A background makes it a card',
    'Ein anderer Hintergrund als das Layout macht einen Block in der Spalte zur Karte.' => 'A background different from the layout turns a block in a column into a card.',
    'Akzent' => 'Accent',
    'Auch Akzentfarbe und Dunkel gehen – die Schrift passt sich an.' => 'Accent colour and dark work too – the text adapts.',
    'Spalten · ⅔ + ⅓' => 'Columns · ⅔ + ⅓',
    'Breit und schmal' => 'Wide and narrow',
    '<p>Raster ⅔ + ⅓ für Haupttext und Randspalte. Die Breiten lassen sich im Bearbeiten-Modus am Griff zwischen den Spalten ziehen – sie rasten auf Zwölftel ein.</p><p>Hier ist „Reihenfolge mobil umkehren“ an: Auf dem Telefon steht die schmale Spalte zuerst.</p>' => '<p>Grid ⅔ + ⅓ for main text and a side column. In edit mode, the widths can be dragged at the handle between the columns – they snap to twelfths.</p><p>“Reverse order on mobile” is on here: on a phone, the narrow column comes first.</p>',
    'Gestreckt: Die Randspalte ist so hoch wie der Text daneben.' => 'Stretched: the side column is as tall as the text next to it.',
    'Randspalte' => 'Side column',
    'Zitat in der Spalte' => 'Quote in the column',
    'Raster ¼ × 4' => 'Grid ¼ × 4',
    'Abstand: klein' => 'Gap: small',
    'Schon auf Tablets untereinander' => 'Stacked from tablet size',
    'Jede Spalte ein eigener Block' => 'Each column its own block',
    'Raster (Grid)' => 'Grid',
    'Bento: Kacheln in festem Raster' => 'Bento: tiles in a fixed grid',
    'Der Block legt seine Kacheln selbst in ein Raster – groß, breit oder klein, mit eigenen Tönen.' => 'The block places its tiles in a grid itself – big, wide or small, with tones of their own.',
    'Groß' => 'Big',
    'Zwei mal zwei Felder' => 'Two by two cells',
    'Für das Wichtigste.' => 'For what matters most.',
    '1 × 1' => '1 × 1',
    'Klein' => 'Small',
    'Ein Feld.' => 'One cell.',
    'Karte' => 'Card',
    'Mit Rahmen.' => 'With a border.',
    'Breit' => 'Wide',
    'Zwei Felder nebeneinander.' => 'Two cells side by side.',
    'Flexibles Raster' => 'Flexible grid',
    'Kacheln, die sich der Breite anpassen' => 'Tiles that adapt to the width',
    'Ohne feste Spaltenzahl: Jede Kachel hat eine Mindestbreite, das Raster füllt die Zeile selbst – auf dem Telefon eine, auf dem großen Bildschirm vier.' => 'No fixed number of columns: every tile has a minimum width and the grid fills the row itself – one on a phone, four on a large screen.',
    'Mindestbreite' => 'Minimum width',
    'Schmal, mittel oder breit – „Größe“ im Block.' => 'Narrow, medium or wide – “Größe” in the block.',
    'Ohne Breakpoints' => 'No breakpoints',
    'Container Queries statt fester Stufen.' => 'Container queries instead of fixed steps.',
    'Zeilen füllen sich' => 'Rows fill up',
    'Kacheln rücken nach, nichts bleibt halb leer stehen.' => 'Tiles move up, nothing is left half empty.',
    'Auch in Spalten' => 'In columns too',
    'In einer Spalte rechnet das Raster mit ihrer Breite.' => 'Inside a column, the grid works with its width.',
    'So baut man es' => 'How to build it',
    '<ul><li><strong>Abschnitt:</strong> In jedem Block unter „Abschnitt“ – Hintergrund, Abstand oben und unten, Sprungmarke.</li><li><strong>Spalten:</strong> Block „Layout (Spalten)“ einfügen, Raster wählen (½ + ½, ⅔ + ⅓, ⅓ + ⅔, ⅓ × 3, ¼ × 4, ¼ + ¾, ¾ + ¼), dann „+ Block in diese Spalte“. Breiten am Griff ziehen.</li><li><strong>Verhalten:</strong> Ausrichtung oben, Mitte, unten oder gestreckt; Abstand zwischen den Spalten; auf schmalen Bildschirmen untereinander – auf Wunsch schon auf Tablets und mit umgekehrter Reihenfolge.</li><li><strong>Raster in Blöcken:</strong> Bento, Kacheln, Karten und Kennzahlen ordnen ihre Einträge selbst an – ohne Layout-Block.</li><li><strong>Im Backend:</strong> Das Layout zeigt seine Blöcke nebeneinander in den Spalten oder als Baum; Kopieren, Ausschneiden und Einfügen gehen auch dort.</li></ul><p class="t-tip"><strong>Geplant:</strong> freie Container für Grid (benannte Bereiche), Flex-Reihen und Abschnitte mit mehreren Blöcken – nach demselben Prinzip wie die Spalten: echte Blöcke in Bereichen eines Containers.</p>' => '<ul><li><strong>Section:</strong> in every block under “Abschnitt” – background, spacing above and below, anchor.</li><li><strong>Columns:</strong> insert the “Layout (Spalten)” block, choose a grid (½ + ½, ⅔ + ⅓, ⅓ + ⅔, ⅓ × 3, ¼ × 4, ¼ + ¾, ¾ + ¼), then “+ Block in diese Spalte”. Drag the widths at the handle.</li><li><strong>Behaviour:</strong> alignment top, centre, bottom or stretched; gap between columns; stacked on narrow screens – optionally from tablet size and in reverse order.</li><li><strong>Grids within blocks:</strong> bento, tiles, cards and key figures arrange their entries themselves – no layout block needed.</li><li><strong>In the backend:</strong> the layout shows its blocks side by side in their columns or as a tree; copy, cut and paste work there too.</li></ul><p class="t-tip"><strong>Planned:</strong> free containers for grid (named areas), flex rows and sections holding several blocks – on the same principle as the columns: real blocks in areas of a container.</p>',
    '<p>Raster ⅓ × 3, „Gestreckt“: alle Spalten gleich hoch.</p>' => '<p>Grid ⅓ × 3, “stretched”: all columns the same height.</p>',
    '<p>Ein anderer Hintergrund als das Layout macht einen Block in der Spalte zur Karte.</p>' => '<p>A background different from the layout turns a block in a column into a card.</p>',
    '<p>Auch Akzentfarbe und Dunkel gehen – die Schrift passt sich an.</p>' => '<p>Accent colour and dark work too – the text adapts.</p>',
    // Sections & columns: backend
    'Im Backend' => 'In the backend',
    'Spalten auch in der Slice-Liste' => 'Columns in the slice list too',
    'Wer im Backend arbeitet, sieht den Aufbau wie auf der Website: Die Blöcke eines Layouts stehen nebeneinander in ihren Spalten – und bleiben echte Slices mit allen Knöpfen des Cores.' => 'Working in the backend, you see the structure as on the website: the blocks of a layout stand side by side in their columns – and remain real slices with all the core’s buttons.',
    'Spalten: das Layout als Raster, je Spalte „+ Block in Spalte“' => 'Columns: the layout as a grid, “+ Block in Spalte” per column',
    'Baum: Rasterskizze, darunter die Spalten-Blöcke am Ast' => 'Tree: grid sketch, the column blocks below on a branch',
    'Schwebende Leiste mit ⋯: Kopieren, Ausschneiden, Einfügen – auch auf anderen Seiten' => 'Floating bar with ⋯: copy, cut, paste – onto other pages too',
    'Bearbeiten im Overlay – das Raster bleibt stehen' => 'Editing in an overlay – the grid stays in place',
    'Was das Backend dazu kann' => 'What the backend adds',
    '<ul><li><strong>Spalten oder Baum:</strong> Ein Umschalter je Layout wechselt zwischen Raster und eingerückter Liste – im Browser gemerkt.</li><li><strong>Schwebende Leiste:</strong> Titel, Bearbeiten, ↑ ↓ und ⋯ erscheinen bei Zeiger oder Tastaturfokus, wie die Blockleiste auf der Website.</li><li><strong>Zwischenablage:</strong> Verdoppeln, Kopieren, Ausschneiden und Einfügen für alle Blöcke und Module – dieselbe Zwischenablage wie auf der Website, auch seitenübergreifend. Ausschneiden entfernt das Original erst nach dem Einfügen.</li><li><strong>In Spalten einfügen:</strong> „+ Block in Spalte n“ wählt die Spalte im Formular vor; Einfügen hinter einem Spalten-Block landet in derselben Spalte.</li><li><strong>Übersicht:</strong> Vorschauen sind in der Höhe begrenzt und in sich scrollbar; ein Layout offline zeigt, dass seine Blöcke auf der Website ebenfalls fehlen.</li><li><strong>Ohne Eingriff in den Core:</strong> Fragment, Extension Points und eine API-Funktion – hell und dunkel, ohne Inline-Styles.</li></ul>' => '<ul><li><strong>Columns or tree:</strong> a switch per layout toggles between grid and indented list – remembered in the browser.</li><li><strong>Floating bar:</strong> title, edit, ↑ ↓ and ⋯ appear on hover or keyboard focus, like the block bar on the website.</li><li><strong>Clipboard:</strong> duplicate, copy, cut and paste for all blocks and modules – the same clipboard as on the website, across pages too. Cutting removes the original only after pasting.</li><li><strong>Pasting into columns:</strong> “+ Block in Spalte n” preselects the column in the form; pasting after a column block lands in the same column.</li><li><strong>Overview:</strong> previews are limited in height and scroll within; an offline layout shows that its blocks are missing on the website too.</li><li><strong>No changes to the core:</strong> a fragment, extension points and an API function – light and dark, without inline styles.</li></ul>',
    // Page „Video“
    'Video-Block, Hintergrundvideo und der Video-Editor im Medienpool – mit einem Kätzchen.' => 'Video block, background video and the video editor in the media pool – with a kitten.',
    'fluid · Video' => 'fluid · Video',
    'Videos, die *mitspielen*' => 'Videos that *play along*',
    'Hintergrundvideo, Player mit Untertiteln und Transkript, Fassungen für jeden Bildschirm – und ein Video-Editor im Medienpool, der schneidet, optimiert und Untertitel schreibt.' => 'Background video, a player with subtitles and transcript, versions for every screen – and a video editor in the media pool that trims, optimizes and writes subtitles.',
    'Zum Video-Editor' => 'To the video editor',
    'Ein Kätzchen, zwölf Sekunden' => 'One kitten, twelve seconds',
    'Video: Kätzchen beim Spielen, Pixabay (Inhaltslizenz). Untertitel als Beispiel.' => 'Video: kitten at play, Pixabay (content license). Subtitles as an example.',
    '<p>Im Block ist nur die Datei gewählt. Den Rest bringt der Video-Editor mit:</p><ul><li><strong>Poster</strong> – im Medienpool auf das Bild genau gewählt</li><li><strong>Untertitel</strong> Deutsch und Englisch – die Sprache der Seite ist vorausgewählt</li><li><strong>Text zum Video</strong> darunter, aus den Untertiteln – für Suche und Barrierefreiheit</li><li><strong>Fassungen</strong> in 480p, 720p und 1080p sowie WebM – das Telefon lädt die kleine Datei, der große Bildschirm die scharfe</li></ul><p>Fehlt der Video-Editor, spielt der Block einfach das Original ab – mit Poster und Untertiteln, die im Block gewählt sind.</p>' => '<p>The block only has the file selected. The video editor brings the rest:</p><ul><li><strong>Poster</strong> – picked in the media pool down to the exact frame</li><li><strong>Subtitles</strong> in German and English – the page language is preselected</li><li><strong>Text of the video</strong> below, from the subtitles – for search and accessibility</li><li><strong>Versions</strong> in 480p, 720p and 1080p plus WebM – the phone loads the small file, the big screen the sharp one</li></ul><p>Without the video editor, the block simply plays the original – with the poster and subtitles chosen in the block.</p>',
    'Ohne Zusatz' => 'Built in',
    'Was fluid mit Videos kann' => 'What fluid does with videos',
    'Diese Blöcke gehören zu fluid – der Video-Editor ist eine Ergänzung, keine Voraussetzung.' => 'These blocks are part of fluid – the video editor is an addition, not a requirement.',
    'YouTube und Vimeo' => 'YouTube and Vimeo',
    'Mit Zwei-Klick-Lösung: Der Player lädt erst nach Zustimmung, vorher nur ein Vorschaubild.' => 'With two-click consent: the player only loads after consent, before that just a preview image.',
    'Eigene Dateien' => 'Your own files',
    'MP4 oder WebM aus dem Medienpool – ohne Fremddienst, mit Poster und Seitenverhältnis.' => 'MP4 or WebM from the media pool – no third-party service, with poster and aspect ratio.',
    'Untertitel und Kapitel' => 'Subtitles and chapters',
    'WebVTT-Spuren je Sprache; auf Wunsch gleich eingeschaltet.' => 'WebVTT tracks per language; switched on right away if you like.',
    'Text zum Video' => 'Text of the video',
    'Das Transkript aus den Untertiteln – aufklappbar unter dem Player.' => 'The transcript from the subtitles – expandable below the player.',
    'Kino' => 'Cinema',
    'Variante „Kino“: randlos auf dunklem Grund, Titel darüber – wie der Trailer auf der Startseite.' => 'Variant “Cinema”: edge to edge on a dark background, title above – like the trailer on the home page.',
    'Hintergrundvideo' => 'Background video',
    'Im Einstieg „Vollflächig“: stumm und in Schleife, mit Pause-Knopf; bei „Bewegung reduzieren“ bleibt das Standbild.' => 'In the “Full-bleed” hero: muted and looping, with a pause button; with “reduce motion” the still image stays.',
    'AddOn video_editor' => 'Addon video_editor',
    'Bearbeiten im Medienpool' => 'Editing in the media pool',
    '<p>Der <strong>Video-Editor</strong> (KLXM/video_editor) ist ein eigenes AddOn für REDAXO 6 – das Gegenstück zum Bild-Editor. Er hängt sich in die Detailansicht jedes Videos im Medienpool und arbeitet mit ffmpeg, als Aufträge im Hintergrund.</p><p>fluid braucht ihn nicht. Ist er installiert, nutzt fluid seine Poster, Fassungen und Untertitel – und im Medienfeld der Seitenleiste erscheint bei Videos „Video bearbeiten“.</p>' => '<p>The <strong>video editor</strong> (KLXM/video_editor) is a separate addon for REDAXO 6 – the counterpart to the image editor. It hooks into the detail view of every video in the media pool and works with ffmpeg, as jobs in the background.</p><p>fluid doesn’t need it. If it is installed, fluid uses its posters, versions and subtitles – and the media field in the sidebar gets “Edit video” for videos.</p>',
    'Analyse' => 'Analysis',
    'Auf einen Blick: taugt das Video fürs Web?' => 'At a glance: is the video fit for the web?',
    '<p>Neben den Feldern des Mediums zeigt das Panel eine Vorschau, die wichtigsten Angaben und eine Note von 0 bis 100. Abzüge gibt es für Codecs, die Browser nicht abspielen, zu große Auflösung oder Datenrate und Videos, die erst nach dem vollständigen Laden starten – jeweils mit passender Vorlage zum Beheben.</p>' => '<p>Next to the fields of the medium, the panel shows a preview, the key facts and a score from 0 to 100. Points are deducted for codecs browsers don’t play, oversized resolution or bitrate and videos that only start once fully loaded – each with a matching preset to fix it.</p>',
    'Vorschau mit Springen (auch ohne Range-Support des Servers)
Auflösung, Codec, Datenrate, Dauer
Empfehlungen mit einem Klick' => 'Preview with seeking (even without range support on the server)
Resolution, codec, bitrate, duration
Recommendations with one click',
    'Optimieren' => 'Optimize',
    'Mehrere Fassungen in einem Schritt' => 'Several versions in one step',
    '<p>Web 1080p, 720p und 480p, WebM, Archiv, „Sofort abspielbar“, Ton entfernen, Lautstärke angleichen: ankreuzen, starten. Jede Vorlage wird ein eigener Auftrag, die Aufträge laufen nacheinander.</p><p>Das Ergebnis ist eine <strong>neue, verknüpfte Fassung</strong> – das Original bleibt. Nur wer das Recht dazu hat, darf stattdessen das Original ersetzen, und nur mit einer Vorlage.</p>' => '<p>Web 1080p, 720p and 480p, WebM, archive, “instant playback”, remove audio, normalize loudness: tick, start. Each preset becomes its own job, the jobs run one after another.</p><p>The result is a <strong>new, linked version</strong> – the original stays. Only those with the permission may replace the original instead, and only with a single preset.</p>',
    'Nie größer als das Original
Neue Fassung oder Original ersetzen (eigenes Recht)
Website wählt die Fassung je Bildschirmbreite' => 'Never larger than the original
New version or replace the original (own permission)
The website picks the version by screen width',
    'Schneiden' => 'Trim',
    'Zeitleiste mit Vorschaubildern' => 'Timeline with thumbnails',
    '<p>Abspielkopf setzen, teilen (S), Abschnitt anklicken und entfernen – oder an den Rändern ziehen. „Ergebnis abspielen“ überspringt die entfernten Teile.</p><p><strong>Genau</strong> schneidet bildgenau und kodiert neu. <strong>Schnell</strong> kopiert ohne Qualitätsverlust, kann aber nur an Schlüsselbildern beginnen – der Editor zeigt sie und markiert gelb, was dadurch mitkommt.</p>' => '<p>Set the playhead, split (S), click a section and remove it – or drag its edges. “Play result” skips the removed parts.</p><p><strong>Exact</strong> cuts frame-accurately and re-encodes. <strong>Fast</strong> copies without quality loss but can only start at keyframes – the editor shows them and marks in yellow what comes along.</p>',
    'Tastatur: Leertaste, ← →, S, I/O, Entf, ⌘Z
Untertitel werden mitgeschnitten
Ergebnis als neue Fassung' => 'Keyboard: space, ← →, S, I/O, Del, ⌘Z
Subtitles are trimmed along
Result as a new version',
    'Untertitel' => 'Subtitles',
    'Untertitel schreiben – mit Live-Vorschau' => 'Writing subtitles – with live preview',
    '<p>Untertitel, Untertitel für Gehörlose (mit Geräuschen) und Kapitel, je Sprache beliebig viele Spuren. Jede Änderung erscheint sofort im Video.</p><p>VTT- und SRT-Dateien lassen sich laden, auch in UTF-16 oder Windows-1252. Gespeichert wird gesäubertes WebVTT im Medienpool – ohne HTML, ohne Stilblöcke.</p>' => '<p>Subtitles, captions for the deaf and hard of hearing (with sounds) and chapters, any number of tracks per language. Every change shows up in the video right away.</p><p>VTT and SRT files can be loaded, also in UTF-16 or Windows-1252. Saved is sanitized WebVTT in the media pool – no HTML, no style blocks.</p>',
    'Eintrag am Abspielkopf (N)
Anfang und Ende per Knopf setzen
Alles um ein paar Sekunden verschieben' => 'Entry at the playhead (N)
Set start and end with a button
Shift everything by a few seconds',
    'Und außerdem' => 'And also',
    'Poster, schneller Schnitt, Warteschlange' => 'Poster, fast cut, queue',
    'Poster wählen: mit ±1 Bild auf die Stelle genau – ein neues ersetzt das alte überall' => 'Pick a poster: exact to the frame with ±1 frame – a new one replaces the old one everywhere',
    'Schneller Schnitt: Schlüsselbilder auf der Zeitleiste, gelb was mitkommt' => 'Fast cut: keyframes on the timeline, in yellow what comes along',
    'Medienliste: offene Aufträge oben und am Video, live aktualisiert' => 'Media list: open jobs at the top and on the video, updated live',
    'Rechte und Betrieb' => 'Permissions and operation',
    'Wer darf was – und wie läuft das?' => 'Who may do what – and how does it run?',
    'Vorschau, Analyse, Aufträge und Fassungen – für alle mit Zugriff auf die Medienkategorie.' => 'Preview, analysis, jobs and versions – for everyone with access to the media category.',
    'Mit dem Recht video_editor[]: optimieren, schneiden, Poster und Untertitel.' => 'With the permission video_editor[]: optimize, trim, poster and subtitles.',
    'Original ersetzen' => 'Replace original',
    'Nur zusätzlich mit video_editor[replace] – Verwendungen bleiben erhalten.' => 'Only additionally with video_editor[replace] – usages stay intact.',
    'Warteschlange' => 'Queue',
    'Immer nur ein Auftrag gleichzeitig, mit Fortschritt, Abbrechen und erneut Versuchen.' => 'Only one job at a time, with progress, cancel and retry.',
    'Fassungen, Poster und Untertitel auch per Befehl – etwa für viele Videos auf einmal.' => 'Versions, posters and subtitles also by command – e.g. for many videos at once.',
    'Sicher' => 'Secure',
    'ffmpeg nur mit festen Vorlagen und Argumentlisten, keine Shell; keine Inline-Styles im Backend.' => 'ffmpeg only with fixed presets and argument lists, no shell; no inline styles in the backend.',
    'Videos im eigenen Template' => 'Videos in your own template',
    'Ein fertiges <video> mit Poster, Fassungen und Untertiteln – oder die Teile einzeln.' => 'A complete <video> with poster, versions and subtitles – or the parts one by one.',
    'Die Fassungen erscheinen als <source> mit Media-Query: 480p bis 640 px Breite, 720p bis 1280 px, darüber WebM und 1080p.' => 'The versions appear as <source> with a media query: 480p up to 640 px width, 720p up to 1280 px, above that WebM and 1080p.',
    // Video & audio, before/after (NativeCSS components)
    'Vorher/Nachher' => 'Before/after',
    'Ein Regler, zwei Bilder' => 'One slider, two pictures',
    'Den Griff ziehen – oder mit Tab hinspringen und die Pfeiltasten nutzen. Im Kit NativeCSS öffnet sich der Abschnitt beim Hereinscrollen wie ein Vorhang (Abschnitt → Einblend-Effekt).' => 'Drag the handle – or tab to it and use the arrow keys. In the NativeCSS kit the section opens like a curtain as it scrolls in (Section → Reveal effect).',
    'Vorher' => 'Before',
    'Nachher' => 'After',
    'Foto: Curtis Adams, Pexels (Pexels-Lizenz). „Vorher“ ist dasselbe Foto, für das Beispiel flau bearbeitet.' => 'Photo: Curtis Adams, Pexels (Pexels license). “Before” is the same photo, made dull for this example.',
    'Block „Video & Audio“' => 'Block “Video & Audio”',
    'Eigenes Video mit Kapiteln und Untertiteln' => 'Own video with chapters and subtitles',
    'Datei, Untertitel und Kapitel aus dem Medienpool. Im Player Video.js: Kapitel, Untertitel im Menü, Tastatur und Vollbild.' => 'File, subtitles and chapters from the media pool. In the Video.js player: chapters, subtitles in the menu, keyboard and full screen.',
    'Kurzfilm „Vier Stimmungen“ aus der Demo von NativeCSS (MIT).' => 'Short film “Four moods” from the NativeCSS demo (MIT).',
    'Audio' => 'Audio',
    'Podcast, Interview, Musik' => 'Podcast, interview, music',
    'Zwei Audiodateien untereinander, die erste mit Kapiteln.' => 'Two audio files one below the other, the first with chapters.',
    '<p>Instrumentalstücke ohne Sprache. „Gezeiten“: ruhige, wiegende Klangflächen in vier Teilen – Ebbe, Strömung, Flut, Stille. „Morgenrot“: langsam heller werdende Akkorde.</p>' => '<p>Instrumental pieces without speech. “Gezeiten” (Tides): calm, swaying soundscapes in four parts – ebb, current, flood, stillness. “Morgenrot” (Dawn): chords slowly growing brighter.</p>',
    'Musik aus der Demo von NativeCSS (MIT).' => 'Music from the NativeCSS demo (MIT).',
    'Text + Bild' => 'Text + image',
    'Morphing beim Scrollen' => 'Morphing on scroll',
    '<p>Im Kit NativeCSS startet das Bild groß und rückt beim Scrollen zur Seite – der Text erscheint daneben. Wer „Bewegung reduzieren“ eingestellt hat, sieht Bild und Text gleich nebeneinander.</p>' => '<p>In the NativeCSS kit the picture starts large and moves aside as you scroll – the text appears next to it. With “reduce motion”, picture and text simply sit side by side.</p>',
    "Darstellung „Morphing beim Scrollen“ im Block „Text + Bild“\nNur CSS, ohne Skript" => "Display “Morphing on scroll” in the “Text + image” block\nCSS only, no script",
    'Video & Audio' => 'Video & audio',
    'Video mit Morphing' => 'Video with morphing',
    '<p>Im Kit NativeCSS läuft das Video stumm in Schleife – mit Schalter zum Anhalten – und rückt beim Scrollen zur Seite. Bei „Bewegung reduzieren“ bleibt das Standbild neben dem Text.</p>' => '<p>In the NativeCSS kit the video loops silently – with a pause button – and moves aside as you scroll. With “reduce motion” the still image stays next to the text.</p>',
    'Filtern und hervorheben' => 'Filter and highlight',
    'Kategorie je Karte, „Filter nach Kategorie“ am Block – und eine Karte hervorgehoben.' => 'A category per card, “Filter by category” on the block – and one card highlighted.',
    'Struktur' => 'Structure',
    'Seiten und Kategorien im Baum.' => 'Pages and categories in a tree.',
    'Bearbeiten auf der Website' => 'Editing on the website',
    'Texte dort ändern, wo sie stehen.' => 'Change texts where they are.',
    'Medienpool' => 'Media pool',
    'Bilder, Videos, Dokumente.' => 'Images, videos, documents.',
    'Design-Leiste' => 'Design bar',
    'Farben und Schriften live.' => 'Colours and fonts live.',
    'Neu' => 'New',
    'Preisliste' => 'Price list',
    'Wie auf der Speisekarte' => 'Like on a menu',
    'Beispielpreise.' => 'Sample prices.',
    'Hafermilch +0,50 €' => 'Oat milk +0.50 €',
    'Hausgemachte Limonade mit Minze und Zitrone' => 'Home-made lemonade with mint and lemon',
    'Ablauf' => 'Process',
    'Zeitleiste' => 'Timeline',
    'REDAXO erscheint' => 'REDAXO is released',
    'Open Source, seitdem gepflegt von der Community.' => 'Open source, maintained by the community ever since.',
    'Module als Klassen, Composer, PHP 8.5.' => 'Modules as classes, Composer, PHP 8.5.',
    'Heute' => 'Today',
    'Bearbeiten direkt auf der Website.' => 'Editing right on the website.',
    'Stimmen' => 'Voices',
    'Kundenstimmen' => 'Testimonials',
    'Wir ändern Texte in Minuten – genau dort, wo Besucher sie lesen.' => 'We change texts in minutes – right where visitors read them.',
    'Endlich sieht die Redaktion, was sie tut.' => 'At last the editors see what they are doing.',
    'Tabelle' => 'Table',
    'Sortierbar und scrollbar' => 'Sortable and scrollable',
    'Ein Klick auf einen Spaltenkopf sortiert. Ist die Tabelle breiter als der Platz, scrollt sie – mit Schatten an der Kante.' => 'Clicking a column header sorts. If the table is wider than the space, it scrolls – with a shadow at the edge.',
    'Extension Points wie im Core: eine Klasse je Ereignis, angemeldet mit #[AsExtension].' => 'Extension points like in the core: one class per event, registered with #[AsExtension].',
    'Modular und erweiterbar' => 'Modular and extensible',
    'fluid baut nichts um: Vorhandene Module und Templates laufen weiter. Nur wer die eigenen Funktionen von fluid nutzen möchte, passt wenig an.' => 'fluid does not rebuild anything: existing modules and templates keep working. Only those who want fluid’s own features change a little.',
    'Normale REDAXO-Module' => 'Ordinary REDAXO modules',
    'Module von REDAXO 6 laufen ohne Änderung mit – auf der Website bearbeitet in derselben Seitenleiste wie die Elemente.' => 'REDAXO 6 modules work unchanged – edited on the website in the same sidebar as the elements.',
    'Elemente sind Module' => 'Elements are modules',
    'Ein Element ist ein ganz normales REDAXO-Modul mit kleinen Extras von fluid: Text direkt auf der Seite bearbeiten ($this->edit(\'feld\')), Darstellungen zur Auswahl, Hintergrund und Abstände je Abschnitt.' => 'An element is an ordinary REDAXO module with a few extras from fluid: edit text right on the page ($this->edit(\'field\')), layouts to choose from, background and spacing per section.',
    'Eigenes Template' => 'Your own template',
    'Bearbeiten auf der Website klappt mit jedem Template. Für die Elemente und das Design von fluid kommen zwei Zeilen dazu: KitHead::htmlAttributes() und KitHead::render().' => 'Editing on the website works with any template. For fluid’s elements and design, add two lines: KitHead::htmlAttributes() and KitHead::render().',
    'Erweitern wie im Core' => 'Extend like the core',
    'Gestaltung als austauschbares Kit, Erweiterungen über Extension Points und Attribute – so, wie REDAXO 6 selbst erweitert wird.' => 'Design as an exchangeable kit, extensions via extension points and attributes – the way REDAXO 6 itself is extended.',
    'Elemente ansehen' => 'See the elements',
    'Mit fluid' => 'With fluid',
    'Eigenes Template mit den Elementen von fluid' => 'Your own template with fluid’s elements',
    'Zwei Zeilen genügen: KitHead schreibt Titel, SEO-Angaben, Styles und Skripte des Kits – erst wenn die Seite fertig ist, also nur für die Elemente, die sie wirklich nutzt.' => 'Two lines are enough: KitHead writes title, SEO tags, styles and scripts of the kit – once the page is done, so only for the elements it really uses.',
    'Ohne KitHead funktionieren Bearbeiten auf der Website und normale Module trotzdem.' => 'Without KitHead, editing on the website and ordinary modules still work.',
    'Neu · TipTap' => 'New · TipTap',
    '<p>Texte schreibt fluid jetzt mit TipTap – direkt auf der Seite, in der Seitenleiste und im Backend derselbe moderne Editor. Klick in den Text, die Leiste schwebt darüber, Formate erscheinen in der echten Gestaltung.</p>' => '<p>fluid now writes text with TipTap – the same modern editor right on the page, in the sidebar and in the backend. Click into the text, the toolbar floats above it, formats appear in the real design.</p>',
    'Ein Editor für Website, Backend und YForm' => 'One editor for website, backend and YForm',
    'Profile als PHP-Klassen – versioniert im Git' => 'Profiles as PHP classes – versioned in Git',
    'Bestehende Texte bleiben, wie sie sind' => 'Existing texts stay as they are',
    'Zur Meldung' => 'Read the news',
    'TipTap auf GitHub' => 'TipTap on GitHub',
    'TipTap meets fluid' => 'TipTap meets fluid',
    'TipTap, Editor, REDAXO 6' => 'TipTap, editor, REDAXO 6',
    'Der Text-Editor von fluid ist jetzt TipTap: direkt auf der Seite, in der Seitenleiste und im Backend derselbe moderne Editor – mit Profilen als PHP-Klassen.' => 'fluid’s text editor is now TipTap: the same modern editor right on the page, in the sidebar and in the backend – with profiles as PHP classes.',
    '<p class="t-lead">Ein Editor für alles: fluid schreibt Texte jetzt mit <strong>TipTap</strong> – dem Editor, den REDAXO 6 auch im Backend, in YForm und in Modulen nutzt.</p><p>Bisher hatte fluid eine eigene Formatierungsleiste. Sie war gut, aber eben nur in fluid. Jetzt arbeitet überall derselbe Editor: wer ihn im Backend kennt, kennt ihn auf der Website – und umgekehrt. Alles, was TipTap kann, kann fluid ab sofort auch.</p>' => '<p class="t-lead">One editor for everything: fluid now writes text with <strong>TipTap</strong> – the editor REDAXO 6 also uses in the backend, in YForm and in modules.</p><p>So far fluid had its own formatting bar. It was good, but only in fluid. Now the same editor works everywhere: whoever knows it in the backend knows it on the website – and the other way round. Everything TipTap can do, fluid can do as of now.</p>',
    'Direkt auf der Seite' => 'Right on the page',
    'Schreiben, wo der Text steht' => 'Write where the text is',
    '<p>Ein Klick in einen Text, und TipTap startet genau an dieser Stelle. Die Werkzeugleiste schwebt darüber – schlank in einer Zeile, seltene Werkzeuge hinter „⋯“. Hinweis-Box, Dachzeile oder Akzentfarbe erscheinen sofort in der echten Gestaltung der Website – so, wie Besucher sie sehen.</p>' => '<p>One click into a text and TipTap starts right at that spot. The toolbar floats above it – slim on one line, rarely used tools behind “⋯”. Note box, kicker or accent color appear immediately in the real design of the website – the way visitors see them.</p>',
    'Schreibmarke genau dort, wo man klickt' => 'Caret exactly where you click',
    'Formate in der echten Gestaltung des Kits' => 'Formats in the real design of the kit',
    'Seiten und Dateien verlinken mit der Auswahl von fluid' => 'Link pages and files with fluid’s picker',
    'Warum das sinnvoll ist' => 'Why it makes sense',
    'Sechs gute Gründe' => 'Six good reasons',
    'Ein Editor für alles' => 'One editor for everything',
    'Backend, YForm, Module und Website: überall derselbe TipTap. Einmal lernen, überall schreiben.' => 'Backend, YForm, modules and website: the same TipTap everywhere. Learn once, write everywhere.',
    'Profile als PHP-Klassen' => 'Profiles as PHP classes',
    'Das Profil von fluid ist eine Klasse. Ein Projekt überschreibt es mit einer eigenen – versioniert im Git, ohne Abgleich der Datenbank zwischen Stage und Live.' => 'fluid’s profile is a class. A project overrides it with its own – versioned in Git, without syncing the database between stage and live.',
    'Sauberes HTML' => 'Clean HTML',
    'Formate sind CSS-Klassen, nie style-Attribute – die Content-Security-Policy bleibt streng. Der Editor kennt nur die Formate des Kits, der Server bereinigt jede Eingabe.' => 'Formats are CSS classes, never style attributes – the content security policy stays strict. The editor only knows the kit’s formats, the server cleans every input.',
    'Nichts geht verloren' => 'Nothing gets lost',
    'Bestehende Texte bleiben, wie sie sind: Absatzstile, Farben, Häkchen-Listen, Anker an Überschriften und Links auf Seiten.' => 'Existing texts stay as they are: paragraph styles, colors, checklists, heading anchors and links to pages.',
    'Erweiterbar' => 'Extensible',
    'Plugins, Formate per #[AsTiptapStyles], eigene Link-Formate, eigene Seiten- und Medienauswahl – fluid nutzt genau die Schnittstellen, die jedes AddOn nutzen kann.' => 'Plugins, formats via #[AsTiptapStyles], own link formats, own page and media picker – fluid uses exactly the interfaces every addon can use.',
    'Gut für alle' => 'Good for everyone',
    'Was fluid brauchte, steckt jetzt in TipTap selbst: Bearbeiten direkt auf der Seite, Shadow DOM, Auswahl auf der Website. Davon profitiert jedes REDAXO-6-Projekt.' => 'What fluid needed now lives in TipTap itself: editing right on the page, shadow DOM, picker on the website. Every REDAXO 6 project benefits.',
    'In der Seitenleiste' => 'In the sidebar',
    'Derselbe Editor für längere Texte' => 'The same editor for longer texts',
    '<p>Alle Felder eines Elements stehen in der Seitenleiste – formatierter Text mit der vollen Leiste von TipTap, samt Quelltext und Vollbild. Markdown einfügen wird zu Formatierung, Rechtsklick öffnet Menüs für Listen und Links.</p>' => '<p>All fields of an element are in the sidebar – formatted text with TipTap’s full toolbar, including source view and full screen. Pasting Markdown turns into formatting, right-click opens menus for lists and links.</p>',
    'Formate aus Kit und AddOns' => 'Formats from kit and addons',
    'Ein Kit legt seine Formate als kurze Liste in seine kit.php. Andere AddOns und das Projekt melden eigene Formate als Klasse mit #[AsTiptapStyles] an – wie Module mit #[AsModule], mit Kennung.' => 'A kit puts its formats as a short list into its kit.php. Other addons and the project register their own formats as a class with #[AsTiptapStyles] – like modules with #[AsModule], with a key.',
    'Mehr in der Entwickler-Referenz von fluid, Abschnitte „Textformate im Kit“ und „Text-Editor (TipTap)“.' => 'More in fluid’s developer reference, sections “Textformate im Kit” and “Text-Editor (TipTap)”.',
    'Formate aus dem Kit' => 'Formats from the kit',
    'Auszeichnen, was das Kit gestaltet' => 'Mark up what the kit designs',
    '<p>Welche Formate es gibt, bringt das Kit mit: Absatz- und Überschriftenstile, Farben, Listen und Links als Button – jeweils in seiner echten Gestaltung. Was das Kit nicht kennt, verwirft der Editor, auch beim Einfügen aus Word oder von einer anderen Website.</p>' => '<p>Which formats exist comes with the kit: paragraph and heading styles, colors, lists and links as buttons – each in its real design. Whatever the kit doesn’t know, the editor drops, also when pasting from Word or another website.</p>',
    'Kit „fluid“: Hinweis-Boxen, Dachzeile, große Überschrift, Zweitfarbe, Buttons' => 'Kit “fluid”: note boxes, kicker, large heading, second color, buttons',
    'Wechselt das Kit, wechseln die Formate mit' => 'Switch the kit and the formats switch too',
    'Keine style-Attribute, nur Klassen des Kits' => 'No style attributes, only the kit’s classes',
    'Für Kit-Entwickler' => 'For kit developers',
    'Jedes Kit mit eigenen Formaten' => 'Every kit with its own formats',
    '<p>Ein Kit legt seine Formate als kurze Liste in seine <code>kit.php</code> – Klasse und Bezeichnung, mehr nicht. Es erbt die des Eltern-Kits und ergänzt oder streicht einzelne. Das Kit „NativeCSS“ bringt so seine Listen mit Punkten, Strichen, Trennlinien und Schritten mit, dazu die eigenen Buttons.</p>' => '<p>A kit puts its formats as a short list into its <code>kit.php</code> – class and label, nothing more. It inherits those of its parent kit and adds or removes single ones. That is how the kit “NativeCSS” brings its lists with dots, dashes, dividers and steps, plus its own buttons.</p>',
    '<h2 class="h-display">Probieren Sie es aus</h2><p class="t-lead">Dieser Text nutzt die Formate des Kits – in der Demo einfach hineinklicken und ändern.</p><p>Ein Wort in <span class="c-accent">Akzentfarbe</span> oder in der <span class="c-secondary">zweiten Markenfarbe</span>, eine Häkchen-Liste oder ein Link als Button:</p><ul class="check"><li>Formate im Menü „Blockformat“ und „Textformat“</li><li>Listenformat über das Listen-Menü</li><li>Linkformat in der Leiste unter dem Link</li></ul><p class="t-tip">Tipp: Wechseln Sie oben in der Demo das Kit – die Formate wechseln mit.</p><p><a class="btn btn--primary" href="https://github.com/KLXM/fluid">fluid auf GitHub</a> <a class="btn btn--secondary" href="https://github.com/KLXM/tiptap">TipTap auf GitHub</a></p>' => '<h2 class="h-display">Try it out</h2><p class="t-lead">This text uses the kit’s formats – in the demo, just click into it and change it.</p><p>A word in <span class="c-accent">accent color</span> or in the <span class="c-secondary">second brand color</span>, a checklist or a link as a button:</p><ul class="check"><li>Formats in the menus “Blockformat” and “Textformat”</li><li>List format via the list menu</li><li>Link format in the bar below the link</li></ul><p class="t-tip">Tip: switch the kit at the top of the demo – the formats switch too.</p><p><a class="btn btn--primary" href="https://github.com/KLXM/fluid">fluid on GitHub</a> <a class="btn btn--secondary" href="https://github.com/KLXM/tiptap">TipTap on GitHub</a></p>',
    // posts 28.11.2026: all-in-one addon to tool, the fluid story
    'Vom All-in-one-AddOn zum Werkzeug' => 'From all-in-one addon to tool',
    'fluid, fluid plus, AddOns' => 'fluid, fluid plus, addons',
    'fluid konnte fast alles – zu viel für ein AddOn. Jetzt ist es ein schlanker Kern, fluid plus bringt den Rest, und vieles steckt in eigenen AddOns, die jedes REDAXO-6-Projekt nutzen kann.' => 'fluid could do almost everything – too much for one addon. Now it is a lean core, fluid plus brings the rest, and much of it lives in separate addons that any REDAXO 6 project can use.',
    '<p class="t-lead">Nach sieben Wochen konnte fluid fast alles: Bearbeiten auf der Website, Adressen und Domains, SEO, Blog, Suche, Glossar, Karten, Diagramme, Formulare. Genau das war das Problem.</p><h2>Zu viel in einem Paket</h2><p>Ein AddOn, das alles selbst macht, verträgt sich schlecht mit anderen. Wer yrewrite nutzt, hätte zwei Lösungen für Adressen gehabt. Wer nur einen guten Text-Editor oder eine Bildbearbeitung sucht, hätte gleich das ganze Bearbeiten auf der Website installieren müssen. Und vieles, was allen nützt, war in fluid eingesperrt.</p><h2>Der Schnitt</h2><p>Also haben wir angehalten und aufgeräumt. Für jedes Teil stand dieselbe Frage: Gehört es zum Bearbeiten auf der Website – oder kann es auch allein bestehen?</p><ul><li><strong>fluid</strong> ist der Kern: Bearbeiten auf der Website und das Kit-System. Ohne eigenen Rewriter, ohne YForm. Ohne Kit pflegt man einfach die Module und Templates des Projekts.</li><li><strong>fluid plus</strong> bringt alles für komplette Websites: Kits mit Elementen, News, Formulare und Daten mit YForm, Suche, Diagramme, interaktive Bilder, Websites und Domains, MCP-Werkzeuge.</li><li><strong>Eigene AddOns</strong> für alles, was allen nützt. Sie kennen fluid nicht und laufen in jedem REDAXO-6-Projekt. fluid plus bedient sich ihrer – nicht umgekehrt.</li></ul>' => '<p class="t-lead">After seven weeks fluid could do almost everything: editing on the website, addresses and domains, SEO, blog, search, glossary, maps, charts, forms. That was exactly the problem.</p><h2>Too much in one package</h2><p>An addon that does everything itself does not get along well with others. Anyone using yrewrite would have had two solutions for addresses. Anyone looking just for a good text editor or image editing would have had to install the whole on-page editing. And much that is useful to everyone was locked inside fluid.</p><h2>The cut</h2><p>So we stopped and tidied up. Every part faced the same question: does it belong to editing on the website – or can it stand on its own?</p><ul><li><strong>fluid</strong> is the core: editing on the website and the kit system. No rewriter of its own, no YForm. Without a kit you simply maintain the project’s modules and templates.</li><li><strong>fluid plus</strong> brings everything for complete websites: kits with elements, news, forms and data with YForm, search, charts, interactive images, websites and domains, MCP tools.</li><li><strong>Separate addons</strong> for everything that is useful to all. They do not know fluid and run in any REDAXO 6 project. fluid plus makes use of them – not the other way round.</li></ul>',
    'Eigenständig' => 'Standalone',
    'Kompatibel mit fluid – aber nicht darauf angewiesen' => 'Compatible with fluid – but not dependent on it',
    'Ergänzt yrewrite um GEO, Kurzlinks und mehr.' => 'Adds GEO, short links and more to yrewrite.',
    'Der Text-Editor für Backend, YForm und Module – mit Profilen als PHP-Klassen.' => 'The text editor for the backend, YForm and modules – with profiles as PHP classes.',
    'Bilder im Medienpool zuschneiden, drehen und ausrichten, ohne das Original zu verlieren.' => 'Crop, rotate and straighten images in the media pool without losing the original.',
    'Videos kürzen und Vorschaubilder setzen, direkt im Medienpool.' => 'Trim videos and set poster images, right in the media pool.',
    'Begriffe pflegen und auf der Website automatisch erklären.' => 'Maintain terms and explain them automatically on the website.',
    'Die Navigation als Baum typisierter Einträge, dazu Brotkrumen.' => 'The navigation as a tree of typed entries, plus breadcrumbs.',
    '<h2>Der Core zuerst</h2><p>Beim Aufräumen haben wir gelernt: Vieles muss gar nicht in ein AddOn. REDAXO 6 bringt es schon mit.</p><ul><li>Zusatzfelder für Seiten und Kategorien sind <strong>Meta-Schemas</strong> des Cores. fluid zeigt sie auf der Website in den Seiteneinstellungen – auch die von anderen AddOns oder aus dem Projekt.</li><li>Lange Formulare gliedern Elemente mit <code>#[Fieldset]</code> des Cores, als Abschnitte und Reiter in der Seitenleiste.</li><li>Die Reihenfolge der News kommt über <code>ArticleListOrder</code> des Cores – im Backend und auf der Website gleich.</li></ul><h2>Erweitern statt einbauen</h2><p>Was fluid nicht selbst kann, docken andere an: eigene Dialoge wie die Bild- und Videobearbeitung, Aktionen für die Programmierschnittstelle, Selbsttests und Bereiche in den Seiteneinstellungen. fluid plus nutzt genau diese Schnittstellen – jedes andere AddOn kann es auch.</p><h2>Und yrewrite?</h2><p>Adressen, Domains und SEO-Felder kommen von yrewrite. Das eigene Adress-System von fluid entstand, als es yrewrite für REDAXO 6 noch nicht gab; inzwischen ist es abgelöst. routes ergänzt yrewrite um das, was dort fehlt.</p>' => '<h2>The core first</h2><p>While tidying up we learned: much of it does not need an addon at all. REDAXO 6 already brings it.</p><ul><li>Extra fields for pages and categories are the core’s <strong>meta schemas</strong>. fluid shows them on the website in the page settings – including those of other addons or the project.</li><li>Elements structure long forms with the core’s <code>#[Fieldset]</code>, as sections and tabs in the sidebar.</li><li>The order of the news comes from the core’s <code>ArticleListOrder</code> – the same in the backend and on the website.</li></ul><h2>Extend instead of build in</h2><p>What fluid cannot do itself, others plug in: their own dialogs like image and video editing, actions for the programming interface, self-tests and sections in the page settings. fluid plus uses exactly these interfaces – any other addon can do the same.</p><h2>And yrewrite?</h2><p>Addresses, domains and SEO fields come from yrewrite. fluid’s own address system was built when yrewrite did not yet exist for REDAXO 6; it has since been replaced. routes adds to yrewrite what is missing there.</p>',
    'Die fluid-Story: von der Idee bis fluid für REDAXO 6' => 'The fluid story: from the idea to fluid for REDAXO 6',
    'fluid, KLXM Studio, REDAXO 6' => 'fluid, KLXM Studio, REDAXO 6',
    'Erst eine Idee, dann ein eigenes CMS, dann der Weg zu REDAXO: wie KLXM Studio den Anstoß für fluid gab.' => 'First an idea, then a CMS of our own, then the way to REDAXO: how KLXM Studio triggered fluid.',
    '<p class="t-lead">Am Anfang stand eine einfache Idee: Inhalte dort bearbeiten, wo sie stehen – auf der Website, nicht in einem Backend daneben.</p><h2>Die Idee</h2><p>Redaktionen denken in Seiten, nicht in Formularen. Sie wollen einen Text anklicken und ändern, ein Bild austauschen, einen Abschnitt verschieben – und dabei sehen, wie es aussieht. Das Backend bleibt für Technik und Betrieb, die Redaktion bleibt auf der Website.</p><h2>Ein eigenes CMS: KLXM Studio</h2><p>Um die Idee ohne Kompromisse umzusetzen, haben wir ein eigenes CMS gebaut: <strong>KLXM Studio</strong>, ein schlankes Multi-Site-CMS ohne Framework. Bearbeitet wird direkt auf der Website, mit Blockeditor, Entwurf, Versionen und Veröffentlichen. Die Gestaltung kommt aus Kits, ein Style-Editor passt Farben und Schriften an. Seit dem 26. September 2026 ist KLXM Studio öffentlich, unter MIT-Lizenz.</p><h2>Der Auslöser</h2><p>KLXM Studio hat im Alltag mit echten Websites gezeigt, dass das Konzept trägt. Damit war die Frage nicht mehr, ob Bearbeiten auf der Website funktioniert – sondern warum es das für REDAXO nicht gibt. Und REDAXO 6 entsteht gerade neu: Module als Klassen, Felder als Attribute, ein moderner Core. Der richtige Moment.</p><h2>fluid für REDAXO 6</h2><p>Am 8. Oktober 2026 entstand die erste Fassung von fluid. Vieles kam aus KLXM Studio: das Bearbeiten auf der Seite, der Style-Editor, die Kits und ihre Elemente. Neu war der REDAXO-Weg: Jedes Element ist ein echter Slice, jedes Feld ein Attribut des Cores, der Entwurf ist die Arbeitsversion des Cores, die Rechte sind die des Backends.</p><h2>Gewachsen – und wieder geschärft</h2><p>In sieben Wochen kamen über 330 Commits zusammen: Adressen und Domains, SEO, News, Suche, Glossar, Diagramme, YForm auf der Website, TipTap als Text-Editor. Dann kam der Schnitt: fluid wurde wieder schlank, fluid plus bringt den Rest, und vieles steckt jetzt in eigenen AddOns für alle – mehr dazu im Beitrag „Vom All-in-one-AddOn zum Werkzeug“.</p><h2>Wie es weitergeht</h2><p>Das Ziel ist fluid 1.0 zusammen mit REDAXO 6. Für fluid 1.1 ist vorgemerkt, auch gewöhnliche Module direkt auf der Seite zu bearbeiten. Und KLXM Studio entwickelt sich weiter – gute Ideen wandern von dort zu fluid, zuletzt die Gliederung der Element-Formulare in Reiter und Abschnitte.</p>' => '<p class="t-lead">It all started with a simple idea: edit content where it is – on the website, not in a backend next to it.</p><h2>The idea</h2><p>Editors think in pages, not in forms. They want to click a text and change it, swap an image, move a section – and see how it looks while doing so. The backend stays for technology and operations, the editors stay on the website.</p><h2>A CMS of our own: KLXM Studio</h2><p>To put the idea into practice without compromise, we built a CMS of our own: <strong>KLXM Studio</strong>, a lean multi-site CMS without a framework. Editing happens right on the website, with a block editor, drafts, versions and publishing. The look comes from kits, a style editor adjusts colours and fonts. KLXM Studio has been public since 26 September 2026, under the MIT licence.</p><h2>The trigger</h2><p>In everyday use with real websites, KLXM Studio showed that the concept works. So the question was no longer whether editing on the website works – but why REDAXO does not have it. And REDAXO 6 is being rebuilt right now: modules as classes, fields as attributes, a modern core. The right moment.</p><h2>fluid for REDAXO 6</h2><p>The first version of fluid was created on 8 October 2026. Much of it came from KLXM Studio: editing on the page, the style editor, the kits and their elements. What was new was the REDAXO way: every element is a real slice, every field an attribute of the core, the draft is the core’s working version, the permissions are those of the backend.</p><h2>Grown – and sharpened again</h2><p>In seven weeks more than 330 commits came together: addresses and domains, SEO, news, search, glossary, charts, YForm on the website, TipTap as the text editor. Then came the cut: fluid became lean again, fluid plus brings the rest, and much of it now lives in separate addons for everyone – more in the post “From all-in-one addon to tool”.</p><h2>What comes next</h2><p>The goal is fluid 1.0 together with REDAXO 6. For fluid 1.1 we plan to edit ordinary modules right on the page as well. And KLXM Studio keeps evolving – good ideas travel from there to fluid, most recently the structuring of element forms into tabs and sections.</p>',
    // home page as a story (28.11.2026)
    'Bearbeiten. Direkt auf der *Seite.*' => 'Edit. Right on the *page.*',
    'fluid bringt das Bearbeiten auf die Website – für REDAXO 6. Text anklicken, ändern, veröffentlichen. Mit echten Slices, Arbeitsversion und den Rechten aus dem Backend.' => 'fluid brings editing to the website – for REDAXO 6. Click a text, change it, publish. With real slices, the working version and the permissions from the backend.',
    'So funktioniert’s' => 'How it works',
    'Auf GitHub' => 'On GitHub',
    'maps auf GitHub' => 'maps on GitHub',
    'Open Source · MIT
Für REDAXO 6
fluid und fluid plus' => 'Open source · MIT
For REDAXO 6
fluid and fluid plus',
    'Bearbeiten auf der Seite' => 'Editing on the page',
    'Arbeitsversion' => 'Working version',
    'Versionen' => 'Versions',
    'Rechte' => 'Permissions',
    'Kits' => 'Kits',
    'Mehrsprachig' => 'Multilingual',
    'Barrierearm' => 'Accessible',
    'TipTap' => 'TipTap',
    'NativeCSS' => 'NativeCSS',
    'Open Source' => 'Open source',
    'Vier Schritte. Eine geänderte Seite.' => 'Four steps. One changed page.',
    'Anklicken.' => 'Click.',
    '<p>Auf der Website auf „Bearbeiten“ – und jeder Abschnitt zeigt, was sich ändern lässt. Kein Backend, kein Suchen nach der richtigen Seite.</p>' => '<p>Tap “Bearbeiten” on the website – and every section shows what can be changed. No backend, no hunting for the right page.</p>',
    'Tippen.' => 'Type.',
    '<p>Text direkt an der Stelle ändern, wo er steht. TipTap schwebt darüber, die Formate erscheinen in der echten Gestaltung.</p>' => '<p>Change the text right where it is. TipTap floats above it, the formats appear in the real design.</p>',
    'Umstellen.' => 'Rearrange.',
    '<p>Elemente einfügen, verschieben, eine andere Darstellung wählen. Alle Felder stehen in der Seitenleiste – gegliedert in Inhalt, Darstellung und Abschnitt.</p>' => '<p>Insert elements, move them, choose another display. All fields are in the sidebar – structured into content, appearance and section.</p>',
    'Veröffentlichen.' => 'Publish.',
    '<p>Alles landet erst in der Arbeitsversion des Cores. Ein Klick auf „Veröffentlichen“, und Besucher sehen die neue Seite.</p>' => '<p>Everything goes into the core’s working version first. One click on “Veröffentlichen” and visitors see the new page.</p>',
    'Was fluid allein kann.' => 'What fluid does on its own.',
    'Module bleiben Module' => 'Modules stay modules',
    'Elemente sind REDAXO-Module.' => 'Elements are REDAXO modules.',
    'Eine Klasse mit #[AsModule], Feldern als Attributen und output(). Gewöhnliche Module laufen ohne Änderung mit.' => 'A class with #[AsModule], fields as attributes and output(). Ordinary modules work unchanged.',
    'Erst Entwurf, dann live.' => 'Draft first, then live.',
    'Änderungen landen in der Arbeitsversion des Cores. Versionen lassen sich vergleichen und zurückholen.' => 'Changes go into the core’s working version. Versions can be compared and restored.',
    'Rechte wie im Backend.' => 'Permissions like in the backend.',
    'Wer was darf, regeln Rollen und Kategorien des Cores – auf der Website genauso wie im Backend.' => 'Who may do what is set by the core’s roles and categories – on the website just like in the backend.',
    'Lange Formulare, klar gegliedert.' => 'Long forms, clearly structured.',
    'Reiter, Abschnitte mit #[Fieldset] des Cores und Felder, die nur bei Bedarf erscheinen.' => 'Tabs, sections with the core’s #[Fieldset] and fields that only appear when needed.',
    'Text-Editor' => 'Text editor',
    'TipTap überall.' => 'TipTap everywhere.',
    'Derselbe Editor auf der Website, in der Seitenleiste, im Backend und in YForm.' => 'The same editor on the website, in the sidebar, in the backend and in YForm.',
    'Zwei Pakete. Beide frei.' => 'Two packages. Both free.',
    'Keine Preise, keine Lizenzgebühren – beide unter MIT-Lizenz.' => 'No prices, no licence fees – both under the MIT licence.',
    'Installation mit Composer: klxm/fluid für den Kern, klxm/fluid_plus für alles.' => 'Install with Composer: klxm/fluid for the core, klxm/fluid_plus for everything.',
    'Kern' => 'Core',
    'Bearbeiten auf der Website – mit Ihren eigenen Modulen und Templates.' => 'Editing on the website – with your own modules and templates.',
    'Bearbeiten direkt auf der Seite
Arbeitsversion, Versionen, Rechte
Seitenbaum und Seiteneinstellungen
Kit-System
Erweiterbar: Dialoge, Panels, API' => 'Editing right on the page
Working version, versions, permissions
Page tree and page settings
Kit system
Extensible: dialogs, panels, API',
    'Alles drin' => 'All in',
    'Komplett' => 'Complete',
    'Das Startpaket für ganze Websites.' => 'The starter package for whole websites.',
    'Kit NativeCSS mit 31 Elementen
News, Suche, Glossar, Diagramme
Formulare und Daten mit YForm
Websites, Domains und SEO
MCP-Werkzeuge für KI-Assistenten' => 'Kit NativeCSS with 31 elements
News, search, glossary, charts
Forms and data with YForm
Websites, domains and SEO
MCP tools for AI assistants',
    'Elemente für jede Seite.' => 'Elements for every page.',
    'News' => 'News',
    'Beiträge mit Datum, Autor und Schlagworten, sortiert nach Datum.' => 'Posts with date, author and tags, sorted by date.',
    'Formulare in Schritten' => 'Forms in steps',
    'Formulare aus YForm, auf Wunsch in mehreren Schritten.' => 'Forms from YForm, in several steps if you like.',
    'Daten auf der Website' => 'Data on the website',
    'Datensätze anlegen und ändern, ohne ins Backend zu gehen.' => 'Create and change records without going to the backend.',
    'Style-Editor' => 'Style editor',
    'Farben, Schriften und Formen live auf der Seite, mit Kontrastprüfung.' => 'Colours, fonts and shapes live on the page, with a contrast check.',
    'Textformate' => 'Text formats',
    'Die Formate kommen aus dem Kit – in seiner echten Gestaltung.' => 'The formats come from the kit – in its real design.',
    'Video' => 'Video',
    'Videos schneiden, Vorschaubild und Untertitel – direkt im Medienpool.' => 'Trim videos, poster image and subtitles – right in the media pool.',
    'Ihre Inhalte. Ihr Server. Ihr REDAXO.' => 'Your content. Your server. Your REDAXO.',
    'Klein im Kern. Groß im Paket.' => 'Small at the core. Big in the package.',
    'in den Kits von fluid plus' => 'in the kits of fluid plus',
    'Komponenten' => 'Components',
    'von NativeCSS' => 'from NativeCSS',
    'Tests' => 'Tests',
    'für fluid und fluid plus' => 'for fluid and fluid plus',
    'seit dem 8. Oktober 2026' => 'since 8 October 2026',
    'Wie es weitergeht.' => 'What comes next.',
    'Okt. 2026' => 'Oct 2026',
    'Erste Fassung' => 'First version',
    'Bearbeiten auf der Website, Kits und Elemente – aus KLXM Studio nach REDAXO 6 gebracht.' => 'Editing on the website, kits and elements – brought from KLXM Studio to REDAXO 6.',
    'Nov. 2026' => 'Nov 2026',
    'Beta und Schnitt' => 'Beta and the cut',
    'Schlanker Kern, fluid plus für den Rest, eigenständige AddOns für alle.' => 'Lean core, fluid plus for the rest, standalone addons for everyone.',
    'mit REDAXO 6' => 'with REDAXO 6',
    'Die erste stabile Fassung – zusammen mit REDAXO 6.' => 'The first stable version – together with REDAXO 6.',
    'danach' => 'after that',
    'Auch gewöhnliche Module direkt auf der Seite bearbeiten.' => 'Edit ordinary modules right on the page as well.',
    // new structure fluid · plus · REDAXO 6 · News (28.11.2026)
    'Der Kern' => 'The core',
    'Bearbeiten auf der *Website.*' => 'Editing on the *website.*',
    'fluid ist der Kern für REDAXO 6: Bearbeiten direkt auf der Seite – mit Ihren eigenen Modulen und Templates oder mit einem Kit. Schlank, ohne YForm, erweiterbar wie der Core.' => 'fluid is the core for REDAXO 6: editing right on the page – with your own modules and templates or with a kit. Lean, without YForm, extensible like the core.',
    'Bearbeiten ansehen' => 'See editing',
    'composer require klxm/fluid
MIT-Lizenz
Mit oder ohne Kit' => 'composer require klxm/fluid
MIT licence
With or without a kit',
    'Text anklicken und ändern, Elemente einfügen, verschieben, kopieren – mit Vorschau beim Tippen.' => 'Click a text and change it, insert, move and copy elements – with a preview while typing.',
    'Arbeitsversion und Versionen' => 'Working version and versions',
    'Alles landet erst in der Arbeitsversion des Cores. Versionen vergleichen und zurückholen.' => 'Everything goes into the core’s working version first. Compare and restore versions.',
    'Rechte wie im Backend' => 'Permissions like in the backend',
    'Rollen, Kategorien und Module des Cores gelten auch auf der Website.' => 'The core’s roles, categories and modules apply on the website too.',
    'Seitenbaum und Seiteneinstellungen' => 'Page tree and page settings',
    'Seiten anlegen, verschieben, online stellen. Zusatzfelder kommen als Meta-Schemas des Cores.' => 'Create, move and publish pages. Extra fields come as the core’s meta schemas.',
    'Ihre Module' => 'Your modules',
    'Gewöhnliche Module von REDAXO 6 laufen ohne Änderung mit – in derselben Seitenleiste.' => 'Ordinary REDAXO 6 modules work unchanged – in the same sidebar.',
    'Gestaltung als austauschbares Kit – oder gar keins, dann gelten Ihre Templates.' => 'Design as an exchangeable kit – or none at all, then your templates apply.',
    'Eigene Dialoge, Bereiche in den Seiteneinstellungen, API-Aktionen und Selbsttests – per Attribut.' => 'Own dialogs, sections in the page settings, API actions and self-tests – via attributes.',
    'Derselbe Text-Editor auf der Website, im Backend und in YForm.' => 'The same text editor on the website, in the backend and in YForm.',
    '<h2>Mit oder ohne Kit</h2><p>Ohne Kit bearbeitet fluid die Module und Templates Ihres Projekts – so, wie sie sind. Mit einem Kit kommen fertige Elemente, ein Style-Editor und eine durchgestaltete Website dazu. Die Kits stecken in <a href="/plus">fluid plus</a>.</p><h2>Installation</h2><pre><code>composer require klxm/fluid</code></pre><p>fluid braucht nur REDAXO 6 und TipTap. Empfohlen ist yrewrite für Adressen und SEO-Felder – sonst gelten die Adressen des Cores. Mehr zur Einrichtung unter <a href="/fluid-projekt">fluid-Projekt</a>.</p>' => '<h2>With or without a kit</h2><p>Without a kit, fluid edits your project’s modules and templates – as they are. With a kit you get ready-made elements, a style editor and a fully designed website. The kits are part of <a href="/plus">fluid plus</a>.</p><h2>Installation</h2><pre><code>composer require klxm/fluid</code></pre><p>fluid only needs REDAXO 6 and TipTap. yrewrite is recommended for addresses and SEO fields – otherwise the core’s addresses apply. More about the setup under <a href="/fluid-projekt">fluid project</a>.</p>',
    'Erweitern' => 'Extending',
    'Erweitern wie im Core.' => 'Extend like the core.',
    'Was fluid nicht selbst kann, docken andere an – mit Attributen, wie REDAXO 6 Module und Templates anmeldet.' => 'What fluid cannot do itself, others plug in – with attributes, just as REDAXO 6 registers modules and templates.',
    'Schnittstellen' => 'Interfaces',
    'Andocken statt einbauen.' => 'Plug in instead of building in.',
    'fluid plus nutzt genau diese Schnittstellen – jedes andere AddOn kann es auch.' => 'fluid plus uses exactly these interfaces – any other addon can do the same.',
    'Eigene Dialoge im Editor, z. B. die Bild- und Videobearbeitung.' => 'Own dialogs in the editor, e.g. image and video editing.',
    'Bereiche in den Seiteneinstellungen – aus den Meta-Schemas des Cores.' => 'Sections in the page settings – from the core’s meta schemas.',
    'Eigene Aktionen für die Programmierschnittstelle des Editors.' => 'Own actions for the editor’s programming interface.',
    'Eigene Prüfungen im Selbsttest von fluid.' => 'Own checks in fluid’s self-test.',
    'Ein Kit mit Elementen, Ansichten und Design – als Klasse oder eigenes Paket.' => 'A kit with elements, views and design – as a class or its own package.',
    'Felder' => 'Fields',
    '#[Fieldset] des Cores für Abschnitte, #[Design] für den Reiter „Darstellung“, #[VisibleIf] für Felder nur bei Bedarf.' => 'The core’s #[Fieldset] for sections, #[Design] for the “Appearance” tab, #[VisibleIf] for fields only when needed.',
    '<h2>Ein Bereich in den Seiteneinstellungen</h2><p>Ein Meta-Schema des Cores reicht – fluid zeigt es auf der Website, das Backend beim Artikel:</p><pre><code>#[AsMetaSchema(MetaEntity::Article)]
#[AsFluidPanel(label: \'Veranstaltung\')]
final class EventMeta extends MetaSchema
{
    #[DatePicker(\'Datum\')]
    public ?DateTimeImmutable $date = null;

    #[Text(\'Ort\')]
    public string $place = \'\';
}</code></pre><p>Mehr in der Erweiterungs-API von fluid (docs/erweiterungs-api.md).</p>' => '<h2>A section in the page settings</h2><p>One of the core’s meta schemas is enough – fluid shows it on the website, the backend at the article:</p><pre><code>#[AsMetaSchema(MetaEntity::Article)]
#[AsFluidPanel(label: \'Event\')]
final class EventMeta extends MetaSchema
{
    #[DatePicker(\'Date\')]
    public ?DateTimeImmutable $date = null;

    #[Text(\'Place\')]
    public string $place = \'\';
}</code></pre><p>More in fluid’s extension API (docs/erweiterungs-api.md).</p>',
    'Die ganze *Website.*' => 'The whole *website.*',
    'fluid plus bringt alles, was eine komplette Website braucht: Kits mit Elementen, News, Formulare und Daten, Suche, Websites und Domains. Gebaut auf fluid – und auf eigenständigen AddOns, die jedes REDAXO-Projekt nutzen kann.' => 'fluid plus brings everything a complete website needs: kits with elements, news, forms and data, search, websites and domains. Built on fluid – and on standalone addons that any REDAXO project can use.',
    'composer require klxm/fluid_plus
MIT-Lizenz
Kit NativeCSS inklusive' => 'composer require klxm/fluid_plus
MIT licence
Kit NativeCSS included',
    'Was dazukommt.' => 'What it adds.',
    'Kits und Elemente' => 'Kits and elements',
    '31 Elemente im Kit NativeCSS, vom Einstieg bis zur Preisliste – mit Storytelling beim Scrollen.' => '31 elements in the kit NativeCSS, from the intro to the price list – with scroll storytelling.',
    'Abschnitte und Spalten' => 'Sections and columns',
    'Hintergründe, Spalten, Raster und Kacheln – direkt auf der Seite.' => 'Backgrounds, columns, grids and tiles – right on the page.',
    'Beiträge mit Datum, Autor und Schlagworten, sortiert nach Datum, mit RSS.' => 'Posts with date, author and tags, sorted by date, with RSS.',
    'Formulare und Daten' => 'Forms and data',
    'Formulare in Schritten, Listen, Detailseiten und Datensätze auf der Website – mit YForm.' => 'Forms in steps, lists, detail pages and records on the website – with YForm.',
    'Website-Suche mit Tippfehler-Toleranz, ohne externe Dienste.' => 'Website search tolerant of typos, without external services.',
    'Balken, Linie, Torte – von Hand oder live aus Daten.' => 'Bars, lines, pies – by hand or live from data.',
    'Video-Element, Hintergrundvideo und Videobearbeitung im Medienpool.' => 'Video element, background video and video editing in the media pool.',
    'Domains, Sitemap und SEO-Felder mit yrewrite.' => 'Websites, domains, redirects, sitemap and page head with yrewrite.',
    'Glossar' => 'Glossary',
    'MCP-Werkzeuge' => 'MCP tools',
    'KI-Assistenten lesen und pflegen Inhalte – mit denselben Rechten wie die Redaktion.' => 'AI assistants read and maintain content – with the same permissions as the editors.',
    'Gebaut auf AddOns für alle.' => 'Built on addons for everyone.',
    'fluid plus bedient sich dieser AddOns – sie kennen fluid nicht und laufen in jedem REDAXO-6-Projekt.' => 'fluid plus makes use of these addons – they do not know fluid and run in any REDAXO 6 project.',
    'Der Text-Editor für Backend, YForm und Module.' => 'The text editor for the backend, YForm and modules.',
    'Bilder zuschneiden, drehen und ausrichten.' => 'Crop, rotate and straighten images.',
    'Videos kürzen, Vorschaubild und Untertitel.' => 'Trim videos, poster image and subtitles.',
    'Glossar als YForm-Tabelle mit Erklärungen auf der Website.' => 'Glossary as a YForm table with explanations on the website.',
    'Die Navigation als Baum typisierter Einträge.' => 'The navigation as a tree of typed entries.',
    '<h2>fluid oder fluid plus?</h2><p><strong>fluid</strong>, wenn Sie eigene Module und Templates haben und sie auf der Website pflegen wollen. <strong>fluid plus</strong>, wenn eine ganze Website aus einem Guss entstehen soll – mit Kits, Elementen und allem drumherum.</p><h2>Installation</h2><pre><code>composer require klxm/fluid_plus</code></pre><p>fluid plus ist das volle Paket: fluid, yrewrite, YForm, TipTap, Navigation, Alternativtexte, Glossar, Bild- und Video-Editor und routes kommen mit.</p>' => '<h2>fluid or fluid plus?</h2><p><strong>fluid</strong> if you have your own modules and templates and want to maintain them on the website. <strong>fluid plus</strong> if a whole website should come from one piece – with kits, elements and everything around them.</p><h2>Installation</h2><pre><code>composer require klxm/fluid_plus</code></pre><p>fluid plus is the full package: fluid, yrewrite, YForm, TipTap, navigation, alt texts, glossary, image and video editor and routes come along.</p>',
    'NativeCSS: CSS, das der Browser schon kann' => 'NativeCSS: CSS the browser already knows',
    'NativeCSS, CSS, Kits' => 'NativeCSS, CSS, kits',
    'Das Designsystem hinter dem Kit von fluid plus: modernes CSS ohne Build-Schritt, barrierefrei von Grund auf – und mit Storytelling, das ohne JavaScript-Bibliothek auskommt.' => 'The design system behind the kit of fluid plus: modern CSS without a build step, accessible from the ground up – and with storytelling that needs no JavaScript library.',
    '<p class="t-lead">Diese Website sieht so aus, wie sie aussieht, weil der Browser heute fast alles selbst kann. NativeCSS nutzt genau das.</p><h2>Was NativeCSS ist</h2><p>NativeCSS ist ein Designsystem aus reinem, modernem CSS. Kein Sass, kein Bundler, kein Build-Schritt: <code>@import</code> und Cascade Layers regeln die Reihenfolge, ein einziges Token-System liefert alle Werte. Schriften und Abstände sind fließend, Komponenten reagieren mit Container Queries auf ihren Platz statt auf die Bildschirmbreite, und hell und dunkel kommen mit <code>light-dark()</code>. Barrierefreiheit ist in jedem Baustein eingebaut, nicht nachgerüstet. NativeCSS steht unter MIT-Lizenz auf <a href="https://github.com/skerbis/nativecss">GitHub</a>.</p><h2>Warum fluid es nutzt</h2><p>Das Kit „NativeCSS“ in fluid plus baut Seitenrahmen und Elemente mit NativeCSS. Geladen wird nur, was eine Seite braucht: Ein Laufband bringt sein CSS mit, eine Seite ohne Laufband nicht. Die Farben, Schriften und Formen aus dem Style-Editor von fluid werden zu Tokens von NativeCSS – ein Wechsel der Design-Vorlage färbt alles um.</p>' => '<p class="t-lead">This website looks the way it does because today the browser can do almost everything itself. NativeCSS uses exactly that.</p><h2>What NativeCSS is</h2><p>NativeCSS is a design system made of pure, modern CSS. No Sass, no bundler, no build step: <code>@import</code> and cascade layers set the order, one token system supplies all values. Type and spacing are fluid, components respond to their space with container queries instead of the screen width, and light and dark come with <code>light-dark()</code>. Accessibility is built into every component, not added later. NativeCSS is MIT-licensed on <a href="https://github.com/skerbis/nativecss">GitHub</a>.</p><h2>Why fluid uses it</h2><p>The kit “NativeCSS” in fluid plus builds the page frame and the elements with NativeCSS. Only what a page needs is loaded: a marquee brings its CSS, a page without a marquee does not. The colours, fonts and shapes from fluid’s style editor become NativeCSS tokens – switching the design preset recolours everything.</p>',
    'Auf dieser Website' => 'On this website',
    'Storytelling aus CSS.' => 'Storytelling from CSS.',
    'Scroll-getriebene Effekte mit animation-timeline – ohne JavaScript-Bibliothek. Bei „Bewegung reduzieren“ steht alles still und bleibt lesbar.' => 'Scroll-driven effects with animation-timeline – without a JavaScript library. With “reduce motion” everything stands still and stays readable.',
    'Gestapelte Karten' => 'Stacked cards',
    'Karten gleiten beim Scrollen übereinander – auf der Startseite „Was fluid allein kann“.' => 'Cards slide over each other while scrolling – on the home page “What fluid does on its own”.',
    'Querlauf' => 'Sideways scroll',
    'Eine Reihe läuft beim Scrollen seitwärts durch.' => 'A row moves sideways while you scroll.',
    'Aufdecken' => 'Reveal',
    'Ein Satz erscheint Wort für Wort.' => 'A sentence appears word by word.',
    'Fließender Hintergrund' => 'Flowing background',
    'Weiche, treibende Farbfelder hinter einem Abschnitt – nur mit transform.' => 'Soft drifting colour fields behind a section – with transform only.',
    'Laufband, Zähler, Zeitleiste' => 'Marquee, counter, timeline',
    'Laufendes Band, hochzählende Zahlen und der Fahrplan.' => 'Running band, counting figures and the roadmap.',
    'Scrollytelling' => 'Scrollytelling',
    'Ein Bild bleibt stehen, der Text daneben erzählt weiter.' => 'An image stays put while the text beside it tells the story.',
    '<h2>Eine Familie</h2><p>Der Schriftzug von fluid folgt dem von NativeCSS: Schreibschrift für den Namen, bei fluid plus dazu „plus“ fett. fluid in Orange, fluid plus im Blau von NativeCSS.</p>' => '<h2>One family</h2><p>fluid’s word mark follows that of NativeCSS: script for the name, for fluid plus a bold “plus” as well. fluid in orange, fluid plus in the blue of NativeCSS.</p>',
    'So funktionieren News' => 'How news works',
    'Eine Menüseite wird zum News-Bereich, ihre Seiten zu Beiträgen – mit Datum, Autor und Schlagworten.' => 'A menu page becomes a news area, its pages become posts – with date, author and tags.',
    '<h2>In drei Schritten</h2><ol><li>Bei einer Menüseite in den Seiteneinstellungen „News-Bereich“ anhaken.</li><li>Dort das Element „Beiträge“ einfügen.</li><li>„+ Neuer Beitrag“ – Titel eingeben, schreiben, veröffentlichen.</li></ol><p>Datum, Autor und Schlagworte stehen in den Seiteneinstellungen des Beitrags, im Backend beim Artikel. Neue Beiträge bekommen das heutige Datum und Ihren Namen. Sortiert wird nach Datum, neueste zuerst – im Backend genauso wie auf der Website. Teaserbild und Kurztext sind das Bild für soziale Netzwerke und die Beschreibung für Suchmaschinen.</p>' => '<h2>In three steps</h2><ol><li>On a menu page, tick “News area” in the page settings.</li><li>Insert the element “Posts” there.</li><li>“+ New post” – enter a title, write, publish.</li></ol><p>Date, author and tags are in the page settings of the post, in the backend at the article. New posts get today’s date and your name. They are sorted by date, newest first – in the backend just like on the website. Teaser image and short text are the image for social networks and the description for search engines.</p>',
    'Mehr zu fluid' => 'More about fluid',
    'Mehr zu fluid plus' => 'More about fluid plus',
    // new structure fluid · plus · REDAXO 6 · News (28.11.2026)
    '<h2>Mit oder ohne Kit</h2><p>Ohne Kit bearbeitet fluid die Module und Templates Ihres Projekts – so, wie sie sind. Mit einem Kit kommen fertige Elemente, ein Style-Editor und eine durchgestaltete Website dazu. Die Kits stecken in <a href="/plus">fluid plus</a>.</p><p>fluid braucht nur REDAXO 6 und TipTap. Empfohlen ist yrewrite für Adressen und SEO-Felder – sonst gelten die Adressen des Cores. Mehr zur Einrichtung unter <a href="/fluid-projekt">fluid-Projekt</a>.</p>' => '<h2>With or without a kit</h2><p>Without a kit, fluid edits your project’s modules and templates – as they are. With a kit you get ready-made elements, a style editor and a fully designed website. The kits are part of <a href="/plus">fluid plus</a>.</p><p>fluid only needs REDAXO 6 and TipTap. yrewrite is recommended for addresses and SEO fields – otherwise the core’s addresses apply. More about the setup under <a href="/fluid-projekt">fluid project</a>.</p>',
    'Ein Bereich in den Seiteneinstellungen' => 'A section in the page settings',
    '<p>Ein Meta-Schema des Cores reicht – fluid zeigt es auf der Website in den Seiteneinstellungen, das Backend beim Artikel. Mehr in der Erweiterungs-API von fluid (docs/erweiterungs-api.md).</p>' => '<p>One of the core’s meta schemas is enough – fluid shows it on the website in the page settings, the backend at the article. More in fluid’s extension API (docs/erweiterungs-api.md).</p>',
    '<h2>fluid oder fluid plus?</h2><p><strong>fluid</strong>, wenn Sie eigene Module und Templates haben und sie auf der Website pflegen wollen. <strong>fluid plus</strong>, wenn eine ganze Website aus einem Guss entstehen soll – mit Kits, Elementen und allem drumherum.</p><p>fluid plus ist das volle Paket: fluid, yrewrite, YForm, TipTap, Navigation, Alternativtexte, Glossar, Bild- und Video-Editor und routes kommen mit.</p>' => '<h2>fluid or fluid plus?</h2><p><strong>fluid</strong> if you have your own modules and templates and want to maintain them on the website. <strong>fluid plus</strong> if a whole website should come from one piece – with kits, elements and everything around them.</p><p>fluid plus is the full package: fluid, yrewrite, YForm, TipTap, navigation, alt texts, glossary, image and video editor and routes come along.</p>',
    'fluid in 90 Sekunden' => 'fluid in 90 seconds',
    // post: columns (28.11.2026)
    'Spalten? Gelöst. REDAXO pur.' => 'Columns? Solved. Pure REDAXO.',
    'Layout, Spalten, Module' => 'layout, columns, modules',
    'Mehrspaltige Layouts in REDAXO – ohne Wrapper-Modul, ohne Sonder-Elemente. Die Inhalte der Spalten sind echte Slices, im Backend wie auf der Website.' => 'Multi-column layouts in REDAXO – without a wrapper module, without special elements. The contents of the columns are real slices, in the backend as on the website.',
    '<p class="t-lead">Zwei Spalten in REDAXO – das hieß bisher meistens Klammern bauen: ein Modul „Spalte öffnen“, die Inhalte, ein Modul „Spalte schließen“. Oder ein Riesen-Modul mit eigenen Feldern für jede Spalte. fluid löst das anders. Und zwar mit REDAXO selbst.</p><h2>Die Idee</h2><p>Ein Element <strong>Layout (Spalten)</strong> legt die Aufteilung fest: ½ + ½, ⅔ + ⅓, drei oder vier Spalten, dazu Ausrichtung und Abstand. Die Inhalte sind einfach die Slices direkt danach – jeder bekommt nur eine <strong>Spaltennummer</strong>. Kein Wrapper, kein Ende-Modul, keine verschachtelten Daten. Die Reihenfolge ist die Reihenfolge des Cores.</p><h2>Was in eine Spalte darf</h2><p>Jedes Element mit <code>nestable: true</code> – Text, Bild, Diagramm, Zitat, Kennzahlen oder Ihre eigenen. Und weil fluid-Elemente REDAXO-Module sind, ist auch das kein Sonderfall: Es sind Module mit einer Klasse, Feldern als Attributen und <code>output()</code>.</p>' => '<p class="t-lead">Two columns in REDAXO – up to now that mostly meant building brackets: a module “open column”, the contents, a module “close column”. Or one giant module with its own fields for every column. fluid solves it differently. With REDAXO itself.</p><h2>The idea</h2><p>An element <strong>Layout (columns)</strong> sets the split: ½ + ½, ⅔ + ⅓, three or four columns, plus alignment and gap. The contents are simply the slices right after it – each one only gets a <strong>column number</strong>. No wrapper, no end module, no nested data. The order is the core’s order.</p><h2>What may go into a column</h2><p>Every element with <code>nestable: true</code> – text, image, chart, quote, key figures or your own. And since fluid elements are REDAXO modules, that is no special case either: they are modules with a class, fields as attributes and <code>output()</code>.</p>',
    'Auf der Website' => 'On the website',
    'Spalten sehen, Spalten ziehen.' => 'See columns, drag columns.',
    '<p>Im Bearbeiten-Modus zeigt jede Spalte ihren Rahmen. Die Leiste nennt den Weg – „Layout › Spalte 2/2 · Diagramm“. Die Breite der Spalten zieht man direkt mit dem Greifer zwischen ihnen.</p>' => '<p>In edit mode every column shows its frame. The bar names the path – “Layout › Column 2/2 · Chart”. The column width is dragged right with the handle between them.</p>',
    '„+ Block in diese Spalte“ in jeder Spalte
Greifer für die Breite
Verschieben, kopieren, online stellen – je Element' => '“+ Block in this column” in every column
Handle for the width
Move, copy, publish – per element',
    'Dieselben Spalten. Dieselben Slices.' => 'The same columns. The same slices.',
    '<p>Im Backend stehen die Inhalte im Layout nebeneinander – jeder mit den Knöpfen des Cores: editieren, löschen, online, verschieben. „+ Block in Spalte 1“ fügt direkt in die richtige Spalte ein.</p>' => '<p>In the backend the contents sit side by side in the layout – each with the core’s buttons: edit, delete, online, move. “+ Block in column 1” inserts right into the right column.</p>',
    'Kein eigenes Backend, keine Sondermaske
Rechte wie bei jedem Modul
Versionen und Arbeitsversion des Cores' => 'No backend of its own, no special form
Permissions like any module
The core’s versions and working version',
    'Darunter' => 'Underneath',
    'REDAXO pur.' => 'Pure REDAXO.',
    '<p>Ein Klick auf „Baum“ zeigt, was wirklich gespeichert ist: das Layout, darunter ganz normale Slices – „Spalte 1/2 im Layout ½ + ½“. Eine flache Liste, wie REDAXO sie immer kannte.</p>' => '<p>One click on “Tree” shows what is really stored: the layout, then perfectly ordinary slices – “Column 1/2 in layout ½ + ½”. A flat list, as REDAXO has always known it.</p>',
    '<h2>Ohne fluid plus? So geht’s.</h2><p>In den Kits von fluid plus ist alles fertig: das Element „Layout (Spalten)“, das CSS und Spalten-fähige Elemente. Mit fluid allein – ohne Kit, mit Ihren eigenen Templates – reichen drei Dateien: ein Layout-Element, ein Element, das in Spalten darf, und ein paar Zeilen CSS für das Raster.</p>' => '<h2>Without fluid plus? Here’s how.</h2><p>In the kits of fluid plus everything is ready: the element “Layout (columns)”, the CSS and elements that can go into columns. With fluid alone – without a kit, with your own templates – three files are enough: a layout element, an element that may go into columns and a few lines of CSS for the grid.</p>',
    'Drei Dateien, fertig.' => 'Three files, done.',
    'Getestet mit fluid ohne fluid plus: Layout-Element mit BareKit, ein eigenes Element mit nestable und das Raster als CSS.' => 'Tested with fluid without fluid plus: layout element with BareKit, an element of your own with nestable and the grid as CSS.',
    'Nach dem Anlegen: composer dump-autoload und php bin/console cache:clear. Das CSS gehört in das Stylesheet Ihres Templates.' => 'After creating them: composer dump-autoload and php bin/console cache:clear. The CSS goes into your template’s stylesheet.',
    '<p>Das war’s. Das Layout-Element bringt Felder, Ausgabe und Bearbeitung mit – auf der Website und im Backend. Mehr Beispiele mit Hintergründen, Karten und vier Spalten zeigt die Seite <a href="/abschnitte-spalten">Abschnitte & Spalten</a>.</p>' => '<p>That’s it. The layout element brings fields, output and editing – on the website and in the backend. More examples with backgrounds, cards and four columns are on the page <a href="/abschnitte-spalten">Sections & columns</a>.</p>',
    // page „News als Datensätze“ and the records of rex_fluid_news
    'News als Datensätze' => 'News as records',
    'Dasselbe Element wie unter News – nur kommen die Beiträge hier aus einer YForm-Tabelle statt aus Seiten. Entwurf, geplant und Versionen liefert fluid für jede Tabelle.' => 'The same element as under News – only here the posts come from a YForm table instead of pages. Draft, scheduled and versions come from fluid, for any table.',
    'Seiten oder Datensätze?' => 'Pages or records?',
    '<ul><li><strong>Seiten</strong> (<a href="/news">News</a>): Arbeitsversion bis „Veröffentlichen“, Sprachen des Cores, Spalten, Rechte je Kategorie.</li><li><strong>Datensätze</strong> (diese Seite): bleiben aus der Struktur heraus, echte Spalten für Datum und Schlagworte, Import und API, Status mit Planung, Versionen bei jedem Speichern.</li></ul><p>Beides zeigt das Element „Beiträge“ – die Quelle wählt die Redaktion in der Seitenleiste.</p>' => '<ul><li><strong>Pages</strong> (<a href="/en/news">News</a>): working version until “Publish”, the core’s languages, columns, permissions per category.</li><li><strong>Records</strong> (this page): stay out of the structure, real columns for date and tags, import and API, status with scheduling, versions on every save.</li></ul><p>Both are shown by the element “Posts” – the editors choose the source in the sidebar.</p>',
    'Beiträge müssen keine Seiten sein: Eine YForm-Tabelle der Art „News“ trägt Titel, Datum, Schlagworte und Blöcke – und bleibt trotzdem auf der Website bearbeitbar.' => 'Posts don’t have to be pages: a YForm table of the kind “News” holds title, date, tags and blocks – and is still edited right on the website.',
    '<h2>Zwei Wege, ein Element</h2><p>Das Element „Beiträge“ zeigt entweder die Seiten eines News-Bereichs oder die Einträge einer News-Tabelle. Beide Wege laufen nebeneinander.</p><h2>Wann welcher Weg?</h2><p>Seiten haben Arbeitsversion, Sprachen und Spalten. Datensätze bleiben aus der Struktur heraus, lassen sich filtern, importieren und über eine API pflegen.</p>' => '<h2>Two ways, one element</h2><p>The element “Posts” shows either the pages of a news area or the entries of a news table. Both ways run side by side.</p><h2>Which way when?</h2><p>Pages have a working version, languages and columns. Records stay out of the structure and can be filtered, imported and maintained via an API.</p>',
    'Status, geplant, Versionen – für jede Tabelle' => 'Status, scheduled, versions – for any table',
    'Das Feld „Status“ aus fluid macht jede YForm-Tabelle redaktionsfähig: Entwurf, Online, geplant ab einem Datum – und jede Änderung bleibt als Version erhalten.' => 'fluid’s field “Status” makes any YForm table ready for editors: draft, online, scheduled from a date – and every change is kept as a version.',
    '<p>Mit <code>FluidStatus::new(&quot;status&quot;)-&gt;scheduledBy(&quot;date&quot;)</code> sehen Besucher nur veröffentlichte Einträge. Die Redaktion sieht Entwürfe markiert, schaltet sie auf der Website frei und holt frühere Stände zurück.</p>' => '<p>With <code>FluidStatus::new(&quot;status&quot;)-&gt;scheduledBy(&quot;date&quot;)</code> visitors only see published entries. Editors see drafts marked, publish them on the website and bring back earlier states.</p>',
    'Neuer Eintrag direkt auf der Website' => 'New entry right on the website',
    'Im Bearbeiten-Modus legt „+ Neuer Beitrag“ einen Datensatz an und öffnet ihn: Titel, Kurztext, Datum und Bild direkt auf der Seite, der Inhalt als Blöcke.' => 'In edit mode “+ New post” creates a record and opens it: title, short text, date and image right on the page, the content as blocks.',
    '<p>Ins Backend muss dafür niemand. Die Rechte kommen aus YForm: Wer die Tabelle bearbeiten darf, darf auch ihre Einträge auf der Website ändern.</p>' => '<p>Nobody has to go to the backend for it. Permissions come from YForm: whoever may edit the table may also change its entries on the website.</p>',
    'Geplant: erscheint erst im Dezember' => 'Scheduled: appears in December',
    'Online, aber mit späterem Datum: Besucher sehen diesen Beitrag erst ab dem 15. Dezember.' => 'Online, but with a later date: visitors only see this post from 15 December.',
    'Entwurf – nur die Redaktion sieht ihn, markiert.' => 'Draft – only editors see it, marked.',
    // addresses (yrewrite)
    'Seiten bekommen ihre Adressen von yrewrite. Für Datensätze legst du fest, welche Adresse gilt – als Klasse oder im Backend.' => 'Pages get their addresses from yrewrite. For records you decide which address applies – as a class or in the backend.',
    '<p class="t-warn"><strong>In Entwicklung:</strong> REDAXO 6 entsteht im Branch 6.x von redaxo/core. Die Beispiele entsprechen dem Stand vom Dezember 2026 – Namen und Details können sich bis zur Veröffentlichung noch ändern.</p><h3>Seiten: yrewrite</h3><p>Adressen, Domains, Sprachpräfix, Weiterleitungen, <code>sitemap.xml</code> und <code>robots.txt</code> kommen von <a href="https://github.com/yakamara/yrewrite">yrewrite</a>. Das Präfix der bevorzugten Sprache lässt sich in der Domain ausblenden – dann heißt es <code>/leistungen/</code> statt <code>/de/leistungen/</code>. Ändert sich eine Adresse, leitet yrewrite die alte auf Wunsch weiter (Einstellung der Domain).</p><h3>SEO auf der Website</h3><p>Titel, Beschreibung, Bild, „nicht indexieren“, kanonische und eigene Adresse stehen in den Seiteneinstellungen auf der Website. fluid schreibt in die Felder von yrewrite, es gelten dessen Rechte. yrewrite speichert diese Angaben je Seite, sie gelten für alle Sprachen.</p><h3>Datensätze</h3><p>fluid schreibt selbst keine Adressen um. Ein Datensatz steht unter der Adresse seiner Seite mit <code>?eintrag=5</code>. Kennt ein Rewriter schönere Adressen, sagst du es fluid – Menü, Links, Seitenkopf, Sitemap und Editor nutzen sie dann überall.</p><p><strong>Vorläufig:</strong> Diese Schemata sind vorläufig: Sie gelten, bis es für REDAXO 6 eine allgemeine Lösung gibt – bevorzugt das URL-AddOn. Dann wird fluid darauf umgestellt.</p>' => '<p class="t-warn"><strong>In development:</strong> REDAXO 6 is being built in branch 6.x of redaxo/core. The examples reflect December 2026 – names and details may still change until the release.</p><h3>Pages: yrewrite</h3><p>Addresses, domains, language prefix, redirects, <code>sitemap.xml</code> and <code>robots.txt</code> come from <a href="https://github.com/yakamara/yrewrite">yrewrite</a>. The prefix of the preferred language can be hidden in the domain – it is then <code>/leistungen/</code> instead of <code>/de/leistungen/</code>. When an address changes, yrewrite redirects the old one if you like (setting of the domain).</p><h3>SEO on the website</h3><p>Title, description, image, “do not index”, canonical and own address are in the page settings on the website. fluid writes to yrewrite’s fields, yrewrite’s permissions apply. yrewrite stores them per page, so they apply to all languages.</p><h3>Records</h3><p>fluid does not rewrite addresses itself. A record has the address of its page with <code>?eintrag=5</code>. If a rewriter knows nicer addresses, you tell fluid – menu, links, page head, sitemap and editor then use them everywhere.</p><p><strong>Provisional:</strong> These schemas are provisional: they apply until there is a general solution for REDAXO 6 – preferably the URL addon. fluid will then switch to it.</p>',
    'Wer macht was' => 'Who does what',
    'Adressen der Datensätze festlegen' => 'Set the addresses of records',
    'Je Tabelle, auf Wunsch je Seite: Schlüssel eines URL-Profils oder ein Muster mit Trigger.' => 'Per table, if you like per page: the key of a URL profile or a pattern with a trigger.',
    'Platzhalter: {page}, {id}, {slug} und {field:name}. Auflösen muss die Adresse ein Rewriter; ein URL-AddOn für REDAXO 6 gibt es noch nicht.' => 'Placeholders: {page}, {id}, {slug} and {field:name}. A rewriter has to resolve the address; there is no URL addon for REDAXO 6 yet.',
    'Als eigene Klasse' => 'As your own class',
    'Für alles andere: url() liefert die Adresse, current() den Datensatz der Anfrage.' => 'For everything else: url() provides the address, current() the record of the request.',
    'Eigene Schemata fürs Backend' => 'Your own schemas for the backend',
    'Ein Schema ist eine Klasse mit Feldern des Cores. Es steht danach unter fluid → Adressen zur Wahl.' => 'A schema is a class with fields of the core. It can then be chosen under fluid → Addresses.',
    'Einträge aus dem Code gehen vor, das Backend zeigt sie nur an.' => 'Entries from code win, the backend only shows them.',
    'Dienste und Tags im Seitenkopf' => 'Services and tags in the page head',
    'Dienste antworten vor den Seiten. Tags mit demselben Schlüssel ersetzen die vorhandenen.' => 'Services answer before the pages. Tags with the same key replace the existing ones.',
    'Auch der Extension Point YREWRITE_SEO_TAGS von yrewrite wirkt auf den Seitenkopf von fluid.' => 'yrewrite’s extension point YREWRITE_SEO_TAGS also applies to fluid’s page head.',
    '<p>Was yrewrite nicht mitbringt, ergänzt das AddOn <a href="https://github.com/KLXM/routes">routes</a>: GEO (llms.txt, Markdown-Fassungen, Regeln für KI-Crawler), Kurzlinks, Weiterleitungen mit Platzhaltern, 404-Protokoll, IndexNow und Hinweise für Redakteure. Es kennt nichts von fluid und läuft in jedem REDAXO-6-Projekt mit yrewrite.</p>' => '<p>What yrewrite does not include, the addon <a href="https://github.com/KLXM/routes">routes</a> adds: GEO (llms.txt, Markdown versions, rules for AI crawlers), short links, redirects with wildcards, 404 log, IndexNow and advice for editors. It knows nothing about fluid and runs in every REDAXO 6 project with yrewrite.</p>',
    'Mehr für yrewrite: routes' => 'More for yrewrite: routes',
    // post: Christmas 2026
    'Ho ho ho: fluid und fluid plus sind komplett' => 'Ho ho ho: fluid and fluid plus are complete',
    'Normale REDAXO-Module lassen sich jetzt vollständig auf der Seite bearbeiten, Elemente haben Rückgängig und Wiederholen, dazu viel Feinschliff. Für dieses Jahr machen wir Pause – schöne Festtage!' => 'Ordinary REDAXO modules can now be edited right on the page, elements have undo and redo, plus a lot of polish. We’re taking a break for the rest of the year – happy holidays!',
    '<p class="t-lead">Ho ho ho! Kurz vor dem Jahreswechsel ist es so weit: fluid und fluid plus können alles, was wir uns für die erste Version vorgenommen haben. Das letzte große Stück kam in dieser Woche – normale REDAXO-Module sind jetzt auf der Seite voll dabei.</p>' => '<p class="t-lead">Ho ho ho! Just before the turn of the year we made it: fluid and fluid plus do everything we planned for the first version. The last big piece arrived this week – ordinary REDAXO modules are now fully at home on the page.</p>',
    'Normale Module – jetzt voll dabei' => 'Ordinary modules – now fully on board',
    '<p>Leiste, Verschieben, Kopieren, Online/Offline und die Seitenleiste hatten normale Module schon. Jetzt tippst du ihre Texte auch direkt auf der Seite – wie bei den Elementen von fluid, ohne eine Zeile am Modul zu ändern.</p><ul><li><strong>Felder:</strong> <code>Text</code>, <code>Textarea</code> (mehrzeilig) und das TipTap-Feld <code>Editor</code> mit seinem Profil.</li><li><strong>Sicher:</strong> Gibt das Modul einen Wert verändert aus oder steht er in einem Attribut, bleibt er in der Seitenleiste.</li><li><strong>Geprüft wie im Backend:</strong> Gespeichert wird über das Formular des Cores, mit Pflichtfeldern und <code>validate()</code>.</li></ul><p>Besucher sehen davon nichts. Damit lässt sich jede bestehende REDAXO-6-Website mit fluid auf der Seite pflegen.</p>' => '<p>Ordinary modules already had the bar, moving, copying, online/offline and the sidebar. Now you type their texts right on the page too – like fluid’s elements, without changing a line of the module.</p><ul><li><strong>Fields:</strong> <code>Text</code>, <code>Textarea</code> (multi-line) and the TipTap field <code>Editor</code> with its profile.</li><li><strong>Safe:</strong> If the module outputs a value changed, or it sits in an attribute, it stays in the sidebar.</li><li><strong>Checked like in the backend:</strong> Saving goes through the core’s form, with required fields and <code>validate()</code>.</li></ul><p>Visitors see none of it. So any existing REDAXO 6 website can be maintained on the page with fluid.</p>',
    'Rückgängig und Wiederholen' => 'Undo and redo',
    '<p>Element gelöscht, an die falsche Stelle geschoben, die falsche Spalte erwischt? Die neuen Pfeile in der Leiste nehmen es zurück – oder Cmd/Strg+Z außerhalb eines Textes.</p><ul><li>Einfügen, Löschen, Verschieben, Spalten, Online/Offline und gespeicherte Inhalte</li><li>Gelöschte Elemente kommen vollständig zurück</li><li>Bis zu 30 Schritte je Seite</li></ul><p>Arbeiten mehrere Personen an einer Seite, überschreibt Rückgängig nichts: Hat jemand anderes dieselben Elemente inzwischen geändert, meldet fluid das, statt sie zurückzusetzen.</p>' => '<p>Deleted an element, moved it to the wrong place, picked the wrong column? The new arrows in the bar take it back – or Cmd/Ctrl+Z outside of a text.</p><ul><li>Insert, delete, move, columns, online/offline and saved contents</li><li>Deleted elements come back completely</li><li>Up to 30 steps per page</li></ul><p>When several people work on a page, undo overwrites nothing: if someone else has changed the same elements meanwhile, fluid says so instead of resetting them.</p>',
    '<h2>Feinschliff</h2><ul><li><strong>Dunkler Modus:</strong> Die Kompaktansicht folgt dem Farbschema der Website.</li><li><strong>Aufgeräumtes Menü:</strong> In der Ansicht steht nur, was dort auch wirkt.</li><li><strong>Texteditor:</strong> Esc schließt nur das offene Menü oder den Dialog, nicht gleich die ganze Seitenleiste.</li><li><strong>Tastenkürzel</strong> für die Redaktion stehen als Tabelle im README, für Mac und Windows.</li><li><strong>Neuer Core:</strong> fluid nutzt die typisierten Extension Points von REDAXO 6.</li></ul>' => '<h2>Polish</h2><ul><li><strong>Dark mode:</strong> The compact view follows the website’s colour scheme.</li><li><strong>Tidier menu:</strong> In view mode it only lists what works there.</li><li><strong>Text editor:</strong> Esc closes only the open menu or dialog, not the whole sidebar.</li><li><strong>Keyboard shortcuts</strong> for editors are listed as a table in the README, for Mac and Windows.</li><li><strong>New core:</strong> fluid uses the typed extension points of REDAXO 6.</li></ul>',
    '<h2>Und jetzt: Pause</h2><p>Für dieses Jahr machen wir Schluss. Danke an alle, die getestet, Fehler gemeldet und mitgedacht haben – und an das Core-Team für den großen Umbau zu REDAXO 6. Im neuen Jahr geht es weiter, sobald Core, YForm und yrewrite ihre nächsten Schritte machen.</p><p>Wir wünschen allen ein schönes Fest und einen guten Rutsch!</p><p>Neue Version: fluid 1.0.0-beta.66.</p>' => '<h2>And now: a break</h2><p>That’s it for this year. Thanks to everyone who tested, reported bugs and thought along – and to the core team for the big rebuild towards REDAXO 6. We’ll continue in the new year, as soon as core, YForm and yrewrite take their next steps.</p><p>Happy holidays and a good start into the new year!</p><p>New version: fluid 1.0.0-beta.66.</p>',
    // post: new media pool of the core
    'Schriften und Farben des Designs im Texteditor' => 'Fonts and colours of the design in the text editor',
    'Im Texteditor stehen jetzt die Schriften und Farben aus dem Style-Editor – mit Farbkreisen im Menü. Ändert sich das Design, ändert sich der Text mit.' => 'The text editor now offers the fonts and colours of the style editor – with colour circles in the menu. When the design changes, the text follows.',
    '<p class="t-lead">Eine Überschrift im Fließtext, ein Wort in der Akzentfarbe: Bisher ging das nur mit festen Klassen, die das Design nicht kannten. Jetzt kommen Schriften und Farben direkt aus dem Style-Editor – und ziehen mit, wenn sich das Design ändert.</p>' => '<p class="t-lead">A heading font inside body text, a word in the accent colour: so far this only worked with fixed classes that knew nothing of the design. Now fonts and colours come straight from the style editor – and follow when the design changes.</p>',
    'Schrift und Farbe aus dem Design' => 'Font and colour from the design',
    '<p>Das Menü „Textformat“ hat zwei neue Gruppen:</p><ul><li><strong>Schrift:</strong> „Wie Überschriften“, „Wie Fließtext“, „Wie Code“ – die Schriften, die im Style-Editor eingestellt sind.</li><li><strong>Farbe:</strong> Akzent, zweite Markenfarbe, gedämpft und Farben für Erfolg, Warnung und Gefahr.</li></ul><p>Vor jeder Farbe steht ein Kreis in ihrer aktuellen Farbe. Formate einer Gruppe ersetzen sich: Ein Text hat eine Schrift und eine Farbe, nicht mehrere übereinander.</p>' => '<p>The “Text format” menu has two new groups:</p><ul><li><strong>Font:</strong> “Like headings”, “Like body text”, “Like code” – the fonts set in the style editor.</li><li><strong>Colour:</strong> accent, second brand colour, muted and colours for success, warning and danger.</li></ul><p>Each colour has a circle in its current colour. Formats of a group replace each other: a text has one font and one colour, not several stacked.</p>',
    'Gespeichert wird nur die Bedeutung' => 'Only the meaning is stored',
    '<p>Im Text steht keine Farbe und keine Schrift, sondern eine Klasse, die auf das Design zeigt. Wählt jemand im Style-Editor eine neue Akzentfarbe oder eine andere Überschriftenschrift, ändert sich jeder so ausgezeichnete Text mit – auf allen Seiten, ohne ihn anzufassen.</p><p>Farben, die mit den aktuellen Werten zu wenig Kontrast hätten, bietet der Editor gar nicht erst an. Und im Backend sieht der Editor aus wie die Website: mit ihren Schriften und Farben.</p>' => '<p>The text holds no colour and no font, but a class pointing to the design. If someone picks a new accent colour or another heading font in the style editor, every text marked this way follows – on all pages, without touching it.</p><p>Colours that would have too little contrast with the current values are not offered at all. And in the backend the editor looks like the website: with its fonts and colours.</p>',
    '<h2>Für Entwickler</h2><p>Die Bausteine dafür stecken in <a href="https://github.com/KLXM/tiptap">tiptap</a> und stehen jedem AddOn und Theme offen, auch ohne fluid:</p><ul><li><strong>Gruppen</strong> (<code>group</code>): Formate unter einer Überschrift, Textformate einer Gruppe ersetzen sich.</li><li><strong>Farbkreise</strong> (<code>swatch</code>): eine Farbe für den Kreis im Menü – CSP-tauglich, ohne <code>style</code>-Attribut.</li><li><strong>CSS für Formate</strong> (<code>stylesheets()</code>): Der Editor lädt das CSS des Themes, Formate und Menü sehen aus wie auf der Website.</li></ul><p>In einem fluid-Kit genügt eine Zeile: <code>\'design\' => [\'font_head\', \'accent\']</code> unter <code>text</code> macht Tokens des Style-Editors zu Textformaten. Die Doku von tiptap (Abschnitt „Gruppen und CSS“) und von fluid (Abschnitt „Formate aus dem Design“) zeigt Beispiele.</p>' => '<h2>For developers</h2><p>The building blocks live in <a href="https://github.com/KLXM/tiptap">tiptap</a> and are open to every addon and theme, also without fluid:</p><ul><li><strong>Groups</strong> (<code>group</code>): formats under a heading, text formats of a group replace each other.</li><li><strong>Colour circles</strong> (<code>swatch</code>): a colour for the circle in the menu – CSP-safe, no <code>style</code> attribute.</li><li><strong>CSS for formats</strong> (<code>stylesheets()</code>): the editor loads the theme’s CSS, formats and menu look like the website.</li></ul><p>In a fluid kit one line is enough: <code>\'design\' => [\'font_head\', \'accent\']</code> under <code>text</code> turns tokens of the style editor into text formats. The docs of tiptap (section “Gruppen und CSS”) and fluid (section “Formate aus dem Design”) show examples.</p>',
    '<p>Neue Versionen: tiptap 1.0.0-beta.21 mit TipTap 3.35.3, fluid 1.0.0-beta.63, fluid plus beta.47.</p>' => '<p>New versions: tiptap 1.0.0-beta.21 with TipTap 3.35.3, fluid 1.0.0-beta.63, fluid plus beta.47.</p>',
    'Der neue Medienpool im Core – und unsere AddOns ziehen mit' => 'The new media pool in the core – and our addons follow',
    'Neuer Medienpool mit Fokuspunkt, Kacheln und Suche über alle Metadaten. image_editor, quickbar und video_editor nutzen ihn, SEO-Angaben gelten jetzt je Sprache.' => 'A new media pool with focus point, tiles and search across all metadata. image_editor, quickbar and video_editor use it, and SEO details now apply per language.',
    '<p class="t-lead">Der REDAXO-Core hat seinen Medienpool neu gebaut. Unsere AddOns ziehen mit – und werden dabei kleiner, weil der Core vieles jetzt selbst kann.</p>' => '<p class="t-lead">The REDAXO core has rebuilt its media pool. Our addons follow – and get smaller, because the core now does a lot itself.</p>',
    '<h2>Der neue Medienpool</h2><p>Der Medienpool öffnet sich als Fenster über der Seite, aus der du kommst. Neu im Core:</p><ul><li><strong>Kategorien als Baum</strong>, Medien als Liste oder Kacheln</li><li><strong>Reiter je Art:</strong> Bilder, Videos, Audio, Dokumente</li><li><strong>Suche über alle Metadaten</strong>, auch Alternativtexte; <code>type:pdf</code> filtert nach Endung</li><li><strong>Mehrere Dateien auf einmal</strong> hochladen, per Drag &amp; Drop</li><li><strong>Fokuspunkt</strong> für jedes Bild</li></ul>' => '<h2>The new media pool</h2><p>The media pool opens as a window above the page you came from. New in the core:</p><ul><li><strong>Categories as a tree</strong>, media as a list or tiles</li><li><strong>Tabs per kind:</strong> images, videos, audio, documents</li><li><strong>Search across all metadata</strong>, alt texts included; <code>type:pdf</code> filters by extension</li><li><strong>Several files at once</strong>, by drag &amp; drop</li><li><strong>Focus point</strong> for every image</li></ul>',
    'Ein Fokuspunkt für alle' => 'One focus point for everyone',
    '<p>Der Fokuspunkt gehört jetzt dem Core: ins Bild klicken, und zugeschnittene Formate schneiden um diesen Punkt.</p><p><a href="https://github.com/KLXM/image_editor">image_editor</a> nutzt ihn statt eines eigenen – im Backend wie auf der Website. Gedrehte oder zugeschnittene Bilder rechnet er richtig um. Vorhandene Fokuspunkte übernimmt das Update automatisch.</p>' => '<p>The focus point now belongs to the core: click into the image, and cropped formats are cut around that point.</p><p><a href="https://github.com/KLXM/image_editor">image_editor</a> uses it instead of its own – in the backend and on the website. It maps rotated or cropped images correctly. The update takes over existing focus points automatically.</p>',
    'quickbar und video_editor' => 'quickbar and video_editor',
    '<ul><li><strong><a href="https://github.com/KLXM/quickbar">quickbar</a></strong> sucht Medien mit der Suche des Cores, also über alle Metadaten – im Medienpool-Fenster und mit <code>m:</code> in der Befehlspalette. Eigene Sortierung und Blättern sind entfallen, das macht jetzt der Core.</li><li><strong><a href="https://github.com/KLXM/video_editor">video_editor</a></strong> zeigt laufende Video-Aufträge wieder über der Medienliste, auch im Fenster.</li></ul>' => '<ul><li><strong><a href="https://github.com/KLXM/quickbar">quickbar</a></strong> searches media with the search of the core, across all metadata – in the media pool window and with <code>m:</code> in the command palette. Its own sorting and paging are gone, the core does that now.</li><li><strong><a href="https://github.com/KLXM/video_editor">video_editor</a></strong> shows running video jobs above the media list again, in the window too.</li></ul>',
    '<h2>SEO je Sprache</h2><p>yrewrite speichert Titel, Beschreibung, Adresse und „nicht indexieren“ jetzt je Sprache. fluid zieht mit: Seiteneinstellungen, Suche und Import arbeiten je Sprache.</p>' => '<h2>SEO per language</h2><p>yrewrite now stores title, description, address and “no index” per language. fluid follows: page settings, search and import work per language.</p>',
    '<h2>Außerdem</h2><ul><li><strong>Ruhigeres Spaltenraster:</strong> feine, durchgehende Linien statt Strichelung.</li><li><strong>Vorschlag an den Core:</strong> Uploads in Teilen für große Dateien, nutzbar für alle AddOns (<a href="https://github.com/redaxo/core/issues/6905">Issue #6905</a>).</li></ul><p>Neue Versionen: fluid 1.0.0-beta.62, fluid plus beta.46, image_editor beta.6, quickbar beta.15, video_editor beta.9. Sie verlangen den Core-Stand vom 22. Dezember.</p>' => '<h2>Also new</h2><ul><li><strong>Calmer column grid:</strong> fine solid lines instead of dashes.</li><li><strong>Proposal to the core:</strong> uploads in chunks for large files, usable by all addons (<a href="https://github.com/redaxo/core/issues/6905">issue #6905</a>).</li></ul><p>New versions: fluid 1.0.0-beta.62, fluid plus beta.46, image_editor beta.6, quickbar beta.15, video_editor beta.9. They require the core as of 22 December.</p>',
    // post: proxy, fonts, core
    'Neu: ein Proxy für alles Externe, Schriften vom eigenen Server – und fluid auf dem neuen Core' => 'New: one proxy for everything external, fonts from your own server – and fluid on the new core',
    'klxm/proxy bündelt alle Abrufe bei Drittanbietern an einer Stelle, klxm/fonts liefert Schriften von der eigenen Domain, und fluid ist an den REDAXO-Core vom 21. Dezember angepasst.' => 'klxm/proxy bundles all requests to third parties in one place, klxm/fonts serves fonts from your own domain, and fluid is adapted to the REDAXO core of 21 December.',
    '<p class="t-lead">Karten, Schriften, Vorschaubilder von YouTube: Vieles auf einer Website kommt von anderen Servern. Mit fluid spricht der Browser der Besucher trotzdem nur mit der eigenen Website. Dafür gibt es jetzt ein eigenes Basis-AddOn – den Proxy. Auf ihm bauen die neuen Schriften auf. Und fluid hält Schritt mit dem REDAXO-Core, der sein Backend gerade auf Komponenten umstellt.</p>' => '<p class="t-lead">Maps, fonts, YouTube thumbnails: a lot on a website comes from other servers. With fluid, the visitor’s browser still only talks to your own website. There is now a dedicated base add-on for this – the proxy. The new fonts build on it. And fluid keeps pace with the REDAXO core, which is switching its backend to components.</p>',
    'Ein Proxy für alles Externe' => 'One proxy for everything external',
    '<p>Bisher hatte jedes AddOn seinen eigenen kleinen Proxy – Karten, Video-Player, Consent-Tool, jeweils mit eigener Positivliste, eigenem Cache und eigenen Regeln. <a href="https://github.com/KLXM/proxy">proxy</a> bündelt das an einer Stelle. AddOns sagen nur noch, <em>was</em> sie laden dürfen:</p><ul><li><strong>Karten</strong> (maps): Kacheln, Kartenschriften, Adresssuche, Routen und Wetter</li><li><strong>Schriften</strong> (fonts): Katalog und Schriftdateien</li><li><strong>YouTube und Vimeo</strong> (consent_kit): Vorschaubilder für den Platzhalter</li></ul><p>Der Server holt beim Anbieter, prüft und speichert die Antwort. Der Anbieter sieht weder IP-Adresse noch Cookies der Besucher.</p>' => '<p>Until now every add-on had its own small proxy – maps, video player, consent tool, each with its own allow list, its own cache and its own rules. <a href="https://github.com/KLXM/proxy">proxy</a> bundles this in one place. Add-ons only state <em>what</em> they may load:</p><ul><li><strong>Maps</strong> (maps): tiles, map fonts, address search, routes and weather</li><li><strong>Fonts</strong> (fonts): catalogue and font files</li><li><strong>YouTube and Vimeo</strong> (consent_kit): thumbnails for the placeholder</li></ul><p>The server fetches from the provider, checks and stores the answer. The provider sees neither the IP address nor the cookies of visitors.</p>',
    '<h2>Sicher voreingestellt</h2><p>Sicherheitsrelevanter Code steckt jetzt nur noch einmal im System – und ist entsprechend gründlich:</p><ul><li><strong>Positivliste je Quelle:</strong> Abgerufen wird nur, was ein AddOn ausdrücklich erlaubt. Tricks mit Adressen wie <code>example.org.andere-domain.de</code> oder <code>..</code> laufen ins Leere.</li><li><strong>Nur passende Inhalte:</strong> HTML, SVG und Skripte liefert der Proxy nie aus – sie würden sonst auf der eigenen Domain laufen.</li><li><strong>Grenzen:</strong> Größe je Antwort, kurze Zeitlimits, ein ausgefallener Anbieter wird kurz pausiert. Gibt es eine ältere Kopie, kommt die.</li><li><strong>Kein freier Kachel-Server für andere:</strong> Anfragen an Anbieter sind je Besucher begrenzt; die IP-Adresse wird dafür nur gehasht.</li><li><strong>Schnell:</strong> Cache mit <code>ETag</code>, gzip und Bereichsanfragen. Abgerufen wird über den HTTP-Client des Cores, also auch über einen dort eingestellten Proxy-Server.</li></ul><p>Admins sehen unter <strong>System › Proxy</strong> alle Quellen mit Speicherort, Lebensdauer, Grenzen und Größe, räumen auf und prüfen, welche Quelle eine Adresse erlaubt. Auf der Konsole gibt es <code>proxy:stats</code>, <code>proxy:clean</code> und <code>proxy:fetch</code>. Eigene AddOns melden eine Quelle mit einer kleinen Klasse und <code>#[AsProxySource]</code> an.</p>' => '<h2>Secure by default</h2><p>Security-relevant code now exists only once in the system – and is correspondingly thorough:</p><ul><li><strong>Allow list per source:</strong> only what an add-on explicitly allows is fetched. Tricks with addresses like <code>example.org.other-domain.com</code> or <code>..</code> come to nothing.</li><li><strong>Only matching content:</strong> the proxy never delivers HTML, SVG or scripts – they would otherwise run on your own domain.</li><li><strong>Limits:</strong> size per answer, short time limits, a failed provider is paused briefly. If an older copy exists, that one is served.</li><li><strong>No free tile server for others:</strong> requests to providers are limited per visitor; the IP address is only hashed for this.</li><li><strong>Fast:</strong> cache with <code>ETag</code>, gzip and range requests. Requests go through the core’s HTTP client, so also through a proxy server configured there.</li></ul><p>Under <strong>System › Proxy</strong> admins see all sources with storage location, lifetime, limits and size, clean up and check which source allows an address. On the console there are <code>proxy:stats</code>, <code>proxy:clean</code> and <code>proxy:fetch</code>. Your own add-ons register a source with a small class and <code>#[AsProxySource]</code>.</p>',
    'Schriften vom eigenen Server' => 'Fonts from your own server',
    '<p>Das zweite neue Basis-AddOn, <a href="https://github.com/KLXM/fonts">fonts</a>, holt Schriften aus der Google-Fonts-Sammlung über den Proxy und liefert sie von der eigenen Domain aus. fluid bringt dafür keine Schriftdateien mehr mit – geladen wird nur, was ein Kit oder das Design wirklich braucht.</p><ul><li><strong>Im Style-Editor:</strong> Die Lupe neben jedem Schrift-Feld öffnet die Suche in fast 2.000 Schriften, mit Live-Vorschau und eigenem Probetext.</li><li><strong>Eigene Hausschrift:</strong> hochladen als woff2, woff, ttf oder otf, auch als ZIP – mit Prüfung, ob die Datei fürs Web taugt und eingebettet werden darf.</li><li><strong>Aufräumen:</strong> Schriften, die keine Seite mehr nutzt, verschwinden mit einem Klick.</li></ul><p><a href="/schriften">Zur Seite „Schriften“</a></p>' => '<p>The second new base add-on, <a href="https://github.com/KLXM/fonts">fonts</a>, fetches fonts from the Google Fonts collection through the proxy and serves them from your own domain. fluid no longer ships font files for this – only what a kit or the design really needs is loaded.</p><ul><li><strong>In the style editor:</strong> the magnifier next to each font field opens the search across almost 2,000 fonts, with live preview and your own sample text.</li><li><strong>Your own house font:</strong> upload it as woff2, woff, ttf or otf, also as a ZIP – checked for whether the file is fit for the web and may be embedded.</li><li><strong>Clean up:</strong> fonts no page uses any more disappear with one click.</li></ul><p><a href="/schriften">To the “Fonts” page</a></p>',
    'Schritt gehalten mit dem Core' => 'Keeping pace with the core',
    '<p>Der REDAXO-Core hat am 21. Dezember sein Backend umgebaut: Statt Fragmenten gibt es Komponenten, Formularfelder sind neu gestaltet. fluid zieht mit:</p><ul><li><strong>„+ Block in Spalte“</strong> im Spaltenraster nutzt jetzt die Auswahl des Cores – wie die normale Modulauswahl.</li><li><strong>Ja/Nein-Felder als Schalter:</strong> <code>#[Checkbox(switch: true)]</code> gilt auch in fluid, im Backend wie auf der Website.</li><li><strong>Ruhigeres Raster:</strong> Die Spalten im Backend haben einen feinen durchgehenden Rahmen statt einer gestrichelten Linie.</li></ul><p>Für yrewrite haben wir eine kleine Korrektur eingereicht, damit die Einstellungsseite mit dem neuen Core läuft.</p>' => '<p>On 21 December the REDAXO core rebuilt its backend: components instead of fragments, and newly designed form fields. fluid follows suit:</p><ul><li><strong>“+ Block in column”</strong> in the column grid now uses the core’s dropdown – like the normal module selection.</li><li><strong>Yes/no fields as switches:</strong> <code>#[Checkbox(switch: true)]</code> also applies in fluid, in the backend and on the website.</li><li><strong>Calmer grid:</strong> the columns in the backend have a fine solid border instead of a dashed line.</li></ul><p>We submitted a small fix for yrewrite so that its settings page works with the new core.</p>',
    '<h2>Was das für Projekte heißt</h2><p>proxy und fonts kommen über Composer als Abhängigkeit mit – es gibt nichts extra zu installieren. Beide AddOns kennen fluid nicht und laufen in jedem REDAXO-6-Projekt. fluid verlangt ab 1.0.0-beta.62 den Core-Stand vom 21. Dezember.</p>' => '<h2>What this means for projects</h2><p>proxy and fonts come along as dependencies via Composer – there is nothing extra to install. Neither add-on knows fluid; both run in any REDAXO 6 project. From 1.0.0-beta.62, fluid requires the core as of 21 December.</p>',
    // post: yrewrite
    'Neu seit Ende November: Karten, PDF, Video.js – und die Arbeitsversion im Core' => 'New since the end of November: maps, PDF, Video.js – and the working version in the core',
    'Karten und PDFs ohne Drittanbieter, Video.js, nav, Markdown direkt auf der Seite – und der REDAXO-Core übernimmt die Arbeitsversion. Ein Überblick über zwei Wochen.' => 'Maps and PDFs without third parties, Video.js, nav, Markdown right on the page – and the REDAXO core takes over the working version. An overview of two weeks.',
    'fluid, fluid plus, Neu' => 'fluid, fluid plus, New',
    '<p class="t-lead">Zwei Wochen seit dem Umstieg auf yrewrite – und es ist viel passiert: Karten und PDFs ohne Drittanbieter, Video.js, ein neues AddOn für die Navigation, Markdown direkt auf der Seite und ein Fenster „Darstellung“ für Besucher. Dazu übernimmt der REDAXO-Core jetzt die Arbeitsversion, auf der fluid aufbaut. Ein Überblick.</p>' => '<p class="t-lead">Two weeks since the switch to yrewrite – and a lot has happened: maps and PDFs without third parties, Video.js, a new addon for navigation, Markdown right on the page and a “Display” window for visitors. On top of that, the REDAXO core now takes over the working version that fluid builds on. An overview.</p>',
    'Karten in den Farben der Website' => 'Maps in the colours of the website',
    '<p>Das neue AddOn <a href="https://github.com/KLXM/maps">maps</a> ist die REDAXO-6-Fassung von vector_maps. Das Element „Karte“ nutzt es:</p><ul><li><strong>Ohne Kontakt zu Dritten:</strong> Kacheln, Schriften und Suche laufen über den eigenen Server, mit Cache.</li><li><strong>Passend zur Website:</strong> Die Karte übernimmt die Farben des Designs, hell und dunkel.</li><li><strong>Viele Orte:</strong> Kartenprofile mit Orten aus einer Tabelle, mit Suche, Filter und „In der Nähe“.</li><li><strong>Karte als Bild:</strong> Der Server zeichnet sie als SVG – ganz ohne JavaScript.</li></ul><p><a href="/karten">Zur Seite „Karten“</a></p>' => '<p>The new <a href="https://github.com/KLXM/maps">maps</a> addon is the REDAXO 6 version of vector_maps. The “Map” element uses it:</p><ul><li><strong>No contact with third parties:</strong> tiles, fonts and search run through your own server, with a cache.</li><li><strong>Matching the website:</strong> the map takes on the colours of the design, light and dark.</li><li><strong>Many places:</strong> map profiles with places from a table, with search, filters and “Nearby”.</li><li><strong>Map as an image:</strong> the server draws it as SVG – without any JavaScript.</li></ul><p><a href="/karten">Go to the “Maps” page</a></p>',
    '<h2>PDFs mit scharfen Karten</h2><p><a href="https://github.com/KLXM/pdf">pdf</a> ist ein schlankes AddOn für <a href="https://github.com/dompdf/dompdf">dompdf</a>: PDFs aus HTML, sicher voreingestellt und ohne Backend-Seiten. Die SVG-Karten von maps landen gestochen scharf im Dokument, Bilder des Media Managers werden beim Erzeugen eingebettet. Das Beispiel auf der Seite „Karten“ erzeugt eine Anfahrt mit den fünf nächsten Orten.</p>' => '<h2>PDFs with sharp maps</h2><p><a href="https://github.com/KLXM/pdf">pdf</a> is a lean addon for <a href="https://github.com/dompdf/dompdf">dompdf</a>: PDFs from HTML, secure by default and without backend pages. The SVG maps from maps end up razor-sharp in the document, and images of the media manager are embedded when the PDF is created. The example on the “Maps” page creates directions with the five nearest places.</p>',
    '<h2>Die Arbeitsversion kommt jetzt vom Core</h2><p>Auf der Website bearbeitest du einen Entwurf und veröffentlichst ihn als Ganzes. So arbeitet jetzt auch der REDAXO-Core: Er startet die Arbeitsversion mit dem Live-Stand, veröffentlicht sie als Ganzes und zeigt im Backend, welche Seiten unveröffentlichte Änderungen haben. fluid nutzt das ab 1.0.0-beta.61 – veröffentlichte Elemente behalten ihre ID, und Website und Backend sehen denselben Stand.</p>' => '<h2>The working version now comes from the core</h2><p>On the website you edit a draft and publish it as a whole. The REDAXO core now works the same way: it starts the working version with the live content, publishes it as a whole and shows in the backend which pages have unpublished changes. fluid uses this from 1.0.0-beta.61 – published elements keep their ID, and website and backend see the same state.</p>',
    '<h2>Video und Audio mit Video.js</h2><p>Das Element „Video &amp; Audio“ spielt jetzt mit <a href="https://github.com/KLXM/videojs">Video.js</a>: eigene Dateien mit Webfassungen, Standbild und Untertiteln aus video_editor, Audio mit Cover und Kapiteln. YouTube und Vimeo stehen mit consent_kit hinter einem Platzhalter – das Vorschaubild kommt vom eigenen Server, nicht vom Anbieter. Farben und Ecken des Players kommen aus dem Kit.</p><p><a href="/video">Zur Seite „Video“</a></p>' => '<h2>Video and audio with Video.js</h2><p>The “Video &amp; audio” element now plays with <a href="https://github.com/KLXM/videojs">Video.js</a>: your own files with web versions, poster and subtitles from video_editor, audio with cover and chapters. YouTube and Vimeo sit behind a placeholder with consent_kit – the preview image comes from your own server, not from the provider. Colours and corners of the player come from the kit.</p><p><a href="/video">Go to the “Video” page</a></p>',
    '<h2>Navigation mit nav</h2><p><a href="https://github.com/KLXM/nav">nav</a> löst navigation_array ab: die Navigation als Baum, mit Werkzeugen für Menüs, Brotkrumen und Sitemaps. Mit yrewrite beginnt sie bei der Domain der Website, Datenlisten hängen ihre Einträge an. Das Kit zeigt „Titel in der Navigation“ und öffnet Menüpunkte auf Wunsch in einem neuen Fenster.</p><p><a href="/navigation">Zur Seite „Navigation“</a></p>' => '<h2>Navigation with nav</h2><p><a href="https://github.com/KLXM/nav">nav</a> replaces navigation_array: the navigation as a tree, with tools for menus, breadcrumbs and sitemaps. With yrewrite it starts at the domain of the website, and data lists add their entries. The kit shows the “Title in navigation” and opens menu items in a new window if you like.</p><p><a href="/navigation">Go to the “Navigation” page</a></p>',
    '<h2>Markdown direkt auf der Seite</h2><p>Textfelder können ein eigenes Profil von <a href="https://github.com/KLXM/tiptap">tiptap</a> haben, zum Beispiel Markdown. Solche Felder bearbeitest du jetzt auch direkt auf der Seite; die Taste „Quelltext“ wechselt an derselben Stelle zwischen formatierter Ansicht und Markdown. Ein Beispiel steht auf der Seite <a href="/fluid-projekt">fluid-Projekt</a>.</p>' => '<h2>Markdown right on the page</h2><p>Text fields can have their own <a href="https://github.com/KLXM/tiptap">tiptap</a> profile, for example Markdown. You can now edit such fields right on the page as well; the “Source” button switches between formatted view and Markdown in the same place. There is an example on the <a href="/fluid-projekt">fluid project</a> page.</p>',
    '<h2>„Darstellung“ für Besucher</h2><p>Das Kit NativeCSS bringt ein Fenster „Darstellung“ mit Profilen: „Wie mein Gerät“, „Besser sehen“, „Leichter lesen“, „Ruhige Seite“ und „Mit Tastatur“. Unter „Selbst einstellen“ lässt sich alles einzeln anpassen. Auf dem Handy öffnet es mittig über der Seite.</p>' => '<h2>“Display” for visitors</h2><p>The NativeCSS kit brings a “Display” window with profiles: “Like my device”, “See better”, “Read more easily”, “Calm page” and “With keyboard”. Under “Adjust yourself” everything can be set individually. On phones it opens in the middle of the page.</p>',
    '<h2>Außerdem</h2><ul><li><strong>Kits mit eigenem Framework:</strong> Ein Kit muss nicht jedes Element ausgeben – das Beispiel <a href="https://github.com/KLXM/fluid_kit_bulma">fluid_kit_bulma</a> zeigt, wie es mit Bulma geht.</li><li><strong>Schneller mit offenen Editoren:</strong> Live-Updates halten keine Verbindung mehr offen; Seiten und Bilder warten nicht mehr auf offene Editor-Tabs.</li><li><strong>Video-Poster als WebP</strong> statt AVIF – sie entstehen beim ersten Aufruf viel schneller.</li><li><strong>consent_kit:</strong> Platzhalter für YouTube und Vimeo mit Vorschaubild vom eigenen Server.</li><li><strong>quickbar:</strong> der Nachfolger von quick_navigation für REDAXO 6 – Befehlspalette, Favoriten und Farben fürs Backend.</li><li><strong>Backend:</strong> Hilfe und Entwickler-Referenz mit Inhaltsverzeichnis, die Schlüssel des MCP-Servers als Reiter unter fluid.</li><li><strong>Schritt gehalten mit dem Core:</strong> neue Aktionen im Kopf der Elemente, Beschriftungen über den Feldern, Dialoge des Cores.</li></ul>' => '<h2>Also new</h2><ul><li><strong>Kits with their own framework:</strong> a kit does not have to output every element – the example <a href="https://github.com/KLXM/fluid_kit_bulma">fluid_kit_bulma</a> shows how it works with Bulma.</li><li><strong>Faster with open editors:</strong> live updates no longer keep a connection open; pages and images no longer wait for open editor tabs.</li><li><strong>Video posters as WebP</strong> instead of AVIF – they are created much faster on first request.</li><li><strong>consent_kit:</strong> placeholders for YouTube and Vimeo with a preview image from your own server.</li><li><strong>quickbar:</strong> the successor of quick_navigation for REDAXO 6 – command palette, favourites and colours for the backend.</li><li><strong>Backend:</strong> help and developer reference with a table of contents, the keys of the MCP server as a tab under fluid.</li><li><strong>Keeping pace with the core:</strong> new actions in the header of elements, labels above the fields, the core’s dialogs.</li></ul>',
    'fluid setzt auf yrewrite – ohne eigenen Rewriter' => 'fluid builds on yrewrite – without its own rewriter',
    'Adressen, Domains und SEO-Felder kommen jetzt von yrewrite. Adressen von Datensätzen lassen sich vorläufig frei festlegen, routes wird zur Ergänzung.' => 'Addresses, domains and SEO fields now come from yrewrite. For now, addresses of records can be defined freely, routes becomes an addition.',
    '<p class="t-lead">fluid kommt ab sofort ohne eigenen Rewriter aus und setzt auf REDAXO-Standards. Adressen, Domains und SEO-Felder liefert <a href="https://github.com/yakamara/yrewrite">yrewrite</a> – das AddOn, das viele REDAXO-Projekte längst kennen.</p><p>Das eigene Adress-System war nötig, als es yrewrite für REDAXO 6 noch nicht gab. Jetzt gibt es yrewrite 3, und damit einen Standard. Auf den setzt fluid: ein AddOn für Adressen, das alle kennen und gemeinsam pflegen, statt zweier Lösungen nebeneinander. Danke an Yakamara und alle, die daran mitarbeiten.</p>' => '<p class="t-lead">From now on fluid needs no rewriter of its own and builds on REDAXO standards. Addresses, domains and SEO fields come from <a href="https://github.com/yakamara/yrewrite">yrewrite</a> – the addon many REDAXO projects have known for a long time.</p><p>The own address system was needed when yrewrite did not yet exist for REDAXO 6. Now there is yrewrite 3, and with it a standard. fluid builds on it: one addon for addresses that everyone knows and maintains together, instead of two solutions side by side. Thanks to Yakamara and everyone working on it.</p>',
    'SEO direkt auf der Seite' => 'SEO right on the page',
    '<p>In den Seiteneinstellungen stehen jetzt die Felder von yrewrite: eigene Adresse, Titel, Beschreibung, Bild für soziale Netzwerke, „nicht indexieren“ und kanonische Adresse. Redakteure pflegen sie auf der Website, im Backend stehen dieselben Werte. Es gelten die Rechte von yrewrite.</p><p>Gut zu wissen: yrewrite speichert diese Angaben je Seite. Sie gelten für alle Sprachen.</p>' => '<p>The page settings now show yrewrite’s fields: own address, title, description, image for social networks, “do not index” and canonical address. Editors maintain them on the website, the backend has the same values. yrewrite’s permissions apply.</p><p>Good to know: yrewrite stores these per page. They apply to all languages.</p>',
    'Adressen von Datensätzen: frei definierbar – vorläufig' => 'Addresses of records: freely definable – provisional',
    '<p>fluid schreibt selbst keine Adressen um. Ein Datensatz steht unter <code>?eintrag=5</code> an der Adresse seiner Seite. Liefert ein Rewriter schönere Adressen, wählst du das Schema je Tabelle im Backend unter <strong>fluid → Adressen</strong> – oder legst es als Klasse fest.</p><ul><li><strong>URL-Profil:</strong> der Schlüssel des Profils als Parameter</li><li><strong>Muster mit Trigger:</strong> etwa <code>{page}/projekt/{slug}</code></li><li><strong>Eigene Schemata:</strong> eine Klasse mit <code>#[AsFluidUrlSchema]</code>, ihre Felder erscheinen im Backend</li></ul><p>Menü, Links, Seitenkopf, Sitemap und Editor nutzen dann überall dieselbe Adresse.</p><p><strong>Vorläufig:</strong> Diese Schemata sind vorläufig: Sie gelten, bis es für REDAXO 6 eine allgemeine Lösung gibt – bevorzugt das URL-AddOn. Dann wird fluid darauf umgestellt.</p>' => '<p>fluid does not rewrite addresses itself. A record has <code>?eintrag=5</code> at the address of its page. If a rewriter provides nicer addresses, you choose the schema per table in the backend under <strong>fluid → Adressen</strong> – or fix it as a class.</p><ul><li><strong>URL profile:</strong> the key of the profile as a parameter</li><li><strong>Pattern with trigger:</strong> such as <code>{page}/project/{slug}</code></li><li><strong>Own schemas:</strong> a class with <code>#[AsFluidUrlSchema]</code>, its fields appear in the backend</li></ul><p>Menu, links, page head, sitemap and editor then use the same address everywhere.</p><p><strong>Provisional:</strong> These schemas are provisional: they apply until there is a general solution for REDAXO 6 – preferably the URL addon. fluid will then switch to it.</p>',
    'routes ergänzt yrewrite' => 'routes adds to yrewrite',
    '<p>Das AddOn <a href="https://github.com/KLXM/routes">routes</a> ist kein Rewriter mehr. Es ergänzt yrewrite um das, was dort fehlt. In fluid plus ist es dabei, in fluid ist es freiwillig – und es läuft auch ohne fluid:</p><ul><li><strong>GEO:</strong> llms.txt, jede Seite als Markdown, Regeln für KI-Crawler</li><li><strong>Weiterleitungen</strong> mit Platzhaltern und 410, dazu ein 404-Protokoll ohne IP-Adressen</li><li><strong>Kurzlinks</strong> mit Klicks und Ablaufdatum</li><li><strong>IndexNow:</strong> Änderungen an Bing &amp; Co. melden</li><li><strong>Eine Anmeldung</strong> für mehrere Domains</li></ul><p>Die Einstellungen stehen je Domain im Backend oder als Klasse mit <code>#[AsRoutesDomain]</code>.</p>' => '<p>The addon <a href="https://github.com/KLXM/routes">routes</a> is no longer a rewriter. It adds to yrewrite what is missing there. fluid plus includes it, in fluid it is optional – and it also runs without fluid:</p><ul><li><strong>GEO:</strong> llms.txt, every page as Markdown, rules for AI crawlers</li><li><strong>Redirects</strong> with wildcards and 410, plus a 404 log without IP addresses</li><li><strong>Shortlinks</strong> with clicks and expiry date</li><li><strong>IndexNow:</strong> report changes to Bing &amp; co.</li><li><strong>One login</strong> for several domains</li></ul><p>The settings are per domain in the backend or as a class with <code>#[AsRoutesDomain]</code>.</p>',
    '„SEO & KI“ für Redakteure' => '“SEO & AI” for editors',
    '<p>Mit routes und fluid plus zeigt der Editor Hinweise zur Seite: Was fehlt, was lässt sich verbessern, was ist schon gut? Mit Punktzahl, in verständlicher Sprache – für eine Seite oder die ganze Website.</p>' => '<p>With routes and fluid plus the editor shows advice for the page: what is missing, what can be improved, what is already good? With a score, in plain language – for one page or the whole website.</p>',
    '<h2>Ein Schema im Backend</h2><p>Jedes Schema bringt seine eigenen Felder mit. Was im Code festgelegt ist, geht vor; das Backend zeigt es dann nur an.</p>' => '<h2>A schema in the backend</h2><p>Every schema brings its own fields. What is fixed in code wins; the backend then only shows it.</p>',
    'Muster mit Trigger' => 'Pattern with trigger',
    '<p>Platzhalter für Seite, Titel, ID und jedes Feld des Datensatzes.</p>' => '<p>Placeholders for page, title, ID and every field of the record.</p>',
    'Kurzlinks in den Seiteneinstellungen' => 'Shortlinks in the page settings',
    '<p>Wunschadresse eintragen, auf Wunsch mit Ablaufdatum – fertig. Der Link liegt gleich in der Zwischenablage.</p>' => '<p>Enter the address you want, with an expiry date if you like – done. The link is in the clipboard right away.</p>',
    'fluid, yrewrite, Neu' => 'fluid, yrewrite, New',
    'Gleiche Elemente, anderer Look.' => 'Same elements, different look.',
    'Beispiel-Kit' => 'Example kit',
    '<p>Sie mögen Bulma? Wir auch. Darum hat fluid an einem Abend ein zweites Gewand bekommen: dieselben Elemente, derselbe Editor, aber das Markup und die Optik kommen komplett von Bulma.</p><p>Das Beispiel ist bewusst klein und soll Lust auf mehr machen: auf ein Kit mit Tailwind, Bootstrap oder Ihrem eigenen CSS. Und es läuft in derselben REDAXO-Installation wie diese Seite, nur auf einer eigenen Domain.</p>' => '<p>You like Bulma? So do we. That is why fluid got a second outfit in one evening: the same elements, the same editor, but markup and looks come entirely from Bulma.</p><p>The example is deliberately small and meant to whet your appetite: for a kit with Tailwind, Bootstrap or your own CSS. And it runs in the same REDAXO installation as this page, just on a domain of its own.</p>',
    'Elf Elemente, dazu ein eigenes
Bulma unverändert, hell und dunkel
Ein Kit je Domain in einem REDAXO' => 'Eleven elements, plus one of its own
Bulma unchanged, light and dark
One kit per domain in one REDAXO',
    'Bulma-Kit ansehen' => 'See the Bulma kit',
    'Code auf GitHub' => 'Code on GitHub',
    'Dein Framework, dein Kit.' => 'Your framework, your kit.',
    '<p>fluid schreibt kein CSS-Framework vor. Das Bulma-Kit zeigt es: ein komplettes Kit mit Template, zwölf Elementen und eigener Design-Leiste, gebaut mit Bulma und fluid allein.</p><p>Es ist unser Beispiel für Einsteiger: kurze, kommentierte Klassen, nummeriert zum Nachlesen. Wer ein REDAXO-Modul schreiben kann, kann auch das.</p>' => '<p>fluid does not dictate a CSS framework. The Bulma kit shows it: a complete kit with template, twelve elements and its own design panel, built with Bulma and fluid alone.</p><p>It is our example for beginners: short, commented classes, numbered for reading along. If you can write a REDAXO module, you can do this too.</p>',
    'Läuft mit fluid allein
Elemente wie normale Module
Anleitung in acht Schritten' => 'Runs with fluid alone
Elements like ordinary modules
Guide in eight steps',
    'Mach mit: Schreib ein Kit.' => 'Join in: write a kit.',
    '<p>fluid plus kommt mit einem Kit: <strong>NativeCSS</strong> mit 31 Elementen. Aber warum sollte es bei einem bleiben?</p><p>Beteilige dich und schreib weitere Kits: mit Tailwind, Bootstrap, UIkit oder deinem eigenen CSS, für Vereine, Praxen oder den Laden um die Ecke. Wie es geht, zeigt das Bulma-Kit Schritt für Schritt.</p>' => '<p>fluid plus comes with one kit: <strong>NativeCSS</strong> with 31 elements. But why stop at one?</p><p>Join in and write more kits: with Tailwind, Bootstrap, UIkit or your own CSS, for clubs, practices or the shop around the corner. The Bulma kit shows how, step by step.</p>',
    'NativeCSS inklusive, 31 Elemente
Jedes CSS-Framework ist möglich
Kits sind eigene Composer-Pakete' => 'NativeCSS included, 31 elements
Any CSS framework is possible
Kits are Composer packages of their own',
    'So entsteht ein Kit' => 'How to build a kit',
    // Page „Karten“
    'fluid plus · Karten' => 'fluid plus · Maps',
    'Karten *in den Farben der Website*' => 'Maps *in the colours of the website*',
    'Das Element „Karte“ nutzt das AddOn maps: scharfe Vektorkarten, die sich dem Design anpassen – hell und dunkel, ohne Kontakt zu Dritten.' => 'The “Map” element uses the maps addon: crisp vector maps that adapt to the design – light and dark, without contacting third parties.',
    'Element „Karte“' => '“Map” element',
    'Was die Karte kann' => 'What the map can do',
    '<ul><li><strong>Passend zur Website:</strong> Das Theme „Passend zur Website“ übernimmt Hintergrund, Linien, Text und Akzent aus dem Design – und wechselt mit dem Farbschema der Seite. Probieren Sie es oben mit „Darstellung“ aus.</li><li><strong>Datenschutz:</strong> Kartenbilder, Schriften und Suche laufen über den eigenen Server. Besucher-IPs gehen nicht an Dritte.</li><li><strong>Ort wählen:</strong> Beim Bearbeiten öffnet „Karte wählen“ eine Karte mit Adresssuche. Ohne eigenen Ort zeigt das Element den Standort aus den Website-Einstellungen.</li><li><strong>Route planen:</strong> Der Knopf öffnet das Ziel in Google Maps, Apple Karten, OpenStreetMap oder Waze.</li><li><strong>Barrierefrei:</strong> Bedienung mit der Tastatur, Namen für Screenreader, Vollbild auf Wunsch.</li></ul>' => '<ul><li><strong>Matching the website:</strong> The theme “Matching the website” takes background, lines, text and accent from the design – and switches with the colour scheme of the page. Try it above with “Display”.</li><li><strong>Privacy:</strong> Map images, fonts and search run through your own server. Visitor IPs are not passed to third parties.</li><li><strong>Choose a place:</strong> While editing, “Choose on map” opens a map with address search. Without a place of its own, the element shows the location from the website settings.</li><li><strong>Plan a route:</strong> The button opens the destination in Google Maps, Apple Maps, OpenStreetMap or Waze.</li><li><strong>Accessible:</strong> Keyboard operation, names for screen readers, full screen on request.</li></ul>',
    'Theme „Dark“' => 'Theme “Dark”',
    'Hamburg, Speicherstadt' => 'Hamburg, Speicherstadt',
    'Kartenstil „Positron“, ohne Theme' => 'Map style “Positron”, no theme',
    'Berlin, Brandenburger Tor' => 'Berlin, Brandenburg Gate',
    'Brandenburger Tor' => 'Brandenburg Gate',
    'maps in eigenen Modulen und AddOns' => 'maps in your own modules and addons',
    'Dieselben Karten gibt es auch ohne fluid: als Tag im Template, in PHP und als Feld für Module und YForm.' => 'The same maps work without fluid too: as a tag in the template, in PHP and as a field for modules and YForm.',
    'Mehr im README von maps, dazu eine Spielwiese im Backend unter „Karten“.' => 'More in the README of maps, plus a playground in the backend under “Maps”.',
    'Modul' => 'Module',
    'Ohne Karte' => 'Without a map',
    'Vektorkarten in den Farben der Website, hell und dunkel – über den eigenen Server.' => 'Vector maps in the colours of the website, light and dark – via your own server.',
    'Theme „Passend zur Website“' => 'Theme “Matching the website”',
    'Köln, Dom' => 'Cologne, Cathedral',
    'Kölner Dom' => 'Cologne Cathedral',
    'Domkloster 4, Köln' => 'Domkloster 4, Cologne',
    // Page „Karten“: profile with data source, map as image, PDF
    'Kartenprofil mit Datenquelle' => 'Map profile with data source',
    'Viele Orte: suchen, filtern, in der Nähe' => 'Many places: search, filter, near me',
    'Orte aus einer Tabelle' => 'Places from a table',
    '<p>Die Karte oben ist ein normales Element „Karte“ mit dem <strong>Kartenprofil</strong> „Orte (Beispiel)“. Das Profil holt 26 Orte in Köln aus einer YForm-Tabelle – über eine <strong>Datenquelle</strong> von maps, die nur die freigegebenen Felder als GeoJSON vom eigenen Server liefert. Ein eigener Ort ist dann nicht nötig: Die Karte passt sich den Orten an.</p><ul><li><strong>Suchen:</strong> Das Suchfeld filtert Karte, Gruppen und Liste zugleich – nach Name, Adresse, Kategorie und Beschreibung.</li><li><strong>Filtern:</strong> Schalter je Kategorie, im selben Zustand wie die Legende.</li><li><strong>In meiner Nähe:</strong> Der Standort kommt aus dem Browser, ohne Anfrage an einen Server; die Liste sortiert sich nach Entfernung.</li><li><strong>Als Bild speichern:</strong> Der Knopf auf der Karte speichert sie als PNG mit Quellenangabe.</li></ul>' => '<p>The map above is an ordinary “Map” element with the <strong>map profile</strong> “Places (example)”. The profile takes 26 places in Cologne from a YForm table – through a maps <strong>data source</strong> that delivers only the released fields as GeoJSON from your own server. No place of its own is needed: the map fits to the places.</p><ul><li><strong>Search:</strong> The search field filters map, groups and list at once – by name, address, category and description.</li><li><strong>Filter:</strong> One switch per category, in the same state as the legend.</li><li><strong>Near me:</strong> The location comes from the browser, without a request to any server; the list sorts itself by distance.</li><li><strong>Save as image:</strong> The button on the map saves it as a PNG with attribution.</li></ul>',
    'Darstellung „Bild“' => 'Display “Image”',
    'Karte als Bild (SVG, ohne JavaScript)' => 'Map as an image (SVG, no JavaScript)',
    'Für alle, überall – auch offline' => 'For everyone, everywhere – even offline',
    '<ul><li><strong>Als Bild:</strong> Mit der Darstellung „Bild“ zeichnet der Server die Karte als SVG – ohne JavaScript, schnell geladen, scharf beim Drucken und hell oder dunkel nach dem Farbschema des Geräts.</li><li><strong>Barrierefrei:</strong> Die Orte sind mit der Tastatur erreichbar (Tab, Pfeiltasten, Enter, Esc), Such- und Filterergebnisse werden angesagt, und jede Karte mit Orten bringt eine Textfassung für Screenreader mit.</li><li><strong>Export:</strong> „Karte als Bild speichern“ legt ein PNG mit Quellenangabe ab – praktisch für Präsentationen.</li><li><strong>Offline-Karten:</strong> Mit einer PMTiles-Datei kommen Kacheln, Schriften und Symbole komplett vom eigenen Server. Den Ausschnitt erstellt ein Assistent im Backend – Ort suchen, Zoomstufen wählen, herunterladen.</li><li><strong>Formen:</strong> Das Ortsfeld zeichnet auch Flächen, Linien und Kreise – etwa ein Liefergebiet. Ob eine Adresse darin liegt, prüft maps auf dem Server.</li></ul>' => '<ul><li><strong>As an image:</strong> With the display “Image” the server draws the map as SVG – without JavaScript, quick to load, sharp in print and light or dark following the colour scheme of the device.</li><li><strong>Accessible:</strong> The places can be reached with the keyboard (Tab, arrow keys, Enter, Esc), search and filter results are announced, and every map with places brings a text version for screen readers.</li><li><strong>Export:</strong> “Save map as image” stores a PNG with attribution – handy for presentations.</li><li><strong>Offline maps:</strong> With a PMTiles file, tiles, fonts and symbols come entirely from your own server. An assistant in the backend creates the extract – search a place, choose zoom levels, download.</li><li><strong>Shapes:</strong> The location field also draws areas, lines and circles – a delivery area, for example. Whether an address lies inside, maps checks on the server.</li></ul>',
    'Karten im PDF' => 'Maps in a PDF',
    '<p>Dieselben SVG-Karten landen auch im PDF: Das AddOn pdf setzt sie mit dompdf scharf in das Dokument, ohne Kartendienst. Das Beispiel zeigt eine Anfahrt zum Dom und die fünf nächsten Orte aus der Tabelle.</p><p><a href="/index.php?rex-api-call=fluid_demo_pdf&amp;lang=de">Als PDF herunterladen</a> · <a href="https://github.com/KLXM/pdf">pdf auf GitHub</a></p>' => '<p>The same SVG maps also go into a PDF: the pdf addon places them sharply in the document with dompdf, without a map service. The example shows directions to the cathedral and the five nearest places from the table.</p><p><a href="/index.php?rex-api-call=fluid_demo_pdf&amp;lang=en">Download as PDF</a> · <a href="https://github.com/KLXM/pdf">pdf on GitHub</a></p>',
    // Page „Schriften“
    'Schriften' => 'Fonts',
    'fluid plus · Schriften' => 'fluid plus · Fonts',
    'Jede Schrift, *vom eigenen Server*' => 'Every font, *from your own server*',
    'Im Style-Editor die passende Schrift finden, mit eigenem Probetext vergleichen und mit einem Klick laden – aus fast 2.000 freien Schriften oder der eigenen Hausschrift. Besucher laden nie etwas bei Google.' => 'Find the right font in the style editor, compare it with your own sample text and load it with one click – from almost 2,000 free fonts or your own corporate typeface. Visitors never load anything from Google.',
    'fonts auf GitHub' => 'fonts on GitHub',
    'Im Style-Editor' => 'In the style editor',
    'Suchen, vergleichen, wählen.' => 'Search, compare, choose.',
    '<p>Neben jedem Schrift-Feld im Design öffnet die Lupe die Schriftsuche. Jede Karte zeigt die Schrift mit Ihrem Probetext – geladen erst, wenn die Karte sichtbar wird.</p><p>Ein Klick lädt die Schrift auf den Server und setzt sie ins Feld; die Seite zeigt sie sofort. Danach steht sie in allen Schrift-Feldern bereit.</p>' => '<p>Next to every font field in the design, the magnifier opens the font search. Each card shows the font with your sample text – loaded only when the card becomes visible.</p><p>One click loads the font onto the server and puts it into the field; the page shows it right away. After that it is available in all font fields.</p>',
    'Filter nach Art: Serifenlos, Serifen, Auffällig, Handschrift, Festbreite
Nur variable Schriften oder nur mit Kursiv
Live-Vorschau mit eigenem Probetext' => 'Filter by kind: sans serif, serif, display, handwriting, monospace
Variable fonts only or with italic only
Live preview with your own sample text',
    'Wie Design funktioniert' => 'How design works',
    'Was dahintersteckt' => 'What is behind it',
    'Schriften, die nur kommen, wenn sie gebraucht werden.' => 'Fonts that only arrive when they are needed.',
    'Ohne Google' => 'Without Google',
    'Der Server holt Katalog und Dateien einmal über den eigenen Proxy. Besucher und Redaktion haben nie Kontakt zu Google.' => 'The server fetches catalog and files once through its own proxy. Visitors and editors never contact Google.',
    'Kits melden ihren Bedarf' => 'Kits report what they need',
    'Jedes Kit nennt seine Schriften. Fehlende kommen bei der Installation oder beim Wechsel des Kits – nichts liegt auf Vorrat herum.' => 'Every kit names its fonts. Missing ones arrive on installation or when switching kits – nothing is stocked just in case.',
    'Eigene Hausschrift' => 'Your corporate typeface',
    'Lizenzierte Schriften als woff2, woff, ttf oder otf hochladen – auch als ZIP. Eine CSS-Datei braucht es nicht.' => 'Upload licensed fonts as woff2, woff, ttf or otf – also as a ZIP. No CSS file needed.',
    'Geprüft für das Web' => 'Checked for the web',
    'Jede hochgeladene Datei wird geprüft: Format, Aufbau, Zeichenzuordnung und ob der Hersteller das Einbetten erlaubt.' => 'Every uploaded file is checked: format, structure, character mapping and whether the vendor allows embedding.',
    'Aufräumen' => 'Clean up',
    'Schriften, die keine Seite mehr nutzt, verschwinden mit einem Klick. Eigene Schriften bleiben, bis sie jemand entfernt.' => 'Fonts no page uses any more disappear with one click. Own fonts stay until someone removes them.',
    'Lizenz dabei' => 'License included',
    'Nur freie Lizenzen aus dem Katalog; der Lizenztext liegt als LICENSE.txt neben jeder Schrift.' => 'Only free licenses from the catalog; the license text sits next to every font as LICENSE.txt.',
    'System › Schriften' => 'System › Fonts',
    '<p>Admins sehen alle installierten Schriften mit Vorschau, Lizenz, Größe je Seite und wer sie braucht. Hier laden sie eigene Schriften hoch, installieren fehlende und entfernen, was niemand mehr nutzt.</p><p>Fehlt einer Hausschrift die CSS-Datei, liest das AddOn Stärke, Stil und variable Achse aus den Dateien selbst und schreibt die Regeln dazu.</p>' => '<p>Admins see all installed fonts with preview, license, size per page and who needs them. Here they upload own fonts, install missing ones and remove what nobody uses any more.</p><p>If a corporate typeface comes without a CSS file, the add-on reads weight, style and variable axis from the files itself and writes the rules.</p>',
    'Web-Prüfung jeder Datei
Lizenz bestätigen, Lizenztext als LICENSE.txt
Auch für Projekte ohne fluid' => 'Web check of every file
Confirm the license, license text as LICENSE.txt
Also for projects without fluid',
    'Was die Web-Prüfung abweist' => 'What the web check rejects',
    '<ul><li><strong>Keine Schrift:</strong> Dateien, die nur so heißen – geprüft wird die Signatur, nicht die Endung.</li><li><strong>Beschädigt:</strong> unvollständige Dateien und fehlende Tabellen oder Umrisse.</li><li><strong>Symbolschriften:</strong> ohne Unicode-Zuordnung stünden statt Buchstaben Symbole auf der Seite.</li><li><strong>Einbetten verboten:</strong> Schriften, deren Hersteller das Einbetten untersagt.</li></ul><p>Hinweise statt Ablehnung gibt es bei unkomprimierten TTF- und OTF-Dateien und bei sehr großen Dateien – dort lädt woff2 meist deutlich schneller.</p>' => '<ul><li><strong>Not a font:</strong> files that are only named like one – the signature is checked, not the extension.</li><li><strong>Damaged:</strong> incomplete files and missing tables or outlines.</li><li><strong>Symbol fonts:</strong> without a Unicode mapping the page would show symbols instead of letters.</li><li><strong>Embedding forbidden:</strong> fonts whose vendor prohibits embedding.</li></ul><p>Uncompressed TTF and OTF files and very large files get a note instead of a rejection – woff2 usually loads much faster.</p>',
    'Schriften im Kit und im eigenen Code' => 'Fonts in the kit and in your own code',
    'Das AddOn fonts kennt fluid nicht und läuft in jedem REDAXO-6-Projekt.' => 'The fonts add-on does not know fluid and runs in every REDAXO 6 project.',
    'Mehr im README von fonts.' => 'More in the README of fonts.',
    'Fast 2.000 freie Schriften oder die eigene Hausschrift – vom eigenen Server, mit Live-Vorschau im Style-Editor.' => 'Almost 2,000 free fonts or your own corporate typeface – from your own server, with a live preview in the style editor.',
    // KLXM AddOns (December 2026)
    'KLXM AddOns' => 'KLXM addons',
    'Open Source · MIT' => 'Open source · MIT',
    'KLXM AddOns für REDAXO 6' => 'KLXM addons for REDAXO 6',
    'Neunzehn AddOns aus einer Hand: fluid und alles, was eine Website braucht. Die meisten laufen in jedem REDAXO-6-Projekt – auch ohne fluid.' => 'Nineteen addons from one source: fluid and everything a website needs. Most of them run in any REDAXO 6 project – without fluid, too.',
    '<p class="t-warn"><strong>In Entwicklung:</strong> REDAXO 6 entsteht noch, die AddOns sind Betas. Installation mit Composer, Quellcode und Doku auf GitHub, alles unter MIT-Lizenz.</p><p>Diese Website läuft selbst mit ihnen – vieles, was hier zu sehen ist, lässt sich nach „Demo starten“ gleich ausprobieren.</p>' => '<p class="t-warn"><strong>In development:</strong> REDAXO 6 is still being built, the addons are betas. Installation with Composer, source code and docs on GitHub, everything under the MIT license.</p><p>This website runs on them itself – much of what you see here can be tried right away after “Start demo”.</p>',
    'Bearbeiten direkt auf der Website: Texte, Elemente, Layout und Design dort, wo Besucher die Seite sehen.' => 'Editing right on the website: text, elements, layout and design where visitors see the page.',
    'Das vollständige fluid: komplette Websites aus fertigen Elementen, ohne eigene Module.' => 'The complete fluid: entire websites built from ready-made elements, without custom modules.',
    'Demo-Modus für fluid: Besucher probieren das Bearbeiten aus – gespeichert wird nichts.' => 'Demo mode for fluid: visitors try out editing – nothing is saved.',
    'Beispiel-Kit für Einsteiger: ein komplettes eigenes Kit mit dem CSS-Framework Bulma.' => 'Beginner example: a complete kit of your own with the CSS framework Bulma.',
    'fluid und seine Familie' => 'fluid and its family',
    'Der Kern, das volle Paket, ein Demo-Modus und ein Beispiel-Kit zum Nachbauen.' => 'The core, the full package, a demo mode and an example kit to rebuild.',
    'WYSIWYG- und Markdown-Editor auf Basis von TipTap – im Backend, in Collections und auf der Website.' => 'WYSIWYG and Markdown editor based on TipTap – in the backend, in collections and on the website.',
    'Zerstörungsfreie Bildbearbeitung: zuschneiden, drehen, entzerren, Ausschnitt je Bildformat.' => 'Non-destructive image editing: crop, rotate, correct perspective, a crop per image format.',
    'Videos im Medienpool analysieren, für das Web optimieren, schneiden, Poster und Untertitel setzen.' => 'Analyse videos in the media pool, optimise for the web, trim, set posters and subtitles.',
    'Video- und Audio-Player mit Video.js 10 – Medienpool, HLS, YouTube und Vimeo mit derselben Bedienung.' => 'Video and audio player with Video.js 10 – media pool, HLS, YouTube and Vimeo with the same controls.',
    'Alternativtext je Sprache und „dekorativ“ für Bilder im Medienpool – eine Regel für alle AddOns.' => 'Alternative text per language and “decorative” for media pool images – one rule for all addons.',
    'Glossar für REDAXO 6: Begriffe werden im Text automatisch markiert und beim Darüberfahren erklärt.' => 'Glossary for REDAXO 6: terms are marked in the text automatically and explained on hover.',
    'Inhalte und Medien' => 'Content and media',
    'Texte, Bilder, Videos' => 'Text, images, videos',
    'Für die Redaktion: Editor, Bild- und Video-Bearbeitung, Player, Alternativtexte und Glossar – im Backend und mit fluid auf der Website.' => 'For editors: text editor, image and video editing, player, alternative texts and glossary – in the backend and, with fluid, on the website.',
    'Website-Suche mit Tippfehler-Toleranz – ohne externen Dienst, Index je Sprache als SQLite-Datei.' => 'Site search with typo tolerance – no external service, one SQLite index per language.',
    'Ergänzt yrewrite um GEO, Weiterleitungen, Kurzlinks, 404-Protokoll, IndexNow und eine Anmeldung für alle Domains.' => 'Extends yrewrite with GEO, redirects, short links, a 404 log, IndexNow and one login for all domains.',
    'Navigation als Baum typisierter Einträge – mit Werkzeugen zum Auflösen, das Markup bleibt eigener Code.' => 'Navigation as a tree of typed items – with tools to resolve it; the markup stays your own code.',
    'Vektorkarten mit MapLibre GL – ohne API-Key, ohne Cookies, alle Anfragen über den eigenen Server.' => 'Vector maps with MapLibre GL – no API key, no cookies, every request through your own server.',
    'Cookie-Einwilligung mit geprüften Dienstvorlagen, 2-Klick-Platzhaltern und CSP ohne Inline-Code.' => 'Cookie consent with checked service presets, 2-click placeholders and CSP without inline code.',
    'Google Fonts und eigene Schriften selbst gehostet – Browser haben nie Kontakt zu Google.' => 'Self-hosted Google Fonts and custom fonts – browsers never contact Google.',
    'Zentraler Proxy für externe Inhalte: Der Browser der Besucher spricht nur mit dem eigenen Server.' => 'Central proxy for external resources: visitors’ browsers only talk to the own server.',
    'PDF-Dokumente aus HTML mit dompdf – sicher voreingestellt und für SVG gemacht.' => 'PDF documents from HTML with dompdf – secure by default and made for SVG.',
    'Befehlspalette für das Backend: mit ⌘K/Strg+K live über Seiten, Struktur, Medien und mehr suchen.' => 'Command palette for the backend: press ⌘K/Ctrl+K to search pages, structure, media and more.',
    'Website und Technik' => 'Website and technology',
    'Suche, Adressen, Datenschutz' => 'Search, addresses, privacy',
    'Was jede Website braucht: Suche, Adressen und SEO, Navigation, Karten, Einwilligung, Schriften vom eigenen Server, PDF und schnelle Wege durchs Backend.' => 'What every website needs: search, addresses and SEO, navigation, maps, consent, self-hosted fonts, PDF and quick ways through the backend.',
    'Jedes AddOn ist ein eigenes Composer-Paket.' => 'Every addon is a Composer package of its own.',
    'Neue AddOns erscheinen nach „php bin/console cache:clear“ im Backend.' => 'New addons appear in the backend after “php bin/console cache:clear”.',
    'fluid (Kern)' => 'fluid (core)',
    'Was fluid kann' => 'What fluid does',
    '<p>fluid ist der Kern: Texte, Elemente und Layout werden direkt auf der Website bearbeitet, über eine Leiste oben auf der Seite. Unter der Haube bleibt alles REDAXO – jedes Element ist ein Slice mit Arbeitsversion, Rechten und Historie des Cores. Eigene Module und Templates bleiben erhalten; eigene Elemente sind Module mit Feld-Attributen.</p>' => '<p>fluid is the core: text, elements and layout are edited right on the website, from a bar at the top of the page. Under the hood it is all REDAXO – every element is a slice with the core\'s work version, permissions and history. Your own modules and templates stay; custom elements are modules with field attributes.</p>',
    'Texte direkt auf der Seite ändern, mit schwebender Leiste (TipTap)
Elemente einfügen, verschieben, verdoppeln, online/offline schalten
Entwurf und Veröffentlichen, Versionen mit Vorschau, Vergleich und Wiederherstellen
Seitenbaum, neue Seiten aus Vorlagen, Adressen und SEO über yrewrite
Design-Editor für Farben, Schriften und Formen mit Kontrastprüfung
Mehrsprachigkeit und Rollen über die Modulrechte von REDAXO' => 'Edit text right on the page with a floating toolbar (TipTap)
Insert, move, duplicate elements and switch them online/offline
Draft and publish, versions with preview, comparison and restore
Page tree, new pages from templates, addresses and SEO via yrewrite
Design editor for colours, fonts and shapes with contrast check
Multiple languages and roles via REDAXO\'s module permissions',
    'So sieht es aus' => 'What it looks like',
    'Design-Leiste: Vorlagen direkt auf der Seite wechseln' => 'Design bar: switch templates right on the page',
    'Element gewählt, rechts die Seitenleiste mit seinen Feldern' => 'Element selected, its fields in the sidebar on the right',
    'Im Backend: Layout mit Spalten – echte Slices' => 'In the backend: layout with columns – real slices',
    'Voraussetzungen: REDAXO 6, PHP 8.5, tiptap; optional yrewrite, YForm' => 'Requirements: REDAXO 6, PHP 8.5, tiptap; optional yrewrite, YForm',
    'Was fluid_plus kann' => 'What fluid_plus does',
    '<p>fluid plus setzt auf fluid auf und bringt alles für vollständige Websites mit. Herzstück ist das Kit „NativeCSS“ mit rund 30 Elementen und Design-Vorlagen. Dazu kommen Formulare und Datenlisten mit YForm, News, Suche, Glossar und Diagramme – so wie auf fluid.klxm.de.</p>' => '<p>fluid plus builds on fluid and adds everything needed for complete websites. At its heart is the “NativeCSS” kit with around 30 elements and design presets. On top come forms and data lists with YForm, news, search, glossary and charts – just like on fluid.klxm.de.</p>',
    'Kit „NativeCSS“ mit rund 30 Elementen, von Text + Bild bis Video & Audio
Formulare zum Zusammenklicken, auch in Schritten, mit Postfach für Anfragen
Datenlisten als Karten, Liste oder Tabelle mit eigener Adresse je Eintrag
News als Seiten oder Datensätze, mit Schlagworten und RSS
Suche mit Tippfehler-Toleranz, Glossar und Diagramme (ECharts)
Knopf „Darstellung“ für Besucher: Farbschema, Kontrast, Schriftgröße' => '“NativeCSS” kit with around 30 elements, from text + image to video & audio
Click-together forms, also in steps, with an inbox for requests
Data lists as cards, list or table with an address per entry
News as pages or records, with tags and RSS
Typo-tolerant search, glossary and charts (ECharts)
“Display” button for visitors: colour scheme, contrast, font size',
    'Elemente aus dem Kit NativeCSS' => 'Elements of the NativeCSS kit',
    'Formular in Schritten mit YForm' => 'Form in steps with YForm',
    'News: Übersicht mit Aufmacher und Schlagworten' => 'News: overview with lead story and tags',
    'Voraussetzungen: REDAXO 6, PHP 8.5, fluid, yrewrite, YForm 6 (weitere KLXM-AddOns kommen mit)' => 'Requirements: REDAXO 6, PHP 8.5, fluid, yrewrite, YForm 6 (further KLXM addons included)',
    'Was fluid_demo kann' => 'What fluid_demo does',
    '<p>fluid_demo macht aus einer fluid-Website eine Demo zum Ausprobieren. Besucher starten per Knopf „Demo starten“ und bearbeiten die Seiten ohne Anmeldung. Die Änderungen bleiben nur im eigenen Browser, gedacht für Vorführungen, Schulungen und öffentliche Demo-Websites.</p>' => '<p>fluid_demo turns a fluid website into a demo to try out. Visitors click “Start demo” and edit the pages without logging in. Changes stay in their own browser only – made for presentations, training and public demo websites.</p>',
    'Start per Knopf mit Bot-Prüfung, ohne Dienste und Cookies Dritter
Bearbeiten wie echt: Texte, Elemente einfügen, verschieben, löschen
Jede Gast-Anfrage läuft in einer Transaktion, die zurückgerollt wird
Gäste sehen nur die veröffentlichte Fassung, nie Entwürfe
Rechte wie ein gewählter Benutzer ohne Admin-Rechte
Begrenzung je IP, „Zurücksetzen“ und „Demo beenden“ jederzeit' => 'Start by button with a bot check, no third-party services or cookies
Editing as for real: change text, insert, move and delete elements
Every guest request runs in a transaction that is rolled back
Guests only see the published version, never drafts
Permissions of a chosen user without admin rights
Rate limits per IP, “Reset” and “End demo” at any time',
    'Voraussetzungen: REDAXO 6, PHP 8.5, fluid und fluid plus' => 'Requirements: REDAXO 6, PHP 8.5, fluid and fluid plus',
    '„Demo starten“: Besucher bearbeiten, gespeichert wird nichts' => '“Start demo”: visitors edit, nothing is saved',
    'Was fluid_kit_bulma kann' => 'What fluid_kit_bulma does',
    '<p>Ein komplettes eigenes Kit für fluid mit Bulma – klein, kommentiert, zum Nachbauen. Es zeigt: Ein Element ist ein Modul, Felder und output() in einer Klasse. Das Kit braucht nur fluid, nicht fluid plus.</p>' => '<p>A complete kit of your own for fluid with Bulma – small, commented, ready to rebuild. It shows that an element is a module: fields and output() in one class. The kit needs only fluid, not fluid plus.</p>',
    'Template, zwölf Elemente und Design-Werte
Elemente in Lese-Reihenfolge, vom kleinsten Hinweis bis zum Formular
Galerie, Karten, Fragen & Antworten, Spalten und mehr
Anleitung in acht Schritten auf bulma.fluid.klxm.de
Als eigene Website mit Beispielinhalten per Konsolenbefehl' => 'Template, twelve elements and design values
Elements in reading order, from the smallest notice to the form
Gallery, cards, FAQ, columns and more
Eight-step guide on bulma.fluid.klxm.de
Set up as a website with sample content by console command',
    'Voraussetzungen: REDAXO 6, PHP 8.5, fluid; optional yrewrite, YForm, image_editor' => 'Requirements: REDAXO 6, PHP 8.5, fluid; optional yrewrite, YForm, image_editor',
    'Startseite des Bulma-Kits' => 'Start page of the Bulma kit',
    'Was tiptap kann' => 'What tiptap does',
    '<p>Ein Text-Editor für REDAXO 6 auf Basis von TipTap (ProseMirror). Profile entstehen per Klick im Builder oder als PHP-Klasse, versioniert mit dem Projekt. Im Inline-Modus wird ein Element der Seite selbst zum Editor – so arbeitet fluid.</p>' => '<p>A text editor for REDAXO 6 based on TipTap (ProseMirror). Profiles are built by clicking in the builder or as PHP classes, versioned with the project. In inline mode an element of the page itself becomes the editor – this is how fluid works.</p>',
    'Markdown oder HTML je Profil, Quelltext mit Auszeichnung
Toolbar-Builder per Drag & Drop, Import und Export als JSON
Linkmap, Medienpool und Links auf YForm-Datensätze
Formate als CSS-Klassen, ohne style-Attribute (CSP-tauglich)
YouTube und Vimeo mit 2-Klick-Platzhalter, lokale Videos
Erweiterbar: AddOns melden Werkzeuge, Profile und Formate an' => 'Markdown or HTML per profile, highlighted source code
Drag-and-drop toolbar builder, import and export as JSON
Linkmap, media pool and links to YForm records
Formats as CSS classes, no style attributes (CSP-friendly)
YouTube and Vimeo with two-click placeholder, local videos
Extensible: addons register tools, profiles and formats',
    'Der Editor mit Werkzeugleiste' => 'The editor with its toolbar',
    'Inline: die Seite selbst wird zum Editor' => 'Inline: the page itself becomes the editor',
    'Toolbar-Builder für Profile' => 'Toolbar builder for profiles',
    'Voraussetzungen: REDAXO 6, PHP 8.5; läuft auch ohne fluid' => 'Requirements: REDAXO 6, PHP 8.5; works without fluid too',
    'Was image_editor kann' => 'What image_editor does',
    '<p>Bilder werden im Medienpool und mit fluid direkt auf der Website bearbeitet. Das Original bleibt unverändert, gespeichert werden nur die Schritte. Für Formate wie 16:9, 4:3, 1:1 oder 4:5 lässt sich der sichtbare Ausschnitt einzeln festlegen.</p>' => '<p>Images are edited in the media pool and, with fluid, right on the website. The original stays untouched; only the steps are stored. For formats such as 16:9, 4:3, 1:1 or 4:5 the visible crop can be set individually.</p>',
    'Zuschneiden, Drehen, Spiegeln, Ausrichten und Entzerren
Anpassen: Effekte, Sättigung, Helligkeit, Kontrast, Schärfe
Fokuspunkt und Einpassen mit unscharfem Hintergrund oder Farbe
Eigener Ausschnitt je Bildformat, sonst um den Fokuspunkt
Ausgabe mit srcset, Alt-Text und AVIF/WebP über den Media Manager' => 'Crop, rotate, flip, straighten and correct perspective
Adjust: effects, saturation, brightness, contrast, sharpness
Focus point and fit with blurred background or colour
Own crop per image format, otherwise around the focus point
Output with srcset, alt text and AVIF/WebP via the media manager',
    'Zuschneiden, Drehen und Anpassen – das Original bleibt' => 'Crop, rotate and adjust – the original stays',
    'Bearbeiten direkt im Medienpool' => 'Editing right in the media pool',
    'Voraussetzungen: REDAXO 6, PHP 8.5 mit GD; optional Imagick; läuft auch ohne fluid' => 'Requirements: REDAXO 6, PHP 8.5 with GD; optional Imagick; works without fluid too',
    'Was video_editor kann' => 'What video_editor does',
    '<p>Der Video-Editor bearbeitet Videos direkt im Medienpool, mit ffmpeg und als Aufträge im Hintergrund. Eine Analyse bewertet die Web-Tauglichkeit und schlägt passende Vorlagen vor. Mit fluid plus stehen Web-Fassungen, Poster und Untertitel im Element „Video“ bereit.</p>' => '<p>The video editor works on videos right in the media pool, with ffmpeg and as background jobs. An analysis rates web suitability and suggests matching presets. With fluid plus, web versions, posters and subtitles are available in the “Video” element.</p>',
    'Analyse mit Bewertung der Web-Tauglichkeit von 0 bis 100
Vorlagen: Web 1080p, 720p, 480p, WebM, Archiv, Ton entfernen
Schneiden auf der Zeitleiste, schnell oder bildgenau
Poster auf das Bild genau wählen
Untertitel und Kapitel mit Live-Vorschau, Import von VTT und SRT
Rechte in drei Stufen: ansehen, bearbeiten, Original ersetzen' => 'Analysis with a web suitability score from 0 to 100
Presets: web 1080p, 720p, 480p, WebM, archive, remove audio
Trim on a timeline, fast or frame-accurate
Pick the poster frame precisely
Subtitles and chapters with live preview, VTT and SRT import
Permissions in three levels: view, edit, replace original',
    'Panel im Medienpool mit Bewertung der Web-Tauglichkeit' => 'Panel in the media pool with web suitability score',
    'Schneiden auf der Zeitleiste' => 'Trimming on the timeline',
    'Untertitel mit Live-Vorschau' => 'Subtitles with live preview',
    'Voraussetzungen: REDAXO 6, PHP 8.5, ffmpeg und ffprobe ab 4.4; läuft auch ohne fluid' => 'Requirements: REDAXO 6, PHP 8.5, ffmpeg and ffprobe 4.4+; works without fluid too',
    'Was videojs kann' => 'What videojs does',
    '<p>Player für Video und Audio auf dem gemeinsamen Kern klxm/videojs_base. In fluid plus spielt das Element „Video &amp; Audio“ damit, Farben und Ecken kommen aus dem Kit. Ohne fluid gibt es ein Modul und eine PHP-API.</p>' => '<p>Player for video and audio on the shared core klxm/videojs_base. In fluid plus, the “Video &amp; Audio” element uses it, with colours and corners from the kit. Without fluid there is a module and a PHP API.</p>',
    'Video, Audio und HLS aus dem Medienpool, YouTube und Vimeo per Adresse
YouTube und Vimeo laden nie vor einem Klick, mit consent_kit hinter 2-Klick-Platzhalter
Mit video_editor: Webfassungen, Standbild, Untertitel und Kapitel automatisch
Barrierefrei: Titel, Untertitel und Kapitel als <track>, Bedienung per Tastatur
CSP: kein Inline-Code, Dateien laden nur auf Seiten mit Player
Gestaltung mit Live-Vorschau: Akzentfarbe, Ecken, Rahmen, Schrift' => 'Video, audio and HLS from the media pool, YouTube and Vimeo by URL
YouTube and Vimeo never load before a click, behind a 2-click placeholder with consent_kit
With video_editor: web versions, still, subtitles and chapters added automatically
Accessible: titles, subtitles and chapters as <track>, keyboard controls
CSP: no inline code, files load only on pages with a player
Design page with live preview: accent colour, corners, border, font',
    'Video im Element von fluid plus' => 'Video in the fluid plus element',
    'Gestaltung mit Live-Vorschau' => 'Design with live preview',
    'YouTube erst nach Einwilligung' => 'YouTube only after consent',
    'Voraussetzungen: REDAXO 6, PHP 8.5; optional video_editor, consent_kit' => 'Requirements: REDAXO 6, PHP 8.5; optional video_editor, consent_kit',
    'Was meta_extras kann' => 'What meta_extras does',
    '<p>Ein gemeinsamer Ort für Metafelder, die mehrere AddOns nutzen, damit keine Spalte doppelt angelegt wird. Den Anfang macht die Barrierefreiheit von Bildern: Alternativtext je Sprache und der Schalter „dekorativ“. fluid, tiptap und image_editor verwenden dieselbe Regel für das alt-Attribut.</p>' => '<p>One place for meta fields that several addons share, so that no column is defined twice. It starts with accessibility of images: alternative text per language and the “decorative” checkbox. fluid, tiptap and image_editor use the same rule for the alt attribute.</p>',
    'Alternativtext je Sprache für Bilder im Medienpool
Schalter „dekorativ“: solche Bilder bekommen alt=""
Felder nur bei Bildern, nicht bei Videos oder PDFs
Eine Regel: eigener Text, dann dekorativ, dann Alternativtext, dann Titel
Genutzt von fluid, tiptap und image_editor
Nachfolger von klxm/klxm_meta, Spalten und Daten bleiben gleich' => 'Alternative text per language for images in the media pool
“Decorative” checkbox: such images get alt=""
Fields for images only, not for videos or PDFs
One rule: explicit text, then decorative, then alternative text, then title
Used by fluid, tiptap and image_editor
Successor of klxm/klxm_meta, columns and data stay the same',
    'Voraussetzungen: REDAXO 6, PHP 8.5' => 'Requirements: REDAXO 6, PHP 8.5',
    'Alternativtext je Sprache und „dekorativ“ im Medienpool' => 'Alternative text per language and “decorative” in the media pool',
    'Was glossary kann' => 'What glossary does',
    '<p>Begriffe mit Schreibweisen, Kurztext und Erklärung werden als YForm-Tabelle gepflegt, je Sprache oder für alle Sprachen. Beim ersten Vorkommen auf einer Seite oder je Abschnitt markiert das AddOn sie automatisch und zeigt die Erklärung beim Darüberfahren oder Antippen. Das Glossar funktioniert mit und ohne fluid.</p>' => '<p>Terms with spellings, short text and explanation are kept in a YForm table, per language or for all languages. The addon marks them automatically on their first occurrence on a page or per section and shows the explanation on hover or tap. The glossary works with and without fluid.</p>',
    'Begriffe mit Schreibweisen, Kurztext und Erklärung als YForm-Tabelle
Automatisch markieren (abschaltbar), nie in Links, Überschriften, Navigation oder Code
Bereiche mit data-glossary="off" ausnehmen
Modul „Glossar“: Übersicht A–Z und eigene Detailseite je Begriff
Mit tiptap: Text-Editor für die Erklärung
Mit fluid plus: Schnellglossar im Editor, Element „Glossar“, Begriffe in interaktiven Bildern' => 'Terms with spellings, short text and explanation in a YForm table
Automatic marking (optional), never in links, headings, navigation or code
Exclude areas with data-glossary="off"
Module “Glossary”: A–Z overview and a detail page per term
With tiptap: text editor for the explanation
With fluid plus: quick glossary in the editor, element “Glossary”, terms in interactive images',
    'Erklärung beim Darüberfahren' => 'Explanation on hover',
    'Übersicht A–Z' => 'A–Z overview',
    'Begriffe im Backend' => 'Terms in the backend',
    'Voraussetzungen: REDAXO 6, PHP 8.5, YForm; optional tiptap' => 'Requirements: REDAXO 6, PHP 8.5, YForm; optional tiptap',
    'Was search kann' => 'What search does',
    '<p>Volltextsuche über die veröffentlichten Seiten und über Datensätze wie News, Termine oder Projekte. Der Index liegt je Sprache als SQLite-Datei (Loupe) und baut sich nach Änderungen selbst neu auf. Mit fluid liest search die Elemente samt Layouts und Spalten, ohne fluid die Felder normaler Module.</p>' => '<p>Full-text search across published pages and records such as news, events or projects. The index is stored per language as an SQLite file (Loupe) and rebuilds itself after changes. With fluid, search reads the elements including layouts and columns; without fluid, it reads the fields of ordinary modules.</p>',
    'Tippfehler-Toleranz und Wortstämme: „elemnte“ findet „Elemente“
Eigener Index je Sprache, Texte in der Sprache der Seite
Nur Öffentliches: jeder Treffer wird vor der Ausgabe erneut geprüft
Datensätze aus YForm mit Art und Datum, z. B. „Termin · 26. November 2026“
Fertiges Formular ohne JavaScript und Inline-Styles, CSP-fest – oder eigenes Markup per API
Keine eigenen Datenbanktabellen, kein externer Dienst' => 'Typo tolerance and stemming: “elemnte” finds “Elemente”
Separate index per language, texts in the page’s language
Public content only: every hit is checked again before output
YForm records with type and date, e.g. “Event · 26 November 2026”
Ready-made form without JavaScript or inline styles, CSP-safe – or your own markup via API
No database tables of its own, no external service',
    'Treffer aus Datensätzen mit Art und Datum' => 'Hits from records with type and date',
    'Tippfehler: „elemnte“ findet „Elemente“' => 'Typo: “elemnte” finds “Elemente”',
    'Voraussetzungen: REDAXO 6, PHP 8.5, pdo_sqlite; optional fluid, yrewrite' => 'Requirements: REDAXO 6, PHP 8.5, pdo_sqlite; optional fluid, yrewrite',
    'Was routes kann' => 'What routes does',
    '<p>Adressen, Domains, SEO-Felder und sitemap.xml bleiben bei yrewrite – routes ergänzt, was dort fehlt. Dazu gehören llms.txt, Markdown-Fassungen jeder Seite und Regeln für KI-Crawler je Domain. Einstellungen sind im Backend oder per Klasse im Code möglich; der Code geht vor.</p>' => '<p>URLs, domains, SEO fields and sitemap.xml stay with yrewrite – routes adds what is missing there. This includes llms.txt, a Markdown version of every page and rules for AI crawlers per domain. Settings can be made in the backend or as a class in code; code takes precedence.</p>',
    'llms.txt und Markdown-Fassung jeder Seite für KI-Assistenten
KI-Crawler je Domain erlauben, nur Training sperren oder alle sperren
Weiterleitungen mit Platzhalter, 301–308 und 410, Ablaufdatum, CSV-Import
Kurzlinks mit Klickzähler, 404-Protokoll ohne IP und Referrer
IndexNow: Änderungen an Suchmaschinen melden
„SEO & KI“: Hinweise mit Punktzahl für Redakteure, mit fluid plus im Editor' => 'llms.txt and a Markdown version of every page for AI assistants
AI crawlers per domain: allow all, block training only, or block all
Redirects with wildcards, 301–308 and 410, expiry date, CSV import
Short links with click counts, 404 log without IP or referrer
IndexNow: report changes to search engines
“SEO & AI”: scored advice for editors, in the editor with fluid plus',
    '„SEO & KI“: Hinweise für die Redaktion' => '“SEO & AI”: advice for editors',
    'Weiterleitungen mit Platzhaltern' => 'Redirects with wildcards',
    'Domains und Einstellungen' => 'Domains and settings',
    'Voraussetzungen: REDAXO 6, PHP 8.5, yrewrite 3' => 'Requirements: REDAXO 6, PHP 8.5, yrewrite 3',
    'Was nav kann' => 'What nav does',
    '<p>nav liest den Seitenbaum und liefert Einträge mit Adresse, Menütitel, Link-Ziel und dem Hinweis, ob ein Eintrag aktuell oder aktiv ist. Daraus entstehen Hauptmenü, Handy-Menü, Seitennavigation, Brotkrumen oder JSON – mit genau dem Markup, das das Template braucht. Nachfolger von navigation_array für REDAXO 6.</p>' => '<p>nav reads the page tree and returns items with URL, menu title, link target and whether an item is current or active. From these, templates build main menus, mobile menus, side navigation, breadcrumbs or JSON – with exactly the markup they need. Successor of navigation_array for REDAXO 6.</p>',
    'Kategorien, auf Wunsch Artikel und Datensätze mit Detailseite
Offline-Seiten, Seiten ohne Recht und ausgeblendete Seiten fehlen von selbst
aria-current an der aktuellen Seite, Klasse „active“ auf dem Weg dorthin
Optionen für Start, Tiefe, Filter und „nur aktiver Zweig“
Metafelder für Redakteure: Menütitel, Link-Ziel, ausblenden
Mehrere Websites mit yrewrite, einfache Ausgaben mit NavMenu und NavBreadcrumb' => 'Categories, optionally articles and records with a detail page
Offline pages, pages without permission and hidden pages are left out automatically
aria-current on the current page, class “active” along the path
Options for start, depth, filters and “active branch only”
Meta fields for editors: menu title, link target, hide
Multiple websites with yrewrite, simple output with NavMenu and NavBreadcrumb',
    'Voraussetzungen: REDAXO 6, PHP 8.5; optional yrewrite' => 'Requirements: REDAXO 6, PHP 8.5; optional yrewrite',
    'Menü aus nav – das Markup bleibt im Template' => 'Menu from nav – the markup stays in the template',
    'Was maps kann' => 'What maps does',
    '<p>Interaktive Karten mit kostenlosen Kartenstilen, Themes in den Farben der Website, Markern, Routen und einem Koordinaten-Picker. Alle Anfragen laufen über den eigenen Server (Proxy). Einsetzbar als Element in fluid plus, als Modul, als HTML-Tag, aus PHP oder auf statischen Seiten.</p>' => '<p>Interactive maps with free map styles, themes in the website’s colours, markers, routes and a coordinate picker. All requests go through your own server (proxy). Usable as an element in fluid plus, as a module, as an HTML tag, from PHP or on static pages.</p>',
    'Kartenstile von OpenFreeMap, VersaTiles, basemap.de und Satellitenbild
Themes aus zwei, drei Farben der Website, dunkler Modus
Marker mit eigenen Symbolen, Gruppierung vieler Orte, GeoJSON und Regionen
Routen für Auto, Rad und zu Fuß mit Abbiegehinweisen
Karten als SVG vom Server – ohne JavaScript, etwa für PDFs und E-Mails
Barrierefrei geprüft (WCAG 2.2 AA), CSP-tauglich ohne Inline-Skript' => 'Map styles from OpenFreeMap, VersaTiles, basemap.de and satellite imagery
Themes from two or three website colours, dark mode
Markers with custom icons, clustering of many places, GeoJSON and regions
Routes by car, bike and on foot with turn-by-turn directions
Maps as SVG from the server – no JavaScript, e.g. for PDFs and emails
Accessibility checked (WCAG 2.2 AA), CSP-ready without inline scripts',
    'Karte in den Farben der Website' => 'Map in the colours of the website',
    'Eigene Symbole und Legende' => 'Custom icons and legend',
    'Theme-Editor im Backend' => 'Theme editor in the backend',
    'Voraussetzungen: REDAXO 6, PHP 8.5, klxm/proxy; optional YForm 6' => 'Requirements: REDAXO 6, PHP 8.5, klxm/proxy; optional YForm 6',
    'Was consent_kit kann' => 'What consent_kit does',
    '<p>Cookie-Einwilligung auf dem gemeinsamen Kern klxm/consent_kit_base. Vor der Entscheidung laden keine Cookies, kein Speicher und kein Code der Dienste. Mit fluid kommen die Farben aus dem Design des Kits, Videos und Text-Editor fragen die Einwilligung ab.</p>' => '<p>Cookie consent on the shared core klxm/consent_kit_base. Before a decision, no cookies, no storage and no service code are loaded. With fluid, colours come from the kit’s design, and videos and the text editor ask for consent.</p>',
    'Vorlagen für über 40 Dienste mit Cookies, Laufzeiten und Drittländern
Barrierefreie Web Component, „Alle ablehnen“ gleichwertig
2-Klick-Platzhalter für Karten, Beiträge und Videos
Google Consent Mode v2 und Global Privacy Control
Nachweis-Protokoll ohne IP-Adresse, Export als CSV
Modul „Dienste und Cookies“ für die Datenschutzerklärung, immer aktuell' => 'Presets for more than 40 services with cookies, lifetimes and third countries
Accessible web component, “Reject all” on equal footing
2-click placeholders for maps, posts and videos
Google Consent Mode v2 and Global Privacy Control
Proof log without IP address, CSV export
“Services and cookies” module for the privacy policy, always up to date',
    'Der Hinweis – „Alle ablehnen“ gleichwertig' => 'The notice – “Reject all” on equal footing',
    'Einstellungen je Dienst' => 'Settings per service',
    'Voraussetzungen: REDAXO 6, PHP 8.5, klxm/consent_kit_base, klxm/proxy' => 'Requirements: REDAXO 6, PHP 8.5, klxm/consent_kit_base, klxm/proxy',
    'Was fonts kann' => 'What fonts does',
    '<p>Schriften aus der Google-Fonts-Sammlung und eigene Schriften werden auf dem eigenen Server abgelegt und erst bei Bedarf installiert. Katalog und Dateien holt der Server einmal über klxm/proxy; Browser von Redaktion und Besuchern sprechen nie mit Google, Fontsource oder jsDelivr. AddOns und fluid-Kits melden ihre Schriften selbst.</p>' => '<p>Fonts from the Google Fonts collection and custom fonts are stored on the own server and installed only when needed. The server fetches catalog and files once through klxm/proxy; browsers of editors and visitors never talk to Google, Fontsource or jsDelivr. Addons and fluid kits report the fonts they need.</p>',
    'Katalog durchsuchen mit Filtern und Live-Vorschau mit eigenem Probetext
Installation mit font.css und LICENSE.txt, nur freie Lizenzen
AddOns und Kits melden benötigte Schriften mit #[AsFontUsage]
Eigene Schriften hochladen (woff2, woff, ttf, otf oder ZIP) mit Web-Prüfung
Nicht verwendete Schriften mit einem Klick entfernen
In fluid: Schriftsuche direkt im Style-Editor' => 'Browse the catalog with filters and a live preview with custom sample text
Installation with font.css and LICENSE.txt, free licenses only
Addons and kits report required fonts with #[AsFontUsage]
Upload custom fonts (woff2, woff, ttf, otf or ZIP) with web checks
Remove unused fonts with one click
In fluid: font search right in the style editor',
    'Schriften unter System' => 'Fonts under System',
    'Schriftsuche im Style-Editor von fluid' => 'Font search in fluid’s style editor',
    'Voraussetzungen: REDAXO 6, PHP 8.5, klxm/proxy' => 'Requirements: REDAXO 6, PHP 8.5, klxm/proxy',
    'Was proxy kann' => 'What proxy does',
    '<p>Kartenkacheln, Schriften, Vorschaubilder oder APIs laufen über einen gemeinsamen Proxy. AddOns melden ihre Quellen an, der Server holt beim Anbieter, prüft und speichert die Antwort. Der Anbieter sieht weder IP-Adresse noch Cookies oder Referer der Besucher.</p>' => '<p>Map tiles, fonts, thumbnails or APIs go through one shared proxy. Addons register their sources; the server fetches from the provider, checks and stores the response. The provider sees neither the visitors’ IP address nor their cookies or referer.</p>',
    'Positivliste je Quelle, Weiterleitungen nur auf erlaubte Adressen
HTML, SVG, XML und Skripte werden nie ausgeliefert
Größengrenzen, kurze Zeitlimits, Begrenzung je Besucher
Cache mit ETag/304, Cache-Control und Bereichsanfragen
Quellen per #[AsProxySource] anmelden, Übersicht unter System › Proxy
Mitgelieferte Quelle für Vorschaubilder von YouTube und Vimeo' => 'Allow list per source, redirects only to allowed addresses
HTML, SVG, XML and scripts are never delivered
Size limits, short timeouts, rate limit per visitor
Cache with ETag/304, Cache-Control and range requests
Register sources with #[AsProxySource], overview under System › Proxy
Built-in source for YouTube and Vimeo thumbnails',
    'Quellen unter System › Proxy' => 'Sources under System › Proxy',
    'Was pdf kann' => 'What pdf does',
    '<p>Rechnungen, Exposés oder Anfahrtsbeschreibungen entstehen aus HTML oder einer View-Datei. Eine dünne Schicht über dompdf, geschrieben wie ein Teil des Cores: alles im Code, keine Backend-Seiten. Sicher voreingestellt: nichts aus dem Netz, kein PHP und kein JavaScript im HTML.</p>' => '<p>Invoices, exposés or directions are created from HTML or a view file. A thin layer over dompdf, written like a part of the core: everything in code, no backend pages. Secure by default: nothing from the network, no PHP and no JavaScript in the HTML.</p>',
    'PDF aus HTML oder View-Datei: anzeigen, herunterladen, speichern
Papierformat, Metadaten und Seitenzahlen („Seite 1 von 3“)
Bilder nur von der Festplatte, auch Media-Manager-Typen
SVG wird als Vektorgrafik eingebettet, z. B. Karten aus klxm/maps
Eigene Schriften aus TrueType-Dateien anmelden' => 'PDF from HTML or a view file: display, download, save
Paper size, metadata and page numbers (“Page 1 of 3”)
Images only from disk, Media Manager types included
SVG embedded as vector graphics, e.g. maps from klxm/maps
Register custom fonts from TrueType files',
    'Voraussetzungen: REDAXO 6, PHP 8.5 mit dom und mbstring (gd für Rasterbilder)' => 'Requirements: REDAXO 6, PHP 8.5 with dom and mbstring (gd for raster images)',
    'Beispiel-PDF mit SVG-Karten: Anfahrt zum Dom' => 'Sample PDF with SVG maps: directions to the cathedral',
    'Was quickbar kann' => 'What quickbar does',
    '<p>Der Nachfolger von quick_navigation für REDAXO 6. Eine Befehlspalette mit Live-Suche über Backend-Seiten, Struktur, Medien, YForm-Datensätze und Benutzer, dazu Befehle, Favoriten und ein Strukturbaum in der Kopfleiste. Gezeigt wird immer nur, was der angemeldete Benutzer öffnen darf.</p>' => '<p>The successor of quick_navigation for REDAXO 6. A command palette with live search across backend pages, structure, media, YForm records and users, plus commands, favorites and a structure tree in the top bar. It only ever shows what the logged-in user may open.</p>',
    'Palette mit ⌘K/Strg+K: Treffer nach Quelle gruppiert, Kürzel wie m: oder a:
Befehle mit „>“: neuer Artikel, Medium hochladen, neuer YForm-Datensatz
Favoriten je Benutzer, auf dem Server gespeichert
Unveröffentlichte Arbeitsversionen auf einen Blick (auch für fluid)
Strukturbaum mit Suche, YForm-Tabellen und Live-Suche im Medienpool
Erweiterbar: AddOns tragen eigene Quellen und Befehle ein' => 'Palette with ⌘K/Ctrl+K: results grouped by source, prefixes like m: or a:
Commands with “>”: new article, upload media, new YForm record
Favorites per user, stored on the server
Unpublished work versions at a glance (also for fluid)
Structure tree with search, YForm tables and live search in the media pool
Extensible: addons add their own sources and commands',
    'Befehlspalette mit ⌘K' => 'Command palette with ⌘K',
    'Strukturbaum in der Kopfleiste' => 'Structure tree in the top bar',
    'Live-Suche im Medienpool' => 'Live search in the media pool',
    'Voraussetzungen: REDAXO 6, PHP 8.5, optional YForm' => 'Requirements: REDAXO 6, PHP 8.5, optional YForm',
];
