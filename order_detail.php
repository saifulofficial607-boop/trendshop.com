<?php
$admin_page_title = 'Order Details';
include 'common/header.php';

if (!isset($_GET['id'])) { header("Location: order.php"); exit(); }
$order_id = intval($_GET['id']);

// AJAX handler for status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_SERVER['HTTP_X_REQUESTED_WITH'])) {
    header('Content-Type: application/json');
    $new_status = $_POST['status'];
    $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $new_status, $order_id);
    if($stmt->execute()){
        echo json_encode(['success' => true, 'message' => 'Status updated!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update status.']);
    }
    exit();
}

// Fetch order details
$stmt = $conn->prepare("SELECT o.*, u.name, u.email, u.phone FROM orders o JOIN users u ON o.user_id = u.id WHERE o.id = ?");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

$items_stmt = $conn->prepare("SELECT oi.*, p.name, p.image FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
$items_stmt->bind_param("i", $order_id);
$items_stmt->execute();
$items_result = $items_stmt->get_result();
?>
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-xl font-bold mb-4">Order #<?= $order_id ?> Items</h2>
        <?php while($item = $items_result->fetch_assoc()): ?>
        <div class="flex items-center border-b py-3">
            <img src="../uploads/products/<?= $item['image'] ?>" class="w-16 h-16 rounded-md object-cover">
            <div class="flex-1 ml-4">
                <p class="font-semibold"><?= htmlspecialchars($item['name']) ?></p>
                <p class="text-sm text-gray-500">Qty: <?= $item['quantity'] ?> | Price: ₹<?= number_format($item['price']) ?></p>
            </div>
            <p class="font-bold">₹<?= number_format($item['quantity'] * $item['price']) ?></p>
        </div>
        <?php endwhile; ?>
        <div class="text-right mt-4">
            <p class="text-lg">Total Amount: <span class="font-bold text-xl text-blue-600">₹<?= number_format($order['total_amount']) ?></span></p>
        </div>
    </div>
    <div class="lg:col-span-1 bg-white p-6 rounded-lg shadow-md space-y-4">
        <h2 class="text-xl font-bold">Customer & Status</h2>
        <div>
            <p class="font-semibold"><?= htmlspecialchars($order['name']) ?></p>
            <p class="text-sm text-gray-600"><?= htmlspecialchars($order['email']) ?></p>
            <p class="text-sm text-gray-600"><?= htmlspecialchars($order['phone']) ?></p>
        </div>
        <div class="border-t pt-4">
            <h3 class="font-semibold">Shipping Address</h3>
            <p class="text-sm text-gray-600"><?= nl2br(htmlspecialchars($order['shipping_address'])) ?></p>
        </div>
        <div class="border-t pt-4">
            <h3 class="font-semibold">Update Status</h3>
            <select id="status-select" class="w-full mt-1 input-style">
                <option value="Placed" <?= $order['status'] == 'Placed' ? 'selected' : '' ?>>Placed</option>
                <option value="Dispatched" <?= $order['status'] == 'Dispatched' ? 'selected' : '' ?>>Dispatched</option>
                <option value="Delivered" <?= $order['status'] == 'Delivered' ? 'selected' : '' ?>>Delivered</option>
                <option value="Cancelled" <?= $order['status'] == 'Cancelled' ? 'selected' : '' ?>>Cancelled</option>
            </select>
            <button id="update-status-btn" class="w-full mt-2 btn-primary">Update Status</button>
        </div>
    </div>
</div>
<script>
document.getElementById('update-status-btn').addEventListener('click', async () => {
    const status = document.getElementById('status-select').value;
    const formData = new FormData();
    formData.append('status', status);
    const res = await window.adminAjax('order_detail.php?id=<?= $order_id ?>', { method: 'POST', body: formData });
    alert(res.message);
    if(res.success) location.reload();
});
</script>
<?php include 'common/bottom.php'; ?>