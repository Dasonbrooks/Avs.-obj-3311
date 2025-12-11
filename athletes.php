<?php
session_start(); // Start the session to check if user is logged in
include 'db.php'; // Include database 

// Redirect to login if  not logged in
if (!isset($_SESSION['athlete_id'])) {
    header("Location: login.php");
    exit();
}

// Get all athletes from the database alphabetically
$sql = "SELECT name, position, weight FROM athletes ORDER BY name ASC";
$result = $conn->query($sql); // Execute the query

// - This page lists all athletes for the logged-in user to see.
// - We are not showing sensitive info like passwords.
// - $result will be looped in HTML to generate the table.
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Athletes | ISU Weightroom Tracker</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="styles.css">
</head>
<body>
<header class="navbar">
  <div class="logo">IDAHO STATE SPORTS</div>
  <nav>
    <a href="index.php">Home</a>
    <a href="my-stats.php">My Stats</a>
    <a href="athletes.php" class="active">Athletes</a>
    <a href="add-lift.php">Add Lift</a>
    <a href="leaderboards.php">Leaderboards</a>
    <a href="logout.php">Logout</a>
  </nav>
</header>

<section class="stats-table container mt-4">
  <h2> Athlete Roster</h2>

  <!-- Search box for  athletes -->
  <div class="table-search mb-3">
    <input type="text" id="athleteSearch" placeholder="Search athletes..." class="form-control" />
  </div>

  <table id="athleteTable" class="table table-striped">
    <thead>
      <tr>
        <th>Name</th>
        <th>Position</th>
        <th>Weight</th>
      </tr>
    </thead>
    <tbody>
      <?php 
      // Loop through each athlete row and display
      if($result->num_rows > 0):
          while ($row = $result->fetch_assoc()):
      ?>
        <tr>
          <td><?= htmlspecialchars($row['name']); ?></td>
          <td><?= htmlspecialchars($row['position']); ?></td>
          <td><?= htmlspecialchars($row['weight']); ?> lbs</td>
        </tr>
      <?php 
          endwhile;
      else: 
      ?>
        <tr>
          <td colspan="3">No athletes found.</td>
        </tr>
      <?php endif; ?>
    </tbody>
  </table>
</section>

<!-- Search filter script -->
<script>
const searchInput = document.getElementById("athleteSearch");
const table = document.getElementById("athleteTable");
const rows = table.getElementsByTagName("tbody")[0].getElementsByTagName("tr");

searchInput.addEventListener("keyup", function () {
  const filter = searchInput.value.toLowerCase();
  for (let i = 0; i < rows.length; i++) {
    const cells = rows[i].getElementsByTagName("td");
    let match = false;
    for (let j = 0; j < cells.length; j++) {
      if (cells[j].textContent.toLowerCase().indexOf(filter) > -1) {
        match = true;
        break;
      }
    }
    rows[i].style.display = match ? "" : "none";
  }
});
</script>

</body>
</html>

<!-- Notes:
1. htmlspecialcharacters() is used to prevent XSS attacks when printing database content.
2. Simple JS search allows filtering athletes without a page reload.
-->
