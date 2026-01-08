<?php

namespace App\Dto;

use App\Entity\User;
use Symfony\Component\ObjectMapper\Attribute\Map;

#[Map(source: User::class)]
final readonly class CreateUserOutputDto
{
    public function __construct(
        public int $id,

        public string $login,

        public string $phone,

        #[Map(source: 'password')]
        public string $pass,
    ) {
    }
}
