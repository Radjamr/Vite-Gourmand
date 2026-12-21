<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\HoraireRepository;



#[Route('/api/horaires', name: 'app_horaires_')]
final class HorairesController extends AbstractController
{
    #[Route('/ouverture', name: 'ouverture', methods: ['GET'])]
    public function ouverture(HoraireRepository $horairesRepository): JsonResponse
    {
        $horaires = $horairesRepository->findAll();

        return $this->json($horaires);
    }
}
