<?php

namespace CoreBank\Fraud\Controllers;

use CoreBank\Fraud\Domain\FraudAlert;
use CoreBank\Fraud\Domain\FraudAlertRepository;
use CoreBank\Fraud\Http\JsonResponse;

class FraudController
{
    private FraudAlertRepository $alerts;

    public function __construct()
    {
        $this->alerts = new FraudAlertRepository();
    }

    public function evaluate(): void
    {
        $input = json_decode(file_get_contents('php://input'), true) ?? [];

        $transactionId = isset($input['transaction_id']) ? (int)$input['transaction_id'] : null;
        $amount = isset($input['amount']) ? (float)$input['amount'] : null;

        if (!$transactionId || $amount === null) {
            (new JsonResponse(['error' => 'Missing transaction_id or amount'], 422))->send();
            return;
        }

        // Very naive stub rule: flag large transactions for review.
        $isSuspicious = $amount > 1_000_000;

        $decision = $isSuspicious ? 'REVIEW' : 'APPROVE';

        if ($isSuspicious) {
            $alert = new FraudAlert(
                null,
                $transactionId,
                'LARGE_TX',
                'HIGH',
                'OPEN',
                'Amount exceeds review threshold'
            );
            $this->alerts->save($alert);
        }

        (new JsonResponse([
            'decision' => $decision,
            'reason' => $isSuspicious ? 'Large transaction amount' : 'OK',
        ]))->send();
    }

    public function listAlerts(): void
    {
        $items = $this->alerts->findAll();
        $data = [];
        foreach ($items as $alert) {
            $data[] = [
                'id' => $alert->getId(),
                'transaction_id' => $alert->getTransactionId(),
                'rule_code' => $alert->getRuleCode(),
                'severity' => $alert->getSeverity(),
                'status' => $alert->getStatus(),
                'reason' => $alert->getReason(),
            ];
        }

        (new JsonResponse($data))->send();
    }
}

