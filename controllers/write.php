<?php

$documentTitle = "Write Message";
$pageTitle = "Write a Message";
$pageDescription = "Share your thoughts and messages with others";
$error = "";
$username = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    session_start();
    // connect to the database and excute a query (new version of the code)
    require '../Database.php';
    $config = require('../config.php');
    $db = new Database($config['database']);

    $statement = $db->query('SELECT username FROM users WHERE id = :user_id', [':user_id' => $_SESSION['user_id']]);
    $username = $statement->fetchColumn();

    $message = $_POST['message'] ?? '';

    if ($name && $message) {
        $insertMessageQuery = 'INSERT INTO messages (user_id, name, message) VALUES (:user_id, :name, :message)';

        try {
            $db->query($insertMessageQuery, [
                ':user_id' => $_SESSION['user_id'],
                ':name' => $username,
                ':message' => $message
            ]);

            header('Location: /guestbook/view');
            exit;
        } catch (PDOException $e) {
            $error = "Error: " . $e->getMessage();
        }
    } else {
        $error = "Please fill in both name and message fields";
    }
} else {
    require('views/write.view.php');
}
