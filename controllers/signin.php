<?php

// connect to the database and excute a query (new version of the code)

require 'Database.php';

$config = require('config.php');

$db = new Database($config['database']);