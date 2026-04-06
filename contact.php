<?php
include 'header.php';
?>
<style>
  
   

    .responsive-container {
    display: flex;
    align-items: center; /* Center content vertically */
    justify-content: center; /* Center items horizontally */
    
    background-color: #eae7f5; /* Light background */
    flex-wrap: wrap; /* Allow items to wrap on smaller screens */
}

.responsive-image {
    max-width: 40%; /* Adjust size as needed */
    height: auto; /* Maintain aspect ratio */
   
    margin: 19px;
}

.contact-message {
    color: #6a0dad; /* Purple color */
    text-align: center; /* Center text */
    flex: 1; /* Allow text to take remaining space */
}

/* Larger font for "Get in touch" */
.highlight {
    font-size: 2.5em; /* Larger font size for emphasis */
}

/* Style for the sub-message */
.sub-message {
    display: block; /* Makes it take a new line */
    font-size: 1em; /* Base font size for sub-message */
    color: purple; /* Same color as contact-message */
}

/* Media queries for responsive text sizing */
@media (max-width: 768px) {
    .contact-message {
        font-size: 1.5em; /* Smaller size on medium screens */
    }

    .highlight {
        font-size: 2em; /* Slightly smaller highlight on medium screens */
    }

    .responsive-image {
        max-width: 50%; /* Adjust image size */
    }
}

@media (max-width: 480px) {
    .contact-message {
        font-size: 1.2em; /* Smaller size on small screens */
    }

    .highlight {
        font-size: 1.5em; /* Smaller highlight on small screens */
    }

    .responsive-image {
        max-width: 80%; /* Image takes more space on small screens */
    }
}
@keyframes fadeIn {
    from {
        opacity: 0; /* Start hidden */
    }
    to {
        opacity: 1; /* Fully visible */
    }
}

@keyframes fadeInUp {
    from {
        opacity: 0; /* Start hidden */
        transform: translateY(20px); /* Start slightly lower */
    }
    to {
        opacity: 1; /* Fully visible */
        transform: translateY(0); /* Move to original position */
    }
}

@keyframes bounce {
    0%, 20%, 50%, 80%, 100% {
        transform: translateY(0); /* Original position */
    }
    40% {
        transform: translateY(-20px); /* Bounce up */
    }
    60% {
        transform: translateY(-10px); /* Bounce down */
    }
}

@keyframes colorChange {
    0%, 100% {
        color: #6a0dad; /* Start and end color */
    }
    50% {
        color: #ff4500; /* Change to orange */
    }
}

.frenchsection {
    background-color: #C8A1E0;
    padding: 1px;}

.frenchsection .container {
    max-width: 600px;
    margin: 20px auto;
    padding: 20px;
    background-color: #7469B6;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}



.responsive-form {
    display: flex;
    flex-direction: column;
}

.info-section {
    flex: 1;
    min-width: 250px;
    color: white;
    font-weight: 500;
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

    /* Responsive Design */
    @media (max-width: 600px) {
        .frenchsection .container {
            padding: 15px;
        }

       .frenchsection button {
            font-size: 14px;
        }
    }
    .information {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 30px;
    background-color: #C8A1E0;
    color: white;
    text-align: center;
    
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
   
}

.information h2 {
    font-size: 2em;
    margin-bottom: 15px;
    color: #fff;
    text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.2);
}

.information p {
    font-size: 1.1em;
    margin: 8px 0;
    line-height: 1.6;
    color: #000;
    
}

.information p strong {
    color: #000;
    font-weight: bold;
}

.information p:nth-child(2) {
    margin-top: 10px;
    
}

.information p:nth-child(3) {
    margin-bottom: 10px;
    color: #000;
}



/* Responsive styling for smaller screens */
@media (max-width: 768px) {
    .information {
        padding: 20px;
        font-size: 0.9em;
    }
    
    .information h2 {
        font-size: 1.5em;
    }
}

  </style>



<div class="responsive-container">
    <h2 class="contact-message">
        <span class="highlight">Get in touch</span><br>
        <span class="sub-message">with your favorite school</span>
        <span class="highlight">GCA </span>
    </h2>
    <img src="assets/image/kid.png" alt="School" class="responsive-image">
</div>

<div class="information">
    <h2>Our Specific Contact Information</h2><br>
  
    <p><i class="fa-solid fa-envelope" style="color: #ffffff;"></i> &nbsp gcaschool@gmail.com</p>
    <p><i class="fa-solid fa-phone" style="color: #ffffff;"></i> &nbsp +91 7878189356 , +91 6378352201</p>
    <p ><i class="fa-solid fa-location-dot" style="color: #ffffff;"></i> &nbsp GCA school and hostel <br>Teja Colony,Behind Meenakshi Factory, Naya Jorawarpura Gulabpura ,<br>dist.Bhilwara,Rajasthan(India).</p>

 
</div>
<hr style="   margin: auto !important;
    color: white;
    padding: 1px;">


    <!-- <section class="franchise-section">
    <div class="container">
      <div class="row align-items-center">
        
        <div class="col-md-6 image-container rounded-circle">
          <img src="assets/image/kid.png" alt="Franchise Opportunity Image">
        </div>

        
        <div class="col-md-6">
          <h2 class="franchise-heading">Franchise Opportunity</h2>
          <p>Start your own Preschool, today!</p>
         
          <ul class="franchise-list">
            <li>Comprehensive curriculum tailored to early childhood education</li>
            <li>Low investment, high returns with a proven business model</li>
            <li>Ongoing support and training from industry experts</li>
            <li>Access to advanced learning materials and resources</li>
            <li>Flexible operations with robust marketing support</li>
          </ul>
          <p>Join a trusted brand and become a leader in early childhood education!</p>
        </div>
      </div>
    </div>
  </section> -->

 
 

  <!-- <section class="contact-section">
    <div class="container">
      <div class="row">
      
        <div class="col-md-6">
          <h2 class="contact-heading">Contact Us</h2>
          <p>We'd love to hear from you! Please fill out the form below and we'll get in touch with you as soon as possible.</p>

          <form action="contact_submit.php" method="post">
            <div class="mb-3">
              <label for="name" class="form-label">Name</label>
              <input type="text" class="form-control" id="name" name="name" required>
            </div>
            <div class="mb-3">
              <label for="email" class="form-label">Email</label>
              <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="mb-3">
              <label for="mobile" class="form-label">Mobile</label>
              <input type="tel" class="form-control" id="mobile" name="mobile" required>
            </div>
            <div class="mb-3">
              <label for="message" class="form-label">Message</label>
              <textarea class="form-control" id="message" name="message" rows="4" required></textarea>
            </div>
            <button type="submit" class="btn btn-purple">Submit</button>
          </form>
        </div>

      
        <div class="col-md-6">
          <div class="info-section">
            <h5>Get in Touch</h5>
            <p><strong>Address:</strong> 123 Preschool Ave, Learning City, 75001</p>
            <p><strong>Email:</strong> info@preschool.com</p>
            <p><strong>Phone:</strong> +1 234 567 890</p>
            <p><strong>Office Hours:</strong> Monday - Friday: 9 AM - 6 PM</p>
          </div>
        </div>
      </div>
    </div>
  </section> -->




<?php
include 'footer.php';
?>