<?php
require_once '../includes/functions.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_login();

// Add to Cart Logic
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_to_cart'])) {
    $pid = $_POST['product_id'];
    $pname = $_POST['product_name'];
    $price = $_POST['product_price'];
    $img = $_POST['product_image'];

    // Initialize cart if not exists
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // Check if product already in cart
    if (isset($_SESSION['cart'][$pid])) {
        $_SESSION['cart'][$pid]['qty']++;
    } else {
        $_SESSION['cart'][$pid] = [
            'name' => $pname,
            'price' => $price,
            'image' => $img,
            'qty' => 1
        ];
    }

    // Success Message
    $msg = "Added $pname to cart!";
}

// Include Header (Outputs HTML)
include '../includes/header.php';

// Fetch Products from db
$result = $conn->query("SELECT * FROM products");
?>

<div class="row align-items-center mb-4">
    <div class="col-6">
        <h2 class="text-white">Mart</h2>
        <p class="text-muted">Essentials & Merchandise</p>
    </div>
    <div class="col-6 text-end">
        <a href="cart.php" class="btn btn-primary position-relative">
            <i class="bi bi-cart"></i> View Cart
            <?php if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0): ?>
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                    <?php echo count($_SESSION['cart']); ?>
                </span>
            <?php endif; ?>
        </a>
    </div>
</div>

<?php if (isset($msg)): ?>
    <div class="alert alert-success bg-success text-white border-0 bg-opacity-75 mb-4"><?php echo $msg; ?></div>
<?php endif; ?>

<div class="row">
    <?php while ($product = $result->fetch_assoc()): ?>
        <div class="col-md-3 mb-4">
            <div class="card card-custom h-100 border-0 shadow-sm">
                <div style="height: 180px; overflow: hidden;" class="rounded-top position-relative">
                    <?php
                    $img_path = get_product_image($product['image']);
                    ?>
                    <img src="../<?php echo $img_path; ?>" class="w-100 h-100 object-fit-contain product-img-animate"
                        onerror="this.src='../assets/images/dashboard/default.jpg'">
                </div>
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title text-white mb-1"><?php echo htmlspecialchars($product['name']); ?></h5>
                    <p class="card-text text-muted small flex-grow-1"><?php echo $product['description']; ?></p>

                    <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top border-secondary">
                        <span class="fs-5 text-accent fw-bold"><?php echo format_myr($product['price']); ?></span>

                        <form method="POST">
                            <input type="hidden" name="add_to_cart" value="1">
                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                            <input type="hidden" name="product_name"
                                value="<?php echo htmlspecialchars($product['name']); ?>">
                            <input type="hidden" name="product_price" value="<?php echo $product['price']; ?>">
                            <input type="hidden" name="product_image" value="<?php echo $product['image']; ?>">
                            <button type="submit" class="btn btn-sm btn-outline-light rounded-pill">
                                <i class="bi bi-plus-lg"></i> Add
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    <?php endwhile; ?>
</div>

<?php include '../includes/footer.php'; ?>