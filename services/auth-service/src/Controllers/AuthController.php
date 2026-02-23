<?php

namespace CoreBank\Auth\Controllers;

use CoreBank\Auth\Http\JsonResponse;
use CoreBank\Auth\Domain\UserRepository;
use CoreBank\Auth\Domain\User;
use CoreBank\Shared\Security\JwtTokenService;

class AuthController
{
    private UserRepository $users;
    private JwtTokenService $jwt;

    public function __construct()
    {
        $this->users = new UserRepository();
        $secret = $_ENV['JWT_SECRET'] ?? 'changeme';
        $ttl = (int)($_ENV['JWT_TTL'] ?? 3600);
        $this->jwt = new JwtTokenService($secret, 'HS256', $ttl);
    }

    public function register(): void
    {
        $input = json_decode(file_get_contents('php://input'), true) ?? [];

        $email = $input['email'] ?? null;
        $password = $input['password'] ?? null;
        $fullName = $input['full_name'] ?? null;

        if (!$email || !$password || !$fullName) {
            (new JsonResponse(['error' => 'Missing required fields'], 422))->send();
            return;
        }

        if ($this->users->findByEmail($email)) {
            (new JsonResponse(['error' => 'Email already registered'], 409))->send();
            return;
        }

        $hash = password_hash($password, PASSWORD_BCRYPT);

        $user = new User(
            null,
            $email,
            $hash,
            $fullName,
            'CUSTOMER' // default role
        );

        $this->users->save($user);

        (new JsonResponse(['message' => 'Registered successfully']))->send();
    }

    public function login(): void
    {
        $input = json_decode(file_get_contents('php://input'), true) ?? [];

        $email = $input['email'] ?? null;
        $password = $input['password'] ?? null;

        if (!$email || !$password) {
            (new JsonResponse(['error' => 'Missing credentials'], 422))->send();
            return;
        }

        $user = $this->users->findByEmail($email);
        if (!$user || !password_verify($password, $user->getPasswordHash())) {
            (new JsonResponse(['error' => 'Invalid credentials'], 401))->send();
            return;
        }

        $token = $this->jwt->generateToken([
            'sub' => $user->getId(),
            'email' => $user->getEmail(),
            'role' => $user->getRole(),
        ]);

        (new JsonResponse([
            'access_token' => $token,
            'token_type' => 'Bearer',
            'expires_in' => (int)($_ENV['JWT_TTL'] ?? 3600),
        ]))->send();
    }
}

