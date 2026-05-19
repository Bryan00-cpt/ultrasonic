<?php
$host = "localhost";
$username = "root";
$password = "";
$db = "Motion_db";
$conn = mysqli_connect($host,$username,$password,$db);
if($conn){
    echo "connection successful<br>";
}
else{
    echo "connection failed<br>";
}
 $data= json_decode(file_get_contents("php://input"),true);
 $insert=false;
if($data){

    $distance=$data['distance'];

    $insert = mysqli_query($conn, "INSERT INTO Motion_data (Motion_detected) values('$distance')");

if($insert){
    echo"Data inserted successfully";
    }
    else{
        echo"Data inserted failed";
    }
}
else{
    echo "No data received";
}
?>