<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Response;


#[Route('/api/employe', name: 'app_employe_')]
final class EmployeController extends AbstractController
{
    #[Route('/menu', name: 'creer_menu', methods: ['POST'])]
    public function menu(): JsonResponse
    {

        return new JsonResponse(
            ['message' => 'Menu créé avec succès.'],
            Response::HTTP_CREATED
        );
    }
}
