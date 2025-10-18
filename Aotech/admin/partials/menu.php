    <?php include('../config/constant.php'); 
        // Include constants only if not already included
        if (!defined('SITEURL')) {
            include('../config/constant.php');
        }

        // Start session only if not already started
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
    ?>
    <html>
    <head>
        <title>Admin Panel | Food Inventory</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <div class="menu text-center">
            <div class="wrapper">
                <h1>Food Inventory System</h1>
                <ul>
                    <li><a href="index.php">Dashboard</a></li>
                    <li><a href="manage-admin.php">Admins</a></li>
                    <li><a href="manage-category.php">Categories</a></li>
                    <li><a href="manage-food.php">Foods</a></li>
                    <li><a href="logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
        
