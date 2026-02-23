<?php

namespace CoreBank\Payment\Domain;

class Payment
{
    public function __construct(
        private ?int $id,
        private string $channel,
        private float $amount,
        private string $currency,
        private string $status,
        private string $reference,
        private ?string $providerReference = null,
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

    public function getChannel(): string
    {
        return $this->channel;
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

    public function getProviderReference(): ?string
    {
        return $this->providerReference;
    }

    public function setProviderReference(?string $providerReference): void
    {
        $this->providerReference = $providerReference;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }
}

