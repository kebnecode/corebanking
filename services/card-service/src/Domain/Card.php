<?php

namespace CoreBank\Card\Domain;

class Card
{
    public function __construct(
        private ?int $id,
        private int $customerId,
        private int $accountId,
        private string $maskedPan,
        private string $expiry,
        private string $status,
        private ?float $dailyLimit = null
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

    public function getMaskedPan(): string
    {
        return $this->maskedPan;
    }

    public function getExpiry(): string
    {
        return $this->expiry;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(string $status): void
    {
        $this->status = $status;
    }

    public function getDailyLimit(): ?float
    {
        return $this->dailyLimit;
    }
}

