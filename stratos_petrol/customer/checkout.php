<?php
require_once '../includes/functions.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_login();

$user_id = $_SESSION['user_id'];
$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];

if (empty($cart)) {
    header("Location: shop.php");
    exit();
}

$total = 0;
foreach ($cart as $item) {
    $total += $item['price'] * $item['qty'];
}

$receipt = null;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $payment = $_POST['payment_method'];
    $delivery = $_POST['delivery_option'];

    // Capture Delivery Details
    $name = $_POST['receiver_name'] ?? '';
    $phone = $_POST['contact_phone'] ?? '';
    $address = $_POST['delivery_address'] ?? '';

    // Create Order
    $ref = 'ORD' . date('YmdHis');
    $points = floor($total);

    // Using the new columns
    $stmt = $conn->prepare("INSERT INTO orders (user_id, order_ref, type, total_amount, payment_method, delivery_method, status, points_earned, receiver_name, contact_phone, delivery_address) VALUES (?, ?, 'shop', ?, ?, ?, 'Pending', ?, ?, ?, ?)");
    $stmt->bind_param("isdssisss", $user_id, $ref, $total, $payment, $delivery, $points, $name, $phone, $address);

    if ($stmt->execute()) {
        $order_id = $stmt->insert_id;

        $stmt_item = $conn->prepare("INSERT INTO order_items (order_id, product_id, product_name, quantity, price) VALUES (?, ?, ?, ?, ?)");

        foreach ($cart as $pid => $item) {
            $stmt_item->bind_param("iisid", $order_id, $pid, $item['name'], $item['qty'], $item['price']);
            $stmt_item->execute();
        }

        $conn->query("UPDATE users SET points = points + $points WHERE id = $user_id");

        // Receipt logic restored
        $receipt = [
            'ref' => $ref,
            'date' => date('d M Y, H:i'),
            'total' => format_myr($total),
            'method' => $payment,
            'delivery' => $delivery,
            'points' => $points,
            'items' => $cart,
            'address' => $delivery == 'Delivery' ? $address : 'Store Pickup'
        ];

        unset($_SESSION['cart']);
    }
}
// Include Header (Outputs HTML)
include '../includes/header.php';
?>

<?php if ($receipt): ?>
    <!-- Receipt View -->
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card card-custom border-success border-2 text-center p-5">
                    <div class="mb-4 text-success display-1"><i class="bi bi-check-circle"></i></div>
                    <h2 class="text-white mb-2">Order Confirmed</h2>
                    <p class="text-muted mb-4">You earned <?php echo $receipt['points']; ?> points!</p>

                    <div class="bg-black bg-opacity-25 p-4 rounded text-start font-monospace mb-4">
                        <div class="d-flex justify-content-between mb-2"><span>Ref:</span> <span
                                class="text-white"><?php echo $receipt['ref']; ?></span></div>
                        <div class="d-flex justify-content-between mb-2"><span>Method:</span> <span
                                class="text-white"><?php echo $receipt['delivery']; ?></span></div>
                        <?php if ($receipt['delivery'] == 'Delivery'): ?>
                            <div class="mb-2">
                                <span class="text-muted small">DELIVER TO:</span><br>
                                <span class="text-white text-break"><?php echo $receipt['address']; ?></span>
                            </div>
                        <?php endif; ?>

                        <hr class="border-secondary">
                        <ul class="list-group list-group-flush mb-3">
                            <?php foreach ($receipt['items'] as $item): ?>
                                <li
                                    class="list-group-item d-flex justify-content-between align-items-center bg-transparent text-white border-secondary">
                                    <div>
                                        <span><?php echo htmlspecialchars($item['name']); ?></span>
                                        <small class="text-muted d-block">x<?php echo $item['qty']; ?></small>
                                    </div>
                                    <span class="text-accent"><?php echo format_myr($item['price'] * $item['qty']); ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                        <hr class="border-secondary">
                        <div class="d-flex justify-content-between fs-5 text-white">
                            <strong>TOTAL PAID</strong>
                            <strong class="text-accent"><?php echo $receipt['total']; ?></strong>
                        </div>
                    </div>

                    <a href="shop.php" class="btn btn-primary w-100">Back to Mart</a>
                </div>
            </div>
        </div>
    </div>
<?php else: ?>

    <!-- Checkout Form -->
    <div class="row">
        <div class="col-md-8 mx-auto">
            <h2 class="text-white mb-4">Checkout</h2>
            <div class="card card-custom p-4">
                <form method="POST">

                    <!-- Fulfillment -->
                    <h4 class="text-white mb-3">1. Fulfillment Method</h4>
                    <div class="mb-4">
                        <div class="btn-group w-100" role="group">
                            <input type="radio" class="btn-check" name="delivery_option" id="pickup" value="Pickup" checked
                                onchange="toggleDelivery()">
                            <label class="btn btn-outline-secondary py-3" for="pickup">
                                <i class="bi bi-shop h4 d-block"></i> Store Pickup
                            </label>

                            <input type="radio" class="btn-check" name="delivery_option" id="delivery" value="Delivery"
                                onchange="toggleDelivery()">
                            <label class="btn btn-outline-secondary py-3" for="delivery">
                                <i class="bi bi-truck h4 d-block"></i> Delivery
                            </label>
                        </div>
                    </div>

                    <!-- Delivery Details (Hidden by default) -->
                    <div id="deliveryDetails" class="mb-4 p-3 border border-secondary rounded bg-dark bg-opacity-50"
                        style="display:none;">
                        <h5 class="text-white mb-3">Delivery Information</h5>
                        <div class="mb-3">
                            <label class="form-label text-white">Receiver Name</label>
                            <input type="text" name="receiver_name" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-white">Using Contact Number</label>
                            <input type="text" name="contact_phone" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-white">Full Address</label>
                            <textarea name="delivery_address" class="form-control" rows="3"></textarea>
                        </div>
                    </div>

                    <!-- Payment -->
                    <h4 class="text-white mb-3">2. Payment Method</h4>
                    <div class="mb-4">
                        <div class="form-check card-custom p-3 border-secondary mb-2">
                            <input class="form-check-input ms-1" type="radio" name="payment_method" id="qr" value="QR"
                                checked>
                            <label class="form-check-label ms-2 text-white" for="qr">
                                <i class="bi bi-qr-code-scan"></i> QR Pay
                            </label>
                        </div>
                        <div class="form-check card-custom p-3 border-secondary">
                            <input class="form-check-input ms-1" type="radio" name="payment_method" id="card" value="Card">
                            <label class="form-check-label ms-2 text-white" for="card">
                                <i class="bi bi-credit-card"></i> Credit Card
                            </label>
                        </div>
                    </div>

                    <hr class="border-secondary my-4">

                    <button type="submit" class="btn btn-primary w-100 py-3 fw-bold rounded-pill">Pay
                        <?php echo format_myr($total); ?></button>
                </form>
            </div>
        </div>
    </div>
<?php endif; ?>

<script>
    function toggleDelivery() {
        const isDelivery = document.getElementById('delivery').checked;
        const details = document.getElementById('deliveryDetails');

        if (isDelivery) {
            details.style.display = 'block';
            // Set required attributes
            details.querySelectorAll('input, textarea').forEach(el => el.required = true);
        } else {
            details.style.display = 'none';
            // Remove required
            details.querySelectorAll('input, textarea').forEach(el => el.required = false);
        }
    }
</script>

<?php include '../includes/footer.php'; ?>