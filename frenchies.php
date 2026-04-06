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
        padding: 20px;
    }

    .frenchsection .container {
        max-width: 1200px;
        margin: 0 auto; /* Center the container */
        padding: 20px;
    }

    /* Flex container for two sections */
    .content-wrapper {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        flex-wrap: wrap;
    }

    /* Left Section - Points */
    .left-section {
      flex: 1;
    padding: 20px;
    margin-right: 14px;
    color: #4b0082;
    font-size: 24px;
    line-height: 1.6;
    height: 50%;
    display: flex;
    flex-direction: column;
    justify-content: space-around;
    font-weight: 500;
    }
.left-section h1{
  font-size: 2.5rem;
        text-align: center;
    }
.left-section h2{
  font-size: 2rem;
        text-align: center;
        color: black;
}
    .points-list {
        list-style-type: none;
        padding: 0;
        margin-top: 88px;
    }

    .points-list li {
        margin-bottom: 50px;
    }

    /* Right Section - Form */
    .right-section {
        flex: 1;
        background-color: #7469B6;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    .responsive-form {
        display: flex;
        flex-direction: column;
    }

    .responsive-form h2 {
        text-align: center;
        color: white;
        margin-bottom: 20px;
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

    /* Responsive Design */
    @media (max-width: 768px) {
        .content-wrapper {
            flex-direction: column;
            align-items: center;
        }

        .left-section,
        .right-section {
            flex: 1;
            margin: 0 0 20px 0;
            width: 78%;
        }

        .frenchsection button {
            font-size: 14px;
        }
    }

    @media (max-width: 480px) {
        .left-section,
        .right-section {
          margin: 0 0 11px -26px;
        width: 304px;
    
        }

        .frenchsection button {
            width: 100%;
            font-size: 14px;
        }
    }
</style>

<div class="frenchsection">
    <div class="container">
        <div class="content-wrapper">
            <!-- Left Section with Points -->
           

            <!-- Right Section with the Form -->
            <div class="right-section">
            <form class="responsive-form" method="post" action="user.php" enctype="multipart/form-data">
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

                            <!-- <option value="">Select State...</option>
                           
                            <option value="Gujrat">Gujrat</option>
                            <option value="Madhya Pradesh">Madhya Pradesh</option> -->
                        </select>
                    </div>



                    <div class="form-group">
                        <select id="district" name="district" required>
                            <option value="">Select District...</option>
                            <!-- <option value="Ajmer">Ajmer</option>
                            <option value="Bhilwara">Bhilwara</option>
                            <option value="Shahpura">Shahpura</option> -->
                        </select>
                    </div>

                    <div class="form-group">
    <input type="text" id="city" name="city" placeholder="Enter City..." required>
</div>
<div class="form-group">
    <input type="text" id="village" name="village" placeholder="Enter Village..." >
</div>

            <button type="submit" class="sbtn">Submit</button>
        </form>
            </div>
            <div class="left-section">
             <img src="assets/image/h1.png">
            </div>
        </div>
    </div>
</div>

<br>
<h1 style="text-align:center;">Our Preschool Franchise Support</h1>
<div class=" card-container">
<div class="row">
      <!--  Card 1 -->
      <div class="col-12 col-sm-12 col-md-6 col-lg-3 col-xl-3 col-xxl-3 mb-4 ">
        <div class="card">
          <div class="card-inner">
            <div class="card-front h-100">
              <img src="assets/image/fr1.jpg" alt=""><br>
              <h3>annual frenchise meet</h3>
            </div>
            <div class="card-back h-100">
              <p>The Annual Franchise Meet aims to strengthen relationships between the school’s leadership and franchise partners, fostering a collaborative environment to share insights and strategies for educational excellence.</p>
            </div>
          </div>
        </div>
      </div>
<br>
      <!-- Card 2-->
      <div class="col-12 col-sm-12 col-md-6 col-lg-3 col-xl-3 col-xxl-3 mb-4">
        <div class="card">
          <div class="card-inner">
            <div class="card-front h-100">
              <img src="assets/image/fr2.jpg" alt="Nursery"><br>
              <h3>learn to operate school</h3>
            </div>
            <div class="card-back h-100">
              <p> Aim knowledge of fundamental school operations, including administrative processes, student admissions, staff recruitment, and day-to-day activities.</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="col-12 col-sm-12 col-md-6 col-lg-3 col-xl-3 col-xxl-3 mb-4">
        <div class="card">
          <div class="card-inner">
            <div class="card-front h-100">
              <img src="assets/image/fr3.jpeg" alt="LKG"><br>
              <h3>teacher's training</h3>
            </div>
            <div class="card-back h-100">
              <p> Teacher training helps educators develop skills for managing diverse classrooms.
              Focuses on maintaining discipline, organizing activities, and fostering a positive classroom atmosphere.

</p>
            </div>
          </div>
        </div>
      </div>

      <!--  Card 4-->
      <div class="col-12 col-sm-12 col-md-6 col-lg-3 col-xl-3 col-xxl-3 mb-4">
        <div class="card">
          <div class="card-inner">
            <div class="card-front h-100">
              <img src="assets/image/fr4.jpg" alt="UKG"><br>
              <h3>learn from other branches</h3>
            </div>
            <div class="card-back h-100">
              <p> By learning from other branches, schools can share successful teaching strategies, innovative classroom activities, and effective administrative practices, leading to an overall improvement in quality.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>


  <div class=" features-section">
  <div class="row">
    <div class="col-md-8 mx-auto f-section">
      <h2 class="franchise-title text-center">Join Our School Franchise</h2>
      <p class="franchise-text">
        We are one of the leading schools in the education sector with a proven track record of success. Our franchise offers you the chance to join a highly reputable brand, with all the support and guidance needed to succeed in your local community.
      </p>
      <p class="franchise-text">
        As a franchisee, you will have access to a comprehensive curriculum, a well-developed management system, and marketing tools to help promote your school effectively. We believe in empowering young minds and helping them achieve their full potential.
      </p>
      <p class="franchise-text">
        If you're passionate about education and want to make a difference in the lives of children, our school franchise is the perfect opportunity for you!
      </p>
      
    </div>
  </div>
</div>
<div class="imgdiv">
  <img src="assets/image/gca3.png" class="img-fluid" alt="Responsive Image">
</div>

<div class="toast-container position-fixed top-50 start-50 translate-middle p-3">
    <div id="submissionToast" class="toast purple-toast" role="alert" aria-live="assertive" aria-atomic="true">
      <div class="toast-header purple-toast-header">
        <strong class="me-auto">Form Submission</strong>
        <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
      </div>
      <div class="toast-body purple-toast-body">
        Form submitted successfully!
      </div>
    </div>
</div>

  <script>
    // Show toast if form was successfully submitted
    window.onload = function() {
      const params = new URLSearchParams(window.location.search);
      if (params.get('status') === 'success') {
        const toastElement = document.getElementById('submissionToast');
        const toast = new bootstrap.Toast(toastElement);
        toast.show();
      }
    };
  </script>

<?php
include 'footer.php';
?>
