<?php

namespace App\Tests\MessageHandler;

use App\Domain\Dashboard\KpiCalculatorService;
use App\Message\CalculateKpis;
use App\MessageHandler\CalculateKpisHandler;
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
