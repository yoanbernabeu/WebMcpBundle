<?php

declare(strict_types=1);

namespace YoanBernabeu\WebMcpBundle\Tests\Unit\Model;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use stdClass;
use YoanBernabeu\WebMcpBundle\Attribute\WebMcpInput;
use YoanBernabeu\WebMcpBundle\Model\ToolDefinition;

/**
 * @internal
 */
final class ToolDefinitionTest extends TestCase
{
    #[Test]
    public function itStoresAllProperties(): void
    {
        $tool = new ToolDefinition(
            name: 'get_menu',
            description: 'Get restaurant menu',
            routeName: 'api_menu',
            httpMethod: 'GET',
            inputs: [],
        );

        self::assertSame('get_menu', $tool->name);
        self::assertSame('Get restaurant menu', $tool->description);
        self::assertSame('api_menu', $tool->routeName);
        self::assertSame('GET', $tool->httpMethod);
        self::assertSame([], $tool->inputs);
    }

    #[Test]
    public function itReturnsPathParamsFromMapTo(): void
    {
        $tool = new ToolDefinition(
            name: 'get_menu',
            description: 'Get menu',
            routeName: 'api_menu',
            httpMethod: 'GET',
            inputs: [
                new WebMcpInput('restaurant_id', type: 'number', required: true, mapTo: 'id'),
                new WebMcpInput('format', type: 'string'),
            ],
        );

        self::assertSame(['restaurant_id' => 'id'], $tool->getPathParams());
    }

    #[Test]
    public function itReturnsEmptyPathParamsWhenNoMapTo(): void
    {
        $tool = new ToolDefinition(
            name: 'search',
            description: 'Search',
            routeName: 'api_search',
            httpMethod: 'GET',
            inputs: [
                new WebMcpInput('query', type: 'string'),
            ],
        );

        self::assertSame([], $tool->getPathParams());
    }

    #[Test]
    public function itGeneratesInputSchema(): void
    {
        $tool = new ToolDefinition(
            name: 'place_order',
            description: 'Place order',
            routeName: 'api_orders',
            httpMethod: 'POST',
            inputs: [
                new WebMcpInput('restaurant_id', type: 'number', description: 'Restaurant ID', required: true),
                new WebMcpInput('customer_name', type: 'string', description: 'Customer name', required: true),
                new WebMcpInput('notes', type: 'string', description: 'Extra notes'),
            ],
        );

        $schema = $tool->toInputSchema();

        self::assertSame('object', $schema['type']);
        self::assertArrayHasKey('restaurant_id', $schema['properties']);
        self::assertSame('number', $schema['properties']['restaurant_id']['type']);
        self::assertSame('Restaurant ID', $schema['properties']['restaurant_id']['description']);
        self::assertArrayHasKey('customer_name', $schema['properties']);
        self::assertArrayHasKey('notes', $schema['properties']);
        self::assertSame(['restaurant_id', 'customer_name'], $schema['required']);
    }

    #[Test]
    public function itOmitsRequiredKeyWhenNoRequiredInputs(): void
    {
        $tool = new ToolDefinition(
            name: 'search',
            description: 'Search',
            routeName: 'api_search',
            httpMethod: 'GET',
            inputs: [
                new WebMcpInput('query', type: 'string'),
            ],
        );

        self::assertArrayNotHasKey('required', $tool->toInputSchema());
    }

    #[Test]
    public function itReturnsStdClassForEmptyProperties(): void
    {
        $tool = new ToolDefinition(
            name: 'list_all',
            description: 'List all',
            routeName: 'api_list',
            httpMethod: 'GET',
        );

        $schema = $tool->toInputSchema();

        self::assertSame('object', $schema['type']);
        self::assertInstanceOf(stdClass::class, $schema['properties']);
    }
}
