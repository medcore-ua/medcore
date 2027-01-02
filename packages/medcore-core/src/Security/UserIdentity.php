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

// Symfony's security layer requires users to implement UserInterface. The core does not
// depend on it: the interface is extended only when the host application ships it.
if (interface_exists(\Symfony\Component\Security\Core\User\UserInterface::class)) {
    interface UserIdentity extends \Symfony\Component\Security\Core\User\UserInterface
    {
    }
} else {
    interface UserIdentity // phpcs:ignore
    {
        /** @return string[] */
        public function getRoles() : array;

        public function getUserIdentifier() : string;

        public function eraseCredentials() : void;
    }
}
