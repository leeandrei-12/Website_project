<?php
session_start();

require "admin_config.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if (
        $username === ADMIN_USERNAME &&
        password_verify($password, ADMIN_PASSWORD_HASH)
    ) {
        session_regenerate_id(true);

        $_SESSION["is_admin"] = true;

        header("Location: admin_dashboard.php");
        exit();

    } else {
        $error = "Invalid username or password.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login | Project LaNL</title>

    <style>
        body {
            margin: 0;
            font-family: Georgia, serif;
            background: linear-gradient(rgba(0,0,0,.7), rgba(0,0,0,.7)),
                        url("bg1.jpg");
            background-size: cover;
            background-position: center;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-box {
            background: #e6dcc8;
            padding: 40px;
            width: 330px;
            border-radius: 12px;
            text-align: center;
        }

        h2 {
            color: #775221;
        }

        input {
            box-sizing: border-box;
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #b98239;
            border-radius: 5px;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #775221;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background: #b98239;
        }

        .error {
            color: darkred;
        }
    </style>
</head>

<body>

<div class="login-box">

    <h2>PROJECT LaNL</h2>
    <h3>ADMIN LOGIN</h3>

    <?php if ($error): ?>
        <p class="error">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endif; ?>

    <form method="POST">

        <input
            type="text"
            name="username"
            placeholder="Admin Username"
            required
        >

        <input
            type="password"
            name="password"
            placeholder="Admin Password"
            required
        >

        <button type="submit">LOGIN</button>

    </form>

</div>

</body>
</html>