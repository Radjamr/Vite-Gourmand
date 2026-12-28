<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;
use App\Entity\{Commande, Menu, Utilisateur, Suivi, Avis};
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use MongoDB\Client;

#[Route('/api/commande', name: 'app_commande_')]
final class CommandeController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $manager,
        private MailerInterface $mailer,
        private Client $client
    ) {}

    #[Route('/creer', name: 'creer_commande', methods: ['POST'])]
    public function creer(Request $request, #[CurrentUser] Utilisateur $utilisateur): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        // Logique pour créer une commande avec les données reçues
        $menu = $this->manager->getRepository(Menu::class)->find($data['menuId']);
        if (!$menu) {
            return new JsonResponse(['error' => 'Menu non trouvé.'], Response::HTTP_NOT_FOUND);
        }

        if ($data['nombrePersonne'] < $menu->getNombrePersonneMinimum()) {
            return new JsonResponse(['error' => 'Pas assez de personnes pour ce menu.'], Response::HTTP_BAD_REQUEST);
        }

        if ($menu->getQuantiteRestante() <= 0) {
            return new JsonResponse(['error' => 'Pas assez de stock pour ce Menu.'], Response::HTTP_BAD_REQUEST);
        }


        $commande = new Commande();
        $commande->setMenu($menu);
        $commande->setUtilisateur($utilisateur);
        $commande->setNombrePersonne($data['nombrePersonne']);
        $commande->setDateprestation(new \DateTimeImmutable($data['dateprestation']));
        $commande->setHeureLivraison(new \DateTimeImmutable($data['heureLivraison']));
        $commande->setDateCommande(new \DateTimeImmutable());
        $commande->setPretMateriel(false);
        $commande->setRestitutionMateriel(false);
        $commande->setAdressePrestation($data['adressePrestation']);
        $commande->setVillePrestation($data['villePrestation']);
        $commande->setDistanceKm($data['distanceKm']);
        $commande->setNumeroCommande(uniqid('CMD-'));
        $prixMenu = $menu->getPrixParPersonne() * $data['nombrePersonne'];
        if ($data['nombrePersonne'] >= $menu->getNombrePersonneMinimum() + 5) {
            $prixMenu *= 0.9; // Appliquer une réduction de 10%
        }

        $commande->setPrixMenu($prixMenu);

        if ($data['villePrestation'] !== 'Bordeaux') {
            $prixLivraison = 5 + $data['distanceKm'] * 0.59;
        } else {
            $prixLivraison = 0;
        }
        $commande->setPrixLivraison($prixLivraison);

        $this->manager->persist($commande);

        $suivi = new Suivi();
        $suivi->setCommande($commande);
        $suivi->setStatut('en attente');
        $suivi->setDateHeure(new \DateTimeImmutable());

        $this->manager->persist($suivi);

        $menu->setQuantiteRestante($menu->getQuantiteRestante() - 1);


        $this->manager->flush();

        $this->client->selectCollection('vite_gourmand', 'commandes')->insertOne([
            'menuId' => $menu->getId(),
            'menuTitre' => $menu->getTitre(),
            'prixMenu' => $prixMenu,
            'dateCommande' => $commande->getDateCommande()->format('Y-m-d'),
            'commandeId' => $commande->getId(),
        ]);

        $email = (new Email())
            ->from('viteetgourmand@example.com')
            ->to($utilisateur->getEmail())
            ->subject('Confirmation de votre commande')
            ->text('Votre commande (' . $commande->getNumeroCommande() . ') a été créée avec succès.');
        $this->mailer->send($email);

        return new JsonResponse(
            ['message' => 'Commande créée avec succès.'],
            JsonResponse::HTTP_CREATED
        );
    }
    #[Route('/mes-commandes', name: 'mes_commandes', methods: ['GET'])]
    public function mesCommandes(#[CurrentUser] Utilisateur $utilisateur): JsonResponse
    {
        $commandes = $this->manager->getRepository(Commande::class)->findBy(['utilisateur' => $utilisateur]);

        return $this->json($commandes);
    }

    #[Route('/annuler/{id}', name: 'annuler_commande', methods: ['PUT'])]
    public function annulerCommande(int $id, #[CurrentUser] Utilisateur $utilisateur): JsonResponse
    {
        $commande = $this->manager->getRepository(Commande::class)->find($id);
        if (!$commande) {
            return new JsonResponse(['error' => 'Commande non trouvée.'], JsonResponse::HTTP_NOT_FOUND);
        }
        if ($commande->getUtilisateur() !== $utilisateur) {
            return new JsonResponse(['error' => 'Vous n\'êtes pas autorisé à annuler cette commande.'], JsonResponse::HTTP_FORBIDDEN);
        }
        if ($commande->getSuivis()->last()->getStatut() === 'annulée') {
            return new JsonResponse(['error' => 'Votre commande est déjà annulée.'], JsonResponse::HTTP_BAD_REQUEST);
        }

        if ($commande->getSuivis()->last()->getStatut() !== 'en attente') {
            return new JsonResponse(['error' => 'Votre commande a déjà été acceptée, elle ne peut plus être annulée.'], JsonResponse::HTTP_BAD_REQUEST);
        }


        $suivi = new Suivi();
        $suivi->setCommande($commande);
        $suivi->setStatut('annulée');
        $suivi->setDateHeure(new \DateTimeImmutable());

        $this->manager->persist($suivi);

        $menu = $commande->getMenu();
        $menu->setQuantiteRestante($menu->getQuantiteRestante() + 1);

        $this->manager->flush();

        $this->client->selectCollection('vite_gourmand', 'commandes')->deleteOne(
            ['commandeId' => $commande->getId()],
        );

        return new JsonResponse(['message' => 'Commande annulée avec succès.'], JsonResponse::HTTP_OK);
    }

    #[Route('/modifier-commandes/{id}', name: 'modifier_commande', methods: ['PUT'])]
    public function modifierCommande(int $id, Request $request, #[CurrentUser] Utilisateur $utilisateur): JsonResponse
    {
        $commande = $this->manager->getRepository(Commande::class)->find($id);
        if (!$commande) {
            return new JsonResponse(['error' => 'Commande non trouvée.'], JsonResponse::HTTP_NOT_FOUND);
        }
        if ($commande->getUtilisateur() !== $utilisateur) {
            return new JsonResponse(['error' => 'Vous n\'êtes pas autorisé à modifier cette commande.'], JsonResponse::HTTP_FORBIDDEN);
        }
        if ($commande->getSuivis()->last()->getStatut() === 'annulée') {
            return new JsonResponse(['error' => 'Votre commande est déjà annulée, elle ne peut pas être modifiée.'], JsonResponse::HTTP_BAD_REQUEST);
        }

        if ($commande->getSuivis()->last()->getStatut() !== 'en attente') {
            return new JsonResponse(['error' => 'Votre commande a déjà été acceptée, elle ne peut pas être modifiée.'], JsonResponse::HTTP_BAD_REQUEST);
        }

        $data = json_decode($request->getContent(), true);
        if (isset($data['dateprestation'])) {
            $commande->setDatePrestation(new \DateTimeImmutable($data['dateprestation']));
        }
        if (isset($data['heureLivraison'])) {
            $commande->setHeureLivraison(new \DateTimeImmutable($data['heureLivraison']));
        }
        if (isset($data['adressePrestation'])) {
            $commande->setAdressePrestation($data['adressePrestation']);
        }
        if (isset($data['villePrestation'])) {
            $commande->setVillePrestation($data['villePrestation']);
        }
        if (isset($data['distanceKm'])) {
            $commande->setDistanceKm($data['distanceKm']);
        }

        $menu = $commande->getMenu();
        if (isset($data['nombrePersonne'])) {
            if ($data['nombrePersonne'] < $menu->getNombrePersonneMinimum()) {
                return new JsonResponse(['error' => 'Pas assez de personnes pour ce menu.'], Response::HTTP_BAD_REQUEST);
            }
            $commande->setNombrePersonne($data['nombrePersonne']);
        }

        $prixMenu = $menu->getPrixParPersonne() * $commande->getNombrePersonne();
        if ($commande->getNombrePersonne() >= $menu->getNombrePersonneMinimum() + 5) {
            $prixMenu *= 0.9; // Appliquer une réduction de 10%
        }
        $commande->setPrixMenu($prixMenu);

        if ($commande->getVillePrestation() !== 'Bordeaux') {
            $prixLivraison = 5 + $commande->getDistanceKm() * 0.59;
        } else {
            $prixLivraison = 0;
        }
        $commande->setPrixLivraison($prixLivraison);

        $this->manager->flush();

        $this->client->selectCollection('vite_gourmand', 'commandes')->updateOne(
            ['commandeId' => $commande->getId()],
            ['$set' => ['prixMenu' => (float)$commande->getPrixMenu()]],
        );

        return new JsonResponse(['message' => 'Commande modifiée avec succès.'], JsonResponse::HTTP_OK);
    }
    #[Route('/avis/{id}', name: 'avis_commande', methods: ['POST'])]
    public function ajouterAvis(int $id, Request $request, #[CurrentUser] Utilisateur $utilisateur): JsonResponse
    {
        $commande = $this->manager->getRepository(Commande::class)->find($id);
        if (!$commande) {
            return new JsonResponse(['error' => 'Commande non trouvée.'], JsonResponse::HTTP_NOT_FOUND);
        }
        if ($commande->getUtilisateur() !== $utilisateur) {
            return new JsonResponse(['error' => 'Vous n\'êtes pas autorisé à donner un avis pour cette commande.'], JsonResponse::HTTP_FORBIDDEN);
        }
        if ($commande->getSuivis()->last()->getStatut() !== 'terminée') {
            return new JsonResponse(['error' => 'La commande n\'est pas encore terminée.'], JsonResponse::HTTP_BAD_REQUEST);
        }
        $avis = $this->manager->getRepository(Avis::class)->findOneBy(['commande' => $commande]);

        if ($avis) {
            return new JsonResponse(['error' => 'Vous avez déjà donné un avis pour cette commande.'], JsonResponse::HTTP_BAD_REQUEST);
        }

        $data = json_decode($request->getContent(), true);
        if (!isset($data['note'])) {
            return new JsonResponse(['error' => 'La note est requise.'], JsonResponse::HTTP_BAD_REQUEST);
        }
        if (!($data['note'] >= 1 && $data['note'] <= 5)) {
            return new JsonResponse(['error' => 'La note est requise et doit être comprise entre 1 et 5.'], JsonResponse::HTTP_BAD_REQUEST);
        }
        if (!isset($data['description'])) {
            return new JsonResponse(['error' => 'Le commentaire est requis.'], JsonResponse::HTTP_BAD_REQUEST);
        }

        $avis = new Avis();
        $avis->setNote($data['note']);
        $avis->setDescription($data['description']);
        $avis->setStatut('en attente');
        $avis->setUtilisateur($utilisateur);
        $avis->setCommande($commande);

        $this->manager->persist($avis);
        $this->manager->flush();

        return new JsonResponse(['message' => 'Avis ajouté avec succès.'], JsonResponse::HTTP_CREATED);
    }
}
