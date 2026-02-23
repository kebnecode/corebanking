<?php

namespace CoreBank\Customer\Domain;

class Customer
{
    public function __construct(
        private ?int $id,
        private string $firstName,
        private string $lastName,
        private string $email,
        private string $phone,
        private string $bvn,
        private string $kycStatus = 'PENDING'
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

    public function getFirstName(): string
    {
        return $this->firstName;
    }

    public function getLastName(): string
    {
        return $this->lastName;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getPhone(): string
    {
        return $this->phone;
    }

    public function getBvn(): string
    {
        return $this->bvn;
    }

    public function getKycStatus(): string
    {
        return $this->kycStatus;
    }
}

