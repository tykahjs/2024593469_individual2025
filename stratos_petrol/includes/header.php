<?php
// includes/header.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/functions.php';

$is_admin = isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin';
$current_page = basename($_SERVER['PHP_SELF']);

// Dynamic Background Logic
$body_class = 'bg-dashboard'; // Default fallback

// Admin Pages
if (strpos($current_page, 'index.php') !== false && $is_admin) {
    $body_class = 'bg-dashboard';
} elseif (strpos($current_page, 'orders.php') !== false && $is_admin) {
    $body_class = 'bg-admin-order';
} elseif (strpos($current_page, 'products.php') !== false) {
    $body_class = 'bg-admin-product';
} elseif (strpos($current_page, 'messages.php') !== false) {
    $body_class = 'bg-admin-message';
}
// Customer Pages
elseif (strpos($current_page, 'dashboard.php') !== false) {
    $body_class = 'bg-dashboard';
} elseif (strpos($current_page, 'fuel.php') !== false) {
    $body_class = 'bg-cust-fuel';
} elseif (strpos($current_page, 'shop.php') !== false || strpos($current_page, 'cart.php') !== false || strpos($current_page, 'checkout.php') !== false) {
    $body_class = 'bg-cust-mart';
} elseif (strpos($current_page, 'orders.php') !== false) {
    $body_class = 'bg-cust-order';
} elseif (strpos($current_page, 'rewards.php') !== false) {
    $body_class = 'bg-cust-reward';
} elseif (strpos($current_page, 'contact.php') !== false) {
    $body_class = 'bg-cust-contact';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>STRATOS | Smart Station</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../assets/css/style.css">
    <!-- Fonts -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;500;700&display=swap">

    <style>
            background: rgba(16, 18, 27, 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.3);
            padding: 1rem 0;
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.7) !important;
            font-weight: 500;
            transition: all 0.3s ease;
            position: relative;
            margin: 0 5px;
        }

        .nav-link:hover,
        .nav-link.active {
            color: #fff !important;
            text-shadow: 0 0 10px rgba(255, 255, 255, 0.5);
        }

        .nav-link.active::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 50%;
            transform: translateX(-50%);
            width: 20px;
            height: 3px;
            background: linear-gradient(90deg, #0d6efd, #0dcaf0);
            border-radius: 10px;
        }

        .btn-logout {
            background: rgba(220, 53, 69, 0.2);
            border: 1px solid rgba(220, 53, 69, 0.5);
            color: #ff6b6b;
            transition: all 0.3s ease;
        }

        .btn-logout:hover {
            background: #dc3545;
            color: white;
            box-shadow: 0 0 15px rgba(220, 53, 69, 0.6);
        }
    </style>
</head>

<body class="d-flex flex-column min-vh-100 <?php echo $body_class; ?>">

    <!-- Ambient Effects Layer -->
    <div id="stratos-ambient">
        <div class="light-sweep"></div>
        <div class="vignette-pulse"></div>
    </div>

    <!-- Premium Glass Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-glass sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2"
                href="<?php echo $is_admin ? '../admin/index.php' : '../customer/dashboard.php'; ?>">
                <img src="../assets/images/logo.png" alt="STRATOS" class="logo-img" onerror="this.style.display='none'">
                <span class="fs-3 fw-bold text-white tracking-wide">STRA<span class="text-primary">TOS</span></span>
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse"
                data-bs-target="#stratosNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="stratosNav">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-center">
                    <?php if ($is_admin): ?>
                        <li class="nav-item"><a class="nav-link <?php echo $current_page == 'index.php' ? 'active' : ''; ?>"
                                href="../admin/index.php"><i class="bi bi-speedometer2 me-1"></i> Dashboard</a></li>
                        <li class="nav-item"><a
                                class="nav-link <?php echo $current_page == 'orders.php' ? 'active' : ''; ?>"
                                href="../admin/orders.php"><i class="bi bi-box-seam me-1"></i> Orders</a></li>
                        <li class="nav-item"><a
                                class="nav-link <?php echo $current_page == 'products.php' ? 'active' : ''; ?>"
                                href="../admin/products.php"><i class="bi bi-tag me-1"></i> Products</a></li>
                        <li class="nav-item"><a
                                class="nav-link <?php echo $current_page == 'messages.php' ? 'active' : ''; ?>"
                                href="../admin/messages.php"><i class="bi bi-chat-dots me-1"></i> Messages</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a
                                class="nav-link <?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>"
                                href="../customer/dashboard.php"><i class="bi bi-speedometer2 me-1"></i> Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link <?php echo $current_page == 'fuel.php' ? 'active' : ''; ?>"
                                href="../customer/fuel.php"><i class="bi bi-fuel-pump me-1"></i> Fuel</a></li>
                        <li class="nav-item"><a class="nav-link <?php echo $current_page == 'shop.php' ? 'active' : ''; ?>"
                                href="../customer/shop.php"><i class="bi bi-shop me-1"></i> Mart</a></li>
                        <li class="nav-item"><a
                                class="nav-link <?php echo $current_page == 'orders.php' ? 'active' : ''; ?>"
                                href="../customer/orders.php"><i class="bi bi-receipt me-1"></i> Orders</a></li>
                        <li class="nav-item"><a
                                class="nav-link <?php echo $current_page == 'rewards.php' ? 'active' : ''; ?>"
                                href="../customer/rewards.php"><i class="bi bi-gift me-1"></i> Rewards</a></li>
                        <li class="nav-item"><a
                                class="nav-link <?php echo $current_page == 'contact.php' ? 'active' : ''; ?>"
                                href="../customer/contact.php"><i class="bi bi-chat-dots me-1"></i> Contact</a></li>
                    <?php endif; ?>

                    <li class="nav-item ms-lg-4 mt-3 mt-lg-0">
                        <a class="btn btn-logout rounded-pill px-4 btn-sm fw-bold" href="../logout.php">
                            <i class="bi bi-box-arrow-right me-1"></i> Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container py-5 flex-grow-1 main-content position-relative">