<?php

namespace App\Controller\Api\v1;

use App\Entity\User;
use App\Service\Api\v1\AccessTokenService;
use Random\RandomException;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;

class LoginController extends AbstractController
{
    public function __construct(
        private AccessTokenService $accessTokenService,
    ) {
    }

    /**
     * @throws RandomException
     */
    #[Route('v1/api/login', name: 'v1_api_login', methods: ['POST'])]
    public function __invoke(#[CurrentUser] ?User $user): Response
    {
        if (null === $user) {
            return $this->json('Missing credentials.', Response::HTTP_UNAUTHORIZED);
        }

        $data = $this->accessTokenService->generateToken($user);

        return $this->json($data);
    }
}
