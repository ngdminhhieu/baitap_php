<?php
require_once __DIR__ . '/../includes/functions.php';
if (is_logged_in()) {
    redirect('public/dashboard.php');
} else {
    redirect('public/login.php');
}

