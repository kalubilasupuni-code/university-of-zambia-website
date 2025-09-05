<?php include 'db.php'; ?>

<?php
// Add Student
if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $program = $_POST['program'];
    $year = $_POST['year'];
    $sql = "INSERT INTO Student (Name, Program, YearOfStudy) VALUES ('$name', '$program', $year)";
    $conn->query($sql);
}

// Delete Student
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM Student WHERE StudentID=$id");
    header("Location: student.php");
}

// Read Students
$result = $conn->query("SELECT * FROM Student");
?>

<!DOCTYPE html>
<html>
<head><title>Students</title></head>
<body>
    <h1>Manage Students</h1>
    <form method="POST">
        Name: <input type="text" name="name" required>
        Program: <input type="text" name="program" required>
        Year: <input type="number" name="year" required>
        <button type="submit" name="add">Add Student</button>
    </form>

    <h2>Student List</h2>
    <table border="1">
        <tr><th>ID</th><th>Name</th><th>Program</th><th>Year</th><th>Action</th></tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?= $row['StudentID'] ?></td>
                <td><?= $row['Name'] ?></td>
                <td><?= $row['Program'] ?></td>
                <td><?= $row['YearOfStudy'] ?></td>
                <td><a href="?delete=<?= $row['StudentID'] ?>">Delete</a></td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>