<?php

namespace App\Tests\MessageHandler;

use MedCore\Core\Domain\Dashboard\KpiCalculatorService;
use MedCore\Core\Message\CalculateKpis;
use MedCore\Bundle\MessageHandler\CalculateKpisHandler;
use PHPUnit\Framework\TestCase;

class CalculateKpisHandlerTest extends TestCase
{
    public function testCalculatesKpisForRequestedDate() : void
    {
        $service = $this->createMock(KpiCalculatorService::class);
        $service->expects($this->once())->method('calculateAndStoreAll')->with('2026-11-28');

        (new CalculateKpisHandler($service))(new CalculateKpis('2026-11-28'));
    }

    public function testCalculatesKpisForTodayWhenDateIsOmitted() : void
    {
        $service = $this->createMock(KpiCalculatorService::class);
        $service->expects($this->once())->method('calculateAndStoreAll')->with(null);

        (new CalculateKpisHandler($service))(new CalculateKpis());
    }
}
