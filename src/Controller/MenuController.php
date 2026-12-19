<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\MenuRepository;

#[Route('/api/menu', name: 'app_menu_')]
final class MenuController extends AbstractController
{
    #[Route('/list', name: 'list', methods: ['GET'])]
    public function list(MenuRepository $menuRepository): JsonResponse
    {
        $menu = $menuRepository->findAll();

        return $this->json($menu);
    }
}
