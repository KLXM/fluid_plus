<?php
use Klxm\FluidPlus\Kit\Native\MapView;

/** Karte (Kopf im Kit-Stil, Ausgabe über klxm/maps). @var \Klxm\Fluid\Block $b  @var array $d */ ?>
<div class="wrap">
  <?= fluid_head($b) ?>
  <?= MapView::render($d) ?>
</div>
