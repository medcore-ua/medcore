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

namespace MedCore\Core\Domain\Dashboard;

use MedCore\Core\Security\AccessChecker;
use MedCore\Core\Security\Policy;
use MedCore\Core\Domain\User\User;

class DashboardPolicy implements Policy
{
    public const VIEW = 'DASHBOARD_VIEW';
    public const EXPORT = 'DASHBOARD_EXPORT';

    private AccessChecker $access;

    public function __construct(AccessChecker $access)
    {
        $this->access = $access;
    }

    public function supports(string $attribute) : bool
    {
        return in_array($attribute, [self::VIEW, self::EXPORT], true);
    }

    public function allows(string $attribute, mixed $subject, User $user) : bool
    {
        return match ($attribute) {
            self::VIEW => $this->access->isGranted('ROLE_DASHBOARD_VIEW'),
            self::EXPORT => $this->access->isGranted('ROLE_DASHBOARD_EXPORT'),
            default => false,
        };
    }
}
