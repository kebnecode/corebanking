<?php

namespace CoreBank\Loan\Domain;

class Loan
{
    public function __construct(
        private ?int $id,
        private int $customerId,
        private float $principal,
        private float $interestRate,
        private int $tenorMonths,
        private string $status,
        private string $productName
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

    public function getCustomerId(): int
    {
        return $this->customerId;
    }

    public function getPrincipal(): float
    {
        return $this->principal;
    }

    public function getInterestRate(): float
    {
        return $this->interestRate;
    }

    public function getTenorMonths(): int
    {
        return $this->tenorMonths;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(string $status): void
    {
        $this->status = $status;
    }

    public function getProductName(): string
    {
        return $this->productName;
    }
}

