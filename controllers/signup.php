<?php

$documentTitle = "Sign Up";
$pageTitle = "Sign Up";
$pageDescription = "Create a new account";
require('views/signup.view.php');

// Connect to database
require 'Database.php';
$config = require('config.php');
$db = new Database($config['database']);

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if ($username && $password) {
    // Check if username already exists
    $checkUserQuery = 'SELECT COUNT(*) FROM users WHERE username = :username';

    try {
        $userExists = $db->query($checkUserQuery, [':username' => $username])->fetchColumn();

        if ($userExists > 0) {
            echo "Username already exists. Please choose a different one.";
        } else {
            // Create new user
            $createUserQuery = 'INSERT INTO users (username, password) VALUES (:username, :password)';
            $db->query($createUserQuery, [
                ':username' => $username,
                ':password' => password_hash($password, PASSWORD_DEFAULT)
            ]);

            // Auto sign-in the new user
            $_SESSION['user'] = $username;

            // Get the new user's ID using PDO's lastInsertId
            $newUserId = $db->connection->lastInsertId();
            $_SESSION['user_id'] = $newUserId;

            // Redirect to write page
            header('Location: /guestbook/write');
            exit;
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
} else {
    echo "Please enter both username and password";
}
