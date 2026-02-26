<?php

declare(strict_types=1);

namespace YoanBernabeu\WebMcpBundle\Tests\Unit\DependencyInjection\Compiler\Fixtures;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use YoanBernabeu\WebMcpBundle\Attribute\AsWebMcpTool;

class DuplicateToolController
{
    #[Route('/first', name: 'api_first', methods: ['GET'])]
    #[AsWebMcpTool(
        name: 'duplicate_name',
        description: 'First tool',
    )]
    public function first(): JsonResponse
    {
        return new JsonResponse([]);
    }

    #[Route('/second', name: 'api_second', methods: ['GET'])]
    #[AsWebMcpTool(
        name: 'duplicate_name',
        description: 'Second tool with same name',
    )]
    public function second(): JsonResponse
    {
        return new JsonResponse([]);
    }
}
