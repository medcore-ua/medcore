<?php

namespace App\Tests\Infrastructure\RateLimiter;

use App\Infrastructure\RateLimiter\RoleEndpointRateLimitResolver;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorage;
use Symfony\Component\Security\Core\Authentication\Token\UsernamePasswordToken;
use Symfony\Component\Security\Core\User\InMemoryUser;

class RoleEndpointRateLimitResolverTest extends TestCase
{
    public function testResolvesLoginAttemptsTierAndKeyForPostLogin() : void
    {
        $resolver = new RoleEndpointRateLimitResolver();
        $request = Request::create(
            '/login',
            'POST',
            ['email' => 'Doctor@MedCore.pp.ua'],
            [],
            [],
            ['REMOTE_ADDR' => '192.168.1.10']
        );

        $this->assertTrue($resolver->isLoginAttempt($request));
        $this->assertTrue($resolver->isRateLimitedRequest($request));
        $this->assertSame(RoleEndpointRateLimitResolver::TIER_LOGIN, $resolver->resolveTier($request));
        $this->assertSame('login:192.168.1.10:doctor@medcore.pp.ua', $resolver->resolveKey($request));
        $this->assertSame(5, $resolver->resolveLimiter($request)?->consume(0)->getLimit());

        $emptyEmailRequest = Request::create(
            '/login',
            'POST',
            [],
            [],
            [],
            ['REMOTE_ADDR' => '192.168.1.10']
        );
        $this->assertSame('login:192.168.1.10', $resolver->resolveKey($emptyEmailRequest));
    }

    public function testIgnoresGetLoginAndNonApiPages() : void
    {
        $resolver = new RoleEndpointRateLimitResolver();
        $getLogin = Request::create('/login', 'GET');
        $dashboard = Request::create('/dashboard', 'GET');

        $this->assertFalse($resolver->isRateLimitedRequest($getLogin));
        $this->assertNull($resolver->resolveTier($getLogin));
        $this->assertNull($resolver->resolveLimiter($getLogin));

        $this->assertFalse($resolver->isRateLimitedRequest($dashboard));
        $this->assertNull($resolver->resolveTier($dashboard));
    }

    public function testResolvesAnonymousApiTierWhenUnauthenticated() : void
    {
        $resolver = new RoleEndpointRateLimitResolver(new TokenStorage());
        $request = Request::create('/api/calendar/rooms', 'GET', [], [], [], ['REMOTE_ADDR' => '10.0.0.5']);
        $request->attributes->set('_route', 'api_calendar_rooms_get');

        $this->assertSame(RoleEndpointRateLimitResolver::TIER_API_ANONYMOUS, $resolver->resolveTier($request));
        $this->assertSame('api:api_calendar_rooms_get:10.0.0.5', $resolver->resolveKey($request));
        $this->assertSame(30, $resolver->resolveLimiter($request)?->consume(0)->getLimit());
    }

    public function testResolvesRoleBasedApiTiersForAuthenticatedUsers() : void
    {
        $tokenStorage = new TokenStorage();
        $resolver = new RoleEndpointRateLimitResolver($tokenStorage);
        $request = Request::create('/api/appointments', 'GET');
        $request->attributes->set('_route', 'appointment_json');

        $patientUser = new InMemoryUser('patient@medcore.pp.ua', 'hash', ['ROLE_USER']);
        $tokenStorage->setToken(new UsernamePasswordToken($patientUser, 'main', ['ROLE_USER']));
        $this->assertSame(RoleEndpointRateLimitResolver::TIER_API_AUTHENTICATED, $resolver->resolveTier($request));
        $this->assertSame('api:appointment_json:patient@medcore.pp.ua', $resolver->resolveKey($request));
        $this->assertSame(60, $resolver->resolveLimiter($request)?->consume(0)->getLimit());

        $doctorUser = new InMemoryUser('doctor@medcore.pp.ua', 'hash', ['ROLE_DOCTOR']);
        $tokenStorage->setToken(new UsernamePasswordToken($doctorUser, 'main', ['ROLE_DOCTOR']));
        $this->assertSame(RoleEndpointRateLimitResolver::TIER_API_CLINICAL, $resolver->resolveTier($request));
        $this->assertSame(120, $resolver->resolveLimiter($request)?->consume(0)->getLimit());

        $adminUser = new InMemoryUser('admin@medcore.pp.ua', 'hash', ['ROLE_ADMIN']);
        $tokenStorage->setToken(new UsernamePasswordToken($adminUser, 'main', ['ROLE_ADMIN']));
        $this->assertSame(RoleEndpointRateLimitResolver::TIER_API_ADMIN, $resolver->resolveTier($request));
        $this->assertSame(300, $resolver->resolveLimiter($request)?->consume(0)->getLimit());
    }
}
