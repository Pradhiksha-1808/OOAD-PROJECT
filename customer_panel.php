<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'customer'){
    header("Location: customer_login.php");
    exit;
}
$username = $_SESSION['username'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Customer Dashboard</title>
    <style>
        body { font-family: Arial; background: linear-gradient(135deg,#89f7fe,#66a6ff); margin:0; padding:0; }
        h1 { text-align:center; color:#fff; padding:20px; text-shadow:1px 1px 3px rgba(0,0,0,0.3); }
        .dashboard { display:flex; justify-content:center; gap:30px; padding:40px 20px; flex-wrap:wrap; }
        .card { background:#ffffffcc; width:250px; height:150px; display:flex; flex-direction:column; align-items:center; justify-content:center; border-radius:20px; box-shadow:0 10px 25px rgba(0,0,0,0.2); font-size:20px; font-weight:bold; color:#000; text-decoration:none; transition:transform 0.3s, box-shadow 0.3s;}
        .card:hover { transform:translateY(-10px); box-shadow:0 15px 30px rgba(0,0,0,0.3); }
        .card span { font-size:50px; margin-bottom:10px; }
        .logout { text-align:center; margin:20px; }
        .logout a { text-decoration:none; color:white; background:#FF5A5F; padding:12px 25px; border-radius:8px; font-weight:bold; transition:0.3s; }
        .logout a:hover { background:#E03B3E; }
    </style>
</head>
<body>
<h1>Welcome, <?= htmlspecialchars($username); ?> 👋</h1>
<div class="dashboard">
    <a href="my_account.php" class="card"><span>📝</span>My Account</a>
    <a href="send_transaction.php" class="card"><span>💰</span>Transactions</a>
    <a href="request_loan.php" class="card"><span>📄</span>Loan</a>
</div>
<div class="logout"><a href="logout.php">🚪 Logout</a></div>
</body>
</html>
