<?php

namespace App\DataFixtures;

use App\Entity\Article;
use App\Entity\Category;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Faker\Factory;

class AppFixtures extends Fixture
{
    private $hasher;

    public function __construct(UserPasswordHasherInterface $hasher)
    {
        $this->hasher = $hasher;
    }

    public function load(ObjectManager $manager): void
    {
        // On force le français pour Faker
        $faker = Factory::create('fr_FR');

        // 1. Création de l'Admin
        $admin = new User();
        $admin->setEmail('admin@test.com');
        $admin->setRoles(['ROLE_ADMIN']);
        $admin->setPassword($this->hasher->hashPassword($admin, '123456'));
        $manager->persist($admin);

        // 2. Création de l'User normal
        $user = new User();
        $user->setEmail('user@test.com');
        $user->setPassword($this->hasher->hashPassword($user, '123456'));
        $manager->persist($user);

        // 3. Création de 5 Catégories
        $categories = [];
        for ($i = 0; $i < 5; $i++) {
            $cat = new Category();
            $cat->setName($faker->realText(15)); // Titre court en français
            $manager->persist($cat);
            $categories[] = $cat;
        }

        // 4. Création de 15 Articles
        for ($i = 0; $i < 15; $i++) {
            $article = new Article();
            $article->setTitle($faker->realText(40)); // Titre en français
            $article->setContent($faker->realText(400)); // Contenu en français
            $article->setCreatedAt(new \DateTimeImmutable());
            
            // On assigne au hasard une catégorie et l'auteur
            $article->setCategory($faker->randomElement($categories));
            $article->setAuthor($user);
            
            $manager->persist($article);
        }

        $manager->flush();
    }
}