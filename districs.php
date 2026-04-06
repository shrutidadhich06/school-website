<?php
include 'connection.php';
$selstate=$_POST['selstate'];
$sql1="select * from districts where state='$selstate'";
$res1=mysqli_query($conn,$sql1);
while($row1=mysqli_fetch_array($res1))
{
    ?>
<option value="<?php echo $row1['district'] ?>"><?php echo $row1['district'] ?></option>
<?php
}

?>