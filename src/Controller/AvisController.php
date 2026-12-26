<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use App\Entity\Avis;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Response;

#[Route('/api/avis', name: 'app_avis_')]
final class AvisController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $manager,
    ) {}
    #[Route('/list', name: 'list_avis', methods: ['GET'])]
    public function listAvis(): JsonResponse
    {
        $avis = $this->manager->getRepository(Avis::class)->findBy(['statut' => 'validé']);
        $avisPublics = [];
        foreach ($avis as $unavis) {
            $avisPublics[] = ['note' => $unavis->getNote(), 'description' => $unavis->getDescription(), 'prenom' => $unavis->getUtilisateur()->getPrenom()];
        }
        return new JsonResponse(['avis' => $avisPublics], Response::HTTP_OK);
    }
}
