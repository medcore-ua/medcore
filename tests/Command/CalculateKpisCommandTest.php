<?php

namespace App\Tests\Command;

use App\Command\CalculateKpisCommand;
use MedCore\Core\Domain\Dashboard\KpiCalculatorService;
use MedCore\Core\Infrastructure\Lock\LockAcquisitionException;
use MedCore\Core\Message\CalculateKpis;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Tester\CommandTester;
use Symfony\Component\Messenger\Envelope;
use Symfony\Component\Messenger\MessageBusInterface;

class CalculateKpisCommandTest extends TestCase
{
    public function testExecutesSynchronouslyByDefault() : void
    {
        $service = $this->createMock(KpiCalculatorService::class);
        $service->expects($this->once())
            ->method('calculateAndStoreAll')
            ->with('2026-11-28');

        $bus = $this->createMock(MessageBusInterface::class);
        $bus->expects($this->never())->method('dispatch');

        $tester = new CommandTester(new CalculateKpisCommand($service, $bus));
        $status = $tester->execute(['date' => '2026-11-28']);

        $this->assertSame(Command::SUCCESS, $status);
        $this->assertStringContainsString('KPI calculations completed.', $tester->getDisplay());
    }

    public function testDispatchesMessageWhenAsyncOptionIsPassed() : void
    {
        $service = $this->createMock(KpiCalculatorService::class);
        $service->expects($this->never())->method('calculateAndStoreAll');

        $bus = $this->createMock(MessageBusInterface::class);
        $bus->expects($this->once())
            ->method('dispatch')
            ->with($this->callback(static function (object $message) : bool {
                return $message instanceof CalculateKpis
                    && '2026-11-28' === $message->date;
            }))
            ->willReturnCallback(static fn (object $message) => new Envelope($message));

        $tester = new CommandTester(new CalculateKpisCommand($service, $bus));
        $status = $tester->execute(['date' => '2026-11-28', '--async' => true]);

        $this->assertSame(Command::SUCCESS, $status);
        $this->assertStringContainsString('Queued KPI calculation for date: 2026-11-28', $tester->getDisplay());
    }

    public function testReturnsFailureWhenCalculationLockIsHeld() : void
    {
        $service = $this->createMock(KpiCalculatorService::class);
        $service->expects($this->once())
            ->method('calculateAndStoreAll')
            ->with('2026-11-28')
            ->willThrowException(new LockAcquisitionException('Locked'));

        $tester = new CommandTester(new CalculateKpisCommand($service));
        $status = $tester->execute(['date' => '2026-11-28']);

        $this->assertSame(Command::FAILURE, $status);
        $this->assertStringContainsString(
            'KPI calculation is already in progress for date: 2026-11-28',
            $tester->getDisplay()
        );
    }
}
