<?php

namespace Klxm\FluidPlus\Chart;

use Klxm\FluidPlus\Chart\Attribute\AsFluidChartEngine;
use Klxm\FluidPlus\FluidPlusAddon;

/**
 * Default engine: Apache ECharts (Apache-2.0), bundled and self-hosted – only line, bar, pie, canvas
 * (≈ 550 KB, gzip ≈ 180 KB, loads only when a chart comes into view).
 *
 * @internal
 */
#[AsFluidChartEngine('echarts')]
final class EchartsEngine implements ChartEngine
{
    public function url(): string
    {
        return FluidPlusAddon::instance()->getAssetsUrl('vendor/echarts/charts-echarts.mjs');
    }
}
