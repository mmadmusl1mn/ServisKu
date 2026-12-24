<?php
declare(strict_types=1);

namespace App;

use App\Middleware\HostHeaderMiddleware;
use Authentication\AuthenticationService;
use Authentication\AuthenticationServiceInterface;
use Authentication\AuthenticationServiceProviderInterface;
use Authentication\Middleware\AuthenticationMiddleware;
use Cake\Core\Configure;
use Cake\Core\ContainerInterface;
use Cake\Datasource\FactoryLocator;
use Cake\Error\Middleware\ErrorHandlerMiddleware;
use Cake\Event\EventManagerInterface;
use Cake\Http\BaseApplication;
use Cake\Http\Middleware\BodyParserMiddleware;
use Cake\Http\Middleware\CsrfProtectionMiddleware;
use Cake\Http\MiddlewareQueue;
use Cake\ORM\Locator\TableLocator;
use Cake\Routing\Middleware\AssetMiddleware;
use Cake\Routing\Middleware\RoutingMiddleware;
use Psr\Http\Message\ServerRequestInterface;

/**
 * Application setup: plugins, middleware and the login system.
 */
class Application extends BaseApplication implements AuthenticationServiceProviderInterface
{
    /**
     * Load the plugins the application needs.
     *
     * @return void
     */
    public function bootstrap(): void
    {
        parent::bootstrap();

        $this->addPlugin('Authentication');

        FactoryLocator::add(
            'Table',
            (new TableLocator())->allowFallbackClass(false),
        );
    }

    /**
     * Steps every request goes through, in this order, before it reaches a controller.
     *
     * @param \Cake\Http\MiddlewareQueue $middlewareQueue Empty queue from CakePHP.
     * @return \Cake\Http\MiddlewareQueue
     */
    public function middleware(MiddlewareQueue $middlewareQueue): MiddlewareQueue
    {
        $middlewareQueue
            ->add(new ErrorHandlerMiddleware(Configure::read('Error'), $this))
            ->add(new HostHeaderMiddleware())
            ->add(new AssetMiddleware([
                'cacheTime' => Configure::read('Asset.cacheTime'),
            ]))
            ->add(new RoutingMiddleware($this))
            ->add(new BodyParserMiddleware())
            // Reject forms that were not sent from our own pages.
            ->add(new CsrfProtectionMiddleware([
                'httponly' => true,
            ]))
            ->add(new AuthenticationMiddleware($this));

        return $middlewareQueue;
    }

    /**
     * Set up login: remember the user in the session, and check email + password from the login form.
     *
     * @param \Psr\Http\Message\ServerRequestInterface $request The current request.
     * @return \Authentication\AuthenticationServiceInterface
     */
    public function getAuthenticationService(ServerRequestInterface $request): AuthenticationServiceInterface
    {
        // The app may run in a subfolder (for example localhost/servisku), so work out the real login address.
        $rawBase = (string)$request->getAttribute('base', '');
        $basePath = $rawBase !== ''
            ? rtrim($request->getUri()->withPath($rawBase)->getPath(), '/')
            : '';
        $primaryLoginUrl = $basePath . '/login';
        $loginUrlPattern = '#^' . preg_quote($basePath, '#') . '/(?:login|users/login)/?$#';

        $service = new AuthenticationService([
            'unauthenticatedRedirect' => $primaryLoginUrl,
            'queryParam' => 'redirect',
        ]);

        $service->loadAuthenticator('Authentication.Session');
        $service->loadAuthenticator('Authentication.Form', [
            'fields' => [
                'username' => 'email',
                'password' => 'password',
            ],
            'loginUrl' => $loginUrlPattern,
            'urlChecker' => [
                'className' => 'Authentication.String',
                'useRegex' => true,
            ],
            'identifier' => [
                'className' => 'Authentication.Password',
                'fields' => [
                    'username' => 'email',
                    'password' => 'password',
                ],
            ],
        ]);

        return $service;
    }

    /**
     * Register services for dependency injection. ServisKu does not need any.
     *
     * @param \Cake\Core\ContainerInterface $container The container.
     * @return void
     */
    public function services(ContainerInterface $container): void
    {
    }

    /**
     * Register application-wide event listeners. ServisKu does not need any.
     *
     * @param \Cake\Event\EventManagerInterface $eventManager The event manager.
     * @return \Cake\Event\EventManagerInterface
     */
    public function events(EventManagerInterface $eventManager): EventManagerInterface
    {
        return $eventManager;
    }
}
