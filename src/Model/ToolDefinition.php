<?php

declare(strict_types=1);

namespace YoanBernabeu\WebMcpBundle\Model;

use stdClass;
use YoanBernabeu\WebMcpBundle\Attribute\WebMcpInput;

final class ToolDefinition
{
    /**
     * @param WebMcpInput[] $inputs
     */
    public function __construct(
        public readonly string $name,
        public readonly string $description,
        public readonly string $routeName,
        public readonly string $httpMethod,
        public readonly array $inputs = [],
    ) {
    }

    /**
     * @return array<string, string>
     */
    public function getPathParams(): array
    {
        $params = [];

        foreach ($this->inputs as $input) {
            if (null !== $input->mapTo) {
                $params[$input->name] = $input->mapTo;
            }
        }

        return $params;
    }

    /**
     * @return array<string, mixed>
     */
    public function toInputSchema(): array
    {
        $properties = [];
        $required = [];

        foreach ($this->inputs as $input) {
            $properties[$input->name] = [
                'type' => $input->type,
                'description' => $input->description,
            ];

            if ($input->required) {
                $required[] = $input->name;
            }
        }

        $schema = [
            'type' => 'object',
            'properties' => [] === $properties ? new stdClass() : $properties,
        ];

        if ([] !== $required) {
            $schema['required'] = $required;
        }

        return $schema;
    }
}
