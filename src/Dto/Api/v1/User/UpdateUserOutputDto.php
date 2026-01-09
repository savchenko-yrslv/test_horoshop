<?php

namespace App\Dto\Api\v1\User;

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
