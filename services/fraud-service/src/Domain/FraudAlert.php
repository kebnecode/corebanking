<?php

namespace CoreBank\Fraud\Domain;

class FraudAlert
{
    public function __construct(
        private ?int $id,
        private int $transactionId,
        private string $ruleCode,
        private string $severity,
        private string $status,
        private string $reason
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

    public function getTransactionId(): int
    {
        return $this->transactionId;
    }

    public function getRuleCode(): string
    {
        return $this->ruleCode;
    }

    public function getSeverity(): string
    {
        return $this->severity;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(string $status): void
    {
        $this->status = $status;
    }

    public function getReason(): string
    {
        return $this->reason;
    }
}

