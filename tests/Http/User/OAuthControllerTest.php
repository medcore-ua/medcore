<?php

namespace App\Tests\Http\User;

use MedCore\Core\Domain\Admin\AuthConfigRepository;
use MedCore\Core\Domain\User\UserOAuthIdentityRepository;
use MedCore\Core\Domain\User\UserRepository;
use App\Http\User\OAuthController;
use PHPUnit\Framework\Attributes\BackupGlobals;
use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\Container;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Session\Session;
use Symfony\Component\HttpFoundation\Session\Storage\MockArraySessionStorage;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;

class OAuthControllerTest extends TestCase
{
    #[BackupGlobals(true)]
    public function testGithubRedirectStoresAuthorizationStateInSession() : void
    {
        $_ENV['APP_BASE_URL'] = 'https://medcore.example';
        $config = $this->createMock(AuthConfigRepository::class);
        $config->expects($this->once())->method('findByProvider')->with('github')->willReturn([
            'is_active' => true,
            'client_id' => 'test-client',
            'client_secret' => 'test-secret',
        ]);
        $controller = new OAuthController(
            $config,
            $this->createStub(UserRepository::class),
            $this->createStub(UserOAuthIdentityRepository::class),
            $this->createStub(TokenStorageInterface::class)
        );
        $router = $this->createStub(UrlGeneratorInterface::class);
        $router->method('generate')->willReturn('/oauth/callback/github');
        $container = new Container();
        $container->set('router', $router);
        $controller->setContainer($container);
        $request = new Request();
        $session = new Session(new MockArraySessionStorage());
        $request->setSession($session);

        $response = $controller->redirectToProvider('github', $request);

        self::assertInstanceOf(RedirectResponse::class, $response);
        $url = $response->getTargetUrl();
        self::assertStringStartsWith('https://github.com/login/oauth/authorize?', $url);
        parse_str((string) parse_url($url, PHP_URL_QUERY), $query);
        self::assertSame('https://medcore.example/oauth/callback/github', $query['redirect_uri']);
        self::assertNotEmpty($query['state']);
        self::assertSame($query['state'], $session->get('oauth2state'));
    }
}
