<?php
// Start the session
session_start();

// Include the database connection file
require_once 'dbconnect.php';

// Check if a user is logged in
$is_logged_in = isset($_SESSION['active_user_id']);

// Get the current user role and name
$current_user_role = $is_logged_in ? $_SESSION['active_user_role'] : 'guest';
$current_user_name = $is_logged_in ? $_SESSION['active_user_name'] : ''; 

// Check if admin or staff wants to delete a package
if (isset($_GET['delete_id']) && ($current_user_role == 'admin' || $current_user_role == 'staff')) {
    $del_id = intval($_GET['delete_id']);

    // Delete the selected package from the database
    $del_sql = "DELETE FROM tour_packages WHERE package_id = ?";
    $stmt = $globe_conn->prepare($del_sql);

    // Execute the delete query
    if ($stmt) {
        $stmt->bind_param("i", $del_id);

        // Show success or error message
        if ($stmt->execute()) {
            echo "<script>alert('Package deleted successfully!'); window.location.href = 'packages.php';</script>";
        } else {
            echo "<script>alert('Error deleting package.');</script>";
        }

        // Close the prepared statement
        $stmt->close();
    }
}

// Store the search keyword
$search_term = '';

// Check if the user searched for a package
if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
    $search_term = trim($_GET['search']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>GlobeTrek - Tour Packages</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #F8FAFC;
            color: #1E293B;
            overflow-x: hidden;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        header {
            background-color: rgba(255, 255, 255, 0.98);
            padding: 15px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 15px rgba(0, 75, 135, 0.08);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .logo h2 {
            color: #004B87;
            margin: 0;
            font-size: 24px;
            font-weight: 800;
        }

            .logo h2 .trek-text {
                color: #10B981;
            }

        .logo > span {
            color: #64748b;
            font-size: 10px;
            display: block;
            margin-top: -4px;
            letter-spacing: 1.5px;
            font-weight: 600;
        }

        nav ul {
            list-style: none;
            display: flex;
            gap: 35px;
            margin: 0;
            padding: 0;
            align-items: center;
        }

            nav ul li a {
                text-decoration: none;
                color: #1E293B;
                font-weight: 500;
                font-size: 14px;
                transition: 0.3s;
            }

                nav ul li a:hover, nav ul li a.active-page {
                    color: #004B87;
                    font-weight: 700;
                }

        .btn-red-nav {
            background-color: #fff;
            color: #F59E0B !important;
            padding: 8px 20px;
            border-radius: 30px;
            font-weight: bold;
            text-decoration: none;
            transition: 0.3s;
            border: 2px solid #F59E0B;
        }

            .btn-red-nav:hover {
                background-color: #F59E0B;
                color: white !important;
            }

        .btn-primary-nav {
            background-color: #10B981;
            color: white !important;
            padding: 10px 25px;
            border-radius: 30px;
            font-weight: 600;
            text-decoration: none;
            transition: 0.3s;
            border: none;
        }

            .btn-primary-nav:hover {
                background-color: #059669;
                transform: translateY(-2px);
                box-shadow: 0 6px 20px rgba(16, 185, 129, 0.4);
            }

        .profile-dropdown {
            position: relative;
            display: inline-block;
        }

        .profile-btn {
            background: transparent;
            border: none;
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            color: #004B87;
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: 14px;
            transition: 0.3s;
        }

            .profile-btn .avatar {
                background-color: #e0f2fe;
                color: #004B87;
                width: 35px;
                height: 35px;
                border-radius: 50%;
                display: flex;
                justify-content: center;
                align-items: center;
                font-size: 16px;
            }

        .dropdown-menu {
            display: none;
            position: absolute;
            right: 0;
            top: 130%;
            background-color: #ffffff;
            min-width: 240px;
            border-radius: 12px;
            box-shadow: 0px 10px 30px rgba(0, 75, 135, 0.1);
            z-index: 1001;
            border-top: 4px solid #10B981;
        }

            .dropdown-menu.show {
                display: block;
                animation: fadeIn 0.3s ease;
            }

            .dropdown-menu a {
                color: #1E293B;
                padding: 14px 20px;
                text-decoration: none;
                display: flex;
                align-items: center;
                gap: 12px;
                font-size: 13px;
                font-weight: 500;
                border-bottom: 1px solid #f1f5f9;
                transition: 0.2s;
            }

                .dropdown-menu a i {
                    font-size: 16px;
                    color: #10B981;
                    width: 20px;
                    text-align: center;
                }

                .dropdown-menu a:hover {
                    background-color: #f8fafc;
                    color: #004B87;
                    padding-left: 25px;
                }

            .dropdown-menu .logout-link {
                color: #ef4444;
                border-bottom: none;
            }

                .dropdown-menu .logout-link i {
                    color: #ef4444;
                }

                .dropdown-menu .logout-link:hover {
                    background-color: #fef2f2;
                    color: #dc2626;
                }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .menu-toggle {
            display: none;
            font-size: 28px;
            color: #004B87;
            cursor: pointer;
            transition: 0.3s;
        }

            .menu-toggle:hover {
                color: #10B981;
            }

        @media (max-width: 900px) {
            .menu-toggle {
                display: block;
            }

            nav ul.nav-list {
                display: flex;
                flex-direction: column;
                gap: 20px;
                position: absolute;
                top: 70px;
                left: -100%;
                width: 100%;
                background-color: rgba(255, 255, 255, 0.98);
                padding: 30px 0;
                box-shadow: 0 10px 15px rgba(0, 75, 135, 0.1);
                transition: left 0.4s ease-in-out;
                text-align: center;
                z-index: 999;
            }

                nav ul.nav-list.active {
                    left: 0;
                }

                nav ul.nav-list li a {
                    font-size: 18px;
                    display: block;
                    padding: 10px;
                }

            .profile-dropdown .dropdown-menu {
                position: static;
                box-shadow: none;
                background-color: transparent;
                border-top: none;
                min-width: 100%;
            }

                .profile-dropdown .dropdown-menu a {
                    justify-content: center;
                }
        }

        .main-content {
            flex: 1;
            padding-bottom: 60px;
        }

        .page-banner {
            background: linear-gradient(to right, rgba(0,75,135,0.85), rgba(0,75,135,0.5)), url('images/hero-bg.jpeg') center/cover no-repeat;
            padding: 80px 20px;
            text-align: center;
            color: white;
            margin-bottom: 40px;
        }

            .page-banner h1 {
                font-size: 40px;
                margin: 0 0 10px 0;
                font-weight: 800;
            }

            .page-banner p {
                font-size: 16px;
                opacity: 0.9;
                margin: 0;
            }

        .category-section {
            margin-bottom: 80px;
        }

        .cat-banner {
            background-size: cover;
            background-position: center;
            height: 220px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 40px;
            max-width: 1200px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,75,135,0.1);
        }

            .cat-banner::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: linear-gradient(to right, rgba(0, 75, 135, 0.75), rgba(16, 185, 129, 0.4));
                z-index: 1;
            }

            .cat-banner h2 {
                position: relative;
                z-index: 2;
                color: white;
                font-size: 36px;
                font-weight: 800;
                text-transform: uppercase;
                letter-spacing: 2px;
                margin: 0;
                text-shadow: 0 4px 15px rgba(0,0,0,0.3);
            }

        .packages-container {
            max-width: 1250px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 30px;
            padding: 0 20px;
        }

        .card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,75,135,0.05);
            transition: 0.3s ease;
            border: 1px solid #e2e8f0;
            display: flex;
            flex-direction: column;
        }

            .card:hover {
                transform: translateY(-8px);
                box-shadow: 0 15px 30px rgba(0,75,135,0.1);
            }

        .card-img {
            height: 220px;
            width: 100%;
            overflow: hidden;
            position: relative;
            background: #e2e8f0;
        }

            .card-img img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                transition: 0.5s ease;
            }

        .card:hover .card-img img {
            transform: scale(1.05);
        }

        .price-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: rgba(245, 158, 11, 0.95);
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 700;
            color: #ffffff;
            font-size: 14px;
        }

        .card-body {
            padding: 25px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .location {
            color: #64748b;
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

            .location i {
                color: #F59E0B;
            }

        .card-title {
            font-size: 18px;
            color: #004B87;
            margin: 0 0 10px 0;
            font-weight: 700;
        }

        .card-text {
            color: #475569;
            font-size: 13px;
            line-height: 1.6;
            margin-bottom: 20px;
            flex: 1;
        }

        .card-meta {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            font-size: 13px;
            color: #475569;
            font-weight: 500;
        }

        .rating i {
            color: #F59E0B;
        }

        .card-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid #e2e8f0;
            padding-top: 20px;
        }

        .card-price {
            font-size: 18px;
            font-weight: 800;
            color: #004B87;
        }

            .card-price span {
                font-size: 12px;
                color: #64748b;
                font-weight: 500;
            }

        .admin-actions {
            display: flex;
            gap: 8px;
            align-items: center;
            flex-wrap: wrap;
        }

        .btn-edit {
            background: #004B87;
            color: white;
            padding: 8px 15px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            transition: 0.3s;
        }

            .btn-edit:hover {
                background: #003366;
            }

        .btn-delete {
            background: #ef4444;
            color: white;
            padding: 8px 15px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            border: none;
            cursor: pointer;
            transition: 0.3s;
        }

            .btn-delete:hover {
                background: #dc2626;
            }

        .btn-book {
            background: transparent;
            color: #004B87;
            padding: 8px 15px;
            border-radius: 5px;
            font-size: 13px;
            font-weight: 600;
            border: 1px solid #004B87;
            text-decoration: none;
            transition: 0.3s;
        }

            .btn-book:hover {
                background: #10B981;
                color: white;
                border-color: #10B981;
            }

        .no-packages {
            text-align: center;
            color: #64748b;
            padding: 40px;
            font-style: italic;
            width: 100%;
            grid-column: 1 / -1;
        }

        .search-results-title {
            text-align: center;
            color: #004B87;
            font-size: 28px;
            margin: 40px 0;
            font-weight: 800;
        }

        .main-footer {
            background-color: #004B87;
            color: #e2e8f0;
            padding: 50px 20px 20px;
            margin-top: auto;
            width: 100%;
        }

        .footer-content {
            max-width: 1150px;
            margin: 0 auto;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 30px;
            margin-bottom: 30px;
        }

        .footer-col {
            flex: 1;
            min-width: 250px;
        }

            .footer-col h3 {
                color: #ffffff;
                font-size: 24px;
                font-weight: 800;
                margin: 0 0 15px 0;
            }

            .footer-col h4 {
                color: #10B981;
                font-size: 16px;
                font-weight: 700;
                margin: 0 0 15px 0;
                text-transform: uppercase;
            }

            .footer-col p {
                font-size: 13px;
                line-height: 1.6;
                color: #cbd5e1;
            }

            .footer-col ul {
                list-style: none;
                padding: 0;
                margin: 0;
            }

                .footer-col ul li {
                    margin-bottom: 10px;
                }

                    .footer-col ul li a {
                        color: #cbd5e1;
                        text-decoration: none;
                        font-size: 13px;
                        transition: 0.3s;
                    }

                        .footer-col ul li a:hover {
                            color: #10B981;
                            padding-left: 5px;
                        }

        .social-links {
            display: flex;
            gap: 15px;
        }

            .social-links a {
                display: flex;
                justify-content: center;
                align-items: center;
                width: 35px;
                height: 35px;
                background-color: rgba(255,255,255,0.1);
                color: #ffffff;
                border-radius: 50%;
                transition: 0.3s;
                text-decoration: none;
            }

                .social-links a:hover {
                    background-color: #10B981;
                    transform: translateY(-3px);
                }

        .footer-bottom {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid rgba(255,255,255,0.1);
            font-size: 13px;
            color: #94a3b8;
        }

        @media (max-width: 768px) {
            .menu-toggle {
                display: block;
                margin-left: auto;
            }

            .cat-banner h2 {
                font-size: 26px;
            }
        }
    </style>
</head>
<body>

    <!-- Header section starts here -->
    <header>

        <!-- Website logo -->
        <div class="logo">
            <h2>GLOBE<span class="trek-text">TREK</span></h2>
            <span>ADVENTURES</span>
        </div>

        <!-- Mobile menu button -->
        <div class="menu-toggle" id="mobile-menu">
            <i class="fa-solid fa-bars"></i>
        </div>

        <!-- Navigation menu -->
        <nav>
            <ul class="nav-list" id="nav-list">

                <!-- Show this menu if the user is logged in -->
                <?php if($is_logged_in): ?>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="packages.php" class="active-page">Destination</a></li>
                    <li><a href="index.php#about">About Us</a></li>
                    
                    <!-- Show customer menu links -->
                    <?php if($current_user_role == 'customer'): ?>
                        <li><a href="contact_support.php">Contact Us</a></li>

                        <!-- Customer profile dropdown -->
                        <li class="profile-dropdown">
                            <button class="profile-btn" onclick="toggleDropdown()">
                                <div class="avatar"><i class="fa-solid fa-user"></i></div>
                                <span>Hi, <?php echo htmlspecialchars($current_user_name); ?></span>
                                <i class="fa-solid fa-chevron-down" style="font-size: 12px; margin-left: 5px;"></i>
                            </button>

                            <!-- Customer dropdown menu -->
                            <div class="dropdown-menu" id="adminDropdown">
                                <a href="profile.php"><i class="fa-solid fa-user-pen"></i> My Profile</a>
                                <a href="my_bookings.php"><i class="fa-solid fa-cart-flatbed-suitcase"></i> My Bookings</a>
                                <a href="login.php?logout=true" class="logout-link"><i class="fa-solid fa-arrow-right-from-bracket"></i> Logout</a>
                            </div>
                        </li>

                    <!-- Show admin or staff menu links -->
                    <?php else: ?>
                        <li class="profile-dropdown">
                            <button class="profile-btn" onclick="toggleDropdown()">
                                <div class="avatar"><i class="fa-solid fa-user-tie"></i></div>
                                <span>Hi, <?php echo htmlspecialchars($current_user_name); ?></span>
                                <i class="fa-solid fa-chevron-down" style="font-size: 12px; margin-left: 5px;"></i>
                            </button>

                            <!-- Admin and staff dropdown menu -->
                            <div class="dropdown-menu" id="adminDropdown">

                                <!-- Admin dashboard link -->
                                <?php if ($current_user_role == 'admin'): ?>
                                    <a href="admin_dashboard.php"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
                                    <a href="login.php?logout=true" class="logout-link"><i class="fa-solid fa-arrow-right-from-bracket"></i> Logout</a>
                                <?php endif; ?>
                                
                                <!-- Staff dashboard link -->
                                <?php if ($current_user_role == 'staff'): ?>
                                <a href="staff_dashboard.php"><i class="fa-solid fa-calendar-check"></i> Dashboard</a>
                                <a href="login.php?logout=true" class="logout-link"><i class="fa-solid fa-arrow-right-from-bracket"></i> Logout</a>
                                <?php endif; ?>
                            </div>
                        </li>
                    <?php endif; ?>

                <!-- Show this menu if the user is not logged in -->
                <?php else: ?>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="packages.php" class="active-page">Destination</a></li>
                    <li><a href="index.php#about">About Us</a></li>                   
                    <li><a href="login.php" class="btn-primary-nav">Login</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>

    <!-- Main content section -->
    <div class="main-content">

        <!-- Page banner section -->
        <div class="page-banner">
            <h1>Find Your Perfect Destination</h1>
            <p>Browse through our categorized tour packages and start planning your next adventure.</p>
        </div>

        <!-- Show search results if a search term is available -->
        <?php if (!empty($search_term)): ?>
            <h2 class="search-results-title">Search Results for "<?php echo htmlspecialchars($search_term); ?>"</h2>

            <!-- Search result package cards -->
            <div class="packages-container">
                <?php
                // Prepare search keyword for SQL LIKE search
                $search_query = "%{$search_term}%";

                // Search packages by name, description, or category
                $sql = "SELECT * FROM tour_packages WHERE destination_name LIKE ? OR package_description LIKE ? OR category LIKE ? ORDER BY package_id DESC";
                $stmt = $globe_conn->prepare($sql);

                // Execute the search query
                if ($stmt) {
                    $stmt->bind_param("sss", $search_query, $search_query, $search_query);
                    $stmt->execute();
                    $result = $stmt->get_result();

                    // Check if matching packages are found
                    if($result && $result->num_rows > 0):
                        while ($row = $result->fetch_assoc()):

                            // Store package details
                            $pkg_id = $row['package_id'];
                            $pkg_name = $row['destination_name'] ?? $row['package_name'];
                            $pkg_desc = $row['package_description'] ?? $row['description'];
                            $pkg_price = $row['price_per_person'] ?? $row['price'];
                            $pkg_duration = $row['duration_days'] ?? $row['duration'];
                            $img_file = !empty($row['image_name']) ? trim($row['image_name']) : 'hero-bg.jpeg';
                ?>

                        <!-- Package card -->
                        <div class="card">
                            <div class="card-img"><img src="images/<?php echo htmlspecialchars($img_file); ?>" alt="Image"><div class="price-badge">LKR <?php echo number_format($pkg_price); ?></div></div>
                            <div class="card-body">
                                <div class="location"><i class="fa-solid fa-location-dot"></i> Sri Lanka</div>
                                <h3 class="card-title"><?php echo htmlspecialchars($pkg_name); ?></h3>
                                <p class="card-text"><?php echo htmlspecialchars(substr($pkg_desc, 0, 85)); ?>...</p>
                                <div class="card-meta"><span><i class="fa-regular fa-clock"></i> <?php echo htmlspecialchars($pkg_duration); ?> Days</span><span class="rating"><i class="fa-solid fa-star"></i> 4.8</span></div>
                                <div class="card-footer">
                                    <div class="card-price">LKR <?php echo number_format($pkg_price); ?> <span>/ person</span></div>

                                    <!-- Show buttons based on user role -->
                                    <?php if ($current_user_role == 'admin' || $current_user_role == 'staff'): ?>
                                        <div class="admin-actions">
                                            <a href="edit_package.php?id=<?php echo $pkg_id; ?>" class="btn-edit">Edit</a>
                                            <a href="packages.php?delete_id=<?php echo $pkg_id; ?>" class="btn-delete" onclick="return confirm('Delete this package?')">Delete</a>
                                            <a href="book_package.php?id=<?php echo $pkg_id; ?>" class="btn-book" style="padding: 6px 10px; font-size: 12px; border-width: 2px;">More Details</a>
                                        </div>
                                    <?php elseif ($current_user_role == 'customer'): ?>
                                        <a href="book_package.php?id=<?php echo $pkg_id; ?>" class="btn-book">Book Now</a>
                                    <?php else: ?>
                                        <a href="book_package.php?id=<?php echo $pkg_id; ?>" class="btn-book">More Details</a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                <?php endwhile; else: ?><div class="no-packages">Sorry, no packages found matching your search. Try another location.</div><?php endif; $stmt->close(); } ?>
            </div>

            <!-- Link to view all packages -->
            <div style="text-align: center; margin-bottom: 50px;"><a href="packages.php" class="btn-book" style="padding: 10px 25px;">View All Packages</a></div>

        <!-- Show categorized packages when there is no search -->
        <?php else:

            // Package categories and banner images
            $categories = [
                'Adventure' => ['title' => 'Adventure Tours', 'img' => 'images/adventure.jpg'],
                'Cultural'  => ['title' => 'Cultural Tours', 'img' => 'images/cultural.jpg'],
                'Beach'     => ['title' => 'Beach Getaways', 'img' => 'images/beach.jpg'],
                'Wildlife'  => ['title' => 'Wildlife Expeditions', 'img' => 'images/wildlife.webp']
            ];

            // Loop through each package category
            foreach ($categories as $db_category => $cat_data):
        ?>

                <!-- Category section -->
                <div class="category-section">
                    <div class="cat-banner" style="background-image: url('<?php echo $cat_data['img']; ?>');"><h2><?php echo $cat_data['title']; ?></h2></div>
                    <div class="packages-container">
                        <?php
                        // Select packages according to category
                        $sql = "SELECT * FROM tour_packages WHERE category = ? ORDER BY package_id DESC";
                        $stmt = $globe_conn->prepare($sql);

                        // Execute the category package query
                        if ($stmt) {
                            $stmt->bind_param("s", $db_category);
                            $stmt->execute();
                            $result = $stmt->get_result();

                            // Check if packages are available in this category
                            if($result && $result->num_rows > 0):
                                while ($row = $result->fetch_assoc()):

                                    // Store package details
                                    $pkg_id = $row['package_id'];
                                    $pkg_name = $row['destination_name'] ?? $row['package_name'];
                                    $pkg_desc = $row['package_description'] ?? $row['description'];
                                    $pkg_price = $row['price_per_person'] ?? $row['price'];
                                    $pkg_duration = $row['duration_days'] ?? $row['duration'];
                                    $img_file = !empty($row['image_name']) ? trim($row['image_name']) : 'hero-bg.jpeg';
                        ?>

                                <!-- Package card -->
                                <div class="card">
                                    <div class="card-img"><img src="images/<?php echo htmlspecialchars($img_file); ?>" alt="Img"><div class="price-badge">LKR <?php echo number_format($pkg_price); ?></div></div>
                                    <div class="card-body">
                                        <div class="location"><i class="fa-solid fa-location-dot"></i> Sri Lanka</div>
                                        <h3 class="card-title"><?php echo htmlspecialchars($pkg_name); ?></h3>
                                        <p class="card-text"><?php echo htmlspecialchars(substr($pkg_desc, 0, 85)); ?>...</p>
                                        <div class="card-meta"><span><i class="fa-regular fa-clock"></i> <?php echo htmlspecialchars($pkg_duration); ?> Days</span><span class="rating"><i class="fa-solid fa-star"></i> 4.8</span></div>
                                        <div class="card-footer">
                                            <div class="card-price">LKR <?php echo number_format($pkg_price); ?> <span>/ person</span></div>

                                            <!-- Show action buttons based on user role -->
                                            <?php if ($current_user_role == 'admin' || $current_user_role == 'staff'): ?>
                                                <div class="admin-actions">
                                                    <a href="edit_package.php?id=<?php echo $pkg_id; ?>" class="btn-edit">Edit</a>
                                                    <a href="packages.php?delete_id=<?php echo $pkg_id; ?>" class="btn-delete" onclick="return confirm('Delete this package?')">Delete</a>
                                                    <a href="book_package.php?id=<?php echo $pkg_id; ?>" class="btn-book" style="padding: 6px 10px; font-size: 12px; border-width: 2px;">More Details</a>
                                                </div>
                                            <?php elseif ($current_user_role == 'customer'): ?>
                                                <a href="book_package.php?id=<?php echo $pkg_id; ?>" class="btn-book">Book Now</a>
                                            <?php else: ?>
                                                <a href="book_package.php?id=<?php echo $pkg_id; ?>" class="btn-book">More Details</a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>

                        <?php endwhile; else: ?><div class="no-packages">No packages available in this category yet. Check back soon!</div><?php endif; $stmt->close(); } ?>
                    </div>
                </div>

        <?php endforeach; endif; ?>
    </div>

    <!-- Footer section starts here -->
    <footer class="main-footer">
        <div class="footer-content">

            <!-- Footer company details -->
            <div class="footer-col">
                <h3>GLOBE<span class="trek-text" style="color: #10B981;">TREK</span></h3>
                <p>Discover unforgettable adventures, explore breathtaking destinations, and create lifelong memories with Sri Lanka's trusted travel partner.</p>
            </div>

            <!-- Footer quick links -->
            <div class="footer-col">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="packages.php">Destinations</a></li>
                    <li><a href="index.php#about">About Us</a></li>
                    <li><a href="contact_support.php">Contact Support</a></li>
                </ul>
            </div>

            <!-- Footer social media links -->
            <div class="footer-col">
                <h4>Follow Us</h4>
                <div class="social-links">
                    <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#"><i class="fa-brands fa-x-twitter"></i></a>
                    <a href="#"><i class="fa-brands fa-youtube"></i></a>
                </div>
            </div>
        </div>

        <!-- Footer bottom text -->
        <div class="footer-bottom">
            <p>&copy; 2026 GlobeTrek Adventures. All rights reserved. | Engineered by Isuru Akash.</p>
        </div>
    </footer>

    <script>
        // Run this code after the page is fully loaded
        document.addEventListener('DOMContentLoaded', function () {
            const mobileMenuBtn = document.getElementById('mobile-menu');
            const navList = document.getElementById('nav-list');
            const menuIcon = mobileMenuBtn.querySelector('i');

            // Open and close the mobile navigation menu
            if (mobileMenuBtn && navList) {
                mobileMenuBtn.addEventListener('click', function () {
                    navList.classList.toggle('active');

                    // Change the menu icon when the menu opens or closes
                    if (navList.classList.contains('active')) {
                        menuIcon.classList.remove('fa-bars');
                        menuIcon.classList.add('fa-xmark');
                    } else {
                        menuIcon.classList.remove('fa-xmark');
                        menuIcon.classList.add('fa-bars');
                    }
                });
            }
        });

        // Show or hide the profile dropdown menu
        function toggleDropdown() { document.getElementById("adminDropdown").classList.toggle("show"); }

        // Close the dropdown when clicking outside the profile dropdown
        window.onclick = function (event) {
            if (!event.target.closest('.profile-dropdown')) {
                var dropdowns = document.getElementsByClassName("dropdown-menu");

                // Hide all opened dropdown menus
                for (var i = 0; i < dropdowns.length; i++) {
                    if (dropdowns[i].classList.contains('show')) dropdowns[i].classList.remove('show');
                }
            }
        }
    </script>
</body>
</html>