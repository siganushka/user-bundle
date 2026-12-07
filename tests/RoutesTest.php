<?php

declare(strict_types=1);

namespace Siganushka\UserBundle\Tests;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Siganushka\UserBundle\Controller\UserController;
use Symfony\Component\Config\FileLocator;
use Symfony\Component\Config\Loader\LoaderResolver;
use Symfony\Component\Routing\Loader\AttributeClassLoader;
use Symfony\Component\Routing\Loader\AttributeDirectoryLoader;
use Symfony\Component\Routing\Loader\PhpFileLoader;
use Symfony\Component\Routing\Route;
use Symfony\Component\Routing\RouteCollection;

class RoutesTest extends TestCase
{
    protected RouteCollection $routes;

    protected function setUp(): void
    {
        $locator = new FileLocator(__DIR__.'/../config/');

        new LoaderResolver([
            $loader = new PhpFileLoader($locator),
            new AttributeDirectoryLoader($locator, self::createLoader()),
        ]);

        $this->routes = $loader->load('routes.php');
    }

    public function testAll(): void
    {
        $routes = iterator_to_array(self::routesProvider());
        $routeNames = array_map(static fn (array $route) => $route[0], $routes);

        static::assertSame($routeNames, array_keys($this->routes->all()));
    }

    #[DataProvider('routesProvider')]
    public function testRotues(string $routeName, string $path, array $methods, string $controller): void
    {
        /** @var Route */
        $route = $this->routes->get($routeName);

        static::assertSame($path, $route->getPath());
        static::assertSame($methods, $route->getMethods());
        static::assertSame($controller, $route->getDefault('_controller'));
    }

    private static function createLoader(): AttributeClassLoader
    {
        // Symfony < 8.2 provides the controller loader from FrameworkBundle,
        // >= 8.2 from the Routing component (the former is deprecated).
        /** @var class-string<AttributeClassLoader> $class */
        $class = class_exists('Symfony\Component\Routing\Loader\AttributeRouteControllerLoader')
            ? 'Symfony\Component\Routing\Loader\AttributeRouteControllerLoader'
            : 'Symfony\Bundle\FrameworkBundle\Routing\AttributeRouteControllerLoader';

        return new $class();
    }

    public static function routesProvider(): iterable
    {
        yield ['siganushka_user_user_getlogins', '/users/{id}/logins', ['GET'], UserController::class.'::getLogins'];
        yield ['siganushka_user_user_getcollection', '/users', ['GET'], UserController::class.'::getCollection'];
        yield ['siganushka_user_user_postcollection', '/users', ['POST'], UserController::class.'::postCollection'];
        yield ['siganushka_user_user_getitem', '/users/{id}', ['GET'], UserController::class.'::getItem'];
        yield ['siganushka_user_user_putitem', '/users/{id}', ['PUT', 'PATCH'], UserController::class.'::putItem'];
        yield ['siganushka_user_user_deleteitem', '/users/{id}', ['DELETE'], UserController::class.'::deleteItem'];
    }
}
