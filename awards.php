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
        cursor: pointer;
    }

    .card:hover {
        transform: scale(1.05); /* Slight zoom */
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.3); /* Increased shadow */
    }

    .card:hover img {
        transform: scale(1.1); /* Slightly larger zoom on image */
    }

    .card-description {
        padding: 10px;
        background-color: #f9f9f9;
        font-size: 14px;
        color: #333;
    }

    /* Modal styling */
    .modal {
        display: none; /* Hidden by default */
        position: fixed;
        z-index: 1050;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgba(0, 0, 0, 0.8); /* Black with opacity */
    }

    .modal-content {
        margin: auto;
        display: block;
        max-width: 80%;
        max-height: 80%;
    }

    .modal-content img {
        width: 100%;
        height: auto;
    }

    .close {
        position: absolute;
        top: 20px;
        right: 35px;
        color: white;
        font-size: 40px;
        font-weight: bold;
        cursor: pointer;
    }
</style>
</head>
<body>

<div class="container mt-4">
    <div class="row">
        <?php
        // Array of images and their descriptions
        $images = [
            ["path" => "assets/image/a1.jpg", "description" => "This is the global icon award given by 'GYAAN UDAY FOUNDATION'."],
            ["path" => "assets/image/a2.jpg", "description" => "This is 'Swami Vivekanad Adarsh Ratana Samman' Certificate.  "],
            ["path" => "assets/image/a3.jpg", "description" => "This is award is given by 'SMT.INDRA GANDHI' On 15 August 1972."],
            ["path" => "assets/image/aw.jpg", "description" => "This is appreciation letter for'Chief Minister Tree Plantation Campaign.'"],
        ];

        // Loop through each image and display it in a card with a description
        foreach ($images as $image) {
            echo '<div class="col-lg-3 col-md-6 col-sm-12">';
            echo '    <div class="card">';
            echo '        <img src="' . $image['path'] . '" alt="Image" onclick="openModal(this.src)">';
            echo '        <div class="card-description">' . $image['description'] . '</div>';
            echo '    </div>';
            echo '</div>';
        }
        ?>
    </div>
</div>

<!-- Modal for full-size image -->
<div id="imageModal" class="modal">
    <span class="close" onclick="closeModal()">&times;</span>
    <div class="modal-content">
        <img id="modalImage" src="" alt="Full Image">
    </div>
</div>

<!-- Include Bootstrap JS (optional, for better interactivity) -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Function to open modal
    function openModal(src) {
        document.getElementById('imageModal').style.display = 'block';
        document.getElementById('modalImage').src = src;
    }

    // Function to close modal
    function closeModal() {
        document.getElementById('imageModal').style.display = 'none';
    }

    // Close modal on clicking outside of the image
    document.getElementById('imageModal').addEventListener('click', function (event) {
        if (event.target === this) {
            closeModal();
        }
    });
</script>

<?php
include 'footer.php';
?>
