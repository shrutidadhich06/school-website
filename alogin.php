<?php
include 'connection.php';
$umn=$_POST['name'];
$pass=$_POST['password'];

$sql="select * from admin where name='$umn' and password='$pass'";
$res=mysqli_query($conn,$sql);
if (mysqli_num_rows($res) > 0) {
    
    header('Location: admin.php');  
    exit();  
} else {
   
    echo '<script>alert("Invalid username or password");window.location.href = "index.php";</script>';
   
    exit();  
}
?>