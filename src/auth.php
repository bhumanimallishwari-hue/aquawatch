<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/utils.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function registerUser(string $username, string $email, string $password): bool
{
    try {
        $pdo = getPDO();

        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("
            INSERT INTO users (username, email, password_hash)
            VALUES (:username, :email, :password_hash)
        ");

        return $stmt->execute([
            ':username' => $username,
            ':email' => $email,
            ':password_hash' => $password_hash
        ]);

    } catch (PDOException $e) {
        return false;
    }
}

function loginUser(string $emailOrUsername, string $password): bool
{
    $pdo = getPDO();

    $stmt = $pdo->prepare("
        SELECT id, username, email, password_hash 
        FROM users 
        WHERE email = :email OR username = :username
        LIMIT 1
    ");

    $stmt->execute([
        ':email' => $emailOrUsername,
        ':username' => $emailOrUsername
    ]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password_hash'])) {

        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];

        $_SESSION['user'] = [
            'id' => $user['id'],
            'username' => $user['username'],
            'email' => $user['email']
        ];

        return true;
    }

    return false;
}

function logoutUser(): void
{
    $_SESSION = [];

    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();

        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params["path"],
            $params["domain"],
            $params["secure"],
            $params["httponly"]
        );
    }

    session_destroy();
}