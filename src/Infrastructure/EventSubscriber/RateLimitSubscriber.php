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

namespace App\Infrastructure\EventSubscriber;

use App\Infrastructure\RateLimiter\RateLimitResponseBuilder;
use App\Infrastructure\RateLimiter\RoleEndpointRateLimitResolver;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\Event\ResponseEvent;
use Symfony\Component\HttpKernel\KernelEvents;
use Symfony\Component\RateLimiter\RateLimit;

class RateLimitSubscriber implements EventSubscriberInterface
{
    public const RATE_LIMIT_ATTRIBUTE = '_rate_limit';
    public const RATE_LIMIT_TIER_ATTRIBUTE = '_rate_limit_tier';

    private RoleEndpointRateLimitResolver $resolver;
    private RateLimitResponseBuilder $responseBuilder;

    public function __construct(
        RoleEndpointRateLimitResolver $resolver,
        RateLimitResponseBuilder $responseBuilder
    ) {
        $this->resolver = $resolver;
        $this->responseBuilder = $responseBuilder;
    }

    public static function getSubscribedEvents() : array
    {
        return [
            KernelEvents::REQUEST => [['onKernelRequest', 5]],
            KernelEvents::RESPONSE => [['onKernelResponse', 0]],
        ];
    }

    public function onKernelRequest(RequestEvent $event) : void
    {
        if (! $event->isMainRequest()) {
            return;
        }

        $request = $event->getRequest();
        $limiter = $this->resolver->resolveLimiter($request);
        if (null === $limiter) {
            return;
        }

        $tier = $this->resolver->resolveTier($request);
        $rateLimit = $limiter->consume(1);

        $request->attributes->set(self::RATE_LIMIT_ATTRIBUTE, $rateLimit);
        $request->attributes->set(self::RATE_LIMIT_TIER_ATTRIBUTE, $tier);

        if (! $rateLimit->isAccepted()) {
            $event->setResponse($this->responseBuilder->createExceededResponse($request, $rateLimit, $tier));
        }
    }

    public function onKernelResponse(ResponseEvent $event) : void
    {
        if (! $event->isMainRequest()) {
            return;
        }

        $rateLimit = $event->getRequest()->attributes->get(self::RATE_LIMIT_ATTRIBUTE);
        if ($rateLimit instanceof RateLimit) {
            $this->responseBuilder->attachHeaders($event->getResponse(), $rateLimit);
        }
    }
}
