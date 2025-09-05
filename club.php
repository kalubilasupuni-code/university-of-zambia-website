<?php include 'db.php'; ?>

<?php
if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $sql = "INSERT INTO Club (ClubName, Description) VALUES ('$name', '$description')";
    $conn->query($sql);
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM Club WHERE ClubID=$id");
    header("Location: club.php");
}

$result = $conn->query("SELECT * FROM Club");
?>

<!DOCTYPE html>
<html>
<head><title>Clubs</title></head>
<body>
    <h1>Manage Clubs</h1>
    <form method="POST">
        Name: <input type="text" name="name" required>
        Description: <input type="text" name="description" required>
        <button type="submit" name="add">Add Club</button>
    </form>

    <h2>Club List</h2>
    <table border="1">
        <tr><th>ID</th><th>Name</th><th>Description</th><th>Action</th></tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?= $row['ClubID'] ?></td>
                <td><?= $row['ClubName'] ?></td>
                <td><?= $row['Description'] ?></td>
                <td><a href="?delete=<?= $row['ClubID'] ?>">Delete</a></td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>