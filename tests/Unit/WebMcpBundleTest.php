<?php

declare(strict_types=1);

namespace YoanBernabeu\WebMcpBundle\Tests\Unit;

use function dirname;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpKernel\Bundle\AbstractBundle;
use YoanBernabeu\WebMcpBundle\WebMcpBundle;

/**
 * @internal
 */
final class WebMcpBundleTest extends TestCase
{
    #[Test]
    public function itExtendsAbstractBundle(): void
    {
        $bundle = new WebMcpBundle();

        self::assertInstanceOf(AbstractBundle::class, $bundle);
    }

    #[Test]
    public function itResolvesPathToProjectRoot(): void
    {
        $bundle = new WebMcpBundle();

        self::assertSame(dirname(__DIR__, 2), $bundle->getPath());
    }
}
