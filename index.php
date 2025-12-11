<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>🏦 Bank Management System</title>
<style>
    /* Reset some default styles */
    * { margin: 0; padding: 0; box-sizing: border-box; }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: linear-gradient(135deg, #89f7fe 0%, #66a6ff 100%);
        height: 100vh;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        color: #fff;
    }

    h1 {
        font-size: 3em;
        margin-bottom: 50px;
        text-shadow: 2px 2px 10px rgba(0,0,0,0.2);
    }

    .button-container {
        display: flex;
        gap: 40px;
        flex-wrap: wrap;
        justify-content: center;
    }

    .btn {
        background: #2CA58D;
        color: white;
        text-decoration: none;
        font-size: 1.5em;
        padding: 25px 50px;
        border-radius: 15px;
        font-weight: bold;
        box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        transition: transform 0.3s, box-shadow 0.3s, background 0.3s;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .btn:hover {
        background: #21846C;
        transform: translateY(-5px);
        box-shadow: 0 12px 25px rgba(0,0,0,0.3);
    }

    .btn span {
        font-size: 1.8em;
    }

    @media (max-width: 600px) {
        .btn {
            width: 80%;
            justify-content: center;
        }
    }
</style>
</head>
<body>

<h1>🏦 Bank Management System</h1>

<div class="button-container">
    <a href="admin_login.php" class="btn"><span>🛠️</span> Admin Login</a>
    <a href="customer_login.php" class="btn"><span>👤</span> Customer Login</a>
</div>

</body>
</html>
