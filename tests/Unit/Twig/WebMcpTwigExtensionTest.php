<?php

declare(strict_types=1);

namespace YoanBernabeu\WebMcpBundle\Tests\Unit\Twig;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Twig\TwigFunction;
use YoanBernabeu\WebMcpBundle\Twig\WebMcpRuntime;
use YoanBernabeu\WebMcpBundle\Twig\WebMcpTwigExtension;

/**
 * @internal
 */
final class WebMcpTwigExtensionTest extends TestCase
{
    #[Test]
    public function itRegistersWebmcpToolsFunction(): void
    {
        $extension = new WebMcpTwigExtension();
        $functions = $extension->getFunctions();

        self::assertCount(1, $functions);
        self::assertInstanceOf(TwigFunction::class, $functions[0]);
        self::assertSame('webmcp_tools', $functions[0]->getName());
    }

    #[Test]
    public function itDelegatesToRuntime(): void
    {
        $extension = new WebMcpTwigExtension();
        $function = $extension->getFunctions()[0];

        $callable = $function->getCallable();

        self::assertIsArray($callable);
        self::assertSame(WebMcpRuntime::class, $callable[0]);
        self::assertSame('renderTools', $callable[1]);
    }
}
