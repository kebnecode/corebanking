<?php

namespace CoreBank\Account\Controllers;

use CoreBank\Account\Domain\Account;
use CoreBank\Account\Domain\AccountRepository;
use CoreBank\Account\Http\JsonResponse;

class AccountController
{
    private AccountRepository $accounts;

    public function __construct()
    {
        $this->accounts = new AccountRepository();
    }

    public function create(): void
    {
        $input = json_decode(file_get_contents('php://input'), true) ?? [];

        $required = ['customer_id', 'type', 'currency'];
        foreach ($required as $field) {
            if (empty($input[$field])) {
                (new JsonResponse(['error' => "Missing field: {$field}"], 422))->send();
                return;
            }
        }

        $customerId = (int)$input['customer_id'];
        $type = strtoupper($input['type']);
        $currency = strtoupper($input['currency']);
        $initialDeposit = isset($input['initial_deposit']) ? (float)$input['initial_deposit'] : 0.0;

        if (!in_array($type, ['SAVINGS', 'CURRENT'], true)) {
            (new JsonResponse(['error' => 'Invalid account type'], 422))->send();
            return;
        }

        if ($currency === '') {
            $currency = 'NGN';
        }

        $accountNumber = $this->generateAccountNumber();

        $account = new Account(
            null,
            $customerId,
            $accountNumber,
            $type,
            $currency,
            'ACTIVE',
            $initialDeposit
        );

        $this->accounts->save($account);

        (new JsonResponse([
            'id' => $account->getId(),
            'account_number' => $account->getAccountNumber(),
            'type' => $account->getType(),
            'currency' => $account->getCurrency(),
            'status' => $account->getStatus(),
            'balance' => $account->getBalance(),
        ], 201))->send();
    }

    public function show(int $id): void
    {
        $account = $this->accounts->find($id);
        if (!$account) {
            (new JsonResponse(['error' => 'Account not found'], 404))->send();
            return;
        }

        (new JsonResponse([
            'id' => $account->getId(),
            'customer_id' => $account->getCustomerId(),
            'account_number' => $account->getAccountNumber(),
            'type' => $account->getType(),
            'currency' => $account->getCurrency(),
            'status' => $account->getStatus(),
            'balance' => $account->getBalance(),
        ]))->send();
    }

    public function forCustomer(int $customerId): void
    {
        $accounts = $this->accounts->findByCustomerId($customerId);

        $data = array_map(static function (Account $account): array {
            return [
                'id' => $account->getId(),
                'customer_id' => $account->getCustomerId(),
                'account_number' => $account->getAccountNumber(),
                'type' => $account->getType(),
                'currency' => $account->getCurrency(),
                'status' => $account->getStatus(),
                'balance' => $account->getBalance(),
            ];
        }, $accounts);

        (new JsonResponse($data))->send();
    }

    private function generateAccountNumber(): string
    {
        // Simple placeholder: 10-digit pseudo-random account number.
        // In production, replace with a sequence that meets bank/control requirements.
        return (string)random_int(1000000000, 9999999999);
    }
}

