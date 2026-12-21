<?php
require_once "db_connect.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"]);
    $roll_number = trim($_POST["roll_number"]);

    $stmt = $conn->prepare(
        "SELECT id, student_name, roll_number, email, course
         FROM admissions
         WHERE email = ? AND roll_number = ?"
    );

    $stmt->bind_param("ss", $email, $roll_number);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $student = $result->fetch_assoc();
        session_start();
        $_SESSION["student_id"] = $student["id"];

        header("Location: student_dashboard.php");
        exit;
    } else {
        $error = "Invalid email or roll number. Please check your details.";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Student Login - GCET Jammu</title>
    <link rel="stylesheet" href="stylee.css">
</head>

<body>

<header>
    <div class="logo-section">
        <img src="https://imgs.search.brave.com/ff5zukB70PFKq2ZLllm5NkbCuciYUW7cAJPf2-rPd1M/rs:fit:500:0:1:0/g:ce/aHR0cHM6Ly9tYW5h/Z2UuY29sbG5vZC5j/b20vVXBsb2FkL0Nv/bnRlbnQvd2ViX2lt/Z18wXzRfNF8yMDI2XzEwXzQ4XzYuSlBH"
             alt="College Logo" width="300">

        <div>
            <h1>Government College of Engineering
                and Technology, Jammu</h1>
            <h3>(Autonomous College)</h3>
        </div>
    </div>
</header>

<nav>
    <a href="home.html">Home</a>
    <a href="about.html">About</a>
    <a href="faculty.html">Faculty</a>
    <a href="students.html">Students</a>
    <a href="gallery.html">Photo Gallery</a>
    <a href="studentadmissionform.html">Student Admission Form</a>
    <a href="studentlogin.php">Student Login</a>
</nav>

<main>
    <h2>Student Login</h2>
    <div class="line"></div>

    <section class="login-section" id="login-section">

        <?php if ($error !== ""): ?>
            <p style="color:red;">
                <?php echo htmlspecialchars($error); ?>
            </p>
        <?php endif; ?>

        <form method="POST" action="studentlogin.php">

            <div class="form-group">
                <label for="student-email">
                    Email Address: <span>*</span>
                </label>

                <input type="email"
                       id="student-email"
                       name="email"
                       placeholder="Enter registered email"
                       required>
            </div>

            <br>

            <div class="form-group">
                <label for="roll-number">
                    Roll Number: <span>*</span>
                </label>

                <input type="text"
                       id="roll-number"
                       name="roll_number"
                       placeholder="Enter your roll number"
                       required>
            </div>

            <br>

            <div class="buttons">
                <button type="submit">Login</button>
                <button type="reset">Clear</button>
            </div>

        </form>
    </section>
</main>

<footer>
    <p>&copy; 2026 GCET Jammu. All Rights Reserved.</p>
</footer>

<script src="scriptt.js"></script>

</body>
</html>