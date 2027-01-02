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

use Doctrine\ORM\EntityManagerInterface;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Auth\UserProvider;
use Illuminate\Contracts\Container\Container;
use MedCore\Core\Domain\User\User;

final class DoctrineUserProvider implements UserProvider
{
    public function __construct(private readonly Container $container)
    {
    }

    public function retrieveById($identifier)
    {
        return $this->find(['id' => $identifier]);
    }

    public function retrieveByToken($identifier, #[\SensitiveParameter] $token)
    {
        return null;
    }

    public function updateRememberToken(Authenticatable $user, #[\SensitiveParameter] $token)
    {
    }

    public function retrieveByCredentials(#[\SensitiveParameter] array $credentials)
    {
        $criteria = array_intersect_key($credentials, ['email' => true, 'username' => true]);

        return $criteria ? $this->find($criteria) : null;
    }

    public function validateCredentials(Authenticatable $user, #[\SensitiveParameter] array $credentials)
    {
        // The bridge has no second-factor step yet. Refuse accounts that require one
        // rather than let a password alone sign them in.
        if (! $user instanceof AuthenticatableUser || $user->user->isMfaEnabled()) {
            return false;
        }

        $hash = $user->getAuthPassword();

        return '' !== $hash && password_verify((string) ($credentials['password'] ?? ''), $hash);
    }

    public function rehashPasswordIfRequired(Authenticatable $user, #[\SensitiveParameter] array $credentials, bool $force = false)
    {
    }

    private function find(array $criteria) : ?AuthenticatableUser
    {
        $user = $this->container->make(EntityManagerInterface::class)->getRepository(User::class)->findOneBy($criteria);

        return $user ? new AuthenticatableUser($user) : null;
    }
}
