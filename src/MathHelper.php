<?php

namespace App;

class MathHelper
{
    /**
     * @param float|int $a
     * @param float|int $b
     * @return float|int
     * @throws \TypeError
     * @throws \ArithmeticError
     */
    public function add($a, $b)
    {
        $this->validateInput($a, 'add');
        $this->validateInput($b, 'add');
        $result = $a + $b;
        $this->checkOverflow($result, $a, $b, '+');
        return $result;
    }

    /**
     * @param float|int $a
     * @param float|int $b
     * @return float|int
     * @throws \TypeError
     * @throws \ArithmeticError
     */
    public function subtract($a, $b)
    {
        $this->validateInput($a, 'subtract');
        $this->validateInput($b, 'subtract');
        $result = $a - $b;
        $this->checkOverflow($result, $a, $b, '-');
        return $result;
    }

    /**
     * @param float|int $a
     * @param float|int $b
     * @return float|int
     * @throws \TypeError
     * @throws \ArithmeticError
     */
    public function multiply($a, $b)
    {
        $this->validateInput($a, 'multiply');
        $this->validateInput($b, 'multiply');
        $result = $a * $b;
        $this->checkOverflow($result, $a, $b, '*');
        return $result;
    }

    /**
     * @param float|int $a
     * @param float|int $b
     * @return float|int
     * @throws \TypeError
     * @throws \DivisionByZeroError
     * @throws \ArithmeticError
     */
    public function divide($a, $b)
    {
        $this->validateInput($a, 'divide');
        $this->validateInput($b, 'divide');
        
        if ($a == 0 && $b == 0) {
            throw new \ArithmeticError("Arithmetic error: {$a} / {$b} results in NaN (Not a Number)");
        }
        
        if ($b == 0) {
            throw new \DivisionByZeroError("Division by zero is not allowed");
        }
        
        $result = $a / $b;
        
        if (is_infinite($result)) {
            throw new \ArithmeticError("Arithmetic overflow: {$a} / {$b} results in infinity");
        }
        
        if (is_nan($result)) {
            throw new \ArithmeticError("Arithmetic error: {$a} / {$b} results in NaN (Not a Number)");
        }
        
        return $result;
    }

    /**
     * @param mixed $value
     * @param string $method
     * @throws \TypeError
     */
    private function validateInput($value, $method)
    {
        if (!is_int($value) && !is_float($value)) {
            $type = gettype($value);
            throw new \TypeError("Argument must be numeric (int or float), {$type} given in {$method}()");
        }
        
        if (is_float($value) && is_nan($value)) {
            throw new \TypeError("Argument cannot be NaN in {$method}()");
        }
    }

    /**
     * @param float|int $result
     * @param float|int $a
     * @param float|int $b
     * @param string $operation
     * @throws \ArithmeticError
     */
    private function checkOverflow($result, $a, $b, $operation)
    {
        if (is_nan($result)) {
            throw new \ArithmeticError("Arithmetic error: {$a} {$operation} {$b} results in NaN (Not a Number)");
        }

        if (is_infinite($result)) {
            throw new \ArithmeticError("Arithmetic overflow: {$a} {$operation} {$b} results in infinity");
        }

        if (is_int($a) && is_int($b) && is_float($result)) {
            throw new \ArithmeticError("Integer overflow: {$a} {$operation} {$b} exceeds integer range");
        }
    }
}


