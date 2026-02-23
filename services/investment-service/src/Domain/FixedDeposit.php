<?php

namespace CoreBank\Investment\Domain;

class FixedDeposit
{
    public function __construct(
        private ?int $id,
        private int $customerId,
        private int $accountId,
        private float $amount,
        private float $interestRate,
        private int $tenorDays,
        private string $currency,
        private string $status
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

    public function getAccountId(): int
    {
        return $this->accountId;
    }

    public function getAmount(): float
    {
        return $this->amount;
    }

    public function getInterestRate(): float
    {
        return $this->interestRate;
    }

    public function getTenorDays(): int
    {
        return $this->tenorDays;
    }

    public function getCurrency(): string
    {
        return $this->currency;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(string $status): void
    {
        $this->status = $status;
    }
}

