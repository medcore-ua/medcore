<?php

namespace App\Tests\Infrastructure\Workflow;

use MedCore\Core\Domain\Appointment\Appointment;
use MedCore\Core\Domain\Patient\Patient;
use App\Infrastructure\Workflow\WorkflowDefinitionFactory;
use App\Infrastructure\Workflow\WorkflowGuardSubscriber;
use PHPUnit\Framework\TestCase;
use Symfony\Component\EventDispatcher\EventDispatcher;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorage;
use Symfony\Component\Security\Core\Authentication\Token\UsernamePasswordToken;
use Symfony\Component\Security\Core\User\InMemoryUser;

class WorkflowGuardSubscriberTest extends TestCase
{
    public function testSubscribesToPatientAndAppointmentGuardEvents() : void
    {
        $this->assertSame(
            [
                'workflow.patient_treatment.guard' => 'onPatientGuard',
                'workflow.appointment_approval.guard' => 'onAppointmentGuard',
            ],
            WorkflowGuardSubscriber::getSubscribedEvents()
        );
    }

    public function testEnforcesRoleGuardsOnPatientTreatmentTransitions() : void
    {
        $tokenStorage = new TokenStorage();
        $dispatcher = new EventDispatcher();
        $dispatcher->addSubscriber(new WorkflowGuardSubscriber($tokenStorage));

        $workflow = WorkflowDefinitionFactory::createPatientTreatmentStateMachine($dispatcher);
        $patient = (new Patient())->setStatus('new');

        // Unauthenticated user is blocked
        $this->assertFalse($workflow->can($patient, 'activate'));

        // Registrar can activate a new patient, but cannot discharge or archive
        $registrar = new InMemoryUser('registrar@medcore.pp.ua', 'hash', ['ROLE_REGISTRAR']);
        $tokenStorage->setToken(new UsernamePasswordToken($registrar, 'main', ['ROLE_REGISTRAR']));
        $this->assertTrue($workflow->can($patient, 'activate'));
        $workflow->apply($patient, 'activate');
        $this->assertSame('active', $patient->getStatus());
        $this->assertFalse($workflow->can($patient, 'discharge'));

        // Doctor can discharge an active patient, but cannot archive
        $doctor = new InMemoryUser('doctor@medcore.pp.ua', 'hash', ['ROLE_DOCTOR']);
        $tokenStorage->setToken(new UsernamePasswordToken($doctor, 'main', ['ROLE_DOCTOR']));
        $this->assertTrue($workflow->can($patient, 'discharge'));
        $workflow->apply($patient, 'discharge');
        $this->assertSame('discharged', $patient->getStatus());
        $this->assertFalse($workflow->can($patient, 'archive'));

        // Admin can archive a discharged patient
        $admin = new InMemoryUser('admin@medcore.pp.ua', 'hash', ['ROLE_ADMIN']);
        $tokenStorage->setToken(new UsernamePasswordToken($admin, 'main', ['ROLE_ADMIN']));
        $this->assertTrue($workflow->can($patient, 'archive'));
        $workflow->apply($patient, 'archive');
        $this->assertSame('archived', $patient->getStatus());
    }

    public function testEnforcesRoleGuardsOnAppointmentApprovalTransitions() : void
    {
        $tokenStorage = new TokenStorage();
        $dispatcher = new EventDispatcher();
        $dispatcher->addSubscriber(new WorkflowGuardSubscriber($tokenStorage));

        $workflow = WorkflowDefinitionFactory::createAppointmentApprovalStateMachine($dispatcher);
        $appointment = (new Appointment())->setStatus('created');

        // Nurse cannot confirm or complete appointments
        $nurse = new InMemoryUser('nurse@medcore.pp.ua', 'hash', ['ROLE_NURSE']);
        $tokenStorage->setToken(new UsernamePasswordToken($nurse, 'main', ['ROLE_NURSE']));
        $this->assertFalse($workflow->can($appointment, 'confirm'));

        // Registrar can confirm an appointment, but cannot complete it
        $registrar = new InMemoryUser('registrar@medcore.pp.ua', 'hash', ['ROLE_REGISTRAR']);
        $tokenStorage->setToken(new UsernamePasswordToken($registrar, 'main', ['ROLE_REGISTRAR']));
        $this->assertTrue($workflow->can($appointment, 'confirm'));
        $workflow->apply($appointment, 'confirm');
        $this->assertSame('confirmed', $appointment->getStatus());
        $this->assertFalse($workflow->can($appointment, 'complete'));

        // Doctor can complete a confirmed appointment
        $doctor = new InMemoryUser('doctor@medcore.pp.ua', 'hash', ['ROLE_DOCTOR']);
        $tokenStorage->setToken(new UsernamePasswordToken($doctor, 'main', ['ROLE_DOCTOR']));
        $this->assertTrue($workflow->can($appointment, 'complete'));
        $workflow->apply($appointment, 'complete');
        $this->assertSame('completed', $appointment->getStatus());
    }
}
