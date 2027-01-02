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
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Controller\ValueResolverInterface;
use Symfony\Component\HttpKernel\ControllerMetadata\ArgumentMetadata;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;
use Symfony\Component\Security\Http\Attribute\CurrentUser;

final class DomainUserValueResolver implements ValueResolverInterface
{
    public function __construct(private readonly TokenStorageInterface $tokens)
    {
    }

    public function resolve(Request $request, ArgumentMetadata $argument) : iterable
    {
        if ([] === $argument->getAttributesOfType(CurrentUser::class, ArgumentMetadata::IS_INSTANCEOF)) {
            return [];
        }

        if (User::class !== $argument->getType()) {
            return [];
        }

        $current = $this->tokens->getToken()?->getUser();
        if (null === $current) {
            if ($argument->hasDefaultValue()) {
                return [$argument->getDefaultValue()];
            }
            if ($argument->isNullable()) {
                return [null];
            }

            throw new AccessDeniedException(sprintf(
                'There is no logged-in user to pass to $%s.',
                $argument->getName()
            ));
        }

        if ($current instanceof SymfonyUser) {
            return [$current->getDomainUser()];
        }

        if ($current instanceof User) {
            return [$current];
        }

        throw new AccessDeniedException(sprintf(
            'The logged-in user is an instance of "%s" but a user of type "%s" is expected.',
            $current::class,
            User::class
        ));
    }
}
