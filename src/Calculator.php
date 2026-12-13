<?php

declare(strict_types=1);

namespace BekesovAzamat\ElectricalCalculator;

use InvalidArgumentException;

final class Calculator
{
    public function calculateVoltage(float $current, float $resistance): float
    {
        return $current * $resistance;
    }

    public function calculateCurrent(float $voltage, float $resistance): float
    {
        if ($resistance <= 0) {
            throw new InvalidArgumentException(
                'Resistance must be greater than zero.'
            );
        }

        return $voltage / $resistance;
    }

    public function calculateResistance(float $voltage, float $current): float
    {
        if ($current == 0.0) {
            throw new InvalidArgumentException(
                'Current must not be zero.'
            );
        }

        return $voltage / $current;
    }

    public function calculatePower(float $voltage, float $current): float
    {
        return $voltage * $current;
    }
}
