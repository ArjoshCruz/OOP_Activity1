<?php
require_once "../classes/databaseClass.php";
require_once "../classes/attendanceClass.php";
require_once "../classes/studentClass.php";

$attendance = new Attendance();
$student = new Student();

// Handle Create
if (isset($_POST['add'])) {
    $attendance->addAttendance([
        'student_id' => $_POST['student_id'],
        'date' => $_POST['date'],
        'status' => $_POST['status']
    ]);
}

// Handle Update
if (isset($_POST['update'])) {
    $attendance->updateAttendance([
        'student_id' => $_POST['student_id'],
        'date' => $_POST['date'],
        'status' => $_POST['status']
    ], $_POST['id']);
}

// Handle Delete
if (isset($_GET['delete'])) {
    $attendance->deleteAttendance($_GET['delete']);
}

$records = $attendance->getAttendance();
$students = $student->getStudents();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Attendance CRUD</title>
</head>
<body>
    <h1>Attendance Management</h1>
    <a href="../index.php">Home</a> | <a href="student.php">Students Management</a> | <a href="attendance.php">Attendance Management</a>
    <hr>

    <h2>Add Attendance</h2>
    <form method="post">
        <select name="student_id" required>
            <option value="">-- Select Student --</option>
            <?php foreach ($students as $s): ?>
                <option value="<?= $s['id']; ?>"><?= htmlspecialchars($s['name']); ?></option>
            <?php endforeach; ?>
        </select>
        <input type="date" name="date" required>
        <select name="status">
            <option value="Present">Present</option>
            <option value="Absent">Absent</option>
        </select>
        <button type="submit" name="add">Add</button>
    </form>

    <h2>Attendance Records</h2>
    <table border="1" cellpadding="5">
        <tr><th>ID</th><th>Student</th><th>Date</th><th>Status</th><th>Actions</th></tr>
        <?php foreach ($records as $r): ?>
        <tr>
            <td><?= $r['id']; ?></td>
            <td>
                <?php 
                $studentName = array_column($students, 'name', 'id');
                echo htmlspecialchars($studentName[$r['student_id']] ?? 'Unknown');
                ?>
            </td>
            <td><?= $r['date']; ?></td>
            <td><?= $r['status']; ?></td>
            <td>
                <!-- Update Form -->
                <form method="post" style="display:inline;">
                    <input type="hidden" name="id" value="<?= $r['id']; ?>">
                    <select name="student_id">
                        <?php foreach ($students as $s): ?>
                            <option value="<?= $s['id']; ?>" <?= $r['student_id'] == $s['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($s['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <input type="date" name="date" value="<?= $r['date']; ?>">
                    <select name="status">
                        <option value="Present" <?= $r['status'] === 'Present' ? 'selected' : '' ?>>Present</option>
                        <option value="Absent" <?= $r['status'] === 'Absent' ? 'selected' : '' ?>>Absent</option>
                    </select>
                    <button type="submit" name="update">Update</button>
                </form>
                <!-- Delete Link -->
                <a href="?delete=<?= $r['id']; ?>" onclick="return confirm('Delete this record?')">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
