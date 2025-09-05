<?php include 'db.php'; ?>

<?php
if (isset($_POST['add'])) {
    $student = $_POST['student'];
    $event = $_POST['event'];
    $sql = "INSERT INTO Registration (StudentID, EventID) VALUES ($student, $event)";
    $conn->query($sql);
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM Registration WHERE RegistrationID=$id");
    header("Location: registration.php");
}

$result = $conn->query("SELECT * FROM Registration");
?>

<!DOCTYPE html>
<html>
<head><title>Registrations</title></head>
<body>
    <h1>Manage Registrations</h1>
    <form method="POST">
        StudentID: <input type="number" name="student" required>
        EventID: <input type="number" name="event" required>
        <button type="submit" name="add">Register</button>
    </form>

    <h2>Registration List</h2>
    <table border="1">
        <tr><th>ID</th><th>StudentID</th><th>EventID</th><th>Action</th></tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?= $row['RegistrationID'] ?></td>
                <td><?= $row['StudentID'] ?></td>
                <td><?= $row['EventID'] ?></td>
                <td><a href="?delete=<?= $row['RegistrationID'] ?>">Delete</a></td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>