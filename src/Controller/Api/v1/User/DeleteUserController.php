<?php

namespace App\Controller\Api\v1\User;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ROOT')]
class DeleteUserController extends AbstractController
{
    public function __construct(
        private readonly EntityManagerInterface $em,
    ) {
    }

    #[Route('/v1/api/users/{id}', name: 'v1_api_users_delete', methods: ['DELETE'])]
    public function __invoke(User $user): Response
    {
        $this->em->remove($user);
        $this->em->flush();

        return $this->json('', Response::HTTP_NO_CONTENT);
    }
}
