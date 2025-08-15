<?php
declare(strict_types=1);

if (!file_exists(__DIR__ . DIRECTORY_SEPARATOR . 'autoloader.php')) {
    die('Autoloader not found!');
}

require_once(__DIR__ . DIRECTORY_SEPARATOR . 'autoloader.php');

use object\exceptionsClasses\TypeArrayException;
use object\exceptionsClasses\TypeBoolException;
use object\exceptionsClasses\TypeFloatException;
use object\exceptionsClasses\TypeIntException;
use object\exceptionsClasses\TypeNullException;
use object\exceptionsClasses\TypeStringException;

function calculate(mixed $a, mixed $b, string $operationType): mixed
{
    // Проверяем тип $a
    match (true) {
        is_array($a) => throw new TypeArrayException(),
        is_bool($a) => throw new TypeBoolException(),
        is_float($a) => throw new TypeFloatException(),
        is_int($a) => throw new TypeIntException(),
        is_null($a) => throw new TypeNullException(),
        is_string($a) => throw new TypeStringException(),
        default => null
    };

    // Проверяем тип $b
    match (true) {
        is_array($b) => throw new TypeArrayException(),
        is_bool($b) => throw new TypeBoolException(),
        is_float($b) => throw new TypeFloatException(),
        is_int($b) => throw new TypeIntException(),
        is_null($b) => throw new TypeNullException(),
        is_string($b) => throw new TypeStringException(),
        default => null
    };

    return match ($operationType) {
        'addition' => $a + $b,
        'subtraction' => $a - $b,
        'multiplication' => $a * $b,
        'division' => $a / $b,
        default => throw new InvalidArgumentException("Невалидный тип операции: '$operationType'")
    };
}

calculate(5, 2, 'addition');
