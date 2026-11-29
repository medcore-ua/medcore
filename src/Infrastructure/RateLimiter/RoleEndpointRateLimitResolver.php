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

namespace App\Infrastructure\RateLimiter;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\RateLimiter\LimiterInterface;
use Symfony\Component\RateLimiter\RateLimiterFactory;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Symfony\Component\Security\Core\User\UserInterface;

class RoleEndpointRateLimitResolver
{
    public const TIER_LOGIN = 'login_attempts';
    public const TIER_API_ANONYMOUS = 'api_anonymous';
    public const TIER_API_AUTHENTICATED = 'api_authenticated';
    public const TIER_API_CLINICAL = 'api_clinical';
    public const TIER_API_ADMIN = 'api_admin';

    private const CLINICAL_ROLES = [
        'ROLE_MEDICAL_MANAGER',
        'ROLE_DOCTOR',
        'ROLE_NURSE',
        'ROLE_REGISTRAR',
    ];

    private ?TokenStorageInterface $tokenStorage;
    private RateLimiterFactory $loginAttemptsLimiter;
    private RateLimiterFactory $apiAnonymousLimiter;
    private RateLimiterFactory $apiAuthenticatedLimiter;
    private RateLimiterFactory $apiClinicalLimiter;
    private RateLimiterFactory $apiAdminLimiter;

    public function __construct(
        ?TokenStorageInterface $tokenStorage = null,
        ?RateLimiterFactory $loginAttemptsLimiter = null,
        ?RateLimiterFactory $apiAnonymousLimiter = null,
        ?RateLimiterFactory $apiAuthenticatedLimiter = null,
        ?RateLimiterFactory $apiClinicalLimiter = null,
        ?RateLimiterFactory $apiAdminLimiter = null
    ) {
        $this->tokenStorage = $tokenStorage;
        $this->loginAttemptsLimiter = $loginAttemptsLimiter
            ?? RateLimitStrategyFactory::createFixedWindow(self::TIER_LOGIN, 5, '15 minutes');
        $this->apiAnonymousLimiter = $apiAnonymousLimiter
            ?? RateLimitStrategyFactory::createFixedWindow(self::TIER_API_ANONYMOUS, 30, '1 minute');
        $this->apiAuthenticatedLimiter = $apiAuthenticatedLimiter
            ?? RateLimitStrategyFactory::createSlidingWindow(self::TIER_API_AUTHENTICATED, 60, '1 minute');
        $this->apiClinicalLimiter = $apiClinicalLimiter
            ?? RateLimitStrategyFactory::createSlidingWindow(self::TIER_API_CLINICAL, 120, '1 minute');
        $this->apiAdminLimiter = $apiAdminLimiter
            ?? RateLimitStrategyFactory::createSlidingWindow(self::TIER_API_ADMIN, 300, '1 minute');
    }

    public function isLoginAttempt(Request $request) : bool
    {
        if (! $request->isMethod('POST')) {
            return false;
        }

        return '/login' === $request->getPathInfo()
            || 'login_post' === $request->attributes->get('_route');
    }

    public function isApiRequest(Request $request) : bool
    {
        $path = $request->getPathInfo();

        return '/api' === $path || str_starts_with($path, '/api/');
    }

    public function isRateLimitedRequest(Request $request) : bool
    {
        return $this->isLoginAttempt($request) || $this->isApiRequest($request);
    }

    public function resolveTier(Request $request) : ?string
    {
        if ($this->isLoginAttempt($request)) {
            return self::TIER_LOGIN;
        }

        if (! $this->isApiRequest($request)) {
            return null;
        }

        $token = $this->tokenStorage?->getToken();
        $user = $token?->getUser();

        if (! $user instanceof UserInterface) {
            return self::TIER_API_ANONYMOUS;
        }

        $roles = $token->getRoleNames();

        if (in_array('ROLE_ADMIN', $roles, true)) {
            return self::TIER_API_ADMIN;
        }

        foreach (self::CLINICAL_ROLES as $clinicalRole) {
            if (in_array($clinicalRole, $roles, true)) {
                return self::TIER_API_CLINICAL;
            }
        }

        return self::TIER_API_AUTHENTICATED;
    }

    public function resolveKey(Request $request) : string
    {
        $ip = $request->getClientIp() ?? '127.0.0.1';

        if ($this->isLoginAttempt($request)) {
            $email = $request->request->get('email');
            if (! is_string($email) || '' === trim($email)) {
                $email = $_POST['email'] ?? '';
            }
            $normalizedEmail = strtolower(trim((string)$email));

            return '' !== $normalizedEmail
                ? sprintf('login:%s:%s', $ip, $normalizedEmail)
                : sprintf('login:%s', $ip);
        }

        $endpoint = (string)($request->attributes->get('_route') ?: $request->getPathInfo());
        $user = $this->tokenStorage?->getToken()?->getUser();
        $subject = $user instanceof UserInterface ? $user->getUserIdentifier() : $ip;

        return sprintf('api:%s:%s', $endpoint, $subject);
    }

    public function resolveLimiter(Request $request) : ?LimiterInterface
    {
        $tier = $this->resolveTier($request);
        if (null === $tier) {
            return null;
        }

        $factory = match ($tier) {
            self::TIER_LOGIN => $this->loginAttemptsLimiter,
            self::TIER_API_ADMIN => $this->apiAdminLimiter,
            self::TIER_API_CLINICAL => $this->apiClinicalLimiter,
            self::TIER_API_AUTHENTICATED => $this->apiAuthenticatedLimiter,
            default => $this->apiAnonymousLimiter,
        };

        return $factory->create($this->resolveKey($request));
    }
}
