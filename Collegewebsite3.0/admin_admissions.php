
<?php
require_once "db_connect.php";

$sql = "SELECT * FROM admissions ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Admissions - GCET Jammu</title>

    <link rel="stylesheet" href="stylee.css">
</head>

<body>

<header>
    <h1>Government College of Engineering and Technology, Jammu</h1>
    <h3>Admin Admission Management</h3>
</header>

<nav>
    <a href="home.html">Home</a>
    <a href="studentadmissionform.html">Admission Form</a>
    <a href="admin_admissions.php">Admin Admissions</a>
</nav>

<main>

    <h2>All Student Admission Records</h2>

    <div class="line"></div>

    <?php if (isset($_GET["updated"])): ?>
        <p>Student record updated successfully!</p>
    <?php endif; ?>

    <?php if (isset($_GET["deleted"])): ?>
        <p>Student record deleted successfully!</p>
    <?php endif; ?>

    <table border="1" cellpadding="10" cellspacing="0"
           style="width:100%; border-collapse:collapse;">

        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Roll Number</th>
            <th>Email</th>
            <th>Mobile</th>
            <th>Course</th>
            <th>Gender</th>
            <th>Actions</th>
        </tr>

        <?php if ($result && $result->num_rows > 0): ?>

            <?php while ($row = $result->fetch_assoc()): ?>

                <tr>

                    <td>
                        <?= (int)$row["id"] ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($row["student_name"]) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($row["roll_number"]) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($row["email"]) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($row["mobile"]) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($row["course"]) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($row["gender"]) ?>
                    </td>

                    <td>

                        <a href="edit_admission.php?id=<?= (int)$row["id"] ?>">
                            Edit
                        </a>

                        <form action="delete_admission.php"
                              method="POST"
                              style="display:inline;"
                              onsubmit="return confirm('Are you sure you want to delete this student record?');">

                            <input type="hidden"
                                   name="id"
                                   value="<?= (int)$row["id"] ?>">

                            <button type="submit">
                                Delete
                            </button>

                        </form>

                    </td>

                </tr>

            <?php endwhile; ?>

        <?php else: ?>

            <tr>
                <td colspan="8">
                    No admission records found.
                </td>
            </tr>

        <?php endif; ?>

    </table>

</main>

<footer>
    <p>&copy; 2026 GCET Jammu. All Rights Reserved.</p>
</footer>

</body>
</html>

<?php
$conn->close();
?>
