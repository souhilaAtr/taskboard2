<?php

namespace App\DataFixtures;
use App\Entity\Utilisateur;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
class AppFixtures extends Fixture
{   
    public function __construct(private UserPasswordHasherInterface $hasher) {}
    public function load(ObjectManager $manager): void
    {
         $u = new Utilisateur();
        $u->setEmail('user1@test.local');
        $u->setRoles(['ROLE_USER']);
        $u->setPassword($this->hasher->hashPassword($u, 'pass'));

        $manager->persist($u);
        $manager->flush();
    }
}
