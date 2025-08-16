<?php

// connect to database
require __DIR__ . '/../Database.php';
$config = require(__DIR__ . '/../config.php');
$db = new Database($config['database']);

$messageId = $_POST['message_id'] ?? null;

if ($messageId) {
    session_start();
    $db->query('DELETE FROM messages WHERE id = :id', ['id' => $messageId]);
    header('Location: /guestbook/view');
    exit;
}
