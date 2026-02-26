<?php

declare(strict_types=1);

namespace YoanBernabeu\WebMcpBundle\Tests\Unit\Twig;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Routing\Route;
use Symfony\Component\Routing\RouteCollection;
use Symfony\Component\Routing\RouterInterface;
use YoanBernabeu\WebMcpBundle\Registry\WebMcpToolRegistry;
use YoanBernabeu\WebMcpBundle\Twig\WebMcpRuntime;

/**
 * @internal
 */
final class WebMcpRuntimeTest extends TestCase
{
    #[Test]
    public function itReturnsEmptyStringWhenNoTools(): void
    {
        $registry = new WebMcpToolRegistry([]);
        $router = $this->createMock(RouterInterface::class);

        $runtime = new WebMcpRuntime($registry, $router);

        self::assertSame('', $runtime->renderTools());
    }

    #[Test]
    public function itGeneratesScriptTagWithTools(): void
    {
        $registry = new WebMcpToolRegistry([
            [
                'name' => 'search',
                'description' => 'Search items',
                'routeName' => 'api_search',
                'httpMethod' => 'GET',
                'inputs' => [
                    ['name' => 'query', 'type' => 'string', 'description' => 'Search query', 'required' => false, 'mapTo' => null],
                ],
            ],
        ]);

        $routeCollection = new RouteCollection();
        $routeCollection->add('api_search', new Route('/api/search'));

        $router = $this->createMock(RouterInterface::class);
        $router->method('getRouteCollection')->willReturn($routeCollection);

        $runtime = new WebMcpRuntime($registry, $router);
        $output = $runtime->renderTools();

        self::assertStringContainsString('<script type="application/json" id="webmcp-tools-config">', $output);
        self::assertStringContainsString('<script src="/bundles/webmcp/js/webmcp-tools.js" defer></script>', $output);
        self::assertStringContainsString('"search"', $output);
        self::assertStringContainsString('"Search items"', $output);
        self::assertStringContainsString('/api/search', $output);
    }

    #[Test]
    public function itIncludesPathParamsInOutput(): void
    {
        $registry = new WebMcpToolRegistry([
            [
                'name' => 'get_item',
                'description' => 'Get item',
                'routeName' => 'api_item',
                'httpMethod' => 'GET',
                'inputs' => [
                    ['name' => 'item_id', 'type' => 'number', 'description' => '', 'required' => true, 'mapTo' => 'id'],
                ],
            ],
        ]);

        $routeCollection = new RouteCollection();
        $routeCollection->add('api_item', new Route('/api/items/{id}'));

        $router = $this->createMock(RouterInterface::class);
        $router->method('getRouteCollection')->willReturn($routeCollection);

        $runtime = new WebMcpRuntime($registry, $router);
        $output = $runtime->renderTools();

        self::assertStringContainsString('/api/items/{id}', $output);
        self::assertStringContainsString('"item_id"', $output);
    }

    #[Test]
    public function itSkipsToolWhenRouteNotFound(): void
    {
        $registry = new WebMcpToolRegistry([
            [
                'name' => 'ghost',
                'description' => 'Ghost tool',
                'routeName' => 'nonexistent_route',
                'httpMethod' => 'GET',
                'inputs' => [],
            ],
        ]);

        $routeCollection = new RouteCollection();

        $router = $this->createMock(RouterInterface::class);
        $router->method('getRouteCollection')->willReturn($routeCollection);

        $runtime = new WebMcpRuntime($registry, $router);

        self::assertSame('', $runtime->renderTools());
    }

    #[Test]
    public function itHandlesPostMethod(): void
    {
        $registry = new WebMcpToolRegistry([
            [
                'name' => 'create_order',
                'description' => 'Create an order',
                'routeName' => 'api_create_order',
                'httpMethod' => 'POST',
                'inputs' => [
                    ['name' => 'name', 'type' => 'string', 'description' => 'Customer name', 'required' => true, 'mapTo' => null],
                ],
            ],
        ]);

        $routeCollection = new RouteCollection();
        $routeCollection->add('api_create_order', new Route('/api/orders'));

        $router = $this->createMock(RouterInterface::class);
        $router->method('getRouteCollection')->willReturn($routeCollection);

        $runtime = new WebMcpRuntime($registry, $router);
        $output = $runtime->renderTools();

        self::assertStringContainsString('"POST"', $output);
        self::assertStringContainsString('/api/orders', $output);
    }
}
