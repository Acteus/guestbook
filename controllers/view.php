<?php

$documentTitle = "View Message";
$pageTitle = "View Message";
$pageDescription = "Here’s what other visitors have shared";
$userId = $_SESSION['user_id'] ?? null;



// connect to the database and excute a query (new version of the code)

require __DIR__ . '/../Database.php';
$config = require(__DIR__ . '/../config.php');
$db = new Database($config['database']);

$showAllMessageQuery = 'SELECT * FROM messages ORDER BY id DESC';
$userMessages = $db->query($showAllMessageQuery)->fetchAll();

require(__DIR__ . '/../views/view-message.view.php');
