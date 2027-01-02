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
use MedCore\Core\Domain\User\UserRepository;
use Symfony\Component\Security\Core\Exception\UnsupportedUserException;
use Symfony\Component\Security\Core\Exception\UserNotFoundException;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Core\User\UserProviderInterface;

final class DomainUserProvider implements UserProviderInterface
{
    public function __construct(private readonly UserRepository $users)
    {
    }

    public function loadUserByIdentifier(string $identifier) : UserInterface
    {
        if (! ctype_digit($identifier)) {
            throw new UserNotFoundException();
        }

        $user = $this->users->find((int)$identifier);
        if (! $user instanceof User) {
            throw new UserNotFoundException();
        }

        return new SymfonyUser($user);
    }

    public function refreshUser(UserInterface $user) : UserInterface
    {
        if (! $user instanceof SymfonyUser) {
            throw new UnsupportedUserException(sprintf('Expected an instance of "%s".', SymfonyUser::class));
        }

        return $this->loadUserByIdentifier((string)$user->getDomainUser()->getId());
    }

    public function supportsClass(string $class) : bool
    {
        return SymfonyUser::class === $class || is_subclass_of($class, SymfonyUser::class);
    }
}
