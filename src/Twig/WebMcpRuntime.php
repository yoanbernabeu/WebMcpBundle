<?php

declare(strict_types=1);

namespace YoanBernabeu\WebMcpBundle\Twig;

use stdClass;
use Symfony\Component\Routing\RouterInterface;
use Twig\Extension\RuntimeExtensionInterface;
use YoanBernabeu\WebMcpBundle\Registry\WebMcpToolRegistryInterface;

final class WebMcpRuntime implements RuntimeExtensionInterface
{
    public function __construct(
        private readonly WebMcpToolRegistryInterface $registry,
        private readonly RouterInterface $router,
    ) {
    }

    public function renderTools(): string
    {
        $tools = $this->registry->getTools();

        if ([] === $tools) {
            return '';
        }

        $toolsConfig = [];

        foreach ($tools as $tool) {
            $route = $this->router->getRouteCollection()->get($tool->routeName);

            if (null === $route) {
                continue;
            }

            $pathParams = $tool->getPathParams();

            $toolsConfig[] = [
                'name' => $tool->name,
                'description' => $tool->description,
                'url' => $route->getPath(),
                'method' => $tool->httpMethod,
                'inputSchema' => $tool->toInputSchema(),
                'pathParams' => [] === $pathParams ? new stdClass() : $pathParams,
            ];
        }

        if ([] === $toolsConfig) {
            return '';
        }

        $json = json_encode($toolsConfig, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        return '<script type="application/json" id="webmcp-tools-config">'.$json.'</script>'
            .'<script src="/bundles/webmcp/js/webmcp-tools.js" defer></script>';
    }
}
