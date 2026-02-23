<?php

namespace CoreBank\Forex\Controllers;

use CoreBank\Forex\Http\JsonResponse;

class ForexController
{
    public function rates(): void
    {
        // Stub: In production, pull from CBN or market feeds.
        (new JsonResponse([
            'base' => 'NGN',
            'rates' => [
                'USD' => 0.0012,
                'EUR' => 0.0011,
            ],
            'message' => 'Replace with live FX rates from provider.',
        ]))->send();
    }

    public function convert(): void
    {
        $input = json_decode(file_get_contents('php://input'), true) ?? [];

        $required = ['from_currency', 'to_currency', 'amount'];
        foreach ($required as $field) {
            if (!isset($input[$field]) || $input[$field] === '') {
                (new JsonResponse(['error' => "Missing field: {$field}"], 422))->send();
                return;
            }
        }

        $amount = (float)$input['amount'];
        if ($amount <= 0) {
            (new JsonResponse(['error' => 'Amount must be greater than zero'], 422))->send();
            return;
        }

        // Stub: just echo same amount, real formula should use rates table.
        (new JsonResponse([
            'from_currency' => strtoupper((string)$input['from_currency']),
            'to_currency' => strtoupper((string)$input['to_currency']),
            'original_amount' => $amount,
            'converted_amount' => $amount,
            'message' => 'Connect to real FX engine for accurate conversions.',
        ]))->send();
    }
}

