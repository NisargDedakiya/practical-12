<?php
include('db.php');

// GET EVENT BY ID
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $res = $conn->query("SELECT * FROM events WHERE id=$id");
    $event = $res->fetch_assoc();
}

// UPDATE EVENT
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $date = $_POST['date'];
    $location = $_POST['location'];
    $status = $_POST['status'];

    $sql = "UPDATE events SET name='$name', date='$date', location='$location', status='$status' WHERE id=$id";
    if ($conn->query($sql)) {
        echo "<script>alert('Event updated successfully!'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Error: " . $conn->error . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Event</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>✏️ Edit Event</h2>

<form method="POST" action="">
    <input type="hidden" name="id" value="<?php echo $event['id']; ?>">
    <input type="text" name="name" value="<?php echo $event['name']; ?>" required>
    <input type="date" name="date" value="<?php echo $event['date']; ?>" required>
    <input type="text" name="location" value="<?php echo $event['location']; ?>" required>
    <select name="status" required>
        <option value="Open" <?php if($event['status']=="Open") echo "selected"; ?>>Open</option>
        <option value="Closed" <?php if($event['status']=="Closed") echo "selected"; ?>>Closed</option>
    </select>
    <button type="submit" name="update">Update Event</button>
</form>

<a href="index.php">⬅ Back to Home</a>

</body>
</html>
