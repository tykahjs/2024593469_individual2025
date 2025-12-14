<?php
require_once '../includes/functions.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_login();
include '../includes/header.php';
$user = get_user_data($conn, $_SESSION['user_id']);

// Default National Prices
$ron95_price = 2.64;
$ron95_subsidized = 1.99;
$ron97_price = 3.27;
$diesel_price = 3.06;

$receipt_data = null;
$err = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['fuel_type'])) {
    $type = $_POST['fuel_type'];
    $liters = floatval($_POST['liters']);
    $payment_method = $_POST['payment_method']; // Capture Payment Method

    // BUDI95 Logic
    $is_subsidy = false;
    if ($type == 'ron95' && isset($_POST['budi_check']) && !empty($_POST['ic_number'])) {
        $is_subsidy = true;
    }

    // Calculate Price
    $price_per_liter = 0;
    $fuel_name = '';

    if ($type == 'ron95') {
        $price_per_liter = $is_subsidy ? $ron95_subsidized : $ron95_price;
        $fuel_name = 'RON95 ' . ($is_subsidy ? '(Subsidy)' : '(Market)');
    } elseif ($type == 'ron97') {
        $price_per_liter = $ron97_price;
        $fuel_name = 'RON97';
    } elseif ($type == 'diesel') {
        $price_per_liter = $diesel_price;
        $fuel_name = 'Diesel';
    }

    $total = $liters * $price_per_liter;
    $points = floor($total);
    $order_ref = 'FUEL' . date('YmdHis');

    // Insert Order
    $stmt = $conn->prepare("INSERT INTO orders (user_id, order_ref, type, total_amount, payment_method, status, points_earned) VALUES (?, ?, 'fuel', ?, ?, 'Completed', ?)");
    $stmt->bind_param("isdsi", $user['id'], $order_ref, $total, $payment_method, $points);

    if ($stmt->execute()) {
        $order_id = $stmt->insert_id;
        $stmt_item = $conn->prepare("INSERT INTO order_items (order_id, product_name, quantity, price) VALUES (?, ?, 1, ?)");
        $stmt_item->bind_param("isd", $order_id, $fuel_name, $total);
        $stmt_item->execute();

        $conn->query("UPDATE users SET points = points + $points WHERE id = " . $user['id']);

        // Prepare Receipt Data
        $receipt_data = [
            'ref' => $order_ref,
            'date' => date('d M Y, H:i'),
            'item' => $fuel_name,
            'amount' => format_myr($total),
            'points' => $points,
            'method' => $payment_method
        ];
    } else {
        $err = "Transaction failed.";
    }
}
?>

<div class="row">
    <div class="col-md-12 mb-4">
        <h2 class="text-white">Digital Refueling</h2>
        <p class="text-muted">Select fuel, apply subsidy, and pay securely.</p>
    </div>
</div>

<div class="row d-flex justify-content-center">
    <div class="col-md-6">
        <div class="card card-custom p-4">

            <form method="POST" id="fuelForm">
                <div class="mb-4">
                    <label class="form-label text-white">Select Fuel Type</label>
                    <div class="d-grid gap-2">
                        <input type="radio" class="btn-check" name="fuel_type" id="ron95" value="ron95" checked
                            onchange="updatePrice()">
                        <label class="btn btn-outline-warning" for="ron95">
                            RON95 <br><small id="price95">RM <?php echo number_format($ron95_price, 2); ?>/L</small>
                        </label>

                        <input type="radio" class="btn-check" name="fuel_type" id="ron97" value="ron97"
                            onchange="updatePrice()">
                        <label class="btn btn-outline-success" for="ron97">
                            RON97 <br><small>RM <?php echo number_format($ron97_price, 2); ?>/L</small>
                        </label>

                        <input type="radio" class="btn-check" name="fuel_type" id="diesel" value="diesel"
                            onchange="updatePrice()">
                        <label class="btn btn-outline-secondary" for="diesel">
                            Diesel <br><small>RM <?php echo number_format($diesel_price, 2); ?>/L</small>
                        </label>
                    </div>
                </div>

                <div id="budiSection" class="mb-4 p-3 border border-secondary rounded bg-dark bg-opacity-50">
                    <div class="form-check form-switch mb-2">
                        <input class="form-check-input" type="checkbox" id="budiToggle" name="budi_check"
                            onchange="toggleBudi()">
                        <label class="form-check-label text-white" for="budiToggle">Apply BUDI95 Subsidy?</label>
                    </div>
                    <div id="icInputDiv" class="mt-2" style="display:none;">
                        <input type="text" name="ic_number" class="form-control" placeholder="Enter IC Number">
                        <small class="text-info">* Subsidy Price: RM 1.99/L</small>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-6">
                        <label class="form-label text-white">Liters</label>
                        <input type="number" name="liters" id="liters" class="form-control" step="0.1" min="1"
                            value="10" oninput="updateTotal()">
                    </div>
                    <div class="col-6">
                        <label class="form-label text-white">Payment Method</label>
                        <select name="payment_method" class="form-select">
                            <option value="Credit Card">Credit/Debit Card</option>
                            <option value="E-Wallet">Touch 'n Go eWallet</option>
                            <option value="Cash">Cash at Counter</option>
                        </select>
                    </div>
                </div>

                <h3 class="text-end text-accent mb-4" id="totalDisplay">RM 0.00</h3>

                <button type="submit" class="btn btn-primary w-100 py-3 fw-bold">Pay & Refuel</button>
            </form>
        </div>
    </div>
</div>

<!-- Receipt Modal -->
<?php if ($receipt_data): ?>
    <div class="modal fade show" id="receiptModal" style="display:block; background: rgba(0,0,0,0.8);">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content card-custom border-2 border-primary">
                <div class="modal-header border-secondary">
                    <h5 class="modal-title text-white"><i class="bi bi-check-circle-fill text-success"></i> Transaction
                        Successful</h5>
                    <button type="button" class="btn-close btn-close-white" onclick="closeModal()"></button>
                </div>
                <div class="modal-body text-center font-monospace">
                    <h3 class="fw-bold mb-1">STRATOS</h3>
                    <p class="small text-muted mb-4">Official E-Receipt</p>

                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Ref:</span>
                        <span class="text-white"><?php echo $receipt_data['ref']; ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Date:</span>
                        <span class="text-white"><?php echo $receipt_data['date']; ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Payment:</span>
                        <span class="text-white"><?php echo $receipt_data['method']; ?></span>
                    </div>
                    <hr class="border-secondary">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-white"><?php echo $receipt_data['item']; ?></span>
                        <span class="text-white"><?php echo $receipt_data['amount']; ?></span>
                    </div>
                    <hr class="border-secondary">
                    <div class="d-flex justify-content-between mb-4">
                        <span class="h5 text-white">TOTAL</span>
                        <span class="h5 text-accent"><?php echo $receipt_data['amount']; ?></span>
                    </div>

                    <div class="alert alert-success bg-opacity-25 bg-success text-white border-0 py-2">
                        Earned <strong><?php echo $receipt_data['points']; ?></strong> Points!
                    </div>
                </div>
                <div class="modal-footer border-secondary justify-content-center">
                    <button type="button" class="btn btn-primary px-5" onclick="closeModal()">Close</button>
                </div>
            </div>
        </div>
    </div>
    <script>
        function closeModal() {
            document.getElementById('receiptModal').style.display = 'none';
            window.location.href = 'fuel.php'; // Refresh to clear form
        }
    </script>
<?php endif; ?>

<script>
    const price95_market = <?php echo $ron95_price; ?>;
    const price95_budi = <?php echo $ron95_subsidized; ?>;
    const price97 = <?php echo $ron97_price; ?>;
    const priceDiesel = <?php echo $diesel_price; ?>;

    function toggleBudi() {
        const isChecked = document.getElementById('budiToggle').checked;
        document.getElementById('icInputDiv').style.display = isChecked ? 'block' : 'none';
        const label = document.getElementById('price95');
        label.innerText = isChecked ? 'RM ' + price95_budi.toFixed(2) + '/L' : 'RM ' + price95_market.toFixed(2) + '/L';
        updateTotal();
    }

    function updatePrice() {
        const is95 = document.getElementById('ron95').checked;
        document.getElementById('budiSection').style.display = is95 ? 'block' : 'none';
        updateTotal();
    }

    function updateTotal() {
        let price = 0;
        if (document.getElementById('ron95').checked) {
            price = document.getElementById('budiToggle').checked ? price95_budi : price95_market;
        } else if (document.getElementById('ron97').checked) {
            price = price97;
        } else {
            price = priceDiesel;
        }
        const liters = parseFloat(document.getElementById('liters').value) || 0;
        document.getElementById('totalDisplay').innerText = 'RM ' + (liters * price).toFixed(2);
    }
    updatePrice();
</script>

<?php include '../includes/footer.php'; ?>