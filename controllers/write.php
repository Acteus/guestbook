<?php

$documentTitle = "Write Message";
$pageTitle = "Write a Message";
$pageDescription = "Share your thoughts and messages with others";
$error = "";
$username = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // connect to the database and excute a query (new version of the code)
    require '../Database.php';
    $config = require('../config.php');
    $db = new Database($config['database']);

    if (!isset($_SESSION['user_id'])) {
        $error = "You must be logged in to post a message";
        require('views/write.view.php');
        return;
    }

    $statement = $db->query('SELECT username FROM users WHERE id = :user_id', [':user_id' => $_SESSION['user_id']]);
    $username = $statement->fetchColumn();

    $message = $_POST['message'] ?? '';

    if ($username && $message) {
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
        $error = "Please fill in the message field";
    }

    require('views/write.view.php');
} else {
    require('views/write.view.php');
}
