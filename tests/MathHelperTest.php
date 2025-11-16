<?php

namespace Tests;

use PHPUnit\Framework\TestCase;
use App\MathHelper;
use DivisionByZeroError;
use ArithmeticError;
use TypeError;

/**
 * Тесты для класса MathHelper
 */
class MathHelperTest extends TestCase
{
    /**
     * @var MathHelper Экземпляр класса MathHelper для тестирования
     */
    private $mathHelper;

    protected function setUp(): void
    {
        $this->mathHelper = new MathHelper();
    }

    public function testAdd()
    {
        $this->assertEquals(5, $this->mathHelper->add(2, 3));
    }

    public function testAddNegativeNumbers()
    {
        $this->assertEquals(-5, $this->mathHelper->add(-2, -3));
    }

    public function testAddPositiveAndNegative()
    {
        $this->assertEquals(1, $this->mathHelper->add(5, -4));
    }


    public function testSubtract()
    {
        $this->assertEquals(2, $this->mathHelper->subtract(5, 3));
    }

    public function testSubtractNegativeNumbers()
    {
        $this->assertEquals(1, $this->mathHelper->subtract(-2, -3));
    }


    public function testSubtractFromZero()
    {
        $this->assertEquals(-5, $this->mathHelper->subtract(0, 5));
    }

    public function testMultiply()
    {
        $this->assertEquals(15, $this->mathHelper->multiply(3, 5));
    }

    public function testMultiplyNegativeNumbers()
    {
        $this->assertEquals(6, $this->mathHelper->multiply(-2, -3));
    }

    public function testMultiplyPositiveAndNegative()
    {
        $this->assertEquals(-10, $this->mathHelper->multiply(5, -2));
    }

    public function testMultiplyByZero()
    {
        $this->assertEquals(0, $this->mathHelper->multiply(10, 0));
    }

    public function testDivide()
    {
        $this->assertEquals(2, $this->mathHelper->divide(10, 5));
    }

    public function testDivideNegativeNumbers()
    {
        $this->assertEquals(2, $this->mathHelper->divide(-10, -5));
    }

    public function testDividePositiveByNegative()
    {
        $this->assertEquals(-2, $this->mathHelper->divide(10, -5));
    }

    public function testDivideWithDecimalResult()
    {
        $this->assertEquals(2.5, $this->mathHelper->divide(5, 2));
    }

    public function testDivideByZero()
    {
        $this->expectException(DivisionByZeroError::class);
        $this->mathHelper->divide(5, 0);
    }

    public function testDivideZeroByNumber()
    {
        $this->assertEquals(0, $this->mathHelper->divide(0, 5));
    }

    public function testAddOverflow()
    {
        $this->expectException(ArithmeticError::class);
        $this->expectExceptionMessage("Integer overflow");
        $maxInt = PHP_INT_MAX;
        $this->mathHelper->add($maxInt, 1000);
    }

    public function testAddOverflowNegative()
    {
        $this->expectException(ArithmeticError::class);
        $this->expectExceptionMessage("Integer overflow");
        $minInt = PHP_INT_MIN;
        $this->mathHelper->add($minInt, -1000);
    }

    public function testSubtractOverflow()
    {
        $this->expectException(ArithmeticError::class);
        $this->expectExceptionMessage("Integer overflow");
        $minInt = PHP_INT_MIN;
        $this->mathHelper->subtract($minInt, 1000);
    }

    public function testSubtractOverflowLarge()
    {
        $this->expectException(ArithmeticError::class);
        $this->expectExceptionMessage("Integer overflow");
        $maxInt = PHP_INT_MAX;
        $this->mathHelper->subtract($maxInt, -1000);
    }

    public function testMultiplyOverflow()
    {
        $this->expectException(ArithmeticError::class);
        $this->expectExceptionMessage("Integer overflow");
        $largeNumber = (int)(PHP_INT_MAX / 2);
        $this->mathHelper->multiply($largeNumber, 3);
    }

    public function testMultiplyOverflowNegative()
    {
        $this->expectException(ArithmeticError::class);
        $this->expectExceptionMessage("Integer overflow");
        $largeNumber = (int)(PHP_INT_MAX / 2);
        $this->mathHelper->multiply($largeNumber, -3);
    }

    public function testMultiplyFloatOverflow()
    {
        $this->expectException(ArithmeticError::class);
        $this->expectExceptionMessage("results in infinity");
        $veryLarge = PHP_FLOAT_MAX;
        $this->mathHelper->multiply($veryLarge, 2);
    }

    public function testMultiplyFloatOverflowNegative()
    {
        $this->expectException(ArithmeticError::class);
        $this->expectExceptionMessage("results in infinity");
        $veryLarge = PHP_FLOAT_MAX;
        $this->mathHelper->multiply($veryLarge, -2);
    }

    public function testAddFloatOverflow()
    {
        $this->expectException(ArithmeticError::class);
        $this->expectExceptionMessage("results in infinity");
        $veryLarge = PHP_FLOAT_MAX;
        $this->mathHelper->add($veryLarge, $veryLarge);
    }

    public function testSubtractFloatOverflow()
    {
        $this->expectException(ArithmeticError::class);
        $this->expectExceptionMessage("results in infinity");
        $veryLarge = PHP_FLOAT_MAX;
        $this->mathHelper->subtract(-$veryLarge, $veryLarge);
    }


    public function testAddWithString()
    {
        $this->expectException(TypeError::class);
        $this->expectExceptionMessage("must be numeric");
        $this->mathHelper->add("abc", 5);
    }

    public function testAddWithNull()
    {
        $this->expectException(TypeError::class);
        $this->expectExceptionMessage("must be numeric");
        $this->mathHelper->add(null, 5);
    }

    public function testAddWithArray()
    {
        $this->expectException(TypeError::class);
        $this->expectExceptionMessage("must be numeric");
        $this->mathHelper->add([1, 2, 3], 5);
    }

    public function testAddWithObject()
    {
        $this->expectException(TypeError::class);
        $this->expectExceptionMessage("must be numeric");
        $this->mathHelper->add(new \stdClass(), 5);
    }

    public function testAddWithBoolean()
    {
        $this->expectException(TypeError::class);
        $this->expectExceptionMessage("must be numeric");
        $this->mathHelper->add(true, 5);
    }

    public function testAddWithNaN()
    {
        $this->expectException(TypeError::class);
        $this->expectExceptionMessage("cannot be NaN");
        $this->mathHelper->add(NAN, 5);
    }

    public function testSubtractWithString()
    {
        $this->expectException(TypeError::class);
        $this->expectExceptionMessage("must be numeric");
        $this->mathHelper->subtract(10, "xyz");
    }

    public function testMultiplyWithString()
    {
        $this->expectException(TypeError::class);
        $this->expectExceptionMessage("must be numeric");
        $this->mathHelper->multiply("hello", 5);
    }

    public function testDivideWithString()
    {
        $this->expectException(TypeError::class);
        $this->expectExceptionMessage("must be numeric");
        $this->mathHelper->divide(10, "world");
    }

    public function testDivideResultNaN()
    {
        $this->expectException(ArithmeticError::class);
        $this->expectExceptionMessage("results in NaN");
        $this->mathHelper->divide(0.0, 0.0);
    }

    public function testAddWithNumericString()
    {
        $this->expectException(TypeError::class);
        $this->mathHelper->add("123", "456");
    }

    public function testAddWithVeryLargeNumber()
    {
        $large = PHP_FLOAT_MAX * 0.5;
        $result = $this->mathHelper->add($large, $large);
        $this->assertIsFloat($result);
        $this->assertGreaterThan($large, $result);
    }

    public function testDivideVerySmallNumber()
    {
        $result = $this->mathHelper->divide(PHP_FLOAT_MIN, 2);
        $this->assertIsFloat($result);
        $this->assertLessThan(PHP_FLOAT_MIN, $result);
    }

    public function testMultiplyVerySmallNumber()
    {
        $result = $this->mathHelper->multiply(1000, PHP_FLOAT_MIN);
        $this->assertIsFloat($result);
        $this->assertGreaterThan(0, $result);
        $this->assertLessThan(1000, $result);
    }

    public function testAddWithNegativeZero()
    {
        $result = $this->mathHelper->add(5, -0.0);
        $this->assertEquals(5, $result);
    }

    public function testDivideByVerySmallNumber()
    {
        $verySmall = PHP_FLOAT_MIN;
        $result = $this->mathHelper->divide(1, $verySmall);
        $this->assertIsFloat($result);
        $this->assertGreaterThan(1, $result);
    }
}


