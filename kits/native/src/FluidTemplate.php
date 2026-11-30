<?php

namespace Klxm\FluidPlus\Kit\Native;

use Klxm\Fluid\BlockModule;
use Klxm\Fluid\Kit;
use Klxm\Fluid\VideoLinks;
use Klxm\Nav\Nav;
use Klxm\Nav\NavItem;
use Override;
use Redaxo\Core\Content\ArticleContent;
use Redaxo\Core\Content\AsTemplate;
use Redaxo\Core\Content\ContentSection;
use Redaxo\Core\Content\Template;
use Redaxo\Core\View\HasView;
use Redaxo\Core\View\Renderer;

use function array_map;

/**
 * Page frame of fluid: header with menu from the structure, content (blocks), footer – styled by the selected kit.
 * Markup and classes as in the Studio kit so its CSS applies unchanged. A kit can replace the frame with its own
 * `template.view.php` (same signature as FluidTemplate.view.php).
 */
#[AsTemplate('fluid', 'Fluid')]
final class FluidTemplate extends Template
{
    use HasView;

    #[Override]
    public function render(ArticleContent $content): string
    {
        $kit = Kit::active();
        $kit->definition();   // loads functions.php of the kit (and its ancestors)
        if (null !== $own = $kit->file('template.view.php')) {
            return VideoLinks::inject(Renderer::render($own, [$content]));
        }

        // Video links in the lightbox (website setting, off by default): mark links, script only when needed
        return VideoLinks::inject($this->renderView($content));
    }

    #[Override]
    public function isModuleAllowed(ContentSection $section, string $module): bool
    {
        // fluid blocks only those of the active kit; ordinary modules of the project or of addons as usual in REDAXO –
        // editable in the backend and on the website via the sidebar (core form)
        return is_a($module, BlockModule::class, true) ? $module::kit() === Kit::active() : true;
    }

    /**
     * Menu from the structure (klxm/nav, two levels) in the format of the fluid navigation. klxm/nav already starts at
     * the current website and leaves out the others (klxm/routes), omits pages „nicht im Menü“ and adds the entries of
     * data lists („Einträge im Menü zeigen“) below their overview page (fluid).
     *
     * @return list<array{label: string, href: string, target: string, current: bool, active: bool, children: list<array<string, mixed>>, id: int, entry: int}>
     */
    public static function menu(int $depth = 2): array
    {
        $map = static function (NavItem $i) use (&$map): array {
            return ['label' => $i->label, 'href' => $i->url, 'target' => $i->target, 'current' => $i->current, 'active' => $i->active,
                'children' => array_map($map, $i->children), 'id' => $i->isVirtual() ? 0 : $i->id, 'entry' => (int) ($i->data['entry'] ?? 0)];
        };

        // depth counts the levels below the first
        return array_map($map, new Nav(depth: $depth - 1)->items());
    }
}
