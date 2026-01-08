<?php

namespace App\Tests\Controller\Api\v1\User;

use App\Entity\User;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpFoundation\Response;

class DeleteUserControllerTest extends WebTestCase
{
    use UserTrat;

    protected KernelBrowser $client;
    protected User $rootUser;
    protected User $standardUser;

    protected function setUp(): void
    {
        $this->client = static::createClient();
        $this->rootUser = $this->getRootUser();
        $this->standardUser = $this->getStandardUser();
    }

    public function testRootDeleteUser(): void
    {
        $this->makeRequest($this->rootUser, $this->standardUser->getId());

        $this->assertResponseStatusCodeSame(Response::HTTP_NO_CONTENT);
    }

    public function testUserDeleteThemselves(): void
    {
        $this->makeRequest($this->standardUser, $this->standardUser->getId());

        $this->assertResponseStatusCodeSame(Response::HTTP_FORBIDDEN);
    }

    private function makeRequest(User $user, int $resource): void
    {
        $this->client->request(
            'DELETE',
            $this->geResource($resource),
            [],
            [],
            array_merge([], $this->getAuthorizationHeader($user)),
        );
    }
}
