<?php
require_once '../includes/functions.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_login();
include '../includes/header.php';
$user = get_user_data($conn, $_SESSION['user_id']);

$msg = '';
$err = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    $stmt = $conn->prepare("INSERT INTO contact_messages (user_id, name, email, subject, message) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issss", $user['id'], $user['name'], $user['email'], $subject, $message);

    if ($stmt->execute()) {
        $msg = "Message sent! Our team will reply shortly.";
    } else {
        $err = "Failed to send message.";
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <h2 class="text-white mb-4">Contact Us</h2>

        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="card card-custom p-4 h-100">
                    <h4 class="text-accent mb-3">Get in Touch</h4>
                    <p class="text-muted">Have a question about our fuel services, rewards, or shop products?</p>

                    <div class="mt-4">
                        <div class="d-flex align-items-center mb-3">
                            <i class="bi bi-geo-alt fs-4 text-white me-3"></i>
                            <div>
                                <h6 class="text-white mb-0">Headquarters</h6>
                                <small class="text-muted">Putrajaya, Malaysia</small>
                            </div>
                        </div>
                        <div class="d-flex align-items-center mb-3">
                            <i class="bi bi-envelope fs-4 text-white me-3"></i>
                            <div>
                                <h6 class="text-white mb-0">Email Support</h6>
                                <small class="text-muted">support@stratos.com.my</small>
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="bi bi-telephone fs-4 text-white me-3"></i>
                            <div>
                                <h6 class="text-white mb-0">Hotline</h6>
                                <small class="text-muted">1-800-88-STRATOS</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 mb-4">
                <div class="card card-custom p-4 h-100">
                    <?php if ($msg): ?>
                        <div class="alert alert-success bg-success text-white bg-opacity-75 border-0"><?php echo $msg; ?>
                        </div><?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label text-white">Subject</label>
                            <select name="subject" class="form-select bg-dark text-white border-secondary">
                                <option>General Inquiry</option>
                                <option>Fuel Issue</option>
                                <option>Shop Order</option>
                                <option>Rewards Redemption</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-white">Message</label>
                            <textarea name="message" class="form-control bg-dark text-white border-secondary" rows="5"
                                required placeholder="How can we help you?"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 py-2">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>