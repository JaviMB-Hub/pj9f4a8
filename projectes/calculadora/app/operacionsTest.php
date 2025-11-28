<?php
use PHPUnit\Framework\TestCase;

require_once "operacions_funcions.php";

class OperacionsTest extends TestCase {

    // TEST RESTA
    public function testResta1() {
        $this->assertEquals(0, resta(0,0));
    }

    public function testResta2() {
        $this->assertEquals(-3, resta(1,4));
    }

    public function testResta3() {
        $this->assertEquals(3, resta(5,2));
    }

    // TEST MULTIPLICACIÓ
    public function testMultiplicacio1() {
        $this->assertEquals(0, multiplicacio(0,0));
    }

    public function testMultiplicacio2() {
        $this->assertEquals(8, multiplicacio(2,4));
    }

    public function testMultiplicacio3() {
        $this->assertEquals(-10, multiplicacio(5,-2));
    }

    public function testMultiplicacio4() {
        $this->assertEquals(6, multiplicacio(-2,-3));
    }

    // TEST DIVISIÓ
    public function testDivisio1() {
        $this->assertEquals(4, divisio(8,2));
    }

    public function testDivisio2() {
        $this->assertEquals(-3, divisio(6,-2));
    }

    public function testDivisio3() {
        $this->assertEquals(3, divisio(-12,-4));
    }

    // TEST POTENCIACIÓ
    public function testPotencia1() {
        $this->assertEquals(8, potencia(2,3));
    }

    public function testPotencia2() {
        $this->assertEquals(0.5, potencia(2,-1));
    }

    public function testPotencia3() {
        $this->assertEquals(0.0625, potencia(-4,-2));
    }

}
