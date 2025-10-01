<?php
include("connection.php");
$sql = "SELECT * FROM pet_treatement";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Medical Records</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4">Pet Medical Records</h2>
    <table class="table table-bordered table-dark">
     <tr>
        <th>ID</th>
        <th>Pet Name</th>
        <th>Pet Age</th>
        <th>Treatment Type</th>
        <th>Treatment Description</th>
        <th>Actions</th>
     </tr>

     <?php while($data = mysqli_fetch_assoc($result)){ ?>
        <tr>
            <td><?= $data['pet_treatement_id'] ?></td>
            <td><?= $data['pet_name'] ?></td>
            <td><?= $data['pet_age'] ?></td>
            <td><?= $data['pet_treatement_type'] ?></td>
            <td><?= $data['treatement_description'] ?></td>
            <td>
                <a href="updatemedical.php?id=<?= $data['pet_treatement_id'] ?>" class="btn btn-success btn-sm">Update</a>
                <a href="deletemedical.php?id=<?= $data['pet_treatement_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</a>
            </td>
        </tr>
     <?php } ?>
    </table>
</div>
</body>
</html>
