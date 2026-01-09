<?php

namespace App\Dto\Api\v1;

use App\Entity\AccessToken;
use App\ObjectMapper\AccessTokenUserTransformer;
use Symfony\Component\ObjectMapper\Attribute\Map;

#[Map(source: AccessToken::class)]
class AccessTokenOutputDto
{
    public function __construct(
        #[Map(transform: AccessTokenUserTransformer::class)]
        public string $user,

        public string $token,

        public \DateTime $expiresAt,
    ) {
    }
}
