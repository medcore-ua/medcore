<?php

namespace App\Tests\Infrastructure\EventSubscriber;

use App\Infrastructure\EventSubscriber\RateLimitSubscriber;
use App\Infrastructure\RateLimiter\RateLimitResponseBuilder;
use App\Infrastructure\RateLimiter\RateLimitStrategyFactory;
use App\Infrastructure\RateLimiter\RoleEndpointRateLimitResolver;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\Event\ResponseEvent;
use Symfony\Component\HttpKernel\HttpKernelInterface;
use Symfony\Component\HttpKernel\KernelEvents;

class RateLimitSubscriberTest extends TestCase
{
    public function testSubscribesToRequestAndResponseKernelEvents() : void
    {
        $events = RateLimitSubscriber::getSubscribedEvents();

        $this->assertArrayHasKey(KernelEvents::REQUEST, $events);
        $this->assertArrayHasKey(KernelEvents::RESPONSE, $events);
    }

    public function testAllowsApiRequestWithinLimitAndAttachesHeadersOnResponse() : void
    {
        $apiLimiter = RateLimitStrategyFactory::createFixedWindow('api_anonymous', 2, '1 minute');
        $resolver = new RoleEndpointRateLimitResolver(null, null, $apiLimiter);
        $subscriber = new RateLimitSubscriber($resolver, new RateLimitResponseBuilder());

        $kernel = $this->createMock(HttpKernelInterface::class);
        $request = Request::create('/api/calendar/rooms', 'GET');

        $requestEvent = new RequestEvent($kernel, $request, HttpKernelInterface::MAIN_REQUEST);
        $subscriber->onKernelRequest($requestEvent);

        $this->assertFalse($requestEvent->hasResponse());

        $response = new Response('[]', Response::HTTP_OK);
        $responseEvent = new ResponseEvent($kernel, $request, HttpKernelInterface::MAIN_REQUEST, $response);
        $subscriber->onKernelResponse($responseEvent);

        $this->assertSame('2', $response->headers->get('X-RateLimit-Limit'));
        $this->assertSame('1', $response->headers->get('X-RateLimit-Remaining'));
        $this->assertTrue($response->headers->has('X-RateLimit-Reset'));
    }

    public function testBlocksRequestWith429WhenRateLimitIsExceeded() : void
    {
        $loginLimiter = RateLimitStrategyFactory::createFixedWindow('login_attempts', 1, '15 minutes');
        $resolver = new RoleEndpointRateLimitResolver(null, $loginLimiter);
        $subscriber = new RateLimitSubscriber($resolver, new RateLimitResponseBuilder());

        $kernel = $this->createMock(HttpKernelInterface::class);
        $firstRequest = Request::create('/login', 'POST', ['email' => 'admin@medcore.pp.ua']);
        $firstEvent = new RequestEvent($kernel, $firstRequest, HttpKernelInterface::MAIN_REQUEST);
        $subscriber->onKernelRequest($firstEvent);
        $this->assertFalse($firstEvent->hasResponse());

        $secondRequest = Request::create('/login', 'POST', ['email' => 'admin@medcore.pp.ua']);
        $secondEvent = new RequestEvent($kernel, $secondRequest, HttpKernelInterface::MAIN_REQUEST);
        $subscriber->onKernelRequest($secondEvent);

        $this->assertTrue($secondEvent->hasResponse());
        $response = $secondEvent->getResponse();
        $this->assertNotNull($response);
        $this->assertSame(Response::HTTP_TOO_MANY_REQUESTS, $response->getStatusCode());
        $this->assertSame('0', $response->headers->get('X-RateLimit-Remaining'));
        $this->assertTrue($response->headers->has('Retry-After'));
    }
}
