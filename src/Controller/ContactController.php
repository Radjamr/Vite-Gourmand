<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\JsonResponse;

#[Route('/api/contact', name: 'app_contact_')]
final class ContactController extends AbstractController
{
    #[Route('/contacter', name: 'contacter', methods: ['POST'])]
    public function contacter(): JsonResponse
    {
        return new JsonResponse(['message' => 'Votre message a bien été envoyé.'], Response::HTTP_OK);
    }
}
