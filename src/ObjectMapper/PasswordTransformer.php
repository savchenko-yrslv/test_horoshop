<?php

namespace App\ObjectMapper;

use Symfony\Component\ObjectMapper\TransformCallableInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;

final class PasswordTransformer implements TransformCallableInterface
{
    public function __construct(
        private UserPasswordHasherInterface $hasher,
    ) {
    }

    public function __invoke(mixed $value, object $source, ?object $target): mixed
    {
        if (!$target instanceof PasswordAuthenticatedUserInterface) {
            return $value;
        }

        return $this->hasher->hashPassword($target, $value);
    }
}
