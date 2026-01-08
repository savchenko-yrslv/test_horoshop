<?php

namespace App\Controller\Api\v1\User;

use App\Dto\ReadUserOutputDto;
use App\Entity\User;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\ObjectMapper\ObjectMapperInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class ReadUserController extends AbstractController
{
    public function __construct(
        private readonly ObjectMapperInterface $objectMapper,
    ) {
    }

    #[Route('v1/api/users/{id}', name: 'v1_api_users_read', methods: ['GET'])]
    #[IsGranted('read', 'user', 'Permission denied.')]
    public function __invoke(User $user): Response
    {
        $data = $this->objectMapper->map($user, ReadUserOutputDto::class);

        return $this->json($data);
    }
}
