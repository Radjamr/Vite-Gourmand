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
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

#[Route('/api', name: 'app_api_')]
final class SecurityController extends AbstractController
{
    public function __construct(
        private UserPasswordHasherInterface $passwordHasher,
        private EntityManagerInterface $manager,
        private SerializerInterface $serializer,
        private ValidatorInterface $validator,
        private MailerInterface $mailer
    ) {}

    #[Route('/register', name: 'app_register', methods: ['POST'])]

    public function register(Request $request): JsonResponse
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
        $role = $this->manager->getRepository(Role::class)->findOneBy(['libelle' => 'ROLE_USER']);
        $utilisateur->setRole($role);
        $this->manager->persist($utilisateur);
        $this->manager->flush();

        $email = (new Email())
            ->from('viteetgourmand@example.com')
            ->to($utilisateur->getEmail())
            ->subject('Validation de Compte!')
            ->text('Bienvenue sur Vite et Gourmand!');

        $this->mailer->send($email);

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
