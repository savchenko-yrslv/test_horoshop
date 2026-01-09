<?php

namespace App\Service\Api\v1;

use App\Dto\Api\v1\AccessTokenOutputDto;
use App\Entity\AccessToken;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Random\RandomException;
use Symfony\Component\ObjectMapper\ObjectMapperInterface;

class AccessTokenService
{
    public function __construct(
        private EntityManagerInterface $em,
        private ObjectMapperInterface $objectMapper,
    ) {
    }

    /**
     * @throws RandomException
     */
    public function generateToken(User $user): AccessTokenOutputDto
    {
        $token = new AccessToken($user);

        $this->em->persist($token);
        $this->em->flush();

        return $this->objectMapper->map($token, AccessTokenOutputDto::class);
    }
}
