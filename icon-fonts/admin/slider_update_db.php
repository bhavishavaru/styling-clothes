<?php
include_once('db_connect.php');

$id = $_POST['id'];
$name = $_POST['name'];
$button_link = $_POST['button_link'];

// Handle Image 1
if (!empty($_FILES['image']['name'])) {
  $image = $_FILES['image']['name'];
  $tmp = $_FILES['image']['tmp_name'];
  move_uploaded_file($tmp, "uploads/$image");
} else {
  $image = $_POST['old_image'];
}

// Handle Image 2
if (!empty($_FILES['image2']['name'])) {
  $image2 = $_FILES['image2']['name'];
  $tmp2 = $_FILES['image2']['tmp_name'];
  move_uploaded_file($tmp2, "uploads/$image2");
} else {
  $image2 = $_POST['old_image2'];
}

// Update query
$query = "UPDATE slider SET name='$name', button_link='$button_link', image='$image', image2='$image2' WHERE id=$id";

if (mysqli_query($conn, $query)) {
  header("Location: slider.php?msg=updated");
  exit();
} else {
  echo "Error updating slider: " . mysqli_error($conn);
}
