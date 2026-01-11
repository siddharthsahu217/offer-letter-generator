<?php
require __DIR__ . '/../config/auth.php';

if (!empty($_SESSION['user_id'])) {
  header("Location: dashboard.php");
  exit;
}
// header("Location: login.php");
// exit;?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Offer Letter Generator | CRM</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
    body {
        margin: 0;
        font-family: Arial, Helvetica, sans-serif;
        background: linear-gradient(135deg, #1d2671, #c33764);
        height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
    }

    .container {
        background: #ffffff;
        color: #333;
        width: 420px;
        padding: 40px;
        border-radius: 12px;
        text-align: center;
        box-shadow: 0 20px 40px rgba(0,0,0,0.2);
    }

    .logo {
        font-size: 26px;
        font-weight: bold;
        margin-bottom: 10px;
        color: #1d2671;
    }

    .tagline {
        font-size: 14px;
        margin-bottom: 30px;
        color: #666;
    }

    .btn {
        display: inline-block;
        padding: 12px 30px;
        background: #1d2671;
        color: #fff;
        text-decoration: none;
        border-radius: 6px;
        font-weight: bold;
        transition: background 0.3s ease;
    }

    .btn:hover {
        background: #16205d;
    }

    .footer {
        margin-top: 30px;
        font-size: 12px;
        color: #999;
    }
</style>
</head>

<body>

<div class="container">
    <div class="logo">Offer Letter CRM</div>
    <div class="tagline">
        Generate, manage, and send professional offer letters<br>
        securely and effortlessly.
    </div>

    <a href="login.php" class="btn">Login to Continue</a>

    <div class="footer">
        © <?= date('Y') ?> Your Company Name
    </div>
</div>

</body>
</html>
