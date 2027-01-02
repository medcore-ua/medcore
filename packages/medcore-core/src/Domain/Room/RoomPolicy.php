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

namespace MedCore\Core\Domain\Room;

use MedCore\Core\Security\AccessChecker;
use MedCore\Core\Security\Policy;
use MedCore\Core\Domain\User\User;

class RoomPolicy implements Policy
{
    public const MANAGE = 'ROOM_MANAGE';

    private AccessChecker $access;

    public function __construct(AccessChecker $access)
    {
        $this->access = $access;
    }

    public function supports(string $attribute) : bool
    {
        return self::MANAGE === $attribute;
    }

    public function allows(string $attribute, mixed $subject, User $user) : bool
    {
        // Only administrators and medical managers can manage rooms
        if ($this->access->isGranted('ROLE_ROOM_MANAGE')) {
            return true;
        }

        return false;
    }
}
