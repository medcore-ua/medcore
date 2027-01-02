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

namespace MedCore\Core\Domain\Department;

use MedCore\Core\Security\AccessChecker;
use MedCore\Core\Security\Policy;
use MedCore\Core\Domain\User\User;

class DepartmentPolicy implements Policy
{
    public const VIEW = 'DEPARTMENT_VIEW';
    public const CREATE = 'DEPARTMENT_CREATE';
    public const EDIT = 'DEPARTMENT_EDIT';
    public const DELETE = 'DEPARTMENT_DELETE';
    public const MANAGE = 'DEPARTMENT_MANAGE';

    private AccessChecker $access;

    public function __construct(AccessChecker $access)
    {
        $this->access = $access;
    }

    public function supports(string $attribute) : bool
    {
        return in_array($attribute, [self::VIEW, self::CREATE, self::EDIT, self::DELETE, self::MANAGE], true);
    }

    public function allows(string $attribute, mixed $subject, User $user) : bool
    {
        return match ($attribute) {
            self::VIEW => $this->access->isGranted('ROLE_DEPARTMENT_VIEW'),
            self::CREATE => $this->access->isGranted('ROLE_DEPARTMENT_CREATE'),
            self::EDIT => $this->access->isGranted('ROLE_DEPARTMENT_EDIT'),
            self::DELETE => $this->access->isGranted('ROLE_DEPARTMENT_DELETE'),
            self::MANAGE => $this->access->isGranted('ROLE_DEPARTMENT_MANAGE'),
            default => false,
        };
    }
}
