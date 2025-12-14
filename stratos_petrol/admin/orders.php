<?php
require_once '../includes/functions.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_admin();
include '../includes/header.php';

// Handle Status Update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['order_id'])) {
    $oid = $_POST['order_id'];
    $status = $_POST['status'];
    $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $oid);
    $stmt->execute();
}

// Fetch Orders with User Name
$where_clauses = [];
$params = [];
$types = "";

if (isset($_GET['type']) && !empty($_GET['type'])) {
    $where_clauses[] = "orders.type = ?";
    $params[] = $_GET['type'];
    $types .= "s";
}

if (isset($_GET['status']) && !empty($_GET['status'])) {
    $where_clauses[] = "orders.status = ?";
    $params[] = $_GET['status'];
    $types .= "s";
}

$where_sql = "";
if (count($where_clauses) > 0) {
    $where_sql = "WHERE " . implode(" AND ", $where_clauses);
}

$query = "SELECT orders.*, users.name as customer_name 
          FROM orders 
          JOIN users ON orders.user_id = users.id 
          $where_sql
          ORDER BY order_date DESC";

$stmt = $conn->prepare($query);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
?>

<div class="row mb-4">
    <div class="col-12">
        <h2 class="text-white">Order Management</h2>
    </div>
</div>

<div class="card card-custom bg-transparent border-0">
    <div class="table-responsive">
        <table class="table table-dark table-hover align-middle">
            <thead>
                <tr>
                    <th>Ref</th>
                    <th>Customer</th>
                    <th>Type</th>
                    <th>Amount</th>
                    <th>Delivery Info</th> <!-- Added Header -->
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td class="font-monospace text-accent"><?php echo $row['order_ref']; ?></td>
                        <td>
                            <?php echo htmlspecialchars($row['customer_name']); ?>
                            <div class="small text-muted"><?php echo date('d M Y, H:i', strtotime($row['order_date'])); ?>
                            </div>
                        </td>
                        <td>
                            <?php if ($row['type'] == 'fuel'): ?>
                                <span class="badge bg-warning text-dark">FUEL</span>
                            <?php else: ?>
                                <span class="badge bg-primary bg-opacity-10 text-primary">SHOP</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo format_myr($row['total_amount']); ?></td>

                        <!-- New Delivery Info Column -->
                        <td class="small">
                            <?php if ($row['delivery_method'] == 'Delivery'): ?>
                                <strong class="text-info"><i class="bi bi-truck"></i> Delivery</strong><br>
                                <span class="text-muted">Receiver:</span>
                                <?php echo htmlspecialchars($row['receiver_name'] ?? '-'); ?><br>
                                <span class="text-muted">Phone:</span>
                                <?php echo htmlspecialchars($row['contact_phone'] ?? '-'); ?><br>
                                <span class="text-muted">Addr:</span>
                                <?php echo htmlspecialchars(substr($row['delivery_address'] ?? '-', 0, 20)) . '...'; ?>
                                <!-- Full Address Tooltip can be added here -->
                            <?php elseif ($row['delivery_method'] == 'Pickup'): ?>
                                <span class="badge bg-secondary">Store Pickup</span>
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>

                        <td>
                            <?php
                            $status_color = 'secondary';
                            if ($row['status'] == 'Completed')
                                $status_color = 'success';
                            if ($row['status'] == 'Processing')
                                $status_color = 'info';
                            if ($row['status'] == 'Cancelled')
                                $status_color = 'danger';
                            ?>
                            <span class="badge bg-<?php echo $status_color; ?>"><?php echo $row['status']; ?></span>
                        </td>
                        <td>
                            <form method="POST" class="d-flex gap-2">
                                <input type="hidden" name="order_id" value="<?php echo $row['id']; ?>">
                                <select name="status" class="form-select form-select-sm bg-dark text-white border-secondary"
                                    style="width: 110px;">
                                    <option value="Pending" <?php echo $row['status'] == 'Pending' ? 'selected' : ''; ?>>
                                        Pending</option>
                                    <option value="Processing" <?php echo $row['status'] == 'Processing' ? 'selected' : ''; ?>>Processing</option>
                                    <option value="Completed" <?php echo $row['status'] == 'Completed' ? 'selected' : ''; ?>>
                                        Completed</option>
                                    <option value="Cancelled" <?php echo $row['status'] == 'Cancelled' ? 'selected' : ''; ?>>
                                        Cancelled</option>
                                </select>
                                <button type="submit" class="btn btn-sm btn-outline-light"><i
                                        class="bi bi-check-lg"></i></button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>