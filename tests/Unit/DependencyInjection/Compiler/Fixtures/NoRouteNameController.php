<?php

declare(strict_types=1);

namespace YoanBernabeu\WebMcpBundle\Tests\Unit\DependencyInjection\Compiler\Fixtures;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use YoanBernabeu\WebMcpBundle\Attribute\AsWebMcpTool;

class NoRouteNameController
{
    #[Route('/unnamed', methods: ['GET'])]
    #[AsWebMcpTool(
        name: 'unnamed_tool',
        description: 'Tool on a route without explicit name',
    )]
    public function unnamed(): JsonResponse
    {
        return new JsonResponse([]);
    }
}
