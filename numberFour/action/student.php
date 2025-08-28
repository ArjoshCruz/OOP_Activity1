<?php
require_once "../classes/databaseClass.php";
require_once "../classes/studentClass.php";

$student = new Student();

// Handle Create
if (isset($_POST['add'])) {
    $student->addStudent([
        'name' => $_POST['name'],
        'email' => $_POST['email']
    ]);
}

// Handle Update
if (isset($_POST['update'])) {
    $student->updateStudent([
        'name' => $_POST['name'],
        'email' => $_POST['email']
    ], $_POST['id']);
}

// Handle Delete
if (isset($_GET['delete'])) {
    $student->deleteStudent($_GET['delete']);
}

$students = $student->getStudents();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student CRUD</title>
</head>
<body>
    <h1>Student Management</h1>
    <a href="../index.php">Home</a> | <a href="student.php">Students Management</a> | <a href="attendance.php">Attendance Management</a>    <hr>

    <h2>Add Student</h2>
    <form method="post">
        <input type="text" name="name" placeholder="Student Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <button type="submit" name="add">Add</button>
    </form>

    <h2>Student List</h2>
    <table border="1" cellpadding="5">
        <tr><th>ID</th><th>Name</th><th>Email</th><th>Actions</th></tr>
        <?php foreach ($students as $s): ?>
        <tr>
            <td><?= $s['id']; ?></td>
            <td><?= htmlspecialchars($s['name']); ?></td>
            <td><?= htmlspecialchars($s['email']); ?></td>
            <td>
                <!-- Update Form -->
                <form method="post" style="display:inline;">
                    <input type="hidden" name="id" value="<?= $s['id']; ?>">
                    <input type="text" name="name" value="<?= $s['name']; ?>">
                    <input type="email" name="email" value="<?= $s['email']; ?>">
                    <button type="submit" name="update">Update</button>
                </form>
                <!-- Delete Link -->
                <a href="?delete=<?= $s['id']; ?>" onclick="return confirm('Delete this student?')">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
