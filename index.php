<?php
include 'header.php';
?>

<style>
.banner {
  padding: 50px 20px;
  color: #4b0082; /* Purple text color */
  background-color: #eae7f5; /* Light purple background */
  text-transform: capitalize;
}

.banner h1 {
  font-size: 2rem;
  font-weight: bold;
}

.info h5 {
  font-size: 1.5rem;
  color: #4b0082; /* Purple color */
}

.info p {
  color: #4b0082;
}

.athlete-img {
  max-width: 62%;
  margin-top: 20px;
}

.franchise-box {
  background-color: #ffffff;
  color: #8b0000; /* Dark red text */
  padding: 20px;
  border-radius: 10px;
  width: 80%;
  max-width: 300px;
  margin: 0 auto; /* Centered */
}

.franchise-box h4 {
  font-weight: bold;
  color: #4b0082; /* Purple color */
}

.franchise-box p {
  margin-top: -10px;
  color: #4b0082;
}

/* Responsive adjustments */
@media (max-width: 576px) {
  .banner h1 {
    font-size: 1.5rem;
  }
  .athlete-img {
    max-width: 200px;
  }
  .franchise-box {
    width: 100%;
  }
}



</style>
<div id="bannerCarousel" class="carousel slide carousel-fade" data-ride="carousel" data-interval="3000" >
    <div class="carousel-inner">
      <!-- First Slide -->
      <div class="carousel-item active">
        <div class="container-fluid banner">
          <div class="row align-items-center">
            <!-- Left Text Section -->
            <div class="col-lg-6 col-md-6 col-sm-12 text-center text-md-left">
              <h1>play school and day care </h1>
              <div class="info mt-4">
                <div class="d-inline-block mr-4">
                  <h5>1Lac+</h5>
                  <p>happy <br>students</p>
                </div>&nbsp
                <div class="d-inline-block mr-4">
                  <h5>200+</h5>
                  <p>play<br>school</p>
                </div>
                <div class="d-inline-block">
                  <h5>1,00,000+</h5>
                  <p>hours of <br>curriculum resources</p>
              </div>
              </div>
              <!-- Franchise Box -->
              <div class="franchise-box mt-4 text-center" onclick="window.location.href='admission.php';">
                <h4>admission open</h4>
                <p>enrol your child Today</p>
              </div>
            </div>
            <!-- Image Section -->
            <div class="col-lg-6 col-md-6 col-sm-12 text-center">
              <img src="assets/image/kids.png" class=" athlete-img" alt="Athlete">
            </div>
          </div>
        </div>
      </div>

      <!-- Second Slide -->
      <div class="carousel-item">
        <div class="container-fluid banner">
          <div class="row align-items-center">
            <!-- Left Text Section -->
            <div class="col-lg-6 col-md-6 col-sm-12 text-center text-md-left">
              <h1>Start your own GCA school today!</h1>
              <div class="info mt-4">
                <div class="d-inline-block mr-4">
                  <h5>14+years</h5>
                  <p>experience</p>
                </div>&nbsp
                <div class="d-inline-block mr-4">
                  <h5>150+</h5>
                  <p>Cities</p>
                </div>
                <div class="d-inline-block">
                  <h5>15+</h5>
                  <p>state in india</p>
                </div>
              </div>
              <!-- Franchise Box -->
              <div class="franchise-box mt-4 text-center"onclick="window.location.href='frenchies.php';">
                <h4>Franchise With Us</h4>
                <p>Apply Today</p>
              </div>
            </div>
            <!-- Image Section -->
            <div class="col-lg-6 col-md-6 col-sm-12 text-center">
              <img src="assets/image/hand.png" class=" athlete-img" alt="Athlete">
            </div>
          </div>
        </div>
     </div>
<!-- <third slide> -->
    <div class="carousel-item">
            <div class="container-fluid banner">
                <div class="row align-items-center">
                    <div class="col-lg-6 col-md-6 col-sm-12 text-center text-md-left">
                        <h1>academic school and hostel</h1>
                        <div class="info mt-4">
                            <div class="d-inline-block mr-4">
                                <h5>250+</h5>
                                <p>activities<br>house</p>
                            </div>
                            <div class="d-inline-block mr-4">
                                <h5>50+</h5>
                                <p> international <br>school</p>
                            </div>
                            <div class="d-inline-block">
                                <h5>50+</h5>
                                <p>international <br>hostel</p>
                            </div>
                        </div>
                        <div class="franchise-box mt-4 text-center" onclick="window.location.href='admission.php';">
                <h4>admission open</h4>
                <p>enrol your child Today</p>
              </div>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-12 text-center">
                        <img src="assets/image/st.png" class=" athlete-img" alt="Athlete">
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- Carousel Controls -->
    <a class="carousel-control-prev" href="#bannerCarousel" role="button" data-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="sr-only">Previous</span>
    </a>
    <a class="carousel-control-next" href="#bannerCarousel" role="button" data-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="sr-only">Next</span>
    </a>
  </div>



<div class="info-section">
  <h2 class="text-center">Welcome to GCA Education Group<br> Play School and Day Care <br>  International School And Hostel</h2><br>
  <p>
    At School Frenchies, we believe in nurturing a love for learning through engaging and interactive educational experiences. Our programs are designed to cater to various learning styles, ensuring that every student thrives in a supportive environment.
  </p>
  <p>
    Join us in our mission to make education enjoyable and accessible for all. Whether you're a parent looking for the best opportunities for your child or a student eager to learn, you're in the right place!
  </p>
</div>

<div class=" card-container">
    <div class="row">
      <!-- Playgroup Card -->
      <div class="col-12 col-sm-12 col-md-6 col-lg-3 col-xl-3 col-xxl-3 mb-4 ">
        <div class="card">
          <div class="card-inner">
            <div class="card-front h-100">
              <img src="assets/image/8.jpg" alt="Playgroup"><br>
              <h3>Playgroup</h3>
            </div>
            <div class="card-back h-100">
              <p>This program focuses on introducing young children to early learning concepts in a fun, nurturing environment.</p>
            </div>
          </div>
        </div>
      </div>
<br>
      <!-- Nursery Card -->
      <div class="col-12 col-sm-12 col-md-6 col-lg-3 col-xl-3 col-xxl-3 mb-4">
        <div class="card">
          <div class="card-inner">
            <div class="card-front h-100">
              <img src="assets/image/7.jpg" alt="Nursery"><br>
              <h3>Nursery</h3>
            </div>
            <div class="card-back h-100">
              <p>Nursery classes help children develop social, emotional, and basic educational skills through interactive play.</p>
            </div>
          </div>
        </div>
      </div>

      <!-- LKG Card -->
      <div class="col-12 col-sm-12 col-md-6 col-lg-3 col-xl-3 col-xxl-3 mb-4">
        <div class="card">
          <div class="card-inner">
            <div class="card-front h-100">
              <img src="assets/image/4.jpg" alt="LKG"><br>
              <h3>LKG</h3>
            </div>
            <div class="card-back h-100">
              <p>LKG focuses on building foundational literacy and numeracy skills for young learners.</p>
            </div>
          </div>
        </div>
      </div>

      <!-- UKG Card -->
      <div class="col-12 col-sm-12 col-md-6 col-lg-3 col-xl-3 col-xxl-3 mb-4">
        <div class="card">
          <div class="card-inner">
            <div class="card-front h-100">
              <img src="assets/image/6.jpg" alt="UKG"><br>
              <h3>UKG</h3>
            </div>
            <div class="card-back h-100">
              <p>UKG helps to prepare children for primary education with more structured learning and curriculum.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

<!-- <div class="features-section"><br>
  <h2 class="text-center">Reason to join us</h2>
  <ul class="features-list">
    <li><i class="fa-solid fa-circle-check" style="color: #8563a1;"></i> pocket friendly.low budget,high growth.</li>
    <li><i class="fa-solid fa-circle-check" style="color: #8563a1;"></i> world class education methods.</li>
    <li><i class="fa-solid fa-circle-check" style="color: #8563a1;"></i> 27x7 support.</li>
    <li><i class="fa-solid fa-circle-check" style="color: #8563a1;"></i> affordable student kit.</li>
    <li><i class="fa-solid fa-circle-check" style="color: #8563a1;"></i> training for teachers and owners.</li>
    <li><i class="fa-solid fa-circle-check" style="color: #8563a1;"></i> Best Hostel facilities are available.</li>
  </ul>
</div> -->

<div class="info-section">
  <h2 class="text-center" style=" text-transform: capitalize;">What GCA means for your child</h2><br>
  <p>
    Founded in february 2011,we are india's leading play school and innternational school and hostel development of your child through fun methods of tech-driven and value-based teaching.our age-approppriate programs and unique concept room focus on developing your child's cognitive,physical,social,emotional,and language abilities and thus lay a strong foundation for their future success. we have a track record of thousands of satisfied parents lakhs of happy children.
  </p><br>
  <h2 class="text-center" style=" text-transform: capitalize;color:#4b0082;">choosing GCA means choosing the best preschool day care and international school and hostel experience for your child!</h2>
</div>
<!-- <div class="imgdiv">
  <img src="assets/image/gca.png" class="img-fluid" alt="Responsive Image">
</div> -->
<?php include 'footer.php'; ?>
<script>
$('#bannerCarousel').on('slid.bs.carousel', function (e) {
  if ($(e.relatedTarget).is(':last-child')) {
    $(this).carousel('pause');
    setTimeout(() => $(this).carousel('cycle'), 100);
  }
});
</script>
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
