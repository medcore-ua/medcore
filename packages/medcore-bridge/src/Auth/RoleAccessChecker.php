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

use MedCore\Core\Domain\User\User;
use MedCore\Core\Security\AccessChecker;
use MedCore\Core\Security\RoleHierarchy;

/**
 * Role check bound to one user, so Gate::forUser() evaluates that user and not the logged-in one.
 */
final class RoleAccessChecker implements AccessChecker
{
    public function __construct(private readonly User $user)
    {
    }

    public function isGranted(string $role) : bool
    {
        return in_array($role, RoleHierarchy::reachable($this->user->getRoles()), true);
    }
}
