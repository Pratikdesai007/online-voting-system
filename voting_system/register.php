<?php
include "db.php";

$message = "";
$error = "";

if (isset($_POST['register'])) {

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = "SELECT * FROM voters WHERE email='$email'";
    $check_result = mysqli_query($conn, $check);

    if (mysqli_num_rows($check_result) > 0) {
        $error = "Email already registered!";
    } else {

        $sql = "INSERT INTO voters (name, email, password)
                VALUES ('$name', '$email', '$password')";

        if (mysqli_query($conn, $sql)) {
            $message = "Registration Successful! You can now login.";
        } else {
            $error = "Something went wrong.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register - Online Voting</title>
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

        .register-box {
            width: 350px;
            padding: 40px;
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            border-radius: 12px;
            color: white;
        }

        .register-box h2 {
            text-align: center;
            margin-bottom: 25px;
        }

        .register-box input {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: none;
            border-radius: 6px;
        }

        .register-box button {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 6px;
            background: #ffcc00;
            font-weight: bold;
            cursor: pointer;
        }

        .register-box button:hover {
            background: #e6b800;
        }

        .error {
            background: #ff4d4d;
            padding: 8px;
            margin-bottom: 15px;
            border-radius: 5px;
            text-align: center;
        }

        .success {
            background: #28a745;
            padding: 8px;
            margin-bottom: 15px;
            border-radius: 5px;
            text-align: center;
        }

        .register-box a {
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
    <h1>Join the Voting Portal</h1>
    <p>
        Register securely and participate in democratic elections.
        <br><br>
        One voter. One vote. Total transparency.
    </p>
</div>

<div class="right-panel">
    <div class="register-box">
        <h2>Register</h2>

        <?php if ($error != "") { ?>
            <div class="error"><?php echo $error; ?></div>
        <?php } ?>

        <?php if ($message != "") { ?>
            <div class="success"><?php echo $message; ?></div>
        <?php } ?>

        <form method="POST">
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="register">Create Account</button>
        </form>

        <a href="login.php">Already have an account? Login</a>
    </div>
</div>

</body>
</html>
