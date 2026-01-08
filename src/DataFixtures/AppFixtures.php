<?php

namespace App\DataFixtures;

use App\Entity\AccessToken;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Random\RandomException;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(
        private UserPasswordHasherInterface $hasher,
    ) {
    }

    /**
     * @throws RandomException
     */
    public function load(ObjectManager $manager): void
    {
        $user = new User();
        $user->setLogin('u_login');
        $user->setPhone('123');
        $userPassword = $this->hasher->hashPassword($user, 'u_pass');
        $user->setPassword($userPassword);

        $root = new User();
        $root->setLogin('r_login');
        $root->setPhone('456');
        $root->setRoles(['ROLE_ROOT']);
        $rootPassword = $this->hasher->hashPassword($root, 'r_pass');
        $root->setPassword($rootPassword);

        $userAccessToken = new AccessToken($user);
        $rootAccessToken = new AccessToken($root);

        $manager->persist($user);
        $manager->persist($root);
        $manager->persist($userAccessToken);
        $manager->persist($rootAccessToken);

        $manager->flush();
    }
}
