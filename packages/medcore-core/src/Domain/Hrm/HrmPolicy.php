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

namespace MedCore\Core\Domain\Hrm;

use MedCore\Core\Security\AccessChecker;
use MedCore\Core\Security\Policy;
use MedCore\Core\Domain\User\User;

class HrmPolicy implements Policy
{
    public const VIEW = 'HRM_VIEW';
    public const EDIT = 'HRM_EDIT';
    public const MANAGE = 'HRM_MANAGE';

    private AccessChecker $access;

    public function __construct(AccessChecker $access)
    {
        $this->access = $access;
    }

    public function supports(string $attribute) : bool
    {
        return in_array($attribute, [self::VIEW, self::EDIT, self::MANAGE], true);
    }

    public function allows(string $attribute, mixed $subject, User $user) : bool
    {
        return match ($attribute) {
            self::VIEW => $this->access->isGranted('ROLE_HRM_VIEW'),
            self::EDIT => $this->access->isGranted('ROLE_HRM_EDIT'),
            self::MANAGE => $this->access->isGranted('ROLE_HRM_MANAGE'),
            default => false,
        };
    }
}
