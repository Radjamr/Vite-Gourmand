<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Entity\Role;
use App\Entity\Theme;
use App\Entity\Regime;
use App\Entity\Menu;

class AppFixtures extends Fixture
{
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

        $menu1 = new Menu();
        $menu1->setTitre('Menu de Noël');
        $menu1->setNombrePersonneMinimum(10);
        $menu1->setDescription('Foie gras, saumon et dessert de fête : un repas festif à partager.');
        $menu1->setPrixParPersonne('45.00');
        $menu1->setQuantiteRestante(10);
        $menu1->setTheme($noel);
        $menu1->setRegime($halal);
        $manager->persist($menu1);

        $menu2 = new Menu();
        $menu2->setTitre('Menu de Nordique');
        $menu2->setNombrePersonneMinimum(4);
        $menu2->setDescription('Saumon fumé, blinis et crème à l\'Aneth : une touche fraîche venue du Nord.');
        $menu2->setPrixParPersonne('32.00');
        $menu2->setQuantiteRestante(30);
        $menu2->setTheme($nordique);
        $menu2->setRegime($sansgluten);
        $manager->persist($menu2);

        $menu3 = new Menu();
        $menu3->setTitre('Menu Apéritif Gourmand');
        $menu3->setNombrePersonneMinimum(4);
        $menu3->setDescription('Toasts garnis, charcuterie fine et légumes croquants, parfait pour vos apéros.');
        $menu3->setPrixParPersonne('25.00');
        $menu3->setQuantiteRestante(15);
        $menu3->setTheme($gourmand);
        $menu3->setRegime($halal);
        $manager->persist($menu3);

        $menu4 = new Menu();
        $menu4->setTitre('Menu Cocktail Elegance');
        $menu4->setNombrePersonneMinimum(6);
        $menu4->setDescription('Bouchées raffinées et verrines colorées pour vos réceptions.');
        $menu4->setPrixParPersonne('38.00');
        $menu4->setQuantiteRestante(15);
        $menu4->setTheme($elegance);
        $menu4->setRegime($sansgluten);
        $manager->persist($menu4);


        $manager->flush();
    }
}


//une fois fait faire php bin/console doctrine:fixtures:load  (ne pas oublier de lancer Xampp mysql) pour charger les fixtures dans la base de données.
