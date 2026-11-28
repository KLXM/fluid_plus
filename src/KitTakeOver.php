<?php

namespace Klxm\FluidPlus;

use Klxm\Fluid\FluidAddon;
use Klxm\Fluid\Settings;

/**
 * The kit „fluid“ has gone up in NativeCSS (fluid_plus 1.0.0-beta.8): a website that chose „fluid“ uses NativeCSS, and
 * its design values move over (design.fluid → design.native, only if NativeCSS has none yet). Once, at boot.
 *
 * @internal
 */
final class KitTakeOver
{
    private const string FLAG = 'kit_took_over_fluid';

    public static function run(): void
    {
        $plus = FluidPlusAddon::instance();
        if ($plus->getConfig(self::FLAG)) {
            return;
        }
        $fluid = FluidAddon::instance();
        $site = (array) $fluid->getConfig(Settings::CONFIG, []);
        if ('fluid' === ($site['kit'] ?? null)) {
            $site['kit'] = 'native';
            $fluid->setConfig(Settings::CONFIG, $site);
        }
        $old = $fluid->getConfig('design.fluid');
        $new = $fluid->getConfig('design.native');
        if (is_array($old) && [] !== $old && (!is_array($new) || [] === $new)) {
            $fluid->setConfig('design.native', $old);
        }
        $plus->setConfig(self::FLAG, true);
    }
}
