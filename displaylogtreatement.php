<?php
include("connection.php");
$sql = "SELECT * FROM log_treatement";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
     <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
</head>
<body>
    <table class="table table-bodered table-dark">
     <tr>
        <th>ID</th>
        <th>Pet</th>
        <th>Doctor</th>
        <th>Treatement Date</th>
        <th>Treatement Type</th>
        <th>Details</th>
        <th>Medication</th>
        <th>Appointment</th>
     </tr>

     <?php
      while($data = mysqli_fetch_assoc($result)){
        echo "<tr>
                 <td>{$data['treatement_id']}</td>
                 <td>{$data['select_pet']}</td>
                 <td>{$data['select_doctor']}</td>
                 <td>{$data['treatement_date']}</td>
                 <td>{$data['treatement_type']}</td>
                 <td>{$data['treatement_details']}</td>
                 <td>{$data['medication']}</td>
                 <td>{$data['next_appointment']}</td>
                 <td>
                 <a href='updatetreatement.php?id={$data['treatement_id']}'  class='btn btn-success'>Update</a>
                  <a href='deletetreatement.php?id={$data['treatement_id']}'  class='btn btn-danger'>Delete</a>      
                  </td>
        </tr>";
     }
     ?>
    </table>
</body>
</html>