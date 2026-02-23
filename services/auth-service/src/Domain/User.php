<?php

namespace CoreBank\Auth\Domain;

class User
{
    public function __construct(
        private ?int $id,
        private string $email,
        private string $passwordHash,
        private string $fullName,
        private string $role
    ) {
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getPasswordHash(): string
    {
        return $this->passwordHash;
    }

    public function getFullName(): string
    {
        return $this->fullName;
    }

    public function getRole(): string
    {
        return $this->role;
    }
}

