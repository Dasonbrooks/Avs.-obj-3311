<?php
session_start();
include 'db.php'; // Make sure this points to your weightroom_db

// Redirect if already logged in
if (isset($_SESSION['athlete_id'])) {
    header("Location: index.php");
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = $_POST['student_id'];
    $password   = $_POST['password'];

    // Check credentials directly , no hashing
    $stmt = $conn->prepare("SELECT * FROM athletes WHERE student_id=? AND password=?");
    $stmt->bind_param("ss", $student_id, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $_SESSION['athlete_id'] = $row['athlete_id'];
        $_SESSION['athlete_name'] = $row['name'];
        header("Location: index.php");
        exit();
    } else {
        $error = "Invalid Student ID or Password";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | ISU Weightroom Tracker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="form-container">
    <form method="POST" class="card">
        <h2 class="mb-4 text-center text-white">Athlete Login</h2>

        <?php if($error) echo "<p style='color:red;' class='text-center'>$error</p>"; ?>

        <div class="mb-3">
            <label for="student_id" class="form-label">Student ID</label>
            <input type="text" class="form-control" name="student_id" id="student_id" required>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" class="form-control" name="password" id="password" required>
        </div>

        <button type="submit" class="btn btn-orange w-100 mb-2">Login</button>
        <a href="register.php" class="btn btn-dark w-100">Register</a>
    </form>
</div>
</body>
</html>
