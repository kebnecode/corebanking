<?php

namespace CoreBank\Investment\Controllers;

use CoreBank\Investment\Domain\FixedDeposit;
use CoreBank\Investment\Domain\FixedDepositRepository;
use CoreBank\Investment\Http\JsonResponse;

class InvestmentController
{
    private FixedDepositRepository $fds;

    public function __construct()
    {
        $this->fds = new FixedDepositRepository();
    }

    public function createFixedDeposit(): void
    {
        $input = json_decode(file_get_contents('php://input'), true) ?? [];

        $required = ['customer_id', 'account_id', 'amount', 'interest_rate', 'tenor_days', 'currency'];
        foreach ($required as $field) {
            if (!isset($input[$field]) || $input[$field] === '') {
                (new JsonResponse(['error' => "Missing field: {$field}"], 422))->send();
                return;
            }
        }

        $fd = new FixedDeposit(
            null,
            (int)$input['customer_id'],
            (int)$input['account_id'],
            (float)$input['amount'],
            (float)$input['interest_rate'],
            (int)$input['tenor_days'],
            strtoupper((string)$input['currency']),
            'ACTIVE'
        );

        $this->fds->save($fd);

        (new JsonResponse([
            'id' => $fd->getId(),
            'status' => $fd->getStatus(),
            'message' => 'Fixed deposit created',
        ], 201))->send();
    }

    public function showFixedDeposit(int $id): void
    {
        $fd = $this->fds->find($id);
        if (!$fd) {
            (new JsonResponse(['error' => 'Fixed deposit not found'], 404))->send();
            return;
        }

        (new JsonResponse([
            'id' => $fd->getId(),
            'customer_id' => $fd->getCustomerId(),
            'account_id' => $fd->getAccountId(),
            'amount' => $fd->getAmount(),
            'interest_rate' => $fd->getInterestRate(),
            'tenor_days' => $fd->getTenorDays(),
            'currency' => $fd->getCurrency(),
            'status' => $fd->getStatus(),
        ]))->send();
    }

    public function forCustomer(int $customerId): void
    {
        $items = $this->fds->findByCustomer($customerId);
        $data = [];
        foreach ($items as $fd) {
            $data[] = [
                'id' => $fd->getId(),
                'customer_id' => $fd->getCustomerId(),
                'account_id' => $fd->getAccountId(),
                'amount' => $fd->getAmount(),
                'interest_rate' => $fd->getInterestRate(),
                'tenor_days' => $fd->getTenorDays(),
                'currency' => $fd->getCurrency(),
                'status' => $fd->getStatus(),
            ];
        }

        (new JsonResponse($data))->send();
    }
}

