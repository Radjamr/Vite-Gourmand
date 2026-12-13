<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Symfony\Component\Validator\Constraints as Assert;
use App\Entity\Utilisateur;
use App\Entity\Role;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;


#[Route('/api/admin', name: 'app_admin_')]
final class AdminController extends AbstractController
{
    public function __construct(
        private UserPasswordHasherInterface $passwordHasher,
        private EntityManagerInterface $manager,
        private SerializerInterface $serializer,
        private ValidatorInterface $validator
    ) {}

    #[Route('/employe', name: 'creer_employe', methods: ['POST'])]
    public function creerEmploye(Request $request): JsonResponse
    {
        $utilisateur = $this->serializer->deserialize($request->getContent(), Utilisateur::class, 'json');
        $data = json_decode($request->getContent(), true);
        $violations = $this->validator->validate(
            $data['password'],
            [
                new Assert\Length(min: 10, minMessage: 'Le mot de passe est trop court.'),
                new Assert\Regex(pattern: '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^a-zA-Z\d]).{10,}$/', message: 'Le mot de passe doit contenir au moins 10 caractères, dont une majuscule, une minuscule, un chiffre et un caractère spécial.'),
            ]
        );
        if (count($violations) > 0) {
            $erreurs = [];
            foreach ($violations as $violation) {
                $erreurs[] = $violation->getMessage();
            }
            return new JsonResponse(['errors' => $erreurs], Response::HTTP_BAD_REQUEST);
        }
        $utilisateur->setPassword($this->passwordHasher->hashPassword($utilisateur, $data['password']));
        $role = $this->manager->getRepository(Role::class)->findOneBy(['libelle' => 'ROLE_EMPLOYE']);
        $utilisateur->setRole($role);
        $this->manager->persist($utilisateur);
        $this->manager->flush();

        return new JsonResponse(
            ['utilisateur'  => $utilisateur->getUserIdentifier(), 'apiToken' => $utilisateur->getApiToken(), 'roles' => $utilisateur->getRoles()],
            Response::HTTP_CREATED
        );
    }
}
