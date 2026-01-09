<?php

namespace App\Service\Api\v1;

use App\Dto\Api\v1\User\CreateUserInputDto;
use App\Dto\Api\v1\User\CreateUserOutputDto;
use App\Dto\Api\v1\User\ReadUserOutputDto;
use App\Dto\Api\v1\User\UpdateUserInputDto;
use App\Dto\Api\v1\User\UpdateUserOutputDto;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\ObjectMapper\ObjectMapperInterface;

class UserService
{
    public function __construct(
        private readonly ObjectMapperInterface $objectMapper,
        private readonly EntityManagerInterface $em,
    ) {
    }

    public function createUser(CreateUserInputDto $userInput): CreateUserOutputDto
    {
        $user = $this->objectMapper->map($userInput);

        $this->em->persist($user);
        $this->em->flush();

        return $this->objectMapper->map($user, CreateUserOutputDto::class);
    }

    public function deleteUser(User $user): void
    {
        $this->em->remove($user);
        $this->em->flush();
    }

    public function readUser(User $user): ReadUserOutputDto
    {
        return $this->objectMapper->map($user, ReadUserOutputDto::class);
    }

    public function updateUser(User $user, UpdateUserInputDto $userInput): UpdateUserOutputDto
    {
        $this->objectMapper->map($userInput, $user);

        $this->em->flush();

        return $this->objectMapper->map($user, UpdateUserOutputDto::class);
    }
}
