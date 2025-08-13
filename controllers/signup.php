<?php

$documentTitle = "Sign Up";
$pageTitle = "Sign Up";
$pageDescription = "Create an account to be able to leave a message in the guestbook.";
$error = "";

// If it's a POST request, process the signup
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Connect to database
    require '../Database.php';
    $config = require('../config.php');
    $db = new Database($config['database']);

    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($username && $password) {
        // Check if username already exists
        $checkUserQuery = 'SELECT COUNT(*) FROM users WHERE username = :username';

        try {
            $userExists = $db->query($checkUserQuery, [':username' => $username])->fetchColumn();

            if ($userExists > 0) {
                $error = "Username already exists. Please choose a different one.";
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
            $error = "Error: " . $e->getMessage();
        }
    } else {
        $error = "Please enter both username and password";
    }
} else {
    // If it's a GET request, show the signup form
    require('../views/signup.view.php');
}
