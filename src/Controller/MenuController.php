<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\MenuRepository;
use Symfony\Component\HttpFoundation\Response;

#[Route('/api/menu', name: 'app_menu_')]
final class MenuController extends AbstractController
{
    #[Route('/list', name: 'list', methods: ['GET'])]
    public function list(MenuRepository $menuRepository): JsonResponse
    {
        $menu = $menuRepository->findAll();

        return $this->json($menu);
    }

    #[Route('/{id}', name: 'id', methods: ['GET'])]
    public function id(MenuRepository $menuRepository, int $id): JsonResponse
    {
        $menu = $menuRepository->find($id);
        if (!$menu) {
            return new JsonResponse(['error' => 'Menu non trouvé.'], Response::HTTP_NOT_FOUND);
        }

        return $this->json($menu);
    }
}
