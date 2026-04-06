<?php
include 'connection.php';
$nm=$_POST['name'];
$dob=$_POST['dob'];
$class=$_POST['class'];
$fnm=$_POST['fathername'];
$mnm=$_POST['mothername'];
$mb=$_POST['mobile'];
$state=$_POST['state'];
$dis=$_POST['district'];
$city=$_POST['city'];
$vil=$_POST['village'];
$sql= "insert into admission (name,dob,class,fathername,mothername,mobile,state,district,city,village) values ('$nm','$dob','$class','$fnm','$mnm','$mb','$state','$dis','$city','$vil')";
$res=mysqli_query($conn,$sql);
if($res) {
    header("location:admission.php?status=success");
} else {
    header("location:admission.php?status=error");
}
?>
