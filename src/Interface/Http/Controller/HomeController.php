<?php

// src/Interface/Http/Controller/HomeController.php
namespace Interface\Http\Controller;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

class HomeController
{
    #[Route('/', name: 'home')]
    public function __invoke(): JsonResponse
    {
        return new JsonResponse(['message' => 'API elliot.cat en funcionament.']);
    }
}
