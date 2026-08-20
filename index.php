<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Home</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            min-height: 100vh;

            display: flex;
            justify-content: center;
            align-items: center;

            background: linear-gradient(135deg, #fff4e6, #ffe0b2);
        }

        /* กล่องหลัก */
        .welcome-box {
            width: 420px;
            padding: 40px;

            background: white;
            border-radius: 20px;

            text-align: center;

            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.12);

            position: relative;
            overflow: hidden;
        }

        /* เส้นตกแต่งด้านบน */
        .welcome-box::before {
            content: "";
            position: absolute;

            top: 0;
            left: 0;

            width: 100%;
            height: 6px;

            background: linear-gradient(
                90deg,
                #f39c12,
                #e67e22,
                #ffb347
            );
        }

        .icon {
            width: 70px;
            height: 70px;

            margin: 0 auto 20px;

            display: flex;
            justify-content: center;
            align-items: center;

            background: #fff3e0;
            border-radius: 50%;

            font-size: 32px;
        }

        h1 {
            color: #e67e22;
            font-size: 28px;

            margin-bottom: 10px;
        }

        .welcome-text {
            color: #666;
            font-size: 16px;

            margin-bottom: 28px;
        }

        .username {
            color: #d35400;
            font-weight: bold;
        }

        /* ปุ่ม Logout */
        .logout-button {
            display: inline-block;

            padding: 12px 28px;

            background: #f39c12;
            color: white;

            text-decoration: none;

            border-radius: 10px;

            font-size: 15px;
            font-weight: bold;

            transition: 0.2s;
        }

        .logout-button:hover {
            background: #e67e22;
            transform: translateY(-2px);

            box-shadow: 0 5px 15px rgba(230, 126, 34, 0.25);
        }

        .logout-button:active {
            transform: translateY(0);
        }

        .small-text {
            margin-top: 20px;

            color: #aaa;
            font-size: 12px;
        }
    </style>
</head>

<body>

<?php

session_start();

if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit;
}

?>

    <div class="welcome-box">

        <div class="icon">
            👋
        </div>

        <h1>Welcome!</h1>

        <p class="welcome-text">
            สวัสดีคุณ
            <span class="username">
                <?= htmlspecialchars($_SESSION["username"]) ?>
            </span>
        </p>

        <a href="logout.php" class="logout-button">
            Logout
        </a>

        <p class="small-text">
            ยินดีต้อนรับเข้าสู่ระบบ
        </p>

    </div>

</body>

</html>