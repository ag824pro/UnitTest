<?php

require_once 'vendor/autoload.php';

use App\MathHelper;

$mathHelper = new MathHelper();

echo "=== Примеры использования MathHelper ===\n\n";

echo "Сложение: 2 + 3 = " . $mathHelper->add(PHP_INT_MAX, 3) . "\n";

echo "Вычитание: 10 - 4 = " . $mathHelper->subtract(10, 4) . "\n";

echo "Умножение: 5 * 6 = " . $mathHelper->multiply(5, 6) . "\n";

echo "Деление: 15 / 3 = " . $mathHelper->divide(15, 3) . "\n";

echo "Деление: 7 / 2 = " . $mathHelper->divide(7, 2) . "\n";

echo "\nПопытка деления на ноль:\n";
try {
    $result = $mathHelper->divide(10, 0);
    echo "Результат: " . $result . "\n";
} catch (DivisionByZeroError $e) {
    echo "Ошибка: " . $e->getMessage() . "\n";
}

echo "\nПопытка переполнения int при сложении:\n";
try {
    $maxInt = PHP_INT_MAX;
    $result = $mathHelper->add($maxInt, 1000);
    echo "Результат: " . $result . "\n";
} catch (ArithmeticError $e) {
    echo "Ошибка переполнения: " . $e->getMessage() . "\n";
}

echo "\nПопытка переполнения int при умножении:\n";
try {
    $largeNumber = (int)(PHP_INT_MAX / 2);
    $result = $mathHelper->multiply($largeNumber, 3);
    echo "Результат: " . $result . "\n";
} catch (ArithmeticError $e) {
    echo "Ошибка переполнения: " . $e->getMessage() . "\n";
}

echo "\nПопытка переполнения float (бесконечность):\n";
try {
    $veryLarge = PHP_FLOAT_MAX;
    $result = $mathHelper->multiply($veryLarge, 2);
    echo "Результат: " . $result . "\n";
} catch (ArithmeticError $e) {
    echo "Ошибка переполнения: " . $e->getMessage() . "\n";
}

echo "\nПопытка передачи строки с буквами:\n";
try {
    $result = $mathHelper->add("abc", 5);
    echo "Результат: " . $result . "\n";
} catch (TypeError $e) {
    echo "Ошибка типа: " . $e->getMessage() . "\n";
}

echo "\nПопытка передачи null:\n";
try {
    $result = $mathHelper->multiply(null, 5);
    echo "Результат: " . $result . "\n";
} catch (TypeError $e) {
    echo "Ошибка типа: " . $e->getMessage() . "\n";
}

echo "\nПопытка деления 0/0 (NaN):\n";
try {
    $result = $mathHelper->divide(0.0, 0.0);
    echo "Результат: " . $result . "\n";
} catch (ArithmeticError $e) {
    echo "Ошибка: " . $e->getMessage() . "\n";
}


