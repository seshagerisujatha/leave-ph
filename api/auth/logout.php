
<?php
require_once(__DIR__ . '/../config/database.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    ApiResponse::error('Method not allowed', 405);
}

session_start();
session_destroy();

ApiResponse::success(null, 'Logged out successfully');
?>
