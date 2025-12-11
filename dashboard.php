<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role']!='admin'){
    header("Location: admin_login.php");
    exit;
}
$username = $_SESSION['username'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg,#89f7fe,#66a6ff);
            margin: 0;
            padding: 0;
            color: #fff;
        }
        h1 {
            text-align: center;
            padding: 30px 0;
            text-shadow: 1px 1px 3px rgba(0,0,0,0.3);
        }

        /* Cards container */
        .dashboard {
            display: flex;
            flex-wrap: nowrap; /* keep all cards in one row */
            justify-content: center;
            gap: 40px;
            padding: 40px 20px;
            overflow-x: auto; /* scroll if screen too small */
        }

        /* Individual card */
        .card {
            background: #ffffffcc;
            color: #000;
            width: 250px;
            height: 180px;
            border-radius: 20px;
            text-decoration: none;
            font-size: 20px;
            font-weight: bold;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.3);
        }

        .card span.emoji {
            font-size: 50px;
            margin-bottom: 10px;
        }

        /* Logout button */
        .logout {
            text-align: center;
            margin: 20px;
        }

        .logout a {
            text-decoration: none;
            color: white;
            background: #FF5A5F;
            padding: 8px 20px; /* smaller than card */
            border-radius: 8px;
            font-weight: bold;
            font-size: 14px;
            transition: background 0.3s;
        }

        .logout a:hover {
            background: #E03B3E;
        }
    </style>
</head>
<body>
    <h1>🏦 Bank Management Dashboard</h1>

    <div class="dashboard">
        <a href="customers.php" class="card"><span class="emoji">👥</span>Customer Panel</a>
        <a href="transactions.php" class="card"><span class="emoji">💰</span>Transaction Panel</a>
        <a href="loans.php" class="card"><span class="emoji">📄</span>Loan Panel</a>
        <a href="generate_report.php" class="card"><span class="emoji">📊</span>Generate Report</a>
    </div>

    <div class="logout">
        <a href="logout.php">🚪 Logout</a>
    </div>
</body>
</html>
