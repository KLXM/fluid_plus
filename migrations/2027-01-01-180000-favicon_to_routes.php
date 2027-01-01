<?php

use Redaxo\Core\Addon\Addon;
use Redaxo\Core\Database\Sql;
use Redaxo\Core\Database\Table;
use Redaxo\Core\Migration\Migration;

/*
 * The favicon of fluid's website settings becomes the app icon of klxm/routes (all domains that have no app settings
 * yet). fluid keeps its value as fallback for installations without routes.
 */
return new class extends Migration {
    public function up(): void
    {
        $fluid = Addon::get('fluid');
        $routes = Addon::get('routes');
        if (null === $fluid || null === $routes) {
            return;
        }
        $icon = (string) (((array) $fluid->getConfig('site', []))['favicon'] ?? '');
        if (1 !== preg_match('~\.(svg|png)$~i', $icon)) {
            return;   // nothing to take over (ICO can not be a source of app icons)
        }
        $domains = Table::get('rex_yrewrite_domain')->exists()
            ? array_column(Sql::factory()->getArray('SELECT domain FROM rex_yrewrite_domain'), 'domain')
            : [];
        $app = (array) $routes->getConfig('app', []);
        foreach ([] !== $domains ? $domains : ['default'] as $domain) {
            $domain = (string) $domain;
            if (!isset($app[$domain])) {
                $app[$domain] = ['active' => true, 'mode' => 'image', 'image' => $icon, 'shape' => 'square'];
            }
        }
        $routes->setConfig('app', $app);
    }
};
