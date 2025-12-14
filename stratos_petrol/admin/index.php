<?php
require_once '../includes/functions.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_admin();
include '../includes/header.php';

// Fetch Admin Stats
// Total Sales
$sales_res = $conn->query("SELECT SUM(total_amount) as total FROM orders WHERE status != 'Cancelled'");
$total_sales = $sales_res->fetch_assoc()['total'] ?? 0;

// Product Count
$prod_res = $conn->query("SELECT COUNT(*) as count FROM products");
$product_count = $prod_res->fetch_assoc()['count'];

// Unread Messages
$msg_res = $conn->query("SELECT COUNT(*) as count FROM contact_messages WHERE status = 'New'");
$msg_count = $msg_res->fetch_assoc()['count'];

// Pending Orders
$pending_res = $conn->query("SELECT COUNT(*) as count FROM orders WHERE status = 'Pending'");
$pending_count = $pending_res->fetch_assoc()['count'];
?>

<?php
// Fetch Chart Data (Still needed for Graph)
$fuel_res = $conn->query("SELECT SUM(total_amount) as total FROM orders WHERE type = 'fuel' AND status = 'Completed'");
$fuel_s = $fuel_res->fetch_assoc()['total'] ?? 0;

$shop_res = $conn->query("SELECT SUM(total_amount) as total FROM orders WHERE type = 'shop' AND status = 'Completed'");
$shop_s = $shop_res->fetch_assoc()['total'] ?? 0;
?>
<div class="row mb-4">
    <div class="col-12">
        <h2 class="text-white">Admin Dashboard</h2>
        <p class="text-muted">System Overview & Analytics</p>
    </div>
</div>

<div class="row g-4 mb-5">
    <div class="col-md-3">
        <a href="orders.php" class="text-decoration-none">
            <div class="card card-custom p-4 border-primary h-100">
                <h6 class="text-uppercase text-muted">Total Revenue</h6>
                <h3 class="text-white fw-bold"><?php echo format_myr($total_sales); ?></h3>
            </div>
        </a>
    </div>

    <div class="col-md-3">
        <a href="products.php" class="text-decoration-none">
            <div class="card card-custom p-4 border-danger h-100">
                <h6 class="text-uppercase text-muted">Total Products</h6>
                <h3 class="text-danger fw-bold"><?php echo $product_count; ?></h3>
            </div>
        </a>
    </div>

    <div class="col-md-3">
        <a href="messages.php" class="text-decoration-none">
            <div class="card card-custom p-4 border-info h-100">
                <h6 class="text-uppercase text-muted">New Messages</h6>
                <h3 class="text-info fw-bold"><?php echo $msg_count; ?></h3>
            </div>
        </a>
    </div>

    <div class="col-md-3">
        <a href="orders.php?status=Pending" class="text-decoration-none">
            <div class="card card-custom p-4 border-warning h-100">
                <h6 class="text-uppercase text-muted">Pending Orders</h6>
                <h3 class="text-warning fw-bold"><?php echo $pending_count; ?></h3>
            </div>
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card card-custom p-4">
            <h5 class="text-white mb-4">Sales Distribution</h5>
            <div style="height: 300px;">
                <canvas id="adminChart"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card card-custom p-4">
            <h5 class="text-white mb-3">Quick Actions</h5>
            <div class="d-grid gap-2">
                <a href="orders.php" class="btn btn-primary">Manage Orders</a>
            </div>
        </div>
    </div>
</div>

<script>
    const ctx = document.getElementById('adminChart').getContext('2d');
    const adminChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Fuel Sales', 'Shop Sales'],
            datasets: [{
                label: 'Revenue (RM)',
                data: [<?php echo $fuel_s; ?>, <?php echo $shop_s; ?>],
                backgroundColor: ['#E63946', '#457B9D'],
                borderRadius: 5,
                barThickness: 50
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: '#334155' },
                    ticks: { color: '#ffffff' }
                },
                x: {
                    grid: { display: false },
                    ticks: { color: '#ffffff' }
                }
            }
        }
    });
</script>

<?php include '../includes/footer.php'; ?>