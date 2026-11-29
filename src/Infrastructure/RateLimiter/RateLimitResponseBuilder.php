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

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\RateLimiter\RateLimit;

class RateLimitResponseBuilder
{
    public function attachHeaders(Response $response, RateLimit $rateLimit) : Response
    {
        $response->headers->set('X-RateLimit-Limit', (string)$rateLimit->getLimit());
        $response->headers->set('X-RateLimit-Remaining', (string)$rateLimit->getRemainingTokens());
        $response->headers->set('X-RateLimit-Reset', (string)$rateLimit->getRetryAfter()->getTimestamp());

        if (! $rateLimit->isAccepted()) {
            $response->headers->set('Retry-After', (string)$this->calculateRetryAfterSeconds($rateLimit));
        }

        return $response;
    }

    public function createExceededResponse(
        Request $request,
        RateLimit $rateLimit,
        ?string $tier = null
    ) : Response {
        $retryAfterSeconds = $this->calculateRetryAfterSeconds($rateLimit);

        if ($this->expectsJson($request)) {
            $response = new JsonResponse(
                [
                    'error' => 'Too Many Requests',
                    'message' => 'Rate limit exceeded. Please try again later.',
                    'tier' => $tier ?? 'default',
                    'limit' => $rateLimit->getLimit(),
                    'remaining' => $rateLimit->getRemainingTokens(),
                    'retry_after' => $retryAfterSeconds,
                ],
                Response::HTTP_TOO_MANY_REQUESTS
            );

            return $this->attachHeaders($response, $rateLimit);
        }

        $response = new Response(
            'Забагато спроб. Спробуйте пізніше.',
            Response::HTTP_TOO_MANY_REQUESTS,
            ['Content-Type' => 'text/plain; charset=UTF-8']
        );

        return $this->attachHeaders($response, $rateLimit);
    }

    public function calculateRetryAfterSeconds(RateLimit $rateLimit) : int
    {
        return max(1, $rateLimit->getRetryAfter()->getTimestamp() - time());
    }

    private function expectsJson(Request $request) : bool
    {
        $path = $request->getPathInfo();
        if ('/api' === $path || str_starts_with($path, '/api/')) {
            return true;
        }

        $accept = (string)$request->headers->get('Accept', '');

        return str_contains($accept, 'application/json') || $request->isXmlHttpRequest();
    }
}
