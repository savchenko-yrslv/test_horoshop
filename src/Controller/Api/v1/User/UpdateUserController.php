<?php

namespace App\Controller\Api\v1\User;

use App\Dto\UpdateUserInputDto;
use App\Dto\UpdateUserOutputDto;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\ObjectMapper\ObjectMapperInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class UpdateUserController extends AbstractController
{
    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly ObjectMapperInterface $objectMapper,
    ) {
    }

    #[Route('v1/api/users/{id}', name: 'v1_api_users_update', methods: ['PUT'])]
    #[IsGranted('update', 'user', 'Permission denied')]
    public function __invoke(User $user, #[MapRequestPayload] UpdateUserInputDto $userInput): JsonResponse
    {
        $this->objectMapper->map($userInput, $user);

        $this->em->flush();

        $data = $this->objectMapper->map($user, UpdateUserOutputDto::class);

        return $this->json($data);
    }
}
