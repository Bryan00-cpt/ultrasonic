<?php
$host="localhost";
$username="root";
$password="";
$db="Motion_db";
$conn=mysqli_connect($host,$username,$password,$db);
$sel = mysqli_query($conn, "SELECT * FROM Motion_data");
if (mysqli_num_rows($sel) > 0) {
?>
<table border="1">
    <tr>
        <th>ID</th>
        <th>Motion_detected</th>
        <th>Timestamp</th>
         <th>Action</th>
    </tr>
<?php
while ($row = mysqli_fetch_assoc($sel)) {
?>
    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['Motion_detected']; ?></td>
        <td><?php echo $row['Timestamp']; ?></td>
        <td><a href="delete.php?id=<?php echo $row['id']; ?>">Delete</a></td>
    </tr>
<?php
}
?>
</table>
<?php
} else {
    echo "No data found";
}
?>