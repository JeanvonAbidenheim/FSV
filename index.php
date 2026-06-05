<?php
require 'config/auth.php';
if (!empty($_SESSION['nim'])) {
    header('Location: pages/dashboard.php');
} else {
    header('Location: login.php');
}
exit;