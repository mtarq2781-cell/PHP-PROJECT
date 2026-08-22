<?php

function getUsers($filePath) {
    if (!file_exists($filePath)) {
        return [];
    }
    $content = file_get_contents($filePath);
    return json_decode($content, true) ?? [];
}

function saveUser($filePath, $userData) {
    $users = getUsers($filePath);
    $users[] = $userData;
    return file_put_contents($filePath, json_encode($users, JSON_PRETTY_PRINT));
}

function isEmailExists($users, $email) {
    foreach ($users as $user) {
        if ($user['email'] === $email) {
            return true;
        }
    }
    return false;
}