<?php include 'db.php'; ?>

<?php
if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $date = $_POST['date'];
    $room = $_POST['room'];
    $sql = "INSERT INTO Event (EventName, EventDate, RoomID) VALUES ('$name', '$date', $room)";
    $conn->query($sql);
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM Event WHERE EventID=$id");
    header("Location: event.php");
}

$result = $conn->query("SELECT * FROM Event");
?>

<!DOCTYPE html>
<html>
<head><title>Events</title></head>
<body>
    <h1>Manage Events</h1>
    <form method="POST">
        Name: <input type="text" name="name" required>
        Date: <input type="date" name="date" required>
        RoomID: <input type="number" name="room" required>
        <button type="submit" name="add">Add Event</button>
    </form>

    <h2>Event List</h2>
    <table border="1">
        <tr><th>ID</th><th>Name</th><th>Date</th><th>RoomID</th><th>Action</th></tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?= $row['EventID'] ?></td>
                <td><?= $row['EventName'] ?></td>
                <td><?= $row['EventDate'] ?></td>
                <td><?= $row['RoomID'] ?></td>
                <td><a href="?delete=<?= $row['EventID'] ?>">Delete</a></td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>