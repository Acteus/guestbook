<?php

$documentTitle = "Write Message";
$pageTitle = "Write a Message";
$pageDescription = "Share your thoughts and messages with others";
$error = "";


require('views/write.view.php');

// connect to the database and excute a query (new version of the code)

require 'Database.php';

$config = require('config.php');

$db = new Database($config['database']);