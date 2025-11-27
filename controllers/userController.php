<?php

require_once __DIR__ . '/../middlewares/authMiddleware.php';

class UserController
{
    public static function index()
    {
        $pdo = db();
        $stmt = $pdo->query('SELECT id, username, email, created_at FROM users');
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($rows);
    }

    public static function register()
    {
        $pdo = db();
        $body = json_decode(file_get_contents('php://input'), true);

        $username = trim($body['username'] ?? '');
        $email = trim($body['email'] ?? '');
        $password = $body['password'] ?? '';

        if ($username === '' || $password === '') {
            http_response_code(422);
            echo json_encode(['error' => 'Username and password are required']);
            return;
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare('INSERT INTO users (username, email, password_hash) VALUES (:u, :e, :p)');
        try {
            $stmt->execute([
                ':u' => $username,
                ':e' => $email !== '' ? $email : null,
                ':p' => $hash,
            ]);
        } catch (PDOException $e) {
            http_response_code(400);
            echo json_encode(['error' => 'Username already exists']);
            return;
        }

        http_response_code(201);
        echo json_encode([
            'id' => $pdo->lastInsertId(),
            'username' => $username,
            'email' => $email !== '' ? $email : null,
        ]);
    }

    public static function updateNickname()
    {
        $userId = authenticate();
        $body = json_decode(file_get_contents('php://input'), true);
        $nickname = trim($body['nickname'] ?? '');

        $pdo = db();
        $stmt = $pdo->prepare('UPDATE users SET nickname = :nickname WHERE id = :id');
        $stmt->execute([
            ':nickname' => $nickname,
            ':id' => $userId,
        ]);

        $stmt = $pdo->prepare('SELECT id, username, email, nickname, created_at FROM users WHERE id = :id');
        $stmt->execute([':id' => $userId]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        echo json_encode([
            'message' => 'Nickname updated successfully',
            'user' => $user,
        ]);
    }
}
