<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Attribute\Route;
use App\Entity\{Utilisateur, Role};
use Symfony\Component\HttpFoundation\{Request, Response, JsonResponse};
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Serializer\Normalizer\AbstractNormalizer;

#[Route('/api', name: 'app_api_')]
final class SecurityController extends AbstractController
{
    public function __construct(
        private UserPasswordHasherInterface $passwordHasher,
        private EntityManagerInterface $manager,
        private SerializerInterface $serializer
    ) {}

    #[Route('/register', name: 'app_register', methods: ['POST'])]

    public function register(Request $request): JsonResponse
    {
        $utilisateur = $this->serializer->deserialize($request->getContent(), Utilisateur::class, 'json');
        $data = json_decode($request->getContent(), true);
        $utilisateur->setPassword($this->passwordHasher->hashPassword($utilisateur, $data['password']));

        $role = $this->manager->getRepository(Role::class)->findOneBy(['libelle' => 'ROLE_USER']);
        $utilisateur->setRole($role);
        $this->manager->persist($utilisateur);
        $this->manager->flush();

        return new JsonResponse(
            ['utilisateur'  => $utilisateur->getUserIdentifier(), 'apiToken' => $utilisateur->getApiToken(), 'roles' => $utilisateur->getRoles()],
            Response::HTTP_CREATED
        );
    }

    #[Route('/login', name: 'app_login', methods: ['POST'])]
    public function login(#[CurrentUser] ?Utilisateur $utilisateur): JsonResponse

    {
        if (null === $utilisateur) {
            return new JsonResponse(['message' => 'Missing credentials'], Response::HTTP_UNAUTHORIZED);
        }

        return new JsonResponse([
            'user'  => $utilisateur->getUserIdentifier(),
            'apiToken' => $utilisateur->getApiToken(),
            'roles' => $utilisateur->getRoles(),
        ]);
    }
    #[Route('/account/me', name: 'app_me', methods: ['GET'])]
    public function me(): JsonResponse
    {
        $utilisateur = $this->getUser();
        $response = $this->serializer->serialize($utilisateur, 'json');

        return new JsonResponse($response, Response::HTTP_OK, [], true);
    }

    #[Route('/account/edit', name: 'app_edit', methods: ['PUT'])]
    public function edit(Request $request): JsonResponse
    {
        $utilisateur = $this->serializer->deserialize(
            $request->getContent(),
            Utilisateur::class,
            'json',
            [AbstractNormalizer::OBJECT_TO_POPULATE => $this->getUser()],
        );

        if (isset($request->toArray()['password'])) {
            $utilisateur->setPassword($this->passwordHasher->hashPassword($utilisateur, $utilisateur->getPassword()));
        }

        $this->manager->flush();

        return new JsonResponse(null, Response::HTTP_NO_CONTENT);
    }
}
