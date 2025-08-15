<?php

$documentTitle = "Write Message";
$pageTitle = "Write a Message";
$pageDescription = "Share your thoughts and messages with others";
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    session_start();
    // connect to the database and excute a query (new version of the code)
    require 'Database.php';
    $config = require('config.php');
    $db = new Database($config['database']);

    $name = $_POST['name'] ?? '';
    $message = $_POST['message'] ?? '';

    if ($name && $message) {
        $insertMessageQuery = 'INSERT INTO messages (name, message) VALUES (:name, :message)';
        $db->query($insertMessageQuery, [
            ':name' => $name,
            ':message' => $message
        ]);
        try {
        } catch (PDOException $e) {
            $error = "Error: " . $e->getMessage();
        }
    }
} else {
    require('views/write.view.php');
}
