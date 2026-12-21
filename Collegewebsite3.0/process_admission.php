
<?php

require_once "db_connect.php";

// Only accept POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    exit("Invalid request method.");
}

// Receive form data
$student_name = trim($_POST["student_name"] ?? "");
$roll_number = trim($_POST["roll_number"] ?? "");
$email = trim($_POST["email"] ?? "");
$mobile = trim($_POST["mobile"] ?? "");
$course = trim($_POST["course"] ?? "");
$gender = trim($_POST["gender"] ?? "");

// Validate required fields
$errors = [];

if ($student_name === "") {
    $errors[] = "Student name is required.";
}

if ($roll_number === "") {
    $errors[] = "Roll number is required.";
}

if ($email === "") {
    $errors[] = "Email is required.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Invalid email address.";
}

if (!preg_match("/^[6-9][0-9]{9}$/", $mobile)) {
    $errors[] = "Enter a valid 10-digit mobile number.";
}

$allowed_courses = [
    "Computer Science",
    "Information Technology",
    "Electrical Engineering",
    "Mechanical Engineering",
    "Civil Engineering"
];

if (!in_array($course, $allowed_courses, true)) {
    $errors[] = "Please select a valid course.";
}

$allowed_genders = ["Male", "Female", "Other"];

if (!in_array($gender, $allowed_genders, true)) {
    $errors[] = "Please select a valid gender.";
}

// Display errors
if (!empty($errors)) {
    echo "<h2>Admission Form Errors</h2>";

    foreach ($errors as $error) {
        echo "<p>" . htmlspecialchars($error) . "</p>";
    }

    echo '<a href="studentadmissionform.html">Go Back</a>';
    exit();
}

// Insert data using prepared statement
$sql = "INSERT INTO admissions
        (student_name, roll_number, email, mobile, course, gender)
        VALUES (?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Database query preparation failed.");
}

$stmt->bind_param(
    "ssssss",
    $student_name,
    $roll_number,
    $email,
    $mobile,
    $course,
    $gender
);

if ($stmt->execute()) {

    echo "<h2>Admission Submitted Successfully!</h2>";

    echo "<h3>Student Details</h3>";

    echo "<p>Name: " . htmlspecialchars($student_name) . "</p>";
    echo "<p>Roll Number: " . htmlspecialchars($roll_number) . "</p>";
    echo "<p>Email: " . htmlspecialchars($email) . "</p>";
    echo "<p>Mobile: " . htmlspecialchars($mobile) . "</p>";
    echo "<p>Course: " . htmlspecialchars($course) . "</p>";
    echo "<p>Gender: " . htmlspecialchars($gender) . "</p>";

    echo '<a href="studentadmissionform.html">Back to Admission Form</a>';

} else {
    echo "Unable to submit admission details.";
}

$stmt->close();
$conn->close();

?>
