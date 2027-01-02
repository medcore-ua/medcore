<?php

namespace App\Tests\Infrastructure\Workflow;

use MedCore\Core\Domain\Appointment\Appointment;
use MedCore\Core\Domain\Patient\Patient;
use App\Infrastructure\Workflow\WorkflowDefinitionFactory;
use App\Infrastructure\Workflow\WorkflowStateService;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class WorkflowStateServiceTest extends TestCase
{
    public function testManagesPatientTreatmentLifecycle() : void
    {
        $service = new WorkflowStateService();
        $patient = (new Patient())->setStatus('new');

        $this->assertSame(['activate', 'archive'], $service->getEnabledPatientTransitions($patient));
        $this->assertTrue($service->canTransitionPatient($patient, 'activate'));
        $this->assertFalse($service->canTransitionPatient($patient, 'discharge'));

        $service->transitionPatient($patient, 'activate');
        $this->assertSame('active', $patient->getStatus());
        $this->assertSame(['discharge'], $service->getEnabledPatientTransitions($patient));

        $service->transitionPatient($patient, 'discharge');
        $this->assertSame('discharged', $patient->getStatus());
        $this->assertSame(['readmit', 'archive'], $service->getEnabledPatientTransitions($patient));

        $service->transitionPatient($patient, 'readmit');
        $this->assertSame('active', $patient->getStatus());

        $service->transitionPatient($patient, 'discharge');
        $service->transitionPatient($patient, 'archive');
        $this->assertSame('archived', $patient->getStatus());
        $this->assertSame([], $service->getEnabledPatientTransitions($patient));
    }

    public function testManagesAppointmentApprovalLifecycle() : void
    {
        $service = new WorkflowStateService();
        $appointment = (new Appointment())->setStatus('created');

        $this->assertSame(['confirm', 'cancel'], $service->getEnabledAppointmentTransitions($appointment));
        $this->assertTrue($service->canTransitionAppointment($appointment, 'confirm'));
        $this->assertFalse($service->canTransitionAppointment($appointment, 'complete'));

        $service->transitionAppointment($appointment, 'confirm');
        $this->assertSame('confirmed', $appointment->getStatus());
        $this->assertSame(['complete', 'cancel'], $service->getEnabledAppointmentTransitions($appointment));

        $service->transitionAppointment($appointment, 'complete');
        $this->assertSame('completed', $appointment->getStatus());
        $this->assertSame([], $service->getEnabledAppointmentTransitions($appointment));
    }

    public function testDumpsMermaidDiagramAndRejectsUnknownWorkflow() : void
    {
        $service = new WorkflowStateService();

        $patientMermaid = $service->dumpMermaid(WorkflowDefinitionFactory::WORKFLOW_PATIENT_TREATMENT);
        $this->assertStringContainsString('activate', $patientMermaid);
        $this->assertStringContainsString('discharged', $patientMermaid);

        $appointmentMermaid = $service->dumpMermaid(WorkflowDefinitionFactory::WORKFLOW_APPOINTMENT_APPROVAL);
        $this->assertStringContainsString('confirm', $appointmentMermaid);
        $this->assertStringContainsString('completed', $appointmentMermaid);

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Unknown workflow "invalid_workflow".');

        $service->dumpMermaid('invalid_workflow');
    }
}
