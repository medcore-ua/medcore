<?php

namespace App\Tests\Infrastructure\Workflow;

use MedCore\Core\Domain\Appointment\Appointment;
use MedCore\Core\Domain\Patient\Patient;
use MedCore\Core\Event\EntityChangedEvent;
use App\Infrastructure\Workflow\WorkflowDefinitionFactory;
use App\Infrastructure\Workflow\WorkflowTransitionPersistenceSubscriber;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\TestCase;
use Symfony\Component\EventDispatcher\EventDispatcher;

class WorkflowTransitionPersistenceSubscriberTest extends TestCase
{
    public function testSubscribesToCompletedEvents() : void
    {
        $this->assertSame(
            [
                'workflow.patient_treatment.completed' => 'onTransitionCompleted',
                'workflow.appointment_approval.completed' => 'onTransitionCompleted',
            ],
            WorkflowTransitionPersistenceSubscriber::getSubscribedEvents()
        );
    }

    public function testPersistsPatientAndAppointmentAndDispatchesEntityChangedEvents() : void
    {
        $entityManager = $this->createMock(EntityManagerInterface::class);
        $entityManager->expects($this->exactly(2))->method('persist');
        $entityManager->expects($this->exactly(2))->method('flush');

        /** @var EntityChangedEvent[] $dispatchedEvents */
        $dispatchedEvents = [];
        $dispatcher = new EventDispatcher();
        $dispatcher->addListener(
            EntityChangedEvent::class,
            static function (EntityChangedEvent $event) use (&$dispatchedEvents) : void {
                $dispatchedEvents[] = $event;
            }
        );

        $subscriber = new WorkflowTransitionPersistenceSubscriber($entityManager, $dispatcher);
        $dispatcher->addSubscriber($subscriber);

        $patientWorkflow = WorkflowDefinitionFactory::createPatientTreatmentStateMachine($dispatcher);
        $patient = (new Patient())->setId(42)->setStatus('new');
        $patientWorkflow->apply($patient, 'activate');

        $this->assertSame('active', $patient->getStatus());
        $this->assertNotNull($patient->getUpdatedAt());

        $appointmentWorkflow = WorkflowDefinitionFactory::createAppointmentApprovalStateMachine($dispatcher);
        $appointment = (new Appointment())->setId(99)->setStatus('created');
        $appointmentWorkflow->apply($appointment, 'confirm');

        $this->assertSame('confirmed', $appointment->getStatus());
        $this->assertNotNull($appointment->getUpdatedAt());

        $this->assertCount(2, $dispatchedEvents);
        $this->assertSame('patient', $dispatchedEvents[0]->entityType);
        $this->assertSame(42, $dispatchedEvents[0]->entityId);
        $this->assertSame(['status' => 'new'], $dispatchedEvents[0]->oldData);
        $this->assertSame(['status' => 'active', 'transition' => 'activate'], $dispatchedEvents[0]->newData);

        $this->assertSame('appointment', $dispatchedEvents[1]->entityType);
        $this->assertSame(99, $dispatchedEvents[1]->entityId);
        $this->assertSame(['status' => 'created'], $dispatchedEvents[1]->oldData);
        $this->assertSame(['status' => 'confirmed', 'transition' => 'confirm'], $dispatchedEvents[1]->newData);
    }
}
