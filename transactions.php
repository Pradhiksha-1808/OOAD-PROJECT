<?php
session_start();
include 'config.php';
if(!isset($_SESSION['user_id']) || $_SESSION['role']!='admin'){ header("Location: admin_login.php"); exit; }

// Add transaction
if(isset($_POST['add_transaction'])){
    $customer_id = intval($_POST['customer_id']);
    $amount = floatval($_POST['amount']);
    $type = $_POST['type'];
    $conn->query("INSERT INTO transactions (customer_id, amount, type) VALUES ($customer_id, $amount, '$type')");
    header("Location: transactions.php"); exit;
}

// Delete transaction
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM transactions WHERE id=$id");
    header("Location: transactions.php"); exit;
}

// Fetch transactions
$transactions = $conn->query("SELECT t.id, c.username AS customer_name, t.amount, t.type, t.created_at 
                              FROM transactions t JOIN users c ON t.customer_id=c.id ORDER BY t.created_at DESC");
$customers = $conn->query("SELECT id, username FROM users WHERE role='customer'");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Transaction Panel</title>
    <style>
        body { font-family: Arial; background:#89f7fe; color:#000; padding:30px;}
        h1 { text-align:center; color:#fff; margin-bottom:30px; text-shadow:1px 1px 3px rgba(0,0,0,0.3);}
        table { width:95%; margin:auto; border-collapse:collapse; background:#fff; border-radius:10px; overflow:hidden; box-shadow:0 10px 25px rgba(0,0,0,0.2);}
        th,td { padding:12px; text-align:center; border-bottom:1px solid #ddd;}
        th { background:#2CA58D; color:#fff; }
        tr:hover { background:#f1f1f1; }
        form { width:300px; margin:20px auto; padding:20px; background:#fff; border-radius:10px; box-shadow:0 8px 20px rgba(0,0,0,0.2);}
        input,select,button { width:100%; padding:10px; margin:5px 0; font-size:16px; border-radius:6px; border:1px solid #ccc;}
        button { background:#2CA58D; color:#fff; border:none; cursor:pointer; }
        button:hover { background:#21846C; }
        a.action { text-decoration:none; padding:5px 10px; border-radius:5px; color:#fff; margin:0 3px; font-weight:bold; }
        a.delete { background:#dc3545; }
        .back { display:block; width:170px; margin:20px auto; text-align:center; padding:10px; background:#FF5A5F; color:#fff; text-decoration:none; border-radius:8px; font-weight:bold;}
        .back:hover { background:#E03B3E; }
    </style>
</head>
<body>

<h1>💰 Transaction Panel</h1>

<h3>Add Transaction</h3>
<form method="post">
    <select name="customer_id" required>
        <option value="">Select Customer</option>
        <?php while($c=$customers->fetch_assoc()){ ?>
            <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['username']) ?></option>
        <?php } ?>
    </select>
    <input type="number" step="0.01" name="amount" placeholder="Amount" required>
    <select name="type" required>
        <option value="credit">Credit</option>
        <option value="debit">Debit</option>
    </select>
    <button type="submit" name="add_transaction">Add Transaction</button>
</form>

<table>
    <tr><th>ID</th><th>Customer</th><th>Amount</th><th>Type</th><th>Date</th><th>Action</th></tr>
    <?php foreach($transactions as $t){ ?>
    <tr>
        <td><?= $t['id'] ?></td>
        <td><?= htmlspecialchars($t['customer_name']) ?></td>
        <td><?= number_format($t['amount'],2) ?></td>
        <td><?= ucfirst($t['type']) ?></td>
        <td><?= $t['created_at'] ?></td>
        <td>
            <a href="transactions.php?delete=<?= $t['id'] ?>" class="action delete" onclick="return confirm('Delete this transaction?')">🗑 Delete</a>
        </td>
    </tr>
    <?php } ?>
</table>

<a href="dashboard.php" class="back">🏠 Back to Dashboard</a>
</body>
</html>
