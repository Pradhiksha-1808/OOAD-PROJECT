<?php
session_start();
include 'config.php';
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: admin_login.php");
    exit;
}

// Fetch all customers
$customers = $conn->query("SELECT id, username FROM users WHERE role='customer' ORDER BY id ASC");

// Fetch all transactions with customer names
$transactions = $conn->query("
    SELECT t.id, c.username AS customer_name, t.amount, t.type, t.created_at
    FROM transactions t
    JOIN users c ON t.customer_id = c.id
    ORDER BY t.created_at DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Generate Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #89f7fe, #66a6ff);
            padding: 30px;
            color: #000;
        }
        h1, h2 {
            text-align: center;
            color: #fff;
            text-shadow: 1px 1px 3px rgba(0,0,0,0.3);
        }
        table {
            width: 90%;
            margin: 20px auto;
            border-collapse: collapse;
            background: #fff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }
        th, td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }
        th {
            background: #2CA58D;
            color: #fff;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
        /* Small Back Card */
        .back-card {
            display: inline-block;
            margin: 20px auto;
            padding: 10px 20px;
            background: #ffffffcc;
            color: #000;
            text-decoration: none;
            border-radius: 12px;
            font-weight: bold;
            font-size: 16px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .back-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.3);
        }
    </style>
</head>
<body>

<h1>📊 Generate Report</h1>

<h2>👥 Customer Details</h2>
<table>
    <tr>
        <th>ID</th>
        <th>Username</th>
    </tr>
    <?php while($c = $customers->fetch_assoc()) { ?>
    <tr>
        <td><?= $c['id'] ?></td>
        <td><?= htmlspecialchars($c['username']) ?></td>
    </tr>
    <?php } ?>
</table>

<h2>💰 Transaction History</h2>
<table>
    <tr>
        <th>ID</th>
        <th>Customer</th>
        <th>Amount</th>
        <th>Type</th>
        <th>Date</th>
    </tr>
    <?php while($t = $transactions->fetch_assoc()) { ?>
    <tr>
        <td><?= $t['id'] ?></td>
        <td><?= htmlspecialchars($t['customer_name']) ?></td>
        <td><?= number_format($t['amount'], 2) ?></td>
        <td><?= ucfirst($t['type']) ?></td>
        <td><?= $t['created_at'] ?></td>
    </tr>
    <?php } ?>
</table>

<a href="dashboard.php" class="back-card">🏠 Back to Dashboard</a>

</body>
</html>
