<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Services\CalculatriceService;

class CalculatriceServiceTest extends TestCase
{
    /**
     * A basic unit test example.
     */
    public function test_somme_returns_correct_result(): void
    {
        $calculatrice = new CalculatriceService();
        $result = $calculatrice->somme(7, 4);
        $this->assertSame(11, $result);
    }
}
