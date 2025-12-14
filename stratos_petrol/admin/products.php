<?php
require_once '../includes/functions.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_admin();
include '../includes/header.php';

// Handle Actions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        $action = $_POST['action'];

        if ($action == 'add') {
            $name = $_POST['name'];
            $price = $_POST['price'];
            $category = $_POST['category'];
            // Simple Image Handling (text for now or upload simulation)
            $image = 'assets/images/placeholder.jpg';

            $stmt = $conn->prepare("INSERT INTO products (name, price, category, image, description) VALUES (?, ?, ?, ?, '')");
            $stmt->bind_param("sdss", $name, $price, $category, $image);
            $stmt->execute();

        } elseif ($action == 'delete') {
            $id = $_POST['id'];
            $conn->query("DELETE FROM products WHERE id = $id");
        }
    }
}

// Fetch Products
$products = $conn->query("SELECT * FROM products");
?>

<div class="row mb-4">
    <div class="col-8">
        <h2 class="text-white">Product Management</h2>
    </div>
    <div class="col-4 text-end">
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addProductModal">
            <i class="bi bi-plus-lg"></i> Add Product
        </button>
    </div>
</div>

<div class="card card-custom bg-transparent border-0">
    <div class="table-responsive">
        <table class="table table-dark table-hover align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $products->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td>
                            <?php
                            $img_path = get_product_image($row['image']);
                            ?>
                            <img src="../<?php echo $img_path; ?>" width="40" height="40" class="rounded object-fit-cover">
                        </td>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><span class="badge bg-info"><?php echo $row['category']; ?></span></td>
                        <td><?php echo format_myr($row['price']); ?></td>
                        <td>
                            <form method="POST" onsubmit="return confirm('Delete?');">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addProductModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content card-custom">
            <div class="modal-header border-secondary">
                <h5 class="modal-title text-white">Add New Product</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="add">
                    <div class="mb-3">
                        <label class="form-label text-white">Product Name</label>
                        <input type="text" name="name" class="form-control bg-dark text-white border-secondary"
                            required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-white">Category</label>
                        <select name="category" class="form-select bg-dark text-white border-secondary">
                            <option value="oil">Engine Oil</option>
                            <option value="merch">Merchandise</option>
                            <option value="food">Food & Drink</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-white">Price (RM)</label>
                        <input type="number" step="0.01" name="price"
                            class="form-control bg-dark text-white border-secondary" required>
                    </div>
                </div>
                <div class="modal-footer border-secondary">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save Product</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>