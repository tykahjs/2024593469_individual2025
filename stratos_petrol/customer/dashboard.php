<?php
require_once '../includes/functions.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_login();
include '../includes/header.php';

$user_id = $_SESSION['user_id'];
$user = get_user_data($conn, $user_id);
$points = $user['points'];
$name = $user['name'];

// Calculate Totals
$stmt = $conn->prepare("SELECT SUM(total_amount) as total FROM orders WHERE user_id = ? AND status != 'Cancelled'");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$res = $stmt->get_result()->fetch_assoc();
$total_spend = $res['total'] ?? 0;

$stmt = $conn->prepare("SELECT SUM(total_amount) as total FROM orders WHERE user_id = ? AND type = 'fuel' AND status = 'Completed'");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$res = $stmt->get_result()->fetch_assoc();
$fuel_spend = $res['total'] ?? 0;

$stmt = $conn->prepare("SELECT COUNT(*) as count FROM orders WHERE user_id = ? AND type = 'shop'");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$res = $stmt->get_result()->fetch_assoc();
$shop_orders_count = $res['count'];
?>

<div class="row mb-4">
    <div class="col-12">
        <h2 class="text-white">Welcome back, <span class="text-red"><?php echo htmlspecialchars($name); ?></span></h2>
        <p class="text-muted">Here is your activity overview</p>
    </div>
</div>

<div class="row g-4 mb-5">
    <div class="col-md-4 col-lg-4">
        <a href="rewards.php" class="text-decoration-none">
            <div class="card-custom p-4 d-flex align-items-center justify-content-between">
                <div>
                    <h5 class="text-muted mb-1">Points Balance</h5>
                    <h2 class="text-warning fw-bold mb-0"><?php echo $points; ?> pts</h2>
                </div>
                <i class="bi bi-star-fill stat-icon text-warning"></i>
            </div>
        </a>
    </div>

    <div class="col-md-4 col-lg-4">
        <a href="orders.php" class="text-decoration-none">
            <div class="card-custom p-4 d-flex align-items-center justify-content-between">
                <div>
                    <h5 class="text-muted mb-1">Total Spend</h5>
                    <h2 class="text-success fw-bold mb-0"><?php echo format_myr($total_spend); ?></h2>
                </div>
                <i class="bi bi-wallet2 stat-icon text-success"></i>
            </div>
        </a>
    </div>

    <div class="col-md-4 col-lg-4">
        <a href="fuel.php" class="text-decoration-none">
            <div class="card-custom p-4 d-flex align-items-center justify-content-between">
                <div>
                    <h5 class="text-muted mb-1">Fuel Spend</h5>
                    <h3 class="text-danger fw-bold mb-0"><?php echo format_myr($fuel_spend); ?></h3>
                </div>
                <i class="bi bi-fuel-pump-fill stat-icon text-danger"></i>
            </div>
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card card-custom p-4">
            <h5 class="text-white mb-4">Monthly Spending</h5>
            <canvas id="spendingChart"></canvas>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card card-custom p-4 h-100">
            <div class="card-body text-center d-flex flex-column justify-content-center">
                <i class="bi bi-qr-code-scan display-1 text-white mb-3"></i>
                <h4 class="text-white">Quick Pay</h4>
                <p class="text-muted">Scan to pay for fuel instantly</p>
                <button class="btn btn-primary w-100 rounded-pill" data-bs-toggle="modal" data-bs-target="#qrModal">Make
                    Payment</button>
            </div>
        </div>
    </div>
</div>

<script>
    const ctx = document.getElementById('spendingChart').getContext('2d');
    const spendingChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            datasets: [{
                label: 'Spending (RM)',
                data: [120, 190, 150, 250, 180, 300],
                borderColor: '#E63946',
                backgroundColor: 'rgba(230, 57, 70, 0.2)',
                borderWidth: 2,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { labels: { color: '#f8fafc' } }
            },
            scales: {
                y: {
                    grid: { color: '#334155' },
                    ticks: { color: '#94a3b8' }
                },
                x: {
                    grid: { display: false },
                    ticks: { color: '#94a3b8' }
                }
            }
        }
    });
</script>

<!-- QR Modal -->
<div class="modal fade" id="qrModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-black border border-secondary text-white">
            <div class="modal-header border-bottom border-secondary">
                <h5 class="modal-title">Scan QR Code</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body text-center py-5">
                <div class="scanner-animation mb-4"
                    style="position:relative; width: 200px; height: 200px; margin: 0 auto; border: 4px solid #0d6efd; border-radius: 10px; overflow: hidden;">
                    <div class="scan-line"
                        style="width: 100%; height: 4px; background: #00ff88; position: absolute; top: 0; animation: scan 2s infinite linear; box-shadow: 0 0 10px #00ff88;">
                    </div>
                    <i class="bi bi-qr-code fs-1 text-white opacity-50"
                        style="font-size: 8rem !important; line-height: 200px;"></i>
                </div>
                <p class="text-white-50">Align QR code within frame to pay</p>
                <div class="mt-4">
                    <button class="btn btn-outline-primary" onclick="window.location.href='fuel.php'">Use Manual Fuel
                        Selection</button>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @keyframes scan {
        0% {
            top: 0;
        }

        50% {
            top: 100%;
        }

        100% {
            top: 0;
        }
    }
</style>

<?php include '../includes/footer.php'; ?>