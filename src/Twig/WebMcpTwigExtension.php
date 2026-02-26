<?php

declare(strict_types=1);

namespace YoanBernabeu\WebMcpBundle\Twig;

use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

final class WebMcpTwigExtension extends AbstractExtension
{
    public function getFunctions(): array
    {
        return [
            new TwigFunction('webmcp_tools', [WebMcpRuntime::class, 'renderTools'], [
                'is_safe' => ['html'],
            ]),
        ];
    }
}
