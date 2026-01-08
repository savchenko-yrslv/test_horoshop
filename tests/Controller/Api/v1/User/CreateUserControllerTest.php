<?php

namespace App\Tests\Controller\Api\v1\User;

use App\Entity\User;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpFoundation\Response;

class CreateUserControllerTest extends WebTestCase
{
    use UserTrat;

    protected KernelBrowser $client;

    protected function setUp(): void
    {
        $this->client = static::createClient();
    }

    public function testRootCreateUser(): void
    {
        $rootUser = $this->getRootUser();

        $this->makeRequestFrom($rootUser);

        $this->assertResponseStatusCodeSame(Response::HTTP_CREATED);
    }

    public function testUserCreateUser(): void
    {
        $standardUser = $this->getStandardUser();

        $this->makeRequestFrom($standardUser);

        $this->assertResponseStatusCodeSame(Response::HTTP_FORBIDDEN);
    }

    protected function makeRequestFrom(User $user): void
    {
        $this->client->request(
            'POST',
            $this->getBaseUri(),
            ['login' => 'test', 'phone' => '000', 'pass' => 'pass'],
            [],
            array_merge([], $this->getAuthorizationHeader($user))
        );
    }
}
