<?php

class AuthController
{
    protected static function createTokenForUser(int $userId): array
    {
        $pdo = db();

        $token = bin2hex(random_bytes(32));
        $expiresAt = (new DateTime('+7 days'))->format('Y-m-d H:i:s');

        $stmt = $pdo->prepare('
            INSERT INTO auth_tokens (user_id, token, expires_at)
            VALUES (:user_id, :token, :expires_at)
        ');
        $stmt->execute([
            ':user_id' => $userId,
            ':token' => $token,
            ':expires_at' => $expiresAt,
        ]);

        return [
            'token' => $token,
            'expiresAt' => strtotime($expiresAt) * 1000,
        ];
    }

    protected static function getAuthHeader(): ?string
    {
        if (function_exists('getallheaders')) {
            $headers = getallheaders();
            if (isset($headers['Authorization'])) {
                return $headers['Authorization'];
            }
            if (isset($headers['authorization'])) {
                return $headers['authorization'];
            }
        }

        if (isset($_SERVER['HTTP_AUTHORIZATION'])) {
            return $_SERVER['HTTP_AUTHORIZATION'];
        }

        if (isset($_SERVER['REDIRECT_HTTP_AUTHORIZATION'])) {
            return $_SERVER['REDIRECT_HTTP_AUTHORIZATION'];
        }

        return null;
    }

    public static function login()
    {
        $pdo = db();
        $body = json_decode(file_get_contents('php://input'), true);

        $username = trim($body['username'] ?? '');
        $password = $body['password'] ?? '';

        if ($username === '' || $password === '') {
            http_response_code(422);
            echo json_encode(['error' => 'Username and password are required']);
            return;
        }

        $stmt = $pdo->prepare('SELECT * FROM users WHERE username = :u LIMIT 1');
        $stmt->execute([':u' => $username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user || !password_verify($password, $user['password_hash'])) {
            http_response_code(401);
            echo json_encode(['error' => 'Invalid credentials']);
            return;
        }

        $tokenData = self::createTokenForUser((int) $user['id']);

        echo json_encode([
            'token' => $tokenData['token'],
            'expiresAt' => $tokenData['expiresAt'],
            'user' => [
                'id' => (int) $user['id'],
                'username' => $user['username'],
                'email' => $user['email'],
            ],
        ]);
    }

    public static function logout()
    {
        $pdo = db();

        $authHeader = self::getAuthHeader();
        if (!$authHeader || stripos($authHeader, 'Bearer ') !== 0) {
            http_response_code(401);
            echo json_encode(['error' => 'Missing token']);
            return;
        }

        $token = substr($authHeader, 7);

        $stmt = $pdo->prepare('
            UPDATE auth_tokens
            SET revoked_at = NOW()
            WHERE token = :token AND revoked_at IS NULL
        ');
        $stmt->execute([':token' => $token]);

        echo json_encode(['status' => 'logged_out']);
    }

    public static function tokens()
    {
        $pdo = db();
        $stmt = $pdo->query('SELECT id, user_id, token, created_at, expires_at, revoked_at FROM auth_tokens ORDER BY created_at DESC LIMIT 50');
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($rows);
    }
}
