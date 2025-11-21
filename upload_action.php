<?php
$conn = mysqli_connect("localhost", "root", "", "real_estate");

if(isset($_POST['submit'])) {

    $title = $_POST['title'];
    $image = $_FILES['image']['name'];
    $tmp_name = $_FILES['image']['tmp_name'];

    // Folder to store images
    $path = "uploads/" . $image;

    // Create folder if not exists
    if(!is_dir("uploads")){
        mkdir("uploads", 0777, true);
    }

    // Move image to uploads folder
    if(move_uploaded_file($tmp_name, $path)) {

        $query = "INSERT INTO gallery (title, img, created_at) 
                  VALUES ('$title', '$image', NOW())";

        if(mysqli_query($conn, $query)) {
            echo "Image uploaded and saved into database!";
        } else {
            echo "Database Error: " . mysqli_error($conn);
        }

    } else {
        echo "Failed to upload image.";
    }
}
?>
