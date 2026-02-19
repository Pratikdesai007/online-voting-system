<?php
session_start();
include "db.php";

date_default_timezone_set("Asia/Kolkata");

if (!isset($_SESSION['voter_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['election_id'])) {
    header("Location: home.php");
    exit();
}

$voter_id = $_SESSION['voter_id'];
$election_id = intval($_GET['election_id']);

$election_query = mysqli_query($conn,
    "SELECT * FROM elections WHERE id = $election_id");

if (mysqli_num_rows($election_query) == 0) {
    header("Location: home.php");
    exit();
}

$election = mysqli_fetch_assoc($election_query);

/* Time control */
$current_time = time();
$start_time = strtotime($election['start_date']);
$end_time = strtotime($election['end_date']);
$result_time = strtotime($election['result_time']);

$voting_allowed = (
    $current_time >= $start_time &&
    $current_time <= $end_time &&
    $current_time < $result_time
);

/* Check if already voted */
$check_vote = mysqli_query($conn,
    "SELECT id FROM votes 
     WHERE voter_id = $voter_id 
     AND election_id = $election_id");

$already_voted = mysqli_num_rows($check_vote) > 0;

/* Handle Vote Submission */
if (isset($_POST['vote'])) {

    if (!$voting_allowed) {
        die("Voting period has expired.");
    }

    if ($already_voted) {
        die("You have already voted.");
    }

    $candidate_id = intval($_POST['candidate_id']);

    mysqli_query($conn,
        "INSERT INTO votes (voter_id, candidate_id, election_id)
         VALUES ($voter_id, $candidate_id, $election_id)");

    header("Location: home.php");
    exit();
}

/* Get Candidates */
$candidates = mysqli_query($conn,
    "SELECT * FROM candidates WHERE election_id = $election_id");
?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo $election['title']; ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg,#1e3c72,#2a5298);
            min-height: 100vh;
            color: white;
        }
        .card {
            background: rgba(255,255,255,0.1);
            border: none;
            border-radius: 15px;
        }
    </style>
</head>
<body>

<div class="container py-5">

    <h2><?php echo $election['title']; ?></h2>
    <a href="home.php" class="btn btn-light btn-sm mb-4">← Back to Dashboard</a>

    <?php if (!$voting_allowed) { ?>
        <div class="alert alert-danger">
            Voting has officially expired. You cannot cast a vote.
        </div>
    <?php } elseif ($already_voted) { ?>
        <div class="alert alert-success">
            You have already voted in this election.
        </div>
    <?php } ?>

    <div class="row g-4">

    <?php while ($row = mysqli_fetch_assoc($candidates)) { ?>

        <div class="col-md-4">
            <div class="card p-4 text-center h-100">
                <h4><?php echo $row['name']; ?></h4>
                <p><?php echo $row['party']; ?></p>

                <?php if ($voting_allowed && !$already_voted) { ?>
                    <form method="POST">
                        <input type="hidden" name="candidate_id" value="<?php echo $row['id']; ?>">
                        <button type="submit" name="vote" class="btn btn-warning mt-2">
                            Cast Vote
                        </button>
                    </form>
                <?php } else { ?>
                    <button class="btn btn-secondary mt-2" disabled>
                        Vote Expired
                    </button>
                <?php } ?>

            </div>
        </div>

    <?php } ?>

    </div>

</div>

</body>
</html>
