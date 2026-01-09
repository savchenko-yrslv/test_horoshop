<?php

namespace App\Controller\Api\v1\User;

use App\Entity\User;
use App\Service\Api\v1\UserService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class ReadUserController extends AbstractController
{
    public function __construct(
        private UserService $userService,
    ) {
    }

    #[Route('v1/api/users/{id}', name: 'v1_api_users_read', methods: ['GET'])]
    #[IsGranted('read', 'user', 'Permission denied.')]
    public function __invoke(User $user): Response
    {
        $data = $this->userService->readUser($user);

        return $this->json($data);
    }
}
