<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Entity\Role;
use App\Entity\Theme;
use App\Entity\Regime;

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

        $manager->flush();
    }
}
// une fois fait faire php bin/console doctrine:fixtures:load  (ne pas oublier de lancer Xampp mysql) pour charger les fixtures dans la base de données.
