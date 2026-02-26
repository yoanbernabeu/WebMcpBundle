<?php

declare(strict_types=1);

namespace YoanBernabeu\WebMcpBundle\Registry;

use YoanBernabeu\WebMcpBundle\Attribute\WebMcpInput;
use YoanBernabeu\WebMcpBundle\Model\ToolDefinition;

final class WebMcpToolRegistry implements WebMcpToolRegistryInterface
{
    /** @var ToolDefinition[] */
    private readonly array $tools;

    /**
     * @param list<array{name: string, description: string, routeName: string, httpMethod: string, inputs: list<array{name: string, type: string, description: string, required: bool, mapTo: ?string}>}> $toolsData
     */
    public function __construct(array $toolsData = [])
    {
        $this->tools = array_map(
            static fn (array $data): ToolDefinition => new ToolDefinition(
                name: $data['name'],
                description: $data['description'],
                routeName: $data['routeName'],
                httpMethod: $data['httpMethod'],
                inputs: array_map(
                    static fn (array $input): WebMcpInput => new WebMcpInput(
                        name: $input['name'],
                        type: $input['type'],
                        description: $input['description'],
                        required: $input['required'],
                        mapTo: $input['mapTo'],
                    ),
                    $data['inputs'],
                ),
            ),
            $toolsData,
        );
    }

    public function getTools(): array
    {
        return $this->tools;
    }
}
