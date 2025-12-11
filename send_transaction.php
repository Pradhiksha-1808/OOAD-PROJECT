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

// Handle sending money
if(isset($_POST['send_money'])){
    $recipient = $conn->real_escape_string($_POST['recipient']);
    $amount = floatval($_POST['amount']);

    // Check recipient exists
    $res = $conn->query("SELECT id FROM users WHERE username='$recipient' AND role='customer'");
    if($res->num_rows == 1){
        $recipient_data = $res->fetch_assoc();
        $recipient_id = $recipient_data['id'];

        // Insert debit for sender
        $conn->query("INSERT INTO transactions (customer_id, amount, type) VALUES ($customer_id, $amount, 'debit')");

        // Insert credit for recipient
        $conn->query("INSERT INTO transactions (customer_id, amount, type) VALUES ($recipient_id, $amount, 'credit')");

        $message = "✅ $amount sent to $recipient successfully!";
    } else {
        $message = "❌ Recipient not found!";
    }
}

// Fetch updated transactions for this customer
$transactions = $conn->query("SELECT * FROM transactions WHERE customer_id=$customer_id ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Send Money</title>
    <style>
        body { font-family: Arial; background:#f2f2f2; padding:20px; text-align:center; }
        h1 { margin-bottom:20px; }
        form { background:white; padding:20px; border-radius:15px; display:inline-block; margin-bottom:20px; }
        input, button { width:100%; padding:10px; margin:10px 0; font-size:16px; border-radius:5px; }
        button { background:#2CA58D; color:white; border:none; cursor:pointer; font-weight:bold; }
        button:hover { background:#21846C; }
        .msg { color:green; font-weight:bold; }
        table { width:100%; border-collapse:collapse; margin-top:20px; }
        th, td { padding:10px; border:1px solid #ccc; text-align:center; }
        th { background:#2CA58D; color:#fff; }
        a { display:inline-block; margin-top:20px; text-decoration:none; color:white; background:#FF5A5F; padding:10px 20px; border-radius:8px; }
        a:hover { background:#E03B3E; }
    </style>
</head>
<body>

<h1>Send Money</h1>

<?php if($message) echo "<p class='msg'>$message</p>"; ?>

<form method="post">
    <input type="text" name="recipient" placeholder="Recipient Username" required>
    <input type="number" step="0.01" name="amount" placeholder="Amount" required>
    <button type="submit" name="send_money">Send</button>
</form>

<h2>Transaction History</h2>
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

<a href="customer_panel.php">🏠 Back to Dashboard</a>

</body>
</html>
