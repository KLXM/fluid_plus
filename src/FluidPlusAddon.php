<?php

namespace Klxm\FluidPlus;

use Override;
use Redaxo\Core\Addon\Addon;
use Redaxo\Core\Addon\OwnedSchema;
use Redaxo\Core\Backend\MainPage;
use Redaxo\Core\Backend\Page;
use Redaxo\Core\Database\Column;
use Redaxo\Core\Database\Index;
use Redaxo\Core\Database\Table;
use Redaxo\Core\Translation\I18n;

/**
 * fluid plus: everything beyond the core of fluid – the kits (elements, design, templates) and, step by step, blog,
 * forms and data lists (YForm), search, glossary, charts and the connection to routes. Docks onto fluid through its
 * extension API; the general addons (routes, tiptap, image_editor, video_editor …) stay independent of fluid.
 */
final class FluidPlusAddon extends Addon
{
    #[Override]
    public function install(): void
    {
        // MCP server: access keys (hash only), the user's permissions apply
        Table::get(Mcp\Tokens::TABLE)
            ->ensurePrimaryIdColumn()
            ->ensureColumn(new Column('name', 'varchar(120)'))
            ->ensureColumn(new Column('token_hash', 'char(64)'))
            ->ensureColumn(new Column('prefix', 'varchar(16)'))
            ->ensureColumn(new Column('scope', 'varchar(10)', false, 'read'))
            ->ensureColumn(new Column('user_id', 'int(10) unsigned'))
            ->ensureColumn(new Column('publish', 'tinyint(1)', false, '0'))
            ->ensureColumn(new Column('expires', 'date', true))
            ->ensureColumn(new Column('created', 'datetime', true))
            ->ensureColumn(new Column('last_used', 'datetime', true))
            ->ensureColumn(new Column('client', 'varchar(120)', true))
            ->ensureIndex(new Index('token_hash', ['token_hash'], Index::UNIQUE))
            ->ensure();
    }

    #[Override]
    public function boot(): void
    {
        KitTakeOver::run();   // kit „fluid“ went up in NativeCSS: kit choice and design values move over
        Search\Search::boot();   // website search (Loupe): index, element „Suche“
        // fluid reports content changes (editor, MCP, publishing, core handlers): rebuild the search index on the next search
        \Redaxo\Core\ExtensionPoint\Extension::register('FLUID_CONTENT_CHANGED', static fn () => Search\Search::markDirty());
        News\News::boot();   // news areas (meta fields), feed, order by date
        if (class_exists(\Yakamara\YForm\Table\Table::class)) {
            News\Records\RecordNews::boot();   // news as records (tables of the kind „News“): detail view, feed, schema.org
        }
        Glossary\GlossaryBridge::boot();   // addon glossary (optional): quick glossary, element, fluid blocks, tooltips of the kit
    }

    #[Override]
    public function getOwnedSchema(): OwnedSchema
    {
        return new OwnedSchema(tables: [Mcp\Tokens::TABLE]);
    }

    /** Backend: only what admins do in operation – the access keys of the MCP server */
    #[Override]
    public function getPages(): iterable
    {
        $main = new MainPage('addons', 'fluid_plus', I18n::msg('fluid_plus_title'));
        $main->setIcon('rex-icon fa-solid fa-plug');
        $main->setRequiredPermissions('admin');
        $main->addSubpage(new Page('mcp', I18n::msg('fluid_backend_page_mcp')));

        yield $main;
    }
}
