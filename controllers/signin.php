<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    session_start();
    // connect to database
    require '../Database.php';
    $config = require('../config.php');
    $db = new Database($config['database']);

    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($username && $password) {
        // check if user exists in database
        $findUserQuery = 'SELECT * FROM users WHERE username = :username';

        try {
            $user = $db->query($findUserQuery, [':username' => $username])->fetch();

            if ($user && password_verify($password, $user['password'])) {
                // password is correct - sign in the user
                $_SESSION['user'] = $username;
                $_SESSION['user_id'] = $user['id'];

                // redirect back to write page
                header('Location: /guestbook/');
                exit;
            } else {
                $error = "Invalid username or password";
                header('Location: /guestbook/write');
            }
        } catch (PDOException $e) {
            $error = "Error: " . $e->getMessage();
            header('Location: /guestbook/write');
        }
    } else {
        $error = "Please enter both username and password";
        header('Location: /guestbook/write');
    }
} else {
    require('../views/write.view.php');
}
