<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include "db.php";

$error = "";

if (isset($_POST['login'])) {

    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM voters WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

    if (!$result) {
        die("Query Failed: " . mysqli_error($conn));
    }

    if (mysqli_num_rows($result) == 1) {

        $row = mysqli_fetch_assoc($result);

        if (password_verify($password, $row['password'])) {

            $_SESSION['voter_id'] = $row['id'];
            $_SESSION['voter_name'] = $row['name'];

            header("Location: home.php");  // IMPORTANT
            exit();

        } else {
            $error = "Invalid Password!";
        }

    } else {
        $error = "Email not found!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - Online Voting</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            height: 100vh;
            display: flex;
            background: linear-gradient(135deg, #1e3c72, #2a5298);
        }

        .left-panel {
            width: 50%;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 80px;
        }

        .left-panel h1 {
            font-size: 42px;
            margin-bottom: 20px;
        }

        .left-panel p {
            font-size: 18px;
            opacity: 0.9;
        }

        .right-panel {
            width: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-box {
            width: 350px;
            padding: 40px;
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            border-radius: 12px;
            color: white;
        }

        .login-box h2 {
            text-align: center;
            margin-bottom: 25px;
        }

        .login-box input {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: none;
            border-radius: 6px;
        }

        .login-box button {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 6px;
            background: #ffcc00;
            font-weight: bold;
            cursor: pointer;
        }

        .login-box button:hover {
            background: #e6b800;
        }

        .error {
            background: #ff4d4d;
            padding: 8px;
            margin-bottom: 15px;
            border-radius: 5px;
            text-align: center;
        }

        .login-box a {
            display: block;
            margin-top: 15px;
            text-align: center;
            color: #fff;
            text-decoration: none;
        }
    </style>
</head>

<body>

<div class="left-panel">
    <h1>Online Voting System</h1>
    <p>
        Secure. Transparent. Reliable.
        <br><br>
        Participate in elections with confidence.
    </p>
</div>

<div class="right-panel">
    <div class="login-box">
        <h2>Login</h2>

        <?php if ($error != "") { ?>
            <div class="error"><?php echo $error; ?></div>
        <?php } ?>

        <form method="POST">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login">Login</button>
        </form>

        <a href="register.php">Create Account</a>
    </div>
</div>

</body>
</html>
