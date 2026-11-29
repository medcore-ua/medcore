<?php

namespace App\Tests\Domain\Inventory;

use App\Domain\Billing\InvoiceRepository;
use App\Domain\Inventory\InventoryItem;
use App\Domain\Inventory\InventoryItemRepository;
use App\Infrastructure\Lock\LockAcquisitionException;
use App\Infrastructure\Lock\LockManager;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Mapping\ClassMetadata;
use Doctrine\Persistence\ManagerRegistry;
use PHPUnit\Framework\TestCase;

class InventoryItemRepositoryLockTest extends TestCase
{
    public function testUpdateReturnsFalseWhenItemLockCannotBeAcquired() : void
    {
        $em = $this->createMock(EntityManagerInterface::class);
        $em->expects($this->never())->method('beginTransaction');
        $em->method('getClassMetadata')->willReturn(new ClassMetadata(InventoryItem::class));

        $registry = $this->createMock(ManagerRegistry::class);
        $registry->method('getManagerForClass')->with(InventoryItem::class)->willReturn($em);

        $lockManager = $this->createMock(LockManager::class);
        $lockManager->expects($this->once())
            ->method('run')
            ->with(
                'inventory_item_42',
                $this->isType('callable'),
                InventoryItemRepository::LOCK_TTL,
                InventoryItemRepository::LOCK_MAX_RETRIES,
                InventoryItemRepository::LOCK_RETRY_DELAY_MS
            )
            ->willThrowException(new LockAcquisitionException('Locked'));

        $repository = new InventoryItemRepository(
            $registry,
            $this->createMock(InvoiceRepository::class),
            $lockManager
        );

        $this->assertFalse($repository->update(42, ['name' => 'Amoxicillin', 'quantity' => 10]));
    }

    public function testDecreaseQuantityReturnsFalseWhenItemLockCannotBeAcquired() : void
    {
        $em = $this->createMock(EntityManagerInterface::class);
        $em->expects($this->never())->method('beginTransaction');
        $em->method('getClassMetadata')->willReturn(new ClassMetadata(InventoryItem::class));

        $registry = $this->createMock(ManagerRegistry::class);
        $registry->method('getManagerForClass')->with(InventoryItem::class)->willReturn($em);

        $lockManager = $this->createMock(LockManager::class);
        $lockManager->expects($this->once())
            ->method('run')
            ->with(
                'inventory_item_7',
                $this->isType('callable'),
                InventoryItemRepository::LOCK_TTL,
                InventoryItemRepository::LOCK_MAX_RETRIES,
                InventoryItemRepository::LOCK_RETRY_DELAY_MS
            )
            ->willThrowException(new LockAcquisitionException('Locked'));

        $repository = new InventoryItemRepository(
            $registry,
            $this->createMock(InvoiceRepository::class),
            $lockManager
        );

        $this->assertFalse($repository->decreaseQuantity(7, 2));
    }
}
