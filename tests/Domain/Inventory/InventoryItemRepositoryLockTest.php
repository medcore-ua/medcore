<?php

namespace App\Tests\Domain\Inventory;

use MedCore\Core\Domain\Billing\InvoiceRepository;
use MedCore\Core\Domain\Inventory\InventoryItem;
use MedCore\Core\Domain\Inventory\InventoryItemRepository;
use MedCore\Core\Infrastructure\Lock\LockAcquisitionException;
use MedCore\Core\Infrastructure\Lock\LockManager;
use MedCore\Bundle\Lock\SymfonyLockProvider;
use App\Tests\RepositoryTestCase;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Query\QueryBuilder as DbalQueryBuilder;
use ReflectionProperty;
use RuntimeException;
use Symfony\Component\Lock\LockFactory;
use Symfony\Component\Lock\Store\InMemoryStore;

class InventoryItemRepositoryLockTest extends RepositoryTestCase
{
    public function testUpdateReturnsFalseWhenItemLockCannotBeAcquired() : void
    {
        $entityManager = $this->createMockEntityManager(InventoryItem::class);
        $this->entityManager->expects($this->never())->method('beginTransaction');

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
            $entityManager,
            $this->createMock(InvoiceRepository::class),
            $lockManager
        );

        $this->assertFalse($repository->update(42, ['name' => 'Amoxicillin', 'quantity' => 10]));
    }

    public function testDecreaseQuantityReturnsFalseWhenItemLockCannotBeAcquired() : void
    {
        $entityManager = $this->createMockEntityManager(InventoryItem::class);
        $this->entityManager->expects($this->never())->method('beginTransaction');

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
            $entityManager,
            $this->createMock(InvoiceRepository::class),
            $lockManager
        );

        $this->assertFalse($repository->decreaseQuantity(7, 2));
    }

    public function testSaveExecutesWithLockAndHandlesRollbackOnException() : void
    {
        $entityManager = $this->createMockEntityManager(InventoryItem::class);
        $this->createMockQueryBuilder([['id' => 1, 'name' => 'Amoxicillin']]);

        $dbalQb = $this->createMock(DbalQueryBuilder::class);
        $dbalQb->method('insert')->willReturnSelf();
        $dbalQb->method('values')->willReturnSelf();
        $dbalQb->method('setParameters')->willReturnSelf();
        $dbalQb->method('executeStatement')->willReturn(1);

        $connection = $this->createMock(Connection::class);
        $connection->method('createQueryBuilder')->willReturn($dbalQb);
        $this->entityManager->method('getConnection')->willReturn($connection);

        $this->entityManager->method('persist')
            ->willReturnCallback(static function (object $entity) : void {
                if ($entity instanceof InventoryItem) {
                    $prop = new ReflectionProperty(InventoryItem::class, 'id');
                    $prop->setValue($entity, 1);
                }
            });

        $lockManager = new LockManager(new SymfonyLockProvider(new LockFactory(new InMemoryStore())));
        $repository = new InventoryItemRepository(
            $entityManager,
            $this->createMock(InvoiceRepository::class),
            $lockManager
        );

        $saved = $repository->save([
            'name' => 'Amoxicillin',
            'description' => 'Antibiotic',
            'inn' => 'Amoxicillinum',
            'batch_number' => 'B-100',
            'expiry_date' => '2027-12-31',
            'supplier' => 'PharmaUA',
            'cost' => 120.50,
            'quantity' => 25,
            'min_stock_level' => 5,
            'max_stock_level' => 100,
            'location' => 'A1',
        ], 1);

        $this->assertTrue($saved);

        // Invalid expiry_date triggers exception and rollBack
        $this->assertFalse($repository->save([
            'name' => 'Broken',
            'expiry_date' => 'not-a-valid-date',
        ]));
    }

    public function testUpdateAndDecreaseQuantityExecuteInsideLockAndWithoutLockManager() : void
    {
        $entityManager = $this->createMockEntityManager(InventoryItem::class);
        $this->createMockQueryBuilder([['id' => 5, 'name' => 'Ibuprofen']]);

        $dbalQb = $this->createMock(DbalQueryBuilder::class);
        $dbalQb->method('insert')->willReturnSelf();
        $dbalQb->method('values')->willReturnSelf();
        $dbalQb->method('setParameters')->willReturnSelf();
        $dbalQb->method('executeStatement')->willReturn(1);

        $connection = $this->createMock(Connection::class);
        $connection->method('createQueryBuilder')->willReturn($dbalQb);
        $this->entityManager->method('getConnection')->willReturn($connection);

        $item = new InventoryItem();
        $item->setName('Ibuprofen');
        $item->setCost('50.00');
        $item->setQuantity(20);

        $this->entityManager->method('find')
            ->willReturnCallback(static fn (string $class, mixed $id) : ?InventoryItem => 5 === $id ? $item : null);

        $lockManager = new LockManager(new SymfonyLockProvider(new LockFactory(new InMemoryStore())));
        $repository = new InventoryItemRepository(
            $entityManager,
            $this->createMock(InvoiceRepository::class),
            $lockManager
        );

        $this->assertFalse($repository->update(999, ['name' => 'Missing']));

        $updated = $repository->update(5, [
            'name' => 'Ibuprofen Forte',
            'description' => 'Painkiller',
            'inn' => 'Ibuprofenum',
            'batch_number' => 'IB-2',
            'expiry_date' => '2028-01-01',
            'supplier' => 'MedSupply',
            'cost' => 60.00,
            'quantity' => 30,
            'min_stock_level' => 10,
            'max_stock_level' => 200,
            'location' => 'B2',
        ], 1);
        $this->assertTrue($updated);

        $this->assertFalse($repository->update(5, [
            'name' => 'Ibuprofen Forte',
            'expiry_date' => 'invalid-date',
        ]));

        // decreaseQuantity: success, insufficient stock, and without lockManager
        $this->assertTrue($repository->decreaseQuantity(5, 5, 1));
        $this->assertSame(25, $item->getQuantity());
        $this->assertFalse($repository->decreaseQuantity(5, 100, 1));
        $this->assertFalse($repository->decreaseQuantity(999, 1, 1));

        $unlockedRepository = new InventoryItemRepository(
            $entityManager,
            $this->createMock(InvoiceRepository::class)
        );
        $this->assertTrue($unlockedRepository->decreaseQuantity(5, 5, 1));
    }

    public function testDecreaseQuantityRollsBackOnFlushException() : void
    {
        $entityManager = $this->createMockEntityManager(InventoryItem::class);
        $item = new InventoryItem();
        $item->setName('Paracetamol');
        $item->setCost('25.00');
        $item->setQuantity(10);

        $this->entityManager->method('find')->willReturn($item);
        $this->entityManager->method('flush')->willThrowException(new RuntimeException('DB error'));
        $this->entityManager->expects($this->once())->method('rollBack');

        $repository = new InventoryItemRepository(
            $entityManager,
            $this->createMock(InvoiceRepository::class)
        );

        $this->assertFalse($repository->decreaseQuantity(1, 2));
    }
}
