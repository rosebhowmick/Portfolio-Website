<?php
require_once __DIR__ . '/config.php';

function current_user(): ?array {
    return $_SESSION['user'] ?? null;
}

function require_login(): void {
    if (!current_user()) {
        header('Location: ../login.php');
        exit;
    }
}

function redirect(string $path): void {
    header("Location: $path");
    exit;
}
