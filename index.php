<?php
include('db.php');

// --- ADD EVENT ---
if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $date = $_POST['date'];
    $location = $_POST['location'];
    $status = $_POST['status'];

    $sql = "INSERT INTO events (name, date, location, status) VALUES ('$name', '$date', '$location', '$status')";
    if ($conn->query($sql)) {
        echo "<script>alert('Event added successfully!');</script>";
    } else {
        echo "<script>alert('Error: " . $conn->error . "');</script>";
    }
}

// --- DELETE EVENT ---
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM events WHERE id=$id");
    header("Location: index.php");
    exit();
}

// --- FETCH EVENTS ---
$result = $conn->query("SELECT * FROM events ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Event Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>📅 Event Management System</h2>

<!-- ADD EVENT FORM -->
<form method="POST" action="">
    <input type="text" name="name" placeholder="Event Name" required>
    <input type="date" name="date" required>
    <input type="text" name="location" placeholder="Location" required>
    <select name="status" required>
        <option value="Open">Open</option>
        <option value="Closed">Closed</option>
    </select>
    <button type="submit" name="add">Add Event</button>
</form>

<!-- EVENT LIST -->
<table border="1" cellpadding="10" cellspacing="0">
<tr>
    <th>ID</th>
    <th>Event Name</th>
    <th>Date</th>
    <th>Location</th>
    <th>Status</th>
    <th>Created At</th>
    <th>Action</th>
</tr>

<?php
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>".$row['id']."</td>
                <td>".$row['name']."</td>
                <td>".$row['date']."</td>
                <td>".$row['location']."</td>
                <td>".$row['status']."</td>
                <td>".$row['created_at']."</td>
                <td>
                    <a href='edit.php?id=".$row['id']."'>Edit</a> | 
                    <a href='index.php?delete=".$row['id']."' onclick=\"return confirm('Delete this event?');\">Delete</a>
                </td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='7'>No events found.</td></tr>";
}
?>
</table>

</body>
</html>
