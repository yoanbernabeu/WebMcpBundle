<?php

declare(strict_types=1);

namespace YoanBernabeu\WebMcpBundle\Tests\Unit\DependencyInjection\Compiler\Fixtures;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class NoToolController
{
    #[Route('/', name: 'app_home', methods: ['GET'])]
    public function index(): Response
    {
        return new Response('Hello');
    }
}
