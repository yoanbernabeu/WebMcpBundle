<?php

declare(strict_types=1);

namespace YoanBernabeu\WebMcpBundle\Tests\Unit\Registry;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use YoanBernabeu\WebMcpBundle\Model\ToolDefinition;
use YoanBernabeu\WebMcpBundle\Registry\WebMcpToolRegistry;
use YoanBernabeu\WebMcpBundle\Registry\WebMcpToolRegistryInterface;

/**
 * @internal
 */
final class WebMcpToolRegistryTest extends TestCase
{
    #[Test]
    public function itImplementsInterface(): void
    {
        $registry = new WebMcpToolRegistry();

        self::assertInstanceOf(WebMcpToolRegistryInterface::class, $registry);
    }

    #[Test]
    public function itReturnsEmptyArrayByDefault(): void
    {
        $registry = new WebMcpToolRegistry();

        self::assertSame([], $registry->getTools());
    }

    #[Test]
    public function itReconstructsToolDefinitionsFromArrays(): void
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
            [
                'name' => 'create',
                'description' => 'Create item',
                'routeName' => 'api_create',
                'httpMethod' => 'POST',
                'inputs' => [],
            ],
        ]);

        $tools = $registry->getTools();

        self::assertCount(2, $tools);
        self::assertInstanceOf(ToolDefinition::class, $tools[0]);
        self::assertSame('search', $tools[0]->name);
        self::assertSame('GET', $tools[0]->httpMethod);
        self::assertCount(1, $tools[0]->inputs);
        self::assertSame('query', $tools[0]->inputs[0]->name);

        self::assertSame('create', $tools[1]->name);
        self::assertSame('POST', $tools[1]->httpMethod);
    }
}
