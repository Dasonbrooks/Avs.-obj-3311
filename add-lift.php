<?php
// Start session to access session variables
session_start();

// Include database connection
include 'db.php';

// Redirect user to login page if not logged in
if (!isset($_SESSION['athlete_id'])) {
    header("Location: login.php");
    exit();
}

// Initialize an error message variable
$error = '';

// Handle form submission when user submits lift
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Grab logged-in athlete's ID from session
    $athlete_id = $_SESSION['athlete_id'];
    
    // Grab form inputs
    $lift_type  = $_POST['lift_type']; //  Bench, Squat, Deadlift
    $weight     = $_POST['weight'];    // weight lifted
    $date       = $_POST['date'];      // date performed

    // Use prepared statement to prevent SQL injection
    $stmt = $conn->prepare("INSERT INTO lifts (athlete_id, lift_type, weight, date) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isis", $athlete_id, $lift_type, $weight, $date);

    // Execute the query
    if ($stmt->execute()) {
        // Redirect to My Stats page after successful insert
        header("Location: my-stats.php");
        exit();
    } else {
        // Capture any database errors for display
        $error = "Error logging lift: " . $stmt->error;
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Log Lift | ISU Weightroom Tracker</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="styles.css">
</head>
<body>
<header class="navbar">
  <div class="logo">IDAHO STATE SPORTS</div>
  <nav>
    <a href="index.php">Home</a>
    <a href="my-stats.php">My Stats</a>
    <a href="athletes.php">Athletes</a>
    <a href="add_lift.php" class="active">Add Lift</a>
    <a href="leaderboards.php">Leaderboards</a>
    <a href="logout.php">Logout</a>
  </nav>
</header>


<div class="form-container">
  <!-- Show error -->
  <?php if($error) echo "<p style='color:red;'>$error</p>"; ?>

  <!-- Lift logging form -->
  <form method="POST" class="card">
    <h2 class="mb-4 text-center text-white">Log a New Lift</h2>

    <!-- Lift Type dropdown -->
    <div class="mb-3">
      <label for="liftType" class="form-label">Lift Type</label>
      <select id="liftType" name="lift_type" class="form-select" required>
        <option value="">Select a lift</option>
        <option value="Bench">Bench Press</option>
        <option value="Squat">Squat</option>
        <option value="Deadlift">Deadlift</option>
      </select>
    </div>

    <!-- Weight input -->
    <div class="mb-3">
      <label for="weight" class="form-label">Weight (lbs)</label>
      <input type="number" name="weight" class="form-control" id="weight" placeholder="Enter weight lifted" required />
    </div>

    <!-- Date input -->
    <div class="mb-3">
      <label for="date" class="form-label">Date Performed</label>
      <input type="date" name="date" class="form-control" id="weight" required />
    </div>


    <!-- Submit button -->
    <button type="submit" class="btn btn-orange w-100 mb-2">Submit</button>
    <a href="index.php" class="btn btn-dark w-100">Cancel</a>
  </form>
</div>
</body>
</html>
