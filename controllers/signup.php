<?php

$documentTitle = "Sign Up";
$pageTitle = "Sign Up";
$pageDescription = "Create an account to be able to leave a message in the guestbook.";
$error = "";
unset($_SESSION['signup_error']);
$error = $_SESSION['signup_error'] ?? '';

// If it's a POST request, process the signup
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    session_start();
    // Connect to database
    require __DIR__ . '/../Database.php';
    $config = require(__DIR__ . '/../config.php');
    $db = new Database($config['database']);

    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($username && $password) {

        $checkUserQuery = 'SELECT COUNT(*) FROM users WHERE username = :username';

        try {
            $userExists = $db->query($checkUserQuery, [':username' => $username])->fetchColumn();

            if ($userExists > 0) {
                $_SESSION['signup_error'] = "Username already exists. Please choose a different one.";
                header('Location: /guestbook/signup');
                exit;
            } else {

                $createUserQuery = 'INSERT INTO users (username, password) VALUES (:username, :password)';
                $db->query($createUserQuery, [
                    ':username' => $username,
                    ':password' => password_hash($password, PASSWORD_DEFAULT)
                ]);

                $_SESSION['user'] = $username;

                $newUserId = $db->connection->lastInsertId();
                $_SESSION['user_id'] = $newUserId;

                header('Location: /guestbook/');
                exit;
            }
        } catch (PDOException $e) {
            $_SESSION['signup_error'] = "Error: " . $e->getMessage();
            header('Location: /guestbook/signup');
            exit;
        }
    } else {
        $_SESSION['signup_error'] = "Please enter both username and password";
        header('Location: /guestbook/signup');
        exit;
    }
} else {
    require(__DIR__ . '/../views/signup.view.php');
}
