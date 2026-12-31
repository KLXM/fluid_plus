<?php

use Klxm\FluidDemo\FluidVersion;
use Redaxo\Core\Filesystem\Path;

/*
 * Demo content „REDAXO 6“ for the kit fluid – `php bin/console fluid:demo --set=redaxo6 --replace`.
 * Status: REDAXO 6 in development (redaxo/core, branch 6.x). Only statements verifiable in the branch's code.
 * Blocks with 'children' => [[column, block], …] are created as a layout with column blocks (real slices).
 */

// Closing call to action per topic, so that the pages don't all end the same way
$cta = static fn (string $topic): array => match ($topic) {
    'try' => ['type' => 'cta', 'tunes' => ['background' => 'accent'], 'data' => [
        'variant' => 'band', 'eyebrow' => 'Ausprobieren',
        'title' => 'Diese Seite ist mit REDAXO 6 und fluid gebaut.',
        'text' => 'Anmelden, auf „Bearbeiten“ tippen – und jeden Text, jedes Bild und das ganze Design direkt hier ändern.',
        'button_label' => 'Wie Bearbeiten funktioniert', 'button_link' => '/fluid/bearbeiten/',
        'button2_label' => 'Technik ansehen', 'button2_link' => '/redaxo-6/technik/',
    ]],
    'edit' => ['type' => 'cta', 'tunes' => ['background' => 'tint'], 'data' => [
        'variant' => 'split', 'eyebrow' => 'Nächster Schritt',
        'title' => 'Text anklicken, ändern, fertig.',
        'text' => 'So fühlt sich Bearbeiten auf der Website an – mit Vorschau beim Tippen und der Arbeitsversion im Hintergrund.',
        'button_label' => 'Bearbeiten ansehen', 'button_link' => '/fluid/bearbeiten/',
        'button2_label' => 'fluid auf GitHub', 'button2_link' => 'https://github.com/KLXM/fluid',
        'image' => 'fluid-website.jpg',
    ]],
    'dev' => ['type' => 'cta', 'tunes' => ['background' => 'dark'], 'data' => [
        'variant' => 'band', 'eyebrow' => 'Für Entwickler',
        'title' => 'Ein Element ist eine kleine Klasse.',
        'text' => 'Felder als Attribute, Ausgabe in output() – Seitenleiste, Vorschau und Speichern erledigt fluid.',
        'button_label' => 'Vom Modul zum Element', 'button_link' => '/news/vom-modul-zum-element-schritt-fuer-schritt/',
        'button2_label' => 'Code auf GitHub', 'button2_link' => 'https://github.com/KLXM/fluid',
    ]],
    'kit' => ['type' => 'cta', 'tunes' => ['background' => 'tint'], 'data' => [
        'variant' => 'split', 'eyebrow' => 'Zum Anschauen',
        'title' => 'Ein ganzes Kit in klein: Bulma.',
        'text' => 'Das Beispiel-Kit zeigt, wie wenig Code eine eigene Gestaltung braucht – kommentiert und zum Nachbauen.',
        'button_label' => 'Bulma-Kit ansehen', 'button_link' => 'https://bulma.fluid.klxm.de/',
        'button2_label' => 'Code auf GitHub', 'button2_link' => 'https://github.com/KLXM/fluid_kit_bulma',
        'image' => 'fluid-kit-bulma-start.jpg',
    ]],
    'plus' => ['type' => 'cta', 'tunes' => ['background' => 'fluid'], 'data' => [
        'variant' => 'big', 'eyebrow' => 'fluid plus',
        'title' => 'Alle Elemente auf einen Blick.',
        'text' => 'Über 30 Elemente, ein Style-Editor und Design-Vorlagen – alles direkt auf der Seite bearbeitbar.',
        'button_label' => 'Elemente ansehen', 'button_link' => '/plus/elemente/',
        'button2_label' => 'Abschnitte und Spalten', 'button2_link' => '/plus/abschnitte-spalten/',
    ]],
    'design' => ['type' => 'cta', 'tunes' => ['background' => 'tint'], 'data' => [
        'variant' => 'split', 'eyebrow' => 'Gestaltung',
        'title' => 'Das Design ändern Sie auf der Seite.',
        'text' => 'Farben, Schriften, Kopf und Fuß im Style-Editor – für die ganze Website oder nur für einen Bereich.',
        'button_label' => 'Schriften', 'button_link' => '/plus/schriften/',
        'button2_label' => 'NativeCSS', 'button2_link' => '/news/nativecss-css-das-der-browser-schon-kann/',
        'image' => 'fluid-design.jpg',
    ]],
    'data' => ['type' => 'cta', 'tunes' => ['background' => 'accent'], 'data' => [
        'variant' => 'band', 'eyebrow' => 'Daten',
        'title' => 'Datensätze pflegen wie Seiten.',
        'text' => 'YForm-Tabellen auf der Website bearbeiten – mit Entwurf, geplanter Veröffentlichung und Versionen.',
        'button_label' => 'Beispiele ansehen', 'button_link' => '/plus/daten/',
        'button2_label' => 'News als Datensätze', 'button2_link' => '/plus/daten/news-als-datensaetze/',
    ]],
    'r6' => ['type' => 'cta', 'tunes' => ['background' => 'dark'], 'data' => [
        'variant' => 'big', 'eyebrow' => 'REDAXO 6',
        'title' => 'Lieber gleich selbst ausprobieren?',
        'text' => 'Ein Projekt ist in wenigen Minuten angelegt: composer, ein Befehl für die Datenbank, fertig.',
        'button_label' => 'Projekt anlegen', 'button_link' => '/redaxo-6/projekt-anlegen/',
        'button2_label' => 'Umstieg von REDAXO 5', 'button2_link' => '/redaxo-6/umstieg-von-redaxo-5/',
    ]],
    'migrate' => ['type' => 'cta', 'tunes' => ['background' => 'accent'], 'data' => [
        'variant' => 'band', 'eyebrow' => 'Schritt für Schritt',
        'title' => 'Der Umstieg muss nicht auf einmal passieren.',
        'text' => 'Erst ein kleines Projekt, dabei die eigene Vorlage für Module und Templates finden – der Rest folgt.',
        'button_label' => 'Module und Templates', 'button_link' => '/redaxo-6/module-und-templates/',
        'button2_label' => 'Was sich ändert', 'button2_link' => '/redaxo-6/was-sich-aendert/',
    ]],
    'news' => ['type' => 'cta', 'tunes' => ['background' => 'tint'], 'data' => [
        'variant' => 'band', 'eyebrow' => 'Weiterlesen',
        'title' => 'Es gibt noch mehr Neues.',
        'text' => 'Alle Beiträge rund um fluid, die KLXM AddOns und REDAXO 6.',
        'button_label' => 'Alle News', 'button_link' => '/news/',
        'button2_label' => 'KLXM AddOns', 'button2_link' => '/klxm-addons/',
    ]],
    'story' => ['type' => 'cta', 'tunes' => ['background' => 'fluid'], 'data' => [
        'variant' => 'big', 'eyebrow' => 'Mitmachen',
        'title' => 'Und jetzt Sie.',
        'text' => 'fluid ist frei unter MIT-Lizenz: installieren, ausprobieren, Fehler melden, mitbauen.',
        'button_label' => 'fluid auf GitHub', 'button_link' => 'https://github.com/KLXM/fluid',
        'button2_label' => 'Wie Bearbeiten funktioniert', 'button2_link' => '/fluid/bearbeiten/',
    ]],
};

// YForm (only if installed): sample rows for the page „Daten“. The tables and the form are classes in the
// project (#[AsTable]/#[AsForm], templates in examples/yform) – YForm creates the tables on `console migrate`.
$yform = [
    'rex_yf_termin' => ['rows' => [
        ['title' => 'Online-Demo: Bearbeiten auf der Website', 'date' => '2026-11-12', 'place' => 'Online', 'image' => 'fluid-formular-schritte.jpg', 'text' => "Eine Stunde fluid live: Texte direkt auf der Seite ändern, Blöcke einfügen, Design anpassen und veröffentlichen.\n\nBeispieltermin – zeigt, wie eine YForm-Tabelle als Datenliste erscheint.", 'online' => true],
        ['title' => 'Workshop: Eigene Blöcke bauen', 'date' => '2026-11-26', 'place' => 'Online', 'image' => null, 'text' => 'Ein Block ist eine Modulklasse: Felder als Attribute, Ausgabe in output(). Wir bauen gemeinsam einen Block mit Bild, Text und Wiederholgruppe.', 'online' => true],
        ['title' => 'Sprechstunde: Von REDAXO 5 nach 6', 'date' => '2026-12-03', 'place' => 'Online', 'image' => null, 'text' => 'Fragen zu Composer, Modulen als Klassen und console migrate – mitbringen, was im eigenen Projekt ansteht.', 'online' => true],
        ['title' => 'Entwurf: noch nicht veröffentlicht', 'date' => '2026-12-17', 'place' => 'Online', 'image' => null, 'text' => 'Dieser Eintrag ist offline und erscheint nicht in der Liste.', 'online' => false],
    ]],
    'rex_yf_anfrage' => ['rows' => []],
    // projects (examples/yform/ProjectTable) – page „Projekte“: case studies made of blocks (field „Fluid-Blöcke“)
    'rex_yf_project' => ['rows' => [
        ['title' => 'Stadtwerke Musterstadt: Portal in drei Sprachen', 'client' => 'Stadtwerke Musterstadt', 'year' => 2026, 'image' => 'fluid-website.jpg', 'online' => true,
            'teaser' => 'Ein Portal, drei Sprachen, eine Redaktion: Tarife, Störungsmeldungen und Neuigkeiten – gepflegt direkt auf der Website.',
            'story' => [
                ['module' => 'fluid.stats', 'data' => ['variant' => 'row', 'eyebrow' => 'Ergebnis', 'title' => 'Ein Jahr danach', 'items' => [
                    ['value' => '3', 'label' => 'Sprachen', 'text' => 'Deutsch, Englisch, Türkisch'],
                    ['value' => '−60 %', 'label' => 'Pflegeaufwand', 'text' => 'Texte direkt auf der Seite statt im Backend'],
                    ['value' => '12', 'label' => 'Redakteure', 'text' => 'mit eigenen Rechten je Bereich'],
                ]], 'tunes' => ['background' => 'muted']],
                ['module' => 'fluid.richtext', 'data' => ['variant' => 'article', 'title' => 'Die Aufgabe', 'text' => '<p>Die alte Website war über Jahre gewachsen: drei Systeme, doppelte Inhalte, lange Wege für jede Änderung. Ziel war <strong>eine</strong> Website, die das Team selbst pflegt – ohne Schulung, ohne Agentur für jeden Tippfehler.</p><h3>Der Ansatz</h3><ul><li>REDAXO 6 mit fluid: Bearbeiten direkt auf der Seite</li><li>Tarife und Meldungen als YForm-Tabellen</li><li>Mehrsprachig mit „Inhalt übernehmen“</li></ul>'], 'tunes' => []],
                ['module' => 'fluid.quote', 'data' => ['variant' => 'single', 'items' => [['text' => 'Wir ändern heute Texte in Minuten – genau dort, wo Besucher sie lesen.', 'name' => 'Erika Musterfrau', 'role' => 'Online-Redaktion', 'image' => null]]], 'tunes' => ['background' => 'accent']],
                ['module' => 'fluid.media_text', 'data' => ['variant' => 'right', 'title' => 'Störungen in Echtzeit', 'text' => '<p>Meldungen kommen aus einer YForm-Tabelle und erscheinen sofort auf der Startseite – mit eigener Adresse je Meldung.</p>', 'image' => 'fluid-backend-status.jpg'], 'tunes' => []],
            ]],
        ['title' => 'Kulturverein: Programm, Anmeldung, Archiv', 'client' => 'Kulturverein Beispielhausen', 'year' => 2025, 'image' => 'fluid-formular-schritte.jpg', 'online' => true,
            'teaser' => 'Veranstaltungen als Datenliste, Anmeldung mit mehrstufigem Formular und ein Archiv, das von selbst wächst.',
            'story' => [
                ['module' => 'fluid.features', 'data' => ['variant' => 'cards', 'eyebrow' => 'Elemente', 'title' => 'Was der Verein nutzt', 'items' => [
                    ['icon' => 'calendar', 'title' => 'Programm', 'text' => 'Termine aus YForm, nach Datum sortiert, mit Blättern.'],
                    ['icon' => 'list-checks', 'title' => 'Anmeldung', 'text' => 'Formular in drei Schritten, mit Bestätigung.'],
                    ['icon' => 'archive', 'title' => 'Archiv', 'text' => 'Vergangene Termine wandern automatisch ins Archiv.'],
                ]], 'tunes' => []],
                ['module' => 'fluid.faq', 'data' => ['variant' => 'stacked', 'title' => 'Häufige Fragen', 'items' => [
                    ['q' => 'Wer pflegt die Termine?', 'a' => '<p>Der Vorstand – über die YForm-Maske oder direkt auf der Website.</p>'],
                    ['q' => 'Brauchen Mitglieder ein Konto?', 'a' => '<p>Nein. Die Anmeldung geht ohne Konto, die Daten landen im Postfach.</p>'],
                ]], 'tunes' => ['background' => 'muted']],
            ]],
        ['title' => 'Praxis Dr. Beispiel: ruhig, klar, barrierearm', 'client' => 'Praxis Dr. Beispiel', 'year' => 2025, 'image' => 'fluid-blog.jpg', 'online' => true,
            'teaser' => 'Eine Praxis-Website mit großer Schrift, hohem Kontrast und Öffnungszeiten, die sich selbst aktualisieren.',
            'story' => []],
        ['title' => 'Entwurf: noch nicht freigegeben', 'client' => '', 'year' => 2026, 'image' => null, 'teaser' => 'Offline – erscheint nicht.', 'story' => [], 'online' => false],
    ]],
    // Kurzmeldungen (examples/yform/NewsTable) – Seite „Presse“
    'rex_yf_news' => ['rows' => [
        ['title' => 'REDAXO 6: Module und Templates als Klassen', 'date' => '2026-10-09', 'teaser' => 'Im Branch 6.x sind Module und Templates PHP-Klassen mit Attribut – auffindbar per ClassDiscovery.', 'image' => 'fluid-yform-maske.jpg', 'text' => "Beispielmeldung aus der YForm-Tabelle rex_yf_news.\n\nDie Datenliste zeigt sie nach Datum sortiert, mit eigener Adresse je Meldung.", 'link' => 'https://github.com/redaxo/core', 'online' => true],
        ['title' => 'YForm 6: Tabellen und Formulare im Projekt', 'date' => '2026-10-02', 'teaser' => 'Tabellen und Formulare sind Klassen im Projekt (#[AsTable], #[AsForm]); console migrate legt die Tabellen an.', 'image' => null, 'text' => 'Beispielmeldung – Felder, Prüfungen und Aktionen legt die Klasse fest.', 'link' => 'https://github.com/yakamara/yform', 'online' => true],
        ['title' => 'fluid: Bearbeiten auf der Website', 'date' => '2026-09-25', 'teaser' => 'Blöcke als echte Slices, Arbeitsversion, Rechte wie im Backend – direkt auf der Seite.', 'image' => 'fluid-bearbeiten-datensatz.jpg', 'text' => 'Beispielmeldung mit Bild.', 'link' => '', 'online' => true],
        ['title' => 'Medien: Video-Vorschaubilder und Untertitel', 'date' => '2026-09-18', 'teaser' => 'Standbild per ffmpeg über den Media Manager, Untertitel aus dem Medienpool.', 'image' => 'fluid-design.jpg', 'text' => 'Beispielmeldung.', 'link' => '', 'online' => true],
        ['title' => 'Entwurf: noch nicht freigegeben', 'date' => '2026-10-12', 'teaser' => 'Offline – erscheint nicht.', 'image' => null, 'text' => '', 'link' => '', 'online' => false],
    ]],
    // news as records (fluid plus, table kind „News“, rex_fluid_news) – page „News als Datensätze“: element „Beiträge“, source = table
    'rex_fluid_news' => ['rows' => [
        ['title' => 'News als Datensätze', 'date' => '2026-11-29 10:00', 'author' => 'KLXM Crossmedia', 'tags' => 'fluid plus, YForm', 'image' => 'fluid-yform-maske.jpg',
            'teaser' => 'Beiträge müssen keine Seiten sein: Eine YForm-Tabelle der Art „News“ trägt Titel, Datum, Schlagworte und Blöcke – und bleibt trotzdem auf der Website bearbeitbar.',
            'content' => [['module' => 'fluid.richtext', 'data' => ['variant' => 'standard', 'text' => '<h2>Zwei Wege, ein Element</h2><p>Das Element „Beiträge“ zeigt entweder die Seiten eines News-Bereichs oder die Einträge einer News-Tabelle. Beide Wege laufen nebeneinander.</p><h2>Wann welcher Weg?</h2><p>Seiten haben Arbeitsversion, Sprachen und Spalten. Datensätze bleiben aus der Struktur heraus, lassen sich filtern, importieren und über eine API pflegen.</p>'], 'tunes' => []]], 'status' => 'online'],
        ['title' => 'Status, geplant, Versionen – für jede Tabelle', 'date' => '2026-11-28 15:00', 'author' => 'KLXM Crossmedia', 'tags' => 'fluid, YForm', 'image' => 'fluid-bearbeiten-datensatz.jpg',
            'teaser' => 'Das Feld „Status“ aus fluid macht jede YForm-Tabelle redaktionsfähig: Entwurf, Online, geplant ab einem Datum – und jede Änderung bleibt als Version erhalten.',
            'content' => [['module' => 'fluid.richtext', 'data' => ['variant' => 'standard', 'text' => '<p>Mit <code>FluidStatus::new(&quot;status&quot;)-&gt;scheduledBy(&quot;date&quot;)</code> sehen Besucher nur veröffentlichte Einträge. Die Redaktion sieht Entwürfe markiert, schaltet sie auf der Website frei und holt frühere Stände zurück.</p>'], 'tunes' => []]], 'status' => 'online'],
        ['title' => 'Neuer Eintrag direkt auf der Website', 'date' => '2026-11-27 09:30', 'author' => 'KLXM Crossmedia', 'tags' => 'fluid', 'image' => 'fluid-design.jpg',
            'teaser' => 'Im Bearbeiten-Modus legt „+ Neuer Beitrag“ einen Datensatz an und öffnet ihn: Titel, Kurztext, Datum und Bild direkt auf der Seite, der Inhalt als Blöcke.',
            'content' => [['module' => 'fluid.richtext', 'data' => ['variant' => 'standard', 'text' => '<p>Ins Backend muss dafür niemand. Die Rechte kommen aus YForm: Wer die Tabelle bearbeiten darf, darf auch ihre Einträge auf der Website ändern.</p>'], 'tunes' => []]], 'status' => 'online'],
        ['title' => 'Geplant: erscheint erst im Dezember', 'date' => '2026-12-15 08:00', 'author' => 'KLXM Crossmedia', 'tags' => 'fluid plus', 'image' => null,
            'teaser' => 'Online, aber mit späterem Datum: Besucher sehen diesen Beitrag erst ab dem 15. Dezember.', 'content' => [], 'status' => 'online'],
        ['title' => 'Entwurf: noch nicht freigegeben', 'date' => '2026-11-26 12:00', 'author' => 'KLXM Crossmedia', 'tags' => '', 'image' => null,
            'teaser' => 'Entwurf – nur die Redaktion sieht ihn, markiert.', 'content' => [], 'status' => 'draft'],
    ]],
];

// code examples of the pages under „REDAXO 6“ (checked against redaxo/core 6.x and YForm 6.x)
$code = [
    'create' => <<<'CODE'
        composer create-project redaxo/project:6.x-dev mein-projekt
        cd mein-projekt
        CODE,
    'env' => <<<'CODE'
        # .env.local – nur auf diesem Rechner, nicht im Repository
        DATABASE_URL=mysql://redaxo:geheim@127.0.0.1:3306/redaxo
        REX_MODE=dev
        REX_BASE_URL=https://mein-projekt.test/
        CODE,
    'setup' => <<<'CODE'
        php bin/console setup     # Einrichtung samt Admin-Konto
        php bin/console migrate   # nach jedem Update: Datenbank auf den Stand bringen
        CODE,
    'tree' => <<<'CODE'
        bin/console               Konsole
        public/                   Wurzel des Webservers
        public/index.php          Frontend
        public/redaxo/index.php   Backend
        src/                      Dein Code: Project.php, Module, Templates …
        var/                      Cache, Daten, Logs
        CODE,
    'umblock' => <<<'CODE'
        // Beim Übernehmen der Inhalte aus REDAXO 5: MBlock-Wert (JSON in REX_VALUE[1]) → Collection
        $old = json_decode((string) $row['value1'], true) ?: [];    // [{"titel": "…", "bild": "a.jpg", "link": "12"}, …]
        $map = ['titel' => 'title', 'bild' => 'image', 'link' => 'link'];   // Feld im MBlock-Formular → Schlüssel in Slide

        $slides = [];
        foreach ($old as $item) {
            $entry = [];
            foreach ($map as $from => $to) {
                $entry[$to] = $item[$from] ?? '';                  // Bild = Dateiname, Link = Artikel-ID – wie im Core
            }
            $slides[] = $entry;
        }

        ContentHandler::addSlice($articleId, $languageId, 1, 'slider', [
            'headline' => (string) $row['value2'],
            'slides' => $slides,                                  // Liste der Einträge, Werte je Feldschlüssel
        ]);
        CODE,
    'mcollection' => <<<'CODE'
        <?php

        namespace Project\Module;

        use Redaxo\Core\Content\AsModule;
        use Redaxo\Core\Content\Module;
        use Redaxo\Core\Form\Field\Collection;
        use Redaxo\Core\Form\Field\Text;

        use function Redaxo\Core\View\escape;

        #[AsModule('slider', 'Slider')]
        final class SliderModule extends Module
        {
            #[Text('Überschrift')]
            public string $headline = '';

            /** @var list<Slide> */
            #[Collection(
                'Slides',
                item: Slide::class,
                min: 1,
                max: 8,
            )]
            public array $slides = [];

            public function output(): string
            {
                $html = '<div class="slider">';
                foreach ($this->slides as $slide) {
                    $html .= '<figure>'
                        . ($slide->image ? '<img src="' . escape($slide->image->getUrl()) . '" alt="">' : '')
                        . '<figcaption>' . escape($slide->title) . '</figcaption></figure>';
                }

                return $html . '</div>';
            }
        }
        CODE,
    'mslide' => <<<'CODE'
        <?php

        namespace Project\Module;

        use Redaxo\Core\Content\Article;
        use Redaxo\Core\Form\Field\ArticlePicker;
        use Redaxo\Core\Form\Field\MediaPicker;
        use Redaxo\Core\Form\Field\Text;
        use Redaxo\Core\MediaPool\Media;

        /** Ein Eintrag der Wiederholgruppe – eine kleine Klasse mit eigenen Feldern */
        final class Slide
        {
            #[Text(
                'Titel',
                required: true,
                maxLength: 80,
            )]
            public string $title = '';

            #[MediaPicker(
                'Bild',
                types: ['jpg', 'png', 'webp'],
                preview: true,
            )]
            public ?Media $image = null;

            #[ArticlePicker('Link (optional)')]
            public ?Article $link = null;
        }
        CODE,
    'module' => <<<'CODE'
        <?php

        namespace Project\Module;

        use Redaxo\Core\Content\Article;
        use Redaxo\Core\Content\AsModule;
        use Redaxo\Core\Content\Module;
        use Redaxo\Core\Form\Field\ArticlePicker;
        use Redaxo\Core\Form\Field\MediaPicker;
        use Redaxo\Core\Form\Field\Text;
        use Redaxo\Core\Form\Field\Textarea;
        use Redaxo\Core\MediaPool\Media;

        use function Redaxo\Core\View\escape;

        #[AsModule('teaser', 'Teaser')]
        final class TeaserModule extends Module
        {
            #[Text(
                'Überschrift',
                required: true,
                maxLength: 120,
            )]
            public string $headline = '';

            #[Textarea(
                'Text',
                rows: 4,
            )]
            public string $text = '';

            #[MediaPicker(
                'Bild',
                types: ['jpg', 'png', 'webp'],
            )]
            public ?Media $image = null;

            #[ArticlePicker('Weiterlesen auf')]
            public ?Article $link = null;

            public function output(): string
            {
                $html = '<article class="teaser">';
                if ($this->image) {
                    $html .= '<img src="' . escape($this->image->getUrl()) . '" alt="">';
                }
                $html .= '<h2>' . escape($this->headline) . '</h2>';
                $html .= '<p>' . nl2br(escape($this->text)) . '</p>';
                if ($this->link) {
                    $html .= '<a href="' . escape($this->link->getUrl()) . '">Weiterlesen</a>';
                }

                return $html . '</article>';
            }
        }
        CODE,
    // ordinary module: the file that is also in the project (examples/module)
    'nmodule' => (string) file_get_contents(\Redaxo\Core\Addon\Addon::require('fluid')->getPath('examples/module/HinweisModule.php')),
    // the same hint as a block: the file that is also in the project
    'hblock' => (string) file_get_contents(\Redaxo\Core\Addon\Addon::require('fluid')->getPath('examples/block/Hinweis.php')),
    // text stored as Markdown: the file that is also in the project
    'mdblock' => (string) file_get_contents(\Redaxo\Core\Addon\Addon::require('fluid')->getPath('examples/block/Markdown.php')),
    'rprofile' => <<<'CODE'
        use Klxm\Fluid\RecordUrl\RecordUrlConfig;
        use Klxm\Fluid\RecordUrl\RecordUrlPattern;
        use Klxm\Fluid\RecordUrl\RecordUrls;

        // src/Project.php – in configure()
        RecordUrls::$config = new RecordUrlConfig(tables: [
            'rex_yf_project' => 'project-id',                                        // URL-Profil
            'rex_yf_news' => new RecordUrlPattern('{page}/news/{field:url}', 'news-id'),   // Trigger im Pfad
            'rex_yf_project@12' => 'reference-id',                                   // nur auf Seite 12
        ]);
        CODE,
    'rclass' => <<<'CODE'
        use Klxm\Fluid\RecordUrl\AsFluidRecordUrl;
        use Klxm\Fluid\RecordUrl\RecordRef;
        use Klxm\Fluid\RecordUrl\RecordUrl;
        use Redaxo\Core\Content\Article;

        #[AsFluidRecordUrl('rex_yf_event')]
        final class EventUrl implements RecordUrl
        {
            /** Adresse des Datensatzes; null = Standard */
            public function url(RecordRef $record): ?string
            {
                return '/termine/' . $record->field('slug');
            }

            /** Datensatz, den der Rewriter für diese Anfrage gefunden hat */
            public function current(Article $article): ?int
            {
                return MyRewriter::recordId();
            }
        }
        CODE,
    'rschema' => <<<'CODE'
        use Klxm\Fluid\RecordUrl\AsFluidUrlSchema;
        use Klxm\Fluid\RecordUrl\RecordUrl;
        use Klxm\Fluid\RecordUrl\RecordUrlPattern;
        use Klxm\Fluid\RecordUrl\RecordUrlSchema;
        use Redaxo\Core\Form\Field\Text;

        // steht danach im Backend unter fluid → Adressen zur Wahl, mit diesen Feldern
        #[AsFluidUrlSchema('shop.product', 'Shop-Artikel')]
        final class ProductSchema implements RecordUrlSchema
        {
            #[Text('Trigger', required: true)]
            public string $trigger = 'produkt';

            public function recordUrl(): RecordUrl
            {
                return new RecordUrlPattern('{page}/' . $this->trigger . '/{slug}-{id}', 'product-id');
            }
        }
        CODE,
    'rendpoint' => <<<'CODE'
        use Klxm\Fluid\ExtensionPoint\PageMetaResolved;
        use Klxm\Fluid\Http\AsFluidEndpoint;
        use Klxm\Fluid\Http\Endpoints;
        use Klxm\Fluid\Seo\PageMeta;
        use Redaxo\Core\ExtensionPoint\AsExtension;

        final class Calendar
        {
            // Dienst mit eigener Adresse, antwortet vor den Seiten
            #[AsFluidEndpoint('/termine.ics')]
            public static function ics(): void
            {
                Endpoints::respond(self::build(), 'text/calendar; charset=utf-8');
            }

            // eigener Tag im Seitenkopf; auch YREWRITE_SEO_TAGS wirkt hier
            #[AsExtension]
            public static function head(PageMetaResolved $ep): PageMeta
            {
                $ep->subject->tags['calendar'] = '<link rel="alternate" type="text/calendar" href="/termine.ics">';

                return $ep->subject;
            }
        }
        CODE,
    'udeploy' => <<<'CODE'
        # Sicherung der Datenbank – Verbindungsdaten liefert die Konsole
        mariadb-dump --single-transaction $(php bin/console db:connection-options | tr '\n' ' ') | gzip > backup.sql.gz

        # neuen Stand holen (git pull, Paket entpacken …), dann:
        composer install --no-dev --optimize-autoloader
        php bin/console cache:clear
        php bin/console migrate            # Tabellen von Core, AddOns und Projekt angleichen
        php bin/console migrate:cleanup    # Daten entfernter AddOns löschen (nach dem Umschalten)
        CODE,
    'chartRender' => <<<'CODE'
        use Klxm\FluidPlus\Chart\Chart;

        echo Chart::render([
            'type' => 'line',                              // line | area | bar | hbar | pie | donut
            'labels' => ['Jan', 'Feb', 'Mär', 'Apr'],
            'series' => [['name' => 'Anfragen', 'data' => [12, 19, 15, 24]]],
            'description' => 'Anfragen je Monat, höchster Wert im April',
            'format' => 'number', 'unit' => '', 'height' => 320,
        ], ['table' => false]);   // true = Tabelle aufgeklappt, 'none' = ohne
        CODE,
    'chartSource' => (string) file_get_contents(__DIR__ . '/src/ChartSources.php'),
    'chartEngine' => <<<'CODE'
        use Klxm\FluidPlus\Chart\Attribute\AsFluidChartEngine;
        use Klxm\FluidPlus\Chart\ChartEngine;

        #[AsFluidChartEngine('apex')]
        final class ApexEngine implements ChartEngine
        {
            public function url(): string
            {
                return '/assets/project/charts-apex.mjs';
            }
        }

        // src/Project.php – in configure()
        Chart::$config = new ChartConfig(engine: 'apex');
        CODE,
    'chartJs' => <<<'CODE'
        // assets/project/charts-apex.mjs – die einzige Datei, die die Bibliothek kennt
        export function render(el, spec, theme) {
          // spec: type, labels, series[{name, data}], format, unit, stacked, height, locale
          // theme: colors[], ink, muted, grid, bg, font, dark (aus den CSS-Variablen der Seite)
          const chart = draw(el, spec, theme);
          return {
            update: (t) => chart.restyle(t),   // Hell/Dunkel gewechselt
            resize: () => chart.resize(),
            dispose: () => chart.destroy(),
            image: () => chart.png(),          // optional: Bild für den Druck
          };
        }
        CODE,
    'kitText' => <<<'CODE'
        return [
            'label' => 'Fluid (breakpointlos)',
            // Textformate: Klasse => Bezeichnung (optional, sonst die des Eltern-Kits)
            'text' => [
                'paragraphs' => ['t-lead' => 'Hervorgehoben', 't-note' => 'Hinweis-Box'],
                'headings' => ['h-display' => 'Groß (Blickfang)'],      // jede Überschrift
                'colors' => ['c-accent' => 'Akzentfarbe', 'c-secondary' => 'Zweite Markenfarbe'],
                'lists' => ['check' => ['label' => 'Häkchen-Liste', 'list' => 'ul']],
                'links' => ['btn btn--primary' => 'Button'],
            ],
        ];
        CODE,
    'tiptapProfile' => <<<'CODE'
        use Klxm\Tiptap\AsTiptapStyles;
        use Klxm\Tiptap\StyleDefinition;

        // Formate für vorhandene Profile anmelden – wie #[AsModule], mit Kennung
        #[AsTiptapStyles('shop.links', 'Shop', profiles: ['tiptap.fluid', 'tiptap.default'])]
        final class ShopStyles extends StyleDefinition
        {
            public function styles(): array
            {
                return [
                    'linkStyles' => [['label' => 'In den Warenkorb', 'class' => 'shop-cart']],
                    'inlineStyles' => [['label' => 'Preis', 'class' => 'shop-price']],
                ];
            }
        }
        CODE,
    'nmodule_input' => <<<'CODE'
        public function input(Form $form): string
        {
            // eigener Aufbau – fluid zeigt dafür das Formular des Cores in der Seitenleiste
            return '<p class="rex-field-note">Hinweis über den Feldern</p>' . $form->rest();
        }
        CODE,
    'template' => <<<'CODE'
        <?php

        namespace Project\Template;

        use Override;
        use Project\Module\TeaserModule;
        use Redaxo\Core\Content\ArticleContent;
        use Redaxo\Core\Content\AsTemplate;
        use Redaxo\Core\Content\ContentSection;
        use Redaxo\Core\Content\Template;
        use Redaxo\Core\View\HasView;

        #[AsTemplate('page', 'Seite')]
        final class PageTemplate extends Template
        {
            use HasView;

            #[Override]
            public function getContentSections(): array
            {
                return [new ContentSection(1, 'Inhalt'), new ContentSection(2, 'Seitenleiste')];
            }

            #[Override]
            public function isModuleAllowed(ContentSection $section, string $module): bool
            {
                // In der Seitenleiste nur Teaser
                return 2 !== $section->id || TeaserModule::class === $module;
            }

            #[Override]
            public function render(ArticleContent $content): string
            {
                return $this->renderView($content);   // PageTemplate.view.php daneben
            }
        }
        CODE,
    'view' => <<<'CODE'
        <?php

        use Redaxo\Core\Content\ArticleContent;

        use function Redaxo\Core\View\escape;

        return static function (ArticleContent $content): void { ?>
            <!DOCTYPE html>
            <html lang="de">
            <head>
                <meta charset="utf-8">
                <title><?= escape($content->article->name) ?></title>
            </head>
            <body>
                <main><?= $content->renderContent(1) ?></main>
                <aside><?= $content->renderContent(2) ?></aside>
            </body>
            </html>
        <?php };
        CODE,
    'kithead' => <<<'CODE'
        <?php

        use Klxm\Fluid\KitHead;
        use Redaxo\Core\Content\ArticleContent;

        return static function (ArticleContent $content): void { ?>
            <!DOCTYPE html>
            <html lang="de" <?= KitHead::htmlAttributes() ?>>
            <head>
                <meta charset="utf-8">
                <meta name="viewport" content="width=device-width, initial-scale=1">
                <?= KitHead::render() ?>
            </head>
            <body>
                <main id="main"><?= $content->renderContent(1) ?></main>
                <aside><?= $content->renderContent(2) ?></aside>
            </body>
            </html>
        <?php };
        CODE,
    'project' => <<<'CODE'
        <?php

        namespace Project;

        use Override;
        use Project\Template\PageTemplate;
        use Redaxo\Core\AbstractProject;
        use Redaxo\Core\Content\Template;

        final class Project extends AbstractProject
        {
            #[Override]
            public function boot(): void
            {
                Template::setDefault(PageTemplate::class);   // Template für neue Artikel
            }
        }
        CODE,
    'yrequire' => <<<'CODE'
        composer config repositories.yform '{"type": "vcs", "url": "https://github.com/yakamara/yform", "no-api": true}'
        composer require yakamara/yform:6.x-dev@dev
        php bin/console migrate
        CODE,
    'ytable' => <<<'CODE'
        <?php

        namespace Project\YForm;

        use Yakamara\YForm\Attribute\AsTable;
        use Yakamara\YForm\Field\Checkbox;
        use Yakamara\YForm\Field\Date;
        use Yakamara\YForm\Field\Media;
        use Yakamara\YForm\Field\Text;
        use Yakamara\YForm\Field\Textarea;
        use Yakamara\YForm\Table\ListConfig;
        use Yakamara\YForm\Table\Table;

        #[AsTable('rex_yf_event', label: 'Termine', icon: 'fa-calendar')]
        final class EventTable extends Table
        {
            public function fields(): iterable
            {
                yield Text::new('title')->label('Titel')->required()->maxLength(191)->filterable();
                yield Date::new('date')->label('Datum')->required()->filterable();
                yield Textarea::new('text')->label('Beschreibung');
                yield Media::new('image')->label('Bild')->types('jpg', 'png', 'webp');
                yield Checkbox::new('online')->label('Online')->default(true)->filterable();
            }

            public function list(ListConfig $list): ListConfig
            {
                return $list->columns('id', 'title', 'date', 'online')->sortBy('date', 'asc');
            }
        }
        CODE,
    'yquery' => <<<'CODE'
        <?php

        use Project\YForm\EventTable;

        use function Redaxo\Core\View\escape;

        $events = EventTable::query()
            ->where('online', 1)
            ->where('date', '>=', date('Y-m-d'))
            ->orderBy('date')
            ->limit(5)
            ->find();

        foreach ($events as $event) {
            echo '<h3>' . escape($event->get('title')) . '</h3>';
            echo '<p>' . $event->get('date')->format('d.m.Y') . '</p>';
        }
        CODE,
    'nav' => <<<'CODE'
        <?php

        use Klxm\Nav\Component\NavBreadcrumb;
        use Klxm\Nav\Nav;
        use Klxm\Nav\NavItem;

        use function Redaxo\Core\View\escape;

        $nav = new Nav(depth: 1, exclude: [12]);   // erste Ebene und eine darunter, ohne Kategorie 12

        // walk(): je Eintrag Markup, $children() rendert die nächste Ebene genauso
        echo '<nav><ul>' . $nav->walk(static fn (NavItem $item, Closure $children): string => '<li' . ($item->active ? ' class="active"' : '') . '>'
            . '<a href="' . escape($item->url) . '"' . ($item->current ? ' aria-current="page"' : '') . '>' . escape($item->label) . '</a>'
            . ($item->hasChildren() ? '<ul>' . $children() . '</ul>' : '')
            . '</li>') . '</ul></nav>';

        // Seitennavigation: zweite Ebene im Zweig der aktuellen Seite
        foreach (new Nav(activeOnly: true)->branch(1) as $item) {
            echo '<a href="' . escape($item->url) . '">' . escape($item->label) . '</a>';
        }

        // Brotkrumen als einfache Ausgabe, mit strukturierten Daten (Schema.org BreadcrumbList)
        echo new NavBreadcrumb($nav, label: 'Sie sind hier', jsonLd: true)->render();
        CODE,
    'navInstall' => <<<'CODE'
        composer require klxm/nav:^1.0@beta
        php bin/console migrate
        CODE,
    'frequire' => <<<'CODE'
        composer config repositories.yform '{"type": "vcs", "url": "https://github.com/yakamara/yform", "no-api": true}'
        composer config repositories.fluid '{"type": "vcs", "url": "https://github.com/KLXM/fluid", "no-api": true}'
        composer require yakamara/yform:6.x-dev@dev klxm/fluid:*@dev
        php bin/console migrate
        CODE,
    'fdemo' => <<<'CODE'
        # Demo-Inhalte mit Bildern und Design „REDAXO · Blau“ (nur in einer leeren Installation)
        php bin/console fluid:demo --set=redaxo6 --media --design=redaxo
        CODE,
    // custom block: the file that is also in the project (examples/block)
    'fblock' => (string) file_get_contents(\Redaxo\Core\Addon\Addon::require('fluid')->getPath('examples/block/Teaser.php')),
    'epClass' => <<<'CODE'
        <?php

        namespace Project;

        use Redaxo\Core\ExtensionPoint\AsExtension;
        use Redaxo\Core\Http\ExtensionPoint\ResponseOutputFilter;

        final class OutputFilter
        {
            // REDAXO 5: rex_extension::register('OUTPUT_FILTER', …)
            #[AsExtension]
            public static function addCredits(ResponseOutputFilter $ep): string
            {
                return str_replace('</body>', '<!-- built with REDAXO 6 --></body>', $ep->subject);
            }
        }
        CODE,
    'beModule' => <<<'CODE'
        <?php

        namespace Project\Module;

        use Override;
        use Redaxo\Core\Content\AsModule;
        use Redaxo\Core\Content\Module;
        use Redaxo\Core\Form\Field\Choice;
        use Redaxo\Core\Form\Field\Text;
        use Redaxo\Core\Form\Form;
        use Redaxo\Core\View\Component\Breakpoint;
        use Redaxo\Core\View\Component\Grid;
        use Redaxo\Core\View\Component\GridColumn;
        use Redaxo\Core\View\Component\GridColumnRule;

        use function Redaxo\Core\View\escape;

        #[AsModule('hero', 'Einstieg')]
        final class HeroModule extends Module
        {
            #[Text(
                'Überschrift',
                required: true,
            )]
            public string $headline = '';

            #[Text('Unterzeile')]
            public string $subline = '';

            #[Choice(

                'Hintergrund',

                choices: ['light' => 'hell', 'dark' => 'dunkel'],

            )]
            public string $background = 'light';

            // Eigene Anordnung: Überschrift und Unterzeile ab mittlerer Breite nebeneinander, der Rest darunter
            #[Override]
            public function input(Form $form): string
            {
                $half = [new GridColumnRule(Breakpoint::Md, width: 6)];

                return new Grid([
                    new GridColumn($form->row('headline'), $half),
                    new GridColumn($form->row('subline'), $half),
                ])->render() . $form->rest();
            }

            public function output(): string
            {
                return '<header class="hero hero--' . escape($this->background) . '"><h1>' . escape($this->headline) . '</h1><p>' . escape($this->subline) . '</p></header>';
            }
        }
        CODE,
    'beMarkup' => <<<'CODE'
        <div class="rex-field">
            <label class="rex-field-label" for="teaser-title">
                Überschrift <span class="rex-field-required" aria-hidden="true">*</span>
            </label>
            <div class="rex-field-control">
                <input class="rex-input" type="text" id="teaser-title" name="title" required>
                <p class="rex-field-note">Kurz und knapp.</p>
            </div>
        </div>

        <div class="rex-field">
            <label class="rex-field-label" for="teaser-url">Link</label>
            <div class="rex-field-control">
                <div class="rex-input-group">
                    <span class="rex-input-group-text">https://</span>
                    <input class="rex-input" type="text" id="teaser-url" name="url">
                </div>
            </div>
        </div>

        <div class="rex-check">
            <label><input type="checkbox" name="menu" value="1"> Im Menü zeigen</label>
        </div>

        <button type="submit" class="rex-button" data-variant="primary">Speichern</button>
        <button type="submit" class="rex-button" data-variant="danger" data-confirm="Wirklich löschen?">Löschen</button>
        CODE,
    'beSection' => <<<'CODE'
        use Redaxo\Core\View\Component\Section;
        use Redaxo\Core\View\Html;

        // Kasten mit Titel, Inhalt mit Abstand (body) oder ohne (content, z. B. eine Tabelle)
        echo new Section(title: 'Einstellungen', body: Html::raw($formHtml))->render();
        echo new Section(title: 'Einträge', content: Html::raw('<table class="rex-table" data-hover>…</table>'))->render();
        CODE,
    'beCss' => <<<'CODE'
        /* Eigene Komponente mit eigenem Präfix – Farben nur über die Tokens des Cores,
           dann passt sie automatisch zu hell und dunkel */
        .project-preview {
            padding: 15px;
            border: 1px solid var(--rex-color-border);
            background: var(--rex-color-surface-muted);
            color: var(--rex-color-text);
        }

        .project-preview__hint {
            color: var(--rex-color-text-muted);
        }
        CODE,
    'beAssets' => <<<'CODE'
        <?php

        namespace Project;

        use Override;
        use Redaxo\Core\AbstractProject;
        use Redaxo\Core\Core;
        use Redaxo\Core\View\Asset;

        final class Project extends AbstractProject
        {
            #[Override]
            public function boot(): void
            {
                // Eigene Stile und Skripte fürs Backend – als Dateien, nie inline (Content-Security-Policy)
                if (Core::isBackend()) {
                    Asset::addCssFile('/assets/project/backend.css');
                    Asset::addJsFile('/assets/project/backend.js');
                }
            }
        }
        CODE,
    'beJs' => <<<'CODE'
        // Läuft für die Seite und für Markup, das später kommt (Overlays, neue Einträge einer Wiederholgruppe)
        const init = (root) => {
            root.querySelectorAll('textarea[data-count]').forEach((field) => {
                if (field.dataset.countReady) {
                    return;
                }
                field.dataset.countReady = '1';
                const note = document.createElement('p');
                note.className = 'rex-field-note';
                const update = () => {
                    note.textContent = `${field.value.length} / ${field.dataset.count} Zeichen`;
                };
                field.after(note);
                field.addEventListener('input', update);
                update();
            });
        };

        init(document);
        document.addEventListener('rex:ready', (event) => init(event.target));
        CODE,
    'kitCreate' => <<<'CODE'
        php bin/console fluid:kit:create nature --label="Nature" --view=cta

        # legt an:
        #   src/Kit/Nature/NatureKit.php       Anmeldung des Kits
        #   src/Kit/Nature/kit.php             Definition – nur, was anders ist
        #   src/Kit/Nature/assets/css/kit.css  eigenes CSS
        #   src/Kit/Nature/views/cta.php       Kopie der View „Handlungsaufruf“ (--view)
        CODE,
    'kitClass' => <<<'CODE'
        <?php

        namespace Project\Kit\Nature;

        use Klxm\Fluid\AsFluidKit;
        use Klxm\Fluid\Kit;

        /**
         * Kit „Nature“ – erbt von „Fluid“. Dateien in diesem Ordner ersetzen die des Eltern-Kits:
         * kit.php (Definition, z. B. Darstellungen für Blöcke), views/{typ}.php, template.view.php, functions.php, assets/.
         */
        #[AsFluidKit('nature', 'Nature', parent: 'native')]
        final class NatureKit extends Kit {}
        CODE,
    'kitDef' => <<<'CODE'
        <?php

        /*
         * Kit „Nature“: nur, was vom Eltern-Kit „fluid“ abweicht ($parent ist dessen Definition).
         */

        return [
            'label' => 'Nature',
            // eigenes CSS für jede Seite – nach dem CSS von „fluid“
            'css' => ['css/kit.css'],
            // zusätzlicher Hintergrund für alle Blöcke (Klasse bg-sand)
            'backgrounds' => ['sand' => 'Sand'],
            // Handlungsaufruf: zusätzliche Variante „Mit Blatt“ – Felder und alles andere aus der Blockklasse
            'blocks' => [
                'cta' => ['variants' => ['leaf' => 'Mit Blatt']],
            ],
        ];
        CODE,
    'kitCss' => <<<'CODE'
        /* Hintergrund „Sand“: aus Akzent und Hintergrund gemischt – passt so zu hell und dunkel */
        .bg-sand {
            --f-sec-bg: color-mix(in srgb, #c8a96a 22%, var(--f-bg));
            --f-card: var(--f-bg);
        }

        /* Handlungsaufruf „Mit Blatt“ */
        .cta__leaf {
            color: var(--f-a);
            font-size: 2.5rem;
        }
        CODE,
    'kitView' => <<<'CODE'
        <?php
        /** Handlungsaufruf im Kit „Nature“ – wie in „fluid“, dazu die Variante „Mit Blatt“ (Band mit Blatt). @var \Klxm\Fluid\Block $b  @var array $d */
        $leaf = 'leaf' === $b->variant();
        $v = $leaf ? 'band' : (in_array($b->variant(), ['band', 'box', 'split', 'big'], true) ? $b->variant() : 'band');
        $pic = $v === 'split' ? fluid_image($d['image'] ?? null, '(min-width: 1080px) 560px, 100vw', '4:3', 'cta__media') : '';
        ?>
        <div class="wrap">
          <div class="cta cta--<?= e($v) ?><?= $pic !== '' ? ' cta--media' : '' ?>">
            <div class="cta__main">
            <div class="cta__text">
              <?php if ($leaf): ?><?= icon('leaf', ['class' => 'cta__leaf']) ?><?php endif; ?>
              <?php if (trim((string) ($d['eyebrow'] ?? '')) !== ''): ?><p class="eyebrow"<?= $b->edit('eyebrow') ?>><?= e($d['eyebrow']) ?></p><?php endif; ?>
              <h2 id="<?= e($b->titleId()) ?>" class="<?= $v === 'big' ? 'cta__big' : 'h2' ?> cta__title"<?= $b->edit('title') ?>><?= fluid_title((string) $d['title']) ?></h2>
              <?php if ($d['text'] !== '' || is_editing()): ?><p class="cta__lead"<?= $b->edit('text') ?>><?= nl2br(e($d['text']), false) ?></p><?php endif; ?>
            </div>
            <?= fluid_buttons($b, 'cta__actions') ?>
            </div>
            <?= $pic ?>
          </div>
        </div>
        CODE,
    'kitPackage' => <<<'CODE'
        {
            "name": "acme/fluid-kit-nature",
            "type": "redaxo-addon",
            "require": { "klxm/fluid": "*@dev" },
            "autoload": { "psr-4": { "Acme\\FluidKitNature\\": "src/" } },
            "extra": { "redaxo": { "addon-class": "Acme\\FluidKitNature\\NatureAddon" } }
        }
        CODE,
    'kitAddon' => <<<'CODE'
        <?php

        namespace Acme\FluidKitNature;

        use Redaxo\Core\Addon\Addon;

        // Leere AddOn-Klasse: damit REDAXO das Paket kennt und das Kit (src/NatureKit.php) findet
        final class NatureAddon extends Addon {}
        CODE,
    'veHtml' => <<<'CODE'
        use Klxm\VideoEditor\VideoEditor;

        // fertiges <video>: Poster, Web-Fassungen je Bildschirm, Untertitel in der Sprache der Seite
        echo VideoEditor::html('kaetzchen.mp4', ['label' => 'Kätzchen spielt', 'captions' => true]);

        // stumm, in Schleife, ohne Bedienelemente – kleinste passende Fassung
        echo VideoEditor::html('kaetzchen.mp4', ['background' => true]);

        // nur fragen, wenn das AddOn da ist – fluid macht es genauso
        if (class_exists(VideoEditor::class)) {
            $poster = VideoEditor::poster('kaetzchen.mp4');   // Media|null
            $sources = VideoEditor::sources('kaetzchen.mp4'); // url, type, media
            $tracks = VideoEditor::tracks('kaetzchen.mp4');   // url (text/vtt), lang, kind, label
        }
        CODE,
    'veConsole' => <<<'CODE'
        # Fassungen anlegen – laufen nacheinander im Hintergrund
        php bin/console video:optimize kaetzchen.mp4 web480,web720,web1080,webm

        # Standbild bei 4,6 Sekunden als Poster
        php bin/console video:poster kaetzchen.mp4 4.6

        # Untertitel aus VTT oder SRT übernehmen (gesäubert, als WebVTT verknüpft)
        php bin/console video:subtitles kaetzchen.mp4 untertitel-en.srt --lang=en --label=English

        # wartende Aufträge abarbeiten (sonst erledigt das der Cronjob)
        php bin/console video:work
        CODE,
    'm2b_before' => <<<'CODE'
        <?php

        namespace Project\Module;

        use Redaxo\Core\Content\AsModule;
        use Redaxo\Core\Content\Module;
        use Redaxo\Core\Form\Field\Text;
        use Redaxo\Core\Form\Field\Textarea;

        use function Redaxo\Core\View\escape;

        #[AsModule('hinweis', 'Hinweis')]
        final class Hinweis extends Module
        {
            #[Text('Überschrift', required: true, maxLength: 120)]
            public string $headline = '';

            #[Textarea('Text', rows: 4)]
            public string $text = '';

            public function output(): string
            {
                return '<div class="hinweis"><h3>' . escape($this->headline) . '</h3>'
                    . '<p>' . nl2br(escape($this->text), false) . '</p></div>';
            }
        }
        CODE,
    'm2b_after' => <<<'CODE'
        <?php

        namespace Project\Block;

        use Klxm\Fluid\BlockModule;
        use Klxm\Fluid\Field\AsFluidBlock;
        use Redaxo\Core\Content\AsModule;
        use Redaxo\Core\Form\Field\Text;
        use Redaxo\Core\Form\Field\Textarea;

        use function Redaxo\Core\View\escape;

        #[AsModule('fluid.hinweis', 'Hinweis')]                         // 1. key with „fluid.“
        #[AsFluidBlock(icon: 'info', group: 'Inhalt', nestable: true,   // 2. register as element
            help: 'Kurzer Hinweis mit Überschrift und Text.')]
        final class Hinweis extends BlockModule                         // 3. other base class
        {
            #[Text('Überschrift', required: true, maxLength: 120)]
            public string $headline = '';

            #[Textarea('Text', rows: 4)]
            public string $text = '';

            public function output(): string
            {
                return '<div class="hinweis"><h3' . $this->edit('headline') . '>' . escape($this->headline) . '</h3>'
                    . '<p' . $this->edit('text', 'lines') . '>' . nl2br(escape($this->text), false) . '</p></div>';
            }                                                           // 4. edit right on the page
        }
        CODE,
    'm2b_fields' => <<<'CODE'
        use Klxm\Fluid\Field\{Choice, Link, Text, VisibleIf};

        #[Text('Überschrift', required: true, maxLength: 120, width: 'half')]   // half width in the sidebar
        public string $headline = '';

        #[Choice('Art', choices: ['info' => 'Info', 'warn' => 'Warnung'], width: 'half')]
        public string $kind = 'info';

        #[Link('Link')]                                   // page, #anchor, URL, mail or phone
        public string $link = '';

        #[Text('Link-Text')]
        #[VisibleIf('link')]                              // only shown once a link is set
        public string $linkLabel = '';
        CODE,
];
$c = static fn (string $key, string $file, string $lang): array => ['file' => $file, 'lang' => $lang, 'code' => $code[$key]];

// fluid element vs. ordinary module – on the page „Native Module“ and in the post „Vom Modul zum Element“
$compare = ['type' => 'pricing', 'data' => ['variant' => 'table', 'eyebrow' => '', 'title' => 'fluid-Element oder normales Modul?', 'intro' => 'Im Alltag unterscheiden sich beide kaum noch: Leiste, Einfügen, Seitenleiste, Texte direkt tippen, Rückgängig, Versionen und Rechte gelten für beide. Der Unterschied liegt bei Gestaltung, Spalten und Komfort.', 'note' => 'Faustregel: Ein normales Modul reicht für feste Ausgaben und bestehende Projekte. Soll es in Spalten stehen, sich jedem Kit anpassen oder Bilder und Listen direkt auf der Seite bearbeiten lassen, wird es zum Element – meist mit #[AsFluidBlock] an der Klasse und $this->edit() in der Ausgabe. Die Felder bleiben dieselben.',
    'items' => [['name' => 'fluid-Element', 'highlight' => true], ['name' => 'Normales Modul']],
    'rows' => [
        ['label' => 'Direkt tippen', 'values' => 'Jedes Feld an jeder Stelle, auch Einträge in Listen' . "\n" . 'Text, Textarea und Editor, wenn der Wert unverändert im Text steht'],
        ['label' => 'Bilder', 'values' => 'Direkt am Bild tauschen, Fokus und Ausschnitt' . "\n" . 'In der Seitenleiste'],
        ['label' => 'Live-Vorschau', 'values' => 'Sofort beim Ändern in der Seitenleiste' . "\n" . 'Nach dem Speichern'],
        ['label' => 'In Layout-Spalten', 'values' => 'ja' . "\n" . 'nein'],
        ['label' => 'Gestaltung', 'values' => 'Darstellungen, Abschnitt mit Hintergrund und Abständen, Stil je Bereich' . "\n" . 'Was das Modul selbst ausgibt'],
        ['label' => 'Kits', 'values' => 'Ausgabe über die View des Kits – passt zu jedem Kit' . "\n" . 'Feste Ausgabe des Moduls'],
        ['label' => 'Auswahl', 'values' => 'Mit Symbol, Gruppe und Hilfetext' . "\n" . 'Gruppe „REDAXO-Module“'],
        ['label' => 'In YForm-Datensätzen', 'values' => 'ja' . "\n" . 'nein'],
    ]]];

return [
    'yform' => $yform,
    // website settings (only where nothing is set yet)
    'settings' => ['org_name' => 'REDAXO 6 Demo', 'tagline' => 'REDAXO im Frontend, einfach.', 'search_page' => '/suche'],
    'pages' => [
        // ------------------------------------------------------------------ Startseite
        [
            'slug' => 'start', 'title' => 'Start', 'is_home' => true, 'menu' => false,
            'blocks' => [
                ['type' => 'hero', 'tunes' => ['background' => 'fluid'], 'data' => ['variant' => 'type', 'eyebrow' => class_exists(FluidVersion::class) ? 'fluid {fluid-version} · für REDAXO 6' : 'für REDAXO 6', 'title' => 'Bearbeiten. Direkt auf der *Seite.*', 'text' => 'fluid bringt das Bearbeiten auf die Website – für REDAXO 6. Text anklicken, ändern, veröffentlichen. Mit echten Slices, Arbeitsversion und den Rechten aus dem Backend.', 'button_label' => 'So funktioniert’s', 'button_link' => '/bearbeiten', 'button2_label' => 'Auf GitHub', 'button2_link' => 'https://github.com/KLXM/fluid', 'points' => 'Open Source · MIT
Für REDAXO 6
fluid und fluid plus']],
                // trailer right below the intro (only if the file is in the media pool – not part of the kit: fluid:demo --media-dir=…)
                ...(is_file(Path::media('fluid-trailer.mp4')) ? [
                    ['type' => 'video', 'tunes' => ['background' => 'dark'], 'data' => ['variant' => 'cinema', 'eyebrow' => 'Trailer',
                        'title' => 'fluid in 90 Sekunden', 'intro' => '', 'video_url' => '', 'video_file' => 'fluid-trailer.mp4', 'poster' => 'fluid-trailer.jpg',
                        'tracks' => [['file' => 'fluid-trailer.de.vtt', 'lang' => 'de', 'kind' => 'subtitles', 'label' => 'Deutsch'], ['file' => 'fluid-trailer.en.vtt', 'lang' => 'en', 'kind' => 'subtitles', 'label' => 'English']],
                        'cc_on' => false, 'transcript' => false, 'ratio' => '16-9', 'caption' => '', 'text' => '']],
                ] : []),
                ['type' => 'logos', 'data' => ['variant' => 'marquee', 'eyebrow' => '', 'title' => '', 'items' => [['name' => 'Bearbeiten auf der Seite', 'link' => '', 'image' => null], ['name' => 'Arbeitsversion', 'link' => '', 'image' => null], ['name' => 'Versionen', 'link' => '', 'image' => null], ['name' => 'Rechte', 'link' => '', 'image' => null], ['name' => 'Kits', 'link' => '', 'image' => null], ['name' => 'Mehrsprachig', 'link' => '', 'image' => null], ['name' => 'Barrierearm', 'link' => '', 'image' => null], ['name' => 'TipTap', 'link' => '', 'image' => null], ['name' => 'NativeCSS', 'link' => '', 'image' => null], ['name' => 'Open Source', 'link' => '', 'image' => null]]]],
                ['type' => 'scrolly', 'data' => ['variant' => 'left', 'eyebrow' => '#direktaufderseite', 'title' => 'Vier Schritte. Eine geänderte Seite.', 'intro' => '', 'ratio' => '16:9', 'items' => [['eyebrow' => '', 'title' => 'Anklicken.', 'text' => '<p>Auf der Website auf „Bearbeiten“ – und jeder Abschnitt zeigt, was sich ändern lässt. Kein Backend, kein Suchen nach der richtigen Seite.</p>', 'image' => 'fluid-website.jpg'], ['eyebrow' => '', 'title' => 'Tippen.', 'text' => '<p>Text direkt an der Stelle ändern, wo er steht. TipTap schwebt darüber, die Formate erscheinen in der echten Gestaltung.</p>', 'image' => 'fluid-tiptap-seite.jpg'], ['eyebrow' => '', 'title' => 'Umstellen.', 'text' => '<p>Elemente einfügen, verschieben, eine andere Darstellung wählen. Alle Felder stehen in der Seitenleiste – gegliedert in Inhalt, Darstellung und Abschnitt.</p>', 'image' => 'fluid-tiptap-seitenleiste.jpg'], ['eyebrow' => '', 'title' => 'Veröffentlichen.', 'text' => '<p>Alles landet erst in der Arbeitsversion des Cores. Ein Klick auf „Veröffentlichen“, und Besucher sehen die neue Seite.</p>', 'image' => 'fluid-backend-status.jpg']]]],
                ['type' => 'cards', 'data' => ['variant' => 'stack', 'eyebrow' => '#derkern', 'title' => 'Was fluid allein kann.', 'intro' => '', 'ratio' => '16:9', 'size' => 'm', 'items' => [['eyebrow' => 'Module bleiben Module', 'title' => 'Elemente sind REDAXO-Module.', 'text' => 'Eine Klasse mit #[AsModule], Feldern als Attributen und output(). Gewöhnliche Module laufen ohne Änderung mit.', 'image' => 'fluid-backend-raster.jpg', 'link' => '', 'link_label' => ''], ['eyebrow' => 'Arbeitsversion', 'title' => 'Erst Entwurf, dann live.', 'text' => 'Änderungen landen in der Arbeitsversion des Cores. Versionen lassen sich vergleichen und zurückholen.', 'image' => 'fluid-backend-status.jpg', 'link' => '', 'link_label' => ''], ['eyebrow' => 'Rechte', 'title' => 'Rechte wie im Backend.', 'text' => 'Wer was darf, regeln Rollen und Kategorien des Cores – auf der Website genauso wie im Backend.', 'image' => 'fluid-backend-baum.jpg', 'link' => '', 'link_label' => ''], ['eyebrow' => 'Formulare', 'title' => 'Lange Formulare, klar gegliedert.', 'text' => 'Reiter, Abschnitte mit #[Fieldset] des Cores und Felder, die nur bei Bedarf erscheinen.', 'image' => 'fluid-yform-maske.jpg', 'link' => '', 'link_label' => ''], ['eyebrow' => 'Text-Editor', 'title' => 'TipTap überall.', 'text' => 'Derselbe Editor auf der Website, in der Seitenleiste, im Backend und in YForm.', 'image' => 'fluid-tiptap-leiste.jpg', 'link' => '', 'link_label' => '']]]],
                ['type' => 'pricing', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'cards', 'eyebrow' => '#startpaket', 'title' => 'Zwei Pakete. Beide frei.', 'intro' => 'Keine Preise, keine Lizenzgebühren – beide unter MIT-Lizenz.', 'note' => 'Installation mit Composer: klxm/fluid für den Kern, klxm/fluid_plus für alles.', 'rows' => [], 'items' => [['name' => 'fluid', 'badge' => '', 'price' => 'Kern', 'period' => '', 'text' => 'Bearbeiten auf der Website – mit Ihren eigenen Modulen und Templates.', 'features' => 'Bearbeiten direkt auf der Seite
Arbeitsversion, Versionen, Rechte
Seitenbaum und Seiteneinstellungen
Kit-System
Erweiterbar: Dialoge, Panels, API', 'highlight' => false, 'button_label' => 'Mehr zu fluid', 'button_link' => '/fluid'], ['name' => 'fluid plus', 'badge' => 'Alles drin', 'price' => 'Komplett', 'period' => '', 'text' => 'Das Startpaket für ganze Websites.', 'features' => 'Kit NativeCSS mit 31 Elementen
News, Suche, Glossar, Diagramme
Formulare und Daten mit YForm
Websites, Domains und SEO
MCP-Werkzeuge für KI-Assistenten', 'highlight' => true, 'button_label' => 'Mehr zu fluid plus', 'button_link' => '/plus']]]],
                ['type' => 'cards', 'data' => ['variant' => 'scroll', 'eyebrow' => '#kits', 'title' => 'Elemente für jede Seite.', 'intro' => '', 'ratio' => '16:9', 'size' => 'm', 'items' => [['eyebrow' => '', 'title' => 'News', 'text' => 'Beiträge mit Datum, Autor und Schlagworten, sortiert nach Datum.', 'image' => 'fluid-blog.jpg', 'link' => '', 'link_label' => ''], ['eyebrow' => '', 'title' => 'Formulare in Schritten', 'text' => 'Formulare aus YForm, auf Wunsch in mehreren Schritten.', 'image' => 'fluid-formular-schritte.jpg', 'link' => '', 'link_label' => ''], ['eyebrow' => '', 'title' => 'Daten auf der Website', 'text' => 'Datensätze anlegen und ändern, ohne ins Backend zu gehen.', 'image' => 'fluid-bearbeiten-datensatz.jpg', 'link' => '', 'link_label' => ''], ['eyebrow' => '', 'title' => 'Style-Editor', 'text' => 'Farben, Schriften und Formen live auf der Seite, mit Kontrastprüfung.', 'image' => 'fluid-design.jpg', 'link' => '', 'link_label' => ''], ['eyebrow' => '', 'title' => 'Textformate', 'text' => 'Die Formate kommen aus dem Kit – in seiner echten Gestaltung.', 'image' => 'fluid-tiptap-native.jpg', 'link' => '', 'link_label' => ''], ['eyebrow' => '', 'title' => 'Video', 'text' => 'Videos schneiden, Vorschaubild und Untertitel – direkt im Medienpool.', 'image' => 'fluid-video-panel.jpg', 'link' => '', 'link_label' => '']]]],
                ['type' => 'media_text', 'data' => ['variant' => 'right', 'eyebrow' => '#deinkit', 'title' => 'Dein Framework, dein Kit.', 'text' => '<p>fluid schreibt kein CSS-Framework vor. Das Bulma-Kit zeigt es: ein komplettes Kit mit Template, zwölf Elementen und eigener Design-Leiste, gebaut mit Bulma und fluid allein.</p><p>Es ist unser Beispiel für Einsteiger: kurze, kommentierte Klassen, nummeriert zum Nachlesen. Wer ein REDAXO-Modul schreiben kann, kann auch das.</p>', 'list' => 'Läuft mit fluid allein
Elemente wie normale Module
Anleitung in acht Schritten', 'button_label' => 'Bulma-Kit ansehen', 'button_link' => 'https://bulma.fluid.klxm.de/', 'button2_label' => 'Code auf GitHub', 'button2_link' => 'https://github.com/KLXM/fluid_kit_bulma', 'image' => 'fluid-kit-bulma-start.jpg', 'ratio' => '16:9', 'split' => 'even', 'valign' => 'center']],
                ['type' => 'quote', 'data' => ['variant' => 'reveal', 'eyebrow' => '', 'title' => '', 'items' => [['text' => 'Ihre Inhalte. Ihr Server. Ihr REDAXO.', 'name' => '', 'role' => '', 'image' => null]]]],
                ['type' => 'stats', 'tunes' => ['background' => 'fluid'], 'data' => ['variant' => 'row', 'eyebrow' => 'In Zahlen', 'title' => 'Klein im Kern. Groß im Paket.', 'intro' => '', 'items' => [['value' => '31', 'label' => 'Elemente', 'text' => 'in den Kits von fluid plus'], ['value' => '96', 'label' => 'Komponenten', 'text' => 'von NativeCSS'], ['value' => '91', 'label' => 'Tests', 'text' => 'für fluid und fluid plus'], ['value' => '330+', 'label' => 'Commits', 'text' => 'seit dem 8. Oktober 2026']]]],
                ['type' => 'posts', 'data' => ['variant' => 'cards', 'eyebrow' => '#neu', 'title' => 'Neu bei fluid.', 'intro' => '', 'blog' => '', 'limit' => 3, 'pager' => false, 'tags' => false, 'size' => 'm', 'more' => '/news', 'empty_text' => '']],
                ['type' => 'steps', 'data' => ['variant' => 'timeline', 'eyebrow' => '#fahrplan', 'title' => 'Wie es weitergeht.', 'intro' => '', 'items' => [['meta' => 'Okt. 2026', 'title' => 'Erste Fassung', 'text' => 'Bearbeiten auf der Website, Kits und Elemente – aus KLXM Studio nach REDAXO 6 gebracht.', 'icon' => ''], ['meta' => 'Nov. 2026', 'title' => 'Beta und Schnitt', 'text' => 'Schlanker Kern, fluid plus für den Rest, eigenständige AddOns für alle.', 'icon' => ''], ['meta' => 'mit REDAXO 6', 'title' => 'fluid 1.0', 'text' => 'Die erste stabile Fassung – zusammen mit REDAXO 6.', 'icon' => ''], ['meta' => 'danach', 'title' => 'fluid 1.1', 'text' => 'Auch gewöhnliche Module direkt auf der Seite bearbeiten.', 'icon' => '']]]],
                $cta('try'),
            ],
        ],

        // ------------------------------------------------------------------ fluid (core)
        [
            'slug' => 'fluid', 'title' => 'fluid', 'menu' => true,
            'blocks' => [
                ['type' => 'hero', 'tunes' => ['background' => 'fluid'], 'data' => ['variant' => 'type', 'eyebrow' => 'Der Kern', 'title' => 'Bearbeiten auf der *Website.*', 'text' => 'fluid ist der Kern für REDAXO 6: Bearbeiten direkt auf der Seite – mit Ihren eigenen Modulen und Templates oder mit einem Kit. Schlank, ohne YForm, erweiterbar wie der Core.', 'button_label' => 'Bearbeiten ansehen', 'button_link' => '/bearbeiten', 'button2_label' => 'GitHub', 'button2_link' => 'https://github.com/KLXM/fluid', 'points' => 'composer require klxm/fluid
MIT-Lizenz
Mit oder ohne Kit']],
                ['type' => 'features', 'data' => ['variant' => 'cards', 'eyebrow' => '#derkern', 'title' => 'Was fluid allein kann.', 'intro' => '', 'size' => 'm', 'items' => [['icon' => 'pencil-simple', 'title' => 'Bearbeiten auf der Seite', 'text' => 'Text anklicken und ändern, Elemente einfügen, verschieben, kopieren – mit Vorschau beim Tippen.', 'link_label' => 'Mehr', 'link' => '/bearbeiten'], ['icon' => 'arrows-clockwise', 'title' => 'Arbeitsversion und Versionen', 'text' => 'Alles landet erst in der Arbeitsversion des Cores. Versionen vergleichen und zurückholen.', 'link_label' => '', 'link' => ''], ['icon' => 'shield-check', 'title' => 'Rechte wie im Backend', 'text' => 'Rollen, Kategorien und Module des Cores gelten auch auf der Website.', 'link_label' => '', 'link' => ''], ['icon' => 'tree-structure', 'title' => 'Seitenbaum und Seiteneinstellungen', 'text' => 'Seiten anlegen, verschieben, online stellen. Zusatzfelder kommen als Meta-Schemas des Cores.', 'link_label' => '', 'link' => ''], ['icon' => 'puzzle-piece', 'title' => 'Ihre Module', 'text' => 'Gewöhnliche Module von REDAXO 6 laufen ohne Änderung mit – in derselben Seitenleiste.', 'link_label' => 'Mehr', 'link' => '/native-module'], ['icon' => 'paint-brush', 'title' => 'Kits', 'text' => 'Gestaltung als austauschbares Kit – oder gar keins, dann gelten Ihre Templates.', 'link_label' => 'Mehr', 'link' => '/eigenes-kit'], ['icon' => 'plugs-connected', 'title' => 'Erweiterbar', 'text' => 'Eigene Dialoge, Bereiche in den Seiteneinstellungen, API-Aktionen und Selbsttests – per Attribut.', 'link_label' => 'Mehr', 'link' => '/erweitern'], ['icon' => 'article', 'title' => 'TipTap', 'text' => 'Derselbe Text-Editor auf der Website, im Backend und in YForm.', 'link_label' => '', 'link' => '']]]],
                ['type' => 'richtext', 'data' => ['variant' => 'standard', 'eyebrow' => '', 'title' => '', 'intro' => '', 'measure' => 'normal', 'text' => '<h2>Mit oder ohne Kit</h2><p>Ohne Kit bearbeitet fluid die Module und Templates Ihres Projekts – so, wie sie sind. Mit einem Kit kommen fertige Elemente, ein Style-Editor und eine durchgestaltete Website dazu. Die Kits stecken in <a href="/plus">fluid plus</a>.</p><p>fluid braucht nur REDAXO 6 und TipTap. Empfohlen ist yrewrite für Adressen und SEO-Felder – sonst gelten die Adressen des Cores. Mehr zur Einrichtung unter <a href="/fluid-projekt">fluid-Projekt</a>.</p>']],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => 'Installation', 'intro' => '', 'note' => '', 'items' => [['file' => 'Terminal', 'lang' => 'bash', 'code' => 'composer require klxm/fluid
php bin/console migrate']]]],
                $cta('edit'),
            ],
        ],

        // ------------------------------------------------------------------ Bearbeiten
        [
            'slug' => 'bearbeiten', 'title' => 'Bearbeiten', 'menu' => true, 'parent' => 'fluid',
            'blocks' => [
                ['type' => 'hero', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'compact', 'eyebrow' => 'fluid',
                    'title' => 'Bearbeiten direkt auf der Website', 'text' => 'Ein Feldschema je Block – daraus entstehen Backend-Formular, Bearbeiten im Kontext, Live-Vorschau und Ausgabe.']],
                ['type' => 'media_text', 'data' => ['variant' => 'left', 'title' => 'Blöcke in Datensätzen', 'text' => '<p>Auch Einträge aus YForm-Tabellen bekommen Blöcke – bearbeitet direkt in der Detailansicht, mit derselben Seitenleiste wie auf jeder Seite.</p>',
                    'image' => 'fluid-bearbeiten-datensatz.jpg', 'ratio' => '4:3', 'split' => 'even']],
                ['type' => 'media_text', 'data' => ['variant' => 'right', 'title' => 'Formulare zum Zusammenklicken', 'text' => '<p>Felder, Schritte, Bestätigung: Formulare entstehen in der Seitenleiste und speichern über YForm.</p>',
                    'image' => 'fluid-formular-schritte.jpg', 'ratio' => '4:3', 'split' => 'even']],
                ['type' => 'features', 'data' => [
                    'variant' => 'icons', 'eyebrow' => 'Im Alltag', 'title' => 'Was die Redaktion kann', 'intro' => '', 'size' => 'm',
                    'items' => [
                        ['icon' => 'pencil-simple', 'title' => 'Text direkt ändern', 'text' => 'Überschriften und Texte an Ort und Stelle – formatiert mit fett, kursiv, Marker, Farben, Listen und Links.', 'link_label' => '', 'link' => ''],
                        ['icon' => 'sidebar-simple', 'title' => 'Alle Felder in der Seitenleiste', 'text' => 'Darstellung, Bilder aus dem Medienpool, Links über die Linkmap – mit Vorschau beim Tippen.', 'link_label' => '', 'link' => ''],
                        ['icon' => 'squares-four', 'title' => 'Blöcke in Spalten', 'text' => 'Layout wählen, Blöcke in die Spalten stellen – auf dem Telefon automatisch untereinander.', 'link_label' => '', 'link' => ''],
                        ['icon' => 'palette', 'title' => 'Design mit Vorlagen', 'text' => 'Farben, Schriften, Formen, Kopf und Fuß – live auf der Seite, mit Prüfung des Kontrasts.', 'link_label' => '', 'link' => ''],
                        ['icon' => 'eye', 'title' => 'Entwurf und Veröffentlichen', 'text' => 'Änderungen landen in der Arbeitsversion – „Veröffentlichen“ bringt sie auf die Website.', 'link_label' => '', 'link' => ''],
                        ['icon' => 'toggle-left', 'title' => 'Online/Offline, verschieben, löschen', 'text' => 'Jeder Block hat seine Leiste – auch Blöcke in Spalten.', 'link_label' => '', 'link' => ''],
                    ],
                ]],
                ['type' => 'richtext', 'tunes' => ['background' => 'muted'], 'data' => [
                    'variant' => 'standard', 'eyebrow' => 'Im Vergleich', 'title' => 'Was fluid anders macht als MForm, MBlock und blÖcks', 'intro' => '',
                    'measure' => 'wide', 'meta' => '', 'dropcap' => false, 'toc' => false, 'reveal' => 'off', 'scrollspy' => 'off',
                    'text' => '<p>Die bewährten AddOns lösen je eine Aufgabe im Backend: <strong>MForm</strong> baut Eingabeformulare für Module, <strong>MBlock</strong> macht Feldgruppen innerhalb eines Slices wiederholbar, <strong>blÖcks</strong> ergänzt die Slice-Liste um Verschieben, Kopieren und Online/Offline.</p>'
                        . '<p><strong>fluid</strong> setzt eine Ebene tiefer an – beim Modul selbst:</p>'
                        . '<ul><li><strong>Felder wie im Core:</strong> Ein Block ist ein Modul des Cores mit Feld-Attributen. Daraus entstehen das Formular im Backend, das Bearbeiten auf der Website, die Vorschau und die Werte der Ausgabe.</li>'
                        . '<li><strong>Echte Slices:</strong> Jeder Block ist ein Slice – auch die Blöcke in Layout-Spalten. Modulrechte, Arbeitsversion, Historie, Online/Offline und das Backend gelten wie immer.</li>'
                        . '<li><strong>Native Werte:</strong> Gespeichert wird wie bei jedem Modul des Cores in der JSON-Spalte data des Slices (je Feld unter seinem Schlüssel, dazu der Abschnitt). Keine eigenen Tabellen, nichts neben REDAXO vorbei.</li>'
                        . '<li><strong>Wiederholgruppen mit Collection:</strong> dem Feld des Cores statt MBlock – Einträge hinzufügen, sortieren, entfernen, im Backend und in der Seitenleiste gleich.</li>'
                        . '<li><strong>Medienpool und Linkmap:</strong> Die Auswahl öffnet Medienpool und Linkmap des Cores als Overlay; Links auf Artikel bleiben als redaxo://ID gültig, auch wenn der Artikel umzieht.</li>'
                        . '<li><strong>Kit mit Design-System:</strong> Blöcke, Template und CSS gehören zusammen – mit Style-Editor und Vorlagen.</li></ul>',
                ]],
                ['type' => 'layout', 'data' => ['preset' => '1-1', 'valign' => 'stretch', 'gap' => 'normal', 'stack' => 'default', 'reverse' => false],
                    'children' => [
                        [1, ['type' => 'cta', 'data' => ['variant' => 'box', 'eyebrow' => 'Für Entwickler', 'title' => 'Ein Block = eine kleine Klasse',
                            'text' => 'Felder ins Kit, Ausgabe als View-Datei, fertig. Formular, Speichern und Bearbeiten auf der Website kommen von fluid.',
                            'button_label' => 'Technik', 'button_link' => '/technik', 'button2_label' => '', 'button2_link' => '']]],
                        [2, ['type' => 'cta', 'data' => ['variant' => 'box', 'eyebrow' => 'Für die Redaktion', 'title' => 'Sehen, was man ändert',
                            'text' => 'Kein Rätselraten mehr zwischen Formular und Ergebnis – bearbeitet wird dort, wo der Text steht.',
                            'button_label' => 'Zur Startseite', 'button_link' => '/start', 'button2_label' => '', 'button2_link' => '']]],
                    ],
                ],
            ],
        ],

        [
            'slug' => 'native-module', 'title' => 'Native Module', 'menu' => true, 'parent' => 'fluid',
            'blocks' => [
                ['type' => 'hero', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'compact', 'eyebrow' => 'REDAXO 6',
                    'title' => 'Native Module auf der Website', 'text' => 'Gewöhnliche REDAXO-Module – ohne fluid-Felder – lassen sich mit fluid auf der Website pflegen: in derselben Seitenleiste wie die Blöcke.']],
                ['type' => 'richtext', 'data' => ['variant' => 'standard', 'eyebrow' => '', 'title' => '', 'intro' => '', 'meta' => '',
                    'measure' => 'normal', 'dropcap' => false, 'toc' => false, 'reveal' => 'off', 'scrollspy' => 'off',
                    'text' => '<p class="t-warn"><strong>In Entwicklung:</strong> REDAXO 6 entsteht im Branch 6.x von redaxo/core. Die Beispiele entsprechen dem Stand vom Dezember 2026 – Namen und Details können sich bis zur Veröffentlichung noch ändern.</p>'
                        . '<p>„Native Module“ sind hier gewöhnliche Module von REDAXO 6: eine Klasse mit <code>#[AsModule]</code>, Feldern als Attributen und <code>output()</code> – ohne etwas von fluid. Sie stehen neben den fluid-Blöcken auf derselben Seite und lassen sich auf der Website genauso pflegen wie die Blöcke.</p>'
                        . '<h3>So geht fluid damit um</h3><ul>'
                        . '<li>Im Bearbeiten-Modus bekommt ein Modul dieselbe Leiste wie die Blöcke: bearbeiten, verschieben, online/offline, kopieren, ausschneiden, duplizieren, löschen und das runde „+“ zum Einfügen danach.</li>'
                        . '<li>Die Seitenleiste zeigt seine Felder im Formular von fluid – Text, Textbereich, E-Mail, Internetadresse, Zahl, Ja/Nein, Auswahl, Datum, Uhrzeit, Bild aus dem Medienpool und Seitenlink.</li>'
                        . '<li><strong>Texte direkt auf der Seite:</strong> Felder mit <code>Text</code>, <code>Textarea</code> und dem TipTap-Feld <code>Editor</code> tippst du wie bei den Elementen direkt auf der Seite – sofern das Modul den Wert unverändert ausgibt. Alles andere bleibt in der Seitenleiste.</li>'
                        . '<li>„Übernehmen“ prüft wie das Backend (Pflichtfelder, Länge, gültige Werte, <code>validate()</code> des Moduls), speichert in den Entwurf und erneuert die Ausgabe auf der Seite. Sichtbar für Besucher wird es mit „Veröffentlichen“.</li>'
                        . '<li>Baut ein Modul sein Formular mit eigenem <code>input()</code> oder nutzt es andere Feldtypen (z. B. Wiederholgruppen, Mehrfachauswahl), zeigt die Seitenleiste das Formular des Cores.</li>'
                        . '<li>Das Template „fluid“ erlaubt gewöhnliche Module neben den Blöcken des Kits. Hinzufügen lassen sie sich auch auf der Website: Die Auswahl zeigt sie unter „REDAXO-Module“ – erst kommt ihr Formular, nach „Übernehmen“ steht das Modul auf der Seite. Module mit eigenem <code>input()</code> zeigen dabei das Formular des Cores in der Seitenleiste.</li></ul>'
                        . '<p><strong>Ausprobieren:</strong> Angemeldet oben auf „Bearbeiten“ tippen und mit der Maus auf die beiden Beispiele unten zeigen. Im Demo-Zugang ohne Anmeldung ist das nicht möglich.</p>']],
                ['native' => 'hinweis', 'values' => ['headline' => 'Ein natives Modul zum Ausprobieren', 'text' => 'Dieses Modul kennt fluid nicht – es ist eine gewöhnliche Modulklasse. Im Bearbeiten-Modus öffnet „Bearbeiten“ in der Leiste seine Felder in der Seitenleiste.', 'kind' => 'info', 'strong' => false, 'until' => null, 'image' => null, 'link' => null]],
                ['native' => 'hinweis_eigen', 'values' => ['title' => 'Modul mit eigenem Formular', 'text' => 'Sein input() baut das Formular selbst – die Seitenleiste zeigt dafür das Formular des Cores.']],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => 'Das Beispielmodul', 'intro' => 'Felder als Eigenschaften mit den Feld-Attributen des Cores, die Ausgabe in output(). Mehr braucht fluid nicht.', 'note' => 'Die vollständigen Beispiele liegen in examples/module des AddOns fluid.',
                    'items' => [
                        $c('nmodule', 'src/Module/HinweisModule.php', 'php'),
                    ]]],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => 'Eigenes Formular', 'intro' => 'Mit eigenem input() bestimmt das Modul den Aufbau seines Formulars – dann zeigt fluid das Formular des Cores.', 'note' => '',
                    'items' => [
                        $c('nmodule_input', 'src/Module/HinweisEigenesFormularModule.php', 'php'),
                    ]]],
                $compare,
                ['type' => 'richtext', 'data' => ['variant' => 'standard', 'eyebrow' => 'Weiter mit fluid', 'title' => 'Vom nativen Modul zum fluid-Block', 'intro' => '', 'meta' => '',
                    'measure' => 'normal', 'dropcap' => false, 'toc' => false, 'reveal' => 'off', 'scrollspy' => 'off',
                    'text' => '<p>Ein natives Modul funktioniert mit fluid ohne Änderung. Soll es sich anfühlen wie die Blöcke von fluid, sind es drei Schritte:</p>'
                        . '<ol><li><strong>Klasse:</strong> erbt von <code>FluidBlock</code> statt von <code>Module</code>; der Schlüssel beginnt mit <code>fluid.</code>.</li>'
                        . '<li><strong>Felder:</strong> bleiben, wie sie sind – die Attribute des Cores samt <code>Collection</code>. Wer mag, nimmt die gleichnamigen aus <code>Klxm\\Fluid\\Field</code>: dieselben Parameter, dazu optional <code>width</code>, <code>variants</code> oder <code>placeholder</code> für die Seitenleiste. Felder nur von fluid: <code>Link</code>, <code>RichText</code>, <code>Icon</code> und andere.</li>'
                        . '<li><strong>Ausgabe:</strong> <code>output()</code> bleibt <code>output()</code>; <code>$this-&gt;edit(\'feld\')</code> macht ein Feld direkt auf der Seite bearbeitbar.</li></ol>'
                        . '<p><strong>Was man gewinnt:</strong> Texte direkt auf der Seite, Vorschau beim Tippen, der Block erscheint in der Blockauswahl der Website, Hintergrund und Abstände je Abschnitt, Layout-Spalten, Kopieren und Einfügen, Greifer – und die Gestaltung kommt aus dem Kit, auch beim Wechsel der Design-Vorlage.</p>'
                        . '<p><strong>Gut zu wissen:</strong> Der Schlüssel ändert sich, vorhandene Slices des nativen Moduls werden nicht von selbst zu Blöcken. Beides darf nebeneinander bestehen – neue Inhalte mit dem Block, alte bleiben, bis sie ersetzt sind.</p>']],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => 'Derselbe Hinweis als fluid-Block', 'intro' => 'Eine Klasse: Felder als Attribute, Ausgabe in output() – wie das Modul, nur mit anderer Basisklasse.', 'note' => 'Mehr dazu in der Entwickler-Referenz (docs/entwickler.md, „Ein eigener Block“) und auf der Seite „Eigenes Kit“.',
                    'items' => [
                        $c('hblock', 'src/Block/Hinweis.php', 'php'),
                    ]]],
                // the same hint as a block – only if examples/block/Hinweis.php is in the project
                ['type' => 'hinweis', 'data' => ['headline' => 'Derselbe Hinweis als fluid-Block', 'text' => 'Diesen Text direkt hier auf der Seite ändern – alle Felder stehen wie bei jedem Block in der Seitenleiste.', 'kind' => 'ok', 'strong' => false, 'until' => '', 'link' => '', 'image' => '']],
                $cta('dev'),
            ],
        ],

        [
            'slug' => 'fluid-projekt', 'title' => 'fluid-Projekt', 'menu' => true, 'parent' => 'fluid',
            'blocks' => [
                ['type' => 'hero', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'compact', 'eyebrow' => 'fluid',
                    'title' => 'Ein Projekt mit fluid', 'text' => 'Bearbeiten direkt auf der Website: fluid einbinden, Demo anlegen, eigene Blöcke bauen.']],
                ['type' => 'richtext', 'data' => ['variant' => 'standard', 'eyebrow' => '', 'title' => '', 'intro' => '', 'meta' => '',
                    'measure' => 'normal', 'dropcap' => false, 'toc' => false, 'reveal' => 'off', 'scrollspy' => 'off',
                    'text' => '<p class="t-warn"><strong>In Entwicklung:</strong> REDAXO 6 entsteht im Branch 6.x von redaxo/core. Die Beispiele entsprechen dem Stand vom Dezember 2026 – Namen und Details können sich bis zur Veröffentlichung noch ändern.</p><p>fluid ist ein AddOn für REDAXO 6 und noch nicht auf Packagist. Composer holt es – wie YForm 6 – direkt von GitHub. YForm ist optional; ohne fehlen nur Formulare, Datenlisten und das Postfach.</p>']],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => 'fluid einbinden', 'intro' => '', 'note' => '',
                    'items' => [
                        $c('frequire', 'Terminal', 'bash'),
                    ]]],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => 'Mit der Demo starten', 'intro' => 'Alternativ auf der Website „Erste Schritte“ nutzen.', 'note' => '',
                    'items' => [
                        $c('fdemo', 'Terminal', 'bash'),
                    ]]],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => 'Ein eigener Block', 'intro' => 'Felder als Attribute wie bei jedem Modul des Cores, Ausgabe in output(). Formular im Backend, Bearbeiten auf der Website und Vorschau kommen von fluid.', 'note' => 'Mit $this->edit() wird ein Feld direkt auf der Website bearbeitbar.',
                    'items' => [
                        $c('fblock', 'src/Block/Teaser.php', 'php'),
                    ]]],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => 'Text als Markdown', 'intro' => 'Ein Feld RichText mit dem TipTap-Profil „tiptap.markdown“ speichert Markdown statt HTML. Zum Ausprobieren in den Text unter dem Quelltext klicken – „Quelltext“ in der Werkzeugleiste zeigt das Markdown.', 'note' => 'Mehr dazu in der Entwickler-Referenz (docs/entwickler.md, „Eigenes Profil je Feld“).',
                    'items' => [
                        $c('mdblock', 'src/Block/Markdown.php', 'php'),
                    ]]],
                // the Markdown block – only if examples/block/Markdown.php is in the project
                ['type' => 'markdown', 'data' => ['text' => "### Markdown zum Ausprobieren\n\nDieser Text ist als **Markdown** gespeichert. Angemeldet auf „Bearbeiten“ tippen und hier hineinklicken: Der Editor zeigt ihn formatiert, gespeichert wird wieder Markdown.\n\n- Überschriften, Listen und *Hervorhebungen*\n- Links wie [REDAXO](https://redaxo.org)\n- dieselbe Ausgabe im Backend und auf der Website"]],
                $cta('dev'),
            ],
        ],

        [
            'slug' => 'eigenes-kit', 'title' => 'Eigenes Kit', 'menu' => true, 'parent' => 'fluid',
            'blocks' => [
                ['type' => 'hero', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'compact', 'eyebrow' => 'fluid',
                    'title' => 'Ein eigenes Kit bauen', 'text' => 'Was ein Kit ist, wann man eins braucht – und wie es Schritt für Schritt entsteht.']],
                ['type' => 'richtext', 'data' => ['variant' => 'standard', 'eyebrow' => '', 'title' => 'Was ist ein Kit?', 'intro' => '', 'meta' => '',
                    'measure' => 'normal', 'dropcap' => false, 'toc' => false, 'reveal' => 'off', 'scrollspy' => 'off',
                    'text' => '<p class="t-warn"><strong>In Entwicklung:</strong> REDAXO 6 entsteht im Branch 6.x von redaxo/core. Die Beispiele entsprechen dem Stand vom Dezember 2026 – Namen und Details können sich bis zur Veröffentlichung noch ändern.</p><p>Ein <strong>Kit</strong> bestimmt, wie die ganze Website aussieht: den Seitenrahmen mit Kopf, Menü und Fuß, das CSS, die Ausgabe jedes Blocks (Views) und die Möglichkeiten der Design-Leiste. Es legt auch fest, welche Darstellungen und Hintergründe ein Block anbietet.</p><p>Die <strong>Inhalte</strong> gehören zu keinem Kit. Ein Block „Handlungsaufruf“ bleibt ein Slice mit denselben Feldern – das Kit entscheidet nur, wie er aussieht. Darum lässt sich das Kit unter <em>Website → Kit</em> wechseln, ohne eine Seite anzufassen.</p><p>Jedes Kit <strong>erbt</strong> von einem anderen (Standard: <code>fluid</code>) und bringt nur mit, was es ändert. Alle Blöcke sind also immer da, und Updates von fluid kommen beim eigenen Kit mit an. Das mitgelieferte Kit „NativeCSS“ ist so gebaut: eigener Seitenrahmen und eigene Views für einige Blöcke, alles andere von <code>fluid</code>.</p>']],
                ['type' => 'features', 'tunes' => ['background' => 'muted'], 'data' => [
                    'variant' => 'icons', 'eyebrow' => 'Abwägen', 'title' => 'Braucht es ein Kit?', 'intro' => 'Drei Wege, die Website zu gestalten – vom einfachsten zum gründlichsten.', 'size' => 'm',
                    'items' => [
                        ['icon' => 'palette', 'title' => 'Design-Leiste', 'text' => 'Farben, Schriften, Formen, Kopf und Fuß – direkt auf der Seite, ohne Code. Reicht für die meisten Websites.', 'link_label' => '', 'link' => ''],
                        ['icon' => 'squares-four', 'title' => 'Eigener Block', 'text' => 'Ein neuer Inhaltstyp mit eigenen Feldern – im Projekt, ohne das Kit zu ändern.', 'link_label' => 'So geht es', 'link' => '/fluid-projekt'],
                        ['icon' => 'code', 'title' => 'Eigenes Kit', 'text' => 'Anderes Markup und CSS für die ganze Website, eigene Darstellungen und Hintergründe – vererbt von fluid.', 'link_label' => '', 'link' => ''],
                    ],
                ]],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => '1. Kit anlegen', 'intro' => 'Der Befehl legt das Kit im Projekt an. Mit --view kopiert er Views des Eltern-Kits zum Anpassen, mit --template den Seitenrahmen.', 'note' => '',
                    'items' => [
                        $c('kitCreate', 'Terminal', 'bash'),
                    ]]],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => '2. Die Kit-Klasse', 'intro' => 'Das Attribut #[AsFluidKit] meldet das Kit an – Schlüssel, Name und Eltern-Kit. Die Klasse selbst bleibt leer.', 'note' => '',
                    'items' => [
                        $c('kitClass', 'src/Kit/Nature/NatureKit.php', 'php'),
                    ]]],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => '3. Die Definition: nur, was anders ist', 'intro' => '$parent ist die Definition des Eltern-Kits. backgrounds und assets werden je Schlüssel ergänzt, css wird angehängt; blocks legt sich über die Blockklassen (Darstellungen kommen hinzu). Alles andere wird ersetzt.', 'note' => '',
                    'items' => [
                        $c('kitDef', 'src/Kit/Nature/kit.php', 'php'),
                    ]]],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => '4. Eigenes CSS', 'intro' => 'Geladen nach dem CSS von fluid. Die Variablen der Design-Leiste (--f-…) gelten weiter – darauf aufbauen statt Farben fest einzutragen.', 'note' => '',
                    'items' => [
                        $c('kitCss', 'src/Kit/Nature/assets/css/kit.css', 'css'),
                    ]]],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => '5. Eine View ersetzen', 'intro' => 'Eine Datei views/{typ}.php ersetzt die Ausgabe dieses Blocks. $b ist der Block, $d seine Daten – wie beim eigenen Block.', 'note' => '',
                    'items' => [
                        $c('kitView', 'src/Kit/Nature/views/cta.php', 'php'),
                    ]]],
                ['type' => 'media_text', 'data' => ['variant' => 'left', 'eyebrow' => 'Ergebnis', 'title' => 'Der Handlungsaufruf im Kit „Nature“',
                    'text' => '<p>Hintergrund „Sand“ und Darstellung „Mit Blatt“ stehen jetzt in der Seitenleiste zur Auswahl. Alle anderen Blöcke, die Design-Leiste und der Seitenrahmen kommen unverändert von fluid.</p>',
                    'list' => "Ausgewählt unter Website → Kit\nInhalte bleiben beim Wechsel\nDesign-Werte speichert jedes Kit für sich", 'image' => 'redaxo6-kit-nature.jpg', 'ratio' => '16:9', 'split' => 'media']],
                ['type' => 'richtext', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'standard', 'eyebrow' => '', 'title' => 'Was ein Kit ersetzen kann', 'intro' => '', 'meta' => '',
                    'measure' => 'normal', 'dropcap' => false, 'toc' => false, 'reveal' => 'off', 'scrollspy' => 'off',
                    'text' => '<ul><li><strong><code>views/{typ}.php</code></strong> – die Ausgabe eines Blocktyps</li><li><strong><code>template.view.php</code></strong> – der Seitenrahmen mit Kopf, Menü und Fuß</li><li><strong><code>assets/…</code></strong> – einzelne Dateien, z. B. <code>assets/css/b-cards.css</code> statt der von fluid</li><li><strong><code>functions.php</code></strong> – zusätzliche Hilfsfunktionen für Views</li><li><strong><code>kit.php</code></strong> – die Definition: Hintergründe, Design-Leiste, zusätzliche Darstellungen der Blöcke (ihre Felder stehen in den Blockklassen)</li></ul><p><strong>Design-Werte</strong> speichert jedes Kit für sich; solange ein neues Kit keine eigenen hat, übernimmt es die des Eltern-Kits. <strong>Assets</strong> veröffentlicht fluid bei <code>console migrate</code> – auf dem Server also den Kit-Ordner mit ausliefern und <code>migrate</code> ausführen. Ein Kit je Domain wählt der Extension Point <code>FLUID_KIT</code>.</p>']],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => 'Als Composer-Paket für mehrere Projekte', 'intro' => 'Ein Kit für mehrere Projekte ist ein AddOn: REDAXO sucht Klassen mit #[AsFluidKit] nur im Projekt und in aktiven AddOns. Die Dateien des Kits liegen neben der Kit-Klasse in src/.', 'note' => 'Nach composer require und console migrate steht das Kit in der Auswahl.',
                    'items' => [
                        $c('kitPackage', 'composer.json', 'json'),
                        $c('kitAddon', 'src/NatureAddon.php', 'php'),
                    ]]],
                $cta('kit'),
            ],
        ],

        // ------------------------------------------------------------------ Erweitern
        [
            'slug' => 'erweitern', 'title' => 'Erweitern', 'menu' => true, 'parent' => 'fluid',
            'blocks' => [
                ['type' => 'hero', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'compact', 'eyebrow' => 'fluid', 'title' => 'Erweitern wie im Core.', 'text' => 'Was fluid nicht selbst kann, docken andere an – mit Attributen, wie REDAXO 6 Module und Templates anmeldet.']],
                ['type' => 'features', 'data' => ['variant' => 'cards', 'eyebrow' => 'Schnittstellen', 'title' => 'Andocken statt einbauen.', 'intro' => 'fluid plus nutzt genau diese Schnittstellen – jedes andere AddOn kann es auch.', 'size' => 'm', 'items' => [['icon' => 'browsers', 'title' => '#[AsFluidDialog]', 'text' => 'Eigene Dialoge im Editor, z. B. die Bild- und Videobearbeitung.', 'link_label' => '', 'link' => ''], ['icon' => 'sidebar-simple', 'title' => '#[AsFluidPanel]', 'text' => 'Bereiche in den Seiteneinstellungen – aus den Meta-Schemas des Cores.', 'link_label' => '', 'link' => ''], ['icon' => 'terminal-window', 'title' => '#[AsFluidApi]', 'text' => 'Eigene Aktionen für die Programmierschnittstelle des Editors.', 'link_label' => '', 'link' => ''], ['icon' => 'list-checks', 'title' => '#[AsFluidSelfTest]', 'text' => 'Eigene Prüfungen im Selbsttest von fluid.', 'link_label' => '', 'link' => ''], ['icon' => 'palette', 'title' => '#[AsFluidKit]', 'text' => 'Ein Kit mit Elementen, Ansichten und Design – als Klasse oder eigenes Paket.', 'link_label' => 'Mehr', 'link' => '/eigenes-kit'], ['icon' => 'code', 'title' => 'Felder', 'text' => '#[Fieldset] des Cores für Abschnitte, #[Design] für den Reiter „Darstellung“, #[VisibleIf] für Felder nur bei Bedarf.', 'link_label' => '', 'link' => '']]]],
                ['type' => 'code', 'data' => ['eyebrow' => 'Beispiel', 'title' => 'Ein Bereich in den Seiteneinstellungen', 'intro' => '', 'note' => '', 'items' => [['file' => 'src/Meta/EventMeta.php', 'lang' => 'php', 'code' => '<?php

#[AsMetaSchema(MetaEntity::Article)]
#[AsFluidPanel(label: \'Veranstaltung\')]
final class EventMeta extends MetaSchema
{
    #[DatePicker(\'Datum\')]
    public ?DateTimeImmutable $date = null;

    #[Text(\'Ort\')]
    public string $place = \'\';
}']]]],
                ['type' => 'richtext', 'data' => ['variant' => 'standard', 'eyebrow' => '', 'title' => '', 'intro' => '', 'measure' => 'normal', 'text' => '<p>Ein Meta-Schema des Cores reicht – fluid zeigt es auf der Website in den Seiteneinstellungen, das Backend beim Artikel. Mehr in der Erweiterungs-API von fluid (docs/erweiterungs-api.md).</p>']],
                $cta('dev'),
            ],
        ],

        // ------------------------------------------------------------------ fluid plus
        [
            'slug' => 'plus', 'title' => 'plus', 'menu' => true,
            'blocks' => [
                ['type' => 'hero', 'tunes' => ['background' => 'fluid'], 'data' => ['variant' => 'type', 'eyebrow' => 'fluid plus', 'title' => 'Die ganze *Website.*', 'text' => 'fluid plus bringt alles, was eine komplette Website braucht: Kits mit Elementen, News, Formulare und Daten, Suche, Websites und Domains. Gebaut auf fluid – und auf eigenständigen AddOns, die jedes REDAXO-Projekt nutzen kann.', 'button_label' => 'Elemente ansehen', 'button_link' => '/elemente', 'button2_label' => 'GitHub', 'button2_link' => 'https://github.com/KLXM/fluid_plus', 'points' => 'composer require klxm/fluid_plus
MIT-Lizenz
Kit NativeCSS inklusive']],
                ['type' => 'features', 'data' => ['variant' => 'cards', 'eyebrow' => '#startpaket', 'title' => 'Was dazukommt.', 'intro' => '', 'size' => 'm', 'items' => [['icon' => 'squares-four', 'title' => 'Kits und Elemente', 'text' => '31 Elemente im Kit NativeCSS, vom Einstieg bis zur Preisliste – mit Storytelling beim Scrollen.', 'link_label' => 'Mehr', 'link' => '/elemente'], ['icon' => 'layout', 'title' => 'Abschnitte und Spalten', 'text' => 'Hintergründe, Spalten, Raster und Kacheln – direkt auf der Seite.', 'link_label' => 'Mehr', 'link' => '/abschnitte-spalten'], ['icon' => 'newspaper', 'title' => 'News', 'text' => 'Beiträge mit Datum, Autor und Schlagworten, sortiert nach Datum, mit RSS.', 'link_label' => 'Mehr', 'link' => '/neuigkeiten'], ['icon' => 'list-checks', 'title' => 'Formulare und Daten', 'text' => 'Formulare in Schritten, Listen, Detailseiten und Datensätze auf der Website – mit YForm.', 'link_label' => 'Mehr', 'link' => '/daten'], ['icon' => 'magnifying-glass', 'title' => 'Suche', 'text' => 'Website-Suche mit Tippfehler-Toleranz, ohne externe Dienste.', 'link_label' => 'Mehr', 'link' => '/suche'], ['icon' => 'palette', 'title' => 'Stil je Bereich', 'text' => 'Eigene Farben, Schriften und Logo für eine Seite oder einen Bereich – wie hier bei „plus“.', 'link_label' => 'Mehr', 'link' => '/news/neu-eigener-stil-je-bereich-news-als-datensaetze-und-mehr'], ['icon' => 'projector-screen', 'title' => 'Diagramme', 'text' => 'Balken, Linie, Torte – von Hand oder live aus Daten.', 'link_label' => 'Mehr', 'link' => '/diagramme'], ['icon' => 'film-slate', 'title' => 'Video', 'text' => 'Video-Element, Hintergrundvideo und Videobearbeitung im Medienpool.', 'link_label' => 'Mehr', 'link' => '/video'], ['icon' => 'map-pin', 'title' => 'Karten', 'text' => 'Vektorkarten in den Farben der Website, hell und dunkel – über den eigenen Server.', 'link_label' => 'Mehr', 'link' => '/karten'], ['icon' => 'text-t', 'title' => 'Schriften', 'text' => 'Fast 2.000 freie Schriften oder die eigene Hausschrift – vom eigenen Server, mit Live-Vorschau im Style-Editor.', 'link_label' => 'Mehr', 'link' => '/schriften'], ['icon' => 'signpost', 'title' => 'Adressen und SEO', 'text' => 'Domains, Sitemap und SEO-Felder mit yrewrite.', 'link_label' => 'Mehr', 'link' => '/adressen'], ['icon' => 'article', 'title' => 'Glossar', 'text' => 'Begriffe pflegen und auf der Website automatisch erklären.', 'link_label' => '', 'link' => ''], ['icon' => 'sparkle', 'title' => 'MCP-Werkzeuge', 'text' => 'KI-Assistenten lesen und pflegen Inhalte – mit denselben Rechten wie die Redaktion.', 'link_label' => '', 'link' => '']]]],
                ['type' => 'media_text', 'data' => ['variant' => 'right', 'eyebrow' => '#machmit', 'title' => 'Mach mit: Schreib ein Kit.', 'text' => '<p>fluid plus kommt mit einem Kit: <strong>NativeCSS</strong> mit 31 Elementen. Aber warum sollte es bei einem bleiben?</p><p>Beteilige dich und schreib weitere Kits: mit Tailwind, Bootstrap, UIkit oder deinem eigenen CSS, für Vereine, Praxen oder den Laden um die Ecke. Wie es geht, zeigt das Bulma-Kit Schritt für Schritt.</p>', 'list' => 'NativeCSS inklusive, 31 Elemente
Jedes CSS-Framework ist möglich
Kits sind eigene Composer-Pakete', 'button_label' => 'So entsteht ein Kit', 'button_link' => 'https://bulma.fluid.klxm.de/eigenes-kit/', 'button2_label' => 'Elemente ansehen', 'button2_link' => '/elemente', 'image' => 'fluid-nativecss.jpg', 'ratio' => '16:9', 'split' => 'even', 'valign' => 'center']],
                ['type' => 'features', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'cards', 'eyebrow' => 'Eigenständig', 'title' => 'Gebaut auf AddOns für alle.', 'intro' => 'fluid plus bedient sich dieser AddOns – sie kennen fluid nicht und laufen in jedem REDAXO-6-Projekt.', 'size' => 'm', 'items' => [['icon' => 'signpost', 'title' => 'routes', 'text' => 'Ergänzt yrewrite um GEO, Kurzlinks und mehr.', 'link_label' => 'GitHub', 'link' => 'https://github.com/KLXM/routes'], ['icon' => 'pencil-simple', 'title' => 'tiptap', 'text' => 'Der Text-Editor für Backend, YForm und Module.', 'link_label' => 'GitHub', 'link' => 'https://github.com/KLXM/tiptap'], ['icon' => 'image', 'title' => 'image_editor', 'text' => 'Bilder zuschneiden, drehen und ausrichten.', 'link_label' => 'GitHub', 'link' => 'https://github.com/KLXM/image_editor'], ['icon' => 'film-slate', 'title' => 'video_editor', 'text' => 'Videos kürzen, Vorschaubild und Untertitel.', 'link_label' => 'GitHub', 'link' => 'https://github.com/KLXM/video_editor'], ['icon' => 'article', 'title' => 'glossary', 'text' => 'Glossar als YForm-Tabelle mit Erklärungen auf der Website.', 'link_label' => 'GitHub', 'link' => 'https://github.com/KLXM/glossary'], ['icon' => 'list-bullets', 'title' => 'nav', 'text' => 'Die Navigation als Baum typisierter Einträge.', 'link_label' => 'GitHub', 'link' => 'https://github.com/KLXM/nav']]]],
                ['type' => 'richtext', 'data' => ['variant' => 'standard', 'eyebrow' => '', 'title' => '', 'intro' => '', 'measure' => 'normal', 'text' => '<h2>fluid oder fluid plus?</h2><p><strong>fluid</strong>, wenn Sie eigene Module und Templates haben und sie auf der Website pflegen wollen. <strong>fluid plus</strong>, wenn eine ganze Website aus einem Guss entstehen soll – mit Kits, Elementen und allem drumherum.</p><p>fluid plus ist das volle Paket: fluid, yrewrite, YForm, TipTap, Navigation, Alternativtexte, Glossar, Bild- und Video-Editor und routes kommen mit.</p>']],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => 'Installation', 'intro' => '', 'note' => '', 'items' => [['file' => 'Terminal', 'lang' => 'bash', 'code' => 'composer require klxm/fluid_plus
php bin/console migrate']]]],
                $cta('edit'),
            ],
        ],

        // ------------------------------------------------------------------ Elements (the kit's blocks in use)
        [
            'slug' => 'elemente', 'title' => 'Elemente', 'renamed_from' => ['Bausteine'], 'menu' => true, 'parent' => 'plus',
            'blocks' => [
                ['type' => 'hero', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'compact', 'eyebrow' => 'Kit fluid',
                    'title' => 'Elemente für jede Seite', 'text' => 'Jeder Abschnitt ist ein Element – ein REDAXO-Modul mit kleinen Extras von fluid, gespeichert als echter Slice. Eigene Elemente sind Modulklassen, gewöhnliche Module laufen mit.']],
                ['type' => 'logos', 'data' => ['variant' => 'marquee', 'eyebrow' => '', 'title' => 'Gebaut auf bewährter Technik', 'items' => [
                    ['name' => 'REDAXO', 'link' => '', 'image' => null], ['name' => 'PHP 8.5', 'link' => '', 'image' => null],
                    ['name' => 'Composer', 'link' => '', 'image' => null], ['name' => 'Symfony', 'link' => '', 'image' => null],
                    ['name' => 'Intervention Image', 'link' => '', 'image' => null], ['name' => 'Friends Of REDAXO', 'link' => '', 'image' => null],
                ]]],
                ['type' => 'bento', 'tunes' => ['reveal' => 'rise'], 'data' => ['eyebrow' => 'Auf einen Blick', 'title' => 'Was fluid mitbringt', 'intro' => '', 'items' => [
                    ['size' => 'big', 'tone' => 'dark', 'icon' => 'sparkle', 'image' => null, 'eyebrow' => 'Bearbeiten im Kontext', 'title' => 'Texte, Bilder und Design direkt auf der Seite ändern.', 'text' => 'Mit Live-Vorschau, Arbeitsversion und Veröffentlichen.', 'link' => '/bearbeiten'],
                    ['size' => 's', 'tone' => 'highlight', 'icon' => '', 'image' => null, 'eyebrow' => '18', 'title' => 'Design-Vorlagen', 'text' => 'Von der Kanzlei bis zum Startup.', 'link' => ''],
                    ['size' => 's', 'tone' => 'card', 'icon' => 'squares-four', 'image' => null, 'eyebrow' => '', 'title' => 'Layout mit Spalten', 'text' => 'Spalten-Blöcke sind echte Slices.', 'link' => ''],
                    ['size' => 'wide', 'tone' => 'accent', 'icon' => 'palette', 'image' => null, 'eyebrow' => '', 'title' => 'Style-Editor live auf der Seite', 'text' => 'Farben, Schriften, Formen – mit Kontrastprüfung.', 'link' => ''],
                    ['size' => 's', 'tone' => 'tint', 'icon' => 'pencil-simple', 'image' => null, 'eyebrow' => '', 'title' => 'Bilder bearbeiten', 'text' => 'Zuschneiden, Drehen, Entzerren – das Original bleibt.', 'link' => ''],
                    ['size' => 's', 'tone' => 'card', 'icon' => 'package', 'image' => null, 'eyebrow' => '', 'title' => 'Composer-Pakete', 'text' => 'fluid und image_editor als AddOns.', 'link' => ''],
                ]]],
                ['type' => 'tabs', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'top', 'eyebrow' => 'Für wen', 'title' => 'Ein System, drei Blickwinkel', 'intro' => '', 'items' => [
                    ['label' => 'Redaktion', 'text' => '<p>Sehen, was man ändert: Text direkt auf der Seite, alle Felder in der Seitenleiste, Bilder aus dem Medienpool, Links über die Linkmap. Änderungen landen im Entwurf – erst „Veröffentlichen“ bringt sie live.</p>', 'image' => 'fluid-bearbeiten-datensatz.jpg'],
                    ['label' => 'Entwicklung', 'text' => '<p>Ein Block ist eine kleine Klasse: Felder ins Kit, Ausgabe als View-Datei. Formular, Speichern und Bearbeiten auf der Website kommen von fluid. Daten liegen nativ in der Spalte data des Slices – keine eigenen Tabellen.</p>', 'image' => 'fluid-yform-maske.jpg'],
                    ['label' => 'Agentur', 'text' => '<p>Kits mit Design-System und Vorlagen: ein Projekt schnell auf das Erscheinungsbild der Kundschaft bringen – und die Redaktion pflegt danach selbst.</p>', 'image' => 'fluid-website.jpg'],
                ]]],
                ['type' => 'pricing', 'data' => ['variant' => 'cards', 'eyebrow' => 'Mitmachen', 'title' => 'Drei Wege zu fluid', 'intro' => 'Open Source unter MIT-Lizenz – Beispielwege, keine Preisliste.', 'items' => [
                    ['name' => 'Ausprobieren', 'badge' => '', 'price' => '0 €', 'period' => 'MIT-Lizenz', 'text' => 'Lokal mit REDAXO 6 installieren und die Demo durchklicken.', 'features' => "REDAXO 6\nfluid:demo legt alles an\nKeine Anmeldung nötig", 'highlight' => false, 'button_label' => 'Technik', 'button_link' => '/technik'],
                    ['name' => 'Mitmachen', 'badge' => 'Empfohlen', 'price' => '0 €', 'period' => 'Friends Of REDAXO', 'text' => 'Ideen, Fehlerberichte und Blöcke beisteuern.', 'features' => "Issues und Pull Requests\nEigene Kits und Blöcke\nÜbersetzungen", 'highlight' => true, 'button_label' => 'Was sich ändert', 'button_link' => '/was-sich-aendert'],
                    ['name' => 'Einsetzen', 'badge' => '', 'price' => '0 €', 'period' => 'sobald stabil', 'text' => 'In Projekten nutzen, wenn REDAXO 6 erscheint.', 'features' => "Composer-Paket\nArbeitsversion und Historie\nRechte wie gewohnt", 'highlight' => false, 'button_label' => 'Bearbeiten', 'button_link' => '/bearbeiten'],
                ], 'rows' => [], 'note' => '']],
                ['type' => 'slider', 'data' => ['variant' => 'fade', 'eyebrow' => 'Slider', 'title' => 'fluid in Bildern', 'intro' => 'Barrierearm nach dem Muster „Carousel“ von WAI-ARIA: Pfeile, Punkte, Tastatur und Wischen. Automatisch weiter nur mit Pause-Knopf – Halt bei Maus und Fokus, aus bei „Bewegung reduzieren“.',
                    'slides' => [
                        ['image' => 'fluid-website.jpg', 'eyebrow' => 'Bearbeiten', 'title' => 'Direkt auf der *Website*', 'text' => 'Texte und Bilder dort ändern, wo Besucher sie sehen.', 'button_label' => '', 'button_link' => '', 'position' => 'bottom-left', 'overlay' => 'dark'],
                        ['image' => 'fluid-design.jpg', 'eyebrow' => 'Design', 'title' => 'Farben und Schriften live', 'text' => 'Mit Kontrastprüfung und Vorlagen.', 'button_label' => '', 'button_link' => '', 'position' => 'bottom-left', 'overlay' => 'box'],
                        ['image' => 'fluid-blog.jpg', 'eyebrow' => 'Blog', 'title' => 'Beiträge wie Seiten', 'text' => '', 'button_label' => '', 'button_link' => '', 'position' => 'bottom-left', 'overlay' => 'dark'],
                        ['image' => 'fluid-bearbeiten-datensatz.jpg', 'eyebrow' => 'YForm', 'title' => 'Datensätze im Kontext', 'text' => '', 'button_label' => '', 'button_link' => '', 'position' => 'bottom-left', 'overlay' => 'dark'],
                    ],
                    'height' => '16:9', 'loop' => true, 'arrows' => true, 'dots' => true, 'autoplay' => true, 'interval' => '6']],
                ['type' => 'gallery', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'grid', 'eyebrow' => 'Bildergalerie', 'title' => 'Das Backend von REDAXO 6', 'intro' => 'Raster, Mosaik oder bündige Zeilen. Ein Klick öffnet das Bild groß – mit Tastatur, Wischen und Esc.',
                    'images' => [
                        ['image' => 'redaxo6-backend-struktur.jpg', 'caption' => 'Struktur'],
                        ['image' => 'redaxo6-backend-inhalte.jpg', 'caption' => 'Inhalte'],
                        ['image' => 'redaxo6-backend-medienpool.jpg', 'caption' => 'Medienpool'],
                        ['image' => 'redaxo6-backend-linkmap.jpg', 'caption' => 'Linkmap'],
                        ['image' => 'redaxo6-backend-block-hell.jpg', 'caption' => 'Block, hell'],
                        ['image' => 'redaxo6-backend-block-dunkel.jpg', 'caption' => 'Block, dunkel'],
                    ],
                    'columns' => '3', 'ratio' => '16:9', 'captions' => true, 'lightbox' => true]],
                // reveal effect (section): works in the kit „NativeCSS“, the kit fluid has no such option
                ['type' => 'compare', 'tunes' => ['reveal' => 'curtain'], 'data' => ['eyebrow' => 'Vorher/Nachher', 'title' => 'Ein Regler, zwei Bilder',
                    'intro' => 'Den Griff ziehen – oder mit Tab hinspringen und die Pfeiltasten nutzen. Im Kit NativeCSS öffnet sich der Abschnitt beim Hereinscrollen wie ein Vorhang (Abschnitt → Einblend-Effekt).',
                    'before' => 'pexels-wohnzimmer-vorher.jpg', 'after' => 'pexels-wohnzimmer-nachher.jpg', 'label_before' => 'Vorher', 'label_after' => 'Nachher', 'ratio' => '3:2',
                    'caption' => 'Foto: Curtis Adams, Pexels (Pexels-Lizenz). „Vorher“ ist dasselbe Foto, für das Beispiel flau bearbeitet.']],
                // round 2: filter and „Hervorheben“ for cards, price list, timeline, testimonials, sortable table
                ['type' => 'cards', 'data' => ['variant' => 'image', 'eyebrow' => 'Karten', 'title' => 'Filtern und hervorheben', 'intro' => 'Kategorie je Karte, „Filter nach Kategorie“ am Block – und eine Karte hervorgehoben.',
                    'size' => 'm', 'ratio' => '16:9', 'filter' => true, 'more_label' => '', 'more_link' => '', 'items' => [
                        ['image' => 'redaxo6-backend-struktur.jpg', 'eyebrow' => '', 'title' => 'Struktur', 'text' => 'Seiten und Kategorien im Baum.', 'link_label' => '', 'link' => '', 'category' => 'Backend', 'featured' => false, 'badge' => ''],
                        ['image' => 'fluid-website.jpg', 'eyebrow' => '', 'title' => 'Bearbeiten auf der Website', 'text' => 'Texte dort ändern, wo sie stehen.', 'link_label' => '', 'link' => '', 'category' => 'Website', 'featured' => true, 'badge' => 'Neu'],
                        ['image' => 'redaxo6-backend-medienpool.jpg', 'eyebrow' => '', 'title' => 'Medienpool', 'text' => 'Bilder, Videos, Dokumente.', 'link_label' => '', 'link' => '', 'category' => 'Backend', 'featured' => false, 'badge' => ''],
                        ['image' => 'fluid-design.jpg', 'eyebrow' => '', 'title' => 'Design-Leiste', 'text' => 'Farben und Schriften live.', 'link_label' => '', 'link' => '', 'category' => 'Website', 'featured' => false, 'badge' => ''],
                    ]]],
                ['type' => 'pricing', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'list', 'eyebrow' => 'Preisliste', 'title' => 'Wie auf der Speisekarte', 'intro' => '', 'items' => [], 'rows' => [], 'note' => 'Beispielpreise.',
                    'entries' => [
                        ['name' => 'Espresso', 'price' => '2,40 €', 'text' => ''],
                        ['name' => 'Cappuccino', 'price' => '3,50 €', 'text' => 'Hafermilch +0,50 €'],
                        ['name' => 'Hausgemachte Limonade mit Minze und Zitrone', 'price' => '4,20 €', 'text' => ''],
                    ]]],
                ['type' => 'steps', 'data' => ['variant' => 'timeline', 'eyebrow' => 'Ablauf', 'title' => 'Zeitleiste', 'intro' => '', 'marker' => 'auto', 'colors' => 'auto', 'motion' => 'auto', 'items' => [
                    ['meta' => '2004', 'title' => 'REDAXO erscheint', 'text' => 'Open Source, seitdem gepflegt von der Community.', 'icon' => ''],
                    ['meta' => '2026', 'title' => 'REDAXO 6', 'text' => 'Module als Klassen, Composer, PHP 8.5.', 'icon' => ''],
                    ['meta' => 'Heute', 'title' => 'fluid', 'text' => 'Bearbeiten direkt auf der Website.', 'icon' => 'sparkle'],
                ]]],
                ['type' => 'quote', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'grid', 'eyebrow' => 'Stimmen', 'title' => 'Kundenstimmen', 'items' => [
                    ['text' => 'Wir ändern Texte in Minuten – genau dort, wo Besucher sie lesen.', 'name' => 'Erika Musterfrau', 'role' => 'Online-Redaktion', 'image' => null],
                    ['text' => 'Endlich sieht die Redaktion, was sie tut.', 'name' => 'Max Beispiel', 'role' => 'Agentur', 'image' => null],
                ]]],
                ['type' => 'datalist', 'data' => ['variant' => 'table', 'eyebrow' => 'Tabelle', 'title' => 'Sortierbar und scrollbar', 'intro' => 'Ein Klick auf einen Spaltenkopf sortiert. Ist die Tabelle breiter als der Platz, scrollt sie – mit Schatten an der Kante.',
                    'table' => 'rex_yf_termin', 'title_field' => 'rex_yf_termin.title', 'image_field' => '', 'text_field' => 'rex_yf_termin.place', 'meta_field' => 'rex_yf_termin.date',
                    'filter_field' => 'rex_yf_termin.online', 'filter_value' => '1', 'sort_field' => 'rex_yf_termin.date', 'sort_dir' => 'asc', 'limit' => 0, 'size' => 'm', 'detail' => false, 'empty_text' => '', 'table_sort' => true]],
                // display „Morphing beim Scrollen“ exists only in the kit NativeCSS – in the kit fluid the block appears like „Bild rechts“
                ['type' => 'media_text', 'data' => ['variant' => 'morph', 'eyebrow' => 'Text + Bild', 'title' => 'Morphing beim Scrollen',
                    'text' => '<p>Im Kit NativeCSS startet das Bild groß und rückt beim Scrollen zur Seite – der Text erscheint daneben. Wer „Bewegung reduzieren“ eingestellt hat, sieht Bild und Text gleich nebeneinander.</p>',
                    'list' => "Darstellung „Morphing beim Scrollen“ im Block „Text + Bild“\nNur CSS, ohne Skript", 'image' => 'pexels-wohnzimmer-nachher.jpg', 'ratio' => '3:2', 'split' => 'even',
                    'button_label' => '', 'button_link' => '', 'button2_label' => '', 'button2_link' => '']],
            ],
        ],

        [
            'slug' => 'abschnitte-spalten', 'title' => 'Abschnitte & Spalten', 'menu' => true, 'parent' => 'plus',
            'blocks' => [
                ['type' => 'hero', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'compact', 'eyebrow' => 'fluid',
                    'title' => 'Abschnitte, Spalten und *Raster*', 'text' => 'Eine Seite besteht aus Abschnitten. Ein Abschnitt kann Spalten enthalten, viele Blöcke ordnen sich selbst im Raster an. So sieht das aus – und so baut man es.']],
                ['type' => 'stats', 'tunes' => ['background' => 'dark'], 'data' => ['variant' => 'row', 'eyebrow' => 'Abschnitt · Dunkel', 'title' => 'Jeder Block ist ein Abschnitt', 'intro' => 'Hintergrund, Abstand oben und unten und eine Sprungmarke – unter „Abschnitt“ in jedem Block.',
                    'items' => [
                        ['value' => '6', 'label' => 'Hintergründe', 'text' => 'Standard, getönt, Akzent hell, Akzent, zweite Markenfarbe, dunkel'],
                        ['value' => '4', 'label' => 'Abstände', 'text' => 'kein, klein, normal, groß – oben und unten getrennt'],
                        ['value' => '#', 'label' => 'Sprungmarke', 'text' => 'für Links innerhalb der Seite'],
                    ]]],
                ['type' => 'quote', 'tunes' => ['background' => 'tint'], 'data' => ['variant' => 'single', 'eyebrow' => '', 'title' => '', 'items' => [
                    ['text' => 'Wechselnde Hintergründe geben der Seite Rhythmus – ohne dass die Redaktion etwas gestalten muss.', 'name' => 'Abschnitt · Akzent hell', 'role' => 'Hintergrund im Abschnitt des Blocks', 'image' => null],
                ]]],
                ['type' => 'layout', 'data' => ['preset' => '1-1', 'valign' => 'center', 'gap' => 'large', 'stack' => 'default', 'reverse' => false], 'children' => [
                    [1, ['type' => 'richtext', 'data' => ['variant' => 'standard', 'eyebrow' => 'Spalten · ½ + ½', 'title' => 'Zwei Spalten, mittig ausgerichtet', 'intro' => '', 'meta' => '',
                        'measure' => 'normal', 'dropcap' => false, 'toc' => false, 'reveal' => 'off', 'scrollspy' => 'off',
                        'text' => '<p>Der Block „Layout (Spalten)“ teilt einen Abschnitt in zwei bis vier Spalten. In jede Spalte kommen gewöhnliche Blöcke – hier Text links, ein Diagramm rechts.</p><p>„Ausrichtung vertikal: Mitte“ setzt beide Spalten auf eine Höhe.</p>']]],
                    [2, ['type' => 'chart', 'data' => ['variant' => 'standard', 'eyebrow' => '', 'title' => '', 'intro' => '',
                        'chart_type' => 'donut', 'source' => '', 'labels' => "Text\nBild\nDiagramm",
                        'series' => [['name' => 'Anteil', 'values' => '50; 30; 20']],
                        'format' => 'percent', 'unit' => '', 'stacked' => false, 'height' => '240', 'table_view' => '', 'description' => 'Beispiel: Anteile von Text, Bild und Diagramm']]],
                ]],
                ['type' => 'layout', 'tunes' => ['background' => 'muted'], 'data' => ['preset' => '1-1-1', 'valign' => 'stretch', 'gap' => 'normal', 'stack' => 'default', 'reverse' => false], 'children' => [
                    [1, ['type' => 'richtext', 'tunes' => ['background' => 'dark'], 'data' => ['variant' => 'standard', 'eyebrow' => 'Spalte 1', 'title' => 'Drei gleiche Spalten', 'intro' => '', 'meta' => '',
                        'measure' => 'normal', 'dropcap' => false, 'toc' => false, 'reveal' => 'off', 'scrollspy' => 'off', 'text' => '<p>Raster ⅓ × 3, „Gestreckt“: alle Spalten gleich hoch.</p>']]],
                    [2, ['type' => 'richtext', 'tunes' => ['background' => 'tint'], 'data' => ['variant' => 'standard', 'eyebrow' => 'Spalte 2', 'title' => 'Hintergrund macht die Karte', 'intro' => '', 'meta' => '',
                        'measure' => 'normal', 'dropcap' => false, 'toc' => false, 'reveal' => 'off', 'scrollspy' => 'off', 'text' => '<p>Ein anderer Hintergrund als das Layout macht einen Block in der Spalte zur Karte.</p>']]],
                    [3, ['type' => 'richtext', 'tunes' => ['background' => 'accent'], 'data' => ['variant' => 'standard', 'eyebrow' => 'Spalte 3', 'title' => 'Akzent', 'intro' => '', 'meta' => '',
                        'measure' => 'normal', 'dropcap' => false, 'toc' => false, 'reveal' => 'off', 'scrollspy' => 'off', 'text' => '<p>Auch Akzentfarbe und Dunkel gehen – die Schrift passt sich an.</p>']]],
                ]],
                ['type' => 'layout', 'data' => ['preset' => '2-1', 'valign' => 'stretch', 'gap' => 'normal', 'stack' => 'default', 'reverse' => true], 'children' => [
                    [1, ['type' => 'richtext', 'data' => ['variant' => 'standard', 'eyebrow' => 'Spalten · ⅔ + ⅓', 'title' => 'Breit und schmal', 'intro' => '', 'meta' => '',
                        'measure' => 'normal', 'dropcap' => false, 'toc' => false, 'reveal' => 'off', 'scrollspy' => 'off',
                        'text' => '<p>Raster ⅔ + ⅓ für Haupttext und Randspalte. Die Breiten lassen sich im Bearbeiten-Modus am Griff zwischen den Spalten ziehen – sie rasten auf Zwölftel ein.</p><p>Hier ist „Reihenfolge mobil umkehren“ an: Auf dem Telefon steht die schmale Spalte zuerst.</p>']]],
                    [2, ['type' => 'quote', 'tunes' => ['background' => 'tint'], 'data' => ['variant' => 'single', 'eyebrow' => '', 'title' => '', 'items' => [
                        ['text' => 'Gestreckt: Die Randspalte ist so hoch wie der Text daneben.', 'name' => 'Randspalte', 'role' => 'Zitat in der Spalte', 'image' => null],
                    ]]]],
                ]],
                ['type' => 'layout', 'data' => ['preset' => '1-1-1-1', 'valign' => 'top', 'gap' => 'small', 'stack' => 'tablet', 'reverse' => false], 'children' => [
                    [1, ['type' => 'stats', 'data' => ['variant' => 'cards', 'eyebrow' => '', 'title' => '', 'intro' => '', 'items' => [['value' => '¼', 'label' => 'Spalte 1', 'text' => 'Raster ¼ × 4']]]]],
                    [2, ['type' => 'stats', 'data' => ['variant' => 'cards', 'eyebrow' => '', 'title' => '', 'intro' => '', 'items' => [['value' => '¼', 'label' => 'Spalte 2', 'text' => 'Abstand: klein']]]]],
                    [3, ['type' => 'stats', 'data' => ['variant' => 'cards', 'eyebrow' => '', 'title' => '', 'intro' => '', 'items' => [['value' => '¼', 'label' => 'Spalte 3', 'text' => 'Schon auf Tablets untereinander']]]]],
                    [4, ['type' => 'stats', 'data' => ['variant' => 'cards', 'eyebrow' => '', 'title' => '', 'intro' => '', 'items' => [['value' => '¼', 'label' => 'Spalte 4', 'text' => 'Jede Spalte ein eigener Block']]]]],
                ]],
                ['type' => 'bento', 'tunes' => ['background' => 'muted'], 'data' => ['eyebrow' => 'Raster (Grid)', 'title' => 'Bento: Kacheln in festem Raster', 'intro' => 'Der Block legt seine Kacheln selbst in ein Raster – groß, breit oder klein, mit eigenen Tönen.', 'items' => [
                    ['size' => 'big', 'tone' => 'dark', 'icon' => 'squares-four', 'image' => null, 'eyebrow' => 'Groß', 'title' => 'Zwei mal zwei Felder', 'text' => 'Für das Wichtigste.', 'link' => ''],
                    ['size' => 's', 'tone' => 'highlight', 'icon' => '', 'image' => null, 'eyebrow' => '1 × 1', 'title' => 'Klein', 'text' => 'Ein Feld.', 'link' => ''],
                    ['size' => 's', 'tone' => 'card', 'icon' => 'square-half', 'image' => null, 'eyebrow' => '', 'title' => 'Karte', 'text' => 'Mit Rahmen.', 'link' => ''],
                    ['size' => 'wide', 'tone' => 'accent', 'icon' => 'arrow-right', 'image' => null, 'eyebrow' => '', 'title' => 'Breit', 'text' => 'Zwei Felder nebeneinander.', 'link' => ''],
                ]]],
                ['type' => 'features', 'data' => [
                    'variant' => 'icons', 'eyebrow' => 'Flexibles Raster', 'title' => 'Kacheln, die sich der Breite anpassen', 'intro' => 'Ohne feste Spaltenzahl: Jede Kachel hat eine Mindestbreite, das Raster füllt die Zeile selbst – auf dem Telefon eine, auf dem großen Bildschirm vier.',
                    'size' => 's',
                    'items' => [
                        ['icon' => 'ruler', 'title' => 'Mindestbreite', 'text' => 'Schmal, mittel oder breit – „Größe“ im Block.', 'link_label' => '', 'link' => ''],
                        ['icon' => 'device-mobile', 'title' => 'Ohne Breakpoints', 'text' => 'Container Queries statt fester Stufen.', 'link_label' => '', 'link' => ''],
                        ['icon' => 'browsers', 'title' => 'Zeilen füllen sich', 'text' => 'Kacheln rücken nach, nichts bleibt halb leer stehen.', 'link_label' => '', 'link' => ''],
                        ['icon' => 'squares-four', 'title' => 'Auch in Spalten', 'text' => 'In einer Spalte rechnet das Raster mit ihrer Breite.', 'link_label' => '', 'link' => ''],
                    ],
                ]],
                ['type' => 'gallery', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'grid', 'eyebrow' => 'Im Backend', 'title' => 'Spalten auch in der Slice-Liste', 'intro' => 'Wer im Backend arbeitet, sieht den Aufbau wie auf der Website: Die Blöcke eines Layouts stehen nebeneinander in ihren Spalten – und bleiben echte Slices mit allen Knöpfen des Cores.',
                    'images' => [
                        ['image' => 'fluid-backend-raster.jpg', 'caption' => 'Spalten: das Layout als Raster, je Spalte „+ Block in Spalte“'],
                        ['image' => 'fluid-backend-baum.jpg', 'caption' => 'Baum: Rasterskizze, darunter die Spalten-Blöcke am Ast'],
                        ['image' => 'fluid-backend-menue.jpg', 'caption' => 'Schwebende Leiste mit ⋯: Kopieren, Ausschneiden, Einfügen – auch auf anderen Seiten'],
                        ['image' => 'fluid-backend-overlay.jpg', 'caption' => 'Bearbeiten im Overlay – das Raster bleibt stehen'],
                    ],
                    'columns' => '2', 'ratio' => '16:9', 'captions' => true, 'lightbox' => true]],
                ['type' => 'richtext', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'standard', 'eyebrow' => '', 'title' => 'Was das Backend dazu kann', 'intro' => '', 'meta' => '',
                    'measure' => 'normal', 'dropcap' => false, 'toc' => false, 'reveal' => 'off', 'scrollspy' => 'off',
                    'text' => '<ul><li><strong>Spalten oder Baum:</strong> Ein Umschalter je Layout wechselt zwischen Raster und eingerückter Liste – im Browser gemerkt.</li><li><strong>Schwebende Leiste:</strong> Titel, Bearbeiten, ↑ ↓ und ⋯ erscheinen bei Zeiger oder Tastaturfokus, wie die Blockleiste auf der Website.</li><li><strong>Zwischenablage:</strong> Verdoppeln, Kopieren, Ausschneiden und Einfügen für alle Blöcke und Module – dieselbe Zwischenablage wie auf der Website, auch seitenübergreifend. Ausschneiden entfernt das Original erst nach dem Einfügen.</li><li><strong>In Spalten einfügen:</strong> „+ Block in Spalte n“ wählt die Spalte im Formular vor; Einfügen hinter einem Spalten-Block landet in derselben Spalte.</li><li><strong>Übersicht:</strong> Vorschauen sind in der Höhe begrenzt und in sich scrollbar; ein Layout offline zeigt, dass seine Blöcke auf der Website ebenfalls fehlen.</li><li><strong>Ohne Eingriff in den Core:</strong> Fragment, Extension Points und eine API-Funktion – hell und dunkel, ohne Inline-Styles.</li></ul>']],
                ['type' => 'richtext', 'data' => ['variant' => 'standard', 'eyebrow' => '', 'title' => 'So baut man es', 'intro' => '', 'meta' => '',
                    'measure' => 'normal', 'dropcap' => false, 'toc' => false, 'reveal' => 'off', 'scrollspy' => 'off',
                    'text' => '<ul><li><strong>Abschnitt:</strong> In jedem Block unter „Abschnitt“ – Hintergrund, Abstand oben und unten, Sprungmarke.</li><li><strong>Spalten:</strong> Block „Layout (Spalten)“ einfügen, Raster wählen (½ + ½, ⅔ + ⅓, ⅓ + ⅔, ⅓ × 3, ¼ × 4, ¼ + ¾, ¾ + ¼), dann „+ Block in diese Spalte“. Breiten am Griff ziehen.</li><li><strong>Verhalten:</strong> Ausrichtung oben, Mitte, unten oder gestreckt; Abstand zwischen den Spalten; auf schmalen Bildschirmen untereinander – auf Wunsch schon auf Tablets und mit umgekehrter Reihenfolge.</li><li><strong>Raster in Blöcken:</strong> Bento, Kacheln, Karten und Kennzahlen ordnen ihre Einträge selbst an – ohne Layout-Block.</li><li><strong>Im Backend:</strong> Das Layout zeigt seine Blöcke nebeneinander in den Spalten oder als Baum; Kopieren, Ausschneiden und Einfügen gehen auch dort.</li></ul><p class="t-tip"><strong>Geplant:</strong> freie Container für Grid (benannte Bereiche), Flex-Reihen und Abschnitte mit mehreren Blöcken – nach demselben Prinzip wie die Spalten: echte Blöcke in Bereichen eines Containers.</p>']],
                $cta('design'),
            ],
        ],

        [
            'slug' => 'diagramme', 'title' => 'Diagramme', 'menu' => true, 'parent' => 'plus',
            'blocks' => [
                ['type' => 'hero', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'compact', 'eyebrow' => 'fluid',
                    'title' => 'Diagramme mit *austauschbarer Engine*', 'text' => 'Balken, Linie, Fläche, Torte und Ring – beschrieben in einem schlichten Format, gezeichnet von einer Engine, die das Projekt wählt. Standard ist Apache ECharts, selbst gehostet.']],
                ['type' => 'chart', 'data' => ['variant' => 'standard', 'eyebrow' => 'Werte von Hand', 'title' => 'Anfragen je Monat', 'intro' => 'Zwei Reihen, Beschriftungen je Zeile, Werte mit Semikolon getrennt.',
                    'chart_type' => 'bar', 'source' => '', 'labels' => "Jan\nFeb\nMär\nApr\nMai\nJun",
                    'series' => [['name' => 'Website', 'values' => '42; 51; 47; 63; 78; 71'], ['name' => 'Telefon', 'values' => '18; 22; 19; 17; 21; 16']],
                    'format' => 'number', 'unit' => '', 'stacked' => false, 'height' => '320', 'table_view' => '', 'description' => 'Anfragen je Monat über Website und Telefon, höchster Wert im Mai']],
                ['type' => 'chart', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'split', 'eyebrow' => 'Live aus der Datenbank', 'title' => 'Was auf dieser Website steht', 'intro' => 'Eine Datenquelle des Kits zählt die Blöcke dieser Website – bei jedem Aufruf frisch. Eigene Quellen meldet ein AddOn oder das Projekt mit #[AsFluidChartSource] an.',
                    'chart_type' => 'hbar', 'source' => 'fluid.blocks', 'labels' => '', 'series' => [],
                    'format' => 'number', 'unit' => '', 'stacked' => false, 'height' => '320', 'table_view' => '', 'description' => '']],
                ['type' => 'layout', 'data' => ['preset' => '1-1', 'valign' => 'top', 'gap' => 'normal', 'stack' => 'default', 'reverse' => false], 'children' => [
                    [1, ['type' => 'chart', 'data' => ['variant' => 'standard', 'eyebrow' => '', 'title' => 'Besuche gestapelt', 'intro' => '',
                        'chart_type' => 'area', 'source' => '', 'labels' => "Mo\nDi\nMi\nDo\nFr\nSa\nSo",
                        'series' => [['name' => 'Neu', 'values' => '120; 132; 101; 134; 90; 230; 210'], ['name' => 'Wiederkehrend', 'values' => '220; 182; 191; 234; 290; 330; 310']],
                        'format' => 'number', 'unit' => '', 'stacked' => true, 'height' => '240', 'table_view' => '', 'description' => 'Neue und wiederkehrende Besuche je Wochentag']]],
                    [2, ['type' => 'chart', 'data' => ['variant' => 'standard', 'eyebrow' => '', 'title' => 'Anteil der Geräte', 'intro' => '',
                        'chart_type' => 'donut', 'source' => '', 'labels' => "Smartphone\nDesktop\nTablet",
                        'series' => [['name' => 'Anteil', 'values' => '58; 36; 6']],
                        'format' => 'percent', 'unit' => '', 'stacked' => false, 'height' => '240', 'table_view' => '', 'description' => 'Smartphone 58 %, Desktop 36 %, Tablet 6 %']]],
                ]],
                ['type' => 'richtext', 'data' => ['variant' => 'standard', 'eyebrow' => '', 'title' => 'So arbeiten die Diagramme', 'intro' => '', 'meta' => '',
                    'measure' => 'normal', 'dropcap' => false, 'toc' => false, 'reveal' => 'off', 'scrollspy' => 'off',
                    'text' => '<h3>Eigenes Format statt Bibliothek</h3><p>Blöcke und AddOns beschreiben ein Diagramm mit <code>type</code>, <code>labels</code> und <code>series</code> – nie im Format einer Bibliothek. Wer die Engine tauscht, ändert keinen Aufrufer.</p><h3>Erst laden, wenn es sichtbar wird</h3><p>Der Lader (<code>charts.mjs</code>, wenige KB) holt die Engine erst, wenn ein Diagramm in Sichtweite kommt. Seiten ohne Diagramm laden nichts.</p><h3>Barrierearm</h3><p>Jedes Diagramm hat einen Satz für Screenreader und die Werte als Tabelle („Als Tabelle anzeigen“). Ohne JavaScript bleibt die Tabelle stehen.</p><h3>Farben aus dem Kit</h3><p>Reihenfarben kommen aus CSS-Variablen (<code>--chart-1</code> … <code>--chart-8</code>), Text und Linien aus der Umgebung – hell wie dunkel, auch in dunklen Abschnitten.</p><h3>Bearbeiten auf der Website</h3><p>Der Block „Diagramm“ hat gewöhnliche Felder des Cores: Beschriftungen, Reihen als Collection, Art, Zahlenformat. Werte ändern sich in der Seitenleiste und erscheinen sofort.</p>']],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => 'Ein Diagramm ausgeben', 'intro' => 'Aus jedem Template, Modul oder AddOn – gleiche Ausgabe wie der Block.', 'note' => 'Torte und Ring zeigen eine Reihe; Stapeln gilt für Balken und Fläche.',
                    'items' => [
                        $c('chartRender', 'PHP', 'php'),
                    ]]],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => 'Eine Datenquelle anmelden', 'intro' => 'Eine statische Methode mit #[AsFluidChartSource] erscheint im Block unter „Daten“. Diese Quelle liefert das Diagramm oben.', 'note' => '',
                    'items' => [
                        $c('chartSource', 'kits/fluid/src/ChartSources.php', 'php'),
                    ]]],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => 'Die Engine tauschen', 'intro' => 'Eine Klasse mit #[AsFluidChartEngine] nennt das ES-Modul, die Konfiguration wählt es – wie die Policies von REDAXO 6.', 'note' => 'Vorlage für eine eigene Engine: resources/js/charts-echarts.mjs in fluid.',
                    'items' => [
                        $c('chartEngine', 'src/Chart/ApexEngine.php', 'php'),
                        $c('chartJs', 'charts-apex.mjs', 'javascript'),
                    ]]],
                $cta('plus'),
            ],
        ],

        // ------------------------------------------------------------------ Video (Video-Block, Hintergrundvideo, AddOn video_editor)
        [
            'slug' => 'video', 'title' => 'Video', 'menu' => true, 'parent' => 'plus',
            'blocks' => [
                // kitten from Pixabay – not part of the kit: fluid:demo --media-dir=… (without the file an intro without video)
                is_file(Path::media('kaetzchen.mp4'))
                    ? ['type' => 'hero', 'data' => ['variant' => 'fullbleed', 'eyebrow' => 'fluid · Video',
                        'title' => 'Videos, die *mitspielen*', 'text' => 'Hintergrundvideo, Player mit Untertiteln und Transkript, Fassungen für jeden Bildschirm – und ein Video-Editor im Medienpool, der schneidet, optimiert und Untertitel schreibt.',
                        'button_label' => 'Zum Video-Editor', 'button_link' => '#video-editor', 'button2_label' => '', 'button2_link' => '',
                        'points' => '', 'image' => null, 'video' => 'kaetzchen.mp4', 'overlay' => 'gradient']]
                    : ['type' => 'hero', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'compact', 'eyebrow' => 'fluid · Video',
                        'title' => 'Videos, die *mitspielen*', 'text' => 'Hintergrundvideo, Player mit Untertiteln und Transkript, Fassungen für jeden Bildschirm – und ein Video-Editor im Medienpool.']],
                ...(is_file(Path::media('kaetzchen.mp4')) ? [
                    ['type' => 'video', 'data' => ['variant' => 'text', 'eyebrow' => 'Block „Video & Audio“', 'title' => 'Ein Kätzchen, zwölf Sekunden',
                        'intro' => '', 'video_url' => '', 'video_file' => 'kaetzchen.mp4', 'poster' => null, 'tracks' => [],
                        'cc_on' => true, 'transcript' => true, 'ratio' => '16-9',
                        'caption' => 'Video: Kätzchen beim Spielen, Pixabay (Inhaltslizenz). Untertitel als Beispiel.',
                        'text' => '<p>Im Block ist nur die Datei gewählt. Den Rest bringt der Video-Editor mit:</p><ul><li><strong>Poster</strong> – im Medienpool auf das Bild genau gewählt</li><li><strong>Untertitel</strong> Deutsch und Englisch – die Sprache der Seite ist vorausgewählt</li><li><strong>Text zum Video</strong> darunter, aus den Untertiteln – für Suche und Barrierefreiheit</li><li><strong>Fassungen</strong> in 480p, 720p und 1080p sowie WebM – das Telefon lädt die kleine Datei, der große Bildschirm die scharfe</li></ul><p>Fehlt der Video-Editor, spielt der Block einfach das Original ab – mit Poster und Untertiteln, die im Block gewählt sind.</p>']],
                ] : []),
                ['type' => 'features', 'tunes' => ['background' => 'muted'], 'data' => [
                    'variant' => 'icons', 'eyebrow' => 'Ohne Zusatz', 'title' => 'Was fluid mit Videos kann', 'intro' => 'Diese Blöcke gehören zu fluid – der Video-Editor ist eine Ergänzung, keine Voraussetzung.', 'size' => 'm',
                    'items' => [
                        ['icon' => 'youtube-logo', 'title' => 'YouTube und Vimeo', 'text' => 'Mit Zwei-Klick-Lösung: Der Player lädt erst nach Zustimmung, vorher nur ein Vorschaubild.', 'link_label' => '', 'link' => ''],
                        ['icon' => 'film-slate', 'title' => 'Eigene Dateien', 'text' => 'MP4 oder WebM aus dem Medienpool – ohne Fremddienst, mit Poster und Seitenverhältnis.', 'link_label' => '', 'link' => ''],
                        ['icon' => 'list-bullets', 'title' => 'Untertitel und Kapitel', 'text' => 'WebVTT-Spuren je Sprache; auf Wunsch gleich eingeschaltet.', 'link_label' => '', 'link' => ''],
                        ['icon' => 'article', 'title' => 'Text zum Video', 'text' => 'Das Transkript aus den Untertiteln – aufklappbar unter dem Player.', 'link_label' => '', 'link' => ''],
                        ['icon' => 'projector-screen', 'title' => 'Kino', 'text' => 'Variante „Kino“: randlos auf dunklem Grund, Titel darüber – wie der Trailer auf der Startseite.', 'link_label' => '', 'link' => ''],
                        ['icon' => 'play-circle', 'title' => 'Hintergrundvideo', 'text' => 'Im Einstieg „Vollflächig“: stumm und in Schleife, mit Pause-Knopf; bei „Bewegung reduzieren“ bleibt das Standbild.', 'link_label' => '', 'link' => ''],
                    ],
                ]],
                ['type' => 'video', 'tunes' => ['reveal' => 'fade'], 'data' => ['variant' => 'wide', 'eyebrow' => 'Block „Video & Audio“', 'title' => 'Eigenes Video mit Kapiteln und Untertiteln',
                    'intro' => 'Datei, Untertitel und Kapitel aus dem Medienpool. Im Player Video.js: Kapitel, Untertitel im Menü, Tastatur und Vollbild.',
                    'video_url' => '', 'video_file' => 'ncss-film.mp4', 'poster' => 'ncss-film-poster.jpg',
                    'tracks' => [
                        ['file' => 'ncss-film.de.vtt', 'lang' => 'de', 'kind' => 'subtitles', 'label' => ''],
                        ['file' => 'ncss-film.en.vtt', 'lang' => 'en', 'kind' => 'subtitles', 'label' => ''],
                        ['file' => 'ncss-film-kapitel.de.vtt', 'lang' => 'de', 'kind' => 'chapters', 'label' => ''],
                    ],
                    'cc_on' => false, 'transcript' => true, 'ratio' => '16-9',
                    'caption' => 'Kurzfilm „Vier Stimmungen“ aus der Demo von NativeCSS (MIT).', 'text' => '']],
                ['type' => 'video', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'audio', 'eyebrow' => 'Audio', 'title' => 'Podcast, Interview, Musik',
                    'intro' => 'Zwei Audiodateien untereinander, die erste mit Kapiteln.', 'poster' => 'ncss-gezeiten-cover.svg',
                    'audio' => [
                        ['file' => 'ncss-gezeiten.m4a', 'title' => 'Gezeiten', 'artist' => 'NativeCSS Ensemble', 'chapters' => 'ncss-gezeiten-kapitel.de.vtt'],
                        ['file' => 'ncss-morgenrot.m4a', 'title' => 'Morgenrot', 'artist' => 'NativeCSS Ensemble', 'chapters' => null],
                    ],
                    'audio_transcript' => '<p>Instrumentalstücke ohne Sprache. „Gezeiten“: ruhige, wiegende Klangflächen in vier Teilen – Ebbe, Strömung, Flut, Stille. „Morgenrot“: langsam heller werdende Akkorde.</p>',
                    'caption' => 'Musik aus der Demo von NativeCSS (MIT).']],
                ['type' => 'video', 'data' => ['variant' => 'morph', 'eyebrow' => 'Video & Audio', 'title' => 'Video mit Morphing',
                    'intro' => '', 'video_url' => '', 'video_file' => 'ncss-film.mp4', 'poster' => 'ncss-film-poster.jpg', 'tracks' => [], 'cc_on' => false, 'transcript' => false, 'ratio' => '16-9',
                    'text' => '<p>Im Kit NativeCSS läuft das Video stumm in Schleife – mit Schalter zum Anhalten – und rückt beim Scrollen zur Seite. Bei „Bewegung reduzieren“ bleibt das Standbild neben dem Text.</p>',
                    'caption' => '']],
                ['type' => 'richtext', 'tunes' => ['anchor' => 'video-editor'], 'data' => ['variant' => 'standard', 'eyebrow' => 'AddOn video_editor', 'title' => 'Bearbeiten im Medienpool', 'intro' => '', 'meta' => '',
                    'measure' => 'normal', 'dropcap' => false, 'toc' => false, 'reveal' => 'off', 'scrollspy' => 'off',
                    'text' => '<p>Der <strong>Video-Editor</strong> (KLXM/video_editor) ist ein eigenes AddOn für REDAXO 6 – das Gegenstück zum Bild-Editor. Er hängt sich in die Detailansicht jedes Videos im Medienpool und arbeitet mit ffmpeg, als Aufträge im Hintergrund.</p><p>fluid braucht ihn nicht. Ist er installiert, nutzt fluid seine Poster, Fassungen und Untertitel – und im Medienfeld der Seitenleiste erscheint bei Videos „Video bearbeiten“.</p>']],
                ['type' => 'media_text', 'data' => ['variant' => 'right', 'eyebrow' => 'Analyse', 'title' => 'Auf einen Blick: taugt das Video fürs Web?',
                    'text' => '<p>Neben den Feldern des Mediums zeigt das Panel eine Vorschau, die wichtigsten Angaben und eine Note von 0 bis 100. Abzüge gibt es für Codecs, die Browser nicht abspielen, zu große Auflösung oder Datenrate und Videos, die erst nach dem vollständigen Laden starten – jeweils mit passender Vorlage zum Beheben.</p>',
                    'list' => "Vorschau mit Springen (auch ohne Range-Support des Servers)\nAuflösung, Codec, Datenrate, Dauer\nEmpfehlungen mit einem Klick",
                    'image' => 'fluid-video-panel.jpg', 'ratio' => '3:4', 'split' => 'media']],
                ['type' => 'media_text', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'left', 'eyebrow' => 'Optimieren', 'title' => 'Mehrere Fassungen in einem Schritt',
                    'text' => '<p>Web 1080p, 720p und 480p, WebM, Archiv, „Sofort abspielbar“, Ton entfernen, Lautstärke angleichen: ankreuzen, starten. Jede Vorlage wird ein eigener Auftrag, die Aufträge laufen nacheinander.</p><p>Das Ergebnis ist eine <strong>neue, verknüpfte Fassung</strong> – das Original bleibt. Nur wer das Recht dazu hat, darf stattdessen das Original ersetzen, und nur mit einer Vorlage.</p>',
                    'list' => "Nie größer als das Original\nNeue Fassung oder Original ersetzen (eigenes Recht)\nWebsite wählt die Fassung je Bildschirmbreite",
                    'image' => 'fluid-video-optimieren.jpg', 'ratio' => '3:4', 'split' => 'media']],
                ['type' => 'media_text', 'data' => ['variant' => 'right', 'eyebrow' => 'Schneiden', 'title' => 'Zeitleiste mit Vorschaubildern',
                    'text' => '<p>Abspielkopf setzen, teilen (S), Abschnitt anklicken und entfernen – oder an den Rändern ziehen. „Ergebnis abspielen“ überspringt die entfernten Teile.</p><p><strong>Genau</strong> schneidet bildgenau und kodiert neu. <strong>Schnell</strong> kopiert ohne Qualitätsverlust, kann aber nur an Schlüsselbildern beginnen – der Editor zeigt sie und markiert gelb, was dadurch mitkommt.</p>',
                    'list' => "Tastatur: Leertaste, ← →, S, I/O, Entf, ⌘Z\nUntertitel werden mitgeschnitten\nErgebnis als neue Fassung",
                    'image' => 'fluid-video-schneiden.jpg', 'ratio' => '3:2', 'split' => 'media']],
                ['type' => 'media_text', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'left', 'eyebrow' => 'Untertitel', 'title' => 'Untertitel schreiben – mit Live-Vorschau',
                    'text' => '<p>Untertitel, Untertitel für Gehörlose (mit Geräuschen) und Kapitel, je Sprache beliebig viele Spuren. Jede Änderung erscheint sofort im Video.</p><p>VTT- und SRT-Dateien lassen sich laden, auch in UTF-16 oder Windows-1252. Gespeichert wird gesäubertes WebVTT im Medienpool – ohne HTML, ohne Stilblöcke.</p>',
                    'list' => "Eintrag am Abspielkopf (N)\nAnfang und Ende per Knopf setzen\nAlles um ein paar Sekunden verschieben",
                    'image' => 'fluid-video-untertitel.jpg', 'ratio' => '3:2', 'split' => 'media']],
                ['type' => 'gallery', 'data' => ['variant' => 'grid', 'eyebrow' => 'Und außerdem', 'title' => 'Poster, schneller Schnitt, Warteschlange', 'intro' => '',
                    'images' => [
                        ['image' => 'fluid-video-poster.jpg', 'caption' => 'Poster wählen: mit ±1 Bild auf die Stelle genau – ein neues ersetzt das alte überall'],
                        ['image' => 'fluid-video-schnell.jpg', 'caption' => 'Schneller Schnitt: Schlüsselbilder auf der Zeitleiste, gelb was mitkommt'],
                        ['image' => 'fluid-video-warteschlange.jpg', 'caption' => 'Medienliste: offene Aufträge oben und am Video, live aktualisiert'],
                    ],
                    'columns' => '3', 'ratio' => '3:2', 'captions' => true, 'lightbox' => true]],
                ['type' => 'features', 'tunes' => ['background' => 'muted'], 'data' => [
                    'variant' => 'icons', 'eyebrow' => 'Rechte und Betrieb', 'title' => 'Wer darf was – und wie läuft das?', 'intro' => '', 'size' => 'm',
                    'items' => [
                        ['icon' => 'eye', 'title' => 'Ansehen', 'text' => 'Vorschau, Analyse, Aufträge und Fassungen – für alle mit Zugriff auf die Medienkategorie.', 'link_label' => '', 'link' => ''],
                        ['icon' => 'pencil-simple', 'title' => 'Bearbeiten', 'text' => 'Mit dem Recht video_editor[]: optimieren, schneiden, Poster und Untertitel.', 'link_label' => '', 'link' => ''],
                        ['icon' => 'arrows-clockwise', 'title' => 'Original ersetzen', 'text' => 'Nur zusätzlich mit video_editor[replace] – Verwendungen bleiben erhalten.', 'link_label' => '', 'link' => ''],
                        ['icon' => 'hourglass', 'title' => 'Warteschlange', 'text' => 'Immer nur ein Auftrag gleichzeitig, mit Fortschritt, Abbrechen und erneut Versuchen.', 'link_label' => '', 'link' => ''],
                        ['icon' => 'terminal-window', 'title' => 'Konsole', 'text' => 'Fassungen, Poster und Untertitel auch per Befehl – etwa für viele Videos auf einmal.', 'link_label' => '', 'link' => ''],
                        ['icon' => 'shield-check', 'title' => 'Sicher', 'text' => 'ffmpeg nur mit festen Vorlagen und Argumentlisten, keine Shell; keine Inline-Styles im Backend.', 'link_label' => '', 'link' => ''],
                    ],
                ]],
                ['type' => 'code', 'data' => ['eyebrow' => 'Für Entwickler', 'title' => 'Videos im eigenen Template', 'intro' => 'Ein fertiges <video> mit Poster, Fassungen und Untertiteln – oder die Teile einzeln.', 'note' => 'Die Fassungen erscheinen als <source> mit Media-Query: 480p bis 640 px Breite, 720p bis 1280 px, darüber WebM und 1080p.',
                    'items' => [
                        $c('veHtml', 'Template (PHP)', 'php'),
                        $c('veConsole', 'Terminal', 'bash'),
                    ]]],
                $cta('plus'),
            ],
        ],

        [
            'slug' => 'karten', 'title' => 'Karten', 'menu' => true, 'parent' => 'plus',
            'blocks' => [
                ['type' => 'hero', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'compact', 'eyebrow' => 'fluid plus · Karten',
                    'title' => 'Karten *in den Farben der Website*', 'text' => 'Das Element „Karte“ nutzt das AddOn maps: scharfe Vektorkarten, die sich dem Design anpassen – hell und dunkel, ohne Kontakt zu Dritten.', 'button_label' => 'maps auf GitHub', 'button_link' => 'https://github.com/KLXM/maps']],
                ['type' => 'map', 'data' => ['eyebrow' => 'Theme „Passend zur Website“', 'title' => 'Köln, Dom',
                    'location' => 'custom', 'point' => '50.941278, 6.958281', 'label' => 'Kölner Dom', 'address' => 'Domkloster 4, Köln', 'zoom' => '16', 'height' => 'l',
                    'style' => 'liberty', 'theme' => 'auto', 'route' => true, 'fullscreen' => true]],
                ['type' => 'richtext', 'data' => ['variant' => 'standard', 'eyebrow' => '', 'title' => 'Was die Karte kann', 'intro' => '', 'meta' => '',
                    'measure' => 'normal', 'dropcap' => false, 'toc' => false, 'reveal' => 'off', 'scrollspy' => 'off',
                    'text' => '<ul><li><strong>Passend zur Website:</strong> Das Theme „Passend zur Website“ übernimmt Hintergrund, Linien, Text und Akzent aus dem Design – und wechselt mit dem Farbschema der Seite. Probieren Sie es oben mit „Darstellung“ aus.</li><li><strong>Datenschutz:</strong> Kartenbilder, Schriften und Suche laufen über den eigenen Server. Besucher-IPs gehen nicht an Dritte.</li><li><strong>Ort wählen:</strong> Beim Bearbeiten öffnet „Karte wählen“ eine Karte mit Adresssuche. Ohne eigenen Ort zeigt das Element den Standort aus den Website-Einstellungen.</li><li><strong>Route planen:</strong> Der Knopf öffnet das Ziel in Google Maps, Apple Karten, OpenStreetMap oder Waze.</li><li><strong>Barrierefrei:</strong> Bedienung mit der Tastatur, Namen für Screenreader, Vollbild auf Wunsch.</li></ul>']],
                ['type' => 'layout', 'data' => ['preset' => '1-1', 'valign' => 'top', 'gap' => 'normal', 'stack' => 'default', 'reverse' => false], 'children' => [
                    [1, ['type' => 'map', 'data' => ['eyebrow' => 'Theme „Dark“', 'title' => 'Hamburg, Speicherstadt',
                        'location' => 'custom', 'point' => '53.543500, 9.990000', 'label' => 'Speicherstadt', 'address' => 'Hamburg', 'zoom' => '15', 'height' => 'm',
                        'style' => 'liberty', 'theme' => 'dark', 'route' => false, 'fullscreen' => true]]],
                    [2, ['type' => 'map', 'data' => ['eyebrow' => 'Kartenstil „Positron“, ohne Theme', 'title' => 'Berlin, Brandenburger Tor',
                        'location' => 'custom', 'point' => '52.516275, 13.377704', 'label' => 'Brandenburger Tor', 'address' => 'Pariser Platz, Berlin', 'zoom' => '16', 'height' => 'm',
                        'style' => 'positron', 'theme' => '', 'route' => false, 'fullscreen' => true]]],
                ]],
                ['type' => 'map', 'tunes' => ['background' => 'muted'], 'data' => ['eyebrow' => 'Kartenprofil mit Datenquelle', 'title' => 'Viele Orte: suchen, filtern, in der Nähe',
                    'profile' => 'fluid_demo.places', 'display' => 'interactive',
                    'location' => 'custom', 'point' => '', 'label' => '', 'address' => '', 'zoom' => '13', 'height' => 'l',
                    'style' => 'liberty', 'theme' => 'auto', 'route' => false, 'fullscreen' => true]],
                ['type' => 'richtext', 'data' => ['variant' => 'standard', 'eyebrow' => '', 'title' => 'Orte aus einer Tabelle', 'intro' => '', 'meta' => '',
                    'measure' => 'normal', 'dropcap' => false, 'toc' => false, 'reveal' => 'off', 'scrollspy' => 'off',
                    'text' => '<p>Die Karte oben ist ein normales Element „Karte“ mit dem <strong>Kartenprofil</strong> „Orte (Beispiel)“. Das Profil holt 26 Orte in Köln aus einer YForm-Tabelle – über eine <strong>Datenquelle</strong> von maps, die nur die freigegebenen Felder als GeoJSON vom eigenen Server liefert. Ein eigener Ort ist dann nicht nötig: Die Karte passt sich den Orten an.</p><ul><li><strong>Suchen:</strong> Das Suchfeld filtert Karte, Gruppen und Liste zugleich – nach Name, Adresse, Kategorie und Beschreibung.</li><li><strong>Filtern:</strong> Schalter je Kategorie, im selben Zustand wie die Legende.</li><li><strong>In meiner Nähe:</strong> Der Standort kommt aus dem Browser, ohne Anfrage an einen Server; die Liste sortiert sich nach Entfernung.</li><li><strong>Als Bild speichern:</strong> Der Knopf auf der Karte speichert sie als PNG mit Quellenangabe.</li></ul>']],
                ['type' => 'map', 'data' => ['eyebrow' => 'Darstellung „Bild“', 'title' => 'Karte als Bild (SVG, ohne JavaScript)',
                    'profile' => '', 'display' => 'image',
                    'location' => 'custom', 'point' => '50.941278, 6.958281', 'label' => 'Kölner Dom', 'address' => 'Domkloster 4, Köln', 'zoom' => '16', 'height' => 'm',
                    'style' => 'liberty', 'theme' => 'auto', 'route' => false, 'fullscreen' => false]],
                ['type' => 'richtext', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'standard', 'eyebrow' => '', 'title' => 'Für alle, überall – auch offline', 'intro' => '', 'meta' => '',
                    'measure' => 'normal', 'dropcap' => false, 'toc' => false, 'reveal' => 'off', 'scrollspy' => 'off',
                    'text' => '<ul><li><strong>Als Bild:</strong> Mit der Darstellung „Bild“ zeichnet der Server die Karte als SVG – ohne JavaScript, schnell geladen, scharf beim Drucken und hell oder dunkel nach dem Farbschema des Geräts.</li><li><strong>Barrierefrei:</strong> Die Orte sind mit der Tastatur erreichbar (Tab, Pfeiltasten, Enter, Esc), Such- und Filterergebnisse werden angesagt, und jede Karte mit Orten bringt eine Textfassung für Screenreader mit.</li><li><strong>Export:</strong> „Karte als Bild speichern“ legt ein PNG mit Quellenangabe ab – praktisch für Präsentationen.</li><li><strong>Offline-Karten:</strong> Mit einer PMTiles-Datei kommen Kacheln, Schriften und Symbole komplett vom eigenen Server. Den Ausschnitt erstellt ein Assistent im Backend – Ort suchen, Zoomstufen wählen, herunterladen.</li><li><strong>Formen:</strong> Das Ortsfeld zeichnet auch Flächen, Linien und Kreise – etwa ein Liefergebiet. Ob eine Adresse darin liegt, prüft maps auf dem Server.</li></ul>']],
                // PDF demo only with klxm/pdf (endpoint of fluid_demo)
                ...(class_exists(Klxm\FluidDemo\Places\DirectionsPdf::class) && Klxm\FluidDemo\Places\DirectionsPdf::available() ? [
                    ['type' => 'richtext', 'data' => ['variant' => 'standard', 'eyebrow' => 'maps + pdf', 'title' => 'Karten im PDF', 'intro' => '', 'meta' => '',
                        'measure' => 'normal', 'dropcap' => false, 'toc' => false, 'reveal' => 'off', 'scrollspy' => 'off',
                        'text' => '<p>Dieselben SVG-Karten landen auch im PDF: Das AddOn pdf setzt sie mit dompdf scharf in das Dokument, ohne Kartendienst. Das Beispiel zeigt eine Anfahrt zum Dom und die fünf nächsten Orte aus der Tabelle.</p><p><a href="/index.php?rex-api-call=fluid_demo_pdf&amp;lang=de">Als PDF herunterladen</a> · <a href="https://github.com/KLXM/pdf">pdf auf GitHub</a></p>']],
                ] : []),
                ['type' => 'code', 'tunes' => ['background' => 'muted'], 'data' => ['eyebrow' => 'Für Entwickler', 'title' => 'maps in eigenen Modulen und AddOns', 'intro' => 'Dieselben Karten gibt es auch ohne fluid: als Tag im Template, in PHP und als Feld für Module und YForm.', 'note' => 'Mehr im README von maps, dazu eine Spielwiese im Backend unter „Karten“.', 'items' => [
                    ['file' => 'Template', 'lang' => 'html', 'code' => '<vectormap lat="51.43" lng="6.77" zoom="14" marker-list></vectormap>'],
                    ['file' => 'PHP', 'lang' => 'php', 'code' => "echo Klxm\\Maps\\Maps::map()\n    ->center(51.43, 6.77)\n    ->zoom(14)\n    ->marker(51.43, 6.77, '<strong>Musterstadt</strong>')\n    ->render();"],
                    ['file' => 'Modul', 'lang' => 'php', 'code' => "#[Klxm\\Maps\\Form\\Location('Ort')]\npublic ?Klxm\\Maps\\Point \$place = null;"],
                    ['file' => 'YForm', 'lang' => 'php', 'code' => "yield Klxm\\Maps\\YForm\\Location::new('position')->label('Ort');"],
                    ['file' => 'Ohne Karte', 'lang' => 'php', 'code' => "use Klxm\\Maps\\Geo;\nuse Klxm\\Maps\\Point;\n\n\$km = Geo::distance(new Point(51.43, 6.77), new Point(52.52, 13.40));"],
                    ['file' => 'src/PlacesSource.php', 'lang' => 'php', 'code' => "#[AsMapsSource('places', label: 'Orte')]\nfinal class PlacesSource implements MapsSource\n{\n    public function configure(MapsSourceBuilder \$s): void\n    {\n        \$s->table('rex_yf_place')\n            ->location('position')\n            ->title('name')\n            ->description('text')\n            ->category('category')\n            ->online('online');\n    }\n}"],
                    ['file' => 'src/PlacesProfile.php', 'lang' => 'php', 'code' => "#[AsMapsProfile('places', label: 'Orte')]\nfinal class PlacesProfile implements MapsProfile\n{\n    public function configure(MapsProfileBuilder \$p): void\n    {\n        \$p->source('places')->cluster()->markerList()\n            ->markerSearch()->markerFilter()->markerNear()\n            ->export()->attr('legend', true);\n    }\n}"],
                    ['file' => 'Template (Profil)', 'lang' => 'html', 'code' => '<vectormap profile="places" height="60vh"></vectormap>'],
                    ['file' => 'SVG', 'lang' => 'php', 'code' => "use Klxm\\Maps\\Maps;\nuse Klxm\\Maps\\Point;\n\n\$dom = new Point(50.941278, 6.958281);\n\n// SVG direkt in die Seite oder ins PDF\necho Maps::static(\$dom, 15, 800, 450, 'auto', [['lat' => 50.941278, 'lng' => 6.958281, 'label' => 'Kölner Dom']]);\n\n// als <picture> mit dunkler Fassung\necho Maps::staticImage(\$dom, 15, 800, 450, 'auto', [\$dom], ['dark' => 'auto', 'alt' => 'Lage des Doms']);"],
                ]]],
            ],
        ],

        // ------------------------------------------------------------------ Fonts (klxm/fonts: search, upload, self-hosted)
        [
            'slug' => 'schriften', 'title' => 'Schriften', 'menu' => true, 'parent' => 'plus',
            'blocks' => [
                ['type' => 'hero', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'compact', 'eyebrow' => 'fluid plus · Schriften',
                    'title' => 'Jede Schrift, *vom eigenen Server*', 'text' => 'Im Style-Editor die passende Schrift finden, mit eigenem Probetext vergleichen und mit einem Klick laden – aus fast 2.000 freien Schriften oder der eigenen Hausschrift. Besucher laden nie etwas bei Google.', 'button_label' => 'fonts auf GitHub', 'button_link' => 'https://github.com/KLXM/fonts']],
                ['type' => 'media_text', 'data' => ['variant' => 'right', 'eyebrow' => 'Im Style-Editor', 'title' => 'Suchen, vergleichen, wählen.',
                    'text' => '<p>Neben jedem Schrift-Feld im Design öffnet die Lupe die Schriftsuche. Jede Karte zeigt die Schrift mit Ihrem Probetext – geladen erst, wenn die Karte sichtbar wird.</p><p>Ein Klick lädt die Schrift auf den Server und setzt sie ins Feld; die Seite zeigt sie sofort. Danach steht sie in allen Schrift-Feldern bereit.</p>',
                    'list' => 'Filter nach Art: Serifenlos, Serifen, Auffällig, Handschrift, Festbreite
Nur variable Schriften oder nur mit Kursiv
Live-Vorschau mit eigenem Probetext',
                    'button_label' => 'Wie Design funktioniert', 'button_link' => '/bearbeiten', 'button2_label' => '', 'button2_link' => '',
                    'image' => 'fluid-schriften-suche.jpg', 'ratio' => '3:2', 'split' => 'even', 'valign' => 'center']],
                ['type' => 'features', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'cards', 'eyebrow' => 'Was dahintersteckt', 'title' => 'Schriften, die nur kommen, wenn sie gebraucht werden.', 'intro' => '', 'size' => 'l', 'items' => [
                    ['icon' => 'shield-check', 'title' => 'Ohne Google', 'text' => 'Der Server holt Katalog und Dateien einmal über den eigenen Proxy. Besucher und Redaktion haben nie Kontakt zu Google.', 'link_label' => '', 'link' => ''],
                    ['icon' => 'squares-four', 'title' => 'Kits melden ihren Bedarf', 'text' => 'Jedes Kit nennt seine Schriften. Fehlende kommen bei der Installation oder beim Wechsel des Kits – nichts liegt auf Vorrat herum.', 'link_label' => '', 'link' => ''],
                    ['icon' => 'text-t', 'title' => 'Eigene Hausschrift', 'text' => 'Lizenzierte Schriften als woff2, woff, ttf oder otf hochladen – auch als ZIP. Eine CSS-Datei braucht es nicht.', 'link_label' => '', 'link' => ''],
                    ['icon' => 'check-circle', 'title' => 'Geprüft für das Web', 'text' => 'Jede hochgeladene Datei wird geprüft: Format, Aufbau, Zeichenzuordnung und ob der Hersteller das Einbetten erlaubt.', 'link_label' => '', 'link' => ''],
                    ['icon' => 'trash', 'title' => 'Aufräumen', 'text' => 'Schriften, die keine Seite mehr nutzt, verschwinden mit einem Klick. Eigene Schriften bleiben, bis sie jemand entfernt.', 'link_label' => '', 'link' => ''],
                    ['icon' => 'scales', 'title' => 'Lizenz dabei', 'text' => 'Nur freie Lizenzen aus dem Katalog; der Lizenztext liegt als LICENSE.txt neben jeder Schrift.', 'link_label' => '', 'link' => ''],
                ]]],
                ['type' => 'media_text', 'data' => ['variant' => 'left', 'eyebrow' => 'Im Backend', 'title' => 'System › Schriften',
                    'text' => '<p>Admins sehen alle installierten Schriften mit Vorschau, Lizenz, Größe je Seite und wer sie braucht. Hier laden sie eigene Schriften hoch, installieren fehlende und entfernen, was niemand mehr nutzt.</p><p>Fehlt einer Hausschrift die CSS-Datei, liest das AddOn Stärke, Stil und variable Achse aus den Dateien selbst und schreibt die Regeln dazu.</p>',
                    'list' => 'Web-Prüfung jeder Datei
Lizenz bestätigen, Lizenztext als LICENSE.txt
Auch für Projekte ohne fluid',
                    'button_label' => '', 'button_link' => '', 'button2_label' => '', 'button2_link' => '',
                    'image' => 'fluid-schriften-system.jpg', 'ratio' => '4:3', 'split' => 'even', 'valign' => 'center']],
                ['type' => 'richtext', 'data' => ['variant' => 'standard', 'eyebrow' => '', 'title' => 'Was die Web-Prüfung abweist', 'intro' => '', 'meta' => '',
                    'measure' => 'normal', 'dropcap' => false, 'toc' => false, 'reveal' => 'off', 'scrollspy' => 'off',
                    'text' => '<ul><li><strong>Keine Schrift:</strong> Dateien, die nur so heißen – geprüft wird die Signatur, nicht die Endung.</li><li><strong>Beschädigt:</strong> unvollständige Dateien und fehlende Tabellen oder Umrisse.</li><li><strong>Symbolschriften:</strong> ohne Unicode-Zuordnung stünden statt Buchstaben Symbole auf der Seite.</li><li><strong>Einbetten verboten:</strong> Schriften, deren Hersteller das Einbetten untersagt.</li></ul><p>Hinweise statt Ablehnung gibt es bei unkomprimierten TTF- und OTF-Dateien und bei sehr großen Dateien – dort lädt woff2 meist deutlich schneller.</p>']],
                ['type' => 'code', 'tunes' => ['background' => 'muted'], 'data' => ['eyebrow' => 'Für Entwickler', 'title' => 'Schriften im Kit und im eigenen Code', 'intro' => 'Das AddOn fonts kennt fluid nicht und läuft in jedem REDAXO-6-Projekt.', 'note' => 'Mehr im README von fonts.', 'items' => [
                    ['file' => 'kits/mein-kit/design.php', 'lang' => 'php', 'code' => "'fonts' => [\n    'inter' => ['label' => 'Inter', 'fontsource' => 'inter', 'variable' => true],\n    'lora' => ['label' => 'Lora', 'fontsource' => 'lora', 'styles' => ['normal', 'italic']],\n],"],
                    ['file' => 'src/ThemeFonts.php', 'lang' => 'php', 'code' => "#[AsFontUsage('theme', label: 'Mein Theme')]\nfinal class ThemeFonts implements FontUsage\n{\n    public function fonts(): array\n    {\n        return ['inter' => ['variable' => true]];\n    }\n}"],
                    ['file' => 'Template', 'lang' => 'php', 'code' => "use Klxm\\Fonts\\Fonts;\n\nif (\$font = Fonts::get('inter')) {\n    echo '<link rel=\"stylesheet\" href=\"' . Fonts::cssUrl('inter') . '\">';\n}"],
                    ['file' => 'Terminal', 'lang' => 'bash', 'code' => "php bin/console fonts:search grotesk --category=sans-serif\nphp bin/console fonts:add --rights --family=\"Marke Sans\" marke-webfonts.zip\nphp bin/console fonts:remove --unused"],
                ]]],
                $cta('plus'),
            ],
        ],

        [
            'slug' => 'adressen', 'title' => 'Adressen', 'menu' => true, 'parent' => 'plus',
            'blocks' => [
                ['type' => 'hero', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'compact', 'eyebrow' => 'fluid',
                    'title' => 'Schöne Adressen – für Seiten und Daten', 'text' => 'Seiten bekommen ihre Adressen von yrewrite. Für Datensätze legst du fest, welche Adresse gilt – als Klasse oder im Backend.']],
                ['type' => 'richtext', 'data' => ['variant' => 'standard', 'eyebrow' => '', 'title' => 'Wer macht was', 'intro' => '', 'meta' => '',
                    'measure' => 'normal', 'dropcap' => false, 'toc' => false, 'reveal' => 'off', 'scrollspy' => 'off',
                    'text' => '<p class="t-warn"><strong>In Entwicklung:</strong> REDAXO 6 entsteht im Branch 6.x von redaxo/core. Die Beispiele entsprechen dem Stand vom Dezember 2026 – Namen und Details können sich bis zur Veröffentlichung noch ändern.</p><h3>Seiten: yrewrite</h3><p>Adressen, Domains, Sprachpräfix, Weiterleitungen, <code>sitemap.xml</code> und <code>robots.txt</code> kommen von <a href="https://github.com/yakamara/yrewrite">yrewrite</a>. Das Präfix der bevorzugten Sprache lässt sich in der Domain ausblenden – dann heißt es <code>/leistungen/</code> statt <code>/de/leistungen/</code>. Ändert sich eine Adresse, leitet yrewrite die alte auf Wunsch weiter (Einstellung der Domain).</p><h3>SEO auf der Website</h3><p>Titel, Beschreibung, Bild, „nicht indexieren“, kanonische und eigene Adresse stehen in den Seiteneinstellungen auf der Website. fluid schreibt in die Felder von yrewrite, es gelten dessen Rechte. yrewrite speichert diese Angaben je Seite, sie gelten für alle Sprachen.</p><h3>Datensätze</h3><p>fluid schreibt selbst keine Adressen um. Ein Datensatz steht unter der Adresse seiner Seite mit <code>?eintrag=5</code>. Kennt ein Rewriter schönere Adressen, sagst du es fluid – Menü, Links, Seitenkopf, Sitemap und Editor nutzen sie dann überall.</p><p><strong>Vorläufig:</strong> Diese Schemata sind vorläufig: Sie gelten, bis es für REDAXO 6 eine allgemeine Lösung gibt – bevorzugt das URL-AddOn. Dann wird fluid darauf umgestellt.</p>']],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => 'Adressen der Datensätze festlegen', 'intro' => 'Je Tabelle, auf Wunsch je Seite: Schlüssel eines URL-Profils oder ein Muster mit Trigger.', 'note' => 'Platzhalter: {page}, {id}, {slug} und {field:name}. Auflösen muss die Adresse ein Rewriter; ein URL-AddOn für REDAXO 6 gibt es noch nicht.',
                    'items' => [
                        $c('rprofile', 'src/Project.php', 'php'),
                    ]]],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => 'Als eigene Klasse', 'intro' => 'Für alles andere: url() liefert die Adresse, current() den Datensatz der Anfrage.', 'note' => '',
                    'items' => [
                        $c('rclass', 'src/EventUrl.php', 'php'),
                    ]]],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => 'Eigene Schemata fürs Backend', 'intro' => 'Ein Schema ist eine Klasse mit Feldern des Cores. Es steht danach unter fluid → Adressen zur Wahl.', 'note' => 'Einträge aus dem Code gehen vor, das Backend zeigt sie nur an.',
                    'items' => [
                        $c('rschema', 'src/ProductSchema.php', 'php'),
                    ]]],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => 'Dienste und Tags im Seitenkopf', 'intro' => 'Dienste antworten vor den Seiten. Tags mit demselben Schlüssel ersetzen die vorhandenen.', 'note' => 'Auch der Extension Point YREWRITE_SEO_TAGS von yrewrite wirkt auf den Seitenkopf von fluid.',
                    'items' => [
                        $c('rendpoint', 'src/Calendar.php', 'php'),
                    ]]],
                ['type' => 'richtext', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'standard', 'eyebrow' => '', 'title' => 'Mehr für yrewrite: routes', 'intro' => '', 'meta' => '',
                    'measure' => 'normal', 'dropcap' => false, 'toc' => false, 'reveal' => 'off', 'scrollspy' => 'off',
                    'text' => '<p>Was yrewrite nicht mitbringt, ergänzt das AddOn <a href="https://github.com/KLXM/routes">routes</a>: GEO (llms.txt, Markdown-Fassungen, Regeln für KI-Crawler), Kurzlinks, Weiterleitungen mit Platzhaltern, 404-Protokoll, IndexNow und Hinweise für Redakteure. Es kennt nichts von fluid und läuft in jedem REDAXO-6-Projekt mit yrewrite.</p>']],
                $cta('r6'),
            ],
        ],

        // ------------------------------------------------------------------ Daten (YForm)
        [
            'slug' => 'daten', 'title' => 'Daten', 'menu' => true, 'requires' => 'yform', 'parent' => 'plus',
            'blocks' => [
                ['type' => 'hero', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'compact', 'eyebrow' => 'fluid + YForm',
                    'title' => 'Daten und Formulare aus *YForm*', 'text' => 'Zwei Blöcke verbinden fluid mit den Tabellen von YForm: eine Datenliste mit Detailansicht und ein Formular, das Einträge speichert. Felder und Prüfungen kommen aus dem Table Manager.']],
                ['type' => 'datalist', 'data' => ['variant' => 'cards', 'eyebrow' => 'Datenliste', 'title' => 'Termine', 'intro' => 'Beispieldaten aus der YForm-Tabelle rex_yf_termin – nur Einträge mit „Online“, nach Datum sortiert. Das Suchfeld nutzt den Suchfilter von YForm: Work* beginnt mit, !Workshop schließt aus.',
                    'table' => 'rex_yf_termin', 'title_field' => 'rex_yf_termin.title', 'image_field' => 'rex_yf_termin.image', 'text_field' => 'rex_yf_termin.text', 'meta_field' => 'rex_yf_termin.date',
                    'filter_field' => 'rex_yf_termin.online', 'filter_value' => '1', 'sort_field' => 'rex_yf_termin.date', 'sort_dir' => 'asc', 'limit' => 0, 'size' => 'm', 'detail' => true, 'visitor_search' => true, 'empty_text' => '']],
                ['type' => 'form', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'split', 'eyebrow' => 'Formular', 'title' => 'Schreiben Sie uns',
                    'intro' => 'Das Formular ist eine Klasse im Projekt (#[AsForm]): Felder, Prüfungen und Aktionen – speichern, Mail, Bestätigung – legt YForm fest. Einträge landen in „Anfragen“.',
                    'form' => 'anfrage',
                    'note' => 'Ihre Angaben verwenden wir nur zur Beantwortung.']],
            ],
        ],

        // ------------------------------------------------------------------ Press: news items from YForm (data list, paging, detail pages)
        [
            'slug' => 'presse', 'title' => 'Presse', 'menu' => true, 'requires' => 'yform', 'parent' => 'daten',
            'blocks' => [
                ['type' => 'datalist', 'data' => ['variant' => 'list', 'eyebrow' => '', 'title' => '', 'intro' => '',
                    'table' => 'rex_yf_news', 'title_field' => 'rex_yf_news.title', 'image_field' => 'rex_yf_news.image', 'text_field' => 'rex_yf_news.teaser', 'meta_field' => 'rex_yf_news.date',
                    'filter_field' => 'rex_yf_news.online', 'filter_value' => '1', 'sort_field' => 'rex_yf_news.date', 'sort_dir' => 'desc', 'limit' => 3, 'pager' => true, 'size' => 'm', 'detail' => true, 'empty_text' => '']],
            ],
        ],

        // ------------------------------------------------------------------ News as records: element „Beiträge“ with the news table as source (fluid plus)
        [
            'slug' => 'news-tabelle', 'title' => 'News als Datensätze', 'menu' => true, 'requires' => 'yform', 'parent' => 'daten',
            'blocks' => [
                ['type' => 'posts', 'data' => ['variant' => 'featured', 'eyebrow' => 'fluid plus + YForm', 'title' => '',
                    'intro' => 'Dasselbe Element wie unter News – nur kommen die Beiträge hier aus einer YForm-Tabelle statt aus Seiten. Entwurf, geplant und Versionen liefert fluid für jede Tabelle.',
                    'blog' => 'table:rex_fluid_news', 'limit' => 6, 'pager' => true, 'tags' => true, 'size' => 'm', 'more' => '', 'empty_text' => '']],
                ['type' => 'richtext', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'standard', 'eyebrow' => 'Im Vergleich', 'title' => 'Seiten oder Datensätze?', 'intro' => '', 'measure' => 'normal',
                    'text' => '<ul><li><strong>Seiten</strong> (<a href="/news">News</a>): Arbeitsversion bis „Veröffentlichen“, Sprachen des Cores, Spalten, Rechte je Kategorie.</li><li><strong>Datensätze</strong> (diese Seite): bleiben aus der Struktur heraus, echte Spalten für Datum und Schlagworte, Import und API, Status mit Planung, Versionen bei jedem Speichern.</li></ul><p>Beides zeigt das Element „Beiträge“ – die Quelle wählt die Redaktion in der Seitenleiste.</p>']],
            ],
        ],

        // ------------------------------------------------------------------ Projects: case studies made of blocks in the YForm record (field „Fluid-Blöcke“)
        [
            'slug' => 'projekte', 'title' => 'Projekte', 'menu' => true, 'requires' => 'yform', 'parent' => 'daten',
            'blocks' => [
                ['type' => 'hero', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'compact', 'eyebrow' => 'Referenzen',
                    'title' => 'Projekte, die *für sich sprechen*', 'text' => 'Jedes Projekt ist ein YForm-Eintrag – die Fallstudie darin besteht aus Blöcken und lässt sich direkt auf der Website gestalten.']],
                ['type' => 'datalist', 'data' => ['variant' => 'cards', 'eyebrow' => '', 'title' => '', 'intro' => '',
                    'table' => 'rex_yf_project', 'title_field' => 'rex_yf_project.title', 'image_field' => 'rex_yf_project.image', 'text_field' => 'rex_yf_project.teaser', 'meta_field' => 'rex_yf_project.client',
                    'filter_field' => 'rex_yf_project.online', 'filter_value' => '1', 'sort_field' => 'rex_yf_project.year', 'sort_dir' => 'desc', 'limit' => 0, 'size' => 'm', 'detail' => true, 'empty_text' => '']],
            ],
        ],

        // ------------------------------------------------------------------ Registration: own form with three steps (BuiltForm, YForm)
        [
            'slug' => 'anmeldung', 'title' => 'Anmeldung', 'menu' => false, 'requires' => 'yform', 'parent' => 'daten',
            'blocks' => [
                ['type' => 'form', 'data' => ['variant' => 'split', 'eyebrow' => 'Formulare', 'title' => 'Zum Workshop anmelden',
                    'intro' => 'Ein Formular, auf der Website zusammengestellt: drei Schritte, Prüfregeln und Datei-Upload von YForm, gespeichert in „Formular-Eingänge“, per E-Mail an das Team und mit Bestätigung an Sie.',
                    'form' => '', 'mode' => 'save_mail', 'mail_to' => 'team@example.test', 'mail_subject' => 'Anmeldung von {name}',
                    'confirm' => true, 'confirm_copy' => true, 'confirm_subject' => 'Ihre Anmeldung ist angekommen', 'confirm_text' => 'Hallo {name}, danke für Ihre Anmeldung zum Workshop „{workshop}“.',
                    'submit' => 'Verbindlich anmelden', 'form_name' => 'Workshop-Anmeldung', 'success' => 'Danke! Ihre Anmeldung ist angekommen – die Bestätigung kommt per E-Mail.',
                    'first_step' => 'Kontakt', 'note' => 'Beispiel – Ihre Angaben dienen nur der Anmeldung.',
                    'fields' => [
                        ['type' => 'text', 'label' => 'Name', 'required' => true, 'name' => 'name'],
                        ['type' => 'email', 'label' => 'E-Mail', 'required' => true],
                        ['type' => 'tel', 'label' => 'Telefon', 'help' => 'Für Rückfragen, optional'],
                        ['type' => 'step', 'label' => 'Teilnahme'],
                        ['type' => 'radio', 'label' => 'Workshop', 'name' => 'workshop', 'required' => true, 'options' => "Eigene Blöcke bauen\nVon REDAXO 5 nach 6\nBearbeiten auf der Website"],
                        ['type' => 'checkboxes', 'label' => 'Interessen', 'options' => "Design\nYForm\nMehrsprachigkeit"],
                        ['type' => 'date', 'label' => 'Wunschtermin', 'min' => 'today', 'max' => '+1 year', 'help' => 'Ab heute, höchstens ein Jahr im Voraus'],
                        ['type' => 'step', 'label' => 'Abschluss'],
                        ['type' => 'textarea', 'label' => 'Ihre Frage vorab', 'max' => '1000'],
                        ['type' => 'file', 'label' => 'Unterlagen (optional)', 'help' => 'PDF oder Bild, höchstens 2 MB – geht als Anhang an das Team', 'file_types' => 'pdf, jpg, png', 'max_size' => '2M'],
                        ['type' => 'checkbox', 'label' => 'Ich bin mit der Verarbeitung meiner Angaben zur Anmeldung einverstanden.', 'name' => 'datenschutz', 'required' => true],
                    ]]],
            ],
        ],

        // ------------------------------------------------------------------ REDAXO 6 (overview with subpages)
        [
            'slug' => 'redaxo-6', 'title' => 'REDAXO 6', 'menu' => true,
            'blocks' => [
                ['type' => 'hero', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'compact', 'eyebrow' => 'Überblick',
                    'title' => 'REDAXO 6 kennenlernen', 'text' => 'Backend, Projekt, Module, Templates, YForm und Navigation – mit Screenshots und Codebeispielen zum Nachbauen.']],
                ['type' => 'richtext', 'data' => ['variant' => 'standard', 'eyebrow' => '', 'title' => '', 'intro' => '', 'meta' => '',
                    'measure' => 'normal', 'dropcap' => false, 'toc' => false, 'reveal' => 'off', 'scrollspy' => 'off',
                    'text' => '<p class="t-warn"><strong>In Entwicklung:</strong> REDAXO 6 entsteht im Branch 6.x von redaxo/core. Die Beispiele entsprechen dem Stand vom Dezember 2026 – Namen und Details können sich bis zur Veröffentlichung noch ändern.</p><p>Hier steht, wie ein Projekt mit REDAXO 6 entsteht und wie die wichtigsten Teile aussehen – und was sich gegenüber REDAXO 5 ändert.</p>']],
                ['type' => 'features', 'tunes' => ['background' => 'muted'], 'data' => [
                    'variant' => 'icons', 'eyebrow' => 'Themen', 'title' => 'Die Seiten in diesem Bereich', 'intro' => '', 'size' => 'm',
                    'items' => [
                        ['icon' => 'arrows-clockwise', 'title' => 'Was sich ändert', 'text' => 'REDAXO 5 und 6 im Vergleich: Module, Templates, AddOns, Komponenten statt Fragmente, Extension Points, Medienpool, Arbeitsversion.', 'link_label' => 'Vergleichen', 'link' => '/was-sich-aendert'],
                        ['icon' => 'path', 'title' => 'Umstieg von REDAXO 5', 'text' => 'Gegenüberstellung und Fahrplan: was anders ist, was leicht geht – und wann YForm oder fluid ein AddOn ersetzen.', 'link_label' => 'Planen', 'link' => '/umstieg'],
                        ['icon' => 'gear', 'title' => 'Technik', 'text' => 'Das Fundament: Namespaces, Module und Templates als Klassen, Extension Points als Klassen, View-Komponenten, AddOns mit Composer.', 'link_label' => 'Lesen', 'link' => '/technik'],
                        ['icon' => 'browsers', 'title' => 'Backend', 'text' => 'Rundgang mit Screenshots – hell und dunkel, Medienpool, Linkmap, auf dem Telefon.', 'link_label' => 'Ansehen', 'link' => '/backend'],
                        ['icon' => 'terminal-window', 'title' => 'Projekt anlegen', 'text' => 'Von composer create-project bis zum ersten migrate.', 'link_label' => 'Lesen', 'link' => '/projekt'],
                        ['icon' => 'code', 'title' => 'Module und Templates', 'text' => 'PHP-Klassen mit Feldern als Attributen und Templates mit Inhaltsbereichen.', 'link_label' => 'Lesen', 'link' => '/module-templates'],
                        ['icon' => 'puzzle-piece', 'title' => 'Native Module', 'text' => 'Gewöhnliche Module auf der Website pflegen – in der Seitenleiste von fluid.', 'link_label' => 'Ausprobieren', 'link' => '/native-module'],
                        ['icon' => 'list-checks', 'title' => 'YForm', 'text' => 'Tabellen als Klassen im Projekt und Daten mit wenigen Zeilen abfragen.', 'link_label' => 'Lesen', 'link' => '/yform'],
                        ['icon' => 'tree-structure', 'title' => 'Navigation', 'text' => 'Menü, Brotkrumen und strukturierte Daten – mit nav.', 'link_label' => 'Lesen', 'link' => '/navigation'],
                    ],
                ]],
                $cta('r6'),
            ],
        ],

        // ------------------------------------------------------------------ What changes
        [
            'slug' => 'was-sich-aendert', 'title' => 'Was sich ändert', 'menu' => true, 'parent' => 'redaxo-6',
            'blocks' => [
                ['type' => 'hero', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'compact', 'eyebrow' => 'REDAXO 5 → 6',
                    'title' => 'Was sich gegenüber REDAXO 5 ändert', 'text' => 'Vertraute Ideen, neues Fundament: Struktur, Slices und Module bleiben – nur sauberer gebaut.']],
                ['type' => 'features', 'data' => [
                    'variant' => 'list', 'eyebrow' => '', 'title' => 'Bisher und jetzt', 'intro' => '', 'size' => 'l',
                    'items' => [
                        ['icon' => 'code', 'title' => 'Module: von Code in der Datenbank zu PHP-Klassen', 'text' => 'REDAXO 5: Ein- und Ausgabe als PHP im Backend gespeichert. REDAXO 6: Klasse mit #[AsModule], input() und output() – im Projekt versioniert.', 'link_label' => '', 'link' => ''],
                        ['icon' => 'layout', 'title' => 'Templates: von Datenbank-Code zu Klassen mit Inhaltsbereichen', 'text' => 'Ein Template erbt von Template, rendert sich selbst und legt fest, welche Module in welchem Bereich erlaubt sind.', 'link_label' => '', 'link' => ''],
                        ['icon' => 'package', 'title' => 'AddOns: vom Installer zu Composer', 'text' => 'REDAXO 5: herunterladen, installieren, aktivieren. REDAXO 6: Composer-Paket – im Projekt eingetragen heißt aktiv.', 'link_label' => '', 'link' => ''],
                        ['icon' => 'tree-structure', 'title' => 'Struktur: vom AddOn zum Core', 'text' => 'Struktur, Inhalte, Arbeitsversion und Historie waren das AddOn „structure“ mit Plugins – jetzt sind sie Teil des Kerns.', 'link_label' => '', 'link' => ''],
                        ['icon' => 'brackets-curly', 'title' => 'Klassen: von rex_article zu Redaxo\\Core\\Content\\Article', 'text' => 'Namespaces, Typen und Attribute statt globaler rex_-Klassen.', 'link_label' => '', 'link' => ''],
                        ['icon' => 'squares-four', 'title' => 'Ausgabe: von Fragmenten zu View-Komponenten', 'text' => 'REDAXO 5: rex_fragment mit Dateien im Ordner fragments. REDAXO 6: Komponenten als Klassen – Section, Alert, Button, Grid … – mit einer View-Datei daneben. Die letzten Fragmente fallen vor 6.0 weg.', 'link_label' => '', 'link' => ''],
                        ['icon' => 'plugs-connected', 'title' => 'Extension Points: von Namen zu Klassen', 'text' => 'REDAXO 5: rex_extension::register(\'OUTPUT_FILTER\', …). REDAXO 6: Jeder Extension Point ist eine Klasse, etwa ResponseOutputFilter. Eine Methode mit #[AsExtension] meldet sich an – der Typ ihres Parameters sagt, wofür.', 'link_label' => '', 'link' => ''],
                        ['icon' => 'image', 'title' => 'Medienpool: neu gebaut', 'text' => 'Kategoriebaum mit Anzahl, Reiter je Dateiart, Liste oder Kacheln, Suche auch in Originalnamen und Beschreibungen, Hochladen mehrerer Dateien per Drag and Drop und ein Fokuspunkt für Bilder. Die Seite „Synchronisieren“ gibt es nicht mehr.', 'link_label' => '', 'link' => ''],
                        ['icon' => 'eye', 'title' => 'Arbeitsversion: als Ganzes veröffentlichen', 'text' => 'Ein Artikel wird im Entwurf bearbeitet und als Ganzes veröffentlicht oder verworfen – mit Leiste für Status, Vorschau, Verwerfen und Veröffentlichen. Die Struktur listet alle Artikel mit offenen Änderungen, die Historie stellt in die Arbeitsversion zurück.', 'link_label' => '', 'link' => ''],
                        ['icon' => 'gear', 'title' => 'Konfiguration: .env und Betriebsmodi', 'text' => 'Datenbank und Modus kommen aus der Umgebung – dev, live oder hardened.', 'link_label' => '', 'link' => ''],
                    ],
                ]],
                ['type' => 'quote', 'tunes' => ['background' => 'tint'], 'data' => ['variant' => 'single', 'eyebrow' => '', 'title' => '', 'items' => [
                    ['text' => 'Slices bleiben Slices. Was sich ändert, ist, was man mit ihnen machen kann.', 'name' => 'fluid', 'role' => 'Blöcke für REDAXO 6', 'image' => null],
                ]]],
                $cta('r6'),
            ],
        ],

        // ------------------------------------------------------------------ Technik
        [
            'slug' => 'umstieg', 'title' => 'Umstieg von REDAXO 5', 'menu' => true, 'parent' => 'redaxo-6',
            'blocks' => [
                ['type' => 'hero', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'compact', 'eyebrow' => 'REDAXO 5 → 6',
                    'title' => 'Umstieg von REDAXO 5: vergleichen und planen', 'text' => 'Was in REDAXO 6 anders ist – und wie ein Projekt Schritt für Schritt hinüberkommt.']],
                ['type' => 'richtext', 'data' => ['variant' => 'standard', 'eyebrow' => '', 'title' => '', 'intro' => '', 'meta' => '',
                    'measure' => 'normal', 'dropcap' => false, 'toc' => false, 'reveal' => 'off', 'scrollspy' => 'off',
                    'text' => '<p class="t-warn"><strong>In Entwicklung:</strong> REDAXO 6 entsteht im Branch 6.x von redaxo/core. Die Beispiele entsprechen dem Stand vom Dezember 2026 – Namen und Details können sich bis zur Veröffentlichung noch ändern.</p><p>REDAXO 6 ist kein Update, das man im Backend einspielt. Der Core ist neu gebaut: Module und Templates werden Klassen, AddOns kommen per Composer, die Datenbank beschreibt der Code. Ein fertiges Werkzeug für den Umstieg von 5.x gibt es noch nicht – plane ihn deshalb wie einen Umzug in ein neues Projekt.</p><p>Die gute Nachricht: Inhalte, Medien und YForm-Daten ziehen mit. Neu geschrieben wird vor allem Code – und der wird dabei meist kürzer.</p>']],
                ['type' => 'pricing', 'data' => ['variant' => 'table', 'eyebrow' => 'Gegenüberstellung', 'title' => 'REDAXO 5 und REDAXO 6', 'intro' => 'Die wichtigsten Unterschiede auf einen Blick.', 'items' => [
                    ['name' => 'REDAXO 5', 'badge' => '', 'price' => '', 'period' => '', 'text' => '', 'features' => '', 'highlight' => false, 'button_label' => '', 'button_link' => ''],
                    ['name' => 'REDAXO 6', 'badge' => '', 'price' => '', 'period' => '', 'text' => '', 'features' => '', 'highlight' => true, 'button_label' => '', 'button_link' => ''],
                ], 'rows' => [
                    ['label' => 'Installation', 'values' => 'ZIP hochladen, Setup im Browser
composer create-project, console setup'],
                    ['label' => 'Konfiguration', 'values' => 'config.yml im Datenordner
.env: Datenbank, Modus, Mailer'],
                    ['label' => 'Betrieb', 'values' => 'Debug-Modus und Live-Modus in der config.yml
Modi dev, live und hardened über REX_MODE in der .env'],
                    ['label' => 'AddOns', 'values' => 'Installer: laden, installieren, aktivieren
Composer-Paket = installiert und aktiv'],
                    ['label' => 'Updates', 'values' => 'Im Backend über den Installer
composer update und console migrate'],
                    ['label' => 'Datenbank', 'values' => 'install.php und update.php je AddOn
install() beschreibt Tabellen, Migrationen für Einmaliges'],
                    ['label' => 'Module', 'values' => 'PHP-Code in der Datenbank, REX_VALUE
Klasse mit #[AsModule], Felder als Attribute'],
                    ['label' => 'Templates', 'values' => 'Code in der Datenbank
Klasse mit #[AsTemplate] und Inhaltsbereichen'],
                    ['label' => 'Slice-Daten', 'values' => 'value1–20, media, link
eine Spalte data je Slice'],
                    ['label' => 'Sprachen', 'values' => 'eine Artikelzeile je Sprache
Artikel plus Übersetzung je Sprache'],
                    ['label' => 'Meta-Infos', 'values' => 'Felder im Backend anlegen
Klassen mit #[AsMetaSchema]'],
                    ['label' => 'Media Manager', 'values' => 'Typen und Effekte im Backend
Typen als Klassen mit #[AsMediaType]'],
                    ['label' => 'Cronjobs', 'values' => 'AddOn cronjob im Backend
#[AsCronjob], console cronjob:run'],
                    ['label' => 'E-Mail', 'values' => 'AddOn PHPMailer
Symfony Mailer, MAILER_DSN'],
                    ['label' => 'Ausgabe-Bausteine', 'values' => 'rex_fragment, Dateien im Ordner fragments
View-Komponenten als Klassen (Section, Alert, Grid …)'],
                    ['label' => 'Extension Points', 'values' => 'rex_extension::register(\'OUTPUT_FILTER\', …)
Klassen wie ResponseOutputFilter, Methode mit #[AsExtension]'],
                    ['label' => 'Medienpool', 'values' => 'Popup-Fenster, Kategorie-Auswahl, Synchronisieren
Overlay, Kategoriebaum, Kacheln, Upload per Drag and Drop, Fokuspunkt'],
                    ['label' => 'Arbeitsversion', 'values' => 'Plugin version: Umschalter Arbeits-/Liveversion
im Core: Entwurf als Ganzes veröffentlichen oder verwerfen, Liste offener Änderungen'],
                    ['label' => 'Klassen', 'values' => 'rex_article, rex_sql …
Redaxo\\Core\\Content\\Article …'],
                    ['label' => 'Backend', 'values' => 'Bootstrap 3, be_style
eigene Komponenten, hell und dunkel, CSP'],
                    ['label' => 'Sicherung', 'values' => 'AddOn backup (Backend, Cronjob)
kein Backup-AddOn: mariadb-dump mit console db:connection-options'],
                    ['label' => 'Konsole', 'values' => 'package:install/activate, install:download, config:set
migrate (auch :status, :make, :cleanup), content:rebuild-references, mailer:test, system:check'],
                    ['label' => 'Code im Git', 'values' => 'teilweise (Developer-AddOn)
vollständig: Module, Templates, Schema'],
                ], 'note' => 'Stand: Branch 6.x von redaxo/core, Dezember 2026.']],
                ['type' => 'steps', 'tunes' => ['background' => 'muted'], 'data' => [
                    'variant' => 'process', 'eyebrow' => 'Planen', 'title' => 'So planst du den Umstieg', 'intro' => 'Die REDAXO-5-Website bleibt online, bis die neue fertig ist.',
                    'marker' => 'auto', 'colors' => 'auto', 'motion' => 'auto',
                    'items' => [
                        ['meta' => 'Schritt 1', 'title' => 'Bestand aufnehmen', 'text' => 'AddOns, Module, Templates, Meta-Infos, Media-Manager-Typen, Cronjobs, YForm-Tabellen und eigener Code mit rex_-Klassen und Extension Points.', 'icon' => ''],
                        ['meta' => 'Schritt 2', 'title' => 'AddOns prüfen', 'text' => 'Gibt es eine Version für REDAXO 6? Wenn nicht: Ersatz suchen – oder prüfen, ob YForm oder fluid die Aufgabe schon erledigen.', 'icon' => ''],
                        ['meta' => 'Schritt 3', 'title' => 'Neues Projekt aufsetzen', 'text' => 'composer create-project, .env, console setup – von Anfang an im Git.', 'icon' => ''],
                        ['meta' => 'Schritt 4', 'title' => 'Module und Templates neu schreiben', 'text' => 'Als Klassen mit Feldern als Attributen – oder gleich als Blöcke von fluid.', 'icon' => ''],
                        ['meta' => 'Schritt 5', 'title' => 'YForm übernehmen', 'text' => 'Jede Tabelle wird eine Klasse mit fields(). Die Tabellen mit den Daten bleiben.', 'icon' => ''],
                        ['meta' => 'Schritt 6', 'title' => 'Inhalte übernehmen', 'text' => 'Struktur, Sprachen und Medien übernehmen, Slices den neuen Feldern zuordnen.', 'icon' => ''],
                        ['meta' => 'Schritt 7', 'title' => 'Testen und umstellen', 'text' => 'Alte Adressen auf neue weiterleiten, Sitemap prüfen, Deploy mit composer und console migrate.', 'icon' => ''],
                    ],
                ]],
                ['type' => 'richtext', 'tunes' => ['background' => 'tint'], 'data' => ['variant' => 'standard', 'eyebrow' => 'Empfehlung', 'title' => 'Den Umstieg von einem Agenten erledigen lassen', 'intro' => '', 'meta' => '',
                    'measure' => 'normal', 'dropcap' => false, 'toc' => false, 'reveal' => 'off', 'scrollspy' => 'off',
                    'text' => '<p>Ein großer Teil des Umstiegs ist Handwerk mit klaren Regeln: Module und Templates in Klassen umschreiben, YForm-Tabellen beschreiben, Inhalte übertragen, Adressen weiterleiten. Genau das kann ein KI-Agent (z. B. Claude Code) zügig und gründlich erledigen – mit dir als Prüfer.</p><ul><li><strong>Kontext geben:</strong> das Projekt in REDAXO 5, ein frisches Projekt in REDAXO 6, diese Seite und die Anleitung für Agenten, die der Core mitbringt (<code>AGENTS.md</code> in redaxo/core).</li><li><strong>Erst planen lassen:</strong> Bestand aufnehmen, für jedes AddOn einen Ersatz oder YForm/fluid vorschlagen – du entscheidest, bevor Code entsteht.</li><li><strong>In kleinen Schritten, im Git:</strong> je Modul, Template oder Tabelle ein Commit. So bleibt jeder Schritt nachvollziehbar und umkehrbar.</li><li><strong>Vergleichen statt glauben:</strong> alle Adressen der alten Sitemap auf beiden Websites abrufen und die Ausgaben vergleichen lassen – Abweichungen sind die Liste der offenen Punkte.</li><li><strong>Grenzen ziehen:</strong> lokal und auf einer Kopie der Daten arbeiten lassen; Zugangsdaten, Server und Veröffentlichen bleiben bei dir.</li></ul>']],
                ['type' => 'features', 'data' => [
                    'variant' => 'icons', 'eyebrow' => 'Aufwand', 'title' => 'Was leicht geht – und was Arbeit macht', 'intro' => '', 'size' => 'm',
                    'items' => [
                        ['icon' => 'list-checks', 'title' => 'YForm: meist einfach', 'text' => 'Die Definition aus der Tabellenverwaltung wird eine Klasse mit fields() und list(). Die Daten-Tabellen bleiben, Abfragen über die Record-API.', 'link_label' => 'Mehr', 'link' => '/yform'],
                        ['icon' => 'package', 'title' => 'AddOns: nur mit Version für 6', 'text' => 'AddOns kommen per Composer. Fehlt eine Version für REDAXO 6, nach Alternativen suchen – oft reicht YForm oder fluid.', 'link_label' => '', 'link' => ''],
                        ['icon' => 'code', 'title' => 'Module und Templates: Handarbeit', 'text' => 'Kein 1:1-Umbau: Module werden Klassen mit Feldern als Attributen. Eine gute Gelegenheit, Altlasten loszuwerden.', 'link_label' => 'Mehr', 'link' => '/module-templates'],
                        ['icon' => 'database', 'title' => 'Inhalte: Struktur zuerst', 'text' => 'Kategorien, Artikel, Sprachen und Medien lassen sich übernehmen. Slices brauchen eine Zuordnung von value1–20 zu den neuen Feldern.', 'link_label' => '', 'link' => ''],
                        ['icon' => 'brackets-curly', 'title' => 'Eigener Code: Namespaces', 'text' => 'rex_-Klassen werden Klassen unter Redaxo\\Core\\…, Extension Points werden Klassen mit #[AsExtension], Fragmente werden View-Komponenten.', 'link_label' => 'Mehr', 'link' => '/technik'],
                        ['icon' => 'signpost', 'title' => 'Adressen: weiterleiten', 'text' => 'Alte Adressen sauber auf die neuen leiten, damit Suchmaschinen und Links nichts verlieren.', 'link_label' => 'Mehr', 'link' => '/adressen'],
                    ],
                ]],
                ['type' => 'features', 'tunes' => ['background' => 'muted'], 'data' => [
                    'variant' => 'icons', 'eyebrow' => 'AddOn fehlt?', 'title' => 'Erst prüfen, ob YForm oder fluid es schon können', 'intro' => 'Viele AddOns aus REDAXO 5 lösen Aufgaben, die in REDAXO 6 mit YForm oder fluid erledigt sind.', 'size' => 'm',
                    'items' => [
                        ['icon' => 'list-checks', 'title' => 'Formulare', 'text' => 'YForm 6 – auf der Website mit dem Block „Formular“ von fluid und Postfach.', 'link_label' => 'Ansehen', 'link' => '/anmeldung'],
                        ['icon' => 'newspaper', 'title' => 'News, Termine, Referenzen', 'text' => 'Eine YForm-Tabelle und der Block „Datenliste“ mit Detailseiten und eigener Adresse.', 'link_label' => 'Ansehen', 'link' => '/daten'],
                        ['icon' => 'article', 'title' => 'Blog', 'text' => 'Der Blog von fluid: Seiten einer Kategorie mit Datum, Autor, Schlagworten und RSS.', 'link_label' => 'Ansehen', 'link' => '/neuigkeiten'],
                        ['icon' => 'signpost', 'title' => 'Adressen und SEO', 'text' => 'Stand 30.11.2026: yrewrite 3.x, auch mit fluid. Ein URL-AddOn für REDAXO 6 gibt es noch nicht; für Datensätze lassen sich die Adressen in fluid vorläufig festlegen.', 'link_label' => 'Ansehen', 'link' => '/adressen'],
                        ['icon' => 'magnifying-glass', 'title' => 'Suche', 'text' => 'Die Suche von fluid mit Index über alle Sprachen – ohne eigene Datenbank.', 'link_label' => 'Ansehen', 'link' => '/suche'],
                        ['icon' => 'map-pin', 'title' => 'Karten', 'text' => 'Das Element „Karte“ mit dem AddOn maps: alle Anfragen über den eigenen Server, Besucher verbinden sich nie mit Dritten.', 'link_label' => 'Mehr', 'link' => '/karten'],
                        ['icon' => 'puzzle-piece', 'title' => 'MBlock, MForm', 'text' => 'Ersetzt durch den Core: Modulfelder als Attribute statt MForm, das Feld Collection für Wiederholgruppen statt MBlock. Mit fluid zusätzlich auf der Website bearbeitbar – als Block oder gewöhnliches Modul.', 'link_label' => 'Ansehen', 'link' => '/module-templates'],
                        ['icon' => 'image', 'title' => 'Bilder bearbeiten', 'text' => 'image_editor: zuschneiden, drehen, Fokuspunkt – das Original bleibt.', 'link_label' => '', 'link' => ''],
                        ['icon' => 'tree-structure', 'title' => 'Navigation', 'text' => 'nav: die Navigation für REDAXO 6.', 'link_label' => 'Ansehen', 'link' => '/navigation'],
                    ],
                ]],
                ['type' => 'code', 'data' => ['eyebrow' => 'Beispiel', 'title' => 'Von MBlock zu Collection', 'intro' => 'Wiederholgruppen werden zum Feld Collection des Cores: ein Modul mit einer Eintragsklasse wie auf der Seite „Module und Templates“. Die Daten aus MBlock lassen sich beim Übernehmen der Inhalte direkt umsetzen.', 'note' => 'Für jedes Modul mit MBlock einmal die Zuordnung der Felder festlegen – den Rest erledigt eine Schleife über alle Slices.',
                    'items' => [
                        $c('umblock', 'Import (PHP)', 'php'),
                    ]]],
                ['type' => 'richtext', 'data' => ['variant' => 'standard', 'eyebrow' => 'Deployment', 'title' => 'Veröffentlichen: So kommt ein Projekt auf den Server', 'intro' => '', 'meta' => '',
                    'measure' => 'normal', 'dropcap' => false, 'toc' => false, 'reveal' => 'off', 'scrollspy' => 'off',
                    'text' => '<p>In REDAXO 5 kamen AddOns über den Installer und Änderungen an der Datenbank per Hand oder mit ydeploy auf den Server. In REDAXO 6 liegt alles im Code: Composer bringt Core und AddOns, <code>console migrate</code> bringt die Datenbank auf den Stand des Codes. Jeder Weg auf den Server macht im Kern dasselbe – nur wo Composer und <code>migrate</code> laufen, unterscheidet sich.</p><h3>Mit Shell auf dem Server</h3><p>Neuen Stand holen, <code>composer install --no-dev</code>, <code>cache:clear</code>, <code>migrate</code> – siehe unten. Einfach und schnell; nötig sind SSH und Composer beim Hoster.</p><h3>Deployer, z. B. mit ydeploy</h3><p><a href="https://deployer.org">Deployer</a> legt jede Fassung in einen eigenen Ordner und schaltet per Symlink um – mit Rollback. ydeploy von Yakamara bringt dafür eine Konfiguration für REDAXO und gleicht die Datenbank per <code>ydeploy:diff</code> und <code>ydeploy:migrate</code> ab. Stand 10.11.2026 ist ydeploy für REDAXO 5 (ab 5.13). In REDAXO 6 übernimmt <code>console migrate</code> den Abgleich der Datenbank; Deployer selbst lässt sich genauso nutzen.</p><h3>Nur SFTP oder FTP: klxm_deploy</h3><p>Für Webspaces ohne Shell und Composer: klxm_deploy baut den Stand lokal mit <code>composer install --no-dev</code>, lädt nur geänderte Dateien hoch (viele auf einmal als ZIP) und gleicht danach die Datenbank über den Web-Zugang des Cores an (<code>REX_MIGRATE_TOKEN</code>, nicht im Modus hardened). Es läuft nur lokal, im Backend und in der Konsole. klxm_deploy ist in Entwicklung und noch nicht veröffentlicht.</p><h3>Automatisch per CI</h3><p>Dieselben Schritte als Pipeline (GitHub Actions, Gitea …): bei jedem Push auf den Hauptzweig bauen, testen und ausrollen.</p>']],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => 'Ein Deploy mit Shell', 'intro' => 'Die Reihenfolge, die auch diese Demo nutzt.', 'note' => 'Im Modus hardened ist der Web-Zugang für migrate abgeschaltet – dann nur über die Konsole.',
                    'items' => [
                        $c('udeploy', 'Terminal', 'bash'),
                    ]]],
                ['type' => 'richtext', 'data' => ['variant' => 'standard', 'eyebrow' => '', 'title' => 'Tipps aus der Praxis', 'intro' => '', 'meta' => '',
                    'measure' => 'normal', 'dropcap' => false, 'toc' => false, 'reveal' => 'off', 'scrollspy' => 'off',
                    'text' => '<ul><li><strong>Klein anfangen:</strong> erst ein überschaubares Projekt umziehen, dabei eine eigene Vorlage für Module und Templates entwickeln.</li><li><strong>Nicht 1:1 übertragen:</strong> Module, die kaum genutzt werden, nicht neu bauen. Was mehrere Module ähnlich machen, wird ein Block mit Darstellungen.</li><li><strong>Inhalte einfrieren:</strong> für die Übernahme einen Stichtag festlegen; Änderungen danach direkt in der neuen Website pflegen.</li><li><strong>Adressen sichern:</strong> eine Liste aller alten Adressen (Sitemap) mitnehmen und jede auf die neue Adresse weiterleiten.</li><li><strong>Code ins Git:</strong> Module, Templates, YForm-Tabellen und Meta-Infos liegen jetzt als Dateien im Projekt – versioniert und mit dem Deploy ausgerollt.</li><li><strong>Deploy üben:</strong> composer install, console migrate und cache:clear gehören in jeden Ablauf, der eine neue Fassung live stellt.</li></ul>']],
                $cta('migrate'),
            ],
        ],

        [
            'slug' => 'technik', 'title' => 'Technik', 'menu' => true, 'parent' => 'redaxo-6',
            'blocks' => [
                ['type' => 'hero', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'compact', 'eyebrow' => 'Technik',
                    'title' => 'Das Fundament von REDAXO 6', 'text' => 'Was im Branch 6.x von redaxo/core steckt – und wie ein Projekt entsteht.']],
                ['type' => 'steps', 'data' => [
                    'variant' => 'process', 'eyebrow' => 'Ablauf', 'title' => 'Vom leeren Ordner zur Website', 'intro' => '',
                    'marker' => 'auto', 'colors' => 'auto', 'motion' => 'auto',
                    'items' => [
                        ['meta' => 'Schritt 1', 'title' => 'composer create-project', 'text' => 'Das Projekt-Skelett redaxo/project holt den Core als Abhängigkeit.', 'icon' => ''],
                        ['meta' => 'Schritt 2', 'title' => '.env', 'text' => 'Datenbank (DATABASE_URL), Modus (dev, live, hardened) und Name der Installation.', 'icon' => ''],
                        ['meta' => 'Schritt 3', 'title' => 'console setup', 'text' => 'Einrichtung samt Admin-Konto – auch ohne Browser.', 'icon' => ''],
                        ['meta' => 'Schritt 4', 'title' => 'console migrate', 'text' => 'Bei jedem Update: Datenbank auf den Stand von Core, AddOns und Projekt bringen.', 'icon' => ''],
                    ],
                ]],
                ['type' => 'richtext', 'data' => [
                    'variant' => 'article', 'eyebrow' => '', 'title' => 'Die wichtigsten Komponenten', 'intro' => '', 'meta' => 'Stand: Branch 6.x',
                    'measure' => 'normal', 'dropcap' => false, 'toc' => true, 'reveal' => 'off', 'scrollspy' => 'mark',
                    'text' => '<h3>Namespaces statt rex_-Klassen</h3><p>Alle Klassen des Cores liegen unter <code>Redaxo\Core\…</code> – etwa <code>Redaxo\Core\Content\Article</code> oder <code>Redaxo\Core\Database\Sql</code>. Die Datenbank-Klasse hat typisierte Getter wie <code>getIntValue()</code>.</p>'
                        . '<h3>Module und Templates als PHP-Klassen</h3><p>Ein Modul erbt von <code>Module</code> und trägt das Attribut <code>#[AsModule(\'key\', \'Name\')]</code>, mit den Methoden <code>input()</code> und <code>output()</code>. Templates erben von <code>Template</code>, rendern sich selbst und legen fest, welche Module in welchem Inhaltsbereich erlaubt sind. REDAXO findet die Klassen automatisch.</p>'
                        . '<h3>AddOns sind Composer-Pakete</h3><p>Ein Paket vom Typ <code>redaxo-addon</code> ist installiert und aktiv – ohne zusätzlichen Schalter. Seine Tabellen beschreibt es in <code>install()</code>; das läuft bei jedem <code>console migrate</code> und muss deshalb wiederholbar sein. Einmalige Schritte sind Migrationen mit eigenem Protokoll.</p>'
                        . '<h3>Extension Points als Klassen</h3><p>Erweiterungen hängen sich weiter über Extension Points ein – nur ist jeder jetzt eine eigene Klasse: <code>ResponseOutputFilter</code> statt <code>OUTPUT_FILTER</code>, <code>ArticleContentUpdated</code> für jede Änderung an Inhalten, <code>ArticleWorkVersionPublished</code> beim Veröffentlichen. Eine Methode mit <code>#[AsExtension]</code> meldet sich an; welcher Extension Point gemeint ist, ergibt sich aus dem Typ ihres ersten Parameters. Die alten Namen als Zeichenketten gibt es im Core nicht mehr.</p>'
                        . '<h3>View-Komponenten statt Fragmente</h3><p>Das Backend baut seine Ausgabe aus Komponenten: kleine Klassen wie <code>Section</code>, <code>Alert</code>, <code>Button</code> oder <code>Grid</code>, jede mit einer View-Datei daneben. Templates nutzen dasselbe Prinzip über <code>HasView</code>. Die Fragmente aus REDAXO 5 sind als veraltet markiert und fallen vor der Veröffentlichung von 6.0 weg.</p>'
                        . '<h3>Symfony-Komponenten</h3><p>Konsole, Mailer, HTTP-Client, HTML-Sanitizer, Dotenv und Runtime kommen aus Symfony 8 – bewährte Komponenten statt Eigenbau.</p>',
                ]],
                ['type' => 'code', 'data' => ['eyebrow' => 'Beispiel', 'title' => 'Ein Extension Point als Klasse', 'intro' => 'Statt eines Namens als Zeichenkette steht die Klasse des Extension Points im Parameter. REDAXO findet die Methode von selbst.', 'note' => 'Der Rückgabewert ersetzt den Inhalt – wie bisher beim OUTPUT_FILTER.',
                    'items' => [
                        $c('epClass', 'src/OutputFilter.php', 'php'),
                    ]]],
                ['type' => 'faq', 'tunes' => ['background' => 'muted'], 'data' => [
                    'variant' => 'stacked', 'eyebrow' => 'Fragen', 'title' => 'Häufige Fragen zu REDAXO 6', 'intro' => '',
                    'items' => [
                        ['q' => 'Ist REDAXO 6 schon fertig?', 'a' => '<p>Nein. REDAXO 6 entsteht im Branch 6.x von redaxo/core. Für laufende Projekte ist REDAXO 5 der gepflegte Zweig.</p>'],
                        ['q' => 'Welche PHP-Version brauche ich?', 'a' => '<p>REDAXO 6 setzt PHP 8.5 voraus.</p>'],
                        ['q' => 'Wo liegen Module und Templates?', 'a' => '<p>Als PHP-Klassen im Projekt (bzw. in AddOns) – nicht mehr als Code in der Datenbank. So lassen sie sich versionieren, prüfen und deployen wie jeder andere Code.</p>'],
                    ],
                ]],
                $cta('dev'),
            ],
        ],

        // ------------------------------------------------------------------ Backend
        [
            'slug' => 'backend', 'title' => 'Backend', 'menu' => true, 'parent' => 'redaxo-6',
            'blocks' => [
                ['type' => 'hero', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'compact', 'eyebrow' => 'REDAXO 6',
                    'title' => 'Das neue Backend von REDAXO 6', 'text' => 'Ein Rundgang mit Screenshots: Struktur, Blöcke, Medienpool, Linkmap, hell und dunkel, auf dem Telefon.']],
                ['type' => 'richtext', 'data' => [
                    'variant' => 'standard', 'eyebrow' => '', 'title' => '', 'intro' => '', 'meta' => '',
                    'measure' => 'normal', 'dropcap' => false, 'toc' => false, 'reveal' => 'off', 'scrollspy' => 'off',
                    'text' => '<p class="t-warn"><strong>Noch in Arbeit:</strong> Das Backend von REDAXO 6 wird gerade gebaut. Texte und Bilder zeigen den Stand vom Dezember 2026 (Branch 6.x von redaxo/core) – Aussehen und Details können sich bis zur Veröffentlichung noch ändern.</p>'
                        . '<p>Lange lief auch das Backend von REDAXO 6 noch auf Bootstrap 3 und jQuery. Seit dem Umbau Ende Oktober 2026 ist es frei davon: eigene Komponenten, Farben über CSS-Variablen, ohne Sass.</p>',
                ]],
                ['type' => 'media_text', 'data' => ['variant' => 'left', 'eyebrow' => 'Struktur', 'title' => 'Vertraut, nur aufgeräumter',
                    'text' => '<p>Kategorien und Artikel, Sprachen, Status und Funktionen stehen da, wo REDAXO-Nutzer sie erwarten. Neu sind ruhigere Flächen, klare Linien und die Navigation mit Hauptmenü, AddOns und eigenen Bereichen.</p>',
                    'list' => '', 'image' => 'redaxo6-backend-struktur.jpg', 'ratio' => '16:9', 'split' => 'media']],
                ['type' => 'media_text', 'data' => ['variant' => 'right', 'eyebrow' => 'Inhalte', 'title' => 'Vertraute Block-Einpflege',
                    'text' => '<p>Inhalte werden gepflegt wie bisher: Ein Artikel besteht aus Blöcken (Slices), „Block hinzufügen“ öffnet die Auswahl der erlaubten Module, und jeder Block hat seine Leiste zum Bearbeiten, Löschen, Online/Offline und Verschieben – nur im neuen Erscheinungsbild.</p><p>Neu ist die Arbeitsversion im Core: Man bearbeitet einen Entwurf, eine Leiste zeigt den Status und bietet Vorschau, Verwerfen und Veröffentlichen. Veröffentlicht wird der Artikel als Ganzes; die Struktur listet alle Artikel mit offenen Änderungen.</p>',
                    'list' => "Arbeitsversion: Vorschau, Verwerfen, Veröffentlichen\nHistorie stellt in den Entwurf zurück\nMetadaten in der Seitenleiste", 'image' => 'redaxo6-backend-inhalte.jpg', 'ratio' => '16:9', 'split' => 'media']],
                ['type' => 'cards', 'tunes' => ['background' => 'muted'], 'data' => [
                    'variant' => 'image', 'eyebrow' => 'Hell und dunkel', 'title' => 'Ein Backend, zwei Farbschemata',
                    'intro' => 'Das Backend folgt der Einstellung des Systems – oder jeder legt im eigenen Profil hell oder dunkel fest. Hier dasselbe Formular eines Blocks in beiden Varianten.',
                    'size' => 'l', 'ratio' => '16:9', 'more_label' => '', 'more_link' => '',
                    'items' => [
                        ['image' => 'redaxo6-backend-block-hell.jpg', 'eyebrow' => '', 'title' => 'Hell', 'text' => 'Block bearbeiten: Felder, Hinweise und Knöpfe im hellen Schema.', 'link_label' => '', 'link' => ''],
                        ['image' => 'redaxo6-backend-block-dunkel.jpg', 'eyebrow' => '', 'title' => 'Dunkel', 'text' => 'Dasselbe Formular im dunklen Schema – mit gedämpftem Grün für Bearbeiten-Bereiche.', 'link_label' => '', 'link' => ''],
                    ],
                ]],
                ['type' => 'media_text', 'data' => ['variant' => 'left', 'eyebrow' => 'Medienpool', 'title' => 'Der neue Medienpool',
                    'text' => '<p>Der Medienpool ist neu gebaut: links ein Kategoriebaum mit der Anzahl der Dateien und „Alle Medien“, oben Reiter je Dateiart, die Dateien als Liste oder Kacheln, dazu eine Suche, die auch Originalnamen und Beschreibungen findet. Er öffnet sich als Overlay statt in einem eigenen Fenster; Titel und Beschreibungen gibt es je Sprache.</p>',
                    'list' => "Kategoriebaum, Reiter je Dateiart, Liste oder Kacheln\nMehrere Dateien per Drag and Drop hochladen\nFokuspunkt für Bilder\nTitel und Alt-Text je Sprache", 'image' => 'redaxo6-backend-medienpool.jpg', 'ratio' => '16:9', 'split' => 'media']],
                ['type' => 'media_text', 'data' => ['variant' => 'right', 'eyebrow' => 'Linkmap', 'title' => 'Seiten wählen in zwei Spalten',
                    'text' => '<p>Auch die Linkmap kommt als Overlay: links die Kategorien, rechts die Artikel der gewählten Kategorie. Overlays lassen sich stapeln – etwa der Medienpool aus einem Formular in einem Overlay heraus.</p>',
                    'list' => '', 'image' => 'redaxo6-backend-linkmap.jpg', 'ratio' => '16:9', 'split' => 'media']],
                ['type' => 'media_text', 'data' => ['variant' => 'left', 'eyebrow' => 'Unterwegs', 'title' => 'Auch auf dem Telefon bedienbar',
                    'text' => '<p>Auf schmalen Bildschirmen klappt das Menü ein, Leisten werden zu Menüs, und Tabellen stellen ihre Zeilen untereinander dar. So lassen sich Struktur und Inhalte auch auf dem Telefon pflegen.</p>',
                    'list' => '', 'image' => 'redaxo6-backend-mobil.jpg', 'ratio' => '3:4', 'split' => 'text']],
                ['type' => 'features', 'tunes' => ['background' => 'muted'], 'data' => [
                    'variant' => 'icons', 'eyebrow' => 'Unter der Haube', 'title' => 'Was technisch neu ist', 'intro' => '', 'size' => 'm',
                    'items' => [
                        ['icon' => 'code', 'title' => 'Ohne Bootstrap und jQuery', 'text' => 'Eigene Komponenten mit eigenem JavaScript – seit dem Umbau Ende Oktober 2026 ohne Bootstrap, jQuery und Sass.', 'link_label' => '', 'link' => ''],
                        ['icon' => 'squares-four', 'title' => 'Komponenten statt Fragmente', 'text' => 'Kästen, Knöpfe, Hinweise, Tabellen und Raster sind Klassen mit eigener View – die Fragmente aus REDAXO 5 fallen vor 6.0 weg.', 'link_label' => '', 'link' => ''],
                        ['icon' => 'paint-brush', 'title' => 'Farben als CSS-Variablen', 'text' => 'Hell und dunkel aus denselben Variablen – AddOns nutzen sie und passen sich automatisch an.', 'link_label' => '', 'link' => ''],
                        ['icon' => 'app-window', 'title' => 'Overlays statt Popups', 'text' => 'Medienpool, Linkmap und andere Seiten öffnen sich in gestapelten Dialogen im selben Fenster.', 'link_label' => '', 'link' => ''],
                        ['icon' => 'shield-check', 'title' => 'Content-Security-Policy', 'text' => 'Die Backend-Seiten senden eine CSP: Skripte und Styles nur aus erlaubten Quellen.', 'link_label' => '', 'link' => ''],
                        ['icon' => 'fingerprint', 'title' => 'Anmelden mit Passkey', 'text' => 'Neben dem Passwort geht die Anmeldung auch mit Passkeys (WebAuthn).', 'link_label' => '', 'link' => ''],
                        ['icon' => 'puzzle-piece', 'title' => 'Übergang für AddOns', 'text' => 'AddOns mit Bootstrap-Markup können übergangsweise eine Kompatibilitätsschicht laden – sie entfällt mit REDAXO 7.', 'link_label' => '', 'link' => ''],
                    ],
                ]],
                ['type' => 'richtext', 'tunes' => ['background' => 'muted'], 'data' => [
                    'variant' => 'standard', 'eyebrow' => 'Für Entwickler', 'title' => 'Module und Formulare gestalten', 'intro' => '', 'meta' => '',
                    'measure' => 'normal', 'dropcap' => false, 'toc' => false, 'reveal' => 'off', 'scrollspy' => 'off',
                    'text' => '<p>Das Backend bringt fertige Elemente mit: Feldzeilen, Eingaben, Knöpfe, Kästen, Tabellen und ein Raster. Wer sie nutzt, muss fast nichts selbst gestalten – und bekommt hell, dunkel, Tastaturbedienung und Barrierefreiheit gleich mit.</p>'
                        . '<ul><li><strong>Am einfachsten:</strong> Felder als Attribute im Modul – das Formular kommt komplett vom Core.</li>'
                        . '<li><strong>Eigenes Markup:</strong> die Klassen des Cores (<code>rex-field</code>, <code>rex-input</code>, <code>rex-button</code> …) statt eigener.</li>'
                        . '<li><strong>Eigene Komponenten:</strong> mit eigenem Präfix und den Farb-Variablen des Cores (<code>--rex-color-…</code>).</li>'
                        . '<li><strong>Nicht:</strong> Klassen des Cores überschreiben, <code>style="…"</code>, Inline-Skripte oder <code>onclick</code> – die Content-Security-Policy blockiert sie.</li></ul>',
                ]],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => 'Felder als Attribute, eigene Anordnung', 'intro' => 'Ohne input() stehen alle Felder untereinander. Mit input() lassen sich einzelne Zeilen ins Raster setzen; $form->rest() gibt die übrigen aus.', 'note' => 'Weitere Helfer: $form->widget() (nur die Eingabe), $form->label() (nur das Label).',
                    'items' => [
                        $c('beModule', 'src/Module/HeroModule.php', 'php'),
                    ]]],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => 'Eigenes Markup mit den Klassen des Cores', 'intro' => 'So sieht das Markup aus, das der Core selbst erzeugt. Das Label steht immer über dem Feld.', 'note' => 'data-confirm fragt vor dem Absenden nach – ohne eigenes JavaScript.',
                    'items' => [
                        $c('beMarkup', 'Modul-Eingabe oder Backend-Seite', 'html'),
                    ]]],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => 'Kästen und Tabellen auf eigenen Seiten', 'intro' => '', 'note' => '',
                    'items' => [
                        $c('beSection', 'Backend-Seite eines AddOns', 'php'),
                    ]]],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => 'Eigene Komponente, eigene Dateien', 'intro' => 'Stile und Skripte kommen als Dateien ins Backend. Rundungen wie der Core: Felder und Kästen eckig, nur Knöpfe und Dialoge leicht gerundet.', 'note' => '',
                    'items' => [
                        $c('beCss', 'public/assets/project/backend.css', 'css'),
                        $c('beAssets', 'src/Project.php', 'php'),
                    ]]],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => 'JavaScript für Markup, das später kommt', 'intro' => 'Overlays und Wiederholgruppen fügen Markup nachträglich ein. Der Core meldet das mit dem Ereignis rex:ready am neuen Element – kein jQuery nötig.', 'note' => '',
                    'items' => [
                        $c('beJs', 'public/assets/project/backend.js', 'js'),
                    ]]],
                ['type' => 'faq', 'data' => [
                    'variant' => 'stacked', 'eyebrow' => 'Fragen', 'title' => 'Fragen zum neuen Backend', 'intro' => '',
                    'items' => [
                        ['q' => 'Ist das Backend fertig?', 'a' => '<p>Nein. Es entsteht im Branch 6.x von redaxo/core und ändert sich laufend. Diese Seite zeigt einen Zwischenstand.</p>'],
                        ['q' => 'Laufen meine AddOns aus REDAXO 5 im neuen Backend?', 'a' => '<p>AddOns müssen für REDAXO 6 ohnehin angepasst werden (Namespaces, Composer). Für Backend-Seiten mit Bootstrap-Markup gibt es übergangsweise eine Kompatibilitätsschicht; besser ist es, gleich die Komponenten des Cores zu nutzen.</p>'],
                        ['q' => 'Wo kann ich mitreden?', 'a' => '<p>Im Repository redaxo/core auf GitHub – mit Issues und Pull Requests gegen den Branch 6.x.</p>'],
                    ],
                ]],
                $cta('edit'),
            ],
        ],

        [
            'slug' => 'projekt', 'title' => 'Projekt anlegen', 'menu' => true, 'parent' => 'redaxo-6',
            'blocks' => [
                ['type' => 'hero', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'compact', 'eyebrow' => 'REDAXO 6',
                    'title' => 'Ein Projekt anlegen', 'text' => 'Composer, eine .env-Datei und zwei Konsolenbefehle – dann läuft REDAXO 6.']],
                ['type' => 'richtext', 'data' => ['variant' => 'standard', 'eyebrow' => '', 'title' => '', 'intro' => '', 'meta' => '',
                    'measure' => 'normal', 'dropcap' => false, 'toc' => false, 'reveal' => 'off', 'scrollspy' => 'off',
                    'text' => '<p class="t-warn"><strong>In Entwicklung:</strong> REDAXO 6 entsteht im Branch 6.x von redaxo/core. Die Beispiele entsprechen dem Stand vom Dezember 2026 – Namen und Details können sich bis zur Veröffentlichung noch ändern.</p><p>Voraussetzungen: PHP 8.5, Composer und eine MySQL- oder MariaDB-Datenbank. Der Webserver zeigt auf den Ordner <code>public</code>.</p>']],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => '1. Projekt holen', 'intro' => 'Das Projekt-Skelett redaxo/project holt den Core als Abhängigkeit. Solange es keine stabile Version gibt, ist :6.x-dev nötig.', 'note' => '',
                    'items' => [
                        $c('create', 'Terminal', 'bash'),
                    ]]],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => '2. Verbindung und Modus', 'intro' => 'Die Einstellungen kommen aus der Umgebung. Die Vorlage .env beschreibt alle Variablen; eigene Werte gehören in .env.local.', 'note' => 'Modi: dev (Entwicklung), live (öffentlich erreichbar) und hardened (wie live, zusätzlich gehärtet).',
                    'items' => [
                        $c('env', '.env.local', 'env'),
                    ]]],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => '3. Einrichten', 'intro' => 'Die Einrichtung geht ganz ohne Browser.', 'note' => '',
                    'items' => [
                        $c('setup', 'Terminal', 'bash'),
                    ]]],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => 'So sieht das Projekt aus', 'intro' => '', 'note' => '',
                    'items' => [
                        $c('tree', 'Ordner', 'text'),
                    ]]],
                $cta('dev'),
            ],
        ],

        [
            'slug' => 'module-templates', 'title' => 'Module und Templates', 'menu' => true, 'parent' => 'redaxo-6',
            'blocks' => [
                ['type' => 'hero', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'compact', 'eyebrow' => 'REDAXO 6',
                    'title' => 'Module und Templates als Klassen', 'text' => 'Kein PHP-Code mehr in der Datenbank: Module und Templates liegen im Projekt, versioniert wie jeder andere Code.']],
                ['type' => 'richtext', 'data' => ['variant' => 'standard', 'eyebrow' => '', 'title' => '', 'intro' => '', 'meta' => '',
                    'measure' => 'normal', 'dropcap' => false, 'toc' => false, 'reveal' => 'off', 'scrollspy' => 'off',
                    'text' => '<p class="t-warn"><strong>In Entwicklung:</strong> REDAXO 6 entsteht im Branch 6.x von redaxo/core. Die Beispiele entsprechen dem Stand vom Dezember 2026 – Namen und Details können sich bis zur Veröffentlichung noch ändern.</p><p>Ein Modul erbt von <code>Module</code> und trägt das Attribut <code>#[AsModule]</code>. Seine Felder sind Eigenschaften mit Feldtypen als Attributen – daraus baut REDAXO das Formular im Backend, speichert die Werte als JSON im Slice und füllt die Eigenschaften für die Ausgabe. REDAXO findet die Klassen von selbst.</p>']],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => 'Ein Modul', 'intro' => 'Text, Textarea, Bild aus dem Medienpool und ein Link auf einen Artikel.', 'note' => 'Weitere Feldtypen: Number, Email, Url, Checkbox, Choice, DatePicker, Collection (Wiederholgruppe) …',
                    'items' => [
                        $c('module', 'src/Module/TeaserModule.php', 'php'),
                    ]]],
                ['type' => 'code', 'data' => ['eyebrow' => 'Statt MBlock', 'title' => 'Wiederholgruppen mit Collection', 'intro' => 'Ein Feld des Cores für Listen von Einträgen: Jeder Eintrag ist ein Objekt einer kleinen Klasse mit eigenen Feldern.', 'note' => 'Gespeichert wird eine Liste der Werte je Feldschlüssel in der Spalte data des Slices.',
                    'items' => [
                        $c('mcollection', 'src/Module/SliderModule.php', 'php'),
                        $c('mslide', 'src/Module/Slide.php', 'php'),
                    ]]],
                ['type' => 'richtext', 'data' => ['variant' => 'standard', 'eyebrow' => '', 'title' => 'Was Collection gegenüber MBlock bringt', 'intro' => '', 'meta' => '',
                    'measure' => 'normal', 'dropcap' => false, 'toc' => false, 'reveal' => 'off', 'scrollspy' => 'off',
                    'text' => '<ul><li><strong>Kein Zusatz-AddOn:</strong> <code>Collection</code> gehört zum Core – Felder, Formular, Speichern und Prüfen wie bei jedem anderen Feld.</li><li><strong>Felder des Cores je Eintrag:</strong> Text, Auswahl, Bild, Seite, Datum … mit Pflichtfeldern und Längen. Ist ein Eintrag ungültig, zeigt das Formular den Fehler am Eintrag.</li><li><strong>Werte als Objekte:</strong> <code>$this->slides</code> ist eine Liste von <code>Slide</code> – mit <code>?Media</code> und <code>?Article</code> statt Dateinamen und IDs aus einem JSON.</li><li><strong>Verweise inklusive:</strong> Bilder und Seiten in den Einträgen kennt der Core – Löschschutz im Medienpool und „Verwendet in“ funktionieren.</li><li><strong>Hinzufügen, sortieren, entfernen</strong> mit <code>min</code> und <code>max</code>, per Tastatur bedienbar. Mit fluid auch in der Seitenleiste auf der Website.</li></ul><p><strong>Umstieg von MBlock:</strong> MBlock speichert die Einträge als JSON in einem <code>REX_VALUE</code>. <code>Collection</code> speichert eine Liste von Einträgen mit Werten je Feldschlüssel in der Spalte <code>data</code> des Slices – die alten Daten lassen sich deshalb mit einem kleinen Skript übernehmen: Schlüssel der MBlock-Felder auf die Eigenschaften der Eintragsklasse abbilden.</p>']],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => 'Ein Template mit zwei Inhaltsbereichen', 'intro' => 'Das Template legt fest, welche Inhaltsbereiche es gibt und welche Module darin erlaubt sind. Das Markup steht in einer View-Datei daneben.', 'note' => '',
                    'items' => [
                        $c('template', 'src/Template/PageTemplate.php', 'php'),
                        $c('view', 'src/Template/PageTemplate.view.php', 'php'),
                    ]]],
                ['type' => 'code', 'data' => ['eyebrow' => 'Mit fluid', 'title' => 'Eigenes Template mit den Elementen von fluid', 'intro' => 'Zwei Zeilen genügen: KitHead schreibt Titel, SEO-Angaben, Styles und Skripte des Kits – erst wenn die Seite fertig ist, also nur für die Elemente, die sie wirklich nutzt.', 'note' => 'Ohne KitHead funktionieren Bearbeiten auf der Website und normale Module trotzdem.',
                    'items' => [
                        $c('kithead', 'src/Template/PageTemplate.view.php', 'php'),
                    ]]],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => 'Standard-Template festlegen', 'intro' => 'Die Klasse Project ist der Einstieg ins eigene Projekt – für Konfiguration, Start und eigene Tabellen.', 'note' => '',
                    'items' => [
                        $c('project', 'src/Project.php', 'php'),
                    ]]],
                $cta('dev'),
            ],
        ],

        [
            'slug' => 'yform', 'title' => 'YForm', 'menu' => true, 'parent' => 'redaxo-6', 'requires' => 'yform',
            'blocks' => [
                ['type' => 'hero', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'compact', 'eyebrow' => 'REDAXO 6',
                    'title' => 'YForm: Tabellen als Klassen', 'text' => 'Tabellen, Felder und Listen stehen im Projekt – migrate legt die Tabellen an, das Backend zeigt sie unter „Daten“.']],
                ['type' => 'richtext', 'data' => ['variant' => 'standard', 'eyebrow' => '', 'title' => '', 'intro' => '', 'meta' => '',
                    'measure' => 'normal', 'dropcap' => false, 'toc' => false, 'reveal' => 'off', 'scrollspy' => 'off',
                    'text' => '<p class="t-warn"><strong>In Entwicklung:</strong> REDAXO 6 entsteht im Branch 6.x von redaxo/core. Die Beispiele entsprechen dem Stand vom Dezember 2026 – Namen und Details können sich bis zur Veröffentlichung noch ändern.</p><p>YForm 6 ist noch nicht stabil und kommt bis dahin direkt von GitHub. Eine Tabelle ist eine Klasse mit <code>#[AsTable]</code>; ihre Felder liefert <code>fields()</code>, die Spalten der Liste im Backend <code>list()</code>.</p>']],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => 'YForm installieren', 'intro' => '', 'note' => '',
                    'items' => [
                        $c('yrequire', 'Terminal', 'bash'),
                    ]]],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => 'Eine Tabelle', 'intro' => '', 'note' => 'filterable() zeigt ein Feld in der Suche neben der Liste im Backend – ohne filterable() gibt es dort keine Suche.',
                    'items' => [
                        $c('ytable', 'src/YForm/EventTable.php', 'php'),
                    ]]],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => 'Daten abfragen', 'intro' => 'Abfragen beginnen bei der Tabellenklasse. Datumsfelder liefern DateTimeImmutable.', 'note' => '',
                    'items' => [
                        $c('yquery', 'Template oder Modul', 'php'),
                    ]]],
                $cta('data'),
            ],
        ],

        [
            'slug' => 'navigation', 'title' => 'Navigation', 'menu' => true, 'parent' => 'redaxo-6',
            'blocks' => [
                ['type' => 'hero', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'compact', 'eyebrow' => 'REDAXO 6',
                    'title' => 'Navigation als Baum', 'text' => 'Menüs, Seitennavigation, Brotkrumen und strukturierte Daten – mit nav, dem Nachfolger von navigation_array.']],
                ['type' => 'richtext', 'data' => ['variant' => 'standard', 'eyebrow' => '', 'title' => '', 'intro' => '', 'meta' => '',
                    'measure' => 'normal', 'dropcap' => false, 'toc' => false, 'reveal' => 'off', 'scrollspy' => 'off',
                    'text' => '<p class="t-warn"><strong>In Entwicklung:</strong> REDAXO 6 entsteht im Branch 6.x von redaxo/core. Die Beispiele entsprechen dem Stand vom Dezember 2026 – Namen und Details können sich bis zur Veröffentlichung noch ändern.</p><p>Das AddOn <a href="https://github.com/KLXM/nav">nav</a> ist der Nachfolger von navigation_array für REDAXO 6: <code>Nav</code> liefert die Struktur als typisierte Einträge (<code>NavItem</code>: label, url, active, current, children …) und Werkzeuge, sie aufzulösen – <code>walk()</code>, <code>flatten()</code>, <code>branch()</code>, <code>siblings()</code>, Brotkrumen. Die Ausgabe ist dein Code. Offline-Kategorien, solche ohne Recht und – mit yrewrite – die anderen Domains fehlen; Datensätze mit Detailseite können als Einträge unter ihrer Übersicht stehen. fluid baut sein Menü selbst damit.</p>']],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => 'nav installieren', 'intro' => '', 'note' => '',
                    'items' => [
                        $c('navInstall', 'Terminal', 'bash'),
                    ]]],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => 'Menü, Brotkrumen und JSON-LD', 'intro' => '', 'note' => 'Optionen: start, depth, activeOnly, ignoreOffline, exclude, filter, data, articles, languageId, hidden. Werkzeuge: items(), walk(), flatten(), find(), branch(), siblings(), prev(), next(), breadcrumb(), jsonLd(), toArray(); einfache Ausgaben NavMenu und NavBreadcrumb.',
                    'items' => [
                        $c('nav', 'Template', 'php'),
                    ]]],
                $cta('r6'),
            ],
        ],

        // ------------------------------------------------------------------ KLXM AddOns: overview and one page per addon
        [
            'slug' => 'klxm-addons', 'title' => 'KLXM AddOns', 'menu' => true,
            'blocks' => [
                ['type' => 'hero', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'compact', 'eyebrow' => 'Open Source · MIT', 'title' => 'KLXM AddOns für REDAXO 6', 'text' => 'Neunzehn AddOns aus einer Hand: fluid und alles, was eine Website braucht. Die meisten laufen in jedem REDAXO-6-Projekt – auch ohne fluid.']],
                ['type' => 'richtext', 'data' => ['variant' => 'standard', 'eyebrow' => '', 'title' => '', 'intro' => '', 'meta' => '', 'measure' => 'normal', 'dropcap' => false, 'toc' => false, 'reveal' => 'off', 'scrollspy' => 'off', 'text' => '<p class="t-warn"><strong>In Entwicklung:</strong> REDAXO 6 entsteht noch, die AddOns sind Betas. Installation mit Composer, Quellcode und Doku auf GitHub, alles unter MIT-Lizenz.</p><p>Diese Website läuft selbst mit ihnen – vieles, was hier zu sehen ist, lässt sich nach „Demo starten“ gleich ausprobieren.</p>']],
                ['type' => 'features', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'cards', 'eyebrow' => 'Bearbeiten auf der Website', 'title' => 'fluid und seine Familie', 'intro' => 'Der Kern, das volle Paket, ein Demo-Modus und ein Beispiel-Kit zum Nachbauen.', 'size' => 'm', 'items' => [['icon' => 'pencil-simple', 'title' => 'fluid (Kern)', 'text' => 'Bearbeiten direkt auf der Website: Texte, Elemente, Layout und Design dort, wo Besucher die Seite sehen.', 'link_label' => 'Ansehen', 'link' => '/addon-fluid'], ['icon' => 'squares-four', 'title' => 'fluid_plus', 'text' => 'Das vollständige fluid: komplette Websites aus fertigen Elementen, ohne eigene Module.', 'link_label' => 'Ansehen', 'link' => '/addon-fluid-plus'], ['icon' => 'play-circle', 'title' => 'fluid_demo', 'text' => 'Demo-Modus für fluid: Besucher probieren das Bearbeiten aus – gespeichert wird nichts.', 'link_label' => 'Ansehen', 'link' => '/addon-fluid-demo'], ['icon' => 'book-open', 'title' => 'fluid_kit_bulma', 'text' => 'Beispiel-Kit für Einsteiger: ein komplettes eigenes Kit mit dem CSS-Framework Bulma.', 'link_label' => 'Ansehen', 'link' => '/addon-fluid-kit-bulma']]]],
                ['type' => 'features', 'data' => ['variant' => 'cards', 'eyebrow' => 'Inhalte und Medien', 'title' => 'Texte, Bilder, Videos', 'intro' => 'Für die Redaktion: Editor, Bild- und Video-Bearbeitung, Player, Alternativtexte und Glossar – im Backend und mit fluid auf der Website.', 'size' => 'm', 'items' => [['icon' => 'text-t', 'title' => 'tiptap', 'text' => 'WYSIWYG- und Markdown-Editor auf Basis von TipTap – im Backend, in Collections und auf der Website.', 'link_label' => 'Ansehen', 'link' => '/addon-tiptap'], ['icon' => 'image', 'title' => 'image_editor', 'text' => 'Zerstörungsfreie Bildbearbeitung: zuschneiden, drehen, entzerren, Ausschnitt je Bildformat.', 'link_label' => 'Ansehen', 'link' => '/addon-image-editor'], ['icon' => 'film-slate', 'title' => 'video_editor', 'text' => 'Videos im Medienpool analysieren, für das Web optimieren, schneiden, Poster und Untertitel setzen.', 'link_label' => 'Ansehen', 'link' => '/addon-video-editor'], ['icon' => 'play-circle', 'title' => 'videojs', 'text' => 'Video- und Audio-Player mit Video.js 10 – Medienpool, HLS, YouTube und Vimeo mit derselben Bedienung.', 'link_label' => 'Ansehen', 'link' => '/addon-videojs'], ['icon' => 'image-square', 'title' => 'meta_extras', 'text' => 'Alternativtext je Sprache und „dekorativ“ für Bilder im Medienpool – eine Regel für alle AddOns.', 'link_label' => 'Ansehen', 'link' => '/addon-meta-extras'], ['icon' => 'book-open', 'title' => 'glossary', 'text' => 'Glossar für REDAXO 6: Begriffe werden im Text automatisch markiert und beim Darüberfahren erklärt.', 'link_label' => 'Ansehen', 'link' => '/addon-glossary']]]],
                ['type' => 'features', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'cards', 'eyebrow' => 'Website und Technik', 'title' => 'Suche, Adressen, Datenschutz', 'intro' => 'Was jede Website braucht: Suche, Adressen und SEO, Navigation, Karten, Einwilligung, Schriften vom eigenen Server, PDF und schnelle Wege durchs Backend.', 'size' => 'm', 'items' => [['icon' => 'magnifying-glass', 'title' => 'search', 'text' => 'Website-Suche mit Tippfehler-Toleranz – ohne externen Dienst, Index je Sprache als SQLite-Datei.', 'link_label' => 'Ansehen', 'link' => '/addon-search'], ['icon' => 'signpost', 'title' => 'routes', 'text' => 'Ergänzt yrewrite um GEO, Weiterleitungen, Kurzlinks, 404-Protokoll, IndexNow und eine Anmeldung für alle Domains.', 'link_label' => 'Ansehen', 'link' => '/addon-routes'], ['icon' => 'list-bullets', 'title' => 'nav', 'text' => 'Navigation als Baum typisierter Einträge – mit Werkzeugen zum Auflösen, das Markup bleibt eigener Code.', 'link_label' => 'Ansehen', 'link' => '/addon-nav'], ['icon' => 'map-pin', 'title' => 'maps', 'text' => 'Vektorkarten mit MapLibre GL – ohne API-Key, ohne Cookies, alle Anfragen über den eigenen Server.', 'link_label' => 'Ansehen', 'link' => '/addon-maps'], ['icon' => 'cookie', 'title' => 'consent_kit', 'text' => 'Cookie-Einwilligung mit geprüften Dienstvorlagen, 2-Klick-Platzhaltern und CSP ohne Inline-Code.', 'link_label' => 'Ansehen', 'link' => '/addon-consent-kit'], ['icon' => 'text-aa', 'title' => 'fonts', 'text' => 'Google Fonts und eigene Schriften selbst gehostet – Browser haben nie Kontakt zu Google.', 'link_label' => 'Ansehen', 'link' => '/addon-fonts'], ['icon' => 'shield-check', 'title' => 'proxy', 'text' => 'Zentraler Proxy für externe Inhalte: Der Browser der Besucher spricht nur mit dem eigenen Server.', 'link_label' => 'Ansehen', 'link' => '/addon-proxy'], ['icon' => 'file-pdf', 'title' => 'pdf', 'text' => 'PDF-Dokumente aus HTML mit dompdf – sicher voreingestellt und für SVG gemacht.', 'link_label' => 'Ansehen', 'link' => '/addon-pdf'], ['icon' => 'magnifying-glass', 'title' => 'quickbar', 'text' => 'Befehlspalette für das Backend: mit ⌘K/Strg+K live über Seiten, Struktur, Medien und mehr suchen.', 'link_label' => 'Ansehen', 'link' => '/addon-quickbar']]]],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => 'Installation', 'intro' => 'Jedes AddOn ist ein eigenes Composer-Paket.', 'note' => 'Neue AddOns erscheinen nach „php bin/console cache:clear“ im Backend.', 'items' => [['file' => 'Terminal', 'lang' => 'bash', 'code' => 'composer require klxm/search klxm/routes klxm/maps
php bin/console migrate']]]],
            ],
        ],

        [
            'slug' => 'addon-fluid', 'title' => 'fluid (Kern)', 'menu' => true, 'parent' => 'klxm-addons',
            'blocks' => [
                ['type' => 'hero', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'compact', 'eyebrow' => 'REDAXO 6 AddOn · klxm/fluid', 'title' => 'fluid', 'text' => 'Bearbeiten direkt auf der Website: Texte, Elemente, Layout und Design dort, wo Besucher die Seite sehen.']],
                ['type' => 'media_text', 'data' => ['variant' => 'right', 'eyebrow' => 'Überblick', 'title' => 'Was fluid kann', 'text' => '<p>fluid ist der Kern: Texte, Elemente und Layout werden direkt auf der Website bearbeitet, über eine Leiste oben auf der Seite. Unter der Haube bleibt alles REDAXO – jedes Element ist ein Slice mit Arbeitsversion, Rechten und Historie des Cores. Eigene Module und Templates bleiben erhalten; eigene Elemente sind Module mit Feld-Attributen.</p>', 'list' => 'Texte direkt auf der Seite ändern, mit schwebender Leiste (TipTap)
Elemente einfügen, verschieben, verdoppeln, online/offline schalten
Entwurf und Veröffentlichen, Versionen mit Vorschau, Vergleich und Wiederherstellen
Seitenbaum, neue Seiten aus Vorlagen, Adressen und SEO über yrewrite
Design-Editor für Farben, Schriften und Formen mit Kontrastprüfung
Mehrsprachigkeit und Rollen über die Modulrechte von REDAXO', 'button_label' => 'GitHub', 'button_link' => 'https://github.com/KLXM/fluid', 'button2_label' => 'Packagist', 'button2_link' => 'https://packagist.org/packages/klxm/fluid', 'image' => 'addon-fluid-1.jpg', 'ratio' => '4:3', 'split' => 'even', 'valign' => 'center']],
                ['type' => 'gallery', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'grid', 'eyebrow' => 'Screenshots', 'title' => 'So sieht es aus', 'intro' => '', 'images' => [['image' => 'addon-fluid-1.jpg', 'caption' => 'Design-Leiste: Vorlagen direkt auf der Seite wechseln'], ['image' => 'addon-fluid-2.jpg', 'caption' => 'Element gewählt, rechts die Seitenleiste mit seinen Feldern'], ['image' => 'addon-fluid-3.jpg', 'caption' => 'Im Backend: Layout mit Spalten – echte Slices']], 'columns' => '3', 'ratio' => '4:3', 'captions' => true, 'lightbox' => true]],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => 'Installation', 'intro' => '', 'note' => 'Voraussetzungen: REDAXO 6, PHP 8.5, tiptap; optional yrewrite, YForm', 'items' => [['file' => 'Terminal', 'lang' => 'bash', 'code' => 'composer require klxm/fluid
php bin/console migrate']]]],
            ],
        ],

        [
            'slug' => 'addon-fluid-plus', 'title' => 'fluid_plus', 'menu' => true, 'parent' => 'klxm-addons',
            'blocks' => [
                ['type' => 'hero', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'compact', 'eyebrow' => 'REDAXO 6 AddOn · klxm/fluid_plus', 'title' => 'fluid_plus', 'text' => 'Das vollständige fluid: komplette Websites aus fertigen Elementen, ohne eigene Module.']],
                ['type' => 'media_text', 'data' => ['variant' => 'right', 'eyebrow' => 'Überblick', 'title' => 'Was fluid_plus kann', 'text' => '<p>fluid plus setzt auf fluid auf und bringt alles für vollständige Websites mit. Herzstück ist das Kit „NativeCSS“ mit rund 30 Elementen und Design-Vorlagen. Dazu kommen Formulare und Datenlisten mit YForm, News, Suche, Glossar und Diagramme – so wie auf fluid.klxm.de.</p>', 'list' => 'Kit „NativeCSS“ mit rund 30 Elementen, von Text + Bild bis Video & Audio
Formulare zum Zusammenklicken, auch in Schritten, mit Postfach für Anfragen
Datenlisten als Karten, Liste oder Tabelle mit eigener Adresse je Eintrag
News als Seiten oder Datensätze, mit Schlagworten und RSS
Suche mit Tippfehler-Toleranz, Glossar und Diagramme (ECharts)
Knopf „Darstellung“ für Besucher: Farbschema, Kontrast, Schriftgröße', 'button_label' => 'GitHub', 'button_link' => 'https://github.com/KLXM/fluid_plus', 'button2_label' => 'Packagist', 'button2_link' => 'https://packagist.org/packages/klxm/fluid_plus', 'image' => 'addon-fluid-plus-1.jpg', 'ratio' => '4:3', 'split' => 'even', 'valign' => 'center']],
                ['type' => 'gallery', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'grid', 'eyebrow' => 'Screenshots', 'title' => 'So sieht es aus', 'intro' => '', 'images' => [['image' => 'addon-fluid-plus-1.jpg', 'caption' => 'Elemente aus dem Kit NativeCSS'], ['image' => 'addon-fluid-plus-2.jpg', 'caption' => 'Formular in Schritten mit YForm'], ['image' => 'addon-fluid-plus-3.jpg', 'caption' => 'News: Übersicht mit Aufmacher und Schlagworten']], 'columns' => '3', 'ratio' => '4:3', 'captions' => true, 'lightbox' => true]],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => 'Installation', 'intro' => '', 'note' => 'Voraussetzungen: REDAXO 6, PHP 8.5, fluid, yrewrite, YForm 6 (weitere KLXM-AddOns kommen mit)', 'items' => [['file' => 'Terminal', 'lang' => 'bash', 'code' => 'composer require klxm/fluid_plus
php bin/console migrate']]]],
            ],
        ],

        [
            'slug' => 'addon-fluid-demo', 'title' => 'fluid_demo', 'menu' => true, 'parent' => 'klxm-addons',
            'blocks' => [
                ['type' => 'hero', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'compact', 'eyebrow' => 'REDAXO 6 AddOn · klxm/fluid_demo', 'title' => 'fluid_demo', 'text' => 'Demo-Modus für fluid: Besucher probieren das Bearbeiten aus – gespeichert wird nichts.']],
                ['type' => 'media_text', 'data' => ['variant' => 'right', 'eyebrow' => 'Überblick', 'title' => 'Was fluid_demo kann', 'text' => '<p>fluid_demo macht aus einer fluid-Website eine Demo zum Ausprobieren. Besucher starten per Knopf „Demo starten“ und bearbeiten die Seiten ohne Anmeldung. Die Änderungen bleiben nur im eigenen Browser, gedacht für Vorführungen, Schulungen und öffentliche Demo-Websites.</p>', 'list' => 'Start per Knopf mit Bot-Prüfung, ohne Dienste und Cookies Dritter
Bearbeiten wie echt: Texte, Elemente einfügen, verschieben, löschen
Jede Gast-Anfrage läuft in einer Transaktion, die zurückgerollt wird
Gäste sehen nur die veröffentlichte Fassung, nie Entwürfe
Rechte wie ein gewählter Benutzer ohne Admin-Rechte
Begrenzung je IP, „Zurücksetzen“ und „Demo beenden“ jederzeit', 'button_label' => 'GitHub', 'button_link' => 'https://github.com/KLXM/fluid_demo', 'button2_label' => 'Packagist', 'button2_link' => 'https://packagist.org/packages/klxm/fluid_demo', 'image' => 'addon-fluid-demo-1.jpg', 'ratio' => '4:3', 'split' => 'even', 'valign' => 'center']],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => 'Installation', 'intro' => '', 'note' => 'Voraussetzungen: REDAXO 6, PHP 8.5, fluid und fluid plus', 'items' => [['file' => 'Terminal', 'lang' => 'bash', 'code' => 'composer require klxm/fluid_demo
php bin/console migrate']]]],
            ],
        ],

        [
            'slug' => 'addon-fluid-kit-bulma', 'title' => 'fluid_kit_bulma', 'menu' => true, 'parent' => 'klxm-addons',
            'blocks' => [
                ['type' => 'hero', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'compact', 'eyebrow' => 'REDAXO 6 AddOn · klxm/fluid_kit_bulma', 'title' => 'fluid_kit_bulma', 'text' => 'Beispiel-Kit für Einsteiger: ein komplettes eigenes Kit mit dem CSS-Framework Bulma.']],
                ['type' => 'media_text', 'data' => ['variant' => 'right', 'eyebrow' => 'Überblick', 'title' => 'Was fluid_kit_bulma kann', 'text' => '<p>Ein komplettes eigenes Kit für fluid mit Bulma – klein, kommentiert, zum Nachbauen. Es zeigt: Ein Element ist ein Modul, Felder und output() in einer Klasse. Das Kit braucht nur fluid, nicht fluid plus.</p>', 'list' => 'Template, zwölf Elemente und Design-Werte
Elemente in Lese-Reihenfolge, vom kleinsten Hinweis bis zum Formular
Galerie, Karten, Fragen & Antworten, Spalten und mehr
Anleitung in acht Schritten auf bulma.fluid.klxm.de
Als eigene Website mit Beispielinhalten per Konsolenbefehl', 'button_label' => 'GitHub', 'button_link' => 'https://github.com/KLXM/fluid_kit_bulma', 'button2_label' => 'Packagist', 'button2_link' => 'https://packagist.org/packages/klxm/fluid_kit_bulma', 'image' => 'addon-fluid-kit-bulma-1.jpg', 'ratio' => '4:3', 'split' => 'even', 'valign' => 'center']],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => 'Installation', 'intro' => '', 'note' => 'Voraussetzungen: REDAXO 6, PHP 8.5, fluid; optional yrewrite, YForm, image_editor', 'items' => [['file' => 'Terminal', 'lang' => 'bash', 'code' => 'composer require klxm/fluid_kit_bulma
php bin/console migrate']]]],
            ],
        ],

        [
            'slug' => 'addon-tiptap', 'title' => 'tiptap', 'menu' => true, 'parent' => 'klxm-addons',
            'blocks' => [
                ['type' => 'hero', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'compact', 'eyebrow' => 'REDAXO 6 AddOn · klxm/tiptap', 'title' => 'tiptap', 'text' => 'WYSIWYG- und Markdown-Editor auf Basis von TipTap – im Backend, in Collections und auf der Website.']],
                ['type' => 'media_text', 'data' => ['variant' => 'right', 'eyebrow' => 'Überblick', 'title' => 'Was tiptap kann', 'text' => '<p>Ein Text-Editor für REDAXO 6 auf Basis von TipTap (ProseMirror). Profile entstehen per Klick im Builder oder als PHP-Klasse, versioniert mit dem Projekt. Im Inline-Modus wird ein Element der Seite selbst zum Editor – so arbeitet fluid.</p>', 'list' => 'Markdown oder HTML je Profil, Quelltext mit Auszeichnung
Toolbar-Builder per Drag & Drop, Import und Export als JSON
Linkmap, Medienpool und Links auf YForm-Datensätze
Formate als CSS-Klassen, ohne style-Attribute (CSP-tauglich)
YouTube und Vimeo mit 2-Klick-Platzhalter, lokale Videos
Erweiterbar: AddOns melden Werkzeuge, Profile und Formate an', 'button_label' => 'GitHub', 'button_link' => 'https://github.com/KLXM/tiptap', 'button2_label' => 'Packagist', 'button2_link' => 'https://packagist.org/packages/klxm/tiptap', 'image' => 'addon-tiptap-1.jpg', 'ratio' => '4:3', 'split' => 'even', 'valign' => 'center']],
                ['type' => 'gallery', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'grid', 'eyebrow' => 'Screenshots', 'title' => 'So sieht es aus', 'intro' => '', 'images' => [['image' => 'addon-tiptap-1.jpg', 'caption' => 'Der Editor mit Werkzeugleiste'], ['image' => 'addon-tiptap-2.jpg', 'caption' => 'Inline: die Seite selbst wird zum Editor'], ['image' => 'addon-tiptap-3.jpg', 'caption' => 'Toolbar-Builder für Profile']], 'columns' => '3', 'ratio' => '4:3', 'captions' => true, 'lightbox' => true]],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => 'Installation', 'intro' => '', 'note' => 'Voraussetzungen: REDAXO 6, PHP 8.5; läuft auch ohne fluid', 'items' => [['file' => 'Terminal', 'lang' => 'bash', 'code' => 'composer require klxm/tiptap
php bin/console migrate']]]],
            ],
        ],

        [
            'slug' => 'addon-image-editor', 'title' => 'image_editor', 'menu' => true, 'parent' => 'klxm-addons',
            'blocks' => [
                ['type' => 'hero', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'compact', 'eyebrow' => 'REDAXO 6 AddOn · klxm/image_editor', 'title' => 'image_editor', 'text' => 'Zerstörungsfreie Bildbearbeitung: zuschneiden, drehen, entzerren, Ausschnitt je Bildformat.']],
                ['type' => 'media_text', 'data' => ['variant' => 'right', 'eyebrow' => 'Überblick', 'title' => 'Was image_editor kann', 'text' => '<p>Bilder werden im Medienpool und mit fluid direkt auf der Website bearbeitet. Das Original bleibt unverändert, gespeichert werden nur die Schritte. Für Formate wie 16:9, 4:3, 1:1 oder 4:5 lässt sich der sichtbare Ausschnitt einzeln festlegen.</p>', 'list' => 'Zuschneiden, Drehen, Spiegeln, Ausrichten und Entzerren
Anpassen: Effekte, Sättigung, Helligkeit, Kontrast, Schärfe
Fokuspunkt und Einpassen mit unscharfem Hintergrund oder Farbe
Eigener Ausschnitt je Bildformat, sonst um den Fokuspunkt
Ausgabe mit srcset, Alt-Text und AVIF/WebP über den Media Manager', 'button_label' => 'GitHub', 'button_link' => 'https://github.com/KLXM/image_editor', 'button2_label' => 'Packagist', 'button2_link' => 'https://packagist.org/packages/klxm/image_editor', 'image' => 'addon-image-editor-1.jpg', 'ratio' => '4:3', 'split' => 'even', 'valign' => 'center']],
                ['type' => 'gallery', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'grid', 'eyebrow' => 'Screenshots', 'title' => 'So sieht es aus', 'intro' => '', 'images' => [['image' => 'addon-image-editor-1.jpg', 'caption' => 'Zuschneiden, Drehen und Anpassen – das Original bleibt'], ['image' => 'addon-image-editor-2.jpg', 'caption' => 'Bearbeiten direkt im Medienpool']], 'columns' => '2', 'ratio' => '4:3', 'captions' => true, 'lightbox' => true]],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => 'Installation', 'intro' => '', 'note' => 'Voraussetzungen: REDAXO 6, PHP 8.5 mit GD; optional Imagick; läuft auch ohne fluid', 'items' => [['file' => 'Terminal', 'lang' => 'bash', 'code' => 'composer require klxm/image_editor
php bin/console migrate']]]],
            ],
        ],

        [
            'slug' => 'addon-video-editor', 'title' => 'video_editor', 'menu' => true, 'parent' => 'klxm-addons',
            'blocks' => [
                ['type' => 'hero', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'compact', 'eyebrow' => 'REDAXO 6 AddOn · klxm/video_editor', 'title' => 'video_editor', 'text' => 'Videos im Medienpool analysieren, für das Web optimieren, schneiden, Poster und Untertitel setzen.']],
                ['type' => 'media_text', 'data' => ['variant' => 'right', 'eyebrow' => 'Überblick', 'title' => 'Was video_editor kann', 'text' => '<p>Der Video-Editor bearbeitet Videos direkt im Medienpool, mit ffmpeg und als Aufträge im Hintergrund. Eine Analyse bewertet die Web-Tauglichkeit und schlägt passende Vorlagen vor. Mit fluid plus stehen Web-Fassungen, Poster und Untertitel im Element „Video“ bereit.</p>', 'list' => 'Analyse mit Bewertung der Web-Tauglichkeit von 0 bis 100
Vorlagen: Web 1080p, 720p, 480p, WebM, Archiv, Ton entfernen
Schneiden auf der Zeitleiste, schnell oder bildgenau
Poster auf das Bild genau wählen
Untertitel und Kapitel mit Live-Vorschau, Import von VTT und SRT
Rechte in drei Stufen: ansehen, bearbeiten, Original ersetzen', 'button_label' => 'GitHub', 'button_link' => 'https://github.com/KLXM/video_editor', 'button2_label' => 'Packagist', 'button2_link' => 'https://packagist.org/packages/klxm/video_editor', 'image' => 'addon-video-editor-1.jpg', 'ratio' => '4:3', 'split' => 'even', 'valign' => 'center']],
                ['type' => 'gallery', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'grid', 'eyebrow' => 'Screenshots', 'title' => 'So sieht es aus', 'intro' => '', 'images' => [['image' => 'addon-video-editor-1.jpg', 'caption' => 'Panel im Medienpool mit Bewertung der Web-Tauglichkeit'], ['image' => 'addon-video-editor-2.jpg', 'caption' => 'Schneiden auf der Zeitleiste'], ['image' => 'addon-video-editor-3.jpg', 'caption' => 'Untertitel mit Live-Vorschau']], 'columns' => '3', 'ratio' => '4:3', 'captions' => true, 'lightbox' => true]],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => 'Installation', 'intro' => '', 'note' => 'Voraussetzungen: REDAXO 6, PHP 8.5, ffmpeg und ffprobe ab 4.4; läuft auch ohne fluid', 'items' => [['file' => 'Terminal', 'lang' => 'bash', 'code' => 'composer require klxm/video_editor
php bin/console migrate']]]],
            ],
        ],

        [
            'slug' => 'addon-videojs', 'title' => 'videojs', 'menu' => true, 'parent' => 'klxm-addons',
            'blocks' => [
                ['type' => 'hero', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'compact', 'eyebrow' => 'REDAXO 6 AddOn · klxm/videojs', 'title' => 'videojs', 'text' => 'Video- und Audio-Player mit Video.js 10 – Medienpool, HLS, YouTube und Vimeo mit derselben Bedienung.']],
                ['type' => 'media_text', 'data' => ['variant' => 'right', 'eyebrow' => 'Überblick', 'title' => 'Was videojs kann', 'text' => '<p>Player für Video und Audio auf dem gemeinsamen Kern klxm/videojs_base. In fluid plus spielt das Element „Video &amp; Audio“ damit, Farben und Ecken kommen aus dem Kit. Ohne fluid gibt es ein Modul und eine PHP-API.</p>', 'list' => 'Video, Audio und HLS aus dem Medienpool, YouTube und Vimeo per Adresse
YouTube und Vimeo laden nie vor einem Klick, mit consent_kit hinter 2-Klick-Platzhalter
Mit video_editor: Webfassungen, Standbild, Untertitel und Kapitel automatisch
Barrierefrei: Titel, Untertitel und Kapitel als <track>, Bedienung per Tastatur
CSP: kein Inline-Code, Dateien laden nur auf Seiten mit Player
Gestaltung mit Live-Vorschau: Akzentfarbe, Ecken, Rahmen, Schrift', 'button_label' => 'GitHub', 'button_link' => 'https://github.com/KLXM/videojs', 'button2_label' => 'Packagist', 'button2_link' => 'https://packagist.org/packages/klxm/videojs', 'image' => 'addon-videojs-1.jpg', 'ratio' => '4:3', 'split' => 'even', 'valign' => 'center']],
                ['type' => 'gallery', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'grid', 'eyebrow' => 'Screenshots', 'title' => 'So sieht es aus', 'intro' => '', 'images' => [['image' => 'addon-videojs-1.jpg', 'caption' => 'Video im Element von fluid plus'], ['image' => 'addon-videojs-2.jpg', 'caption' => 'Gestaltung mit Live-Vorschau'], ['image' => 'addon-videojs-3.jpg', 'caption' => 'YouTube erst nach Einwilligung']], 'columns' => '3', 'ratio' => '4:3', 'captions' => true, 'lightbox' => true]],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => 'Installation', 'intro' => '', 'note' => 'Voraussetzungen: REDAXO 6, PHP 8.5; optional video_editor, consent_kit', 'items' => [['file' => 'Terminal', 'lang' => 'bash', 'code' => 'composer require klxm/videojs
php bin/console migrate']]]],
            ],
        ],

        [
            'slug' => 'addon-meta-extras', 'title' => 'meta_extras', 'menu' => true, 'parent' => 'klxm-addons',
            'blocks' => [
                ['type' => 'hero', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'compact', 'eyebrow' => 'REDAXO 6 AddOn · klxm/meta_extras', 'title' => 'meta_extras', 'text' => 'Alternativtext je Sprache und „dekorativ“ für Bilder im Medienpool – eine Regel für alle AddOns.']],
                ['type' => 'media_text', 'data' => ['variant' => 'right', 'eyebrow' => 'Überblick', 'title' => 'Was meta_extras kann', 'text' => '<p>Ein gemeinsamer Ort für Metafelder, die mehrere AddOns nutzen, damit keine Spalte doppelt angelegt wird. Den Anfang macht die Barrierefreiheit von Bildern: Alternativtext je Sprache und der Schalter „dekorativ“. fluid, tiptap und image_editor verwenden dieselbe Regel für das alt-Attribut.</p>', 'list' => 'Alternativtext je Sprache für Bilder im Medienpool
Schalter „dekorativ“: solche Bilder bekommen alt=""
Felder nur bei Bildern, nicht bei Videos oder PDFs
Eine Regel: eigener Text, dann dekorativ, dann Alternativtext, dann Titel
Genutzt von fluid, tiptap und image_editor
Nachfolger von klxm/klxm_meta, Spalten und Daten bleiben gleich', 'button_label' => 'GitHub', 'button_link' => 'https://github.com/KLXM/meta_extras', 'button2_label' => 'Packagist', 'button2_link' => 'https://packagist.org/packages/klxm/meta_extras', 'image' => 'addon-meta-extras-1.jpg', 'ratio' => '4:3', 'split' => 'even', 'valign' => 'center']],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => 'Installation', 'intro' => '', 'note' => 'Voraussetzungen: REDAXO 6, PHP 8.5', 'items' => [['file' => 'Terminal', 'lang' => 'bash', 'code' => 'composer require klxm/meta_extras
php bin/console migrate']]]],
            ],
        ],

        [
            'slug' => 'addon-glossary', 'title' => 'glossary', 'menu' => true, 'parent' => 'klxm-addons',
            'blocks' => [
                ['type' => 'hero', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'compact', 'eyebrow' => 'REDAXO 6 AddOn · klxm/glossary', 'title' => 'glossary', 'text' => 'Glossar für REDAXO 6: Begriffe werden im Text automatisch markiert und beim Darüberfahren erklärt.']],
                ['type' => 'media_text', 'data' => ['variant' => 'right', 'eyebrow' => 'Überblick', 'title' => 'Was glossary kann', 'text' => '<p>Begriffe mit Schreibweisen, Kurztext und Erklärung werden als YForm-Tabelle gepflegt, je Sprache oder für alle Sprachen. Beim ersten Vorkommen auf einer Seite oder je Abschnitt markiert das AddOn sie automatisch und zeigt die Erklärung beim Darüberfahren oder Antippen. Das Glossar funktioniert mit und ohne fluid.</p>', 'list' => 'Begriffe mit Schreibweisen, Kurztext und Erklärung als YForm-Tabelle
Automatisch markieren (abschaltbar), nie in Links, Überschriften, Navigation oder Code
Bereiche mit data-glossary="off" ausnehmen
Modul „Glossar“: Übersicht A–Z und eigene Detailseite je Begriff
Mit tiptap: Text-Editor für die Erklärung
Mit fluid plus: Schnellglossar im Editor, Element „Glossar“, Begriffe in interaktiven Bildern', 'button_label' => 'GitHub', 'button_link' => 'https://github.com/KLXM/glossary', 'button2_label' => 'Packagist', 'button2_link' => 'https://packagist.org/packages/klxm/glossary', 'image' => 'addon-glossary-1.jpg', 'ratio' => '4:3', 'split' => 'even', 'valign' => 'center']],
                ['type' => 'gallery', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'grid', 'eyebrow' => 'Screenshots', 'title' => 'So sieht es aus', 'intro' => '', 'images' => [['image' => 'addon-glossary-1.jpg', 'caption' => 'Erklärung beim Darüberfahren'], ['image' => 'addon-glossary-2.jpg', 'caption' => 'Übersicht A–Z'], ['image' => 'addon-glossary-3.jpg', 'caption' => 'Begriffe im Backend']], 'columns' => '3', 'ratio' => '4:3', 'captions' => true, 'lightbox' => true]],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => 'Installation', 'intro' => '', 'note' => 'Voraussetzungen: REDAXO 6, PHP 8.5, YForm; optional tiptap', 'items' => [['file' => 'Terminal', 'lang' => 'bash', 'code' => 'composer require klxm/glossary
php bin/console migrate']]]],
            ],
        ],

        [
            'slug' => 'addon-search', 'title' => 'search', 'menu' => true, 'parent' => 'klxm-addons',
            'blocks' => [
                ['type' => 'hero', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'compact', 'eyebrow' => 'REDAXO 6 AddOn · klxm/search', 'title' => 'search', 'text' => 'Website-Suche mit Tippfehler-Toleranz – ohne externen Dienst, Index je Sprache als SQLite-Datei.']],
                ['type' => 'media_text', 'data' => ['variant' => 'right', 'eyebrow' => 'Überblick', 'title' => 'Was search kann', 'text' => '<p>Volltextsuche über die veröffentlichten Seiten und über Datensätze wie News, Termine oder Projekte. Der Index liegt je Sprache als SQLite-Datei (Loupe) und baut sich nach Änderungen selbst neu auf. Mit fluid liest search die Elemente samt Layouts und Spalten, ohne fluid die Felder normaler Module.</p>', 'list' => 'Tippfehler-Toleranz und Wortstämme: „elemnte“ findet „Elemente“
Eigener Index je Sprache, Texte in der Sprache der Seite
Nur Öffentliches: jeder Treffer wird vor der Ausgabe erneut geprüft
Datensätze aus YForm mit Art und Datum, z. B. „Termin · 26. November 2026“
Fertiges Formular ohne JavaScript und Inline-Styles, CSP-fest – oder eigenes Markup per API
Keine eigenen Datenbanktabellen, kein externer Dienst', 'button_label' => 'GitHub', 'button_link' => 'https://github.com/KLXM/search', 'button2_label' => 'Packagist', 'button2_link' => 'https://packagist.org/packages/klxm/search', 'image' => 'addon-search-1.jpg', 'ratio' => '4:3', 'split' => 'even', 'valign' => 'center']],
                ['type' => 'gallery', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'grid', 'eyebrow' => 'Screenshots', 'title' => 'So sieht es aus', 'intro' => '', 'images' => [['image' => 'addon-search-1.jpg', 'caption' => 'Treffer aus Datensätzen mit Art und Datum'], ['image' => 'addon-search-2.jpg', 'caption' => 'Tippfehler: „elemnte“ findet „Elemente“']], 'columns' => '2', 'ratio' => '4:3', 'captions' => true, 'lightbox' => true]],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => 'Installation', 'intro' => '', 'note' => 'Voraussetzungen: REDAXO 6, PHP 8.5, pdo_sqlite; optional fluid, yrewrite', 'items' => [['file' => 'Terminal', 'lang' => 'bash', 'code' => 'composer require klxm/search
php bin/console migrate']]]],
            ],
        ],

        [
            'slug' => 'addon-routes', 'title' => 'routes', 'menu' => true, 'parent' => 'klxm-addons',
            'blocks' => [
                ['type' => 'hero', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'compact', 'eyebrow' => 'REDAXO 6 AddOn · klxm/routes', 'title' => 'routes', 'text' => 'Ergänzt yrewrite um GEO, Weiterleitungen, Kurzlinks, 404-Protokoll, IndexNow und eine Anmeldung für alle Domains.']],
                ['type' => 'media_text', 'data' => ['variant' => 'right', 'eyebrow' => 'Überblick', 'title' => 'Was routes kann', 'text' => '<p>Adressen, Domains, SEO-Felder und sitemap.xml bleiben bei yrewrite – routes ergänzt, was dort fehlt. Dazu gehören llms.txt, Markdown-Fassungen jeder Seite und Regeln für KI-Crawler je Domain. Einstellungen sind im Backend oder per Klasse im Code möglich; der Code geht vor.</p>', 'list' => 'llms.txt und Markdown-Fassung jeder Seite für KI-Assistenten
KI-Crawler je Domain erlauben, nur Training sperren oder alle sperren
Weiterleitungen mit Platzhalter, 301–308 und 410, Ablaufdatum, CSV-Import
Kurzlinks mit Klickzähler, 404-Protokoll ohne IP und Referrer
IndexNow: Änderungen an Suchmaschinen melden
„SEO & KI“: Hinweise mit Punktzahl für Redakteure, mit fluid plus im Editor', 'button_label' => 'GitHub', 'button_link' => 'https://github.com/KLXM/routes', 'button2_label' => 'Packagist', 'button2_link' => 'https://packagist.org/packages/klxm/routes', 'image' => 'addon-routes-1.jpg', 'ratio' => '4:3', 'split' => 'even', 'valign' => 'center']],
                ['type' => 'gallery', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'grid', 'eyebrow' => 'Screenshots', 'title' => 'So sieht es aus', 'intro' => '', 'images' => [['image' => 'addon-routes-1.jpg', 'caption' => '„SEO & KI“: Hinweise für die Redaktion'], ['image' => 'addon-routes-2.jpg', 'caption' => 'Weiterleitungen mit Platzhaltern'], ['image' => 'addon-routes-3.jpg', 'caption' => 'Domains und Einstellungen']], 'columns' => '3', 'ratio' => '4:3', 'captions' => true, 'lightbox' => true]],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => 'Installation', 'intro' => '', 'note' => 'Voraussetzungen: REDAXO 6, PHP 8.5, yrewrite 3', 'items' => [['file' => 'Terminal', 'lang' => 'bash', 'code' => 'composer require klxm/routes
php bin/console migrate']]]],
            ],
        ],

        [
            'slug' => 'addon-nav', 'title' => 'nav', 'menu' => true, 'parent' => 'klxm-addons',
            'blocks' => [
                ['type' => 'hero', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'compact', 'eyebrow' => 'REDAXO 6 AddOn · klxm/nav', 'title' => 'nav', 'text' => 'Navigation als Baum typisierter Einträge – mit Werkzeugen zum Auflösen, das Markup bleibt eigener Code.']],
                ['type' => 'media_text', 'data' => ['variant' => 'right', 'eyebrow' => 'Überblick', 'title' => 'Was nav kann', 'text' => '<p>nav liest den Seitenbaum und liefert Einträge mit Adresse, Menütitel, Link-Ziel und dem Hinweis, ob ein Eintrag aktuell oder aktiv ist. Daraus entstehen Hauptmenü, Handy-Menü, Seitennavigation, Brotkrumen oder JSON – mit genau dem Markup, das das Template braucht. Nachfolger von navigation_array für REDAXO 6.</p>', 'list' => 'Kategorien, auf Wunsch Artikel und Datensätze mit Detailseite
Offline-Seiten, Seiten ohne Recht und ausgeblendete Seiten fehlen von selbst
aria-current an der aktuellen Seite, Klasse „active“ auf dem Weg dorthin
Optionen für Start, Tiefe, Filter und „nur aktiver Zweig“
Metafelder für Redakteure: Menütitel, Link-Ziel, ausblenden
Mehrere Websites mit yrewrite, einfache Ausgaben mit NavMenu und NavBreadcrumb', 'button_label' => 'GitHub', 'button_link' => 'https://github.com/KLXM/nav', 'button2_label' => 'Packagist', 'button2_link' => 'https://packagist.org/packages/klxm/nav', 'image' => 'addon-nav-1.jpg', 'ratio' => '4:3', 'split' => 'even', 'valign' => 'center']],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => 'Installation', 'intro' => '', 'note' => 'Voraussetzungen: REDAXO 6, PHP 8.5; optional yrewrite', 'items' => [['file' => 'Terminal', 'lang' => 'bash', 'code' => 'composer require klxm/nav
php bin/console migrate']]]],
            ],
        ],

        [
            'slug' => 'addon-maps', 'title' => 'maps', 'menu' => true, 'parent' => 'klxm-addons',
            'blocks' => [
                ['type' => 'hero', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'compact', 'eyebrow' => 'REDAXO 6 AddOn · klxm/maps', 'title' => 'maps', 'text' => 'Vektorkarten mit MapLibre GL – ohne API-Key, ohne Cookies, alle Anfragen über den eigenen Server.']],
                ['type' => 'media_text', 'data' => ['variant' => 'right', 'eyebrow' => 'Überblick', 'title' => 'Was maps kann', 'text' => '<p>Interaktive Karten mit kostenlosen Kartenstilen, Themes in den Farben der Website, Markern, Routen und einem Koordinaten-Picker. Alle Anfragen laufen über den eigenen Server (Proxy). Einsetzbar als Element in fluid plus, als Modul, als HTML-Tag, aus PHP oder auf statischen Seiten.</p>', 'list' => 'Kartenstile von OpenFreeMap, VersaTiles, basemap.de und Satellitenbild
Themes aus zwei, drei Farben der Website, dunkler Modus
Marker mit eigenen Symbolen, Gruppierung vieler Orte, GeoJSON und Regionen
Routen für Auto, Rad und zu Fuß mit Abbiegehinweisen
Karten als SVG vom Server – ohne JavaScript, etwa für PDFs und E-Mails
Barrierefrei geprüft (WCAG 2.2 AA), CSP-tauglich ohne Inline-Skript', 'button_label' => 'GitHub', 'button_link' => 'https://github.com/KLXM/maps', 'button2_label' => 'Packagist', 'button2_link' => 'https://packagist.org/packages/klxm/maps', 'image' => 'addon-maps-1.jpg', 'ratio' => '4:3', 'split' => 'even', 'valign' => 'center']],
                ['type' => 'gallery', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'grid', 'eyebrow' => 'Screenshots', 'title' => 'So sieht es aus', 'intro' => '', 'images' => [['image' => 'addon-maps-1.jpg', 'caption' => 'Karte in den Farben der Website'], ['image' => 'addon-maps-2.jpg', 'caption' => 'Eigene Symbole und Legende'], ['image' => 'addon-maps-3.jpg', 'caption' => 'Theme-Editor im Backend']], 'columns' => '3', 'ratio' => '4:3', 'captions' => true, 'lightbox' => true]],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => 'Installation', 'intro' => '', 'note' => 'Voraussetzungen: REDAXO 6, PHP 8.5, klxm/proxy; optional YForm 6', 'items' => [['file' => 'Terminal', 'lang' => 'bash', 'code' => 'composer require klxm/maps
php bin/console migrate']]]],
            ],
        ],

        [
            'slug' => 'addon-consent-kit', 'title' => 'consent_kit', 'menu' => true, 'parent' => 'klxm-addons',
            'blocks' => [
                ['type' => 'hero', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'compact', 'eyebrow' => 'REDAXO 6 AddOn · klxm/consent_kit', 'title' => 'consent_kit', 'text' => 'Cookie-Einwilligung mit geprüften Dienstvorlagen, 2-Klick-Platzhaltern und CSP ohne Inline-Code.']],
                ['type' => 'media_text', 'data' => ['variant' => 'right', 'eyebrow' => 'Überblick', 'title' => 'Was consent_kit kann', 'text' => '<p>Cookie-Einwilligung auf dem gemeinsamen Kern klxm/consent_kit_base. Vor der Entscheidung laden keine Cookies, kein Speicher und kein Code der Dienste. Mit fluid kommen die Farben aus dem Design des Kits, Videos und Text-Editor fragen die Einwilligung ab.</p>', 'list' => 'Vorlagen für über 40 Dienste mit Cookies, Laufzeiten und Drittländern
Barrierefreie Web Component, „Alle ablehnen“ gleichwertig
2-Klick-Platzhalter für Karten, Beiträge und Videos
Google Consent Mode v2 und Global Privacy Control
Nachweis-Protokoll ohne IP-Adresse, Export als CSV
Modul „Dienste und Cookies“ für die Datenschutzerklärung, immer aktuell', 'button_label' => 'GitHub', 'button_link' => 'https://github.com/KLXM/consent_kit', 'button2_label' => 'Packagist', 'button2_link' => 'https://packagist.org/packages/klxm/consent_kit', 'image' => 'addon-consent-kit-1.jpg', 'ratio' => '4:3', 'split' => 'even', 'valign' => 'center']],
                ['type' => 'gallery', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'grid', 'eyebrow' => 'Screenshots', 'title' => 'So sieht es aus', 'intro' => '', 'images' => [['image' => 'addon-consent-kit-1.jpg', 'caption' => 'Der Hinweis – „Alle ablehnen“ gleichwertig'], ['image' => 'addon-consent-kit-2.jpg', 'caption' => 'Einstellungen je Dienst']], 'columns' => '2', 'ratio' => '4:3', 'captions' => true, 'lightbox' => true]],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => 'Installation', 'intro' => '', 'note' => 'Voraussetzungen: REDAXO 6, PHP 8.5, klxm/consent_kit_base, klxm/proxy', 'items' => [['file' => 'Terminal', 'lang' => 'bash', 'code' => 'composer require klxm/consent_kit
php bin/console migrate']]]],
            ],
        ],

        [
            'slug' => 'addon-fonts', 'title' => 'fonts', 'menu' => true, 'parent' => 'klxm-addons',
            'blocks' => [
                ['type' => 'hero', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'compact', 'eyebrow' => 'REDAXO 6 AddOn · klxm/fonts', 'title' => 'fonts', 'text' => 'Google Fonts und eigene Schriften selbst gehostet – Browser haben nie Kontakt zu Google.']],
                ['type' => 'media_text', 'data' => ['variant' => 'right', 'eyebrow' => 'Überblick', 'title' => 'Was fonts kann', 'text' => '<p>Schriften aus der Google-Fonts-Sammlung und eigene Schriften werden auf dem eigenen Server abgelegt und erst bei Bedarf installiert. Katalog und Dateien holt der Server einmal über klxm/proxy; Browser von Redaktion und Besuchern sprechen nie mit Google, Fontsource oder jsDelivr. AddOns und fluid-Kits melden ihre Schriften selbst.</p>', 'list' => 'Katalog durchsuchen mit Filtern und Live-Vorschau mit eigenem Probetext
Installation mit font.css und LICENSE.txt, nur freie Lizenzen
AddOns und Kits melden benötigte Schriften mit #[AsFontUsage]
Eigene Schriften hochladen (woff2, woff, ttf, otf oder ZIP) mit Web-Prüfung
Nicht verwendete Schriften mit einem Klick entfernen
In fluid: Schriftsuche direkt im Style-Editor', 'button_label' => 'GitHub', 'button_link' => 'https://github.com/KLXM/fonts', 'button2_label' => 'Packagist', 'button2_link' => 'https://packagist.org/packages/klxm/fonts', 'image' => 'addon-fonts-1.jpg', 'ratio' => '4:3', 'split' => 'even', 'valign' => 'center']],
                ['type' => 'gallery', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'grid', 'eyebrow' => 'Screenshots', 'title' => 'So sieht es aus', 'intro' => '', 'images' => [['image' => 'addon-fonts-1.jpg', 'caption' => 'Schriften unter System'], ['image' => 'addon-fonts-2.jpg', 'caption' => 'Schriftsuche im Style-Editor von fluid']], 'columns' => '2', 'ratio' => '4:3', 'captions' => true, 'lightbox' => true]],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => 'Installation', 'intro' => '', 'note' => 'Voraussetzungen: REDAXO 6, PHP 8.5, klxm/proxy', 'items' => [['file' => 'Terminal', 'lang' => 'bash', 'code' => 'composer require klxm/fonts
php bin/console migrate']]]],
            ],
        ],

        [
            'slug' => 'addon-proxy', 'title' => 'proxy', 'menu' => true, 'parent' => 'klxm-addons',
            'blocks' => [
                ['type' => 'hero', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'compact', 'eyebrow' => 'REDAXO 6 AddOn · klxm/proxy', 'title' => 'proxy', 'text' => 'Zentraler Proxy für externe Inhalte: Der Browser der Besucher spricht nur mit dem eigenen Server.']],
                ['type' => 'media_text', 'data' => ['variant' => 'right', 'eyebrow' => 'Überblick', 'title' => 'Was proxy kann', 'text' => '<p>Kartenkacheln, Schriften, Vorschaubilder oder APIs laufen über einen gemeinsamen Proxy. AddOns melden ihre Quellen an, der Server holt beim Anbieter, prüft und speichert die Antwort. Der Anbieter sieht weder IP-Adresse noch Cookies oder Referer der Besucher.</p>', 'list' => 'Positivliste je Quelle, Weiterleitungen nur auf erlaubte Adressen
HTML, SVG, XML und Skripte werden nie ausgeliefert
Größengrenzen, kurze Zeitlimits, Begrenzung je Besucher
Cache mit ETag/304, Cache-Control und Bereichsanfragen
Quellen per #[AsProxySource] anmelden, Übersicht unter System › Proxy
Mitgelieferte Quelle für Vorschaubilder von YouTube und Vimeo', 'button_label' => 'GitHub', 'button_link' => 'https://github.com/KLXM/proxy', 'button2_label' => 'Packagist', 'button2_link' => 'https://packagist.org/packages/klxm/proxy', 'image' => 'addon-proxy-1.jpg', 'ratio' => '4:3', 'split' => 'even', 'valign' => 'center']],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => 'Installation', 'intro' => '', 'note' => 'Voraussetzungen: REDAXO 6, PHP 8.5', 'items' => [['file' => 'Terminal', 'lang' => 'bash', 'code' => 'composer require klxm/proxy
php bin/console migrate']]]],
            ],
        ],

        [
            'slug' => 'addon-pdf', 'title' => 'pdf', 'menu' => true, 'parent' => 'klxm-addons',
            'blocks' => [
                ['type' => 'hero', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'compact', 'eyebrow' => 'REDAXO 6 AddOn · klxm/pdf', 'title' => 'pdf', 'text' => 'PDF-Dokumente aus HTML mit dompdf – sicher voreingestellt und für SVG gemacht.']],
                ['type' => 'media_text', 'data' => ['variant' => 'right', 'eyebrow' => 'Überblick', 'title' => 'Was pdf kann', 'text' => '<p>Rechnungen, Exposés oder Anfahrtsbeschreibungen entstehen aus HTML oder einer View-Datei. Eine dünne Schicht über dompdf, geschrieben wie ein Teil des Cores: alles im Code, keine Backend-Seiten. Sicher voreingestellt: nichts aus dem Netz, kein PHP und kein JavaScript im HTML.</p>', 'list' => 'PDF aus HTML oder View-Datei: anzeigen, herunterladen, speichern
Papierformat, Metadaten und Seitenzahlen („Seite 1 von 3“)
Bilder nur von der Festplatte, auch Media-Manager-Typen
SVG wird als Vektorgrafik eingebettet, z. B. Karten aus klxm/maps
Eigene Schriften aus TrueType-Dateien anmelden', 'button_label' => 'GitHub', 'button_link' => 'https://github.com/KLXM/pdf', 'button2_label' => 'Packagist', 'button2_link' => 'https://packagist.org/packages/klxm/pdf', 'image' => 'addon-pdf-1.jpg', 'ratio' => '4:3', 'split' => 'even', 'valign' => 'center']],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => 'Installation', 'intro' => '', 'note' => 'Voraussetzungen: REDAXO 6, PHP 8.5 mit dom und mbstring (gd für Rasterbilder)', 'items' => [['file' => 'Terminal', 'lang' => 'bash', 'code' => 'composer require klxm/pdf
php bin/console migrate']]]],
            ],
        ],

        [
            'slug' => 'addon-quickbar', 'title' => 'quickbar', 'menu' => true, 'parent' => 'klxm-addons',
            'blocks' => [
                ['type' => 'hero', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'compact', 'eyebrow' => 'REDAXO 6 AddOn · klxm/quickbar', 'title' => 'quickbar', 'text' => 'Befehlspalette für das Backend: mit ⌘K/Strg+K live über Seiten, Struktur, Medien und mehr suchen.']],
                ['type' => 'media_text', 'data' => ['variant' => 'right', 'eyebrow' => 'Überblick', 'title' => 'Was quickbar kann', 'text' => '<p>Der Nachfolger von quick_navigation für REDAXO 6. Eine Befehlspalette mit Live-Suche über Backend-Seiten, Struktur, Medien, YForm-Datensätze und Benutzer, dazu Befehle, Favoriten und ein Strukturbaum in der Kopfleiste. Gezeigt wird immer nur, was der angemeldete Benutzer öffnen darf.</p>', 'list' => 'Palette mit ⌘K/Strg+K: Treffer nach Quelle gruppiert, Kürzel wie m: oder a:
Befehle mit „>“: neuer Artikel, Medium hochladen, neuer YForm-Datensatz
Favoriten je Benutzer, auf dem Server gespeichert
Unveröffentlichte Arbeitsversionen auf einen Blick (auch für fluid)
Strukturbaum mit Suche, YForm-Tabellen und Live-Suche im Medienpool
Erweiterbar: AddOns tragen eigene Quellen und Befehle ein', 'button_label' => 'GitHub', 'button_link' => 'https://github.com/KLXM/quickbar', 'button2_label' => 'Packagist', 'button2_link' => 'https://packagist.org/packages/klxm/quickbar', 'image' => 'addon-quickbar-1.jpg', 'ratio' => '4:3', 'split' => 'even', 'valign' => 'center']],
                ['type' => 'gallery', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'grid', 'eyebrow' => 'Screenshots', 'title' => 'So sieht es aus', 'intro' => '', 'images' => [['image' => 'addon-quickbar-1.jpg', 'caption' => 'Befehlspalette mit ⌘K'], ['image' => 'addon-quickbar-2.jpg', 'caption' => 'Strukturbaum in der Kopfleiste'], ['image' => 'addon-quickbar-3.jpg', 'caption' => 'Live-Suche im Medienpool']], 'columns' => '3', 'ratio' => '4:3', 'captions' => true, 'lightbox' => true]],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => 'Installation', 'intro' => '', 'note' => 'Voraussetzungen: REDAXO 6, PHP 8.5, optional YForm', 'items' => [['file' => 'Terminal', 'lang' => 'bash', 'code' => 'composer require klxm/quickbar
php bin/console migrate']]]],
            ],
        ],

        // ------------------------------------------------------------------ Blog: menu page with „Blog / News“, posts = pages inside it
        [
            'slug' => 'neuigkeiten', 'title' => 'News', 'renamed_from' => ['Neuigkeiten'], 'menu' => true, 'blog' => true,
            'blocks' => [
                ['type' => 'posts', 'data' => ['variant' => 'featured', 'eyebrow' => '', 'title' => '', 'intro' => '', 'blog' => '', 'limit' => 6, 'pager' => true, 'tags' => true, 'size' => 'm', 'more' => '', 'empty_text' => '']],
            ],
        ],

        // ------------------------------------------------------------------ Post: Christmas 2026 – modules on the page, undo (fluid beta.66)
        [
            'slug' => 'weihnachten-2026', 'title' => 'Ho ho ho: fluid und fluid plus sind komplett', 'parent' => 'neuigkeiten',
            'post' => ['date' => '2026-12-26', 'author' => 'KLXM Crossmedia', 'image' => 'fluid-weihnachten-2026.jpg', 'tags' => 'fluid, fluid plus, Neu', 'excerpt' => 'Normale REDAXO-Module lassen sich jetzt vollständig auf der Seite bearbeiten, Elemente haben Rückgängig und Wiederholen, dazu viel Feinschliff. Für dieses Jahr machen wir Pause – schöne Festtage!'],
            'blocks' => [
                ['type' => 'richtext', 'data' => ['variant' => 'article', 'eyebrow' => '', 'title' => '', 'intro' => '', 'measure' => 'normal', 'text' => '<p class="t-lead">Ho ho ho! Kurz vor dem Jahreswechsel ist es so weit: fluid und fluid plus können alles, was wir uns für die erste Version vorgenommen haben. Das letzte große Stück kam in dieser Woche – normale REDAXO-Module sind jetzt auf der Seite voll dabei.</p>']],
                ['type' => 'media_text', 'data' => ['variant' => 'right', 'title' => 'Normale Module – jetzt voll dabei', 'text' => '<p>Leiste, Verschieben, Kopieren, Online/Offline und die Seitenleiste hatten normale Module schon. Jetzt tippst du ihre Texte auch direkt auf der Seite – wie bei den Elementen von fluid, ohne eine Zeile am Modul zu ändern.</p><ul><li><strong>Felder:</strong> <code>Text</code>, <code>Textarea</code> (mehrzeilig) und das TipTap-Feld <code>Editor</code> mit seinem Profil.</li><li><strong>Sicher:</strong> Gibt das Modul einen Wert verändert aus oder steht er in einem Attribut, bleibt er in der Seitenleiste.</li><li><strong>Geprüft wie im Backend:</strong> Gespeichert wird über das Formular des Cores, mit Pflichtfeldern und <code>validate()</code>.</li></ul><p>Besucher sehen davon nichts. Damit lässt sich jede bestehende REDAXO-6-Website mit fluid auf der Seite pflegen.</p>', 'image' => 'fluid-module-inline.jpg', 'ratio' => '3:2', 'split' => 'even']],
                ['type' => 'media_text', 'data' => ['variant' => 'left', 'title' => 'Rückgängig und Wiederholen', 'text' => '<p>Element gelöscht, an die falsche Stelle geschoben, die falsche Spalte erwischt? Die neuen Pfeile in der Leiste nehmen es zurück – oder Cmd/Strg+Z außerhalb eines Textes.</p><ul><li>Einfügen, Löschen, Verschieben, Spalten, Online/Offline und gespeicherte Inhalte</li><li>Gelöschte Elemente kommen vollständig zurück</li><li>Bis zu 30 Schritte je Seite</li></ul><p>Arbeiten mehrere Personen an einer Seite, überschreibt Rückgängig nichts: Hat jemand anderes dieselben Elemente inzwischen geändert, meldet fluid das, statt sie zurückzusetzen.</p>', 'image' => 'fluid-rueckgaengig.jpg', 'ratio' => '3:2', 'split' => 'even']],
                ['type' => 'richtext', 'data' => ['variant' => 'standard', 'eyebrow' => '', 'title' => '', 'intro' => '', 'measure' => 'normal', 'text' => '<h2>Feinschliff</h2><ul><li><strong>Dunkler Modus:</strong> Die Kompaktansicht folgt dem Farbschema der Website.</li><li><strong>Aufgeräumtes Menü:</strong> In der Ansicht steht nur, was dort auch wirkt.</li><li><strong>Texteditor:</strong> Esc schließt nur das offene Menü oder den Dialog, nicht gleich die ganze Seitenleiste.</li><li><strong>Tastenkürzel</strong> für die Redaktion stehen als Tabelle im README, für Mac und Windows.</li><li><strong>Neuer Core:</strong> fluid nutzt die typisierten Extension Points von REDAXO 6.</li></ul>']],
                ['type' => 'richtext', 'data' => ['variant' => 'standard', 'eyebrow' => '', 'title' => '', 'intro' => '', 'measure' => 'normal', 'text' => '<h2>Und jetzt: Pause</h2><p>Für dieses Jahr machen wir Schluss. Danke an alle, die getestet, Fehler gemeldet und mitgedacht haben – und an das Core-Team für den großen Umbau zu REDAXO 6. Im neuen Jahr geht es weiter, sobald Core, YForm und yrewrite ihre nächsten Schritte machen.</p><p>Wir wünschen allen ein schönes Fest und einen guten Rutsch!</p><p>Neue Version: fluid 1.0.0-beta.66.</p>']],
                $cta('story'),
            ],
        ],

        // ------------------------------------------------------------------ Post: from module to element (step by step)
        [
            'slug' => 'vom-modul-zum-element', 'title' => 'Vom Modul zum Element – Schritt für Schritt', 'parent' => 'neuigkeiten',
            'post' => ['date' => '2026-12-25', 'author' => 'KLXM Crossmedia', 'image' => 'fluid-modul-zu-element.jpg', 'tags' => 'fluid, Anleitung, Module', 'excerpt' => 'Was ein fluid-Element von einem normalen REDAXO-Modul unterscheidet – und wie aus dem Modul in vier kleinen Schritten ein Element wird.'],
            'blocks' => [
                ['type' => 'richtext', 'data' => ['variant' => 'article', 'eyebrow' => '', 'title' => '', 'intro' => '', 'measure' => 'normal', 'text' => '<p class="t-lead">Normale REDAXO-Module laufen mit fluid ohne Änderung: Leiste, Seitenleiste, Texte direkt tippen, Rückgängig. Wozu also Elemente? Hier steht, was sie unterscheidet – und wie aus einem Modul in vier kleinen Schritten ein Element wird.</p>']],
                ['type' => 'richtext', 'data' => ['variant' => 'standard', 'eyebrow' => '', 'title' => '', 'intro' => '', 'measure' => 'normal', 'text' => '<h2>Modul und Element – was ist der Unterschied?</h2><p>Technisch ist ein Element ein ganz normales Modul des Cores: eine Klasse mit Feldern als Attributen und einer Ausgabe in <code>output()</code>. Der Core speichert, prüft und versioniert beide gleich, mit denselben Rechten. Der Unterschied: Ein Element meldet sich bei fluid an und erzählt mehr über sich – welches Symbol es hat, in welche Gruppe es gehört, ob es in eine Spalte darf, welche Felder sich direkt auf der Seite bearbeiten lassen. Daraus macht fluid Spalten, Abschnitte, Darstellungen und eine Ausgabe, die sich jedem Kit anpasst.</p><p>Ein Modul dagegen bleibt für fluid eine Ausgabe, die es nicht gestalten kann: fluid bearbeitet, verschiebt und speichert es und lässt einfache Texte direkt tippen – mehr weiß es über das Modul nicht.</p>']],
                $compare,
                ['type' => 'richtext', 'data' => ['variant' => 'standard', 'eyebrow' => '', 'title' => '', 'intro' => '', 'measure' => 'normal', 'text' => '<h2>Ausgangspunkt: ein normales Modul</h2><p>Ein kleiner Hinweis mit Überschrift und Text – so, wie er in jedem REDAXO-6-Projekt stehen könnte. fluid kennt ihn nicht; auf der Website hat er die Leiste der Module mit dem gelben <strong>M</strong>.</p>']],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => '', 'intro' => '', 'note' => '', 'items' => [$c('m2b_before', 'src/Module/Hinweis.php', 'php')]]],
                ['type' => 'richtext', 'data' => ['variant' => 'standard', 'eyebrow' => '', 'title' => '', 'intro' => '', 'measure' => 'normal', 'text' => '<h2>1. Schlüssel mit „fluid.“</h2><p>Aus <code>#[AsModule(\'hinweis\', …)]</code> wird <code>#[AsModule(\'fluid.hinweis\', …)]</code>. Am Präfix erkennt fluid seine Elemente. Der Name hinter dem Punkt ist frei, er sollte im Projekt nur einmal vorkommen.</p>'
                    . '<h2>2. Als Element anmelden</h2><p>Das Attribut <code>#[AsFluidBlock]</code> an der Klasse stellt das Element in die Auswahl auf der Website:</p><ul><li><code>icon</code>, <code>group</code>, <code>help</code> – Symbol, Gruppe und Hilfetext in der Auswahl</li><li><code>nestable: true</code> – das Element darf in eine Layout-Spalte</li><li><code>variants</code> – Darstellungen, zwischen denen die Redaktion wählt (die erste ist der Standard)</li><li><code>requires</code> – nur anbieten, wenn ein AddOn da ist, z. B. <code>\'yform\'</code></li></ul>'
                    . '<h2>3. Andere Basisklasse</h2><p>Die Klasse erbt von <code>Klxm\\Fluid\\BlockModule</code> statt von <code>Module</code>. Das genügt für fluid ohne fluid plus. Mit fluid plus nimmt man <code>FluidBlock</code> aus dem Kit: Lässt man dort <code>output()</code> weg, gibt das Element die View des Kits aus und passt sich so jedem Kit an. Felder und <code>output()</code> bleiben, wie sie sind.</p>'
                    . '<h2>4. Direkt auf der Seite bearbeiten</h2><p><code>$this-&gt;edit(\'feld\')</code> am HTML-Element macht das Feld auf der Seite bearbeitbar. Mit <code>\'lines\'</code> darf der Text mehrere Zeilen haben, mit <code>\'rich\'</code> gibt es den Texteditor mit Formatierung. In Listen zeigt der Pfad auf den Eintrag, z. B. <code>items.0.title</code>. Besucher sehen davon nichts.</p>']],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => 'Das Ergebnis', 'intro' => 'Vier Änderungen, die Ausgabe ist dieselbe.', 'note' => 'Die vollständigen Beispiele liegen in examples/module und examples/block des AddOns fluid.', 'items' => [$c('m2b_after', 'src/Block/Hinweis.php', 'php')]]],
                ['type' => 'richtext', 'data' => ['variant' => 'standard', 'eyebrow' => '', 'title' => '', 'intro' => '', 'measure' => 'normal', 'text' => '<h2>5. Optional: die Seitenleiste verfeinern</h2><p>Die Felder des Cores funktionieren unverändert. fluid hat dieselben Felder unter gleichem Namen in <code>Klxm\\Fluid\\Field</code>, mit ein paar Extras für die schmale Seitenleiste: <code>width: \'half\'</code> setzt zwei Felder nebeneinander, <code>placeholder</code> zeigt einen Platzhalter, <code>variants</code> blendet Felder nur in bestimmten Darstellungen ein. Dazu kommen Felder, die nur fluid hat – etwa <code>Link</code> für Seiten, Anker, Adressen, E-Mail und Telefon – und <code>#[VisibleIf]</code> für Felder, die erst erscheinen, wenn sie gebraucht werden.</p>']],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => '', 'intro' => '', 'note' => '', 'items' => [$c('m2b_fields', 'src/Block/Hinweis.php', 'php')]]],
                ['type' => 'richtext', 'data' => ['variant' => 'standard', 'eyebrow' => '', 'title' => '', 'intro' => '', 'measure' => 'normal', 'text' => '<h2>6. Und die vorhandenen Inhalte?</h2><p>Mit dem Schlüssel ändert sich der Typ: Was schon auf den Seiten steht, bleibt beim alten Schlüssel und damit ein normales Modul. Lass das alte Modul deshalb im Projekt, solange es noch Inhalte gibt – beide dürfen nebeneinander bestehen. Neue Inhalte kommen mit dem Element, alte ersetzt du nach und nach.</p>'
                    . '<h2>Wann lohnt sich der Umbau?</h2><p>Für feste Ausgaben und bestehende Projekte reicht das Modul. Soll es in Spalten stehen, sich jedem Kit anpassen, Bilder und Listen direkt auf der Seite bearbeiten lassen oder in YForm-Datensätzen vorkommen, wird es zum Element. Mehr dazu in der Entwickler-Referenz von fluid (docs/entwickler.md, „Ein eigener Block“).</p>']],
                $cta('news'),
            ],
        ],

        // ------------------------------------------------------------------ Post: design fonts and colours in the text editor (fluid beta.63)
        [
            'slug' => 'textformate-design', 'title' => 'Schriften und Farben des Designs im Texteditor', 'parent' => 'neuigkeiten',
            'post' => ['date' => '2026-12-22', 'author' => 'KLXM Crossmedia', 'image' => 'fluid-textformate-menue.jpg', 'tags' => 'fluid, fluid plus, Neu', 'excerpt' => 'Im Texteditor stehen jetzt die Schriften und Farben aus dem Style-Editor – mit Farbkreisen im Menü. Ändert sich das Design, ändert sich der Text mit.'],
            'blocks' => [
                ['type' => 'richtext', 'data' => ['variant' => 'article', 'eyebrow' => '', 'title' => '', 'intro' => '', 'measure' => 'normal', 'text' => '<p class="t-lead">Eine Überschrift im Fließtext, ein Wort in der Akzentfarbe: Bisher ging das nur mit festen Klassen, die das Design nicht kannten. Jetzt kommen Schriften und Farben direkt aus dem Style-Editor – und ziehen mit, wenn sich das Design ändert.</p>']],
                ['type' => 'media_text', 'data' => ['variant' => 'right', 'title' => 'Schrift und Farbe aus dem Design', 'text' => '<p>Das Menü „Textformat“ hat zwei neue Gruppen:</p><ul><li><strong>Schrift:</strong> „Wie Überschriften“, „Wie Fließtext“, „Wie Code“ – die Schriften, die im Style-Editor eingestellt sind.</li><li><strong>Farbe:</strong> Akzent, zweite Markenfarbe, gedämpft und Farben für Erfolg, Warnung und Gefahr.</li></ul><p>Vor jeder Farbe steht ein Kreis in ihrer aktuellen Farbe. Formate einer Gruppe ersetzen sich: Ein Text hat eine Schrift und eine Farbe, nicht mehrere übereinander.</p>', 'image' => 'fluid-textformate-farben.jpg', 'ratio' => '3:4', 'split' => 'even']],
                ['type' => 'media_text', 'data' => ['variant' => 'left', 'title' => 'Gespeichert wird nur die Bedeutung', 'text' => '<p>Im Text steht keine Farbe und keine Schrift, sondern eine Klasse, die auf das Design zeigt. Wählt jemand im Style-Editor eine neue Akzentfarbe oder eine andere Überschriftenschrift, ändert sich jeder so ausgezeichnete Text mit – auf allen Seiten, ohne ihn anzufassen.</p><p>Farben, die mit den aktuellen Werten zu wenig Kontrast hätten, bietet der Editor gar nicht erst an. Und im Backend sieht der Editor aus wie die Website: mit ihren Schriften und Farben.</p>', 'image' => 'fluid-textformate-text.jpg', 'ratio' => '3:2', 'split' => 'even']],
                ['type' => 'richtext', 'data' => ['variant' => 'standard', 'eyebrow' => '', 'title' => '', 'intro' => '', 'measure' => 'normal', 'text' => '<h2>Für Entwickler</h2><p>Die Bausteine dafür stecken in <a href="https://github.com/KLXM/tiptap">tiptap</a> und stehen jedem AddOn und Theme offen, auch ohne fluid:</p><ul><li><strong>Gruppen</strong> (<code>group</code>): Formate unter einer Überschrift, Textformate einer Gruppe ersetzen sich.</li><li><strong>Farbkreise</strong> (<code>swatch</code>): eine Farbe für den Kreis im Menü – CSP-tauglich, ohne <code>style</code>-Attribut.</li><li><strong>CSS für Formate</strong> (<code>stylesheets()</code>): Der Editor lädt das CSS des Themes, Formate und Menü sehen aus wie auf der Website.</li></ul><p>In einem fluid-Kit genügt eine Zeile: <code>\'design\' => [\'font_head\', \'accent\']</code> unter <code>text</code> macht Tokens des Style-Editors zu Textformaten. Die Doku von tiptap (Abschnitt „Gruppen und CSS“) und von fluid (Abschnitt „Formate aus dem Design“) zeigt Beispiele.</p>']],
                ['type' => 'richtext', 'data' => ['variant' => 'standard', 'eyebrow' => '', 'title' => '', 'intro' => '', 'measure' => 'normal', 'text' => '<p>Neue Versionen: tiptap 1.0.0-beta.21 mit TipTap 3.35.3, fluid 1.0.0-beta.63, fluid plus beta.47.</p>']],
                $cta('design'),
            ],
        ],

        // ------------------------------------------------------------------ Post: new media pool of the core (fluid beta.62)
        [
            'slug' => 'medienpool-core', 'title' => 'Der neue Medienpool im Core – und unsere AddOns ziehen mit', 'parent' => 'neuigkeiten',
            'post' => ['date' => '2026-12-22', 'author' => 'KLXM Crossmedia', 'image' => 'fluid-medienpool-core.jpg', 'tags' => 'fluid, fluid plus, Neu', 'excerpt' => 'Neuer Medienpool mit Fokuspunkt, Kacheln und Suche über alle Metadaten. image_editor, quickbar und video_editor nutzen ihn, SEO-Angaben gelten jetzt je Sprache.'],
            'blocks' => [
                ['type' => 'richtext', 'data' => ['variant' => 'article', 'eyebrow' => '', 'title' => '', 'intro' => '', 'measure' => 'normal', 'text' => '<p class="t-lead">Der REDAXO-Core hat seinen Medienpool neu gebaut. Unsere AddOns ziehen mit – und werden dabei kleiner, weil der Core vieles jetzt selbst kann.</p>']],
                ['type' => 'richtext', 'data' => ['variant' => 'standard', 'eyebrow' => '', 'title' => '', 'intro' => '', 'measure' => 'normal', 'text' => '<h2>Der neue Medienpool</h2><p>Der Medienpool öffnet sich als Fenster über der Seite, aus der du kommst. Neu im Core:</p><ul><li><strong>Kategorien als Baum</strong>, Medien als Liste oder Kacheln</li><li><strong>Reiter je Art:</strong> Bilder, Videos, Audio, Dokumente</li><li><strong>Suche über alle Metadaten</strong>, auch Alternativtexte; <code>type:pdf</code> filtert nach Endung</li><li><strong>Mehrere Dateien auf einmal</strong> hochladen, per Drag &amp; Drop</li><li><strong>Fokuspunkt</strong> für jedes Bild</li></ul>']],
                ['type' => 'media_text', 'data' => ['variant' => 'left', 'title' => 'Ein Fokuspunkt für alle', 'text' => '<p>Der Fokuspunkt gehört jetzt dem Core: ins Bild klicken, und zugeschnittene Formate schneiden um diesen Punkt.</p><p><a href="https://github.com/KLXM/image_editor">image_editor</a> nutzt ihn statt eines eigenen – im Backend wie auf der Website. Gedrehte oder zugeschnittene Bilder rechnet er richtig um. Vorhandene Fokuspunkte übernimmt das Update automatisch.</p>', 'image' => 'fluid-medienpool-fokus.jpg', 'ratio' => '4:3', 'split' => 'even']],
                ['type' => 'media_text', 'data' => ['variant' => 'right', 'title' => 'quickbar und video_editor', 'text' => '<ul><li><strong><a href="https://github.com/KLXM/quickbar">quickbar</a></strong> sucht Medien mit der Suche des Cores, also über alle Metadaten – im Medienpool-Fenster und mit <code>m:</code> in der Befehlspalette. Eigene Sortierung und Blättern sind entfallen, das macht jetzt der Core.</li><li><strong><a href="https://github.com/KLXM/video_editor">video_editor</a></strong> zeigt laufende Video-Aufträge wieder über der Medienliste, auch im Fenster.</li></ul>', 'image' => 'fluid-quickbar-mediensuche.jpg', 'ratio' => '4:3', 'split' => 'even']],
                ['type' => 'richtext', 'data' => ['variant' => 'standard', 'eyebrow' => '', 'title' => '', 'intro' => '', 'measure' => 'normal', 'text' => '<h2>SEO je Sprache</h2><p>yrewrite speichert Titel, Beschreibung, Adresse und „nicht indexieren“ jetzt je Sprache. fluid zieht mit: Seiteneinstellungen, Suche und Import arbeiten je Sprache.</p>']],
                ['type' => 'richtext', 'data' => ['variant' => 'standard', 'eyebrow' => '', 'title' => '', 'intro' => '', 'measure' => 'normal', 'text' => '<h2>Außerdem</h2><ul><li><strong>Ruhigeres Spaltenraster:</strong> feine, durchgehende Linien statt Strichelung.</li><li><strong>Vorschlag an den Core:</strong> Uploads in Teilen für große Dateien, nutzbar für alle AddOns (<a href="https://github.com/redaxo/core/issues/6905">Issue #6905</a>).</li></ul><p>Neue Versionen: fluid 1.0.0-beta.62, fluid plus beta.46, image_editor beta.6, quickbar beta.15, video_editor beta.9. Sie verlangen den Core-Stand vom 22. Dezember.</p>']],
                $cta('news'),
            ],
        ],

        // ------------------------------------------------------------------ Post: proxy, fonts, core of 21 Dec (fluid beta.62)
        [
            'slug' => 'proxy-schriften-core', 'title' => 'Neu: ein Proxy für alles Externe, Schriften vom eigenen Server – und fluid auf dem neuen Core', 'parent' => 'neuigkeiten',
            'post' => ['date' => '2026-12-22', 'author' => 'KLXM Crossmedia', 'image' => 'fluid-proxy-system.jpg', 'tags' => 'fluid, fluid plus, Neu', 'excerpt' => 'klxm/proxy bündelt alle Abrufe bei Drittanbietern an einer Stelle, klxm/fonts liefert Schriften von der eigenen Domain, und fluid ist an den REDAXO-Core vom 21. Dezember angepasst.'],
            'blocks' => [
                ['type' => 'richtext', 'data' => ['variant' => 'article', 'eyebrow' => '', 'title' => '', 'intro' => '', 'measure' => 'normal', 'text' => '<p class="t-lead">Karten, Schriften, Vorschaubilder von YouTube: Vieles auf einer Website kommt von anderen Servern. Mit fluid spricht der Browser der Besucher trotzdem nur mit der eigenen Website. Dafür gibt es jetzt ein eigenes Basis-AddOn – den Proxy. Auf ihm bauen die neuen Schriften auf. Und fluid hält Schritt mit dem REDAXO-Core, der sein Backend gerade auf Komponenten umstellt.</p>']],
                ['type' => 'media_text', 'data' => ['variant' => 'right', 'title' => 'Ein Proxy für alles Externe', 'text' => '<p>Bisher hatte jedes AddOn seinen eigenen kleinen Proxy – Karten, Video-Player, Consent-Tool, jeweils mit eigener Positivliste, eigenem Cache und eigenen Regeln. <a href="https://github.com/KLXM/proxy">proxy</a> bündelt das an einer Stelle. AddOns sagen nur noch, <em>was</em> sie laden dürfen:</p><ul><li><strong>Karten</strong> (maps): Kacheln, Kartenschriften, Adresssuche, Routen und Wetter</li><li><strong>Schriften</strong> (fonts): Katalog und Schriftdateien</li><li><strong>YouTube und Vimeo</strong> (consent_kit): Vorschaubilder für den Platzhalter</li></ul><p>Der Server holt beim Anbieter, prüft und speichert die Antwort. Der Anbieter sieht weder IP-Adresse noch Cookies der Besucher.</p>', 'image' => 'fluid-proxy-system.jpg', 'ratio' => '3:2', 'split' => 'even']],
                ['type' => 'richtext', 'data' => ['variant' => 'standard', 'eyebrow' => '', 'title' => '', 'intro' => '', 'measure' => 'normal', 'text' => '<h2>Sicher voreingestellt</h2><p>Sicherheitsrelevanter Code steckt jetzt nur noch einmal im System – und ist entsprechend gründlich:</p><ul><li><strong>Positivliste je Quelle:</strong> Abgerufen wird nur, was ein AddOn ausdrücklich erlaubt. Tricks mit Adressen wie <code>example.org.andere-domain.de</code> oder <code>..</code> laufen ins Leere.</li><li><strong>Nur passende Inhalte:</strong> HTML, SVG und Skripte liefert der Proxy nie aus – sie würden sonst auf der eigenen Domain laufen.</li><li><strong>Grenzen:</strong> Größe je Antwort, kurze Zeitlimits, ein ausgefallener Anbieter wird kurz pausiert. Gibt es eine ältere Kopie, kommt die.</li><li><strong>Kein freier Kachel-Server für andere:</strong> Anfragen an Anbieter sind je Besucher begrenzt; die IP-Adresse wird dafür nur gehasht.</li><li><strong>Schnell:</strong> Cache mit <code>ETag</code>, gzip und Bereichsanfragen. Abgerufen wird über den HTTP-Client des Cores, also auch über einen dort eingestellten Proxy-Server.</li></ul><p>Admins sehen unter <strong>System › Proxy</strong> alle Quellen mit Speicherort, Lebensdauer, Grenzen und Größe, räumen auf und prüfen, welche Quelle eine Adresse erlaubt. Auf der Konsole gibt es <code>proxy:stats</code>, <code>proxy:clean</code> und <code>proxy:fetch</code>. Eigene AddOns melden eine Quelle mit einer kleinen Klasse und <code>#[AsProxySource]</code> an.</p>']],
                ['type' => 'media_text', 'data' => ['variant' => 'left', 'title' => 'Schriften vom eigenen Server', 'text' => '<p>Das zweite neue Basis-AddOn, <a href="https://github.com/KLXM/fonts">fonts</a>, holt Schriften aus der Google-Fonts-Sammlung über den Proxy und liefert sie von der eigenen Domain aus. fluid bringt dafür keine Schriftdateien mehr mit – geladen wird nur, was ein Kit oder das Design wirklich braucht.</p><ul><li><strong>Im Style-Editor:</strong> Die Lupe neben jedem Schrift-Feld öffnet die Suche in fast 2.000 Schriften, mit Live-Vorschau und eigenem Probetext.</li><li><strong>Eigene Hausschrift:</strong> hochladen als woff2, woff, ttf oder otf, auch als ZIP – mit Prüfung, ob die Datei fürs Web taugt und eingebettet werden darf.</li><li><strong>Aufräumen:</strong> Schriften, die keine Seite mehr nutzt, verschwinden mit einem Klick.</li></ul><p><a href="/schriften">Zur Seite „Schriften“</a></p>', 'image' => 'fluid-schriften-suche.jpg', 'ratio' => '3:2', 'split' => 'even']],
                ['type' => 'media_text', 'data' => ['variant' => 'right', 'title' => 'Schritt gehalten mit dem Core', 'text' => '<p>Der REDAXO-Core hat am 21. Dezember sein Backend umgebaut: Statt Fragmenten gibt es Komponenten, Formularfelder sind neu gestaltet. fluid zieht mit:</p><ul><li><strong>„+ Block in Spalte“</strong> im Spaltenraster nutzt jetzt die Auswahl des Cores – wie die normale Modulauswahl.</li><li><strong>Ja/Nein-Felder als Schalter:</strong> <code>#[Checkbox(switch: true)]</code> gilt auch in fluid, im Backend wie auf der Website.</li><li><strong>Ruhigeres Raster:</strong> Die Spalten im Backend haben einen feinen durchgehenden Rahmen statt einer gestrichelten Linie.</li></ul><p>Für yrewrite haben wir eine kleine Korrektur eingereicht, damit die Einstellungsseite mit dem neuen Core läuft.</p>', 'image' => 'fluid-backend-spalten-core.jpg', 'ratio' => '4:3', 'split' => 'even']],
                ['type' => 'richtext', 'data' => ['variant' => 'standard', 'eyebrow' => '', 'title' => '', 'intro' => '', 'measure' => 'normal', 'text' => '<h2>Was das für Projekte heißt</h2><p>proxy und fonts kommen über Composer als Abhängigkeit mit – es gibt nichts extra zu installieren. Beide AddOns kennen fluid nicht und laufen in jedem REDAXO-6-Projekt. fluid verlangt ab 1.0.0-beta.62 den Core-Stand vom 21. Dezember.</p>']],
                $cta('news'),
            ],
        ],

        // ------------------------------------------------------------------ Post: news since the end of November (fluid beta.61)
        [
            'slug' => 'neu-seit-ende-november', 'title' => 'Neu seit Ende November: Karten, PDF, Video.js – und die Arbeitsversion im Core', 'parent' => 'neuigkeiten',
            'post' => ['date' => '2026-12-12', 'author' => 'KLXM Crossmedia', 'image' => 'fluid-karten.jpg', 'tags' => 'fluid, fluid plus, Neu', 'excerpt' => 'Karten und PDFs ohne Drittanbieter, Video.js, nav, Markdown direkt auf der Seite – und der REDAXO-Core übernimmt die Arbeitsversion. Ein Überblick über zwei Wochen.'],
            'blocks' => [
                ['type' => 'richtext', 'data' => ['variant' => 'article', 'eyebrow' => '', 'title' => '', 'intro' => '', 'measure' => 'normal', 'text' => '<p class="t-lead">Zwei Wochen seit dem Umstieg auf yrewrite – und es ist viel passiert: Karten und PDFs ohne Drittanbieter, Video.js, ein neues AddOn für die Navigation, Markdown direkt auf der Seite und ein Fenster „Darstellung“ für Besucher. Dazu übernimmt der REDAXO-Core jetzt die Arbeitsversion, auf der fluid aufbaut. Ein Überblick.</p>']],
                ['type' => 'media_text', 'data' => ['variant' => 'right', 'title' => 'Karten in den Farben der Website', 'text' => '<p>Das neue AddOn <a href="https://github.com/KLXM/maps">maps</a> ist die REDAXO-6-Fassung von vector_maps. Das Element „Karte“ nutzt es:</p><ul><li><strong>Ohne Kontakt zu Dritten:</strong> Kacheln, Schriften und Suche laufen über den eigenen Server, mit Cache.</li><li><strong>Passend zur Website:</strong> Die Karte übernimmt die Farben des Designs, hell und dunkel.</li><li><strong>Viele Orte:</strong> Kartenprofile mit Orten aus einer Tabelle, mit Suche, Filter und „In der Nähe“.</li><li><strong>Karte als Bild:</strong> Der Server zeichnet sie als SVG – ganz ohne JavaScript.</li></ul><p><a href="/karten">Zur Seite „Karten“</a></p>', 'image' => 'fluid-karten.jpg', 'ratio' => '3:2', 'split' => 'even']],
                ['type' => 'richtext', 'data' => ['variant' => 'standard', 'eyebrow' => '', 'title' => '', 'intro' => '', 'measure' => 'normal', 'text' => '<h2>PDFs mit scharfen Karten</h2><p><a href="https://github.com/KLXM/pdf">pdf</a> ist ein schlankes AddOn für <a href="https://github.com/dompdf/dompdf">dompdf</a>: PDFs aus HTML, sicher voreingestellt und ohne Backend-Seiten. Die SVG-Karten von maps landen gestochen scharf im Dokument, Bilder des Media Managers werden beim Erzeugen eingebettet. Das Beispiel auf der Seite „Karten“ erzeugt eine Anfahrt mit den fünf nächsten Orten.</p>']],
                ['type' => 'richtext', 'data' => ['variant' => 'standard', 'eyebrow' => '', 'title' => '', 'intro' => '', 'measure' => 'normal', 'text' => '<h2>Die Arbeitsversion kommt jetzt vom Core</h2><p>Auf der Website bearbeitest du einen Entwurf und veröffentlichst ihn als Ganzes. So arbeitet jetzt auch der REDAXO-Core: Er startet die Arbeitsversion mit dem Live-Stand, veröffentlicht sie als Ganzes und zeigt im Backend, welche Seiten unveröffentlichte Änderungen haben. fluid nutzt das ab 1.0.0-beta.61 – veröffentlichte Elemente behalten ihre ID, und Website und Backend sehen denselben Stand.</p>']],
                ['type' => 'richtext', 'data' => ['variant' => 'standard', 'eyebrow' => '', 'title' => '', 'intro' => '', 'measure' => 'normal', 'text' => '<h2>Video und Audio mit Video.js</h2><p>Das Element „Video &amp; Audio“ spielt jetzt mit <a href="https://github.com/KLXM/videojs">Video.js</a>: eigene Dateien mit Webfassungen, Standbild und Untertiteln aus video_editor, Audio mit Cover und Kapiteln. YouTube und Vimeo stehen mit consent_kit hinter einem Platzhalter – das Vorschaubild kommt vom eigenen Server, nicht vom Anbieter. Farben und Ecken des Players kommen aus dem Kit.</p><p><a href="/video">Zur Seite „Video“</a></p>']],
                ['type' => 'richtext', 'data' => ['variant' => 'standard', 'eyebrow' => '', 'title' => '', 'intro' => '', 'measure' => 'normal', 'text' => '<h2>Navigation mit nav</h2><p><a href="https://github.com/KLXM/nav">nav</a> löst navigation_array ab: die Navigation als Baum, mit Werkzeugen für Menüs, Brotkrumen und Sitemaps. Mit yrewrite beginnt sie bei der Domain der Website, Datenlisten hängen ihre Einträge an. Das Kit zeigt „Titel in der Navigation“ und öffnet Menüpunkte auf Wunsch in einem neuen Fenster.</p><p><a href="/navigation">Zur Seite „Navigation“</a></p>']],
                ['type' => 'richtext', 'data' => ['variant' => 'standard', 'eyebrow' => '', 'title' => '', 'intro' => '', 'measure' => 'normal', 'text' => '<h2>Markdown direkt auf der Seite</h2><p>Textfelder können ein eigenes Profil von <a href="https://github.com/KLXM/tiptap">tiptap</a> haben, zum Beispiel Markdown. Solche Felder bearbeitest du jetzt auch direkt auf der Seite; die Taste „Quelltext“ wechselt an derselben Stelle zwischen formatierter Ansicht und Markdown. Ein Beispiel steht auf der Seite <a href="/fluid-projekt">fluid-Projekt</a>.</p>']],
                ['type' => 'richtext', 'data' => ['variant' => 'standard', 'eyebrow' => '', 'title' => '', 'intro' => '', 'measure' => 'normal', 'text' => '<h2>„Darstellung“ für Besucher</h2><p>Das Kit NativeCSS bringt ein Fenster „Darstellung“ mit Profilen: „Wie mein Gerät“, „Besser sehen“, „Leichter lesen“, „Ruhige Seite“ und „Mit Tastatur“. Unter „Selbst einstellen“ lässt sich alles einzeln anpassen. Auf dem Handy öffnet es mittig über der Seite.</p>']],
                ['type' => 'richtext', 'data' => ['variant' => 'standard', 'eyebrow' => '', 'title' => '', 'intro' => '', 'measure' => 'normal', 'text' => '<h2>Außerdem</h2><ul><li><strong>Kits mit eigenem Framework:</strong> Ein Kit muss nicht jedes Element ausgeben – das Beispiel <a href="https://github.com/KLXM/fluid_kit_bulma">fluid_kit_bulma</a> zeigt, wie es mit Bulma geht.</li><li><strong>Schneller mit offenen Editoren:</strong> Live-Updates halten keine Verbindung mehr offen; Seiten und Bilder warten nicht mehr auf offene Editor-Tabs.</li><li><strong>Video-Poster als WebP</strong> statt AVIF – sie entstehen beim ersten Aufruf viel schneller.</li><li><strong>consent_kit:</strong> Platzhalter für YouTube und Vimeo mit Vorschaubild vom eigenen Server.</li><li><strong>quickbar:</strong> der Nachfolger von quick_navigation für REDAXO 6 – Befehlspalette, Favoriten und Farben fürs Backend.</li><li><strong>Backend:</strong> Hilfe und Entwickler-Referenz mit Inhaltsverzeichnis, die Schlüssel des MCP-Servers als Reiter unter fluid.</li><li><strong>Schritt gehalten mit dem Core:</strong> neue Aktionen im Kopf der Elemente, Beschriftungen über den Feldern, Dialoge des Cores.</li></ul>']],
                $cta('news'),
            ],
        ],

        // ------------------------------------------------------------------ Post: yrewrite instead of an own rewriter (fluid beta.50)
        [
            'slug' => 'fluid-yrewrite', 'title' => 'fluid setzt auf yrewrite – ohne eigenen Rewriter', 'parent' => 'neuigkeiten',
            'post' => ['date' => '2026-11-30', 'author' => 'KLXM Crossmedia', 'image' => 'fluid-yrewrite-seite.jpg', 'tags' => 'fluid, yrewrite, Neu', 'excerpt' => 'Adressen, Domains und SEO-Felder kommen jetzt von yrewrite. Adressen von Datensätzen lassen sich vorläufig frei festlegen, routes wird zur Ergänzung.'],
            'blocks' => [
                ['type' => 'richtext', 'data' => ['variant' => 'article', 'eyebrow' => '', 'title' => '', 'intro' => '', 'measure' => 'normal', 'text' => '<p class="t-lead">fluid kommt ab sofort ohne eigenen Rewriter aus und setzt auf REDAXO-Standards. Adressen, Domains und SEO-Felder liefert <a href="https://github.com/yakamara/yrewrite">yrewrite</a> – das AddOn, das viele REDAXO-Projekte längst kennen.</p><p>Das eigene Adress-System war nötig, als es yrewrite für REDAXO 6 noch nicht gab. Jetzt gibt es yrewrite 3, und damit einen Standard. Auf den setzt fluid: ein AddOn für Adressen, das alle kennen und gemeinsam pflegen, statt zweier Lösungen nebeneinander. Danke an Yakamara und alle, die daran mitarbeiten.</p>']],
                ['type' => 'media_text', 'data' => ['variant' => 'right', 'title' => 'SEO direkt auf der Seite', 'text' => '<p>In den Seiteneinstellungen stehen jetzt die Felder von yrewrite: eigene Adresse, Titel, Beschreibung, Bild für soziale Netzwerke, „nicht indexieren“ und kanonische Adresse. Redakteure pflegen sie auf der Website, im Backend stehen dieselben Werte. Es gelten die Rechte von yrewrite.</p><p>Gut zu wissen: yrewrite speichert diese Angaben je Seite. Sie gelten für alle Sprachen.</p>', 'image' => 'fluid-yrewrite-seite.jpg', 'ratio' => '3:2', 'split' => 'even']],
                ['type' => 'media_text', 'data' => ['variant' => 'left', 'title' => 'Adressen von Datensätzen: frei definierbar – vorläufig', 'text' => '<p>fluid schreibt selbst keine Adressen um. Ein Datensatz steht unter <code>?eintrag=5</code> an der Adresse seiner Seite. Liefert ein Rewriter schönere Adressen, wählst du das Schema je Tabelle im Backend unter <strong>fluid → Adressen</strong> – oder legst es als Klasse fest.</p><ul><li><strong>URL-Profil:</strong> der Schlüssel des Profils als Parameter</li><li><strong>Muster mit Trigger:</strong> etwa <code>{page}/projekt/{slug}</code></li><li><strong>Eigene Schemata:</strong> eine Klasse mit <code>#[AsFluidUrlSchema]</code>, ihre Felder erscheinen im Backend</li></ul><p>Menü, Links, Seitenkopf, Sitemap und Editor nutzen dann überall dieselbe Adresse.</p><p><strong>Vorläufig:</strong> Diese Schemata sind vorläufig: Sie gelten, bis es für REDAXO 6 eine allgemeine Lösung gibt – bevorzugt das URL-AddOn. Dann wird fluid darauf umgestellt.</p>', 'image' => 'fluid-yrewrite-adressen.jpg', 'ratio' => '3:2', 'split' => 'even']],
                ['type' => 'richtext', 'data' => ['variant' => 'standard', 'eyebrow' => '', 'title' => '', 'intro' => '', 'measure' => 'normal', 'text' => '<h2>Ein Schema im Backend</h2><p>Jedes Schema bringt seine eigenen Felder mit. Was im Code festgelegt ist, geht vor; das Backend zeigt es dann nur an.</p>']],
                ['type' => 'media_text', 'data' => ['variant' => 'right', 'title' => 'Muster mit Trigger', 'text' => '<p>Platzhalter für Seite, Titel, ID und jedes Feld des Datensatzes.</p>', 'image' => 'fluid-yrewrite-muster.jpg', 'ratio' => '3:2', 'split' => 'even']],
                ['type' => 'media_text', 'data' => ['variant' => 'left', 'title' => 'routes ergänzt yrewrite', 'text' => '<p>Das AddOn <a href="https://github.com/KLXM/routes">routes</a> ist kein Rewriter mehr. Es ergänzt yrewrite um das, was dort fehlt. In fluid plus ist es dabei, in fluid ist es freiwillig – und es läuft auch ohne fluid:</p><ul><li><strong>GEO:</strong> llms.txt, jede Seite als Markdown, Regeln für KI-Crawler</li><li><strong>Weiterleitungen</strong> mit Platzhaltern und 410, dazu ein 404-Protokoll ohne IP-Adressen</li><li><strong>Kurzlinks</strong> mit Klicks und Ablaufdatum</li><li><strong>IndexNow:</strong> Änderungen an Bing &amp; Co. melden</li><li><strong>Eine Anmeldung</strong> für mehrere Domains</li></ul><p>Die Einstellungen stehen je Domain im Backend oder als Klasse mit <code>#[AsRoutesDomain]</code>.</p>', 'image' => 'fluid-yrewrite-routes.jpg', 'ratio' => '3:2', 'split' => 'even']],
                ['type' => 'media_text', 'data' => ['variant' => 'right', 'title' => '„SEO & KI“ für Redakteure', 'text' => '<p>Mit routes und fluid plus zeigt der Editor Hinweise zur Seite: Was fehlt, was lässt sich verbessern, was ist schon gut? Mit Punktzahl, in verständlicher Sprache – für eine Seite oder die ganze Website.</p>', 'image' => 'fluid-yrewrite-seo.jpg', 'ratio' => '3:2', 'split' => 'even']],
                ['type' => 'media_text', 'data' => ['variant' => 'left', 'title' => 'Kurzlinks in den Seiteneinstellungen', 'text' => '<p>Wunschadresse eintragen, auf Wunsch mit Ablaufdatum – fertig. Der Link liegt gleich in der Zwischenablage.</p>', 'image' => 'fluid-yrewrite-kurzlink.jpg', 'ratio' => '3:2', 'split' => 'even']],
                $cta('news'),
            ],
        ],

        // ------------------------------------------------------------------ Post: ordinary modules like elements (fluid beta.43)
        [
            'slug' => 'module-wie-elemente', 'title' => 'Neu: normale Module bearbeiten, verschieben und löschen – direkt auf der Seite', 'parent' => 'neuigkeiten',
            'post' => ['date' => '2026-11-30', 'author' => 'KLXM Crossmedia', 'image' => 'fluid-module-leiste2.jpg', 'tags' => 'fluid, Module, Neu', 'excerpt' => 'Gewöhnliche REDAXO-Module bekommen auf der Website die Leiste der fluid-Elemente – ohne eine Zeile Code zu ändern.'],
            'blocks' => [
                ['type' => 'richtext', 'data' => ['variant' => 'article', 'eyebrow' => '', 'title' => '', 'intro' => '', 'measure' => 'normal', 'text' => '<p class="t-lead">Normale REDAXO-Module fühlen sich auf der Website jetzt an wie fluid-Elemente: bearbeiten, verschieben, löschen und danach einfügen – direkt auf der Seite, ohne Umweg ins Backend.</p><p>fluid pflegt schon lange auch Module, die es nicht kennt: Ihre Felder erscheinen in der Seitenleiste. Verschieben und Löschen ging bisher aber nur im Backend. Mit fluid 1.0.0-beta.45 bekommen normale Module dieselbe Leiste wie die Elemente.</p>']],
                ['type' => 'media_text', 'data' => ['variant' => 'right', 'title' => 'Die Leiste am Modul', 'text' => '<p>Das gelbe <strong>M</strong> zeigt, dass hier ein normales REDAXO-Modul steht – Elemente haben keins.</p><ul><li><strong>Bearbeiten</strong> öffnet das Formular des Moduls in der Seitenleiste – bei Modulen mit eigenem <code>input()</code> das Formular des Cores.</li><li><strong>↑ ↓</strong> verschiebt das Modul.</li><li><strong>Online</strong> schaltet es offline und wieder online.</li><li><strong>⋯</strong> kopiert, schneidet aus oder dupliziert – Einfügen geht auch zwischen Modulen und Elementen.</li><li><strong>✕</strong> löscht es – im Entwurf, live erst nach dem Veröffentlichen.</li><li>Das runde <strong>+</strong> fügt danach ein weiteres Modul oder Element ein, auch Module mit eigenem <code>input()</code>.</li></ul><p>Kurz: Alles, was ein Modul im Backend kann, geht jetzt auch auf der Website.</p>', 'image' => 'ohne-plus-modul-leiste2.jpg', 'ratio' => '3:2', 'split' => 'even']],
                ['type' => 'richtext', 'data' => ['variant' => 'standard', 'eyebrow' => '', 'title' => '', 'intro' => '', 'measure' => 'normal', 'text' => '<h2>Für wen das wichtig ist</h2><p>Für alle, die fluid ohne fluid plus einsetzen: mit eigenen Modulen und Templates, im eigenen Design. Eine bestehende REDAXO-Website lässt sich so auf der Seite pflegen, ohne ein Modul umzuschreiben. Wer mehr möchte – Text direkt auf der Seite tippen, Spalten, Abschnitte –, macht aus einem Modul mit wenigen Zeilen ein fluid-Element.</p><h2>Außerdem für fluid ohne fluid plus</h2><ul><li>„Erste Schritte“ bietet Beispielseiten nur an, wenn ein Kit sie mitbringt, und die leere Startseite nutzt das Template des Projekts.</li><li>Ein Element, das nach einem Modul eingefügt wird, landet dort – nicht mehr ganz oben.</li><li>Bei Spalten verdeckt die Leiste nicht mehr „+ Block in diese Spalte“.</li><li>„Design“ erscheint nur, wenn es etwas zu gestalten gibt; ein kleines eigenes Kit macht die Farben des eigenen Templates im Design-Editor änderbar.</li><li>Der Selbsttest läuft auch ohne fluid plus.</li></ul><p>Wie das alles zusammenspielt, zeigt die Anleitung <a href="/news/fluid-ohne-fluid-plus-schritt-fuer-schritt-zur-eigenen-kleinen-website">fluid ohne fluid plus: Schritt für Schritt zur eigenen kleinen Website</a>.</p>']],
                $cta('edit'),
            ],
        ],

        // ------------------------------------------------------------------ Post: fluid without fluid plus (step by step)
        [
            'slug' => 'fluid-ohne-plus', 'title' => 'fluid ohne fluid plus: Schritt für Schritt zur eigenen kleinen Website', 'parent' => 'neuigkeiten',
            'post' => ['date' => '2026-11-29', 'author' => 'KLXM Crossmedia', 'image' => 'fluid-ohne-plus.jpg', 'tags' => 'fluid, Anleitung, Module', 'excerpt' => 'Template, Modul, Element, Spalten: wie du mit fluid allein und eigenem Design eine kleine Website baust und sie direkt auf der Seite pflegst.'],
            'blocks' => [
                ['type' => 'richtext', 'data' => ['variant' => 'article', 'eyebrow' => '', 'title' => '', 'intro' => '', 'measure' => 'normal', 'text' => '<p class="t-lead">fluid läuft auch ohne fluid plus. Dann bearbeitest du die Module und Templates deines eigenen Projekts direkt auf der Website – ohne Kit, ohne fertige Elemente, in deinem eigenen Design. Diese Anleitung baut Schritt für Schritt eine kleine Website: die „Gärtnerei Musterstadt“ mit Startseite, Angebot und Kontakt.</p><p>Jeden Schritt haben wir in einer frischen Installation nur mit fluid nachgebaut; die Screenshots stammen von dort. Die fertigen Dateien liegen im AddOn fluid unter <code>examples/ohne-kit/</code>.</p><h2>Die Schritte</h2><ol><li>REDAXO 6 und fluid installieren</li><li>Ein Template anlegen</li><li>Seiten anlegen</li><li>Ein einfaches Modul</li><li>Anreichern: vom Modul zum fluid-Element</li><li>Ein Element mit Link</li><li>Spalten</li><li>Den Seitenkopf fluid überlassen</li><li>Das eigene Design im Design-Editor</li></ol><p class="t-warn"><strong>In Entwicklung:</strong> REDAXO 6 entsteht im Branch 6.x von redaxo/core. Die Anleitung entspricht fluid 1.0.0-beta.45 vom November 2026 – Namen und Details können sich noch ändern.</p>']],
                ['type' => 'richtext', 'data' => ['variant' => 'standard', 'eyebrow' => '', 'title' => '', 'intro' => '', 'measure' => 'normal', 'text' => '<h2>1. REDAXO 6 und fluid installieren</h2><p>Am schnellsten geht es mit dem Installationsskript von fluid: <code>--core</code> nimmt nur fluid, ohne fluid plus. In einem bestehenden REDAXO-6-Projekt genügt Composer. fluid bringt nur tiptap (Text-Editor) mit. Für schöne Adressen und SEO-Felder installierst du yrewrite dazu. Wie du Menüs baust und ob du Alternativtexte mit meta_extras pflegst, entscheidest du selbst – fluid plus bringt alles mit.</p>']],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => '', 'intro' => '', 'note' => '', 'items' => [['file' => 'Neues Projekt', 'lang' => 'bash', 'code' => 'curl -fsSLO https://raw.githubusercontent.com/KLXM/fluid/main/install-dev.sh
bash install-dev.sh meine-seite --core'], ['file' => 'Bestehendes Projekt', 'lang' => 'bash', 'code' => 'composer require klxm/fluid:^1.0@beta
php bin/console migrate']]]],
                ['type' => 'media_text', 'data' => ['variant' => 'right', 'title' => 'Erste Schritte', 'text' => '<p>Solange es keine Seiten gibt, zeigt fluid angemeldeten Admins „Willkommen bei fluid“. <strong>Leere Startseite anlegen</strong> legt die Startseite mit dem Standard-Template des Projekts an und öffnet den Bearbeiten-Modus. Besucher sehen bis dahin „Diese Website wird gerade eingerichtet“.</p>', 'image' => 'ohne-plus-erste-schritte.jpg', 'ratio' => '3:2', 'split' => 'even']],
                ['type' => 'richtext', 'data' => ['variant' => 'standard', 'eyebrow' => '', 'title' => '', 'intro' => '', 'measure' => 'normal', 'text' => '<h2>2. Ein Template anlegen</h2><p>Ein Template ist in REDAXO 6 eine Klasse mit <code>#[AsTemplate]</code>; das Markup steht in einer View-Datei daneben. Das Projekt bringt <code>src/Template/DefaultTemplate.php</code> schon mit – wir ändern nur die View und legen ein Stylesheet an. fluid braucht kein eigenes Template: Die Leiste zum Bearbeiten hängt sich an jede Seite. Das Menü zeigt alle Hauptkategorien, die online sind.</p>']],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => '', 'intro' => '', 'note' => '', 'items' => [['file' => 'src/Template/DefaultTemplate.php', 'lang' => 'php', 'code' => '<?php

namespace Project\\Template;

use Override;
use Redaxo\\Core\\Content\\ArticleContent;
use Redaxo\\Core\\Content\\AsTemplate;
use Redaxo\\Core\\Content\\Template;
use Redaxo\\Core\\View\\HasView;

#[AsTemplate(\'default\', \'Default\')]
final class DefaultTemplate extends Template
{
    use HasView;

    #[Override]
    public function render(ArticleContent $content): string
    {
        // The markup lives in the co-located DefaultTemplate.view.php.
        return $this->renderView($content);
    }
}'], ['file' => 'src/Template/DefaultTemplate.view.php', 'lang' => 'php', 'code' => '<?php

use Redaxo\\Core\\Content\\ArticleContent;
use Redaxo\\Core\\Content\\Category;

use function Redaxo\\Core\\View\\escape;

return static function (ArticleContent $content): void { ?>
    <!DOCTYPE html>
    <html lang="de">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?= escape($content->article->name) ?> – Gärtnerei Musterstadt</title>
        <link rel="stylesheet" href="/css/site.css">
    </head>
    <body>
        <header class="site-head">
            <a class="site-name" href="/">Gärtnerei Musterstadt</a>
            <nav>
                <?php foreach (Category::getRootCategories(true) as $category): ?>
                    <a href="<?= escape($category->getUrl()) ?>"><?= escape($category->name) ?></a>
                <?php endforeach ?>
            </nav>
        </header>
        <main id="main">
            <?= $content->renderContent() ?>
        </main>
        <footer class="site-foot">Gärtnerei Musterstadt · Gartenweg 1 · 12345 Musterstadt</footer>
    </body>
    </html>
<?php };'], ['file' => 'public/css/site.css', 'lang' => 'css', 'code' => '/* Gärtnerei Musterstadt – the whole design of the small website */
:root { --ink: #1f2a1f; --text: #3d4a3d; --paper: #f4f1ea; --surface: #fff; --accent: #2f6b3b; }
* { box-sizing: border-box; }
body { margin: 0; background: var(--paper); color: var(--text); font: 17px/1.65 system-ui, sans-serif; }
a { color: var(--accent); }
h1, h2, h3 { color: var(--ink); line-height: 1.2; }

.site-head, main, .site-foot { max-width: 60rem; margin: 0 auto; padding: 1rem 1.25rem; }
.site-head { display: flex; flex-wrap: wrap; gap: .5rem 1.5rem; align-items: baseline; }
.site-name { margin-right: auto; color: var(--ink); font-weight: 700; font-size: 1.2rem; text-decoration: none; }
.site-head nav { display: flex; gap: 1.25rem; }
.site-head nav a { text-decoration: none; }
.site-foot { color: #6b746b; font-size: .9rem; }

/* module „Text“ */
.text { background: var(--surface); padding: 1.5rem 1.75rem; border-radius: var(--radius, 14px); margin-block: 1.25rem; }

/* element „Text & Bild“ */
.text-bild { display: flex; flex-wrap: wrap; gap: 1.5rem; align-items: center; margin-block: 2rem; }
.text-bild > * { flex: 1 1 18rem; }
.text-bild img { width: 100%; height: auto; border-radius: var(--radius, 14px); }
.text-bild--rechts { flex-direction: row-reverse; }

/* element „Aufruf“ */
.aufruf { background: var(--accent); color: #fff; padding: 2rem; border-radius: var(--radius, 14px); margin-block: 2rem; text-align: center; }
.aufruf h2 { color: #fff; margin-top: 0; }
.aufruf a { display: inline-block; padding: .6rem 1.4rem; border-radius: 999px; background: #fff; color: var(--accent); font-weight: 650; text-decoration: none; }']]]],
                ['type' => 'media_text', 'data' => ['variant' => 'left', 'title' => '3. Seiten anlegen', 'text' => '<p>Seiten legst du wie gewohnt in der Struktur an – oder auf der Website über <strong>⋯ → Seiten</strong>. Neue Kategorien sind offline; ein Klick auf „offline“ schaltet sie online. Dann stehen sie im Menü, die Adressen wie <code>/angebot</code> kommen von yrewrite.</p>', 'image' => 'ohne-plus-struktur.jpg', 'ratio' => '3:2', 'split' => 'even']],
                ['type' => 'richtext', 'data' => ['variant' => 'standard', 'eyebrow' => '', 'title' => '', 'intro' => '', 'measure' => 'normal', 'text' => '<h2>4. Ein einfaches Modul</h2><p>Module sind in REDAXO 6 Klassen: Felder als Eigenschaften mit den Feld-Attributen des Cores, die Ausgabe in <code>output()</code>. fluid kennt dieses Modul nicht – und kann es trotzdem auf der Website pflegen.</p>']],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => '', 'intro' => '', 'note' => '', 'items' => [['file' => 'src/Module/TextModule.php', 'lang' => 'php', 'code' => '<?php

namespace Project\\Module;

use Redaxo\\Core\\Content\\AsModule;
use Redaxo\\Core\\Content\\Module;
use Redaxo\\Core\\Form\\Field\\Text;
use Redaxo\\Core\\Form\\Field\\Textarea;

use function Redaxo\\Core\\View\\escape;

#[AsModule(\'text\', \'Text\')]
final class TextModule extends Module
{
    #[Text(\'Überschrift\')]
    public string $headline = \'\';

    #[Textarea(\'Text\', rows: 6)]
    public string $text = \'\';

    public function output(): string
    {
        $html = \'\' !== $this->headline ? \'<h2>\' . escape($this->headline) . \'</h2>\' : \'\';
        foreach (preg_split(\'~\\n\\s*\\n~\', trim($this->text)) ?: [] as $paragraph) {
            $html .= \'<p>\' . nl2br(escape(trim($paragraph))) . \'</p>\';
        }

        return \'<section class="text">\' . $html . \'</section>\';
    }
}']]]],
                ['type' => 'media_text', 'data' => ['variant' => 'right', 'title' => 'Einfügen', 'text' => '<p>Im Bearbeiten-Modus öffnet <strong>Ersten Block einfügen</strong> die Auswahl. Unter „REDAXO-Module“ stehen die Module des Projekts.</p>', 'image' => 'ohne-plus-auswahl-modul.jpg', 'ratio' => '3:2', 'split' => 'even']],
                ['type' => 'media_text', 'data' => ['variant' => 'left', 'title' => 'Ausfüllen', 'text' => '<p>Die Felder des Moduls erscheinen in der Seitenleiste – dasselbe Formular wie im Backend. <strong>Übernehmen</strong> legt das Modul im Entwurf an, <strong>Veröffentlichen</strong> bringt es live.</p>', 'image' => 'ohne-plus-modul-seitenleiste.jpg', 'ratio' => '3:2', 'split' => 'even']],
                ['type' => 'media_text', 'data' => ['variant' => 'right', 'title' => 'Auf der Seite', 'text' => '<p>Auch ein normales Modul bekommt die Leiste von fluid, erkennbar am gelben <strong>M</strong>: <strong>Bearbeiten</strong> öffnet sein Formular, ↑ ↓ verschiebt es, <strong>Online</strong> schaltet es offline, ⋯ kopiert, schneidet aus oder dupliziert, ✕ löscht, das runde <strong>+</strong> fügt danach ein. Alles, was ein Modul im Backend kann.</p>', 'image' => 'ohne-plus-modul-leiste2.jpg', 'ratio' => '3:2', 'split' => 'even']],
                ['type' => 'richtext', 'data' => ['variant' => 'standard', 'eyebrow' => '', 'title' => '', 'intro' => '', 'measure' => 'normal', 'text' => '<h2>5. Anreichern: vom Modul zum fluid-Element</h2><p>Ein fluid-Element ist ein Modul mit anderer Basisklasse. Drei Änderungen:</p><ol><li><strong>Klasse:</strong> erbt von <code>Klxm\\Fluid\\BlockModule</code> statt <code>Module</code>, der Schlüssel beginnt mit <code>fluid.</code>, dazu <code>#[AsFluidBlock]</code> für die Auswahl.</li><li><strong>Kit:</strong> <code>kit()</code> gibt <code>Kit::active()</code> zurück – ohne fluid plus und ohne eigenes Kit ist das <code>BareKit</code>: kein Kit, die Ausgabe schreibst du selbst.</li><li><strong>Bearbeiten auf der Seite:</strong> In <code>output()</code> macht <code>$this-&gt;edit(\'feld\')</code> ein Feld direkt auf der Seite bearbeitbar, mit <code>\'rich\'</code> als formatierten Text.</li></ol><p>Die Felder bleiben die des Cores. fluid hat gleichnamige mit Zusätzen (z. B. <code>width: \'half\'</code>) und eigene wie <code>RichText</code> (formatierter Text mit TipTap) und <code>Link</code>.</p>']],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => '', 'intro' => '', 'note' => '', 'items' => [['file' => 'src/Module/TextBild.php', 'lang' => 'php', 'code' => '<?php

namespace Project\\Module;

use Klxm\\Fluid\\BlockModule;
use Klxm\\Fluid\\Field\\AsFluidBlock;
use Klxm\\Fluid\\Field\\Choice;
use Klxm\\Fluid\\Field\\MediaPicker;
use Klxm\\Fluid\\Field\\RichText;
use Klxm\\Fluid\\Field\\Text;
use Klxm\\Fluid\\Kit;
use Klxm\\Fluid\\RichText as Html;
use Redaxo\\Core\\Content\\AsModule;
use Redaxo\\Core\\MediaPool\\Media;

use function Redaxo\\Core\\View\\escape;

#[AsModule(\'fluid.text_bild\', \'Text & Bild\')]
#[AsFluidBlock(icon: \'image\', nestable: true)]
final class TextBild extends BlockModule
{
    #[Text(\'Überschrift\', required: true)]
    public string $title = \'\';

    #[RichText(\'Text\')]
    public string $text = \'\';

    #[MediaPicker(\'Bild\', types: [\'jpg\', \'jpeg\', \'png\', \'webp\'])]
    public ?Media $image = null;

    #[Choice(\'Bild steht\', choices: [\'links\' => \'links\', \'rechts\' => \'rechts\'], width: \'half\')]
    public string $side = \'links\';

    // the active kit – without fluid plus and without an own kit: none (BareKit), the output stays ours
    public static function kit(): Kit
    {
        return Kit::active();
    }

    public function output(): string
    {
        $img = null !== $this->image
            ? \'<img src="\' . escape($this->image->getUrl()) . \'" alt="\' . escape($this->image->title) . \'">\'
            : \'\';

        return \'<section class="text-bild text-bild--\' . escape($this->side) . \'">\'
            . \'<div>\' . $img . \'</div>\'
            . \'<div><h2\' . $this->edit(\'title\') . \'>\' . escape($this->title) . \'</h2>\'
            . \'<div\' . $this->edit(\'text\', \'rich\') . \'>\' . Html::html($this->text) . \'</div></div>\'
            . \'</section>\';
    }
}']]]],
                ['type' => 'media_text', 'data' => ['variant' => 'right', 'title' => 'Elemente in der Auswahl', 'text' => '<p>Das Element erscheint in der Auswahl neben dem Modul. Gegenüber dem Modul kommt dazu: Text direkt auf der Seite tippen und in der Seitenleiste der Reiter „Abschnitt“ (Hintergrund, Abstände, Sprungmarke).</p>', 'image' => 'ohne-plus-element-seitenleiste.jpg', 'ratio' => '3:2', 'split' => 'even']],
                ['type' => 'media_text', 'data' => ['variant' => 'left', 'title' => 'Direkt auf der Seite', 'text' => '<p>Dank <code>edit()</code> tippst du Überschrift und Text direkt auf der Seite. <strong>Speichern</strong> legt den Entwurf ab, die Besucher sehen ihn erst nach dem Veröffentlichen.</p>', 'image' => 'ohne-plus-direkt-auf-der-seite.jpg', 'ratio' => '3:2', 'split' => 'even']],
                ['type' => 'richtext', 'data' => ['variant' => 'standard', 'eyebrow' => '', 'title' => '', 'intro' => '', 'measure' => 'normal', 'text' => '<h2>6. Ein Element mit Link</h2><p>Das Feld <code>Link</code> wählt eine Seite, ein Medium oder eine Adresse; gespeichert wird z. B. <code>redaxo://3</code>. <code>RichText::linkUrl()</code> macht daraus die Adresse der Seite – auch nachdem sie umbenannt wurde.</p>']],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => '', 'intro' => '', 'note' => '', 'items' => [['file' => 'src/Module/Aufruf.php', 'lang' => 'php', 'code' => '<?php

namespace Project\\Module;

use Klxm\\Fluid\\BlockModule;
use Klxm\\Fluid\\Field\\AsFluidBlock;
use Klxm\\Fluid\\Field\\Link;
use Klxm\\Fluid\\Field\\Text;
use Klxm\\Fluid\\Kit;
use Klxm\\Fluid\\RichText;
use Redaxo\\Core\\Content\\AsModule;

use function Redaxo\\Core\\View\\escape;

#[AsModule(\'fluid.aufruf\', \'Aufruf\')]
#[AsFluidBlock(icon: \'megaphone\', nestable: true)]
final class Aufruf extends BlockModule
{
    #[Text(\'Überschrift\', required: true)]
    public string $title = \'\';

    #[Text(\'Beschriftung des Knopfs\')]
    public string $label = \'Mehr erfahren\';

    #[Link(\'Ziel\')]
    public string $link = \'\';

    // the active kit – without fluid plus and without an own kit: none (BareKit), the output stays ours
    public static function kit(): Kit
    {
        return Kit::active();
    }

    public function output(): string
    {
        $url = \'\' !== $this->link ? RichText::linkUrl($this->link) ?? $this->link : \'\';

        return \'<section class="aufruf"><h2\' . $this->edit(\'title\') . \'>\' . escape($this->title) . \'</h2>\'
            . (\'\' !== $url ? \'<a href="\' . escape($url) . \'"\' . $this->edit(\'label\') . \'>\' . escape($this->label) . \'</a>\' : \'\')
            . \'</section>\';
    }
}']]]],
                ['type' => 'media_text', 'data' => ['variant' => 'right', 'title' => 'Link wählen', 'text' => '<p>In der Seitenleiste öffnet der Link-Knopf die Auswahl der Seiten; ebenso gehen Medien, E-Mail und eine freie Adresse.</p>', 'image' => 'ohne-plus-aufruf-seitenleiste.jpg', 'ratio' => '3:2', 'split' => 'even']],
                ['type' => 'richtext', 'data' => ['variant' => 'standard', 'eyebrow' => '', 'title' => '', 'intro' => '', 'measure' => 'normal', 'text' => '<h2>7. Spalten</h2><p>Für Spalten bringt fluid <code>LayoutBlock</code> mit – eine kleine Klasse genügt. Das Raster schreibt fluid (<code>.lay-grid</code>, <code>.lay-col</code>); ohne Kit kommt das CSS von dir. In die Spalten passen Elemente mit <code>nestable: true</code>.</p>']],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => '', 'intro' => '', 'note' => '', 'items' => [['file' => 'src/Module/Spalten.php', 'lang' => 'php', 'code' => '<?php

namespace Project\\Module;

use Klxm\\Fluid\\Kit;
use Klxm\\Fluid\\LayoutBlock;
use Redaxo\\Core\\Content\\AsModule;

#[AsModule(\'fluid.spalten\', \'Spalten\')]
final class Spalten extends LayoutBlock
{
    // the active kit – without fluid plus and without an own kit: none (BareKit), the output stays ours
    public static function kit(): Kit
    {
        return Kit::active();
    }
}'], ['file' => 'public/css/site.css (Ergänzung)', 'lang' => 'css', 'code' => '/* columns of the layout element (fluid writes .lay-grid / .lay-col; without a kit the design is ours) */
.lay-grid { display: flex; flex-wrap: wrap; gap: 1.5rem; margin-block: 1.5rem; }
.lay-grid > .lay-col { flex: var(--lay-w, 1) 1 16rem; min-width: 0; }
.lay-col--w1 { --lay-w: 1; } .lay-col--w2 { --lay-w: 2; } .lay-col--w3 { --lay-w: 3; } .lay-col--w4 { --lay-w: 4; }
.lay-col--w5 { --lay-w: 5; } .lay-col--w6 { --lay-w: 6; } .lay-col--w7 { --lay-w: 7; } .lay-col--w8 { --lay-w: 8; }
.lay-col--w9 { --lay-w: 9; } .lay-col--w10 { --lay-w: 10; }']]]],
                ['type' => 'media_text', 'data' => ['variant' => 'left', 'title' => 'Raster und Spalten', 'text' => '<p><strong>Layout (Spalten)</strong> einfügen, ein Raster wählen, dann <strong>+ Block in diese Spalte</strong>. Die Breite ziehst du am Griff zwischen den Spalten.</p>', 'image' => 'ohne-plus-spalten-leer.jpg', 'ratio' => '3:2', 'split' => 'even']],
                ['type' => 'media_text', 'data' => ['variant' => 'right', 'title' => 'Gefüllt', 'text' => '<p>Zwei Elemente „Text &amp; Bild“ nebeneinander. Auf schmalen Bildschirmen stehen die Spalten untereinander.</p>', 'image' => 'ohne-plus-spalten-bearbeiten.jpg', 'ratio' => '3:2', 'split' => 'even']],
                ['type' => 'richtext', 'data' => ['variant' => 'standard', 'eyebrow' => '', 'title' => '', 'intro' => '', 'measure' => 'normal', 'text' => '<h2>8. Den Seitenkopf fluid überlassen</h2><p>Zwei Zeilen im Template, und fluid schreibt den Seitenkopf: Titel, Canonical, hreflang, Open Graph und strukturierte Daten (JSON-LD) – gepflegt in den Seiteneinstellungen auf der Website. Ein eigenes <code>&lt;title&gt;</code> entfällt; das eigene Stylesheet steht davor. Den Namen der Website änderst du auf der Website unter <strong>⋯ → Website</strong>.</p>']],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => '', 'intro' => '', 'note' => '', 'items' => [['file' => 'src/Template/DefaultTemplate.view.php (Kopf)', 'lang' => 'php', 'code' => 'use Klxm\\Fluid\\KitHead;

// …
    <html lang="de" <?= KitHead::htmlAttributes() ?>>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="/css/site.css">
        <?= KitHead::render() ?>
    </head>']]]],
                ['type' => 'richtext', 'data' => ['variant' => 'standard', 'eyebrow' => '', 'title' => '', 'intro' => '', 'measure' => 'normal', 'text' => '<h2>9. Das eigene Design im Design-Editor</h2><p>Ohne Kit gibt es nichts zu gestalten – der Knopf „Design“ fehlt dann. Damit der Design-Editor die Farben und Formen deines Templates ändert, genügt ein Kit ohne Ansichten: eine Klasse mit <code>#[AsFluidKit]</code> und daneben eine <code>kit.php</code>. Jeder Wert darin wird eine CSS-Variable, die <code>site.css</code> schon nutzt (<code>--accent</code>, <code>--radius</code> …). Das Kit ist automatisch aktiv – es ist das einzige. Weil <code>site.css</code> vor <code>KitHead::render()</code> steht, gewinnen die Werte des Design-Editors.</p>']],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => '', 'intro' => '', 'note' => '', 'items' => [['file' => 'src/Kit/GaertnereiKit.php', 'lang' => 'php', 'code' => '<?php

namespace Project\\Kit;

use Klxm\\Fluid\\AsFluidKit;
use Klxm\\Fluid\\Kit;

/** Own kit without views: only the design values for the style editor (kit.php next to this class) */
#[AsFluidKit(\'gaertnerei\', \'Gärtnerei\')]
final class GaertnereiKit extends Kit {}'], ['file' => 'src/Kit/kit.php', 'lang' => 'php', 'code' => '<?php

// What the style editor may change – each value becomes a CSS variable that public/css/site.css uses.
return [
    \'design\' => [
        \'groups\' => [
            [\'id\' => \'farben\', \'label\' => \'Farben\', \'tokens\' => [
                [\'name\' => \'accent\', \'label\' => \'Akzent\', \'type\' => \'color\', \'var\' => \'--accent\', \'default\' => \'#2f6b3b\',
                    \'contrast\' => [\'with\' => \'surface\', \'min\' => 4.5]],
                [\'name\' => \'ink\', \'label\' => \'Überschriften\', \'type\' => \'color\', \'var\' => \'--ink\', \'default\' => \'#1f2a1f\'],
                [\'name\' => \'text\', \'label\' => \'Text\', \'type\' => \'color\', \'var\' => \'--text\', \'default\' => \'#3d4a3d\',
                    \'contrast\' => [\'with\' => \'paper\', \'min\' => 4.5]],
                [\'name\' => \'paper\', \'label\' => \'Hintergrund\', \'type\' => \'color\', \'var\' => \'--paper\', \'default\' => \'#f4f1ea\'],
                [\'name\' => \'surface\', \'label\' => \'Flächen\', \'type\' => \'color\', \'var\' => \'--surface\', \'default\' => \'#ffffff\'],
            ]],
            [\'id\' => \'form\', \'label\' => \'Form\', \'tokens\' => [
                [\'name\' => \'radius\', \'label\' => \'Ecken\', \'type\' => \'range\', \'var\' => \'--radius\', \'unit\' => \'px\', \'min\' => 0, \'max\' => 32, \'step\' => 2, \'default\' => 14],
            ]],
        ],
    ],
];']]]],
                ['type' => 'media_text', 'data' => ['variant' => 'right', 'title' => 'Farben und Ecken', 'text' => '<p><strong>Design</strong> zeigt genau die Werte aus <code>kit.php</code>, mit Kontrastprüfung. Änderungen wirken sofort auf der Seite; <strong>Speichern</strong> schreibt sie als CSS-Datei, die <code>KitHead</code> einbindet.</p>', 'image' => 'ohne-plus-design.jpg', 'ratio' => '3:2', 'split' => 'even']],
                ['type' => 'media_text', 'data' => ['variant' => 'left', 'title' => 'Für Besucher', 'text' => '<p>Akzent in Terrakotta, eckige Flächen – ohne eine Zeile CSS zu ändern. „Gilt für“ erlaubt auch einen eigenen Stil für eine Seite oder einen Bereich.</p>', 'image' => 'ohne-plus-design-ergebnis.jpg', 'ratio' => '3:2', 'split' => 'even']],
                ['type' => 'richtext', 'data' => ['variant' => 'standard', 'eyebrow' => '', 'title' => '', 'intro' => '', 'measure' => 'normal', 'text' => '<p><strong>Design-Bereich abschalten:</strong> Soll niemand das Design auf der Website ändern, entfällt der Knopf über den Erweiterungspunkt <code>FLUID_EDITOR_CONFIG</code>. Ohne Design-Werte (kein Kit) fehlt er ohnehin; die Gestaltung von Abschnitten steuern die Optionen der Rolle.</p>']],
                ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => '', 'intro' => '', 'note' => '', 'items' => [['file' => 'src/Project.php', 'lang' => 'php', 'code' => 'use Redaxo\\Core\\ExtensionPoint\\Extension;
use Redaxo\\Core\\ExtensionPoint\\ExtensionPoint;

// …
    public function boot(): void
    {
        // fluid: no „Design“ in the editing bar
        Extension::register(\'FLUID_EDITOR_CONFIG\', static fn (ExtensionPoint $ep): array => [\'design\' => null] + (array) $ep->subject);
    }']]]],
                ['type' => 'media_text', 'data' => ['variant' => 'left', 'title' => 'Das Ergebnis', 'text' => '<p>Startseite mit Modul, Element und Aufruf, Angebot mit Spalten, ein Menü und schöne Adressen – alles im eigenen Design und auf der Website bearbeitbar, mit Entwurf, Versionen und Rechten von REDAXO.</p>', 'image' => 'ohne-plus-startseite.jpg', 'ratio' => '4:3', 'split' => 'even']],
                ['type' => 'richtext', 'data' => ['variant' => 'standard', 'eyebrow' => '', 'title' => '', 'intro' => '', 'measure' => 'normal', 'text' => '<h2>Und fluid plus?</h2><p>Wer fertige Elemente, Design-Vorlagen, Formulare, Datenlisten, News oder die Suche möchte, nimmt <a href="https://github.com/KLXM/fluid_plus">fluid plus</a> dazu. Die eigenen Module und Elemente laufen weiter; ein Element zeigt sich dann im Kit, sobald es <code>kit()</code> auf <code>Kit::active()</code> umstellt. Ohne fluid plus fehlt nichts, was diese kleine Website braucht.</p>']],
                $cta('kit'),
            ],
        ],

        // ------------------------------------------------------------------ Post: new features end of November 2026
        [
            'slug' => 'neu-stil-je-bereich', 'title' => 'Neu: eigener Stil je Bereich, News als Datensätze und mehr', 'parent' => 'neuigkeiten',
            'post' => ['date' => '2026-11-29', 'author' => 'KLXM Crossmedia', 'image' => 'fluid-stil-je-bereich.jpg', 'tags' => 'fluid, fluid plus, Design', 'excerpt' => 'Ein Bereich der Website in eigenen Farben und mit eigenem Logo, News aus einer YForm-Tabelle, Kopf- und Fuß-Varianten und Elemente auf NativeCSS 1.5.'],
            'blocks' => [
                ['type' => 'richtext', 'data' => ['variant' => 'article', 'eyebrow' => '', 'title' => '', 'intro' => '', 'measure' => 'normal', 'text' => '<p class="t-lead">Schauen Sie sich den Bereich „plus“ dieser Website an: gleicher Aufbau, aber blau und mit eigenem Logo. Das ist die wichtigste Neuerung der letzten Tage.</p><h2>Eigener Stil je Seite oder Bereich</h2><p>Im Style-Editor steht oben jetzt „Gilt für“. Dort wählen Sie die ganze Website, nur die aktuelle Seite oder ihre Hauptkategorie mit allen Seiten darin. Ein Bereich bekommt eigene Farben, Schriften, Kopf- und Fuß-Varianten und auf Wunsch ein eigenes Logo, hell und dunkel. „Eigenen Stil entfernen“ führt zurück zum Design der Website. Das passt zu Marken unter einem Dach, zu Aktionen oder zu einem Bereich für ein Produkt.</p><h2>News als Datensätze</h2><p>Beiträge müssen keine Seiten sein. Eine YForm-Tabelle der Art „News“ trägt Titel, Datum, Schlagworte, Bild und Blöcke. Auf der Website lässt sie sich genauso bearbeiten: mit Entwurf, geplanter Veröffentlichung und Versionen. Das Element „Beiträge“ zeigt entweder Seiten oder Datensätze. Die Grundlage dafür steckt im Kern von fluid und gilt für jede YForm-Tabelle.</p><h2>Kopf und Fuß nach Wahl</h2><p>Der Kopf ist einzeilig, zentriert, geteilt, schwebend als Pille, minimal oder als Seitenleiste. Auf Wunsch blendet er sich beim Scrollen aus. Darüber kann eine Infoleiste stehen. Den Fußbereich gibt es in Spalten, einfach, zentriert oder als Statement. Zehn Design-Vorlagen zeigen, was zusammenpasst.</p><h2>Elemente auf NativeCSS 1.5</h2><p>Reiter, Slider, Galerie, Lightbox, Code und Downloads nutzen jetzt die Komponenten von NativeCSS. Der Slider kann überblenden und endlos laufen, die Galerie zeigt Raster, Mauerwerk oder bündige Reihen, und Code wird für HTML, CSS, JavaScript und das Terminal hervorgehoben.</p>']],
                $cta('data'),
            ],
        ],

        // ------------------------------------------------------------------ Post: NativeCSS
        [
            'slug' => 'nativecss', 'title' => 'NativeCSS: CSS, das der Browser schon kann', 'parent' => 'neuigkeiten',
            'post' => ['date' => '2026-11-28', 'author' => 'KLXM Crossmedia', 'image' => 'fluid-nativecss.jpg', 'tags' => 'NativeCSS, CSS, Kits', 'excerpt' => 'Das Designsystem hinter dem Kit von fluid plus: modernes CSS ohne Build-Schritt, barrierefrei von Grund auf – und mit Storytelling, das ohne JavaScript-Bibliothek auskommt.'],
            'blocks' => [
                ['type' => 'richtext', 'data' => ['variant' => 'article', 'eyebrow' => '', 'title' => '', 'intro' => '', 'measure' => 'normal', 'text' => '<p class="t-lead">Diese Website sieht so aus, wie sie aussieht, weil der Browser heute fast alles selbst kann. NativeCSS nutzt genau das.</p><h2>Was NativeCSS ist</h2><p>NativeCSS ist ein Designsystem aus reinem, modernem CSS. Kein Sass, kein Bundler, kein Build-Schritt: <code>@import</code> und Cascade Layers regeln die Reihenfolge, ein einziges Token-System liefert alle Werte. Schriften und Abstände sind fließend, Komponenten reagieren mit Container Queries auf ihren Platz statt auf die Bildschirmbreite, und hell und dunkel kommen mit <code>light-dark()</code>. Barrierefreiheit ist in jedem Baustein eingebaut, nicht nachgerüstet. NativeCSS steht unter MIT-Lizenz auf <a href="https://github.com/skerbis/nativecss">GitHub</a>.</p><h2>Warum fluid es nutzt</h2><p>Das Kit „NativeCSS“ in fluid plus baut Seitenrahmen und Elemente mit NativeCSS. Geladen wird nur, was eine Seite braucht: Ein Laufband bringt sein CSS mit, eine Seite ohne Laufband nicht. Die Farben, Schriften und Formen aus dem Style-Editor von fluid werden zu Tokens von NativeCSS – ein Wechsel der Design-Vorlage färbt alles um.</p>']],
                ['type' => 'features', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'cards', 'eyebrow' => 'Auf dieser Website', 'title' => 'Storytelling aus CSS.', 'intro' => 'Scroll-getriebene Effekte mit animation-timeline – ohne JavaScript-Bibliothek. Bei „Bewegung reduzieren“ steht alles still und bleibt lesbar.', 'size' => 'm', 'items' => [['icon' => 'squares-four', 'title' => 'Gestapelte Karten', 'text' => 'Karten gleiten beim Scrollen übereinander – auf der Startseite „Was fluid allein kann“.', 'link_label' => '', 'link' => ''], ['icon' => 'arrows-clockwise', 'title' => 'Querlauf', 'text' => 'Eine Reihe läuft beim Scrollen seitwärts durch.', 'link_label' => '', 'link' => ''], ['icon' => 'article', 'title' => 'Aufdecken', 'text' => 'Ein Satz erscheint Wort für Wort.', 'link_label' => '', 'link' => ''], ['icon' => 'sparkle', 'title' => 'Fließender Hintergrund', 'text' => 'Weiche, treibende Farbfelder hinter einem Abschnitt – nur mit transform.', 'link_label' => '', 'link' => ''], ['icon' => 'list-bullets', 'title' => 'Laufband, Zähler, Zeitleiste', 'text' => 'Laufendes Band, hochzählende Zahlen und der Fahrplan.', 'link_label' => '', 'link' => ''], ['icon' => 'eye', 'title' => 'Scrollytelling', 'text' => 'Ein Bild bleibt stehen, der Text daneben erzählt weiter.', 'link_label' => '', 'link' => '']]]],
                ['type' => 'richtext', 'data' => ['variant' => 'standard', 'eyebrow' => '', 'title' => '', 'intro' => '', 'measure' => 'normal', 'text' => '<h2>Eine Familie</h2><p>Der Schriftzug von fluid folgt dem von NativeCSS: Schreibschrift für den Namen, bei fluid plus dazu „plus“ fett. fluid in Orange, fluid plus im Blau von NativeCSS.</p>']],
                $cta('plus'),
            ],
        ],

        [
            'slug' => 'die-fluid-story', 'title' => 'Die fluid-Story: von der Idee bis fluid für REDAXO 6', 'parent' => 'neuigkeiten',
            'post' => ['date' => '2026-11-28', 'author' => 'KLXM Crossmedia', 'image' => 'fluid-fahrplan.jpg', 'tags' => 'fluid, KLXM Studio, REDAXO 6', 'excerpt' => 'Erst eine Idee, dann ein eigenes CMS, dann der Weg zu REDAXO: wie KLXM Studio den Anstoß für fluid gab.'],
            'blocks' => [
                ['type' => 'richtext', 'data' => ['variant' => 'article', 'eyebrow' => '', 'title' => '', 'intro' => '', 'measure' => 'normal', 'text' => '<p class="t-lead">Am Anfang stand eine einfache Idee: Inhalte dort bearbeiten, wo sie stehen – auf der Website, nicht in einem Backend daneben.</p><h2>Die Idee</h2><p>Redaktionen denken in Seiten, nicht in Formularen. Sie wollen einen Text anklicken und ändern, ein Bild austauschen, einen Abschnitt verschieben – und dabei sehen, wie es aussieht. Das Backend bleibt für Technik und Betrieb, die Redaktion bleibt auf der Website.</p><h2>Ein eigenes CMS: KLXM Studio</h2><p>Um die Idee ohne Kompromisse umzusetzen, haben wir ein eigenes CMS gebaut: <strong>KLXM Studio</strong>, ein schlankes Multi-Site-CMS ohne Framework. Bearbeitet wird direkt auf der Website, mit Blockeditor, Entwurf, Versionen und Veröffentlichen. Die Gestaltung kommt aus Kits, ein Style-Editor passt Farben und Schriften an. Seit dem 26. September 2026 ist KLXM Studio öffentlich, unter MIT-Lizenz.</p><h2>Der Auslöser</h2><p>KLXM Studio hat im Alltag mit echten Websites gezeigt, dass das Konzept trägt. Damit war die Frage nicht mehr, ob Bearbeiten auf der Website funktioniert – sondern warum es das für REDAXO nicht gibt. Und REDAXO 6 entsteht gerade neu: Module als Klassen, Felder als Attribute, ein moderner Core. Der richtige Moment.</p><h2>fluid für REDAXO 6</h2><p>Am 8. Oktober 2026 entstand die erste Fassung von fluid. Vieles kam aus KLXM Studio: das Bearbeiten auf der Seite, der Style-Editor, die Kits und ihre Elemente. Neu war der REDAXO-Weg: Jedes Element ist ein echter Slice, jedes Feld ein Attribut des Cores, der Entwurf ist die Arbeitsversion des Cores, die Rechte sind die des Backends.</p><h2>Gewachsen – und wieder geschärft</h2><p>In sieben Wochen kamen über 330 Commits zusammen: Adressen und Domains, SEO, News, Suche, Glossar, Diagramme, YForm auf der Website, TipTap als Text-Editor. Dann kam der Schnitt: fluid wurde wieder schlank, fluid plus bringt den Rest, und vieles steckt jetzt in eigenen AddOns für alle – mehr dazu im Beitrag „Vom All-in-one-AddOn zum Werkzeug“.</p><h2>Wie es weitergeht</h2><p>Das Ziel ist fluid 1.0 zusammen mit REDAXO 6. Für fluid 1.1 ist vorgemerkt, auch gewöhnliche Module direkt auf der Seite zu bearbeiten. Und KLXM Studio entwickelt sich weiter – gute Ideen wandern von dort zu fluid, zuletzt die Gliederung der Element-Formulare in Reiter und Abschnitte.</p>']],
                $cta('story'),
            ],
        ],

        [
            'slug' => 'vom-alleskoenner-zum-werkzeug', 'title' => 'Vom All-in-one-AddOn zum Werkzeug', 'parent' => 'neuigkeiten',
            'post' => ['date' => '2026-11-28', 'author' => 'KLXM Crossmedia', 'image' => 'fluid-pakete.jpg', 'tags' => 'fluid, fluid plus, AddOns', 'excerpt' => 'fluid konnte fast alles – zu viel für ein AddOn. Jetzt ist es ein schlanker Kern, fluid plus bringt den Rest, und vieles steckt in eigenen AddOns, die jedes REDAXO-6-Projekt nutzen kann.'],
            'blocks' => [
                ['type' => 'richtext', 'data' => ['variant' => 'article', 'eyebrow' => '', 'title' => '', 'intro' => '', 'measure' => 'normal', 'text' => '<p class="t-lead">Nach sieben Wochen konnte fluid fast alles: Bearbeiten auf der Website, Adressen und Domains, SEO, Blog, Suche, Glossar, Karten, Diagramme, Formulare. Genau das war das Problem.</p><h2>Zu viel in einem Paket</h2><p>Ein AddOn, das alles selbst macht, verträgt sich schlecht mit anderen. Wer yrewrite nutzt, hätte zwei Lösungen für Adressen gehabt. Wer nur einen guten Text-Editor oder eine Bildbearbeitung sucht, hätte gleich das ganze Bearbeiten auf der Website installieren müssen. Und vieles, was allen nützt, war in fluid eingesperrt.</p><h2>Der Schnitt</h2><p>Also haben wir angehalten und aufgeräumt. Für jedes Teil stand dieselbe Frage: Gehört es zum Bearbeiten auf der Website – oder kann es auch allein bestehen?</p><ul><li><strong>fluid</strong> ist der Kern: Bearbeiten auf der Website und das Kit-System. Ohne eigenen Rewriter, ohne YForm. Ohne Kit pflegt man einfach die Module und Templates des Projekts.</li><li><strong>fluid plus</strong> bringt alles für komplette Websites: Kits mit Elementen, News, Formulare und Daten mit YForm, Suche, Diagramme, interaktive Bilder, Websites und Domains, MCP-Werkzeuge.</li><li><strong>Eigene AddOns</strong> für alles, was allen nützt. Sie kennen fluid nicht und laufen in jedem REDAXO-6-Projekt. fluid plus bedient sich ihrer – nicht umgekehrt.</li></ul>']],
                ['type' => 'features', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'cards', 'eyebrow' => 'Eigenständig', 'title' => 'Kompatibel mit fluid – aber nicht darauf angewiesen', 'intro' => '', 'size' => 'm', 'items' => [['icon' => 'signpost', 'title' => 'routes', 'text' => 'Ergänzt yrewrite um GEO, Kurzlinks und mehr.', 'link_label' => 'GitHub', 'link' => 'https://github.com/KLXM/routes'], ['icon' => 'pencil-simple', 'title' => 'tiptap', 'text' => 'Der Text-Editor für Backend, YForm und Module – mit Profilen als PHP-Klassen.', 'link_label' => 'GitHub', 'link' => 'https://github.com/KLXM/tiptap'], ['icon' => 'image', 'title' => 'image_editor', 'text' => 'Bilder im Medienpool zuschneiden, drehen und ausrichten, ohne das Original zu verlieren.', 'link_label' => 'GitHub', 'link' => 'https://github.com/KLXM/image_editor'], ['icon' => 'film-slate', 'title' => 'video_editor', 'text' => 'Videos kürzen und Vorschaubilder setzen, direkt im Medienpool.', 'link_label' => 'GitHub', 'link' => 'https://github.com/KLXM/video_editor'], ['icon' => 'article', 'title' => 'glossary', 'text' => 'Begriffe pflegen und auf der Website automatisch erklären.', 'link_label' => 'GitHub', 'link' => 'https://github.com/KLXM/glossary'], ['icon' => 'list-bullets', 'title' => 'nav', 'text' => 'Die Navigation als Baum typisierter Einträge, dazu Brotkrumen.', 'link_label' => 'GitHub', 'link' => 'https://github.com/KLXM/nav']]]],
                ['type' => 'richtext', 'data' => ['variant' => 'standard', 'eyebrow' => '', 'title' => '', 'intro' => '', 'measure' => 'normal', 'text' => '<h2>Der Core zuerst</h2><p>Beim Aufräumen haben wir gelernt: Vieles muss gar nicht in ein AddOn. REDAXO 6 bringt es schon mit.</p><ul><li>Zusatzfelder für Seiten und Kategorien sind <strong>Meta-Schemas</strong> des Cores. fluid zeigt sie auf der Website in den Seiteneinstellungen – auch die von anderen AddOns oder aus dem Projekt.</li><li>Lange Formulare gliedern Elemente mit <code>#[Fieldset]</code> des Cores, als Abschnitte und Reiter in der Seitenleiste.</li><li>Die Reihenfolge der News kommt über <code>ArticleListOrder</code> des Cores – im Backend und auf der Website gleich.</li></ul><h2>Erweitern statt einbauen</h2><p>Was fluid nicht selbst kann, docken andere an: eigene Dialoge wie die Bild- und Videobearbeitung, Aktionen für die Programmierschnittstelle, Selbsttests und Bereiche in den Seiteneinstellungen. fluid plus nutzt genau diese Schnittstellen – jedes andere AddOn kann es auch.</p><h2>Und yrewrite?</h2><p>Adressen, Domains und SEO-Felder kommen von yrewrite. Das eigene Adress-System von fluid entstand, als es yrewrite für REDAXO 6 noch nicht gab; inzwischen ist es abgelöst. routes ergänzt yrewrite um das, was dort fehlt.</p>']],
                $cta('story'),
            ],
        ],

        [
            'slug' => 'tiptap-meets-fluid', 'title' => 'TipTap meets fluid', 'parent' => 'neuigkeiten',
            'post' => ['date' => '2026-11-27', 'author' => 'KLXM Crossmedia', 'tags' => 'TipTap, Editor, REDAXO 6', 'image' => 'fluid-tiptap-leiste.jpg',
                'excerpt' => 'Der Text-Editor von fluid ist jetzt TipTap: direkt auf der Seite, in der Seitenleiste und im Backend derselbe moderne Editor – mit Profilen als PHP-Klassen.'],
            'blocks' => [
                ['type' => 'richtext', 'data' => ['variant' => 'article', 'eyebrow' => '', 'title' => '', 'intro' => '', 'measure' => 'normal', 'meta' => '', 'dropcap' => false, 'toc' => false, 'reveal' => 'off', 'scrollspy' => 'off',
                    'text' => '<p class="t-lead">Ein Editor für alles: fluid schreibt Texte jetzt mit <strong>TipTap</strong> – dem Editor, den REDAXO 6 auch im Backend, in YForm und in Modulen nutzt.</p><p>Bisher hatte fluid eine eigene Formatierungsleiste. Sie war gut, aber eben nur in fluid. Jetzt arbeitet überall derselbe Editor: wer ihn im Backend kennt, kennt ihn auf der Website – und umgekehrt. Alles, was TipTap kann, kann fluid ab sofort auch.</p>']],
                ['type' => 'media_text', 'data' => ['variant' => 'right', 'eyebrow' => 'Direkt auf der Seite', 'title' => 'Schreiben, wo der Text steht',
                    'text' => '<p>Ein Klick in einen Text, und TipTap startet genau an dieser Stelle. Die Werkzeugleiste schwebt darüber – schlank in einer Zeile, seltene Werkzeuge hinter „⋯“. Hinweis-Box, Dachzeile oder Akzentfarbe erscheinen sofort in der echten Gestaltung der Website – so, wie Besucher sie sehen.</p>',
                    'list' => "Schreibmarke genau dort, wo man klickt\nFormate in der echten Gestaltung des Kits\nSeiten und Dateien verlinken mit der Auswahl von fluid",
                    'image' => 'fluid-tiptap-leiste.jpg', 'ratio' => '16:9', 'split' => 'media']],
                ['type' => 'media_text', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'left', 'eyebrow' => 'Formate aus dem Kit', 'title' => 'Auszeichnen, was das Kit gestaltet',
                    'text' => '<p>Welche Formate es gibt, bringt das Kit mit: Absatz- und Überschriftenstile, Farben, Listen und Links als Button – jeweils in seiner echten Gestaltung. Was das Kit nicht kennt, verwirft der Editor, auch beim Einfügen aus Word oder von einer anderen Website.</p>',
                    'list' => "Kit „fluid“: Hinweis-Boxen, Dachzeile, große Überschrift, Zweitfarbe, Buttons\nWechselt das Kit, wechseln die Formate mit\nKeine style-Attribute, nur Klassen des Kits",
                    'image' => 'fluid-tiptap-formate.jpg', 'ratio' => '16:9', 'split' => 'media']],
                ['type' => 'media_text', 'data' => ['variant' => 'right', 'eyebrow' => 'Für Kit-Entwickler', 'title' => 'Jedes Kit mit eigenen Formaten',
                    'text' => '<p>Ein Kit legt seine Formate als kurze Liste in seine <code>kit.php</code> – Klasse und Bezeichnung, mehr nicht. Es erbt die des Eltern-Kits und ergänzt oder streicht einzelne. Das Kit „NativeCSS“ bringt so seine Listen mit Punkten, Strichen, Trennlinien und Schritten mit, dazu die eigenen Buttons.</p>',
                    'list' => '', 'image' => 'fluid-tiptap-native.jpg', 'ratio' => '16:9', 'split' => 'media']],
                ['type' => 'richtext', 'tunes' => ['background' => 'tint'], 'data' => ['variant' => 'standard', 'eyebrow' => '', 'title' => '', 'intro' => '', 'measure' => 'normal',
                    'text' => '<h2 class="h-display">Probieren Sie es aus</h2><p class="t-lead">Dieser Text nutzt die Formate des Kits – in der Demo einfach hineinklicken und ändern.</p><p>Ein Wort in <span class="c-accent">Akzentfarbe</span> oder in der <span class="c-secondary">zweiten Markenfarbe</span>, eine Häkchen-Liste oder ein Link als Button:</p><ul class="check"><li>Formate im Menü „Blockformat“ und „Textformat“</li><li>Listenformat über das Listen-Menü</li><li>Linkformat in der Leiste unter dem Link</li></ul><p class="t-tip">Tipp: Wechseln Sie oben in der Demo das Kit – die Formate wechseln mit.</p><p><a class="btn btn--primary" href="https://github.com/KLXM/fluid">fluid auf GitHub</a> <a class="btn btn--secondary" href="https://github.com/KLXM/tiptap">TipTap auf GitHub</a></p>']],
                ['type' => 'features', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'cards', 'eyebrow' => 'Warum das sinnvoll ist', 'title' => 'Sechs gute Gründe', 'intro' => '', 'size' => 'm',
                    'items' => [
                        ['icon' => 'pencil-simple', 'title' => 'Ein Editor für alles', 'text' => 'Backend, YForm, Module und Website: überall derselbe TipTap. Einmal lernen, überall schreiben.', 'link_label' => '', 'link' => ''],
                        ['icon' => 'code', 'title' => 'Profile als PHP-Klassen', 'text' => 'Das Profil von fluid ist eine Klasse. Ein Projekt überschreibt es mit einer eigenen – versioniert im Git, ohne Abgleich der Datenbank zwischen Stage und Live.', 'link_label' => '', 'link' => ''],
                        ['icon' => 'shield-check', 'title' => 'Sauberes HTML', 'text' => 'Formate sind CSS-Klassen, nie style-Attribute – die Content-Security-Policy bleibt streng. Der Editor kennt nur die Formate des Kits, der Server bereinigt jede Eingabe.', 'link_label' => '', 'link' => ''],
                        ['icon' => 'check-circle', 'title' => 'Nichts geht verloren', 'text' => 'Bestehende Texte bleiben, wie sie sind: Absatzstile, Farben, Häkchen-Listen, Anker an Überschriften und Links auf Seiten.', 'link_label' => '', 'link' => ''],
                        ['icon' => 'puzzle-piece', 'title' => 'Erweiterbar', 'text' => 'Plugins, Formate per #[AsTiptapStyles], eigene Link-Formate, eigene Seiten- und Medienauswahl – fluid nutzt genau die Schnittstellen, die jedes AddOn nutzen kann.', 'link_label' => '', 'link' => ''],
                        ['icon' => 'users-three', 'title' => 'Gut für alle', 'text' => 'Was fluid brauchte, steckt jetzt in TipTap selbst: Bearbeiten direkt auf der Seite, Shadow DOM, Auswahl auf der Website. Davon profitiert jedes REDAXO-6-Projekt.', 'link_label' => '', 'link' => ''],
                    ],
                ]],
                ['type' => 'media_text', 'data' => ['variant' => 'left', 'eyebrow' => 'In der Seitenleiste', 'title' => 'Derselbe Editor für längere Texte',
                    'text' => '<p>Alle Felder eines Elements stehen in der Seitenleiste – formatierter Text mit der vollen Leiste von TipTap, samt Quelltext und Vollbild. Markdown einfügen wird zu Formatierung, Rechtsklick öffnet Menüs für Listen und Links.</p>',
                    'list' => '', 'image' => 'fluid-tiptap-seitenleiste.jpg', 'ratio' => '16:9', 'split' => 'media']],
                ['type' => 'code', 'data' => ['eyebrow' => 'Für Entwickler', 'title' => 'Formate aus Kit und AddOns', 'intro' => 'Ein Kit legt seine Formate als kurze Liste in seine kit.php. Andere AddOns und das Projekt melden eigene Formate als Klasse mit #[AsTiptapStyles] an – wie Module mit #[AsModule], mit Kennung.', 'note' => 'Mehr in der Entwickler-Referenz von fluid, Abschnitte „Textformate im Kit“ und „Text-Editor (TipTap)“.',
                    'items' => [
                        $c('kitText', 'kits/fluid/kit.php', 'php'),
                        $c('tiptapProfile', 'src/ShopStyles.php', 'php'),
                    ]]],
                $cta('edit'),
            ],
        ],

        // ------------------------------------------------------------------ Post: columns
        [
            'slug' => 'spalten-geloest', 'title' => 'Spalten? Gelöst. REDAXO pur.', 'parent' => 'neuigkeiten',
            'post' => ['date' => '2026-10-20', 'author' => 'KLXM Crossmedia', 'tags' => 'Layout, Spalten, Module', 'image' => 'fluid-spalten-website.jpg', 'excerpt' => 'Mehrspaltige Layouts in REDAXO – ohne Wrapper-Modul, ohne Sonder-Elemente. Die Inhalte der Spalten sind echte Slices, im Backend wie auf der Website.'],
            'blocks' => [
                ['type' => 'richtext', 'data' => ['variant' => 'article', 'eyebrow' => '', 'title' => '', 'intro' => '', 'measure' => 'normal', 'text' => '<p class="t-lead">Zwei Spalten in REDAXO – das hieß bisher meistens Klammern bauen: ein Modul „Spalte öffnen“, die Inhalte, ein Modul „Spalte schließen“. Oder ein Riesen-Modul mit eigenen Feldern für jede Spalte. fluid löst das anders. Und zwar mit REDAXO selbst.</p><h2>Die Idee</h2><p>Ein Element <strong>Layout (Spalten)</strong> legt die Aufteilung fest: ½ + ½, ⅔ + ⅓, drei oder vier Spalten, dazu Ausrichtung und Abstand. Die Inhalte sind einfach die Slices direkt danach – jeder bekommt nur eine <strong>Spaltennummer</strong>. Kein Wrapper, kein Ende-Modul, keine verschachtelten Daten. Die Reihenfolge ist die Reihenfolge des Cores.</p><h2>Was in eine Spalte darf</h2><p>Jedes Element mit <code>nestable: true</code> – Text, Bild, Diagramm, Zitat, Kennzahlen oder Ihre eigenen. Und weil fluid-Elemente REDAXO-Module sind, ist auch das kein Sonderfall: Es sind Module mit einer Klasse, Feldern als Attributen und <code>output()</code>.</p>']],
                ['type' => 'media_text', 'data' => ['variant' => 'right', 'eyebrow' => 'Auf der Website', 'title' => 'Spalten sehen, Spalten ziehen.', 'text' => '<p>Im Bearbeiten-Modus zeigt jede Spalte ihren Rahmen. Die Leiste nennt den Weg – „Layout › Spalte 2/2 · Diagramm“. Die Breite der Spalten zieht man direkt mit dem Greifer zwischen ihnen.</p>', 'list' => '„+ Block in diese Spalte“ in jeder Spalte
Greifer für die Breite
Verschieben, kopieren, online stellen – je Element', 'image' => 'fluid-spalten-website.jpg', 'ratio' => '16:9', 'split' => 'media']],
                ['type' => 'media_text', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'left', 'eyebrow' => 'Im Backend', 'title' => 'Dieselben Spalten. Dieselben Slices.', 'text' => '<p>Im Backend stehen die Inhalte im Layout nebeneinander – jeder mit den Knöpfen des Cores: editieren, löschen, online, verschieben. „+ Block in Spalte 1“ fügt direkt in die richtige Spalte ein.</p>', 'list' => 'Kein eigenes Backend, keine Sondermaske
Rechte wie bei jedem Modul
Versionen und Arbeitsversion des Cores', 'image' => 'fluid-spalten-backend.jpg', 'ratio' => '16:9', 'split' => 'media']],
                ['type' => 'media_text', 'data' => ['variant' => 'right', 'eyebrow' => 'Darunter', 'title' => 'REDAXO pur.', 'text' => '<p>Ein Klick auf „Baum“ zeigt, was wirklich gespeichert ist: das Layout, darunter ganz normale Slices – „Spalte 1/2 im Layout ½ + ½“. Eine flache Liste, wie REDAXO sie immer kannte.</p>', 'list' => '', 'image' => 'fluid-spalten-baum.jpg', 'ratio' => '16:9', 'split' => 'media']],
                ['type' => 'richtext', 'data' => ['variant' => 'standard', 'eyebrow' => '', 'title' => '', 'intro' => '', 'measure' => 'normal', 'text' => '<h2>Ohne fluid plus? So geht’s.</h2><p>In den Kits von fluid plus ist alles fertig: das Element „Layout (Spalten)“, das CSS und Spalten-fähige Elemente. Mit fluid allein – ohne Kit, mit Ihren eigenen Templates – reichen drei Dateien: ein Layout-Element, ein Element, das in Spalten darf, und ein paar Zeilen CSS für das Raster.</p>']],
                ['type' => 'code', 'data' => ['eyebrow' => 'Für Entwickler', 'title' => 'Drei Dateien, fertig.', 'intro' => 'Getestet mit fluid ohne fluid plus: Layout-Element mit BareKit, ein eigenes Element mit nestable und das Raster als CSS.', 'note' => 'Nach dem Anlegen: composer dump-autoload und php bin/console cache:clear. Das CSS gehört in das Stylesheet Ihres Templates.', 'items' => [['file' => 'src/Module/Spalten.php', 'lang' => 'php', 'code' => '<?php

namespace Project\\Module;

use Klxm\\Fluid\\BareKit;
use Klxm\\Fluid\\Kit;
use Klxm\\Fluid\\LayoutBlock;
use Redaxo\\Core\\Content\\AsModule;

// Das Layout-Element: Felder (Aufteilung, Ausrichtung, Abstand …) und
// Ausgabe bringt LayoutBlock mit – nur das Kit fehlt.
#[AsModule(\'fluid.spalten\', \'Spalten\')]
final class Spalten extends LayoutBlock
{
    public static function kit(): Kit
    {
        return BareKit::instance();   // ohne Kit: Ihre Templates
    }
}'], ['file' => 'src/Module/Kachel.php', 'lang' => 'php', 'code' => '<?php

namespace Project\\Module;

use Klxm\\Fluid\\BareKit;
use Klxm\\Fluid\\BlockModule;
use Klxm\\Fluid\\Field\\AsFluidBlock;
use Klxm\\Fluid\\Kit;
use Redaxo\\Core\\Content\\AsModule;
use Redaxo\\Core\\Form\\Field\\Text;
use Redaxo\\Core\\Form\\Field\\Textarea;

use function Redaxo\\Core\\View\\escape;

#[AsModule(\'fluid.kachel\', \'Kachel\')]
#[AsFluidBlock(icon: \'square\', nestable: true)]   // darf in eine Spalte
final class Kachel extends BlockModule
{
    #[Text(\'Überschrift\', required: true)]
    public string $title = \'\';

    #[Textarea(\'Text\', rows: 3)]
    public string $text = \'\';

    public static function kit(): Kit
    {
        return BareKit::instance();
    }

    public function output(): string
    {
        return \'<div class="kachel"><h3\' . $this->edit(\'title\') . \'>\' . escape($this->title) . \'</h3>\'
            . \'<p\' . $this->edit(\'text\', \'lines\') . \'>\' . nl2br(escape($this->text), false) . \'</p></div>\';
    }
}'], ['file' => 'public/css/spalten.css', 'lang' => 'css', 'code' => '/* Spalten ohne Kit – das Raster, das Layout::render() ausgibt */
.lay-grid { display: flex; flex-wrap: wrap; gap: 2rem; }
.lay-col { flex: 1 1 0; min-inline-size: min(100%, 18rem); display: grid; gap: 1.5rem; align-content: start; }
.lay-col--w2 { flex-grow: 2; }
.lay-col--w3 { flex-grow: 3; }
.lay-v-center { align-items: center; }
.lay-v-bottom { align-items: flex-end; }
.lay-gap-small { gap: 1rem; }
.lay-gap-large { gap: 3.5rem; }
.lay-rev { flex-wrap: wrap-reverse; }']]]],
                ['type' => 'richtext', 'data' => ['variant' => 'standard', 'eyebrow' => '', 'title' => '', 'intro' => '', 'measure' => 'normal', 'text' => '<p>Das war’s. Das Layout-Element bringt Felder, Ausgabe und Bearbeitung mit – auf der Website und im Backend. Mehr Beispiele mit Hintergründen, Karten und vier Spalten zeigt die Seite <a href="/abschnitte-spalten">Abschnitte & Spalten</a>.</p>']],
                $cta('news'),
            ],
        ],

        [
            'slug' => 'fluid-ist-da', 'title' => 'fluid für REDAXO 6', 'parent' => 'neuigkeiten',
            'post' => ['date' => '2026-10-12', 'author' => 'Friends Of REDAXO', 'image' => 'fluid-kern.jpg', 'tags' => 'REDAXO 6, Release', 'excerpt' => 'Bearbeiten direkt auf der Website – mit Blöcken als echten Slices, Arbeitsversion und Rechten wie im Backend.'],
            'blocks' => [
                ['type' => 'richtext', 'data' => ['variant' => 'article', 'eyebrow' => '', 'title' => '', 'intro' => '', 'measure' => 'normal',
                    'text' => '<p>fluid bringt das Bearbeiten auf der Website nach REDAXO 6. Jeder Abschnitt ist ein Block mit Feldschema – und ein echter Slice.</p><h2>Was neu ist</h2><ul><li>Texte direkt auf der Seite ändern</li><li>Entwurf speichern, dann veröffentlichen</li><li>Seiten, Sprachen und Domains im Seitenbaum und unter „Website“</li></ul><p>Dieser Beitrag ist selbst ein Beispiel: eine normale Seite im Blog „Neuigkeiten“.</p>']],
            ],
        ],

        // ------------------------------------------------------------------ Post: how news works
        [
            'slug' => 'blog-mit-fluid', 'title' => 'So funktionieren News', 'parent' => 'neuigkeiten', 'renamed_from' => ['So funktioniert der Blog'],
            'post' => ['date' => '2026-10-05', 'author' => 'Redaktion', 'image' => 'fluid-blog.jpg', 'tags' => 'Anleitung', 'excerpt' => 'Eine Menüseite wird zum News-Bereich, ihre Seiten zu Beiträgen – mit Datum, Autor und Schlagworten.'],
            'blocks' => [
                ['type' => 'richtext', 'data' => ['variant' => 'article', 'eyebrow' => '', 'title' => '', 'intro' => '', 'measure' => 'normal', 'text' => '<h2>In drei Schritten</h2><ol><li>Bei einer Menüseite in den Seiteneinstellungen „News-Bereich“ anhaken.</li><li>Dort das Element „Beiträge“ einfügen.</li><li>„+ Neuer Beitrag“ – Titel eingeben, schreiben, veröffentlichen.</li></ol><p>Datum, Autor und Schlagworte stehen in den Seiteneinstellungen des Beitrags, im Backend beim Artikel. Neue Beiträge bekommen das heutige Datum und Ihren Namen. Sortiert wird nach Datum, neueste zuerst – im Backend genauso wie auf der Website. Teaserbild und Kurztext sind das Bild für soziale Netzwerke und die Beschreibung für Suchmaschinen.</p>']],
            ],
        ],

        // ------------------------------------------------------------------ Search (not in the menu – magnifier in the header)
        [
            'slug' => 'suche', 'title' => 'Suche', 'menu' => false,
            'blocks' => [
                ['type' => 'search', 'data' => ['eyebrow' => '', 'title' => 'Suche', 'intro' => 'Durchsucht alle veröffentlichten Seiten – auch mit Tippfehlern.', 'placeholder' => '', 'limit' => 20, 'empty_text' => '']],
            ],
        ],

    ],
];
