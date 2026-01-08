<?php

namespace App\Controller\Api\v1\User;

use App\Dto\CreateUserInputDto;
use App\Dto\CreateUserOutputDto;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\ObjectMapper\ObjectMapperInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ROOT')]
class CreateUserController extends AbstractController
{
    public function __construct(
        private readonly ObjectMapperInterface $objectMapper,
        private readonly EntityManagerInterface $em,
    ) {
    }

    #[Route('v1/api/users', name: 'v1_api_users_create', methods: ['POST'])]
    public function __invoke(#[MapRequestPayload] CreateUserInputDto $userInput): Response
    {
        $user = $this->objectMapper->map($userInput);

        $this->em->persist($user);
        $this->em->flush();

        $data = $this->objectMapper->map($user, CreateUserOutputDto::class);

        return $this->json($data, Response::HTTP_CREATED);
    }
}
