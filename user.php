<?php
include 'connection.php';
$nm=$_POST['name'];
$mb=$_POST['mobile'];
$em=$_POST['email'];
$add=$_POST['address'];
$state=$_POST['state'];
$dis=$_POST['district'];
$city=$_POST['city'];
$vil=$_POST['village'];
$sql= "insert into userinfo (name,mobile,email,address,state,district,city,village) values ('$nm','$mb','$em','$add','$state','$dis','$city','$vil')";
$res=mysqli_query($conn,$sql);
if($res) {
    header("location:frenchies.php?status=success");
} else {
    header("location:frenchies.php?status=error");
}
?>
 <!-- <form class="responsive-form" method="post" action="user.php" enctype="multipart/form-data">
            <h2>Apply For Franchise</h2>
            <div class="form-group">
                <input type="text" id="name" name="name" placeholder="Name" required>
            </div>
            <div class="form-group">
                <input type="tel" id="mobile" name="mobile" placeholder="Mobile"  maxlength="10"  required>
            </div>
            <div class="form-group">
                <input type="email" id="email" name="email" placeholder="Email" required>
            </div>
            <div class="form-group">
                <textarea id="address" name="address" placeholder="Address" required></textarea>
            </div>
            <div class="form-group">
                <select id="state" name="state" required>
                    <option value="">Select state...</option>
                    <option value="Rajasthan">Rajasthan</option>
                    <option value="Gujrat">Gujrat</option>
                    <option value="Madhya Pradesh">Madhya Pradesh</option>
                </select>
            </div>
            <div class="form-group">
                <select id="district" name="district" required>
                    <option value="">Select District...</option>
                    <option value="ajmer">Ajmer</option>
                    <option value="Bhilwara">Bhilwara</option>
                    <option value="Shahpura">Shahpura</option>
                </select>
            </div>
            <div class="form-group">
                <select id="city" name="city" required>
                    <option value="">Select City...</option>
                    <option value="Ajmer">Ajmer</option>
                    <option value="Udaipur">Udaipur</option>
                    <option value="Jaipur">Jaipur</option>
                </select>
            </div>
            <div class="form-group">
                <select id="village" name="village" required>
                    <option value="">Select village...</option>
                    <option value="Rajasthan">Rajasthan</option>
                    <option value="Gujrat">Gujrat</option>
                    <option value="Madhya Pradesh">Madhya Pradesh</option>
                </select>
            </div>
            <button type="submit" class="sbtn">Submit</button>
        </form> -->