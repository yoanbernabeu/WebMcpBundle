<?php

declare(strict_types=1);

namespace YoanBernabeu\WebMcpBundle\Tests\Unit\DependencyInjection\Compiler\Fixtures;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use YoanBernabeu\WebMcpBundle\Attribute\AsWebMcpTool;
use YoanBernabeu\WebMcpBundle\Attribute\WebMcpInput;

#[Route('/api')]
class DummyController
{
    #[Route('/items', name: 'api_items', methods: ['GET'])]
    #[AsWebMcpTool(
        name: 'list_items',
        description: 'List all items',
    )]
    public function list(): JsonResponse
    {
        return new JsonResponse([]);
    }

    #[Route('/items/{id}', name: 'api_item_show', methods: ['GET'])]
    #[AsWebMcpTool(
        name: 'get_item',
        description: 'Get a single item',
        inputs: [
            new WebMcpInput('item_id', type: 'number', description: 'Item ID', required: true, mapTo: 'id'),
        ],
    )]
    public function show(int $id): JsonResponse
    {
        return new JsonResponse([]);
    }
}
