<?php
require_once '../includes/functions.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_login();
include '../includes/header.php';

$user_id = $_SESSION['user_id'];
// Join order_items to get product names
$stmt = $conn->prepare("
    SELECT o.*, GROUP_CONCAT(oi.product_name SEPARATOR ', ') as items 
    FROM orders o 
    LEFT JOIN order_items oi ON o.id = oi.order_id 
    WHERE o.user_id = ? 
    GROUP BY o.id 
    ORDER BY o.order_date DESC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<div class="row mb-4">
    <div class="col-12">
        <h2 class="text-white">Transaction History</h2>
        <p class="text-muted">Your recent fuel and shop activities</p>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show bg-success text-white border-0 bg-opacity-75"
                role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                <?php
                if ($_GET['success'] == 'OrderConfirmed')
                    echo 'Order successfully placed! You can view the details below.';
                else
                    echo 'Operation successful.';
                ?>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="card card-custom bg-transparent border-0">
    <div class="table-responsive">
        <table class="table table-dark table-hover align-middle">
            <thead>
                <tr class="text-secondary small text-uppercase">
                    <th>Order Ref</th>
                    <th>Date</th>
                    <th>Type</th>
                    <th>Details</th>
                    <th>Status</th>
                    <th class="text-end">Amount</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows == 0): ?>
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">No transactions found.</td>
                    </tr>
                <?php else: ?>
                    <?php while ($order = $result->fetch_assoc()): ?>
                        <tr>
                            <td class="font-monospace text-muted"><?php echo $order['order_ref']; ?></td>
                            <td><?php echo $order['order_date']; ?></td>
                            <td>
                                <?php if ($order['type'] == 'fuel'): ?>
                                    <span class="badge bg-danger bg-opacity-10 text-danger">FUEL</span>
                                <?php else: ?>
                                    <span class="badge bg-primary bg-opacity-10 text-primary">SHOP</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <ul class="list-group list-group-flush mb-3">
                                    <?php
                                    $order_id = $order['id'];
                                    $items = $conn->query("SELECT * FROM order_items WHERE order_id = $order_id");
                                    while ($item = $items->fetch_assoc()):
                                        echo '<li class="list-group-item bg-transparent text-white border-secondary d-flex justify-content-between">';
                                        echo '<span>' . htmlspecialchars($item['product_name']) . ' <small class="text-muted">x' . $item['quantity'] . '</small></span>';
                                        echo '<span>' . format_myr($item['price'] * $item['quantity']) . '</span>';
                                        echo '</li>';
                                    endwhile;
                                    ?>
                                </ul>
                            </td>
                            <td>
                                <span class="badge bg-secondary"><?php echo $order['status']; ?></span>
                            </td>
                            <td class="text-end fw-bold"><?php echo format_myr($order['total_amount']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>