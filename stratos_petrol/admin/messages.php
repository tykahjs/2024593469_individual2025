<?php
require_once '../includes/functions.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_admin();
include '../includes/header.php';

// Handle Reply (Simulation)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['msg_id'];
    $reply = $_POST['reply'];

    $stmt = $conn->prepare("UPDATE contact_messages SET reply = ?, status = 'Replied' WHERE id = ?");
    $stmt->bind_param("si", $reply, $id);
    $stmt->execute();
}

$result = $conn->query("SELECT * FROM contact_messages ORDER BY created_at DESC");
?>

<div class="row mb-4">
    <div class="col-12">
        <h2 class="text-white">Customer Messages</h2>
    </div>
</div>

<div class="row">
    <?php while ($row = $result->fetch_assoc()): ?>
        <div class="col-md-6 mb-4">
            <div class="card card-custom p-3 h-100">
                <div class="d-flex justify-content-between mb-2">
                    <h5 class="text-white mb-0"><?php echo htmlspecialchars($row['name']); ?></h5>
                    <?php if ($row['status'] == 'New'): ?>
                        <span class="badge bg-danger">New</span>
                    <?php else: ?>
                        <span class="badge bg-success">Replied</span>
                    <?php endif; ?>
                </div>
                <div class="small text-muted mb-3">
                    <i class="bi bi-clock"></i> <?php echo date('d M Y, H:i', strtotime($row['created_at'])); ?><br>
                    <i class="bi bi-envelope"></i> <?php echo htmlspecialchars($row['email']); ?>
                </div>

                <h6 class="text-accent"><?php echo htmlspecialchars($row['subject']); ?></h6>
                <p class="text-white-50 p-2 bg-black bg-opacity-25 rounded">
                    <?php echo nl2br(htmlspecialchars($row['message'])); ?>
                </p>

                <?php if ($row['status'] == 'New'): ?>
                    <hr class="border-secondary">
                    <form method="POST">
                        <input type="hidden" name="msg_id" value="<?php echo $row['id']; ?>">
                        <div class="input-group">
                            <input type="text" name="reply" class="form-control bg-dark text-white border-secondary"
                                placeholder="Type quick reply...">
                            <button class="btn btn-primary">Send</button>
                        </div>
                    </form>
                <?php else: ?>
                    <div class="alert alert-success py-2 px-3 small mb-0 border-0 bg-opacity-25 bg-success text-white">
                        <strong>Replied:</strong> <?php echo htmlspecialchars($row['reply']); ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php endwhile; ?>

    <?php if ($result->num_rows === 0): ?>
        <div class="col-12 text-center text-muted">No messages found.</div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>