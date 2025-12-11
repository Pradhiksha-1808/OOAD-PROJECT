<?php
session_start();
include 'config.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'customer'){
    header("Location: customer_login.php");
    exit;
}

$customer_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// Fetch transactions and loans
$transactions = $conn->query("SELECT * FROM transactions WHERE customer_id=$customer_id ORDER BY created_at DESC");
$loans = $conn->query("SELECT * FROM loans WHERE customer_id=$customer_id ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Account</title>
    <style>
        body { font-family: Arial,sans-serif; background:#f2f2f2; padding:20px; }
        h1 { text-align:center; color:#333; }
        table { width:100%; border-collapse: collapse; margin-bottom:30px; }
        th, td { padding:10px; border:1px solid #ccc; text-align:center; }
        th { background:#2CA58D; color:#fff; }
        a { text-decoration:none; color:white; background:#FF5A5F; padding:10px 20px; border-radius:8px; font-weight:bold; transition:0.3s; }
        a:hover { background:#E03B3E; }
    </style>
</head>
<body>

<h1>My Account - <?= htmlspecialchars($username) ?></h1>

<h2>Transactions</h2>
<table>
    <tr><th>ID</th><th>Amount</th><th>Type</th><th>Date</th></tr>
    <?php while($t = $transactions->fetch_assoc()) { ?>
    <tr>
        <td><?= $t['id'] ?></td>
        <td><?= number_format($t['amount'],2) ?></td>
        <td><?= ucfirst($t['type']) ?></td>
        <td><?= $t['created_at'] ?></td>
    </tr>
    <?php } ?>
</table>

<h2>Loans</h2>
<table>
    <tr><th>ID</th><th>Amount</th><th>Status</th><th>Date</th></tr>
    <?php while($l = $loans->fetch_assoc()) { ?>
    <tr>
        <td><?= $l['id'] ?></td>
        <td><?= number_format($l['loan_amount'],2) ?></td>
        <td><?= ucfirst($l['status']) ?></td>
        <td><?= $l['created_at'] ?></td>
    </tr>
    <?php } ?>
</table>

<div style="text-align:center;">
    <a href="customer_panel.php">🏠 Back to Dashboard</a>
</div>

</body>
</html>
