<?php
session_start();
require_once "db_connect.php";

if (!isset($_SESSION["student_id"])) {
    header("Location: studentlogin.php");
    exit;
}

$id = $_SESSION["student_id"];

$stmt = $conn->prepare(
    "SELECT student_name, roll_number, email,
            mobile, course, gender
     FROM admissions WHERE id = ?"
);

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$student = $result->fetch_assoc();

$stmt->close();

if (!$student) {
    die("Student record not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - GCET Jammu</title>
    <link rel="stylesheet" href="stylee.css">
</head>

<body>

<main>
    <h2>Welcome, <?php echo htmlspecialchars($student["student_name"]); ?>!</h2>

    <h3>Your Admission Details</h3>

    <p><b>Name:</b>
        <?php echo htmlspecialchars($student["student_name"]); ?>
    </p>

    <p><b>Roll Number:</b>
        <?php echo htmlspecialchars($student["roll_number"]); ?>
    </p>

    <p><b>Email:</b>
        <?php echo htmlspecialchars($student["email"]); ?>
    </p>

    <p><b>Mobile:</b>
        <?php echo htmlspecialchars($student["mobile"]); ?>
    </p>

    <p><b>Course:</b>
        <?php echo htmlspecialchars($student["course"]); ?>
    </p>

    <p><b>Gender:</b>
        <?php echo htmlspecialchars($student["gender"]); ?>
    </p>

    <a href="logout.php">Logout</a>
</main>

</body>
</html>