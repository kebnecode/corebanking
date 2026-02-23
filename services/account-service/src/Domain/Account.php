<?php

namespace CoreBank\Account\Domain;

class Account
{
    public function __construct(
        private ?int $id,
        private int $customerId,
        private string $accountNumber,
        private string $type,
        private string $currency,
        private string $status,
        private float $balance = 0.0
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

    public function getAccountNumber(): string
    {
        return $this->accountNumber;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getCurrency(): string
    {
        return $this->currency;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getBalance(): float
    {
        return $this->balance;
    }

    public function credit(float $amount): void
    {
        $this->balance += $amount;
    }

    public function debit(float $amount): void
    {
        $this->balance -= $amount;
    }
}

