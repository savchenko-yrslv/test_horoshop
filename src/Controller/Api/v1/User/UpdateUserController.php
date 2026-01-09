<?php

namespace App\Controller\Api\v1\User;

use App\Dto\Api\v1\User\UpdateUserInputDto;
use App\Entity\User;
use App\Service\Api\v1\UserService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class UpdateUserController extends AbstractController
{
    public function __construct(
        private UserService $userService,
    ) {
    }

    #[Route('v1/api/users/{id}', name: 'v1_api_users_update', methods: ['PUT'])]
    #[IsGranted('update', 'user', 'Permission denied')]
    public function __invoke(User $user, #[MapRequestPayload] UpdateUserInputDto $userInput): JsonResponse
    {
        $data = $this->userService->updateUser($user, $userInput);

        return $this->json($data);
    }
}
