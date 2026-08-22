<?php
session_start();

require_once __DIR__ . '/../core/validations.php';
require_once __DIR__ . '/../core/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    $errors = validateRegister($name, $email, $password);

    $jsonPath = __DIR__ . '/../data/users.json';
    $users    = getUsers($jsonPath);

    if (isEmailExists($users, $email)) {
        $errors[] = "Email is already registered.";
    }

    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        header("Location: ../register.php");
        exit();
    }

    $newUser = [
        'name'     => $name,
        'email'    => $email,
        'password' => password_hash($password, PASSWORD_DEFAULT)
    ];

    saveUser($jsonPath, $newUser);

    $_SESSION['success'] = "Account created successfully! Please login.";
    header("Location: ../login.php");
    exit();
} else {
    header("Location: ../register.php");
    exit();
}