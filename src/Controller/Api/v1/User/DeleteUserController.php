<?php

namespace App\Controller\Api\v1\User;

use App\Entity\User;
use App\Service\Api\v1\UserService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ROOT')]
class DeleteUserController extends AbstractController
{
    public function __construct(
        private UserService $userService,
    ) {
    }

    #[Route('/v1/api/users/{id}', name: 'v1_api_users_delete', methods: ['DELETE'])]
    public function __invoke(User $user): Response
    {
        $this->userService->deleteUser($user);

        return $this->json('', Response::HTTP_NO_CONTENT);
    }
}
