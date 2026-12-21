
<?php

require_once "db_connect.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
}

if (!$id || $id <= 0) {
    exit("Invalid student ID.");
}

// Update student record
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $student_name = trim($_POST["student_name"] ?? "");
    $roll_number = trim($_POST["roll_number"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $mobile = trim($_POST["mobile"] ?? "");
    $course = trim($_POST["course"] ?? "");
    $gender = trim($_POST["gender"] ?? "");

    $allowed_courses = [
        "Computer Science",
        "Information Technology",
        "Electrical Engineering",
        "Mechanical Engineering",
        "Civil Engineering"
    ];

    $allowed_genders = ["Male", "Female", "Other"];

    if (
        $student_name === "" ||
        $roll_number === "" ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        !preg_match("/^[6-9][0-9]{9}$/", $mobile) ||
        !in_array($course, $allowed_courses, true) ||
        !in_array($gender, $allowed_genders, true)
    ) {
        exit("Invalid information. Please check all fields.");
    }

    $sql = "UPDATE admissions SET
            student_name = ?,
            roll_number = ?,
            email = ?,
            mobile = ?,
            course = ?,
            gender = ?
            WHERE id = ?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "ssssssi",
        $student_name,
        $roll_number,
        $email,
        $mobile,
        $course,
        $gender,
        $id
    );

    if ($stmt->execute()) {
        $stmt->close();
        $conn->close();

        header("Location: admin_admissions.php?updated=1");
        exit();
    }

    $stmt->close();
    exit("Unable to update record.");
}

// Get existing student details
$stmt = $conn->prepare(
    "SELECT * FROM admissions WHERE id = ?"
);

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$student = $result->fetch_assoc();

$stmt->close();

if (!$student) {
    exit("Student record not found.");
}

function e($value) {
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Admission - GCET Jammu</title>

    <link rel="stylesheet" href="stylee.css">
</head>

<body>

<header>
    <h1>Government College of Engineering and Technology, Jammu</h1>
</header>

<main>

    <h2>Edit Student Admission Details</h2>

    <form method="POST" action="edit_admission.php">

        <input type="hidden" name="id"
               value="<?= (int)$student["id"] ?>">

        <label>Student Name:</label>

        <input type="text" name="student_name"
               value="<?= e($student["student_name"]) ?>"
               required>

        <br><br>

        <label>Roll Number:</label>

        <input type="text" name="roll_number"
               value="<?= e($student["roll_number"]) ?>"
               required>

        <br><br>

        <label>Email:</label>

        <input type="email" name="email"
               value="<?= e($student["email"]) ?>"
               required>

        <br><br>

        <label>Mobile:</label>

        <input type="tel" name="mobile"
               value="<?= e($student["mobile"]) ?>"
               pattern="[6-9][0-9]{9}"
               maxlength="10"
               required>

        <br><br>

        <label>Course:</label>

        <select name="course" required>

            <?php
            $courses = [
                "Computer Science",
                "Information Technology",
                "Electrical Engineering",
                "Mechanical Engineering",
                "Civil Engineering"
            ];

            foreach ($courses as $course):
            ?>

                <option value="<?= e($course) ?>"
                    <?= $student["course"] === $course ? "selected" : "" ?>>

                    <?= e($course) ?>

                </option>

            <?php endforeach; ?>

        </select>

        <br><br>

        <label>Gender:</label>

        <select name="gender" required>

            <?php foreach (["Male", "Female", "Other"] as $gender): ?>

                <option value="<?= e($gender) ?>"
                    <?= $student["gender"] === $gender ? "selected" : "" ?>>

                    <?= e($gender) ?>

                </option>

            <?php endforeach; ?>

        </select>

        <br><br>

        <button type="submit">Update Student</button>

        <a href="admin_admissions.php">Cancel</a>

    </form>

</main>

</body>
</html>

<?php $conn->close(); ?>
