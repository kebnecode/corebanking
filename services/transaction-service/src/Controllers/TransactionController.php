<?php

namespace CoreBank\Transaction\Controllers;

use CoreBank\Transaction\Domain\Transaction;
use CoreBank\Transaction\Domain\TransactionRepository;
use CoreBank\Transaction\Http\JsonResponse;

class TransactionController
{
    private TransactionRepository $transactions;

    public function __construct()
    {
        $this->transactions = new TransactionRepository();
    }

    public function internalTransfer(): void
    {
        $input = json_decode(file_get_contents('php://input'), true) ?? [];

        $required = ['from_account_id', 'to_account_id', 'amount', 'currency'];
        foreach ($required as $field) {
            if (!isset($input[$field]) || $input[$field] === '') {
                (new JsonResponse(['error' => "Missing field: {$field}"], 422))->send();
                return;
            }
        }

        $fromId = (int)$input['from_account_id'];
        $toId = (int)$input['to_account_id'];
        $amount = (float)$input['amount'];
        $currency = strtoupper((string)$input['currency']);
        $description = $input['description'] ?? null;

        if ($amount <= 0) {
            (new JsonResponse(['error' => 'Amount must be greater than zero'], 422))->send();
            return;
        }

        if ($fromId === $toId) {
            (new JsonResponse(['error' => 'Source and destination accounts must differ'], 422))->send();
            return;
        }

        $reference = $this->generateReference();

        // NOTE: In a full implementation, this is where you would:
        // - Validate accounts and balances via Account Service
        // - Apply a transactional debit/credit
        // - Emit events for notifications, fraud checks, etc.

        $tx = new Transaction(
            null,
            $fromId,
            $toId,
            'INTERNAL_TRANSFER',
            $amount,
            $currency,
            'PENDING',
            $reference,
            $description
        );

        $this->transactions->save($tx);

        // For now, immediately mark as completed (no real balance movement yet).
        $tx->setStatus('COMPLETED');
        $this->transactions->save($tx);

        (new JsonResponse([
            'id' => $tx->getId(),
            'reference' => $tx->getReference(),
            'status' => $tx->getStatus(),
        ], 201))->send();
    }

    public function show(int $id): void
    {
        $tx = $this->transactions->find($id);
        if (!$tx) {
            (new JsonResponse(['error' => 'Transaction not found'], 404))->send();
            return;
        }

        (new JsonResponse($this->serialize($tx)))->send();
    }

    public function forAccount(int $accountId): void
    {
        $items = $this->transactions->findByAccountId($accountId);
        $data = array_map([$this, 'serialize'], $items);
        (new JsonResponse($data))->send();
    }

    private function serialize(Transaction $tx): array
    {
        return [
            'id' => $tx->getId(),
            'from_account_id' => $tx->getFromAccountId(),
            'to_account_id' => $tx->getToAccountId(),
            'type' => $tx->getType(),
            'amount' => $tx->getAmount(),
            'currency' => $tx->getCurrency(),
            'status' => $tx->getStatus(),
            'reference' => $tx->getReference(),
            'description' => $tx->getDescription(),
        ];
    }

    private function generateReference(): string
    {
        return 'TRX-' . bin2hex(random_bytes(8));
    }
}

