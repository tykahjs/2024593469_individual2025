<?php
// includes/auth.php
// FORCE UPDATED
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/functions.php';

// Brute Force Config
$max_attempts = 5;
$lockout_time = 30; // 30 Seconds

function check_brute_force($conn, $ip)
{
    global $max_attempts, $lockout_time;
    // Use SQL TIMESTAMPDIFF to avoid PHP/MySQL timezone mismatch
    $stmt = $conn->prepare("SELECT attempt_count, TIMESTAMPDIFF(SECOND, last_attempt, NOW()) as time_since_last FROM login_attempts WHERE ip_address = ?");
    $stmt->bind_param("s", $ip);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $time_diff = $row['time_since_last'];

        if ($row['attempt_count'] >= $max_attempts) {
            if ($time_diff < $lockout_time) {
                // Return remaining seconds
                return $lockout_time - $time_diff;
            } else {
                // Reset after timeout
                $conn->query("DELETE FROM login_attempts WHERE ip_address = '$ip'");
                return false;
            }
        }
    }
    return false;
}

function log_attempt($conn, $ip)
{
    $stmt = $conn->prepare("INSERT INTO login_attempts (ip_address, attempt_count, last_attempt) VALUES (?, 1, NOW()) ON DUPLICATE KEY UPDATE attempt_count = attempt_count + 1, last_attempt = NOW()");
    $stmt->bind_param("s", $ip);
    $stmt->execute();
}

function clear_attempts($conn, $ip)
{
    $stmt = $conn->prepare("DELETE FROM login_attempts WHERE ip_address = ?");
    $stmt->bind_param("s", $ip);
    $stmt->execute();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST['action'] ?? '';
    // Use IP Address for tracking
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        $ip = $_SERVER['REMOTE_ADDR'];
    }

    if ($action == 'login') {
        $remaining = check_brute_force($conn, $ip);
        if ($remaining !== false) {
            // Redirect with time remaining
            header("Location: ../index.php?error=locked&time=" . $remaining);
            exit();
        }

        $email = $_POST['email'];
        $password = $_POST['password'];

        $stmt = $conn->prepare("SELECT id, name, password, role FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                // Success
                clear_attempts($conn, $ip);
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_email'] = $email;
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_role'] = $user['role'];

                if ($user['role'] == 'admin') {
                    header("Location: ../admin/index.php");
                } else {
                    header("Location: ../customer/dashboard.php");
                }
                exit();
            }
        }

        // Fail
        log_attempt($conn, $ip);
        header("Location: ../index.php?error=Invalid email or password");
        exit();

    } elseif ($action == 'register') {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $confirm = $_POST['confirm_password'];

        if ($password !== $confirm) {
            header("Location: ../register.php?error=Passwords do not match");
            exit();
        }

        // Strength Check
        if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/', $password)) {
            header("Location: ../register.php?error=Password must be 8+ chars, with Upper, Lower, Number, Special char.");
            exit();
        }

        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        if ($check->get_result()->num_rows > 0) {
            header("Location: ../register.php?error=Email already registered");
            exit();
        }

         // Capture Role: 'admin' or 'customer'

        $role = $_POST['role'];
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (name, email, password, role, points) VALUES (?, ?, ?, ?, 0)");
        $stmt->bind_param("ssss", $name, $email, $hash, $role);

        if ($stmt->execute()) {
            header("Location: ../index.php?success=Registration successful! Please login.");
        } else {
            header("Location: ../register.php?error=Registration failed.");
        }
        exit();
    }
}
?>