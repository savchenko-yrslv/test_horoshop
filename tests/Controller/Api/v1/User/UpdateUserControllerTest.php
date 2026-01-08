<?php

namespace App\Tests\Controller\Api\v1\User;

use App\Entity\User;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpFoundation\Response;

class UpdateUserControllerTest extends WebTestCase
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

    public function testRootUpdateUser(): void
    {
        $this->makeRequest($this->rootUser, $this->standardUser->getId());

        $this->assertResponseStatusCodeSame(Response::HTTP_OK);
    }

    public function testUserUpdateUser(): void
    {
        $this->makeRequest($this->standardUser, $this->rootUser->getId());

        $this->assertResponseStatusCodeSame(Response::HTTP_FORBIDDEN);
    }

    private function makeRequest(User $user, int $resource): void
    {
        $this->client->request(
            'PUT',
            $this->geResource($resource),
            ['login' => 'test', 'phone' => '000', 'pass' => 'pass'],
            [],
            array_merge([], $this->getAuthorizationHeader($user)),
        );
    }
}
