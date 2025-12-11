<?php
session_start();
include 'db.php'; // Make sure this points to your weightroom_db

// Redirect if already logged in
if (isset($_SESSION['athlete_id'])) {
    header("Location: index.php");
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = $_POST['student_id'];
    $name       = $_POST['name'];
    $password   = $_POST['password'];
    $position   = $_POST['position'];
    $weight     = $_POST['weight'];

    // Check if student_id already exists
    $stmt = $conn->prepare("SELECT athlete_id FROM athletes WHERE student_id=?");
    $stmt->bind_param("s", $student_id);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $error = "Student ID already exists";
    } else {
        // Insert new athlete (plain-text password)
        $stmt_insert = $conn->prepare("INSERT INTO athletes (student_id, name, password, position, weight) VALUES (?, ?, ?, ?, ?)");
        $stmt_insert->bind_param("ssssi", $student_id, $name, $password, $position, $weight);

        if ($stmt_insert->execute()) {
            $success = "Registration successful! You can now log in.";
        } else {
            $error = "Error registering athlete: " . $stmt_insert->error;
        }
        $stmt_insert->close();
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | ISU Weightroom Tracker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="form-container">
    <form method="POST" class="card">
        <h2 class="mb-4 text-center text-white">Register New Athlete</h2>

        <?php 
        if($error) echo "<p style='color:red;' class='text-center'>$error</p>";
        if($success) echo "<p style='color:green;' class='text-center'>$success</p>";
        ?>

        <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input type="text" class="form-control" name="name" id="name" required>
        </div>

        <div class="mb-3">
            <label for="student_id" class="form-label">Student ID</label>
            <input type="text" class="form-control" name="student_id" id="student_id" required>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="text" class="form-control" name="password" id="password" required>
        </div>

        <div class="mb-3">
            <label for="position" class="form-label">Position</label>
            <input type="text" class="form-control" name="position" id="position">
        </div>

        <div class="mb-3">
            <label for="weight" class="form-label">Weight (lbs)</label>
            <input type="number" class="form-control" name="weight" id="weight">
        </div>

        <button type="submit" class="btn btn-orange w-100 mb-2">Register</button>
        <a href="login.php" class="btn btn-dark w-100">Back to Login</a>
    </form>
</div>
</body>
</html>
