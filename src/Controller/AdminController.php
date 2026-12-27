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
use App\Entity\{Utilisateur, Role};
use Symfony\Component\HttpFoundation\{Request, Response};
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;
use MongoDB\Client;

#[Route('/api/admin', name: 'app_admin_')]
final class AdminController extends AbstractController
{
    public function __construct(
        private UserPasswordHasherInterface $passwordHasher,
        private EntityManagerInterface $manager,
        private SerializerInterface $serializer,
        private ValidatorInterface $validator,
        private MailerInterface $mailer,
        private Client $client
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

        $email = (new Email())
            ->from('viteetgourmand@example.com')
            ->to($utilisateur->getEmail())
            ->subject('Confirmation de votre compte')
            ->text('Votre compte a été créé avec succès. Vos accés sont donnés à votre employeur.');
        $this->mailer->send($email);

        return new JsonResponse(
            ['utilisateur'  => $utilisateur->getUserIdentifier(), 'apiToken' => $utilisateur->getApiToken(), 'roles' => $utilisateur->getRoles()],
            Response::HTTP_CREATED
        );
    }

    #[Route('/employe/{id}', name: 'modifier_employe', methods: ['PUT'])]
    public function modifierEmploye(Request $request, int $id): JsonResponse
    {
        $utilisateur = $this->manager->getRepository(Utilisateur::class)->findOneBy(['id' => $id]);
        if (!$utilisateur) {
            return new JsonResponse(['error' => 'Utilisateur non trouvé.'], Response::HTTP_NOT_FOUND);
        }
        if ($utilisateur->getRole()->getLibelle() !== 'ROLE_EMPLOYE') {
            return new JsonResponse(['error' => 'L\'utilisateur n\'est pas un employé.'], Response::HTTP_BAD_REQUEST);
        }
        $data = json_decode($request->getContent(), true);
        $utilisateur->setActif($data['actif']);

        $this->manager->flush();
        return new JsonResponse(['message' => 'Statut de l\'employé mis à jour avec succès.'], Response::HTTP_OK);
    }
    #[Route('/stats', name: 'stats', methods: ['GET'])]
    public function stats(Request $request): JsonResponse
    {
        $menu = $request->query->get('menu');
        $debut = $request->query->get('debut');
        $fin = $request->query->get('fin');
        $filtre = [];
        if (isset($menu)) {
            $filtre['menuTitre'] = $menu;
        }
        if (isset($debut)) {
            $filtre['dateCommande']['$gte'] = $debut;
        }
        if (isset($fin)) {
            $filtre['dateCommande']['$lte'] = $fin;
        }
        $resultat = $this->client->selectCollection('vite_gourmand', 'commandes')
            ->aggregate([
                ['$match' => (object) $filtre],
                ['$group' => [
                    '_id' => '$menuTitre',
                    'nombreCommandes' => ['$sum' => 1],
                    'chiffreAffaires' => ['$sum' => '$prixMenu'],
                ]],
            ])
            ->toArray();
        return $this->json($resultat);
    }
}
