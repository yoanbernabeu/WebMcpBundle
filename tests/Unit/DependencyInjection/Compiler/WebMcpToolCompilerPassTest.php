<?php

declare(strict_types=1);

namespace YoanBernabeu\WebMcpBundle\Tests\Unit\DependencyInjection\Compiler;

use LogicException;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Definition;
use YoanBernabeu\WebMcpBundle\DependencyInjection\Compiler\WebMcpToolCompilerPass;
use YoanBernabeu\WebMcpBundle\Registry\WebMcpToolRegistry;
use YoanBernabeu\WebMcpBundle\Tests\Unit\DependencyInjection\Compiler\Fixtures\DummyController;
use YoanBernabeu\WebMcpBundle\Tests\Unit\DependencyInjection\Compiler\Fixtures\DuplicateToolController;
use YoanBernabeu\WebMcpBundle\Tests\Unit\DependencyInjection\Compiler\Fixtures\NoRouteNameController;
use YoanBernabeu\WebMcpBundle\Tests\Unit\DependencyInjection\Compiler\Fixtures\NoToolController;

/**
 * @internal
 */
final class WebMcpToolCompilerPassTest extends TestCase
{
    #[Test]
    public function itSkipsWhenRegistryNotDefined(): void
    {
        $container = new ContainerBuilder();
        $pass = new WebMcpToolCompilerPass();

        $pass->process($container);

        self::assertFalse($container->hasDefinition(WebMcpToolRegistry::class));
    }

    #[Test]
    public function itCollectsToolsFromTaggedControllers(): void
    {
        $container = $this->createContainerWithRegistry();

        $controllerDef = new Definition(DummyController::class);
        $controllerDef->addTag('controller.service_arguments');
        $container->setDefinition(DummyController::class, $controllerDef);

        $pass = new WebMcpToolCompilerPass();
        $pass->process($container);

        $registryDef = $container->getDefinition(WebMcpToolRegistry::class);
        $tools = $registryDef->getArgument(0);

        self::assertIsArray($tools);
        self::assertCount(2, $tools);

        self::assertSame('list_items', $tools[0]['name']);
        self::assertSame('List all items', $tools[0]['description']);
        self::assertSame('api_items', $tools[0]['routeName']);
        self::assertSame('GET', $tools[0]['httpMethod']);
        self::assertSame([], $tools[0]['inputs']);

        self::assertSame('get_item', $tools[1]['name']);
        self::assertSame('api_item_show', $tools[1]['routeName']);
        self::assertCount(1, $tools[1]['inputs']);
        self::assertSame('item_id', $tools[1]['inputs'][0]['name']);
        self::assertSame('number', $tools[1]['inputs'][0]['type']);
        self::assertSame('id', $tools[1]['inputs'][0]['mapTo']);
    }

    #[Test]
    public function itIgnoresControllersWithoutTools(): void
    {
        $container = $this->createContainerWithRegistry();

        $controllerDef = new Definition(NoToolController::class);
        $controllerDef->addTag('controller.service_arguments');
        $container->setDefinition(NoToolController::class, $controllerDef);

        $pass = new WebMcpToolCompilerPass();
        $pass->process($container);

        $registryDef = $container->getDefinition(WebMcpToolRegistry::class);
        $tools = $registryDef->getArgument(0);

        self::assertSame([], $tools);
    }

    #[Test]
    public function itThrowsOnDuplicateToolName(): void
    {
        $container = $this->createContainerWithRegistry();

        $controllerDef = new Definition(DuplicateToolController::class);
        $controllerDef->addTag('controller.service_arguments');
        $container->setDefinition(DuplicateToolController::class, $controllerDef);

        $pass = new WebMcpToolCompilerPass();

        $this->expectException(LogicException::class);
        $this->expectExceptionMessageMatches('/Duplicate WebMCP tool name "duplicate_name"/');

        $pass->process($container);
    }

    #[Test]
    public function itThrowsWhenRouteHasNoExplicitName(): void
    {
        $container = $this->createContainerWithRegistry();

        $controllerDef = new Definition(NoRouteNameController::class);
        $controllerDef->addTag('controller.service_arguments');
        $container->setDefinition(NoRouteNameController::class, $controllerDef);

        $pass = new WebMcpToolCompilerPass();

        $this->expectException(LogicException::class);
        $this->expectExceptionMessageMatches('/must have an explicit name/');

        $pass->process($container);
    }

    private function createContainerWithRegistry(): ContainerBuilder
    {
        $container = new ContainerBuilder();

        $registryDef = new Definition(WebMcpToolRegistry::class);
        $registryDef->setArgument(0, []);
        $container->setDefinition(WebMcpToolRegistry::class, $registryDef);

        return $container;
    }
}
