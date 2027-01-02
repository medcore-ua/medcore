<?php

namespace App\Tests\Http\User;

use MedCore\Core\Domain\Admin\AuthConfigRepository;
use MedCore\Core\Domain\User\MfaService;
use MedCore\Core\Domain\User\RoleRepository;
use MedCore\Core\Domain\User\UserRepository;
use App\Http\User\AuthController;
use App\Http\User\OAuthController;
use App\Infrastructure\RateLimiter\RoleEndpointRateLimitResolver;
use MedCore\Core\Shared\Repository\SettingsRepository;
use MedCore\Core\Shared\Validation\Validator;
use PHPUnit\Framework\TestCase;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Session\Session;
use Symfony\Component\HttpFoundation\Session\Storage\MockArraySessionStorage;
use Symfony\Component\RateLimiter\LimiterInterface;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;

class AuthControllerRateLimitTest extends TestCase
{
    public function testLoginResetsRateLimiterUponSuccessfulAuthentication() : void
    {
        $previousPost = $_POST;
        $_POST = [
            'email' => 'admin@medcore.pp.ua',
            'password' => 'secret123',
        ];

        try {
            $request = Request::create('/login', 'POST', $_POST);
            $session = new Session(new MockArraySessionStorage());
            $session->set('intended_url', '/dashboard');
            $request->setSession($session);

            $userRepository = $this->createMock(UserRepository::class);
            $userRepository->expects($this->once())
                ->method('findByEmail')
                ->with('admin@medcore.pp.ua')
                ->willReturn([
                    'id' => 1,
                    'email' => 'admin@medcore.pp.ua',
                    'role_id' => 1,
                    'password_hash' => password_hash('secret123', PASSWORD_BCRYPT),
                ]);

            $settingsRepository = $this->createMock(SettingsRepository::class);
            $settingsRepository->method('getMfaPolicy')->willReturn('disabled');
            $settingsRepository->method('getMfaForceRoles')->willReturn([]);

            $validator = $this->createMock(Validator::class);
            $validator->method('hasErrors')->willReturn(false);

            $limiter = $this->createMock(LimiterInterface::class);
            $limiter->expects($this->once())->method('reset');

            $rateLimitResolver = $this->createMock(RoleEndpointRateLimitResolver::class);
            $rateLimitResolver->expects($this->once())
                ->method('resolveLimiter')
                ->with($request)
                ->willReturn($limiter);

            $controller = new AuthController(
                $userRepository,
                $this->createMock(AuthConfigRepository::class),
                $this->createMock(RoleRepository::class),
                $this->createMock(MfaService::class),
                $settingsRepository,
                $this->createMock(OAuthController::class),
                $validator,
                $this->createMock(EventDispatcherInterface::class),
                $this->createMock(TokenStorageInterface::class),
                $rateLimitResolver
            );

            $response = $controller->login($request);

            $this->assertInstanceOf(RedirectResponse::class, $response);
            $this->assertSame('/dashboard', $response->getTargetUrl());
        } finally {
            $_POST = $previousPost;
        }
    }
}
