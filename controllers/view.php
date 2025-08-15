<?php

$documentTitle = "View Message";
$pageTitle = "View Message";
$pageDescription = "Here’s what other visitors have shared";

// connect to the database and excute a query (new version of the code)

require '../Database.php';
$config = require('../config.php');
$db = new Database($config['database']);

$showAllMessageQuery = 'SELECT * FROM messages ORDER BY id DESC';
$userMessages = $db->query($showAllMessageQuery)->fetchAll();

require('../views/view-message.view.php');
