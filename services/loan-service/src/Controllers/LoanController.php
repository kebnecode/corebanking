<?php

namespace CoreBank\Loan\Controllers;

use CoreBank\Loan\Domain\Loan;
use CoreBank\Loan\Domain\LoanRepository;
use CoreBank\Loan\Http\JsonResponse;

class LoanController
{
    private LoanRepository $loans;

    public function __construct()
    {
        $this->loans = new LoanRepository();
    }

    public function apply(): void
    {
        $input = json_decode(file_get_contents('php://input'), true) ?? [];

        $required = ['customer_id', 'principal', 'interest_rate', 'tenor_months', 'product_name'];
        foreach ($required as $field) {
            if (!isset($input[$field]) || $input[$field] === '') {
                (new JsonResponse(['error' => "Missing field: {$field}"], 422))->send();
                return;
            }
        }

        $loan = new Loan(
            null,
            (int)$input['customer_id'],
            (float)$input['principal'],
            (float)$input['interest_rate'],
            (int)$input['tenor_months'],
            'PENDING_APPROVAL',
            (string)$input['product_name']
        );

        $this->loans->save($loan);

        (new JsonResponse([
            'id' => $loan->getId(),
            'status' => $loan->getStatus(),
            'message' => 'Loan application submitted for approval',
        ], 201))->send();
    }

    public function show(int $id): void
    {
        $loan = $this->loans->find($id);
        if (!$loan) {
            (new JsonResponse(['error' => 'Loan not found'], 404))->send();
            return;
        }

        (new JsonResponse([
            'id' => $loan->getId(),
            'customer_id' => $loan->getCustomerId(),
            'principal' => $loan->getPrincipal(),
            'interest_rate' => $loan->getInterestRate(),
            'tenor_months' => $loan->getTenorMonths(),
            'status' => $loan->getStatus(),
            'product_name' => $loan->getProductName(),
        ]))->send();
    }

    public function forCustomer(int $customerId): void
    {
        $items = $this->loans->findByCustomer($customerId);
        $data = [];
        foreach ($items as $loan) {
            $data[] = [
                'id' => $loan->getId(),
                'customer_id' => $loan->getCustomerId(),
                'principal' => $loan->getPrincipal(),
                'interest_rate' => $loan->getInterestRate(),
                'tenor_months' => $loan->getTenorMonths(),
                'status' => $loan->getStatus(),
                'product_name' => $loan->getProductName(),
            ];
        }

        (new JsonResponse($data))->send();
    }
}

