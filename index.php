<?php
session_start();

// Redirect to login if not logged in
if (!isset($_SESSION['athlete_id'])) {
    header("Location: login.php");
    exit();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Idaho State Sports | Dashboard</title>
<link rel="stylesheet" href="styles.css">
</head>
<body>
<header class="navbar">
<div class="logo">IDAHO STATE SPORTS</div>
<nav>
  <a href="index.php" class="active">Home</a>
  <a href="my-stats.php">My Stats</a>
  <a href="athletes.php">Athletes</a>
  <a href="add-lift.php">Add Lift</a>
  <a href="leaderboards.php">Leaderboards</a>
  <a href="logout.php">Logout</a>
</nav>
</header>

<main class="content">
<section class="hero">
  <h1>Welcome to Bengal Athletics</h1>
  <p>Track your performance. Compete with teammates. Represent Idaho State with pride.</p>
</section>

<section class="cards">
  <div class="card">
    <h2>My Stats</h2>
    <p>View your lifts, progress, and history.</p>
    <a href="my-stats.php" class="btn">Go to My Stats</a>
  </div>
  <div class="card">
    <h2>Athletes</h2>
    <p>Check out all registered athletes and their progress.</p>
    <a href="athletes.php" class="btn">View Athletes</a>
  </div>
  <div class="card">
    <h2>Log a Lift</h2>
    <p>Submit your latest lift to stay on top of your goals.</p>
    <a href="add-lift.php" class="btn">Add Lift</a>
  </div>
</section>
</main>


</body>
</html>
