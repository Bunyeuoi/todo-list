<?php

require_once __DIR__ . '/config.php';


function redirect(string $url) {
    header("Location: $url");
    exit;
}


function isLoggedIn(): bool {
    return !empty($_SESSION['user_id']);
}


function requireLogin() {
    if (!isLoggedIn()) {
        redirect('login.php');
    }
}

function e(?string $string): string {
    return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
}


function getStatusOptions(): array {
    return [
        'pending'     => 'Pending',
        'in_progress' => 'In Progress',
        'completed'   => 'Completed',
    ];
}
