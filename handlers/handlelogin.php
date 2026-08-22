<?php
session_start();

require_once __DIR__ . '/../core/validations.php';
require_once __DIR__ . '/../core/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    $errors = validateLogin($email, $password);

    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        header("Location: ../login.php");
        exit();
    }

    $jsonPath = __DIR__ . '/../data/users.json';
    $users    = getUsers($jsonPath);

    $authenticatedUser = null;

    foreach ($users as $user) {
        if ($user['email'] === $email && password_verify($password, $user['password'])) {
            $authenticatedUser = $user;
            break;
        }
    }

    if (!$authenticatedUser) {
        $_SESSION['errors'] = ["Invalid email or password."];
        header("Location: ../login.php");
        exit();
    }

    $_SESSION['user'] = [
        'name'  => $authenticatedUser['name'],
        'email' => $authenticatedUser['email']
    ];

    header("Location: ../profile.php");
    exit();
} else {
    header("Location: ../login.php");
    exit();
}