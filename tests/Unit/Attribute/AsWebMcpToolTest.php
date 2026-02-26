<?php

declare(strict_types=1);

namespace YoanBernabeu\WebMcpBundle\Tests\Unit\Attribute;

use Attribute;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use ReflectionClass;
use YoanBernabeu\WebMcpBundle\Attribute\AsWebMcpTool;
use YoanBernabeu\WebMcpBundle\Attribute\WebMcpInput;

/**
 * @internal
 */
final class AsWebMcpToolTest extends TestCase
{
    #[Test]
    public function itStoresNameAndDescription(): void
    {
        $tool = new AsWebMcpTool(
            name: 'search_restaurants',
            description: 'Search restaurants by cuisine',
        );

        self::assertSame('search_restaurants', $tool->name);
        self::assertSame('Search restaurants by cuisine', $tool->description);
        self::assertSame([], $tool->inputs);
    }

    #[Test]
    public function itStoresInputs(): void
    {
        $input = new WebMcpInput('cuisine', type: 'string', description: 'Cuisine type');

        $tool = new AsWebMcpTool(
            name: 'search',
            description: 'Search',
            inputs: [$input],
        );

        self::assertCount(1, $tool->inputs);
        self::assertSame($input, $tool->inputs[0]);
    }

    #[Test]
    public function itIsTargetingMethods(): void
    {
        $reflection = new ReflectionClass(AsWebMcpTool::class);
        $attributes = $reflection->getAttributes(Attribute::class);

        self::assertCount(1, $attributes);
    }
}
