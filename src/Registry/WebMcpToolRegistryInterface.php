<?php

declare(strict_types=1);

namespace YoanBernabeu\WebMcpBundle\Registry;

use YoanBernabeu\WebMcpBundle\Model\ToolDefinition;

interface WebMcpToolRegistryInterface
{
    /**
     * @return ToolDefinition[]
     */
    public function getTools(): array;
}
