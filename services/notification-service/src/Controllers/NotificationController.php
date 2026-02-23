<?php

namespace CoreBank\Notification\Controllers;

use CoreBank\Notification\Domain\Notification;
use CoreBank\Notification\Domain\NotificationRepository;
use CoreBank\Notification\Http\JsonResponse;

class NotificationController
{
    private NotificationRepository $notifications;

    public function __construct()
    {
        $this->notifications = new NotificationRepository();
    }

    public function send(): void
    {
        $input = json_decode(file_get_contents('php://input'), true) ?? [];

        $required = ['channel', 'recipient', 'message'];
        foreach ($required as $field) {
            if (!isset($input[$field]) || $input[$field] === '') {
                (new JsonResponse(['error' => "Missing field: {$field}"], 422))->send();
                return;
            }
        }

        $channel = strtoupper((string)$input['channel']); // EMAIL, SMS, IN_APP

        // In a full implementation, dispatch asynchronously via Redis/queue to an email/SMS provider.

        $notification = new Notification(
            null,
            $channel,
            (string)$input['recipient'],
            (string)$input['message'],
            'SENT'
        );

        $this->notifications->save($notification);

        (new JsonResponse([
            'id' => $notification->getId(),
            'status' => $notification->getStatus(),
        ], 201))->send();
    }
}

