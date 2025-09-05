<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head><title>Queries</title></head>
<body>
    <h1>Custom Queries</h1>
    <h3>Students with Clubs</h3>
    <?php
    $q1 = $conn->query("SELECT s.Name, c.ClubName FROM Student s JOIN Membership m ON s.StudentID=m.StudentID JOIN Club c ON m.ClubID=c.ClubID");
    while ($row = $q1->fetch_assoc()) { echo $row['Name'] . " - " . $row['ClubName'] . "<br>"; }
    ?>

    <h3>Events with Rooms</h3>
    <?php
    $q2 = $conn->query("SELECT e.EventName, r.RoomName FROM Event e JOIN Room r ON e.RoomID=r.RoomID");
    while ($row = $q2->fetch_assoc()) { echo $row['EventName'] . " in " . $row['RoomName'] . "<br>"; }
    ?>

    <h3>Members per Club</h3>
    <?php
    $q3 = $conn->query("SELECT c.ClubName, COUNT(m.StudentID) AS Members FROM Club c LEFT JOIN Membership m ON c.ClubID=m.ClubID GROUP BY c.ClubName");
    while ($row = $q3->fetch_assoc()) { echo $row['ClubName'] . ": " . $row['Members'] . "<br>"; }
    ?>

    <h3>Upcoming Events</h3>
    <?php
    $q4 = $conn->query("SELECT EventName, EventDate FROM Event WHERE EventDate > CURDATE()");
    while ($row = $q4->fetch_assoc()) { echo $row['EventName'] . " on " . $row['EventDate'] . "<br>"; }
    ?>

    <h3>Update Example</h3>
    <p>Run: UPDATE Event SET RoomID=2 WHERE EventID=1;</p>

    <h3>Delete Example</h3>
    <p>Run: DELETE FROM Registration WHERE StudentID=1 AND EventID=3;</p>
</body>
</html>