<?php

namespace App\Tests\Infrastructure\Lock;

use MedCore\Core\Infrastructure\Lock\LockAcquisitionException;
use MedCore\Core\Infrastructure\Lock\LockManager;
use PHPUnit\Framework\TestCase;
use RuntimeException;
use Symfony\Component\Lock\LockFactory;
use Symfony\Component\Lock\SharedLockInterface;
use Symfony\Component\Lock\Store\InMemoryStore;

class LockManagerTest extends TestCase
{
    public function testRunExecutesCallbackAndReleasesLock() : void
    {
        $factory = new LockFactory(new InMemoryStore());
        $manager = new LockManager($factory);

        $result = $manager->run('test_resource', static fn () : string => 'done', 10.0, 1, 0);

        $this->assertSame('done', $result);

        $probe = $factory->createLock('test_resource');
        $this->assertTrue($probe->acquire(false));
        $probe->release();
    }

    public function testRunReleasesLockWhenCallbackThrows() : void
    {
        $factory = new LockFactory(new InMemoryStore());
        $manager = new LockManager($factory);

        try {
            $manager->run('failing_resource', static function () : void {
                throw new RuntimeException('boom');
            }, 10.0, 0, 0);
            $this->fail('Expected RuntimeException was not thrown.');
        } catch (RuntimeException $e) {
            $this->assertSame('boom', $e->getMessage());
        }

        $probe = $factory->createLock('failing_resource');
        $this->assertTrue($probe->acquire(false));
        $probe->release();
    }

    public function testAcquireRetriesBeforeSucceeding() : void
    {
        $lock = $this->createMock(SharedLockInterface::class);
        $lock->expects($this->exactly(3))
            ->method('acquire')
            ->with(false)
            ->willReturnOnConsecutiveCalls(false, false, true);

        $factory = $this->createMock(LockFactory::class);
        $factory->expects($this->once())
            ->method('createLock')
            ->with('retry_resource', 15.0, true)
            ->willReturn($lock);

        $manager = new LockManager($factory);
        $acquired = $manager->acquire('retry_resource', 15.0, 2, 1);

        $this->assertSame($lock, $acquired);
    }

    public function testAcquireThrowsAfterExhaustingRetries() : void
    {
        $factory = new LockFactory(new InMemoryStore());
        $heldLock = $factory->createLock('locked_resource');
        $this->assertTrue($heldLock->acquire(false));

        $manager = new LockManager($factory);

        $this->expectException(LockAcquisitionException::class);
        $this->expectExceptionMessage('Could not acquire lock for resource "locked_resource" after 3 attempts.');

        try {
            $manager->acquire('locked_resource', 10.0, 2, 1);
        } finally {
            $heldLock->release();
        }
    }
}
