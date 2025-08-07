<?php

use Leonardofgonzaga\Cents\Handler\Cents;

require __DIR__ . '/vendor/autoload.php';

$cents = Cents::fromFloat(10.50);
$cents2 = Cents::fromFloat(12.25);

$centsTotal = $cents->add($cents2);

echo $centsTotal->toFormattedString('BRL', 'pt_BR');
