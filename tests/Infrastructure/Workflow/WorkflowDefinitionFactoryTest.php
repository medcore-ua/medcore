<?php

namespace App\Tests\Infrastructure\Workflow;

use App\Infrastructure\Workflow\WorkflowDefinitionFactory;
use PHPUnit\Framework\TestCase;

class WorkflowDefinitionFactoryTest extends TestCase
{
    public function testBuildsPatientTreatmentDefinitionAndStateMachine() : void
    {
        $definition = WorkflowDefinitionFactory::createPatientTreatmentDefinition();
        $this->assertSame(
            WorkflowDefinitionFactory::PATIENT_PLACES,
            array_values($definition->getPlaces())
        );
        $this->assertSame(['new'], $definition->getInitialPlaces());

        $stateMachine = WorkflowDefinitionFactory::createPatientTreatmentStateMachine();
        $this->assertSame(
            WorkflowDefinitionFactory::WORKFLOW_PATIENT_TREATMENT,
            $stateMachine->getName()
        );
    }

    public function testBuildsAppointmentApprovalDefinitionAndStateMachine() : void
    {
        $definition = WorkflowDefinitionFactory::createAppointmentApprovalDefinition();
        $this->assertSame(
            WorkflowDefinitionFactory::APPOINTMENT_PLACES,
            array_values($definition->getPlaces())
        );
        $this->assertSame(['created'], $definition->getInitialPlaces());

        $stateMachine = WorkflowDefinitionFactory::createAppointmentApprovalStateMachine();
        $this->assertSame(
            WorkflowDefinitionFactory::WORKFLOW_APPOINTMENT_APPROVAL,
            $stateMachine->getName()
        );
    }
}
