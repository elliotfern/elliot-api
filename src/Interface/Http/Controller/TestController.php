<?php

// src/Interface/Http/Controller/TestController.php
namespace Interface\Http\Controller;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class TestController
{
    #[Route('/test', name: 'test')]
    public function __invoke(): Response
    {
        return new Response('Test route OK');
    }
}
