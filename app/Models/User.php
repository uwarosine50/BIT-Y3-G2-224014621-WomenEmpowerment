<?php

class User
{
    private PDO $conn;

    public function __construct(PDO $db)
    {
        $this->conn = $db;
    }

    public function findByEmail($email)
    {
        $stmt = $this->conn->prepare("
            SELECT
                user_id,
                username,
                email,
                password_hash,
                role
            FROM users
            WHERE email = ?
            LIMIT 1
        ");

        $stmt->execute([$email]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function register($username, $email, $password)
    {
        $hash = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        $stmt = $this->conn->prepare("
            INSERT INTO users
                (username, email, password_hash, role)
            VALUES
                (?, ?, ?, 'woman')
        ");

        return $stmt->execute([
            $username,
            $email,
            $hash
        ]);
    }
}