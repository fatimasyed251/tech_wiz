<?php
include("connection.php");
$sql = "SELECT * FROM booking";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Bookings</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4">All Bookings</h2>
    <table class="table table-bordered table-dark">
     <tr>
        <th>ID</th>
        <th>Pet Name</th>
        <th>Pet Type</th>
        <th>Service</th>
        <th>Veterinarian</th>
        <th>Date</th>
        <th>Time</th>
        <th>Additional Notes</th>
        <th>Actions</th>
     </tr>

     <?php while($data = mysqli_fetch_assoc($result)){ ?>
        <tr>
            <td><?= $data['booking_id'] ?></td>
            <td><?= $data['booking_pet_name'] ?></td>
            <td><?= $data['booking_pet_type'] ?></td>
          <td><?= $data['booking_services'] ?></td>
            <td><?= $data['booking_vet'] ?></td>
            <td><?= $data['booking_date'] ?></td>
            <td><?= $data['booking_time'] ?></td>
            <td><?= $data['booking_notes'] ?></td>
            <td>
                <a href="updatebook.php?id=<?= $data['booking_id'] ?>" class="btn btn-success btn-sm">Update</a>
                <a href="deletebook.php?id=<?= $data['booking_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</a>
            </td>
        </tr>
     <?php } ?>
    </table>
</div>
</body>
</html>
