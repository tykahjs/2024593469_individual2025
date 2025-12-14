<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: customer/dashboard.php");
    exit();
}
$is_locked = isset($_GET['error']) && $_GET['error'] == 'locked';
$lock_time = isset($_GET['time']) ? intval($_GET['time']) : 0;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>STRATOS | Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;500;700&display=swap">
</head>

<body class="d-flex flex-column min-vh-100 bg-login">

    <div id="stratos-ambient">
        <div class="light-sweep"></div>
        <div class="vignette-pulse"></div>
    </div>

    <div class="container d-flex flex-column min-vh-100 justify-content-center align-items-center">

        <div class="text-center mb-4 text-white" style="animation: fadeInUp 0.8s ease-out;">
            <h1 class="display-3 fw-bold">STRA<span class="text-primary">TOS</span></h1>
            <p class="lead opacity-75">Where Fuel Meets Technology</p>
        </div>

        <div class="auth-container w-100">
            <h3 class="text-center mb-4 text-white">Login</h3>

            <?php if ($is_locked): ?>
                <div class="alert alert-danger bg-danger text-white border-0 text-center">
                    Too many failed attempts.<br>
                    Please wait <strong id="countdown" class="fs-4"><?php echo $lock_time; ?></strong> seconds.
                </div>
            <?php elseif (isset($_GET['error'])): ?>
                <div class="alert alert-danger bg-danger text-white border-0">
                    <?php echo htmlspecialchars($_GET['error']); ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success bg-success text-white border-0">
                    <?php echo htmlspecialchars($_GET['success']); ?>
                </div>
            <?php endif; ?>

            <form action="includes/auth.php" method="POST" id="loginForm">
                <input type="hidden" name="action" value="login">

                <div class="mb-3">
                    <label class="form-label text-white-50">Email Address</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input type="email" name="email" class="form-control" placeholder="name@example.com" required
                            <?php echo $is_locked ? 'disabled' : ''; ?>>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label text-white-50">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" name="password" class="form-control" placeholder="••••••••" required
                            <?php echo $is_locked ? 'disabled' : ''; ?>>
                        <button class="btn btn-outline-secondary toggle-password-btn" type="button" <?php echo $is_locked ? 'disabled' : ''; ?>>
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" id="submitBtn" class="btn btn-primary w-100 py-3 fw-bold rounded-pill" <?php echo $is_locked ? 'disabled' : ''; ?>>
                    <?php echo $is_locked ? 'Locked' : 'Sign In'; ?>
                </button>

                <div class="text-center mt-4">
                    <p class="text-white-50 mb-0">New here? <a href="register.php"
                            class="text-accent fw-bold text-decoration-none text-info">Create Account</a></p>
                </div>
            </form>
        </div>

        <p class="mt-4 text-white-50 small text-center opacity-50">
            &copy; 2025 STRATOS Petroleum.<br>Academic Simulation.
        </p>
    </div>

    <script src="assets/js/main.js"></script>

    <?php if ($is_locked): ?>
        <script>
            // Countdown Timer Logic
            let timeLeft = <?php echo $lock_time; ?>;
            const countdownEl = document.getElementById('countdown');
            const btn = document.getElementById('submitBtn');
            const inputs = document.querySelectorAll('input, button.toggle-password-btn');

            const timer = setInterval(() => {
                timeLeft--;
                if (countdownEl) countdownEl.innerText = timeLeft;

                if (timeLeft <= 0) {
                    clearInterval(timer);
                    // Unlock
                    const alert = document.querySelector('.alert-danger');
                    if (alert) alert.style.display = 'none';
                    btn.disabled = false;
                    btn.innerText = 'Sign In';
                    inputs.forEach(el => el.disabled = false);

                    // Reload to clear logic
                    window.location.href = 'index.php';
                }
            }, 1000);
        </script>
    <?php endif; ?>

</body>

</html>