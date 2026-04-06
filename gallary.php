<?php
include 'header.php';
?>
<style>
        /* Card styling */
        .card {
            border: 1px solid #ddd;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            text-align: center;
            margin-bottom: 16px;
            transition: transform 0.3s;
        }

        .card img {
            width: 100%;
    height: 160px;
    display: block;
    object-fit: cover;
    transition: transform 0.3s;
        }
        @media (max-width: 767px) {
            .card img {
                width: 100%;
                height: auto;
                display: block;
                object-fit: cover;
                transition: transform 0.3s;
            }
        }

        .card:hover {
            transform: scale(1.05); /* Slight zoom */
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.3); /* Increased shadow */
        }
        .card:hover img {
            transform: scale(1.1); /* Slightly larger zoom on image */
        }
      
    </style>
</head>
<body>

<div class="container mt-4">
    <div class="row">
        <?php
        // Assuming you have an array of image paths
        $images = [
            "assets/image/img1.jpg", "assets/image/img2.jpg", "assets/image/img3.jpg", "assets/image/img4.jpg",
            "assets/image/img5.jpg", "assets/image/img6.jpg", "assets/image/img7.jpg", "assets/image/img8.jpg",
            "assets/image/img9.jpg", "assets/image/img10.jpg", "assets/image/img11.jpg", "assets/image/img12.jpg",
            "assets/image/img13.jpg", "assets/image/img14.jpg", "assets/image/img15.jpg", "assets/image/img16.jpg",
            "assets/image/img17.jpg", "assets/image/img18.jpg", "assets/image/img19.jpg", "assets/image/img20.jpg",
            "assets/image/img21.jpg", "assets/image/img22.jpg", "assets/image/img23.jpg", "assets/image/img24.jpg",
            "assets/image/img25.jpg", "assets/image/img26.jpg", "assets/image/img27.jpg", "assets/image/img28.jpg",
            "assets/image/img29.jpg", "assets/image/img30.jpg", "assets/image/img31.jpg", "assets/image/img32.jpg","assets/image/img33.jpg","assets/image/img34.jpg","assets/image/img35.jpg","assets/image/img36.jpg","assets/image/img37.jpg","assets/image/img39.jpg","assets/image/img40.jpg","assets/image/img41.jpg",
        ];

        // Loop through each image and display it in a card
        foreach ($images as $image) {
            echo '<div class="col-lg-3 col-md-6 col-sm-12">';
            echo '    <div class="card">';
            echo '   <img src="' . $image . '" alt="Image">';
            echo '    </div>';
            echo '</div>';
        }
        ?>
    </div>
</div>

<!-- Include Bootstrap JS (optional, for better interactivity) -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>

<?php
include 'footer.php';
?>