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

use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Symfony\Component\Workflow\Event\GuardEvent;

class WorkflowGuardSubscriber implements EventSubscriberInterface
{
    public const PATIENT_TRANSITION_ROLES = [
        'activate' => ['ROLE_ADMIN', 'ROLE_MEDICAL_MANAGER', 'ROLE_DOCTOR', 'ROLE_REGISTRAR'],
        'discharge' => ['ROLE_ADMIN', 'ROLE_MEDICAL_MANAGER', 'ROLE_DOCTOR'],
        'readmit' => ['ROLE_ADMIN', 'ROLE_MEDICAL_MANAGER', 'ROLE_DOCTOR'],
        'archive' => ['ROLE_ADMIN', 'ROLE_MEDICAL_MANAGER'],
    ];

    public const APPOINTMENT_TRANSITION_ROLES = [
        'confirm' => ['ROLE_ADMIN', 'ROLE_MEDICAL_MANAGER', 'ROLE_DOCTOR', 'ROLE_REGISTRAR'],
        'complete' => ['ROLE_ADMIN', 'ROLE_MEDICAL_MANAGER', 'ROLE_DOCTOR'],
        'cancel' => ['ROLE_ADMIN', 'ROLE_MEDICAL_MANAGER', 'ROLE_DOCTOR', 'ROLE_REGISTRAR'],
    ];

    private ?TokenStorageInterface $tokenStorage;

    public function __construct(?TokenStorageInterface $tokenStorage = null)
    {
        $this->tokenStorage = $tokenStorage;
    }

    public static function getSubscribedEvents() : array
    {
        return [
            'workflow.patient_treatment.guard' => 'onPatientGuard',
            'workflow.appointment_approval.guard' => 'onAppointmentGuard',
        ];
    }

    public function onPatientGuard(GuardEvent $event) : void
    {
        $transitionName = $event->getTransition()->getName();
        $allowedRoles = self::PATIENT_TRANSITION_ROLES[$transitionName] ?? ['ROLE_ADMIN'];

        $this->enforceRoles($event, $transitionName, $allowedRoles);
    }

    public function onAppointmentGuard(GuardEvent $event) : void
    {
        $transitionName = $event->getTransition()->getName();
        $allowedRoles = self::APPOINTMENT_TRANSITION_ROLES[$transitionName] ?? ['ROLE_ADMIN'];

        $this->enforceRoles($event, $transitionName, $allowedRoles);
    }

    /**
     * @param string[] $allowedRoles
     */
    private function enforceRoles(GuardEvent $event, string $transitionName, array $allowedRoles) : void
    {
        $token = $this->tokenStorage?->getToken();
        $userRoles = null !== $token ? $token->getRoleNames() : [];

        foreach ($allowedRoles as $role) {
            if (in_array($role, $userRoles, true)) {
                return;
            }
        }

        $event->setBlocked(
            true,
            sprintf(
                'Transition "%s" requires one of roles: %s.',
                $transitionName,
                implode(', ', $allowedRoles)
            )
        );
    }
}
