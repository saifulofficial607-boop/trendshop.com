<?php
$admin_page_title = 'Manage Users';
include 'common/header.php';

if(isset($_GET['delete_id'])){
    $user_id = intval($_GET['delete_id']);
    $conn->query("DELETE FROM users WHERE id = $user_id");
    header("Location: user.php");
    exit();
}

$users_result = $conn->query("SELECT * FROM users ORDER BY created_at DESC");
?>
<div class="bg-white p-6 rounded-lg shadow-md">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead><tr class="border-b bg-gray-50"><th class="p-3">ID</th><th class="p-3">Name</th><th class="p-3">Email</th><th class="p-3">Phone</th><th class="p-3">Joined</th><th class="p-3">Action</th></tr></thead>
            <tbody>
                <?php while($user = $users_result->fetch_assoc()): ?>
                <tr class="border-b hover:bg-gray-50">
                    <td class="p-3"><?= $user['id'] ?></td>
                    <td class="p-3"><?= htmlspecialchars($user['name']) ?></td>
                    <td class="p-3"><?= htmlspecialchars($user['email']) ?></td>
                    <td class="p-3"><?= htmlspecialchars($user['phone']) ?></td>
                    <td class="p-3"><?= date('d M Y', strtotime($user['created_at'])) ?></td>
                    <td class="p-3"><a href="?delete_id=<?= $user['id'] ?>" onclick="return confirm('Are you sure?')" class="text-red-500 font-semibold">Delete</a></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include 'common/bottom.php'; ?>