<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Interface\Http\TestHello;

final class TestController extends AbstractController
{
    #[Route('/test', name: 'app_test')]


    public function index(): Response
    {
        $hello = new TestHello();
        return new Response($hello->say());
    }
}
