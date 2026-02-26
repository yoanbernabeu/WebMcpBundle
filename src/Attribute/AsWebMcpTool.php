<?php

declare(strict_types=1);

namespace YoanBernabeu\WebMcpBundle\Attribute;

use Attribute;

#[Attribute(Attribute::TARGET_METHOD)]
final class AsWebMcpTool
{
    /**
     * @param WebMcpInput[] $inputs
     */
    public function __construct(
        public readonly string $name,
        public readonly string $description,
        public readonly array $inputs = [],
    ) {
    }
}
