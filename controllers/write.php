<?php


$documentTitle = "Write Message";
$pageTitle = "Write a Message";
$pageDescription = "Share your thoughts and messages with others";
$error = $_SESSION['login_error'] ?? '';
unset($_SESSION['login_error']);
$username = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    session_start();
    // connect to the database and excute a query (new version of the code)
    require __DIR__ . '/../Database.php';
    $config = require __DIR__ . '/../config.php';
    $db = new Database($config['database']);

    // Check if user is logged in FIRST
    if (!isset($_SESSION['user_id'])) {
        $error = "You must be logged in to post a message";
        require(__DIR__ . '/../views/write-with-error.view.php');
        exit;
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

    // Show error view if we get here
    require(__DIR__ . '/../views/write-with-error.view.php');
} else {
    require(__DIR__ . '/../views/write.view.php');
}
