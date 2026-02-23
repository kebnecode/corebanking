<?php

namespace CoreBank\Card\Controllers;

use CoreBank\Card\Domain\Card;
use CoreBank\Card\Domain\CardRepository;
use CoreBank\Card\Http\JsonResponse;

class CardController
{
    private CardRepository $cards;

    public function __construct()
    {
        $this->cards = new CardRepository();
    }

    public function issue(): void
    {
        $input = json_decode(file_get_contents('php://input'), true) ?? [];

        $required = ['customer_id', 'account_id', 'masked_pan', 'expiry'];
        foreach ($required as $field) {
            if (!isset($input[$field]) || $input[$field] === '') {
                (new JsonResponse(['error' => "Missing field: {$field}"], 422))->send();
                return;
            }
        }

        $dailyLimit = isset($input['daily_limit']) ? (float)$input['daily_limit'] : null;

        $card = new Card(
            null,
            (int)$input['customer_id'],
            (int)$input['account_id'],
            (string)$input['masked_pan'],
            (string)$input['expiry'],
            'ACTIVE',
            $dailyLimit
        );

        $this->cards->save($card);

        (new JsonResponse([
            'id' => $card->getId(),
            'status' => $card->getStatus(),
            'message' => 'Card issued successfully',
        ], 201))->send();
    }

    public function block(int $id): void
    {
        $card = $this->cards->find($id);
        if (!$card) {
            (new JsonResponse(['error' => 'Card not found'], 404))->send();
            return;
        }

        $card->setStatus('BLOCKED');
        $this->cards->save($card);

        (new JsonResponse(['message' => 'Card blocked']))->send();
    }

    public function unblock(int $id): void
    {
        $card = $this->cards->find($id);
        if (!$card) {
            (new JsonResponse(['error' => 'Card not found'], 404))->send();
            return;
        }

        $card->setStatus('ACTIVE');
        $this->cards->save($card);

        (new JsonResponse(['message' => 'Card unblocked']))->send();
    }

    public function forCustomer(int $customerId): void
    {
        $items = $this->cards->findByCustomer($customerId);
        $data = [];
        foreach ($items as $card) {
            $data[] = [
                'id' => $card->getId(),
                'customer_id' => $card->getCustomerId(),
                'account_id' => $card->getAccountId(),
                'masked_pan' => $card->getMaskedPan(),
                'expiry' => $card->getExpiry(),
                'status' => $card->getStatus(),
                'daily_limit' => $card->getDailyLimit(),
            ];
        }

        (new JsonResponse($data))->send();
    }
}

