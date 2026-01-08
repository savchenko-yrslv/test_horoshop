<?php

namespace App\Security;

use App\Entity\AccessToken;
use App\Repository\AccessTokenRepository;
use Symfony\Component\Security\Core\Exception\BadCredentialsException;
use Symfony\Component\Security\Core\Exception\CredentialsExpiredException;
use Symfony\Component\Security\Http\AccessToken\AccessTokenHandlerInterface;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\UserBadge;

class AccessTokenHandler implements AccessTokenHandlerInterface
{
    public function __construct(
        private readonly AccessTokenRepository $repository,
    ) {
    }

    public function getUserBadgeFrom(#[\SensitiveParameter] string $accessToken): UserBadge
    {
        /** @var AccessToken|null $accessToken */
        $accessToken = $this->repository->findOneBy(['token' => $accessToken]);

        if (null === $accessToken) {
            throw new BadCredentialsException();
        }

        if (!$accessToken->isValid()) {
            throw new CredentialsExpiredException();
        }

        return new UserBadge($accessToken->getUser()->getLogin());
    }
}
