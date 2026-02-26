<?php

declare(strict_types=1);

namespace YoanBernabeu\WebMcpBundle;

use function dirname;

use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

use function Symfony\Component\DependencyInjection\Loader\Configurator\service;

use Symfony\Component\HttpKernel\Bundle\AbstractBundle;
use YoanBernabeu\WebMcpBundle\DependencyInjection\Compiler\WebMcpToolCompilerPass;
use YoanBernabeu\WebMcpBundle\Registry\WebMcpToolRegistry;
use YoanBernabeu\WebMcpBundle\Registry\WebMcpToolRegistryInterface;
use YoanBernabeu\WebMcpBundle\Twig\WebMcpRuntime;
use YoanBernabeu\WebMcpBundle\Twig\WebMcpTwigExtension;

final class WebMcpBundle extends AbstractBundle
{
    public function loadExtension(array $config, ContainerConfigurator $container, ContainerBuilder $builder): void
    {
        $container->services()
            ->set(WebMcpToolRegistry::class)
                ->args([[]])

            ->alias(WebMcpToolRegistryInterface::class, WebMcpToolRegistry::class)

            ->set(WebMcpRuntime::class)
                ->args([
                    service(WebMcpToolRegistryInterface::class),
                    service('router'),
                ])
                ->tag('twig.runtime')

            ->set(WebMcpTwigExtension::class)
                ->tag('twig.extension')
        ;
    }

    public function build(ContainerBuilder $builder): void
    {
        parent::build($builder);

        $builder->addCompilerPass(new WebMcpToolCompilerPass());
    }

    public function getPath(): string
    {
        return dirname(__DIR__);
    }
}
