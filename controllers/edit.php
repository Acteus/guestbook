<?php

// connect to database
require __DIR__ . '/../Database.php';
$config = require(__DIR__ . '/../config.php');
$db = new Database($config['database']);



