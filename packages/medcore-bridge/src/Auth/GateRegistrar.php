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

namespace MedCore\Bridge\Laravel\Auth;

use Illuminate\Contracts\Auth\Access\Gate;
use Illuminate\Contracts\Container\Container;
use MedCore\Core\Domain\Admin\BackupPolicy;
use MedCore\Core\Domain\Appointment\AppointmentPolicy;
use MedCore\Core\Domain\Billing\BillingPolicy;
use MedCore\Core\Domain\ClinicalReference\ClinicalReferencePolicy;
use MedCore\Core\Domain\Dashboard\DashboardPolicy;
use MedCore\Core\Domain\Department\DepartmentPolicy;
use MedCore\Core\Domain\Hrm\HrmPolicy;
use MedCore\Core\Domain\Insurance\InsurancePolicy;
use MedCore\Core\Domain\Insurance\PatientInsurancePolicy;
use MedCore\Core\Domain\Inventory\InventoryPolicy;
use MedCore\Core\Domain\Kpi\KpiPolicy;
use MedCore\Core\Domain\LabOrder\LabOrderPolicy;
use MedCore\Core\Domain\MedicalRecord\MedicalRecordPolicy;
use MedCore\Core\Domain\News\NewsPolicy;
use MedCore\Core\Domain\Notification\NotificationPolicy;
use MedCore\Core\Domain\Patient\PatientPolicy;
use MedCore\Core\Domain\Prescription\PrescriptionPolicy;
use MedCore\Core\Domain\Room\RoomPolicy;
use MedCore\Core\Domain\Schedule\SchedulePolicy;
use MedCore\Core\Domain\User\User;
use MedCore\Core\Security\RoleHierarchy;
use ReflectionClass;

/**
 * Registers core policies and roles as Laravel Gate abilities.
 *
 * Pass an array subject wrapped: Gate::allows('PATIENT_VIEW', [$patient]).
 */
final class GateRegistrar
{
    private const POLICIES = [
        BackupPolicy::class,
        AppointmentPolicy::class,
        BillingPolicy::class,
        ClinicalReferencePolicy::class,
        DashboardPolicy::class,
        DepartmentPolicy::class,
        HrmPolicy::class,
        InsurancePolicy::class,
        PatientInsurancePolicy::class,
        InventoryPolicy::class,
        KpiPolicy::class,
        LabOrderPolicy::class,
        MedicalRecordPolicy::class,
        NewsPolicy::class,
        NotificationPolicy::class,
        PatientPolicy::class,
        PrescriptionPolicy::class,
        RoomPolicy::class,
        SchedulePolicy::class,
    ];

    public function __construct(private readonly Container $container)
    {
    }

    public function register(Gate $gate) : void
    {
        $abilities = [];
        foreach (self::POLICIES as $policy) {
            foreach ((new ReflectionClass($policy))->getReflectionConstants() as $constant) {
                if ($constant->isPublic() && is_string($constant->getValue())) {
                    $abilities[$constant->getValue()][] = $policy;
                }
            }
        }

        foreach ($abilities as $ability => $policies) {
            $gate->define($ability, function (mixed $user, mixed $subject = null) use ($ability, $policies) : bool {
                $domainUser = self::domainUser($user);
                if (null === $domainUser) {
                    return false;
                }

                foreach ($policies as $class) {
                    $policy = $this->container->make($class, ['access' => new RoleAccessChecker($domainUser)]);
                    if ($policy->allows($ability, $subject, $domainUser)) {
                        return true;
                    }
                }

                return false;
            });
        }

        $roles = array_unique(array_merge(array_keys(RoleHierarchy::MAP), ...array_values(RoleHierarchy::MAP)));
        foreach ($roles as $role) {
            $gate->define($role, static function (mixed $user) use ($role) : bool {
                $domainUser = self::domainUser($user);

                return null !== $domainUser && (new RoleAccessChecker($domainUser))->isGranted($role);
            });
        }
    }

    private static function domainUser(mixed $user) : ?User
    {
        return match (true) {
            $user instanceof AuthenticatableUser => $user->user,
            $user instanceof User => $user,
            default => null,
        };
    }
}
