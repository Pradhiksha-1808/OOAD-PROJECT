<?php
include 'config.php';

// Admin
$admin_password = password_hash("admin123", PASSWORD_DEFAULT);
$conn->query("UPDATE users SET password='$admin_password' WHERE username='admin'");

// Customer
$customer_password = password_hash("cust123", PASSWORD_DEFAULT);
$conn->query("UPDATE users SET password='$customer_password' WHERE username='customer1'");

echo "Passwords fixed successfully!";
?>
