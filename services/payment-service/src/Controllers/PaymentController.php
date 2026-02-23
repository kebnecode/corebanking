<?php

namespace CoreBank\Payment\Controllers;

use CoreBank\Payment\Domain\Payment;
use CoreBank\Payment\Domain\PaymentRepository;
use CoreBank\Payment\Http\JsonResponse;

class PaymentController
{
    private PaymentRepository $payments;

    public function __construct()
    {
        $this->payments = new PaymentRepository();
    }

    public function initiateInterswitchPayment(): void
    {
        $input = json_decode(file_get_contents('php://input'), true) ?? [];

        $required = ['channel', 'amount', 'currency'];
        foreach ($required as $field) {
            if (!isset($input[$field]) || $input[$field] === '') {
                (new JsonResponse(['error' => "Missing field: {$field}"], 422))->send();
                return;
            }
        }

        $channel = strtoupper((string)$input['channel']); // CARD, BANK_TRANSFER, BILLPAY, etc.
        $amount = (float)$input['amount'];
        $currency = strtoupper((string)$input['currency']);
        $description = $input['description'] ?? null;

        if ($amount <= 0) {
            (new JsonResponse(['error' => 'Amount must be greater than zero'], 422))->send();
            return;
        }

        $reference = $this->generateReference();

        // NOTE: This is a stub. In production you would call Interswitch APIs here,
        // sign the request, and obtain a payment URL or transaction reference.

        $payment = new Payment(
            null,
            $channel,
            $amount,
            $currency,
            'PENDING',
            $reference,
            null,
            $description
        );

        $this->payments->save($payment);

        (new JsonResponse([
            'reference' => $payment->getReference(),
            'status' => $payment->getStatus(),
            'message' => 'Payment initialized with Interswitch (stub). Integrate provider API here.',
        ], 201))->send();
    }

    public function handleInterswitchCallback(): void
    {
        $input = json_decode(file_get_contents('php://input'), true) ?? [];

        $reference = $input['reference'] ?? null;
        $providerRef = $input['provider_reference'] ?? null;
        $status = $input['status'] ?? null; // SUCCESS, FAILED, PENDING

        if (!$reference || !$status) {
            (new JsonResponse(['error' => 'Invalid callback payload'], 422))->send();
            return;
        }

        $payment = $this->payments->findByReference($reference);
        if (!$payment) {
            (new JsonResponse(['error' => 'Payment not found'], 404))->send();
            return;
        }

        $payment->setStatus(strtoupper($status));
        $payment->setProviderReference($providerRef);
        $this->payments->save($payment);

        // TODO: Emit events to Transaction / Notification services.

        (new JsonResponse(['message' => 'Callback processed']))->send();
    }

    public function showByReference(string $reference): void
    {
        $payment = $this->payments->findByReference($reference);
        if (!$payment) {
            (new JsonResponse(['error' => 'Payment not found'], 404))->send();
            return;
        }

        (new JsonResponse([
            'reference' => $payment->getReference(),
            'status' => $payment->getStatus(),
            'channel' => $payment->getChannel(),
            'amount' => $payment->getAmount(),
            'currency' => $payment->getCurrency(),
            'provider_reference' => $payment->getProviderReference(),
            'description' => $payment->getDescription(),
        ]))->send();
    }

    private function generateReference(): string
    {
        return 'PAY-' . bin2hex(random_bytes(8));
    }
}

