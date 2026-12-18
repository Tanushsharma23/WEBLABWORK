<?php
declare(strict_types=1);
require_once __DIR__ . '/db_config.php';

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$errors = [];
$data = [
    'student_name' => '',
    'roll_number'  => '',
    'email'        => '',
    'mobile'       => '',
    'course'       => '',
    'gender'       => '',
];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: studentadmissionform.html');
    exit;
}

foreach (array_keys($data) as $field) {
    $raw = $_POST[$field] ?? '';
    $data[$field] = is_string($raw) ? trim($raw) : '';
}

$allowedCourses = [
    'Computer Science',
    'Information Technology',
    'Electrical Engineering',
    'Mechanical Engineering',
    'Civil Engineering',
];
$allowedGenders = ['Male', 'Female', 'Other'];

if ($data['student_name'] === '' || mb_strlen($data['student_name']) < 2) {
    $errors[] = 'Full name is required (at least 2 characters).';
}
if ($data['roll_number'] === '' || !preg_match('/^[A-Za-z0-9\-]{3,30}$/', $data['roll_number'])) {
    $errors[] = 'Valid roll number is required (3-30 alphanumeric characters).';
}
if ($data['email'] === '' || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'A valid email address is required.';
}

$cleanMobile = preg_replace('/\D+/', '', $data['mobile']) ?? '';
if (!preg_match('/^\d{10}$/', $cleanMobile)) {
    $errors[] = 'Mobile number must be exactly 10 digits.';
} else {
    $data['mobile'] = $cleanMobile;
}

if (!in_array($data['course'], $allowedCourses, true)) {
    $errors[] = 'Please select a valid course.';
}
if (!in_array($data['gender'], $allowedGenders, true)) {
    $errors[] = 'Please select a valid gender.';
}

$insertedId = null;
if (!$errors) {
    $sql = 'INSERT INTO admissions (student_name, roll_number, email, mobile, course, gender)
            VALUES (:student_name, :roll_number, :email, :mobile, :course, :gender)';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':student_name' => $data['student_name'],
        ':roll_number'  => $data['roll_number'],
        ':email'        => $data['email'],
        ':mobile'       => $data['mobile'],
        ':course'       => $data['course'],
        ':gender'       => $data['gender'],
    ]);
    $insertedId = (int) $pdo->lastInsertId();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admission Processing - GCET Jammu</title>
    <link rel="stylesheet" href="stylee.css">
</head>
<body>
    <header>
        <div class="logo-section">
            <img src="https://imgs.search.brave.com/ff5zukB70PFKq2ZLllm5NkbCuciYUW7cAJPf2-rPd1M/rs:fit:500:0:1:0/g:ce/aHR0cHM6Ly9tYW5h/Z2UuY29sbG5vZC5j/b20vVXBsb2FkL0Nv/bnRlbnQvd2ViX2lt/Z18wXzRfNF8yMDI2/XzEwXzQ4XzYuSlBH" alt="logo of college" width="300px">
            <div>
                <h1>Government College of Engineering and Technology, Jammu</h1>
                <h3><center>(Autonomous College)</center></h3>
            </div>
        </div>
    </header>

    <nav>
        <a href="home.html">Home</a>
        <a href="studentadmissionform.html">Admission Form</a>
        <a href="admin_admissions.php">Admin Admissions</a>
    </nav>

    <main>
        <h2>Admission Submission Status</h2>
        <div class="line"></div>

        <?php if ($errors): ?>
            <div class="about-section" role="alert">
                <h3>Please fix the following errors:</h3>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= h($error) ?></li>
                    <?php endforeach; ?>
                </ul>
                <a class="back-link" href="studentadmissionform.html">Back to Form</a>
            </div>
        <?php else: ?>
            <div class="student-summary">
                <div><strong>Record ID:</strong> <?= h((string) $insertedId) ?></div>
                <div><strong>Name:</strong> <?= h($data['student_name']) ?></div>
                <div><strong>Roll Number:</strong> <?= h($data['roll_number']) ?></div>
                <div><strong>Email:</strong> <?= h($data['email']) ?></div>
                <div><strong>Mobile:</strong> <?= h($data['mobile']) ?></div>
                <div><strong>Course:</strong> <?= h($data['course']) ?></div>
                <div><strong>Gender:</strong> <?= h($data['gender']) ?></div>
            </div>
            <p>Admission record saved successfully.</p>
            <a class="back-link" href="admin_admissions.php">View All Admissions</a>
        <?php endif; ?>
    </main>

    <footer>
        <p>&copy; 2026 GCET Jammu. All Rights Reserved.</p>
    </footer>
    <script src="scriptt.js"></script>
</body>
</html>
