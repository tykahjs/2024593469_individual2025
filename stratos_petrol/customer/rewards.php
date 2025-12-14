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

// Fetch Rewards from db
$result = $conn->query("SELECT * FROM rewards");
$rewards = [];
while ($row = $result->fetch_assoc()) {
    $rewards[] = $row;
}

// Handle Redemption
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['reward_id'])) {
    $rid = $_POST['reward_id'];
    $cost = intval($_POST['cost']);
    $rname = $_POST['reward_name'];

    if ($points >= $cost) {
        $stmt = $conn->prepare("INSERT INTO redemptions (user_id, reward_name, points_spent) VALUES (?, ?, ?)");
        $stmt->bind_param("isi", $user_id, $rname, $cost);
        if ($stmt->execute()) {
            // Deduct Points
            $conn->query("UPDATE users SET points = points - $cost WHERE id = $user_id");
            echo "<script>alert('Redeemed: $rname'); window.location='rewards.php';</script>";
        }
    } else {
        echo "<script>alert('Insufficient Points');</script>";
    }
}
?>

<div class="row mb-5 text-center">
    <div class="col-md-8 mx-auto">
        <h1 class="display-3 fw-bold text-warning"><?php echo $points; ?></h1>
        <p class="text-muted text-uppercase letter-spacing-2">Current Points Balance</p>
    </div>
</div>

<h3 class="text-white mb-4">Rewards Catalog</h3>

<div class="row g-4">
    <?php foreach ($rewards as $reward): ?>
        <div class="col-md-4">
            <div class="card card-custom p-3 text-center h-100">
                <h5 class="text-white mt-3"><?php echo htmlspecialchars($reward['name']); ?></h5>
                <div class="display-6 text-warning mb-3"><?php echo $reward['points_cost']; ?> pts</div>

                <form method="POST" class="mt-auto">
                    <input type="hidden" name="reward_id" value="<?php echo $reward['id']; ?>">
                    <input type="hidden" name="cost" value="<?php echo $reward['points_cost']; ?>">
                    <input type="hidden" name="reward_name" value="<?php echo $reward['name']; ?>">

                    <button type="submit" class="btn btn-outline-danger w-100" <?php echo $points < $reward['points_cost'] ? 'disabled' : ''; ?>>
                        Redeem
                    </button>
                </form>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php include '../includes/footer.php'; ?>