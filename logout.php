<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_token();
    $_SESSION = [];
    session_destroy();
}
redirect('index.php');
