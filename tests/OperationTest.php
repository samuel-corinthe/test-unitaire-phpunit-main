<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../src/Operation.php';

class OperationTest extends TestCase
{
    public function testAdd()
    {
        $equal1 = Operation::add(2, 3);
        $this->assertEquals(5, $equal1);
    }

    public function testAdd2()
    {
        $equal2 = Operation::add(0, 3);
        $this->assertEquals(3, $equal2);
    }

    public function testAdd3()
    {
        $equal3 = Operation::add(2, -3);
        $this->assertEquals(-1, $equal3);
    }
}