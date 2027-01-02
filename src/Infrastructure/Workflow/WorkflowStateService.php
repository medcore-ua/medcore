<?php

/*
 *
 *                      _
 *   _ __ ___   ___  __| | ___ ___  _ __ ___       _   _  __ _
 *  | '_ ` _ \ / _ \/ _` |/ __/ _ \| '__/ _ \_____| | | |/ _` |
 *  | | | | | |  __/ (_| | (_| (_) | | |  __/_____| |_| | (_| |
 *  |_| |_| |_|\___|\__,_|\___\___/|_|  \___|      \__,_|\__,_|
 *
 * This program is free software: you can redistribute and/or modify
 * it under the terms of the CSSM Unlimited License v2.0.
 *
 * This license permits unlimited use, modification, and distribution
 * for any purpose while maintaining authorship attribution.
 *
 * The software is provided "as is" without warranty of any kind.
 *
 * @author MedCore Ukraine
 * @link https://medcore.pp.ua/
 *
 *
 */

namespace App\Infrastructure\Workflow;

use MedCore\Core\Domain\Appointment\Appointment;
use MedCore\Core\Domain\Patient\Patient;
use InvalidArgumentException;
use Symfony\Component\Workflow\Dumper\MermaidDumper;
use Symfony\Component\Workflow\Marking;
use Symfony\Component\Workflow\Transition;
use Symfony\Component\Workflow\WorkflowInterface;

class WorkflowStateService
{
    private WorkflowInterface $patientWorkflow;
    private WorkflowInterface $appointmentWorkflow;

    public function __construct(
        ?WorkflowInterface $patientTreatmentStateMachine = null,
        ?WorkflowInterface $appointmentApprovalStateMachine = null
    ) {
        $this->patientWorkflow = $patientTreatmentStateMachine
            ?? WorkflowDefinitionFactory::createPatientTreatmentStateMachine();
        $this->appointmentWorkflow = $appointmentApprovalStateMachine
            ?? WorkflowDefinitionFactory::createAppointmentApprovalStateMachine();
    }

    public function canTransitionPatient(Patient $patient, string $transition) : bool
    {
        return $this->patientWorkflow->can($patient, $transition);
    }

    public function transitionPatient(Patient $patient, string $transition) : Marking
    {
        return $this->patientWorkflow->apply($patient, $transition);
    }

    /**
     * @return string[]
     */
    public function getEnabledPatientTransitions(Patient $patient) : array
    {
        return array_map(
            static fn (Transition $transition) : string => $transition->getName(),
            $this->patientWorkflow->getEnabledTransitions($patient)
        );
    }

    public function canTransitionAppointment(Appointment $appointment, string $transition) : bool
    {
        return $this->appointmentWorkflow->can($appointment, $transition);
    }

    public function transitionAppointment(Appointment $appointment, string $transition) : Marking
    {
        return $this->appointmentWorkflow->apply($appointment, $transition);
    }

    /**
     * @return string[]
     */
    public function getEnabledAppointmentTransitions(Appointment $appointment) : array
    {
        return array_map(
            static fn (Transition $transition) : string => $transition->getName(),
            $this->appointmentWorkflow->getEnabledTransitions($appointment)
        );
    }

    public function dumpMermaid(string $workflowName) : string
    {
        $definition = match ($workflowName) {
            WorkflowDefinitionFactory::WORKFLOW_PATIENT_TREATMENT => $this->patientWorkflow->getDefinition(),
            WorkflowDefinitionFactory::WORKFLOW_APPOINTMENT_APPROVAL => $this->appointmentWorkflow->getDefinition(),
            default => throw new InvalidArgumentException(sprintf('Unknown workflow "%s".', $workflowName)),
        };

        $dumper = new MermaidDumper(MermaidDumper::TRANSITION_TYPE_STATEMACHINE);

        return $dumper->dump($definition);
    }
}
