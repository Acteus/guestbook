<?php

$user = $_SESSION['user'] ?? null;

$documentTitle = "Home";
if ($user) {
    $pageTitle = "Welcome back, " . htmlspecialchars($user) . " ✒️";
} else {
    $pageTitle = "Welcome to My Guestbook ✒️";
}
$pageDescription = "You can write a message or explore what others have written";

require(__DIR__ . '/../views/home.view.php');
