<?php
include("connection.php");

// Get ID from URL
$id = $_GET['id'];

// Fetch existing data
$sql = "SELECT * FROM pet_treatement WHERE pet_treatement_id = $id";
$result = mysqli_query($conn, $sql);
$data = mysqli_fetch_assoc($result);

// Agar form submit hua to update karo
if(isset($_POST['update'])){
    $name = $_POST['pet_name'];
    $age = $_POST['pet_age'];
    $type = $_POST['pet_treatement_type'];
    $desc = $_POST['treatement_description'];

    $update = "UPDATE pet_treatement 
               SET pet_name='$name', 
                   pet_age='$age', 
                   pet_treatement_type='$type', 
                   treatement_description='$desc'
               WHERE pet_treatement_id=$id";

    if(mysqli_query($conn, $update)){
        // wapis list page par bhej do
        header("Location: displayviewmedical.php");
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Medical Record</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4">Update Medical Record</h2>

    <form method="post">
        <div class="form-group">
            <label>Pet Name</label>
            <input type="text" name="pet_name" class="form-control" 
                   value="<?= $data['pet_name'] ?>" required>
        </div>
        <div class="form-group">
            <label>Pet Age</label>
            <input type="number" name="pet_age" class="form-control" 
                   value="<?= $data['pet_age'] ?>" required>
        </div>
        <div class="form-group">
            <label>Treatment Type</label>
            <input type="text" name="pet_treatement_type" class="form-control" 
                   value="<?= $data['pet_treatement_type'] ?>" required>
        </div>
        <div class="form-group">
            <label>Treatment Description</label>
            <textarea name="treatement_description" class="form-control" required><?= $data['treatement_description'] ?></textarea>
        </div>

        <!-- Ye buttons sirf yahan form me rahenge -->
        <button type="submit" name="update" class="btn btn-primary">Update</button>
        <a href="displayviewmedical.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>
</body>
</html>
