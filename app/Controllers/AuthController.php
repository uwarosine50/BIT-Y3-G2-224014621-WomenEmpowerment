<?php

require_once __DIR__ . '/../models/User.php';

class AuthController
{
    private User $user;

    public function __construct(PDO $db)
    {
        $this->user = new User($db);
    }


    public function login($email, $password)
    {
        $user = $this->user->findByEmail($email);

        if (
            !$user ||
            !password_verify(
                $password,
                $user['password_hash']
            )
        ) {
            return false;
        }


        session_regenerate_id(true);


        $_SESSION['user_id'] =
            $user['user_id'];

        $_SESSION['username'] =
            $user['username'];

        $_SESSION['email'] =
            $user['email'];

        $_SESSION['role'] =
            $user['role'];


        return true;
    }


    public function register(
        $username,
        $email,
        $password
    ) {

        if (strlen($username) < 3) {
            return false;
        }


        if (
            !filter_var(
                $email,
                FILTER_VALIDATE_EMAIL
            )
        ) {
            return false;
        }


        if (strlen($password) < 8) {
            return false;
        }


        if (
            $this->user->findByEmail($email)
        ) {
            return false;
        }


        return $this->user->register(
            $username,
            $email,
            $password
        );
    }
}