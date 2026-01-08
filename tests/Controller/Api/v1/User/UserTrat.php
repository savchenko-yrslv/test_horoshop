<?php

namespace App\Tests\Controller\Api\v1\User;

use App\Entity\User;
use App\Repository\UserRepository;

trait UserTrat
{
    private const string ROOT_LOGIN = 'r_login';
    private const string STANDARD_LOGIN = 'u_login';

    private const string BASE_URI = 'v1/api/users';

    public function getStandardUser(): User
    {
        return $this->getUser(self::STANDARD_LOGIN);
    }

    public function getRootUser(): User
    {
        return $this->getUser(self::ROOT_LOGIN);
    }

    public function getBaseUri(): string
    {
        return self::BASE_URI;
    }

    public function geResource(int $id): string
    {
        return self::BASE_URI.'/'.$id;
    }

    public function getAuthorizationHeader(User $user): array
    {
        return ['HTTP_AUTHORIZATION' => 'Bearer '.$this->getToken($user)];
    }

    private function getUser(string $login): ?User
    {
        $userRepository = static::getContainer()->get(UserRepository::class);

        return $userRepository->findOneByLogin($login);
    }

    private function getToken(User $user): string
    {
        return $user->getAccessTokens()->first()->getToken();
    }
}
