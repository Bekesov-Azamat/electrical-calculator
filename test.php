<?php

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use BekesovAzamat\ElectricalCalculator\Calculator;

$calculator = new Calculator();

echo 'Voltage: ' . $calculator->calculateVoltage(2, 110) . ' V' . PHP_EOL;
echo 'Current: ' . $calculator->calculateCurrent(220, 110) . ' A' . PHP_EOL;
echo 'Resistance: ' . $calculator->calculateResistance(220, 2) . ' Ohm' . PHP_EOL;
echo 'Power: ' . $calculator->calculatePower(220, 2) . ' W' . PHP_EOL;

try {
    $calculator->calculateCurrent(220, 0);
} catch (InvalidArgumentException $exception) {
    echo $exception->getMessage() . PHP_EOL;
}

try {
    $calculator->calculateResistance(220, 0);
} catch (InvalidArgumentException $exception) {
    echo $exception->getMessage() . PHP_EOL;
}
