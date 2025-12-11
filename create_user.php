<?php
session_start();
include 'config.php'; // DB connection

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: index.php");
    exit;
}

$message = '';

if(isset($_POST['create_user'])){
    $username = $conn->real_escape_string($_POST['username']);
    $password = $_POST['password'];
    $role = $_POST['role'];

    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert into database
    if($conn->query("INSERT INTO users (username, password, role) VALUES ('$username','$hashed_password','$role')")){
        $message = "User created successfully!";
    } else {
        $message = "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create User</title>
    <link rel="stylesheet" href="style.css">
    <style>
        form {
            max-width: 400px;
            margin: 50px auto;
            padding: 25px;
            background: #B2DFDB;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        }
        input, select, button {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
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
            transition: background 0.3s;
        }
        button:hover {
            background: #21846C;
        }
        .back-card {
            display: inline-block;
            margin: 10px auto;
            padding: 6px 14px;
            font-size: 13px;
            background: #2CA58D;
            color: #fff;
            text-decoration: none;
            border-radius: 8px;
            transition: background 0.3s, transform 0.2s;
        }
        .back-card:hover {
            background: #019875;
            transform: translateY(-2px);
        }
        .message {
            text-align: center;
            font-weight: bold;
            color: green;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<a href="dashboard.php" class="back-card">🏠 Back to Dashboard</a>

<h1 style="text-align:center;">➕ Create New User</h1>

<?php if($message) echo "<div class='message'>$message</div>"; ?>

<form method="post">
    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <select name="role" required>
        <option value="">Select Role</option>
        <option value="admin">Admin</option>
        <option value="customer">Customer</option>
    </select>
    <button type="submit" name="create_user">Create User</button>
</form>

</body>
</html>
