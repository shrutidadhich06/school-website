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
    .banner {
  padding: 14px 0px;
  color: #4b0082; /* Purple text color */
  background-color: #C8A1E0; /* Light purple background */
  text-transform: capitalize;
}


.banner h1 {
  font-size: 2rem;
  font-weight: bold;
}

.banner h2{
    color: #fff;
}

.athlete-img {
  max-width: 86%;
  margin-top: 12px;
}

.card-container {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 20px;
  padding: 20px;
}

.card {
  perspective: 1000px; /* Create 3D space */
}
.card h3{
  text-transform: capitalize;

}
.card-inner {
  position: relative;
  width: 100%;
  height: 300px;
  transition: transform 0.6s;
  transform-style: preserve-3d;
 
}

.card:hover .card-inner {
  transform: rotateY(180deg);
}

.card-front, .card-back {
  position: absolute;
  width: 100%;
  height: 100%;
  backface-visibility: hidden;
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  padding: 20px;
  border-radius: 10px;
}

.card-front {
  background-color: #eae7f5;
  border: 1px solid #ddd;
}

.card-front img {
  width: 100%;
  height: 30vh; /* Ensure it covers the card */
  object-fit: cover; /* Ensures the image fits within the card without distortion */
  
}

.card-front h3 {
  font-size: 1.2em;
}

.card-back {
  background-color: #8B45A2;
  color: white;
  transform: rotateY(180deg);
  text-align: center;
}

.card-back p {
  font-size: 1rem;
}

/* Responsive adjustments */
@media (max-width: 768px) {
  .card-inner {
    height: 250px;
  }

  .card-front h3, .card-back p {
    font-size: 1rem;
  }
  .card-front img{
         width: 100%;
      height: 160px;
      object-fit: cover;
      
  
  }
} 

 @media (max-width: 480px) {
  .card-inner {
    height: 200px;
  }

  .card-front h3, .card-back p {
    font-size: 0.9rem;
  }
}

@media (max-width: 768px) {
  .card-container {
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px; 
  }
.card-inner{
  height: 220px;
}

}

    
    
</style>
<div class="container-fluid banner">
    <div class="row align-items-center">
      <!-- Left Text Section -->
      <div class="col-lg-6 col-md-6 col-sm-12 text-center text-md-left">

        <h1>No. 1 school in your budget</h1>
        <h2>world class education for every one</h2>
        
      </div>
      <!-- Image and Button Section -->
      <div class="col-lg-6 col-md-6 col-sm-12 text-center position-relative">
        <img src="assets/image/kid2.png" class=" athlete-img" alt="Athlete">
        
      </div>
    </div>
  </div>

  <div class="frenchsection">
    <div class="container">
        <div class="content-wrapper">
            <!-- Left Section with Points -->
            <div class="left-section">
              <h1>GCA School</h1>
              <h2>Enroll Your Kid Today
              </h2>
                <ul class="points-list">
                    <li>1. Fill the School Admission Inquiry Form on the Website.</li>
                    <li>2. We will invite you to the nearest GCA school.</li>
                    <li>3. Visit the School for Campus Tour.</li>
                    <li>4. Join the GCA Family.</li>
                </ul>
            </div>

            <!-- Right Section with the Form -->
            <div class="right-section">
                <form class="responsive-form" method="post" action="sinfo.php" enctype="multipart/form-data">
                    <h2>Fill the Form</h2>

                    <!-- Name of Student -->
                    <div class="form-group">
                        <input type="text" id="name" name="name" placeholder="Name of Student" required>
                    </div>

                    <!-- Date of Birth -->
                    <div class="form-group">
                        <input type="date" id="dob" name="dob"  placeholder="dd-mm-yy" autocomplete="off" required>
                    </div>

                    <!-- Class -->
                    <div class="form-group">
                        <input type="text" id="class" name="class" placeholder="Class" required>
                    </div>

                    <!-- Father's Name -->
                    <div class="form-group">
                        <input type="text" id="fathername" name="fathername" placeholder="Father's Name" required>
                    </div>

                    <!-- Mother's Name -->
                    <div class="form-group">
                        <input type="text" id="mothername" name="mothername" placeholder="Mother's Name" required>
                    </div>

                    <!-- Mobile Number -->
                    <div class="form-group">
                        <input type="tel" id="mobile" name="mobile" placeholder="Mobile Number" maxlength="10" pattern="[0-9]{10}" required>
                    </div>

                    <!-- State -->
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

                    <!-- District -->
                    <div class="form-group">
                        <select id="district" name="district" required>
                            <option value="">Select District...</option>
                        </select>
                    </div>

                    <!-- City -->
                    <div class="form-group">
    <input type="text" id="city" name="city" placeholder="Enter City..." required>
</div>

                    <div class="form-group">
    <input type="text" id="village" name="village" placeholder="Enter Village..." >
</div>
                    <!-- Submit Button -->
                    <button type="submit" class="sbtn">Submit</button>
                </form>
            </div>
        </div>
    </div>
</div><br>
<h1 style="text-align:center;">Salient Features Of GCA School</h1>
<div class=" card-container">
  
    <div class="row">
      <!--  Card 1 -->
      <div class="col-12 col-sm-12 col-md-6 col-lg-3 col-xl-3 col-xxl-3 mb-4 ">
        <div class="card">
          <div class="card-inner">
            <div class="card-front h-100">
              <img src="assets/image/ad1.jpg" alt=""><br>
              <h3>Daily planner</h3>
            </div>
            <div class="card-back h-100">
              <p>A daily planner helps students keep track of assignments, projects, tests, and extracurricular activities, reducing the chances of missing important deadlines.</p>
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
              <img src="assets/image/ad3.jpg" alt="Nursery"><br>
              <h3>24x7 Support</h3>
            </div>
            <div class="card-back h-100">
              <p> 24x7 support provides students with round-the-clock access to tutors, resources, and guidance, helping them overcome academic challenges and complete assignments effectively.</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="col-12 col-sm-12 col-md-6 col-lg-3 col-xl-3 col-xxl-3 mb-4">
        <div class="card">
          <div class="card-inner">
            <div class="card-front h-100">
              <img src="assets/image/ad5.jpg" alt="LKG"><br>
              <h3>affordable student kit</h3>
            </div>
            <div class="card-back h-100">
              <p> Includes pens, pencils, erasers, sharpeners, and a notebook. These are the fundamental tools students need for note-taking, assignments, and exams.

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
              <img src="assets/image/ad2.jpg" alt="UKG"><br>
              <h3>hi tech based</h3>
            </div>
            <div class="card-back h-100">
              <p> Equipped with interactive whiteboards, projectors, and digital screens that allow teachers to deliver lessons with multimedia support, making learning more engaging and interactive.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>





  <!-- <div class=" features-section">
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
</div>  -->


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
<!-- <div class="imgdiv">
  <img src="assets/image/gca1.png" class="img-fluid" alt="Responsive Image">
</div> -->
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

