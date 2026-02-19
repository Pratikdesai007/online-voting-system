<?php
session_start();
include "db.php";

/* Set timezone */
date_default_timezone_set("Asia/Kolkata");

if (!isset($_SESSION['voter_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['election_id'])) {
    header("Location: home.php");
    exit();
}

$election_id = intval($_GET['election_id']);

$election_query = mysqli_query($conn,
    "SELECT * FROM elections WHERE id = $election_id");

if (mysqli_num_rows($election_query) == 0) {
    header("Location: home.php");
    exit();
}

$election = mysqli_fetch_assoc($election_query);

/* Convert times */
$current_time = time();
$result_time = strtotime($election['result_time']);

$result_announced = ($current_time >= $result_time);

/* ======================================= */
/* IF RESULT NOT ANNOUNCED → SHOW TIMER  */
/* ======================================= */
if (!$result_announced) {

    $seconds_remaining = $result_time - $current_time;

?>
<!DOCTYPE html>
<html>
<head>
    <title>Results Pending</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg,#1e3c72,#2a5298);
            min-height: 100vh;
            color: white;
        }
        #countdown {
            font-size: 32px;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="container py-5 text-center">

    <h2><?php echo $election['title']; ?></h2>

    <div class="alert alert-info mt-4">
        Official results will be announced in:
    </div>

    <div id="countdown" class="mt-3"></div>

    <a href="home.php" class="btn btn-light mt-4">Back to Dashboard</a>

</div>

<script>
var seconds = <?php echo $seconds_remaining; ?>;

function updateCountdown() {

    if (seconds <= 0) {
        location.reload();
    }

    var days = Math.floor(seconds / (3600*24));
    var hours = Math.floor((seconds % (3600*24)) / 3600);
    var minutes = Math.floor((seconds % 3600) / 60);
    var secs = seconds % 60;

    document.getElementById("countdown").innerHTML =
        days + "d " + hours + "h " + minutes + "m " + secs + "s";

    seconds--;
}

setInterval(updateCountdown, 1000);
updateCountdown();
</script>

</body>
</html>
<?php
exit();
}

/* ======================================= */
/* RESULT ANNOUNCED → SHOW OFFICIAL DATA */
/* ======================================= */

/* Total Registered Voters */
$total_voters_query = mysqli_query($conn,
    "SELECT COUNT(*) as total FROM voters");
$total_voters = mysqli_fetch_assoc($total_voters_query)['total'];

/* Total Votes */
$total_votes_query = mysqli_query($conn,
    "SELECT COUNT(*) as total FROM votes
     WHERE election_id = $election_id");
$total_votes = mysqli_fetch_assoc($total_votes_query)['total'];

$remaining_votes = $total_voters - $total_votes;

/* Candidate Vote Count */
$candidates_query = mysqli_query($conn,
    "SELECT c.id, c.name, c.party,
            COUNT(v.id) as vote_count
     FROM candidates c
     LEFT JOIN votes v
     ON c.id = v.candidate_id
     AND v.election_id = $election_id
     WHERE c.election_id = $election_id
     GROUP BY c.id");

/* Winner */
$winner_query = mysqli_query($conn,
    "SELECT c.name, c.party, COUNT(v.id) as total_votes
     FROM candidates c
     LEFT JOIN votes v
     ON c.id = v.candidate_id
     AND v.election_id = $election_id
     WHERE c.election_id = $election_id
     GROUP BY c.id
     ORDER BY total_votes DESC
     LIMIT 1");

$winner = mysqli_fetch_assoc($winner_query);
?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo $election['title']; ?> - Official Results</title>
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
        .progress {
            height: 20px;
            border-radius: 10px;
        }
    </style>
</head>
<body>

<div class="container py-5">

    <h2><?php echo $election['title']; ?> - Official Results</h2>
    <a href="home.php" class="btn btn-light btn-sm mb-4">← Back</a>

    <div class="mb-4">
        <div>Total Registered Voters: <strong><?php echo $total_voters; ?></strong></div>
        <div>Total Votes Cast: <strong><?php echo $total_votes; ?></strong></div>
        <div>Remaining Votes: <strong><?php echo $remaining_votes; ?></strong></div>
    </div>

    <?php if ($total_votes > 0) { ?>
    <div class="alert alert-success mb-4">
        <strong>Official Winner:</strong>
        <?php echo $winner['name']; ?> (<?php echo $winner['party']; ?>)
        with <?php echo $winner['total_votes']; ?> votes.
    </div>
    <?php } ?>

    <div class="row g-4">
    <?php while ($candidate = mysqli_fetch_assoc($candidates_query)) {

        $vote_count = $candidate['vote_count'];
        $percentage = $total_votes > 0 ? ($vote_count / $total_votes) * 100 : 0;
    ?>
        <div class="col-md-6">
            <div class="card p-4">
                <h4><?php echo $candidate['name']; ?></h4>
                <p><?php echo $candidate['party']; ?></p>
                <div>Votes: <?php echo $vote_count; ?></div>
                <div class="progress mt-2">
                    <div class="progress-bar bg-warning"
                         style="width: <?php echo $percentage; ?>%">
                    </div>
                </div>
                <small><?php echo round($percentage,2); ?>%</small>
            </div>
        </div>
    <?php } ?>
    </div>

</div>

</body>
</html>
