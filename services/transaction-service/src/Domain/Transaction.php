<?php

namespace CoreBank\Transaction\Domain;

class Transaction
{
    public function __construct(
        private ?int $id,
        private ?int $fromAccountId,
        private ?int $toAccountId,
        private string $type,
        private float $amount,
        private string $currency,
        private string $status,
        private string $reference,
        private ?string $description = null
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

    public function getFromAccountId(): ?int
    {
        return $this->fromAccountId;
    }

    public function getToAccountId(): ?int
    {
        return $this->toAccountId;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getAmount(): float
    {
        return $this->amount;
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

    public function getReference(): string
    {
        return $this->reference;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }
}

