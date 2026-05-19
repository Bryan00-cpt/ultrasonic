<?php
$host="localhost";
$username="root";
$password="";
$db="Motion_db";
$conn=mysqli_connect($host,$username,$password,$db);
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $del = mysqli_query($conn, "DELETE FROM Motion_data WHERE id=$id");
    if ($del) {
        echo "Record deleted successfully";
    } else {
        echo "Error deleting record";
    }
} else {
    echo "Invalid request";
}
?>