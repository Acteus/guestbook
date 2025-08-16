<?php

// connect to database
require __DIR__ . '/../Database.php';
$config = require(__DIR__ . '/../config.php');
$db = new Database($config['database']);

$messageId = $_POST['message_id'] ?? null;
$updatedMessage = $_POST['updated-message'] ?? null;

if ($messageId && $updatedMessage) {
    session_start();
    $db->query('UPDATE messages SET message = :message WHERE id = :id', [
        'message' => $updatedMessage,
        'id' => $messageId
    ]);
    header('Location: /guestbook/view');
    exit;
}
