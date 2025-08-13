<?php

if (isset($_SESSION['user'])) {
    require('views/partials/messageform.php');
} else {
    require('views/partials/signinform.php');
}
