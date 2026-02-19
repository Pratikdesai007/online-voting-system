<?php
session_start();
include "db.php";

if (!isset($_SESSION['voter_id'])) {
    header("Location: login.php");
    exit();
}

$voter_id = $_SESSION['voter_id'];
$current_time = date("Y-m-d H:i:s");

$elections = mysqli_query($conn, "SELECT * FROM elections ORDER BY start_date DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Election Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            min-height: 100vh;
        }

        .navbar {
            background: rgba(0,0,0,0.4);
        }

        .card {
            border: none;
            border-radius: 15px;
            backdrop-filter: blur(10px);
            background: rgba(255,255,255,0.1);
            color: white;
        }

        .status-voted {
            color: #00ff88;
            font-weight: 600;
        }

        .status-closed {
            color: #ff4d4d;
            font-weight: 600;
        }

        .btn-vote {
            background: #ffcc00;
            font-weight: 600;
            border-radius: 8px;
        }

        .btn-vote:hover {
            background: #e6b800;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark px-4">
    <div class="container-fluid">
        <span class="navbar-brand">Online Voting System</span>
        <div class="text-white">
            Welcome, <?php echo $_SESSION['voter_name']; ?>
            <a href="logout.php" class="btn btn-danger btn-sm ms-3">Logout</a>
        </div>
    </div>
</nav>

<div class="container py-5">

    <h2 class="text-white mb-4">Election Dashboard</h2>

    <div class="row g-4">

    <?php while ($election = mysqli_fetch_assoc($elections)) {

        $election_id = $election['id'];

        $check_vote = mysqli_query($conn,
            "SELECT id FROM votes 
             WHERE voter_id = $voter_id 
             AND election_id = $election_id");

        $already_voted = mysqli_num_rows($check_vote) > 0;

        $is_active = (
            $election['status'] == 'active' &&
            $current_time >= $election['start_date'] &&
            $current_time <= $election['end_date']
        );
    ?>

        <div class="col-md-6">
            <div class="card shadow p-4 h-100">
                <h4><?php echo $election['title']; ?></h4>
                <p><?php echo $election['description']; ?></p>

                <div class="mt-3">
                <?php if ($already_voted) { ?>
                     <div class="status-voted mb-2">✔ You already voted</div>
                <?php } elseif (!$is_active) { ?>
                     <div class="status-closed mb-2">✖ Election Closed</div>
                <?php } else { ?>
                     <a href="candidates.php?election_id=<?php echo $election_id; ?>" 
                         class="btn btn-vote me-2">
                         Vote Now
                     </a>
<?php } ?>

<a href="results.php?election_id=<?php echo $election_id; ?>" 
   class="btn btn-outline-light btn-sm">
    View Results
</a>

                </div>

            </div>
        </div>

    <?php } ?>

    </div>

</div>

</body>
</html>
