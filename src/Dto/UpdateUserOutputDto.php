<?php

namespace App\Dto;

use App\Entity\User;
use Symfony\Component\ObjectMapper\Attribute\Map;

#[Map(source: User::class)]
class UpdateUserOutputDto
{
    public function __construct(
        public int $id,
    ) {
    }
}
