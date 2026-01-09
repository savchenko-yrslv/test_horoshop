<?php

namespace App\Controller\Api\v1\User;

use App\Dto\Api\v1\User\CreateUserInputDto;
use App\Service\Api\v1\UserService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ROOT')]
class CreateUserController extends AbstractController
{
    public function __construct(
        private UserService $userService,
    ) {
    }

    #[Route('v1/api/users', name: 'v1_api_users_create', methods: ['POST'])]
    public function __invoke(#[MapRequestPayload] CreateUserInputDto $userInput): Response
    {
        $data = $this->userService->createUser($userInput);

        return $this->json($data, Response::HTTP_CREATED);
    }
}
