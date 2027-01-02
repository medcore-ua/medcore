<?php

/*
 *
 *                      _
 *   _ __ ___   ___  __| | ___ ___  _ __ ___       _   _  __ _
 *  | '_ ` _ \ / _ \/ _` |/ __/ _ \| '__/ _ \_____| | | |/ _` |
 *  | | | | |  __/ (_| | (_| (_) | | |  __/_____| |_| | (_| |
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

namespace MedCore\Bundle\Security;

use MedCore\Core\Domain\User\User;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;

final class SymfonyUser implements UserInterface, PasswordAuthenticatedUserInterface
{
    public function __construct(private readonly User $user)
    {
    }

    public function getDomainUser() : User
    {
        return $this->user;
    }

    public function getRoles() : array
    {
        return $this->user->getRoles();
    }

    public function getUserIdentifier() : string
    {
        return $this->user->getUserIdentifier();
    }

    public function getPassword() : ?string
    {
        return $this->user->getPasswordHash();
    }

    public function eraseCredentials() : void
    {
        $this->user->eraseCredentials();
    }

    public function getFirstName() : ?string
    {
        return $this->user->getFirstName();
    }

    public function getLastName() : ?string
    {
        return $this->user->getLastName();
    }

    public function getEmail() : ?string
    {
        return $this->user->getEmail();
    }

    public function getUsername() : ?string
    {
        return $this->user->getUsername();
    }
}
