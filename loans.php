<?php
session_start();
include 'config.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: admin_login.php");
    exit;
}

// Add Loan
if(isset($_POST['add_loan'])){
    $customer_id = intval($_POST['customer_id']);
    $amount = floatval($_POST['amount']);

    // Insert into loans table
    $conn->query("INSERT INTO loans (customer_id, loan_amount, status, created_at) 
                  VALUES ($customer_id, $amount, 'pending', NOW())");
}

// Fetch loans with customer username
$loans = $conn->query("
    SELECT l.id, u.username, l.loan_amount, l.status, l.created_at
    FROM loans l
    JOIN users u ON l.customer_id = u.id
    ORDER BY l.created_at DESC
");

// Fetch all customers
$customers = $conn->query("SELECT id, username FROM users WHERE role='customer'");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Loan Management</title>
    <style>
        body { font-family: Arial, sans-serif; background:#f2f2f2; padding:30px; }
        h1 { text-align:center; color:#2CA58D; }
        form { text-align:center; margin-bottom:30px; }
        select, input, button { padding:10px; margin:5px; font-size:16px; }
        table { width:90%; margin:auto; border-collapse: collapse; background:#fff; box-shadow:0 5px 15px rgba(0,0,0,0.2); }
        th, td { padding:12px; text-align:center; border-bottom:1px solid #ddd; }
        th { background:#2CA58D; color:#fff; }
        tr:hover { background:#f1f1f1; }
        .back { text-align:center; margin-top:20px; }
        .back a { padding:10px 20px; background:#FF5A5F; color:#fff; text-decoration:none; border-radius:8px; }
        .back a:hover { background:#E03B3E; }
    </style>
</head>
<body>

<h1>📄 Loan Panel</h1>

<form method="POST">
    <select name="customer_id" required>
        <option value="">Select Customer</option>
        <?php while($c = $customers->fetch_assoc()) { ?>
            <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['username']) ?></option>
        <?php } ?>
    </select>
    <input type="number" name="amount" step="0.01" placeholder="Loan Amount" required>
    <button type="submit" name="add_loan">➕ Add Loan</button>
</form>

<h2>Loan List</h2>
<table>
    <tr>
        <th>ID</th>
        <th>Customer</th>
        <th>Amount</th>
        <th>Status</th>
        <th>Date</th>
    </tr>
    <?php while($l = $loans->fetch_assoc()) { ?>
    <tr>
        <td><?= $l['id'] ?></td>
        <td><?= htmlspecialchars($l['username']) ?></td>
        <td><?= number_format($l['loan_amount'], 2) ?></td>
        <td><?= ucfirst($l['status']) ?></td>
        <td><?= $l['created_at'] ?></td>
    </tr>
    <?php } ?>
</table>

<div class="back">
    <a href="dashboard.php">🏠 Back to Dashboard</a>
</div>

</body>
</html>
