# Electrical Calculator

A lightweight PHP library for basic DC electrical calculations.

## Requirements

- PHP 8.2 or higher
- Composer 2

## Installation

Add the GitHub repository to your project's Composer configuration:

```bash
composer config repositories.electrical-calculator vcs https://github.com/Bekesov-Azamat/electrical-calculator.git
composer require bekesov-azamat/electrical-calculator
```

## Usage

```php
<?php

require __DIR__ . '/vendor/autoload.php';

use BekesovAzamat\ElectricalCalculator\Calculator;

$calculator = new Calculator();

echo $calculator->calculateVoltage(2, 110);    // 220 V
echo $calculator->calculateCurrent(220, 110);  // 2 A
echo $calculator->calculateResistance(220, 2); // 110 Ohm
echo $calculator->calculatePower(220, 2);      // 440 W
```

## Methods

| Method | Formula | Unit |
|---|---|---|
| calculateVoltage | U = I * R | V |
| calculateCurrent | I = U / R | A |
| calculateResistance | R = U / I | Ohm |
| calculatePower | P = U * I | W |

## Error handling

The library throws InvalidArgumentException when:

- Resistance is zero or negative in calculateCurrent().
- Current is zero in calculateResistance().

## Local verification

```bash
composer install
php test.php
```

## License

MIT
