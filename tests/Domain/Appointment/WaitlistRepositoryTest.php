<?php

namespace App\Tests\Domain\Appointment;

use MedCore\Core\Domain\Appointment\Waitlist;
use MedCore\Core\Domain\Appointment\WaitlistRepository;
use App\Tests\RepositoryTestCase;

class WaitlistRepositoryTest extends RepositoryTestCase
{
    private WaitlistRepository $repository;

    protected function setUp() : void
    {
        parent::setUp();

        $entityManager = $this->createMockEntityManager(Waitlist::class);
        $this->repository = new WaitlistRepository($entityManager);
    }

    public function testGenerateWaitlistTicketFormat() : void
    {
        $this->createMockQueryBuilder(5, true);
        $result = $this->repository->generateWaitlistTicket();
        $this->assertStringStartsWith('WL-', $result);
        $this->assertStringContainsString('-00006', $result);
    }
}
