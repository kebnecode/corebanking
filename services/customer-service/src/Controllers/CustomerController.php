<?php

namespace CoreBank\Customer\Controllers;

use CoreBank\Customer\Domain\Customer;
use CoreBank\Customer\Domain\CustomerRepository;
use CoreBank\Customer\Http\JsonResponse;

class CustomerController
{
    private CustomerRepository $customers;

    public function __construct()
    {
        $this->customers = new CustomerRepository();
    }

    public function create(): void
    {
        $input = json_decode(file_get_contents('php://input'), true) ?? [];

        $required = ['first_name', 'last_name', 'email', 'phone', 'bvn'];
        foreach ($required as $field) {
            if (empty($input[$field])) {
                (new JsonResponse(['error' => "Missing field: {$field}"], 422))->send();
                return;
            }
        }

        $customer = new Customer(
            null,
            $input['first_name'],
            $input['last_name'],
            $input['email'],
            $input['phone'],
            $input['bvn'],
            'PENDING'
        );

        $this->customers->save($customer);

        (new JsonResponse([
            'id' => $customer->getId(),
            'message' => 'Customer created; KYC pending verification',
        ], 201))->send();
    }

    public function show(int $id): void
    {
        $customer = $this->customers->find($id);
        if (!$customer) {
            (new JsonResponse(['error' => 'Customer not found'], 404))->send();
            return;
        }

        (new JsonResponse([
            'id' => $customer->getId(),
            'first_name' => $customer->getFirstName(),
            'last_name' => $customer->getLastName(),
            'email' => $customer->getEmail(),
            'phone' => $customer->getPhone(),
            'bvn' => $customer->getBvn(),
            'kyc_status' => $customer->getKycStatus(),
        ]))->send();
    }
}

