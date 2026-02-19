<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>National Online Voting Portal</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="#">Online Voting System</a>
        <div>
            <a href="register.php" class="btn btn-outline-light me-2">Register</a>
            <a href="login.php" class="btn btn-warning">Login</a>
        </div>
    </div>
</nav>

<!-- HERO SECTION -->
<section class="bg-primary text-white text-center p-5">
    <div class="container">
        <h1>Secure & Transparent Online Voting</h1>
        <p class="lead">Your Vote. Your Voice. Your Democracy.</p>
        <a href="register.php" class="btn btn-light btn-lg mt-3">Get Started</a>
    </div>
</section>

<!-- RULES SECTION -->
<section class="container mt-5">
    <h2 class="text-center mb-4">Rules & Regulations</h2>
    <ul class="list-group">
        <li class="list-group-item">✔ One voter can vote only once</li>
        <li class="list-group-item">✔ Valid email required for registration</li>
        <li class="list-group-item">✔ Votes cannot be modified after submission</li>
        <li class="list-group-item">✔ Election closes automatically when status is changed</li>
    </ul>
</section>

<!-- UPCOMING ELECTIONS -->
<section class="container mt-5">
    <h2 class="text-center mb-4">Upcoming Elections</h2>
    <div class="row">
        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-body">
                    <h5 class="card-title">Student Council 2026</h5>
                    <p class="card-text">Starts: March 10, 2026</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-body">
                    <h5 class="card-title">University Board Election</h5>
                    <p class="card-text">Starts: April 5, 2026</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- NEWS SECTION -->
<section class="container mt-5">
    <h2 class="text-center mb-4">Election News</h2>
    <div class="alert alert-info">
        New security measures added to ensure fair voting.
    </div>
</section>

<!-- FOOTER -->
<footer class="bg-dark text-white text-center p-3 mt-5">
    © 2026 Online Voting System | All Rights Reserved
</footer>

</body>
</html>
