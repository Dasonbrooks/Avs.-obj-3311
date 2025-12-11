<?php
session_start();
include 'db.php';


if (!isset($_SESSION['athlete_id'])) {
    header("Location: login.php");
    exit();
}

$athlete_id = $_SESSION['athlete_id'];

// Find athlete info
$stmt = $conn->prepare("SELECT name, position, weight FROM athletes WHERE athlete_id=?");
$stmt->bind_param("i", $athlete_id);
$stmt->execute();
$athlete_result = $stmt->get_result();
$athlete = $athlete_result->fetch_assoc();
$stmt->close();

// Fetch all lifts by this athlete
$stmt = $conn->prepare("SELECT lift_type, weight, date FROM lifts WHERE athlete_id=? ORDER BY date DESC");
$stmt->bind_param("i", $athlete_id);
$stmt->execute();
$lifts_result = $stmt->get_result();
$lifts = $lifts_result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// 
// 1. Prepared statements protect against SQL injection.
// 2. fetch_all() returns an array of all lifts to loop in HTML table.
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Stats | Idaho State Sports</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="styles.css">
</head>
<body>
<header class="navbar">
  <div class="logo">IDAHO STATE SPORTS</div>
  <nav>
    <a href="index.php">Home</a>
    <a href="my-stats.php" class="active">My Stats</a>
    <a href="athletes.php">Athletes</a>
    <a href="add-lift.php">Add Lift</a>
    <a href="leaderboards.php">Leaderboards</a>
    <a href="logout.php">Logout</a>
  </nav>
</header>

<main class="content container mt-4">
<section class="hero">
  <h1>My Stats Dashboard</h1>
  <p>Welcome back, <?php echo htmlspecialchars($athlete['name']); ?>! Track your personal records and progress here.</p>
</section>

<section class="profile mt-4">
  <h2> Athlete Profile</h2>
  <div class="profile-info">
    <p><strong>Name:</strong> <?php echo htmlspecialchars($athlete['name']); ?></p>
    <p><strong>Position:</strong> <?php echo htmlspecialchars($athlete['position']); ?></p>
    <p><strong>Weight:</strong> <?php echo htmlspecialchars($athlete['weight']); ?> lbs</p>
  </div>
</section>

<section class="stats-table mt-4">
  <h2> Lift History</h2>
  <table class="table table-striped">
    <thead>
      <tr>
        <th>Lift Type</th>
        <th>Weight Lifted (lbs)</th>
        <th>Date</th>
      </tr>
    </thead>
    <tbody>
      <?php if(!empty($lifts)): ?>
        <?php foreach($lifts as $lift): ?>
          <tr>
            <td><?php echo htmlspecialchars($lift['lift_type']); ?></td>
            <td><?php echo htmlspecialchars($lift['weight']); ?></td>
            <td><?php echo htmlspecialchars($lift['date']); ?></td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr>
          <td colspan="3">No lifts logged yet.</td>
        </tr>
      <?php endif; ?>
    </tbody>
  </table>
</section>
</main>
</body>
</html>
