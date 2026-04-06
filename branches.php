<?php
include 'header.php';
include 'connection.php';
?>
<script>
         $(document).ready(function() {
            $("#state").click(function(){
                var selstate=$(this).val();
                $.ajax({
        type: 'POST',
        url: 'districs.php',
        data: {selstate: selstate},
        success: function(response) {
            $('#district').html(response);
        }
    });


                          });
        });

        </script>
<style>
    .frenchsection {
        background-color: #eae7f5; /* Light purple background for the section */
        padding: 20px; /* Adds padding around the section */
    }

    .frenchsection .container {
        max-width: 600px;
        margin: 20px auto; /* Adds space between header and container */
        padding: 20px;
        background-color: #7469B6;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        flex: 1; /* Allows the container to grow and take space */
    }
 
    .responsive-form {
        display: flex;
        flex-direction: column;
    }

    .responsive-form h2 {
        text-align: center;
        color: white;
    }

    .form-group {
        margin-bottom: 15px;
    }

    input, textarea, select {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 4px;
        font-size: 16px;
        transition: border-color 0.3s;
    }

    input:focus, textarea:focus, select:focus {
        border-color: #5f3dc4; /* Change border color on focus */
        outline: none; /* Remove default outline */
    }

    input::placeholder,
    textarea::placeholder {
        color: #b8b8b8; /* Light gray color for placeholder text */
    }

    .form-group input,
    .form-group textarea,
    .form-group select {
        background-color: #f9f9f9; /* Light background for inputs */
    }

    .frenchsection button {
        cursor: pointer;
        width: 100px;
        align-self: center;
        border-radius: 31px;
        color: #7469B6;
        background-color: white;
        font-weight: 700;
        border: none;
        height: 40px;
    }

    .frenchsection button:hover {
        background-color: #4a2d98; /* Darker purple on hover */
        color: white;
    }

    .contact-info {
        margin-top: 20px;
        padding: 15px;
        background-color: #4a2d98;
        color: white;
        text-align: center;
        border-radius: 8px;
    }

    /* Responsive Design */
    @media (max-width: 600px) {
        .frenchsection .container {
            padding: 15px;
        }

       .frenchsection button {
            font-size: 14px;
        }
    }
    h3{
        text-transform: capitalize;
        text-align: center;
    }
</style>

<div class="frenchsection">
    <div class="container">
        <form class="responsive-form" method="post" action="#contact-info" enctype="multipart/form-data">
            <h2>Our Branches</h2>
           <br>
            <div class="form-group">
                <select id="state" name="state" required>
                <?php
$sql="select * from districts GROUP BY state";
$res=mysqli_query($conn,$sql);
while($row=mysqli_fetch_array($res))
{
  ?>
 <option value="<?php echo $row['state'] ?>"><?php echo $row['state'] ?></option>
  <?php
}
?>
                    <!-- <option value="">Select state...</option>
                    <option value="Rajasthan">Rajasthan</option>
                    <option value="Gujrat">Gujrat</option>
                    <option value="Madhya Pradesh">Madhya Pradesh</option> -->
                </select>
            </div>
            <div class="form-group">
                <select id="district" name="district" required>
                    <option value="">Select District...</option>
                    <!-- <option value="ajmer">Ajmer</option>
                    <option value="Bhilwara">Bhilwara</option>
                    <option value="Shahpura">Shahpura</option> -->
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
        </form>
        <?php
        include 'connection.php';
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $state = $_POST['state'];
            $dis = $_POST['district'];
            $city = $_POST['city'];
            $vil = $_POST['village'];
            
            $sql1 = "INSERT INTO branches (state, district, city, village) VALUES ('$state', '$dis', '$city', '$vil')";
            $res1 = mysqli_query($conn, $sql1);
            
            if ($res1) {
                echo '<div id="contact-info" class="contact-info">Contact Us:+91 7878189356 , +91 6378352201</div>';
            } else {
                echo '<div id="contact-info" class="contact-info">Error saving data. Please try again.</div>';
            }
        }
        ?>
    </div>
</div>
<?php
include 'footer.php';

?>