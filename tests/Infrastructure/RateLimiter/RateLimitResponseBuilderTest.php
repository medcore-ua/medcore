<?php

namespace App\Tests\Infrastructure\RateLimiter;

use App\Infrastructure\RateLimiter\RateLimitResponseBuilder;
use DateTimeImmutable;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\RateLimiter\RateLimit;

class RateLimitResponseBuilderTest extends TestCase
{
    public function testAttachesStandardHeadersOnAcceptedRateLimit() : void
    {
        $retryAfter = new DateTimeImmutable('+60 seconds');
        $rateLimit = new RateLimit(59, $retryAfter, true, 60);

        $builder = new RateLimitResponseBuilder();
        $response = $builder->attachHeaders(new Response('ok'), $rateLimit);

        $this->assertSame('60', $response->headers->get('X-RateLimit-Limit'));
        $this->assertSame('59', $response->headers->get('X-RateLimit-Remaining'));
        $this->assertSame((string)$retryAfter->getTimestamp(), $response->headers->get('X-RateLimit-Reset'));
        $this->assertFalse($response->headers->has('Retry-After'));
    }

    public function testCreatesJson429ResponseWithRetryAfterForApiRequests() : void
    {
        $retryAfter = new DateTimeImmutable('+30 seconds');
        $rateLimit = new RateLimit(0, $retryAfter, false, 30);

        $builder = new RateLimitResponseBuilder();
        $request = Request::create('/api/appointments', 'GET');
        $response = $builder->createExceededResponse($request, $rateLimit, 'api_anonymous');

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertSame(Response::HTTP_TOO_MANY_REQUESTS, $response->getStatusCode());
        $this->assertSame('30', $response->headers->get('X-RateLimit-Limit'));
        $this->assertSame('0', $response->headers->get('X-RateLimit-Remaining'));
        $this->assertTrue($response->headers->has('Retry-After'));

        $payload = json_decode((string)$response->getContent(), true);
        $this->assertIsArray($payload);
        $this->assertSame('Too Many Requests', $payload['error']);
        $this->assertSame('api_anonymous', $payload['tier']);
        $this->assertSame(30, $payload['limit']);
        $this->assertSame(0, $payload['remaining']);
        $this->assertGreaterThanOrEqual(1, $payload['retry_after']);
    }

    public function testCreatesText429ResponseForFormLoginRequests() : void
    {
        $retryAfter = new DateTimeImmutable('+900 seconds');
        $rateLimit = new RateLimit(0, $retryAfter, false, 5);

        $builder = new RateLimitResponseBuilder();
        $request = Request::create('/login', 'POST');
        $response = $builder->createExceededResponse($request, $rateLimit, 'login_attempts');

        $this->assertSame(Response::HTTP_TOO_MANY_REQUESTS, $response->getStatusCode());
        $this->assertStringContainsString('Забагато спроб', (string)$response->getContent());
        $this->assertSame('5', $response->headers->get('X-RateLimit-Limit'));
        $this->assertTrue($response->headers->has('Retry-After'));
    }
}
