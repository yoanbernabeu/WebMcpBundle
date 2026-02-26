<?php

declare(strict_types=1);

namespace YoanBernabeu\WebMcpBundle\Tests\Unit\Attribute;

use Attribute;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use ReflectionClass;
use YoanBernabeu\WebMcpBundle\Attribute\WebMcpInput;

/**
 * @internal
 */
final class WebMcpInputTest extends TestCase
{
    #[Test]
    public function itHasDefaults(): void
    {
        $input = new WebMcpInput('cuisine');

        self::assertSame('cuisine', $input->name);
        self::assertSame('string', $input->type);
        self::assertSame('', $input->description);
        self::assertFalse($input->required);
        self::assertNull($input->mapTo);
    }

    #[Test]
    public function itAcceptsAllParameters(): void
    {
        $input = new WebMcpInput(
            name: 'restaurant_id',
            type: 'number',
            description: 'Restaurant ID',
            required: true,
            mapTo: 'id',
        );

        self::assertSame('restaurant_id', $input->name);
        self::assertSame('number', $input->type);
        self::assertSame('Restaurant ID', $input->description);
        self::assertTrue($input->required);
        self::assertSame('id', $input->mapTo);
    }

    #[Test]
    public function itIsNotAnAttribute(): void
    {
        $reflection = new ReflectionClass(WebMcpInput::class);

        self::assertSame([], $reflection->getAttributes(Attribute::class));
    }
}
