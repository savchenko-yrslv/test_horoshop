<?php

namespace App\ObjectMapper;

use App\Entity\User;
use Symfony\Component\ObjectMapper\TransformCallableInterface;

class AccessTokenUserTransformer implements TransformCallableInterface
{
    public function __invoke(mixed $value, object $source, ?object $target): mixed
    {
        if (!$value instanceof User) {
            return $value;
        }

        return $value->getUserIdentifier();
    }
}
