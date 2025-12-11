<?php
session_start();
include 'config.php';

$message = "";

// LOGIN PROCESS
if (isset($_POST['login'])) {

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE username=? AND role='admin'");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();

        // DEBUG LINES — TEMPORARY
       // echo "Hash in DB: " . $user['password'] . "<br>";
      //  echo "Entered password: " . $password . "<br>";

        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role']     = $user['role'];

            header("Location: dashboard.php"); // Admin dashboard
            exit;
        } else {
            $message = "❌ Incorrect password!";
        }
    } else {
        $message = "❌ Admin not found!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <style>
        body { font-family: Arial; background: #66a6ff; text-align:center; padding-top:50px; }
        form { background:white; width:350px; padding:30px; margin:auto; border-radius:15px; }
        input,button { width:100%; padding:12px; margin:10px 0; font-size:16px; }
        button { background:#2CA58D; color:white; cursor:pointer; border:none; }
        .msg { color:red; font-weight:bold; }
        a.back { display:block; margin-top:15px; text-decoration:none; color:#333; }
    </style>
</head>
<body>

<h2>Admin Login</h2>

<form method="POST">
    <input type="text" name="username" placeholder="Enter Username" required>
    <input type="password" name="password" placeholder="Enter Password" required>
    <button type="submit" name="login">Login</button>

    <?php if($message) echo "<p class='msg'>$message</p>"; ?>
</form>

<a href="index.php" class="back">🏠 Back to Home</a>

</body>
</html>
