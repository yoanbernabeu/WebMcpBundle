<?php

declare(strict_types=1);

namespace YoanBernabeu\WebMcpBundle\DependencyInjection\Compiler;

use LogicException;
use ReflectionClass;
use ReflectionMethod;

use function sprintf;

use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\Routing\Attribute\Route;
use YoanBernabeu\WebMcpBundle\Attribute\AsWebMcpTool;
use YoanBernabeu\WebMcpBundle\Attribute\WebMcpInput;
use YoanBernabeu\WebMcpBundle\Registry\WebMcpToolRegistry;

final class WebMcpToolCompilerPass implements CompilerPassInterface
{
    public function process(ContainerBuilder $container): void
    {
        if (!$container->hasDefinition(WebMcpToolRegistry::class)) {
            return;
        }

        $tools = [];
        /** @var array<string, string> $seenNames */
        $seenNames = [];

        $taggedControllers = $container->findTaggedServiceIds('controller.service_arguments');

        foreach ($taggedControllers as $serviceId => $tags) {
            $definition = $container->getDefinition($serviceId);
            $className = $definition->getClass();

            if (null === $className || !class_exists($className)) {
                continue;
            }

            $reflClass = new ReflectionClass($className);

            foreach ($reflClass->getMethods() as $method) {
                $toolAttributes = $method->getAttributes(AsWebMcpTool::class);

                if ([] === $toolAttributes) {
                    continue;
                }

                $toolAttr = $toolAttributes[0]->newInstance();
                $routeData = $this->extractRouteData($method);

                if (null === $routeData) {
                    continue;
                }

                $location = $className.'::'.$method->getName().'()';

                if (isset($seenNames[$toolAttr->name])) {
                    throw new LogicException(sprintf('Duplicate WebMCP tool name "%s" on %s. Already defined on %s.', $toolAttr->name, $location, $seenNames[$toolAttr->name]));
                }

                $seenNames[$toolAttr->name] = $location;

                $tools[] = [
                    'name' => $toolAttr->name,
                    'description' => $toolAttr->description,
                    'routeName' => $routeData['name'],
                    'httpMethod' => $routeData['method'],
                    'inputs' => array_map(
                        static fn (WebMcpInput $input): array => [
                            'name' => $input->name,
                            'type' => $input->type,
                            'description' => $input->description,
                            'required' => $input->required,
                            'mapTo' => $input->mapTo,
                        ],
                        $toolAttr->inputs,
                    ),
                ];
            }
        }

        $registryDefinition = $container->getDefinition(WebMcpToolRegistry::class);
        $registryDefinition->setArgument(0, $tools);
    }

    /**
     * Extracts route name and HTTP method from the #[Route] attribute (not the Route object from the Router).
     *
     * @return array{name: string, method: string}|null
     */
    private function extractRouteData(ReflectionMethod $method): ?array
    {
        $routeAttributes = $method->getAttributes(Route::class);

        if ([] === $routeAttributes) {
            return null;
        }

        $route = $routeAttributes[0]->newInstance();

        if (null === $route->name) {
            throw new LogicException(sprintf('Route on %s::%s() must have an explicit name to be used with #[AsWebMcpTool].', $method->getDeclaringClass()->getName(), $method->getName()));
        }

        return [
            'name' => $route->name,
            'method' => $route->methods[0] ?? 'GET',
        ];
    }
}
