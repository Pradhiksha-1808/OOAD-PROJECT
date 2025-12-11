<?php
session_start();
include 'config.php';
if(!isset($_SESSION['user_id']) || $_SESSION['role']!='admin'){
    header("Location: admin_login.php"); exit;
}

// ADD CUSTOMER
if(isset($_POST['add_customer'])){
    $username = $conn->real_escape_string($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $conn->query("INSERT INTO users (username, password, role) VALUES ('$username','$password','customer')");
    header("Location: customers.php"); exit;
}

// UPDATE CUSTOMER
if(isset($_POST['edit_customer'])){
    $id = intval($_POST['id']);
    $username = $conn->real_escape_string($_POST['username']);
    $conn->query("UPDATE users SET username='$username' WHERE id=$id");
    header("Location: customers.php"); exit;
}

// DELETE CUSTOMER
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM users WHERE id=$id AND role='customer'");
    header("Location: customers.php"); exit;
}

// Fetch all customers
$customers = $conn->query("SELECT * FROM users WHERE role='customer'");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Customer Panel</title>
    <style>
        body { font-family: Arial; background: #89f7fe; color: #000; padding: 30px; }
        h1 { text-align:center; color:#fff; margin-bottom:30px; text-shadow:1px 1px 3px rgba(0,0,0,0.3);}
        table { width: 90%; margin:auto; border-collapse: collapse; background:#fff; border-radius:10px; overflow:hidden; box-shadow:0 10px 25px rgba(0,0,0,0.2);}
        th,td { padding:12px; text-align:center; border-bottom:1px solid #ddd; }
        th { background:#2CA58D; color:#fff; }
        tr:hover { background:#f1f1f1; }
        .back { display:block; width:150px; margin:20px auto; text-align:center; padding:10px; background:#FF5A5F; color:#fff; text-decoration:none; border-radius:8px; font-weight:bold; }
        .back:hover { background:#E03B3E; }
        form { width:300px; margin:20px auto; padding:20px; background:#fff; border-radius:10px; box-shadow:0 8px 20px rgba(0,0,0,0.2);}
        input, button { width:100%; padding:10px; margin:5px 0; font-size:16px; border-radius:6px; border:1px solid #ccc; }
        button { background:#2CA58D; color:#fff; border:none; cursor:pointer; }
        button:hover { background:#21846C; }
        a.action { text-decoration:none; padding:5px 10px; border-radius:5px; color:#fff; margin:0 3px; font-weight:bold; }
        a.edit { background:#ffc107; }
        a.delete { background:#dc3545; }
    </style>
</head>
<body>

<h1>👥 Customer Panel</h1>

<h3>Add New Customer</h3>
<form method="post">
    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit" name="add_customer">Add Customer</button>
</form>

<table>
    <tr><th>ID</th><th>Username</th><th>Actions</th></tr>
    <?php while($row=$customers->fetch_assoc()){ ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= htmlspecialchars($row['username']) ?></td>
        <td>
            <a href="edit_customer.php?id=<?= $row['id'] ?>" class="action edit">✏ Edit</a>
            <a href="customers.php?delete=<?= $row['id'] ?>" class="action delete" onclick="return confirm('Delete this customer?')">🗑 Delete</a>
        </td>
    </tr>
    <?php } ?>
</table>

<a href="dashboard.php" class="back">🏠 Back to Dashboard</a>
</body>
</html>
