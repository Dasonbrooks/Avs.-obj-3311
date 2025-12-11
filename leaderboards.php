<?php
session_start();
include 'db.php';

// Redirect if not logged in
if (!isset($_SESSION['athlete_id'])) {
    header("Location: login.php");
    exit();
}

// Determine which lift to show, default to 'Bench'
$lift_type = isset($_GET['lift']) ? $_GET['lift'] : 'Bench';

// Fetch leaderboard for the selected lift
$stmt = $conn->prepare("
    SELECT athletes.name, MAX(lifts.weight) AS best_lift
    FROM athletes
    JOIN lifts ON athletes.athlete_id = lifts.athlete_id
    WHERE lifts.lift_type = ?
    GROUP BY athletes.athlete_id
    ORDER BY best_lift DESC
");
$stmt->bind_param("s", $lift_type);
$stmt->execute();
$result = $stmt->get_result();
$leaderboard = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Leaderboards | ISU Weightroom Tracker</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="styles.css">
<style>
  /* Mini navbar for leaderboard filter */
  .lift-filter {
      margin: 20px 0;
      display: flex;
      gap: 10px;
      justify-content: center;
  }
</style>
</head>
<body>
<header class="navbar">
  <div class="logo">IDAHO STATE SPORTS</div>
  <nav>
    <a href="index.php">Home</a>
    <a href="my-stats.php">My Stats</a>
    <a href="athletes.php">Athletes</a>
    <a href="add-lift.php">Add Lift</a>
    <a href="leaderboards.php" class="active">Leaderboards</a>
    <a href="logout.php">Logout</a>
  </nav>
</header>

<main class="container mt-4">
  <h1 class="text-center"> Leaderboard</h1>

  <!-- Mini lift filter navbar -->
  <div class="lift-filter">
    <a href="leaderboards.php?lift=Bench" class="btn <?= $lift_type=='Bench'?'btn-orange':'btn-secondary' ?>">Bench</a>
    <a href="leaderboards.php?lift=Squat" class="btn <?= $lift_type=='Squat'?'btn-orange':'btn-secondary' ?>">Squat</a>
    <a href="leaderboards.php?lift=Deadlift" class="btn <?= $lift_type=='Deadlift'?'btn-orange':'btn-secondary' ?>">Deadlift</a>
  </div>

  <table class="table table-striped mt-3">
    <thead>
      <tr>
        <th>Rank</th>
        <th>Athlete Name</th>
        <th>Best <?= htmlspecialchars($lift_type); ?> (lbs)</th>
      </tr>
    </thead>
    <tbody>
      <?php if(!empty($leaderboard)): ?>
        <?php $rank=1; foreach($leaderboard as $row): ?>
          <tr>
            <td><?= $rank++; ?></td>
            <td><?= htmlspecialchars($row['name']); ?></td>
            <td><?= htmlspecialchars($row['best_lift']); ?></td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr>
          <td colspan="3" class="text-center">No lifts recorded for <?= htmlspecialchars($lift_type); ?> yet.</td>
        </tr>
      <?php endif; ?>
    </tbody>
  </table>
</main>

</body>
</html>
