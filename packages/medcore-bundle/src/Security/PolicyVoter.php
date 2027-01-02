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

namespace MedCore\Bundle\Security;

use MedCore\Core\Domain\User\User;
use MedCore\Core\Security\Policy;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

/**
 * Exposes every core policy to Symfony's authorization layer.
 */
final class PolicyVoter extends Voter
{
    /** @param iterable<Policy> $policies */
    public function __construct(private readonly iterable $policies)
    {
    }

    protected function supports(string $attribute, mixed $subject) : bool
    {
        foreach ($this->policies as $policy) {
            if ($policy->supports($attribute)) {
                return true;
            }
        }

        return false;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token) : bool
    {
        $user = $token->getUser();
        if ($user instanceof SymfonyUser) {
            $user = $user->getDomainUser();
        }
        if (! $user instanceof User) {
            return false;
        }

        foreach ($this->policies as $policy) {
            if ($policy->supports($attribute) && $policy->allows($attribute, $subject, $user)) {
                return true;
            }
        }

        return false;
    }
}
