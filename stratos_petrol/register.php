<?php 
session_start(); 
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>STRATOS | Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;500;700&display=swap">
</head>

<body class="bg-login">

    <div id="stratos-ambient">
        <div class="light-sweep"></div>
        <div class="vignette-pulse"></div>
    </div>

    <div class="container d-flex flex-column min-vh-100 justify-content-center align-items-center py-5">

        <div class="text-center mb-4 text-white">
            <h1 class="display-3 fw-bold">STRA<span class="text-primary">TOS</span></h1>
            <p class="lead opacity-75">Where Fuel Meets Technology</p>
        </div>
        <div class="auth-container w-100 position-relative">
            <h3 class="text-center mb-4 text-white">Create Account</h3>

            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-danger bg-danger text-white border-0 text-center">
                    <?php echo htmlspecialchars($_GET['error']); ?>
                </div>
            <?php endif; ?>

            <form action="includes/auth.php" method="POST">
                <input type="hidden" name="action" value="register">

                <div class="mb-3">
                    <label class="form-label text-white-50">Full Name</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input type="text" name="name" class="form-control" placeholder="John Doe" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label text-white-50">Email Address</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input type="email" name="email" class="form-control" placeholder="name@example.com" required>
                    </div>
                </div>

                <!-- Role Selection Toggle -->
                <div class="mb-3">
                    <label class="form-label text-white-50">Account Type</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-shield-lock"></i></span>
                        <select name="role" class="form-select">
                            <option value="customer">Customer (Standard)</option>
                            <option value="admin">Admin (Staff)</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label text-white-50">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" name="password" class="form-control" required>
                        <button class="btn btn-outline-secondary toggle-password-btn" type="button">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    <div class="form-text text-white-50 small opacity-75">
                        Min 8 chars, 1 Upper, 1 Lower, 1 Number, 1 Special.
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label text-white-50">Confirm Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-check2-circle"></i></span>
                        <input type="password" name="confirm_password" class="form-control" required>
                        <button class="btn btn-outline-secondary toggle-password-btn" type="button">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-3 fw-bold rounded-pill">Create Account</button>

                <div class="text-center mt-4">
                    <a href="index.php" class="text-info text-decoration-none">Already have an account? Login</a>
                </div>
            </form>
        </div>
    </div>

    <script src="assets/js/main.js"></script>
</body>

</html>