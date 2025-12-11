<?php
session_start();
if(!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}
include 'config.php';

$message = "";
$customer_name = $amount = $type = "";

// Handle form submission
if(isset($_POST['submit'])){
    $customer_name = $conn->real_escape_string($_POST['customer_name']);
    $amount = $conn->real_escape_string($_POST['amount']);
    $type = $conn->real_escape_string($_POST['type']);

    $conn->query("INSERT INTO transactions (customer_name, amount, type) VALUES ('$customer_name','$amount','$type')");
    $message = "Transaction added successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Transaction</title>
    <link rel="stylesheet" href="style.css">
    <style>
        form {
            max-width: 500px;
            margin: 30px auto;
            background: #B2DFDB;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        }
        input, select, button {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 16px;
        }
        button {
            background: #2CA58D;
            color: white;
            border: none;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.2s;
        }
        button:hover { background: #21846C; }
        .message {
            text-align: center;
            margin-bottom: 15px;
            color: green;
            font-weight: bold;
        }
        .back-card { display:block; margin: 20px auto; width:200px; text-align:center; padding:10px; background:#2CA58D; color:#fff; text-decoration:none; border-radius:10px; }
        .back-card:hover { background:#21846C; }
    </style>
</head>
<body>

<a href="transactions.php" class="back-card">🏠 Back to Transactions</a>

<h1 style="text-align:center;">➕ Add Transaction 💰</h1>

<?php if($message) echo "<div class='message'>$message</div>"; ?>

<form method="post">
    <input type="text" name="customer_name" placeholder="Customer Name" required value="<?= htmlspecialchars($customer_name) ?>">
    <input type="number" step="0.01" name="amount" placeholder="Amount" required value="<?= htmlspecialchars($amount) ?>">
    <select name="type" required>
        <option value="">Select Type</option>
        <option value="Credit" <?= $type=="Credit"?"selected":"" ?>>Credit</option>
        <option value="Debit" <?= $type=="Debit"?"selected":"" ?>>Debit</option>
    </select>
    <button type="submit" name="submit">Add Transaction</button>
</form>

</body>
</html>
