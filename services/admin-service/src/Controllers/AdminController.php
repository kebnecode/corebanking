<?php

namespace CoreBank\Admin\Controllers;

use CoreBank\Admin\Domain\AdminUser;
use CoreBank\Admin\Domain\AdminUserRepository;
use CoreBank\Admin\Http\JsonResponse;

class AdminController
{
    private AdminUserRepository $users;

    public function __construct()
    {
        $this->users = new AdminUserRepository();
    }

    public function createUser(): void
    {
        $input = json_decode(file_get_contents('php://input'), true) ?? [];

        $required = ['email', 'password', 'full_name', 'role'];
        foreach ($required as $field) {
            if (empty($input[$field])) {
                (new JsonResponse(['error' => "Missing field: {$field}"], 422))->send();
                return;
            }
        }

        $hash = password_hash((string)$input['password'], PASSWORD_BCRYPT);

        $user = new AdminUser(
            null,
            (string)$input['email'],
            $hash,
            (string)$input['full_name'],
            (string)$input['role'],
            'ACTIVE'
        );

        $this->users->save($user);

        (new JsonResponse([
            'id' => $user->getId(),
            'message' => 'Admin user created',
        ], 201))->send();
    }

    public function listUsers(): void
    {
        $items = $this->users->findAll();
        $data = [];
        foreach ($items as $user) {
            $data[] = [
                'id' => $user->getId(),
                'email' => $user->getEmail(),
                'full_name' => $user->getFullName(),
                'role' => $user->getRole(),
                'status' => $user->getStatus(),
            ];
        }

        (new JsonResponse($data))->send();
    }

    public function updateRole(int $id): void
    {
        $user = $this->users->find($id);
        if (!$user) {
            (new JsonResponse(['error' => 'Admin user not found'], 404))->send();
            return;
        }

        $input = json_decode(file_get_contents('php://input'), true) ?? [];
        $role = $input['role'] ?? null;
        if (!$role) {
            (new JsonResponse(['error' => 'Missing role'], 422))->send();
            return;
        }

        $user->setRole((string)$role);
        $this->users->save($user);

        (new JsonResponse(['message' => 'Role updated']))->send();
    }

    public function updateStatus(int $id): void
    {
        $user = $this->users->find($id);
        if (!$user) {
            (new JsonResponse(['error' => 'Admin user not found'], 404))->send();
            return;
        }

        $input = json_decode(file_get_contents('php://input'), true) ?? [];
        $status = $input['status'] ?? null;
        if (!$status) {
            (new JsonResponse(['error' => 'Missing status'], 422))->send();
            return;
        }

        $user->setStatus((string)$status);
        $this->users->save($user);

        (new JsonResponse(['message' => 'Status updated']))->send();
    }
}

