<?php
session_start();

// 1. Establish database connection
$servername = "localhost";  // or your host
$username = "root";         // your username
$password = "";             // your password
$dbname = "school";         // your database name

$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Generate CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// 2. Fetch data from the 'userinfo' table
$sql = "SELECT id, name, mobile, email, address, state, district, city FROM userinfo";
$result = $conn->query($sql);

$sql1 = "SELECT id, name, dob, class, fathername, mothername, mobile, state, district, city FROM admission";
$result1 = $conn->query($sql1);

// Handle delete requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate CSRF token
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die("CSRF token validation failed.");
    }

    if (isset($_POST['delete_userinfo_id'])) {
        $id = intval($_POST['delete_userinfo_id']);
        $sql = "DELETE FROM userinfo WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            header("Location: " . $_SERVER['PHP_SELF']); // Redirect to avoid resubmission
            exit();
        } else {
            echo "Error deleting record: " . $stmt->error;
        }
        $stmt->close();
    } elseif (isset($_POST['delete_admission_id'])) {
        $id = intval($_POST['delete_admission_id']);
        $sql = "DELETE FROM admission WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            header("Location: " . $_SERVER['PHP_SELF']); // Redirect to avoid resubmission
            exit();
        } else {
            echo "Error deleting record: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>GCA School</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/main.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
    <style>
        /* Custom Colors */
        .header-row {
            background-color: #756AB6;
            color: #ffffff;
            font-weight: bold;
        }

        .data-row {
            background-color: #f9f9f9;
        }

        .data-row:nth-child(odd) {
            background-color: #eae7f5;
        }

        /* Responsive container for div-based tables */
        .table-container {
            margin-top: 20px;
        }

        .row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
        }

        .col {
            flex: 1;
            text-align: center;
            padding: 10px;
        }

        .col-header {
            font-weight: bold;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light">
    <div class="container-fluid">
        <!-- Left side: Brand name -->
        <a class="navbar-brand" href="#"><img src="assets/image/b1.png" width="67px"></a>
        <h1 style="color:white;">GCA School</h1>

        <!-- Toggler for off-canvas menu in mobile view -->
        <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Off-canvas menu items -->
        <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel" style="background-color: #756AB6; color: #ffffff;">
            <div class="offcanvas-header">
                <h5 class="offcanvas-title" id="offcanvasNavbarLabel">GCA School</h5>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="admin.php">Home</a>
                    </li>  
                    <li class="nav-item">
                        <a class="nav-link" href="#user">User Info</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#adm">Admission Info</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="signout.php">Sign Out</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>

<!-- Table to display data from 'userinfo' inside a div -->
<div class="container table-container">
    <h2 class="text-center" id="user">User Information</h2>
    
    <div class="header-row row">
        <div class="col col-header">Name</div>
        <div class="col col-header">Mobile</div>
        <div class="col col-header">Email</div>
        <div class="col col-header">Address</div>
        <div class="col col-header">State</div>
        <div class="col col-header">District</div>
        <div class="col col-header">City</div>
        <div class="col col-header">Actions</div>
    </div>

    <?php
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<div class='data-row row'>
                    <div class='col'>" . htmlspecialchars($row['name']) . "</div>
                    <div class='col'>" . htmlspecialchars($row['mobile']) . "</div>
                    <div class='col'>" . htmlspecialchars($row['email']) . "</div>
                    <div class='col'>" . htmlspecialchars($row['address']) . "</div>
                    <div class='col'>" . htmlspecialchars($row['state']) . "</div>
                    <div class='col'>" . htmlspecialchars($row['district']) . "</div>
                    <div class='col'>" . htmlspecialchars($row['city']) . "</div>
                    <div class='col'>
                        <form method='post' style='display:inline;'>
                            <input type='hidden' name='delete_userinfo_id' value='" . htmlspecialchars($row['id']) . "'>
                            <input type='hidden' name='csrf_token' value='" . $_SESSION['csrf_token'] . "'>
                            <button type='submit' class='btn btn-sm' style='background-color: #756AB6;color:white;'>Delete</button>
                        </form>
                    </div>
                  </div>";
        }
    } else {
        echo "<div class='data-row row'><div class='col' colspan='8' class='text-center'>No data available</div></div>";
    }
    ?>
</div>

<div class="container table-container">
    <h2 class="text-center" id="adm">Admission Information</h2>
    
    <div class="header-row row">
        <div class="col col-header">Name</div>
        <div class="col col-header">Dob</div>
        <div class="col col-header">Class</div>
        <div class="col col-header">Father's name</div>
        <div class="col col-header">Mother's name</div>
        <div class="col col-header">Mobile</div>
        <div class="col col-header">State</div>
        <div class="col col-header">District</div>
        <div class="col col-header">City</div>
        <div class="col col-header">Actions</div>
    </div>

    <?php
    if ($result1->num_rows > 0) {
        while ($row1 = $result1->fetch_assoc()) {
            echo "<div class='data-row row'>
                    <div class='col'>" . htmlspecialchars($row1['name']) . "</div>
                    <div class='col'>" . htmlspecialchars($row1['dob']) . "</div>
                    <div class='col'>" . htmlspecialchars($row1['class']) . "</div>
                    <div class='col'>" . htmlspecialchars($row1['fathername']) . "</div>
                    <div class='col'>" . htmlspecialchars($row1['mothername']) . "</div>
                    <div class='col'>" . htmlspecialchars($row1['mobile']) . "</div>
                    <div class='col'>" . htmlspecialchars($row1['state']) . "</div>
                    <div class='col'>" . htmlspecialchars($row1['district']) . "</div>
                    <div class='col'>" . htmlspecialchars($row1['city']) . "</div>
                    <div class='col'>
                        <form method='post' style='display:inline;'>
                            <input type='hidden' name='delete_admission_id' value='" . htmlspecialchars($row1['id']) . "'>
                            <input type='hidden' name='csrf_token' value='" . $_SESSION['csrf_token'] . "'>
                            <button type='submit' class='btn btn-sm' style='background-color: #756AB6;color:white;'>Delete</button>
                        </form>
                    </div>
                  </div>";
        }
    } else {
        echo "<div class='data-row row'><div class='col' colspan='10' class='text-center'>No data available</div></div>";
    }
    ?>
</div>

<!-- Bootstrap JS (make sure it's included) -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>

<!-- Bootstrap JS (bundle) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php
include 'footer.php';
?>

</body>
</html>