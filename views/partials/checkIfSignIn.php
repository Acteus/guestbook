<?php

if (isset($_SESSION['user'])) {
    require('messageform.php');
} else {
    require('signinform.php');
}
