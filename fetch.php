<?php
require "db.php";

$sql = "SELECT * FROM gallery ORDER BY id DESC";
$result = $conn->query($sql);

while ($row = $result->fetch_assoc()) {
?>

   
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>form</title>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
     <div class="col-md-4">
        <div class="card">
        <img src="uploads/<?php echo $row['img']; ?>" class="card-img-top" >
        <div class="card-body">
            <h5><?php echo $row['title']; ?></h5>
        </div>
        </div>
    </div>

<?php } ?>
</body>
</html>