
<?php
session_start();
if (isset($_SESSION['uname'])) {
    include_once('includes/config.php');
    $id=$_REQUEST["id"];
    $qry="DELETE FROM subcategories WHERE id = $id";
    mysqli_query($conn,$qry)or exit("delete fail".mysqli_error($conn));
    $_SESSION['error']="category deleted";
    header("location:subcategory.php");

}else{
  $_SESSION['error'] = "you are not authories to access the page withot login";
  header("location:index.php");
}
?>








