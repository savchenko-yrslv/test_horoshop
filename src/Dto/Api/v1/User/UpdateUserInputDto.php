<?php

namespace App\Dto\Api\v1\User;

use App\Entity\User;
use App\ObjectMapper\PasswordTransformer;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\Validator\Constraints as Assert;

#[Map(target: User::class)]
final readonly class UpdateUserInputDto
{
    public function __construct(
        #[Assert\NotBlank]
        #[Assert\Length(max: 8)]
        public string $login,

        #[Assert\NotBlank]
        #[Assert\Length(max: 8)]
        public string $phone,

        #[Assert\NotBlank]
        #[Assert\Length(max: 8)]
        #[Map(target: 'password', transform: PasswordTransformer::class)]
        public string $pass,
    ) {
    }
}
