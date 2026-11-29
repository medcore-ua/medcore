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

use Symfony\Component\Workflow\Definition;
use Symfony\Component\Workflow\MarkingStore\MethodMarkingStore;
use Symfony\Component\Workflow\StateMachine;
use Symfony\Component\Workflow\Transition;
use Symfony\Contracts\EventDispatcher\EventDispatcherInterface;

class WorkflowDefinitionFactory
{
    public const WORKFLOW_PATIENT_TREATMENT = 'patient_treatment';
    public const WORKFLOW_APPOINTMENT_APPROVAL = 'appointment_approval';

    public const PATIENT_PLACES = ['new', 'active', 'discharged', 'archived'];
    public const APPOINTMENT_PLACES = ['created', 'confirmed', 'completed', 'cancelled'];

    public static function createPatientTreatmentDefinition() : Definition
    {
        return new Definition(
            self::PATIENT_PLACES,
            [
                new Transition('activate', 'new', 'active'),
                new Transition('discharge', 'active', 'discharged'),
                new Transition('readmit', 'discharged', 'active'),
                new Transition('archive', 'new', 'archived'),
                new Transition('archive', 'discharged', 'archived'),
            ],
            'new'
        );
    }

    public static function createAppointmentApprovalDefinition() : Definition
    {
        return new Definition(
            self::APPOINTMENT_PLACES,
            [
                new Transition('confirm', 'created', 'confirmed'),
                new Transition('complete', 'confirmed', 'completed'),
                new Transition('cancel', 'created', 'cancelled'),
                new Transition('cancel', 'confirmed', 'cancelled'),
            ],
            'created'
        );
    }

    public static function createPatientTreatmentStateMachine(
        ?EventDispatcherInterface $dispatcher = null
    ) : StateMachine {
        return new StateMachine(
            self::createPatientTreatmentDefinition(),
            new MethodMarkingStore(true, 'status'),
            $dispatcher,
            self::WORKFLOW_PATIENT_TREATMENT
        );
    }

    public static function createAppointmentApprovalStateMachine(
        ?EventDispatcherInterface $dispatcher = null
    ) : StateMachine {
        return new StateMachine(
            self::createAppointmentApprovalDefinition(),
            new MethodMarkingStore(true, 'status'),
            $dispatcher,
            self::WORKFLOW_APPOINTMENT_APPROVAL
        );
    }
}
