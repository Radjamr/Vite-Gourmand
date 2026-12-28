<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Response;
use App\Entity\{Menu, Regime, Theme, Plat, Allergene, Horaire, Commande, Suivi, Avis};
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;
use MongoDB\Client;

#[Route('/api/employe', name: 'app_employe_')]
final class EmployeController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $manager,
        private MailerInterface $mailer,
        private Client $client
    ) {}
    #[Route('/menu', name: 'creer_menu', methods: ['POST'])]
    public function creerMenu(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $menu = new Menu();
        $menu->setTitre($data['titre']);
        $menu->setNombrePersonneMinimum($data['nombrePersonneMinimum']);
        $menu->setPrixParPersonne($data['prixParPersonne']);
        $menu->setDescription($data['description']);
        $menu->setQuantiteRestante($data['quantiteRestante']);
        $menu->setTheme($this->manager->getRepository(Theme::class)->find($data['themeId']));
        $menu->setRegime($this->manager->getRepository(Regime::class)->find($data['regimeId']));

        foreach ($data['platsIds'] as $platId) {
            $plat = $this->manager->getRepository(Plat::class)->find($platId);
            if ($plat) {
                $menu->addPlat($plat);
            }
        }

        $this->manager->persist($menu);
        $this->manager->flush();

        return new JsonResponse(
            ['message' => 'Menu créé avec succès.'],
            Response::HTTP_CREATED
        );
    }

    #[Route('/menu/{id}', name: 'modifier_menu', methods: ['PUT'])]
    public function modifierMenu(Request $request, int $id): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $menu = $this->manager->getRepository(Menu::class)->find($id);
        if (!$menu) {
            return new JsonResponse(['error' => 'Menu non trouvé.'], Response::HTTP_NOT_FOUND);
        }
        if (isset($data['titre'])) {
            $menu->setTitre($data['titre']);
        }
        if (isset($data['nombrePersonneMinimum'])) {
            $menu->setNombrePersonneMinimum($data['nombrePersonneMinimum']);
        }
        if (isset($data['prixParPersonne'])) {
            $menu->setPrixParPersonne($data['prixParPersonne']);
        }
        if (isset($data['description'])) {
            $menu->setDescription($data['description']);
        }
        if (isset($data['quantiteRestante'])) {
            $menu->setQuantiteRestante($data['quantiteRestante']);
        }

        if (isset($data['themeId'])) {
            $menu->setTheme($this->manager->getRepository(Theme::class)->find($data['themeId']));
        }
        if (isset($data['regimeId'])) {
            $menu->setRegime($this->manager->getRepository(Regime::class)->find($data['regimeId']));
        }
        if (isset($data['platsIds'])) {

            foreach ($menu->getPlats() as $plat) {
                $menu->removePlat($plat);
            }

            foreach ($data['platsIds'] as $platId) {
                $plat = $this->manager->getRepository(Plat::class)->find($platId);
                if ($plat) {
                    $menu->addPlat($plat);
                }
            }
        }


        $this->manager->flush();
        return new JsonResponse(['message' => 'Menu mis à jour avec succès.'], Response::HTTP_OK);
    }

    #[Route('/menu/delete/{id}', name: 'supprimer_menu', methods: ['DELETE'])]
    public function supprimerMenu(Request $request, int $id): JsonResponse
    {
        $menu = $this->manager->getRepository(Menu::class)->find($id);
        if (!$menu) {
            return new JsonResponse(['error' => 'Menu non trouvé.'], Response::HTTP_NOT_FOUND);
        }
        $this->manager->remove($menu);
        $this->manager->flush();

        return new JsonResponse(['message' => 'Menu supprimé avec succès.'], Response::HTTP_OK);
    }

    #[Route('/plat', name: 'creer_plat', methods: ['POST'])]
    public function creerPlat(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $plat = new Plat();
        $plat->setTitrePlat($data['titrePlat']);
        $plat->setLibelle($data['libelle']);
        $plat->setPhoto($data['photo']);

        foreach ($data['allergenesIds'] as $allergeneId) {
            $allergene = $this->manager->getRepository(Allergene::class)->find($allergeneId);
            if ($allergene) {
                $plat->addAllergene($allergene);
            }
        }

        $this->manager->persist($plat);
        $this->manager->flush();

        return new JsonResponse(
            ['message' => 'Plat créé avec succès.'],
            Response::HTTP_CREATED
        );
    }

    #[Route('/plat/{id}', name: 'modifier_plat', methods: ['PUT'])]
    public function modifierPlat(Request $request, int $id): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $plat = $this->manager->getRepository(Plat::class)->find($id);
        if (!$plat) {
            return new JsonResponse(['error' => 'Plat non trouvé.'], Response::HTTP_NOT_FOUND);
        }
        if (isset($data['titrePlat'])) {
            $plat->setTitrePlat($data['titrePlat']);
        }
        if (isset($data['libelle'])) {
            $plat->setLibelle($data['libelle']);
        }
        if (isset($data['photo'])) {
            $plat->setPhoto($data['photo']);
        }
        if (isset($data['allergenesIds'])) {
            foreach ($plat->getAllergenes() as $allergene) {
                $plat->removeAllergene($allergene);
            }
            foreach ($data['allergenesIds'] as $allergeneId) {
                $allergene = $this->manager->getRepository(Allergene::class)->find($allergeneId);
                if ($allergene) {
                    $plat->addAllergene($allergene);
                }
            }
        }

        $this->manager->flush();
        return new JsonResponse(['message' => 'Plat mis à jour avec succès.'], Response::HTTP_OK);
    }


    #[Route('/plat/delete/{id}', name: 'supprimer_plat', methods: ['DELETE'])]
    public function supprimerPlat(Request $request, int $id): JsonResponse
    {
        $plat = $this->manager->getRepository(Plat::class)->find($id);
        if (!$plat) {
            return new JsonResponse(['error' => 'Plat non trouvé.'], Response::HTTP_NOT_FOUND);
        }
        if ($plat->getMenus()->count() > 0) {
            return new JsonResponse(['error' => 'Impossible de supprimer le plat car il est associé à un menu.'], Response::HTTP_BAD_REQUEST);
        }
        $this->manager->remove($plat);
        $this->manager->flush();

        return new JsonResponse(['message' => 'Plat supprimé avec succès.'], Response::HTTP_OK);
    }

    #[Route('/horaires/{id}', name: 'modifier_horaires', methods: ['PUT'])]
    public function modifierHoraires(Request $request, int $id): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $horaire = $this->manager->getRepository(Horaire::class)->find($id);
        if (!$horaire) {
            return new JsonResponse(['error' => 'Horaire non trouvé.'], Response::HTTP_NOT_FOUND);
        }
        if (isset($data['heureOuverture'])) {
            $horaire->setHeureOuverture(new \DateTimeImmutable($data['heureOuverture']));
        }
        if (isset($data['heureFermeture'])) {
            $horaire->setHeureFermeture(new \DateTimeImmutable($data['heureFermeture']));
        }

        $this->manager->flush();
        return new JsonResponse(['message' => 'Horaires mis à jour avec succès.'], Response::HTTP_OK);
    }

    #[Route('/commande', name: 'list_commande', methods: ['GET'])]
    public function listCommande(): JsonResponse
    {
        $commandes = $this->manager->getRepository(Commande::class)->findAll();

        return $this->json($commandes);
    }
    #[Route('/commande/{id}/statut', name: 'statut_commande', methods: ['PUT'])]
    public function statutCommande(int $id, Request $request): JsonResponse
    {
        $commande = $this->manager->getRepository(Commande::class)->find($id);
        if (!$commande) {
            return new JsonResponse(['error' => 'Commande non trouvée.'], JsonResponse::HTTP_NOT_FOUND);
        }
        if ($commande->getSuivis()->last()->getStatut() === 'annulée') {
            return new JsonResponse(['error' => 'Cette commande est déjà annulée.'], JsonResponse::HTTP_BAD_REQUEST);
        }

        $data = json_decode($request->getContent(), true);
        if (!isset($data['statut'])) {
            return new JsonResponse(['error' => 'Le statut est requis.'], JsonResponse::HTTP_BAD_REQUEST);
        }
        if (!in_array($data['statut'], ['en attente', 'accepté', 'en préparation', 'en cours de livraison', 'livré', 'en attente du retour de matériel', 'terminée', 'annulée'])) {
            return new JsonResponse(['error' => 'Statut invalide.'], JsonResponse::HTTP_BAD_REQUEST);
        }
        if ($data['statut'] === 'annulée') {
            if (!isset($data['motif'])) {
                return new JsonResponse(['error' => 'Le motif est obligatoire pour une annulation'], JsonResponse::HTTP_BAD_REQUEST);
            }
            if (!isset($data['modeContact'])) {
                return new JsonResponse(['error' => 'Le mode de contact est obligatoire pour une annulation'], JsonResponse::HTTP_BAD_REQUEST);
            }
        }

        $suivi = new Suivi();
        $suivi->setCommande($commande);
        $suivi->setStatut($data['statut']);
        $suivi->setDateHeure(new \DateTimeImmutable());
        if ($data['statut'] === 'annulée') {
            $suivi->setMotif($data['motif']);
            $suivi->setModeContact($data['modeContact']);
            $menu = $commande->getMenu();
            $menu->setQuantiteRestante($menu->getQuantiteRestante() + 1);
        }

        $this->manager->persist($suivi);
        $this->manager->flush();
        if ($data['statut'] === 'terminée') {
            $email = (new Email())
                ->from('viteetgourmand@example.com')
                ->to($commande->getUtilisateur()->getEmail())
                ->subject('Votre commande est terminée')
                ->text('Votre commande (' . $commande->getNumeroCommande() . ') est maintenant terminée. Merci pour votre confiance !
                Vous pouvez laisser un avis sur votre expérience en visitant notre site web.');
            $this->mailer->send($email);
        }
        if ($data['statut'] === 'en attente du retour de matériel') {
            $email = (new Email())
                ->from('viteetgourmand@example.com')
                ->to($commande->getUtilisateur()->getEmail())
                ->subject('Retour de matériel')
                ->text('Votre commande (' . $commande->getNumeroCommande() . ') est maintenant en attente du retour de matériel. Merci de nous retourner le matériel utilisé pour votre commande.
                Vous avez un délai de 10 jours ouvrés pour nous retourner le matériel, sinon 600€ seront facturés.
                Vous pouvez nous contacter pour toute question ou assistance.');
            $this->mailer->send($email);
        }
        if ($data['statut'] === 'annulée') {
            $email = (new Email())
                ->from('viteetgourmand@example.com')
                ->to($commande->getUtilisateur()->getEmail())
                ->subject('Confirmation de votre annulation de commande')
                ->text('Suite à notre échange par (' . $data['modeContact'] . '), votre commande (' . $commande->getNumeroCommande() . ') a été annulée avec succès.
            Motif de l\'annulation : ' . $data['motif'] . '.');
            $this->mailer->send($email);
            $this->client->selectCollection('vite_gourmand', 'commandes')->deleteOne(
                ['commandeId' => $commande->getId()],
            );
        }

        return new JsonResponse(['message' => 'Statut de la commande mis à jour avec succès.'], JsonResponse::HTTP_OK);
    }

    #[Route('/commande/{id}', name: 'modifiercommande', methods: ['PUT'])]
    public function modifierCommande(int $id, Request $request): JsonResponse
    {
        $commande = $this->manager->getRepository(Commande::class)->find($id);
        if (!$commande) {
            return new JsonResponse(['error' => 'Commande non trouvée.'], JsonResponse::HTTP_NOT_FOUND);
        }
        if ($commande->getSuivis()->last()->getStatut() === 'annulée') {
            return new JsonResponse(['error' => 'Cette commande est déjà annulée.'], JsonResponse::HTTP_BAD_REQUEST);
        }
        $data = json_decode($request->getContent(), true);
        if (!isset($data['motif'])) {
            return new JsonResponse(['error' => 'Le motif est obligatoire pour une modification.'], JsonResponse::HTTP_BAD_REQUEST);
        }
        if (!isset($data['modeContact'])) {

            return new JsonResponse(['error' => 'Le mode de contact est obligatoire pour une modification.'], JsonResponse::HTTP_BAD_REQUEST);
        }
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
        $suivi = new Suivi();
        $suivi->setCommande($commande);
        $suivi->setStatut($commande->getSuivis()->last()->getStatut());
        $suivi->setDateHeure(new \DateTimeImmutable());
        $suivi->setMotif($data['motif']);
        $suivi->setModeContact($data['modeContact']);
        $this->manager->persist($suivi);

        $this->manager->flush();

        $this->client->selectCollection('vite_gourmand', 'commandes')->updateOne(
            ['commandeId' => $commande->getId()],
            ['$set' => ['prixMenu' => (float)$commande->getPrixMenu()]],
        );
        $email = (new Email())
            ->from('viteetgourmand@example.com')
            ->to($commande->getUtilisateur()->getEmail())
            ->subject('Confirmation de votre modification de commande')
            ->text('Suite à notre échange par (' . $data['modeContact'] . '), votre commande (' . $commande->getNumeroCommande() . ') a été modifiée avec succès.
            Motif de la modification : ' . $data['motif'] . '.');
        $this->mailer->send($email);
        return new JsonResponse(['message' => 'Commande modifiée avec succès.'], JsonResponse::HTTP_OK);
    }
    #[Route('/avis', name: 'list_avis', methods: ['GET'])]
    public function listAvis(): JsonResponse
    {
        $avis = $this->manager->getRepository(Avis::class)->findBy(['statut' => 'en attente']);

        return $this->json($avis);
    }
    #[Route('/avis/{id}/statut', name: 'statut_avis', methods: ['PUT'])]
    public function statutAvis(int $id, Request $request): JsonResponse
    {
        $avis = $this->manager->getRepository(Avis::class)->find($id);
        if (!$avis) {
            return new JsonResponse(['error' => 'Avis non trouvé.'], JsonResponse::HTTP_NOT_FOUND);
        }
        $data = json_decode($request->getContent(), true);
        if (!isset($data['statut'])) {
            return new JsonResponse(['error' => 'Le statut est requis.'], JsonResponse::HTTP_BAD_REQUEST);
        }
        if (!in_array($data['statut'], ['validé', 'refusé'])) {
            return new JsonResponse(['error' => 'Statut invalide.'], JsonResponse::HTTP_BAD_REQUEST);
        }
        $avis->setStatut($data['statut']);

        $this->manager->flush();

        return new JsonResponse(['message' => 'Statut de l\'avis mis à jour avec succès.'], JsonResponse::HTTP_OK);
    }
}
