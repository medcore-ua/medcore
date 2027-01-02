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

namespace MedCore\Core\Security;

final class RoleHierarchy
{
    public const MAP = [
        'ROLE_ADMIN' => [
            'ROLE_ADMIN_MANAGE',
            'ROLE_APPOINTMENT_VIEW_ANY',
            'ROLE_APPOINTMENT_EDIT_ANY',
            'ROLE_APPOINTMENT_CANCEL_ANY',
            'ROLE_APPOINTMENT_CREATE',
            'ROLE_BILLING_VIEW',
            'ROLE_BILLING_MANAGE',
            'ROLE_CLINICAL_REFERENCE_MANAGE',
            'ROLE_DASHBOARD_VIEW',
            'ROLE_DASHBOARD_EXPORT',
            'ROLE_DEPARTMENT_VIEW',
            'ROLE_DEPARTMENT_CREATE',
            'ROLE_DEPARTMENT_EDIT',
            'ROLE_DEPARTMENT_DELETE',
            'ROLE_DEPARTMENT_MANAGE',
            'ROLE_HRM_VIEW',
            'ROLE_HRM_EDIT',
            'ROLE_HRM_MANAGE',
            'ROLE_INSURANCE_VIEW',
            'ROLE_INSURANCE_MANAGE',
            'ROLE_INVENTORY_MANAGE',
            'ROLE_KPI_VIEW',
            'ROLE_KPI_MANAGE',
            'ROLE_LAB_ORDER_VIEW_ANY',
            'ROLE_LAB_ORDER_EDIT_ANY',
            'ROLE_LAB_ORDER_CREATE',
            'ROLE_MEDICAL_RECORD_VIEW_ANY',
            'ROLE_MEDICAL_RECORD_EDIT_ANY',
            'ROLE_MEDICAL_RECORD_CREATE',
            'ROLE_NEWS_VIEW',
            'ROLE_NEWS_MANAGE',
            'ROLE_NOTIFICATION_VIEW',
            'ROLE_PATIENT_VIEW_ANY',
            'ROLE_PATIENT_EDIT_ANY',
            'ROLE_PATIENT_CREATE',
            'ROLE_PRESCRIPTION_VIEW_ANY',
            'ROLE_PRESCRIPTION_EDIT_ANY',
            'ROLE_PRESCRIPTION_CREATE_ANY',
            'ROLE_ROOM_MANAGE',
            'ROLE_SCHEDULE_VIEW',
            'ROLE_SCHEDULE_UPDATE',
            'ROLE_SCHEDULE_MANAGE_ANY',
        ],
        'ROLE_MEDICAL_MANAGER' => [
            'ROLE_APPOINTMENT_VIEW_ANY',
            'ROLE_APPOINTMENT_EDIT_ANY',
            'ROLE_APPOINTMENT_CANCEL_ANY',
            'ROLE_APPOINTMENT_CREATE',
            'ROLE_CLINICAL_REFERENCE_MANAGE',
            'ROLE_DASHBOARD_VIEW',
            'ROLE_DASHBOARD_EXPORT',
            'ROLE_DEPARTMENT_VIEW',
            'ROLE_HRM_VIEW',
            'ROLE_INSURANCE_VIEW',
            'ROLE_KPI_VIEW',
            'ROLE_LAB_ORDER_VIEW_ANY',
            'ROLE_MEDICAL_RECORD_VIEW_ANY',
            'ROLE_MEDICAL_RECORD_EDIT_ANY',
            'ROLE_NOTIFICATION_VIEW',
            'ROLE_PATIENT_VIEW_ANY',
            'ROLE_PRESCRIPTION_VIEW_ANY',
            'ROLE_PRESCRIPTION_EDIT_ANY',
            'ROLE_PRESCRIPTION_CREATE_ANY',
            'ROLE_ROOM_MANAGE',
            'ROLE_SCHEDULE_VIEW',
            'ROLE_SCHEDULE_UPDATE',
            'ROLE_SCHEDULE_MANAGE_ANY',
        ],
        'ROLE_REGISTRAR' => [
            'ROLE_APPOINTMENT_VIEW_ANY',
            'ROLE_APPOINTMENT_EDIT_ANY',
            'ROLE_APPOINTMENT_CANCEL_ANY',
            'ROLE_APPOINTMENT_CREATE',
            'ROLE_BILLING_VIEW',
            'ROLE_BILLING_MANAGE',
            'ROLE_DASHBOARD_VIEW',
            'ROLE_DEPARTMENT_VIEW',
            'ROLE_INSURANCE_VIEW',
            'ROLE_KPI_VIEW',
            'ROLE_NEWS_VIEW',
            'ROLE_NOTIFICATION_VIEW',
            'ROLE_PATIENT_VIEW_ANY',
            'ROLE_PATIENT_EDIT_ANY',
            'ROLE_PATIENT_CREATE',
            'ROLE_SCHEDULE_VIEW',
            'ROLE_SCHEDULE_UPDATE',
            'ROLE_SCHEDULE_MANAGE_ANY',
        ],
        'ROLE_DOCTOR' => [
            'ROLE_APPOINTMENT_VIEW_OWN',
            'ROLE_APPOINTMENT_EDIT_OWN',
            'ROLE_APPOINTMENT_CANCEL_OWN',
            'ROLE_APPOINTMENT_CREATE',
            'ROLE_DEPARTMENT_VIEW',
            'ROLE_DASHBOARD_VIEW',
            'ROLE_LAB_ORDER_VIEW_OWN',
            'ROLE_LAB_ORDER_EDIT_OWN',
            'ROLE_LAB_ORDER_CREATE',
            'ROLE_MEDICAL_RECORD_VIEW_OWN',
            'ROLE_MEDICAL_RECORD_EDIT_OWN',
            'ROLE_MEDICAL_RECORD_CREATE',
            'ROLE_NEWS_VIEW',
            'ROLE_NOTIFICATION_VIEW',
            'ROLE_PATIENT_VIEW_OWN',
            'ROLE_PATIENT_EDIT_OWN',
            'ROLE_PRESCRIPTION_VIEW_OWN',
            'ROLE_PRESCRIPTION_EDIT_OWN',
            'ROLE_PRESCRIPTION_CREATE_OWN',
            'ROLE_SCHEDULE_VIEW',
            'ROLE_SCHEDULE_MANAGE_OWN',
        ],
        'ROLE_NURSE' => [
            'ROLE_APPOINTMENT_VIEW_OWN',
            'ROLE_DEPARTMENT_VIEW',
            'ROLE_DASHBOARD_VIEW',
            'ROLE_LAB_ORDER_VIEW_OWN',
            'ROLE_MEDICAL_RECORD_VIEW_OWN',
            'ROLE_NEWS_VIEW',
            'ROLE_NOTIFICATION_VIEW',
            'ROLE_PATIENT_VIEW_OWN',
            'ROLE_PRESCRIPTION_VIEW_OWN',
            'ROLE_SCHEDULE_VIEW',
        ],
        'ROLE_BILLING' => [
            'ROLE_APPOINTMENT_VIEW_ANY',
            'ROLE_BILLING_VIEW',
            'ROLE_BILLING_MANAGE',
            'ROLE_DASHBOARD_VIEW',
            'ROLE_DASHBOARD_EXPORT',
            'ROLE_KPI_VIEW',
            'ROLE_NOTIFICATION_VIEW',
        ],
        'ROLE_LAB_TECHNICIAN' => [
            'ROLE_DASHBOARD_VIEW',
            'ROLE_KPI_VIEW',
            'ROLE_LAB_ORDER_VIEW_ANY',
            'ROLE_LAB_ORDER_EDIT_ANY',
            'ROLE_LAB_ORDER_CREATE',
            'ROLE_NOTIFICATION_VIEW',
        ],
        'ROLE_INVENTORY_MANAGER' => [
            'ROLE_DASHBOARD_VIEW',
            'ROLE_INVENTORY_MANAGE',
            'ROLE_KPI_VIEW',
            'ROLE_NOTIFICATION_VIEW',
        ],
        'ROLE_HR_MANAGER' => [
            'ROLE_DASHBOARD_VIEW',
            'ROLE_DEPARTMENT_VIEW',
            'ROLE_HRM_VIEW',
            'ROLE_HRM_EDIT',
            'ROLE_HRM_MANAGE',
            'ROLE_KPI_VIEW',
            'ROLE_NEWS_MANAGE',
            'ROLE_NEWS_VIEW',
            'ROLE_NOTIFICATION_VIEW',
        ],
    ];

    /**
     * @param  string[] $roles
     * @return string[] the given roles plus everything they inherit
     */
    public static function reachable(array $roles) : array
    {
        $seen = [];
        while ($roles) {
            $role = array_pop($roles);
            if (isset($seen[$role])) {
                continue;
            }
            $seen[$role] = true;
            array_push($roles, ...self::MAP[$role] ?? []);
        }

        return array_keys($seen);
    }
}
