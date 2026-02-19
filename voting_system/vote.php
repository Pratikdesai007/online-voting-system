<?php
session_start();
include "db.php";

if (!isset($_SESSION['voter_id'])) {
    header("Location: login.php");
    exit();
}

$voter_id = $_SESSION['voter_id'];
$message = "";
$error = "";

/* Check if already voted */
$check_vote = "SELECT * FROM votes WHERE voter_id='$voter_id'";
$vote_result = mysqli_query($conn, $check_vote);

if (mysqli_num_rows($vote_result) > 0) {
    $already_voted = true;
} else {
    $already_voted = false;
}

/* Handle Vote Submission */
if (isset($_POST['vote']) && !$already_voted) {

    $candidate_id = $_POST['candidate_id'];

    $insert_vote = "INSERT INTO votes (voter_id, candidate_id)
                    VALUES ('$voter_id', '$candidate_id')";

    if (mysqli_query($conn, $insert_vote)) {
        $message = "Your vote has been recorded successfully!";
        $already_voted = true;
    } else {
        $error = "Something went wrong.";
    }
}

/* Fetch Candidates */
$candidates = mysqli_query($conn, "SELECT * FROM candidates");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cast Vote</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            color: white;
        }

        .navbar {
            background: rgba(0,0,0,0.4);
            padding: 15px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            background: red;
            padding: 8px 15px;
            border-radius: 5px;
        }

        .container {
            padding: 40px;
            text-align: center;
        }

        .cards {
            display: flex;
            justify-content: center;
            gap: 30px;
            flex-wrap: wrap;
            margin-top: 30px;
        }

        .card {
            background: rgba(255,255,255,0.1);
            padding: 25px;
            width: 250px;
            border-radius: 12px;
            backdrop-filter: blur(10px);
        }

        .card h3 {
            margin-bottom: 10px;
        }

        .card button {
            margin-top: 15px;
            padding: 10px;
            width: 100%;
            border: none;
            border-radius: 6px;
            background: #ffcc00;
            cursor: pointer;
            font-weight: bold;
        }

        .card button:hover {
            background: #e6b800;
        }

        .success {
            background: #28a745;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .error {
            background: #ff4d4d;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .disabled {
            opacity: 0.6;
            pointer-events: none;
        }
    </style>
</head>

<body>

<div class="navbar">
    <div>Welcome, <?php echo $_SESSION['voter_name']; ?></div>
    <a href="logout.php">Logout</a>
</div>

<div class="container">

    <h1>Cast Your Vote</h1>

    <?php if ($message != "") { ?>
        <div class="success"><?php echo $message; ?></div>
    <?php } ?>

    <?php if ($error != "") { ?>
        <div class="error"><?php echo $error; ?></div>
    <?php } ?>

    <?php if ($already_voted) { ?>
        <h3>You have already voted.</h3>
    <?php } ?>

    <div class="cards">

        <?php while ($row = mysqli_fetch_assoc($candidates)) { ?>

            <div class="card <?php if($already_voted) echo 'disabled'; ?>">
                <h3><?php echo $row['name']; ?></h3>
                <p><?php echo $row['party']; ?></p>

                <?php if (!$already_voted) { ?>
                    <form method="POST">
                        <input type="hidden" name="candidate_id" value="<?php echo $row['id']; ?>">
                        <button type="submit" name="vote">Vote</button>
                    </form>
                <?php } ?>

            </div>

        <?php } ?>

    </div>

</div>

</body>
</html>
