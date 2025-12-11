<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: index.php");
    exit;
}
include 'config.php';

$message = '';

if(isset($_POST['submit'])){
    $username = $conn->real_escape_string($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $conn->real_escape_string($_POST['role']);

    if($conn->query("INSERT INTO users (username, password, role) VALUES ('$username','$password','$role')")){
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
</head>
<body>

<!-- Small Back Button -->
<a href="dashboard.php" class="back-card">🏠 Back</a>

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
    <button type="submit" name="submit">Create User</button>
</form>

</body>
</html>
