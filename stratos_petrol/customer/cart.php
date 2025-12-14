<?php
require_once '../includes/functions.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_login();
include '../includes/header.php';

// Handle Remove / Update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['remove_id'])) {
        unset($_SESSION['cart'][$_POST['remove_id']]);
    }
}

$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
$total = 0;
?>

<div class="row mb-4">
    <div class="col-12">
        <h2 class="text-white">Shopping Cart</h2>
        <a href="shop.php" class="text-muted text-decoration-none"><i class="bi bi-arrow-left"></i> Continue
            Shopping</a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <?php if (empty($cart)): ?>
            <div class="alert alert-info bg-dark border-secondary text-white">Your cart is empty.</div>
        <?php else: ?>
            <div class="card card-custom p-0 overflow-hidden">
                <table class="table table-dark table-hover mb-0 align-middle">
                    <thead class="bg-black bg-opacity-25">
                        <tr>
                            <th class="ps-4">Product</th>
                            <th>Price</th>
                            <th>Qty</th>
                            <th>Total</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cart as $id => $item):
                            $line_total = $item['price'] * $item['qty'];
                            $total += $line_total;
                            ?>
                            <tr>
                                <?php
                                $img_path = get_product_image($item['image']);
                                ?>
                                <td class="align-middle">
                                    <div class="d-flex align-items-center">
                                        <img src="../<?php echo $img_path; ?>" width="60" height="60"
                                            class="rounded object-fit-cover me-3">
                                        <span class="fw-bold"><?php echo htmlspecialchars($item['name']); ?></span>
                                    </div>
                                </td>
                                <td><?php echo format_myr($item['price']); ?></td>
                                <td><?php echo $item['qty']; ?></td>
                                <td class="text-accent"><?php echo format_myr($line_total); ?></td>
                                <td>
                                    <form method="POST">
                                        <input type="hidden" name="remove_id" value="<?php echo $id; ?>">
                                        <button class="btn btn-sm btn-link text-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <div class="col-md-4">
        <div class="card card-custom p-4">
            <h4 class="text-white mb-3">Summary</h4>
            <div class="d-flex justify-content-between mb-3 text-muted">
                <span>Subtotal</span>
                <span><?php echo format_myr($total); ?></span>
            </div>
            <div class="d-flex justify-content-between mb-4 text-white">
                <span class="h5">Total</span>
                <span class="h5 text-accent"><?php echo format_myr($total); ?></span>
            </div>

            <?php if (!empty($cart)): ?>
                <a href="checkout.php" class="btn btn-primary w-100 py-3 fw-bold">Proceed to Checkout</a>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>