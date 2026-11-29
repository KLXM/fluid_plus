---
name: news-tabelle
description: Eigene News-Tabelle (weiterer Blog, z. B. „Presse“) als YForm-Tabelle der Art News anlegen und mit dem Element „Beiträge“ ausgeben. Verwenden, wenn ein Projekt neben News als Seiten oder der mitgelieferten Tabelle rex_fluid_news weitere Beiträge als Datensätze braucht (seit fluid plus 1.0.0-beta.19).
---

# Eigene News-Tabelle (News als Datensätze)

News gibt es auf zwei Wegen, beide zeigt das Element „Beiträge“ (`fluid.posts`, Feld „Quelle“):

- **Seiten:** Kategorie mit „News-Bereich“ (`News\NewsArea`), Beiträge sind Artikel – Entwurf bis „Veröffentlichen“.
- **Datensätze:** Tabellen der Art `Klxm\FluidPlus\News\Records\NewsTable`. Mitgeliefert ist `rex_fluid_news`
  (`NewsEntryTable`, „News“). Jede weitere Tabelle dieser Art ist ein weiterer Blog.

Voraussetzung: YForm 6 ist installiert (ohne YForm fehlen `NewsTable` und die Quelle „Tabelle“).

## 1. Klasse im Projekt anlegen

Datei im Code des Projekts (z. B. `src/YForm/PresseTable.php`, dort wo die Klassensuche von REDAXO 6 sie findet –
wie die Vorlagen in `examples/yform/` von fluid):

```php
<?php

namespace Project\YForm;

use Klxm\FluidPlus\News\Records\NewsTable;
use Yakamara\YForm\Attribute\AsTable;
use Yakamara\YForm\Field\Text;

// Only with YForm (the project also boots without it)
if (!class_exists(NewsTable::class)) {
    return;
}

#[AsTable('rex_yf_presse', label: 'Presse', icon: 'fa-newspaper')]
final class PresseTable extends NewsTable
{
    /** Optional: only these elements in the content (empty = all) */
    public function contentBlocks(): array
    {
        return ['richtext', 'media_text', 'gallery', 'quote'];
    }

    /** Optional: own fields after the standard ones */
    public function fields(): iterable
    {
        yield from parent::fields();
        yield Text::new('source')->label('Quelle')->maxLength(191);
    }
}
```

- Die Felder von `NewsTable::fields()`: `title`, `date` (Reihenfolge; späteres Datum = geplant), `author`, `tags`
  (mit Komma), `teaser`, `image`, `content` (Feld „Fluid-Blöcke“), `status` (`FluidStatus`: draft/online, geplant über
  `date`), `lang` (`FluidLanguage`). Nicht entfernen – Liste, Detailansicht, RSS und schema.org lesen sie.
- `beforeSave()` setzt Datum (jetzt) und Autor (Name der Redakteurin) bei neuen Einträgen; wer es überschreibt, ruft
  `parent::beforeSave($record, $isNew)` auf.
- Tabellenname mit Präfix `rex_`; `label` ist der Name in der Auswahl „Quelle“ und im Backend. Fest eingetippte
  Bezeichnungen sind im Projekt in Ordnung; in einem AddOn `translate:…`-Schlüssel aus den lang-Dateien verwenden.
- Nicht verwechseln: `examples/yform/NewsTable.php` von fluid ist eine einfache Tabelle für das Element „Datenliste“,
  keine Tabelle der Art News.

## 2. Tabelle anlegen

```bash
php -l src/YForm/PresseTable.php
bin/console migrate          # legt rex_yf_presse an (Schema aus fields())
```

## 3. Auf der Website ausgeben

1. Seite anlegen (z. B. „Presse“), Element **„Beiträge“** einfügen, in der Seitenleiste **Quelle = „Presse“**
   (gespeichert als `table:rex_yf_presse`), Darstellung (Karten, Liste, Aufmacher), Anzahl, Blättern, Schlagworte.
2. Seite **veröffentlichen** – Detailansicht und Feed hängen an der Live-Fassung der ersten Seite mit diesem Element.
3. Beiträge auf der Website: „+ Neuer Beitrag“, Titel und Felder direkt auf der Seite, Inhalt als Elemente, Leiste mit
   Status (Entwurf, Online, geplant) und Versionen.

Ergebnis: Liste unter `/presse`, Beitrag unter `/presse/titel-ID`, RSS unter `/presse/feed.xml`, schema.org
`Blog`/`BlogPosting`, Einträge in der Sitemap.

## 4. Eigene Ausgaben (optional)

```php
use Klxm\FluidPlus\News\Records\RecordNews;

$t = RecordNews::table('table:rex_yf_presse');
$res = RecordNews::posts($t, ['limit' => 3]);   // ['total' => …, 'posts' => list<RecordPost>]
foreach ($res['posts'] as $p) {
    echo '<a href="' . escape($p->url) . '">' . escape($p->title) . '</a>';   // date, author, tags, image, excerpt, state, record
}
```

Feed anpassen über den Extension Point `FLUID_PLUS_NEWS_FEED` (Parameter `table`, `article`).

## 5. MCP (optional)

Soll ein KI-Werkzeug die Tabelle lesen oder schreiben: Backend → AddOns → fluid plus → MCP → bei der Tabelle „lesen“
bzw. „lesen und schreiben“. Dann `list_entries`, `get_entry`, `save_entry` (Status-Feld `status`: `draft`/`online`).
`list_posts` gilt nur für News als Seiten.

## Prüfen

- Ohne YForm startet das Projekt weiter (`class_exists`-Guard); in fluid plus selbst `php tools/check-optional.php`.
- Beitrag als Entwurf ist für Besucher unsichtbar, mit späterem Datum erst ab dann sichtbar.
- Feed `/presse/feed.xml` und Detailseite in jeder Sprache der Website (Feld `lang`) ansehen.
