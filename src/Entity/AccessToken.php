<?php

namespace App\Entity;

use App\Repository\AccessTokenRepository;
use Doctrine\ORM\Mapping as ORM;
use Random\RandomException;

#[ORM\Entity(repositoryClass: AccessTokenRepository::class)]
class AccessToken
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private int $id;

    #[ORM\Column(type: 'string')]
    private string $token;

    #[ORM\ManyToOne(targetEntity: 'App\Entity\User', inversedBy: 'accessTokens')]
    #[ORM\JoinColumn(nullable: false)]
    private User $user;

    #[ORM\Column(type: 'datetime')]
    private \DateTime $expiresAt;

    /**
     * @throws RandomException
     */
    public function __construct(User $user)
    {
        $this->token = bin2hex(random_bytes(16));
        $this->user = $user;
        $this->expiresAt = new \DateTime('+1 day');
    }

    public function getToken(): ?string
    {
        return $this->token;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function isValid(): bool
    {
        return $this->expiresAt > new \DateTime();
    }

    public function getExpiresAt(): \DateTime
    {
        return $this->expiresAt;
    }
}
