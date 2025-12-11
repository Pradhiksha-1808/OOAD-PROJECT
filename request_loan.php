<?php
session_start();
include 'config.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'customer'){
    header("Location: customer_login.php");
    exit;
}

$customer_id = $_SESSION['user_id'];
$username = $_SESSION['username'];
$message = '';

// Handle loan request
if(isset($_POST['request_loan'])){
    $loan_amount = $_POST['loan_amount'];
    $conn->query("INSERT INTO loans (customer_id, loan_amount) VALUES ($customer_id, $loan_amount)");
    $message = "✅ Loan request of $".number_format($loan_amount,2)." submitted!";
}

// Fetch updated loans
$loans = $conn->query("SELECT * FROM loans WHERE customer_id=$customer_id ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Request Loan</title>
    <style>
        body { font-family: Arial; background:#f2f2f2; padding:20px; text-align:center; }
        form { background:white; padding:20px; border-radius:15px; display:inline-block; margin-bottom:20px; }
        input, button { width:100%; padding:10px; margin:10px 0; font-size:16px; border-radius:5px; }
        button { background:#2CA58D; color:white; border:none; cursor:pointer; font-weight:bold; }
        button:hover { background:#21846C; }
        .msg { color:green; font-weight:bold; }
        table { width:100%; border-collapse:collapse; margin-top:20px; }
        th, td { padding:10px; border:1px solid #ccc; text-align:center; }
        th { background:#2CA58D; color:#fff; }
        a { display:inline-block; margin-top:20px; text-decoration:none; color:white; background:#FF5A5F; padding:10px 20px; border-radius:8px;}
        a:hover { background:#E03B3E; }
    </style>
</head>
<body>

<h1>Request Loan</h1>

<?php if($message) echo "<p class='msg'>$message</p>"; ?>

<form method="post">
    <input type="number" step="0.01" name="loan_amount" placeholder="Enter Loan Amount" required>
    <button type="submit" name="request_loan">Request</button>
</form>

<h2>Loan History</h2>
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

<a href="customer_panel.php">🏠 Back to Dashboard</a>

</body>
</html>
