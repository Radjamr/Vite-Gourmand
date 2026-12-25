<?php

namespace App\DataFixtures;


use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Entity\Role;
use App\Entity\Allergene;
use App\Entity\Theme;
use App\Entity\Regime;
use App\Entity\Menu;
use App\Entity\Plat;
use App\Entity\Horaire;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use App\Entity\Utilisateur;
use App\Entity\Commande;
use App\Entity\Suivi;
use App\Entity\Avis;

class AppFixtures extends Fixture
{
    public function __construct(private UserPasswordHasherInterface $hasher) {}
    public function load(ObjectManager $manager): void
    {
        // Creer les roles (un pour chaque role)
        // $product = new Product();
        // $product->setName('Product 1');
        // $manager->persist($product);
        $admin = new Role();
        $admin->setLibelle('ROLE_ADMIN');
        $manager->persist($admin);

        $employe = new Role();
        $employe->setLibelle('ROLE_EMPLOYE');
        $manager->persist($employe);

        $user = new Role();
        $user->setLibelle('ROLE_USER');
        $manager->persist($user);

        $jose = new Utilisateur();
        $jose->setEmail('admin@viteetgourmand.com');
        $jose->setNom('Dupont');
        $jose->setPrenom('José');
        $jose->setTelephone('0565667328');
        $jose->setAdressePostale('5 rue de la rue, 33000');
        $jose->setVille('Bordeaux');
        $jose->setPays('France');
        $jose->setRole($admin);
        $jose->setPassword($this->hasher->hashPassword($jose, 'Admin1234!'));
        $manager->persist($jose);

        $bruno = new Utilisateur();
        $bruno->setEmail('employe@viteetgourmand.com');
        $bruno->setNom('Richard');
        $bruno->setPrenom('Bruno');
        $bruno->setTelephone('0565667328');
        $bruno->setAdressePostale('5 rue de la rue, 33000');
        $bruno->setVille('Bordeaux');
        $bruno->setPays('France');
        $bruno->setRole($employe);
        $bruno->setPassword($this->hasher->hashPassword($bruno, 'Employe1234!'));
        $manager->persist($bruno);

        $justine = new Utilisateur();
        $justine->setEmail('justine@example.com');
        $justine->setNom('Claire');
        $justine->setPrenom('Justine');
        $justine->setTelephone('0683930293');
        $justine->setAdressePostale('45 rue des Framboises, 33000');
        $justine->setVille('Bordeaux');
        $justine->setPays('France');
        $justine->setRole($user);
        $justine->setPassword($this->hasher->hashPassword($justine, 'Client1234!'));
        $manager->persist($justine);

        $christophe = new Utilisateur();
        $christophe->setEmail('christophe@example.com');
        $christophe->setNom('Martin');
        $christophe->setPrenom('Christophe');
        $christophe->setTelephone('0712345678');
        $christophe->setAdressePostale('124 chemin de la Paix, 33000');
        $christophe->setVille('Bordeaux');
        $christophe->setPays('France');
        $christophe->setRole($user);
        $christophe->setPassword($this->hasher->hashPassword($christophe, 'Client12345!'));
        $manager->persist($christophe);

        $noel = new Theme();
        $noel->setLibelle('Noël');
        $manager->persist($noel);

        $nordique = new Theme();
        $nordique->setLibelle('Nordique');
        $manager->persist($nordique);

        $elegance = new Theme();
        $elegance->setLibelle('Cocktail Elegance');
        $manager->persist($elegance);

        $gourmand = new Theme();
        $gourmand->setLibelle('Apéritif Gourmand');
        $manager->persist($gourmand);

        $vegan = new Regime();
        $vegan->setLibelle('Vegan');
        $manager->persist($vegan);

        $halal = new Regime();
        $halal->setLibelle('Halal');
        $manager->persist($halal);

        $sansgluten = new Regime();
        $sansgluten->setLibelle('Sans Gluten');
        $manager->persist($sansgluten);


        $gluten = new Allergene();
        $gluten->setLibelle('Gluten');
        $manager->persist($gluten);

        $lait = new Allergene();
        $lait->setLibelle('Lait');
        $manager->persist($lait);

        $oeufs = new Allergene();
        $oeufs->setLibelle('Oeufs');
        $manager->persist($oeufs);

        $arachides = new Allergene();
        $arachides->setLibelle('Arachides');
        $manager->persist($arachides);

        $poisson = new Allergene();
        $poisson->setLibelle('Poisson');
        $manager->persist($poisson);

        $sesame = new Allergene();
        $sesame->setLibelle('Sésame');
        $manager->persist($sesame);

        $moutard = new Allergene();
        $moutard->setLibelle('Moutarde');
        $manager->persist($moutard);

        $crustace = new Allergene();
        $crustace->setLibelle('Crustacés');
        $manager->persist($crustace);

        $sulfites = new Allergene();
        $sulfites->setLibelle('Sulfites');
        $manager->persist($sulfites);

        $lundi = new Horaire();
        $lundi->setJour('Lundi');
        $lundi->setHeureOuverture(new \DateTimeImmutable('09:00'));
        $lundi->setHeureFermeture(new \DateTimeImmutable('19:00'));
        $manager->persist($lundi);

        $mardi = new Horaire();
        $mardi->setJour('Mardi');
        $mardi->setHeureOuverture(new \DateTimeImmutable('09:00'));
        $mardi->setHeureFermeture(new \DateTimeImmutable('19:00'));
        $manager->persist($mardi);

        $mercredi = new Horaire();
        $mercredi->setJour('Mercredi');
        $mercredi->setHeureOuverture(new \DateTimeImmutable('09:00'));
        $mercredi->setHeureFermeture(new \DateTimeImmutable('19:00'));
        $manager->persist($mercredi);

        $jeudi = new Horaire();
        $jeudi->setJour('Jeudi');
        $jeudi->setHeureOuverture(new \DateTimeImmutable('09:00'));
        $jeudi->setHeureFermeture(new \DateTimeImmutable('19:00'));
        $manager->persist($jeudi);

        $vendredi = new Horaire();
        $vendredi->setJour('Vendredi');
        $vendredi->setHeureOuverture(new \DateTimeImmutable('09:00'));
        $vendredi->setHeureFermeture(new \DateTimeImmutable('19:00'));
        $manager->persist($vendredi);

        $samedi = new Horaire();
        $samedi->setJour('Samedi');
        $samedi->setHeureOuverture(new \DateTimeImmutable('09:00'));
        $samedi->setHeureFermeture(new \DateTimeImmutable('19:00'));
        $manager->persist($samedi);

        $dimanche = new Horaire();
        $dimanche->setJour('Dimanche');
        $dimanche->setHeureOuverture(new \DateTimeImmutable('09:00'));
        $dimanche->setHeureFermeture(new \DateTimeImmutable('19:00'));
        $manager->persist($dimanche);

        $plat1 = new Plat();
        $plat1->setTitrePlat('Salade de magret');
        $plat1->setLibelle('Entrée');
        $plat1->setPhoto('salade.jpg');
        $plat1->addAllergene($sesame);
        $manager->persist($plat1);

        $plat2 = new Plat();
        $plat2->setTitrePlat('Foie Gras');
        $plat2->setLibelle('Plat');
        $plat2->setPhoto('Foie_Gras.jpg');
        $plat2->addAllergene($sulfites);
        $manager->persist($plat2);

        $plat3 = new Plat();
        $plat3->setTitrePlat('Tiramisù');
        $plat3->setLibelle('Dessert');
        $plat3->setPhoto('Tiramisu.jpg');
        $plat3->addAllergene($oeufs);
        $plat3->addAllergene($lait);
        $plat3->addAllergene($gluten);
        $manager->persist($plat3);

        $plat4 = new Plat();
        $plat4->setTitrePlat('Saumon Fumé');
        $plat4->setLibelle('Entrée');
        $plat4->setPhoto('saumon.jpg');
        $plat4->addAllergene($poisson);
        $manager->persist($plat4);

        $plat5 = new Plat();
        $plat5->setTitrePlat('Blinis à l\'aneth');
        $plat5->setLibelle('Plat');
        $plat5->setPhoto('Blinis.jpg');
        $plat5->addAllergene($gluten);
        $plat5->addAllergene($lait);
        $plat5->addAllergene($oeufs);
        $manager->persist($plat5);

        $plat6 = new Plat();
        $plat6->setTitrePlat('Toasts garnis');
        $plat6->setLibelle('Entrée');
        $plat6->setPhoto('Toasts.jpg');
        $plat6->addAllergene($gluten);
        $manager->persist($plat6);

        $plat7 = new Plat();
        $plat7->setTitrePlat('planche de charcuterie');
        $plat7->setLibelle('Plat');
        $plat7->setPhoto('charcuterie.jpg');
        $manager->persist($plat7);

        $plat8 = new Plat();
        $plat8->setTitrePlat('verrines colorées');
        $plat8->setLibelle('Entrée');
        $plat8->setPhoto('verrines.jpg');
        $plat8->addAllergene($lait);
        $manager->persist($plat8);

        $plat9 = new Plat();
        $plat9->setTitrePlat('Bouchées raffinées');
        $plat9->setLibelle('Plat');
        $plat9->setPhoto('bouchees.jpg');
        $plat9->addAllergene($oeufs);
        $plat9->addAllergene($sesame);
        $manager->persist($plat9);

        $menu1 = new Menu();
        $menu1->addPlat($plat1);
        $menu1->addPlat($plat2);
        $menu1->addPlat($plat3);
        $menu1->setTitre('Menu de Noël');
        $menu1->setNombrePersonneMinimum(10);
        $menu1->setDescription('Foie gras, saumon et dessert de fête : un repas festif à partager.');
        $menu1->setPrixParPersonne('45.00');
        $menu1->setQuantiteRestante(10);
        $menu1->setTheme($noel);
        $menu1->setRegime($halal);
        $manager->persist($menu1);

        $menu2 = new Menu();
        $menu2->addPlat($plat4);
        $menu2->addPlat($plat5);
        $menu2->setTitre('Menu de Nordique');
        $menu2->setNombrePersonneMinimum(4);
        $menu2->setDescription('Saumon fumé, blinis et crème à l\'Aneth : une touche fraîche venue du Nord.');
        $menu2->setPrixParPersonne('32.00');
        $menu2->setQuantiteRestante(30);
        $menu2->setTheme($nordique);
        $menu2->setRegime($sansgluten);
        $manager->persist($menu2);

        $menu3 = new Menu();
        $menu3->addPlat($plat6);
        $menu3->addPlat($plat7);
        $menu3->setTitre('Menu Apéritif Gourmand');
        $menu3->setNombrePersonneMinimum(4);
        $menu3->setDescription('Toasts garnis, charcuterie fine et légumes croquants, parfait pour vos apéros.');
        $menu3->setPrixParPersonne('25.00');
        $menu3->setQuantiteRestante(15);
        $menu3->setTheme($gourmand);
        $menu3->setRegime($halal);
        $manager->persist($menu3);

        $menu4 = new Menu();
        $menu4->addPlat($plat8);
        $menu4->addPlat($plat9);
        $menu4->setTitre('Menu Cocktail Elegance');
        $menu4->setNombrePersonneMinimum(6);
        $menu4->setDescription('Bouchées raffinées et verrines colorées pour vos réceptions.');
        $menu4->setPrixParPersonne('38.00');
        $menu4->setQuantiteRestante(15);
        $menu4->setTheme($elegance);
        $menu4->setRegime($sansgluten);
        $manager->persist($menu4);

        $commande1 = new Commande();
        $commande1->setNumeroCommande('CMD001');
        $commande1->setDateCommande(new \DateTimeImmutable('2026-12-04 10:30'));
        $commande1->setDatePrestation(new \DateTimeImmutable('2026-12-24'));
        $commande1->setHeureLivraison(new \DateTimeImmutable('18:00'));
        $commande1->setPrixMenu('450.00');
        $commande1->setPrixLivraison('0.00');
        $commande1->setNombrePersonne(10);
        $commande1->setPretMateriel(true);
        $commande1->setRestitutionMateriel(false);
        $commande1->setAdressePrestation('12 rue des Roses');
        $commande1->setVillePrestation('Bordeaux');
        $commande1->setDistanceKm(0);
        $commande1->setUtilisateur($justine);
        $commande1->setMenu($menu1);
        $manager->persist($commande1);

        $suivi1 = new Suivi();
        $suivi1->setCommande($commande1);
        $suivi1->setStatut('accepté');
        $suivi1->setDateHeure(new \DateTimeImmutable('2026-12-04 10:30'));
        $manager->persist($suivi1);

        $avis1 = new Avis();
        $avis1->setNote(5);
        $avis1->setStatut('validé');
        $avis1->setDescription('Excellent service et repas délicieux !');
        $avis1->setUtilisateur($justine);
        $avis1->setCommande($commande1);
        $manager->persist($avis1);

        $manager->flush();
    }
}

//une fois fait faire php bin/console doctrine:fixtures:load  (ne pas oublier de lancer Xampp mysql) pour charger les fixtures dans la base de données.
