<?php

declare(strict_types=1);

namespace YoanBernabeu\WebMcpBundle\Attribute;

final class WebMcpInput
{
    public function __construct(
        public readonly string $name,
        public readonly string $type = 'string',
        public readonly string $description = '',
        public readonly bool $required = false,
        public readonly ?string $mapTo = null,
    ) {
    }
}
