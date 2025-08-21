<?php
$admin_page_title = 'Products';
include 'common/header.php';

// AJAX Handler for products
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_SERVER['HTTP_X_REQUESTED_WITH'])) {
    header('Content-Type: application/json');
    $response = ['success' => false, 'message' => 'Invalid Request'];

    // ADD / EDIT PRODUCT
    if (isset($_POST['action']) && ($_POST['action'] === 'add' || $_POST['action'] === 'edit')) {
        $name = trim($_POST['name']);
        $cat_id = intval($_POST['cat_id']);
        $description = trim($_POST['description']);
        $price = floatval($_POST['price']);
        $stock = intval($_POST['stock']);
        $prod_id = isset($_POST['id']) ? intval($_POST['id']) : 0;
        $image_name = $_POST['existing_image'] ?? '';

        if (empty($name) || $cat_id <= 0 || $price <= 0) {
            $response['message'] = 'Name, category, and price are required.';
            echo json_encode($response); exit();
        }

        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $target_dir = __DIR__ . "/../uploads/products/";
            $image_name = uniqid() . basename($_FILES["image"]["name"]);
            if (!move_uploaded_file($_FILES["image"]["tmp_name"], $target_dir . $image_name)) {
                $response['message'] = 'Image upload failed.'; echo json_encode($response); exit();
            }
        }

        if ($_POST['action'] === 'add') {
            $stmt = $conn->prepare("INSERT INTO products (cat_id, name, description, price, stock, image) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("issdis", $cat_id, $name, $description, $price, $stock, $image_name);
        } else { // Edit
            $stmt = $conn->prepare("UPDATE products SET cat_id=?, name=?, description=?, price=?, stock=?, image=? WHERE id=?");
            $stmt->bind_param("issdisi", $cat_id, $name, $description, $price, $stock, $image_name, $prod_id);
        }

        if ($stmt->execute()) {
            $response = ['success' => true, 'message' => 'Product saved successfully!'];
        } else {
            $response['message'] = 'Database error: ' . $stmt->error;
        }
    }

    // DELETE PRODUCT
    if(isset($_POST['action']) && $_POST['action'] === 'delete'){
        $prod_id = intval($_POST['id']);
        $stmt = $conn->prepare("DELETE FROM products WHERE id=?");
        $stmt->bind_param("i", $prod_id);
        if($stmt->execute()){
            $response = ['success' => true, 'message' => 'Product deleted.'];
        }
    }

    echo json_encode($response);
    exit();
}

// Fetch categories for dropdown and products for list
$categories_result = $conn->query("SELECT * FROM categories ORDER BY name ASC");
$products_result = $conn->query("SELECT p.*, c.name as category_name FROM products p JOIN categories c ON p.cat_id = c.id ORDER BY p.created_at DESC");
?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Add/Edit Product Form -->
    <div class="lg:col-span-1 bg-white p-6 rounded-lg shadow-md">
        <h2 id="form-title" class="text-xl font-bold mb-4">Add New Product</h2>
        <form id="product-form" enctype="multipart/form-data" class="space-y-4">
            <input type="hidden" name="id" id="prod-id">
            <input type="hidden" name="action" id="prod-action" value="add">
            <input type="hidden" name="existing_image" id="existing-image">
            <div>
                <label class="font-medium">Product Name</label>
                <input type="text" name="name" id="prod-name" required class="w-full mt-1 input-style">
            </div>
            <div>
                <label class="font-medium">Category</label>
                <select name="cat_id" id="prod-cat" required class="w-full mt-1 input-style">
                    <option value="">Select Category</option>
                    <?php while($cat = $categories_result->fetch_assoc()): ?>
                        <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div>
                <label class="font-medium">Price (₹)</label>
                <input type="number" name="price" id="prod-price" required step="0.01" class="w-full mt-1 input-style">
            </div>
            <div>
                <label class="font-medium">Stock Quantity</label>
                <input type="number" name="stock" id="prod-stock" required class="w-full mt-1 input-style">
            </div>
            <div>
                <label class="font-medium">Description</label>
                <textarea name="description" id="prod-desc" rows="3" class="w-full mt-1 input-style"></textarea>
            </div>
            <div>
                <label class="font-medium">Product Image</label>
                <input type="file" name="image" id="prod-image" class="w-full mt-1 file-input-style">
                <img id="image-preview" src="" class="mt-2 h-20 rounded-md hidden">
            </div>
            <div class="flex space-x-2">
                <button type="submit" id="submit-btn" class="flex-1 btn-primary">Add Product</button>
                <button type="button" id="cancel-btn" class="flex-1 btn-secondary hidden">Cancel</button>
            </div>
        </form>
    </div>

    <!-- Product List -->
    <div class="lg:col-span-2 bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-xl font-bold mb-4">Product List</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead><tr class="border-b"><th class="p-2">Product</th><th class="p-2">Category</th><th class="p-2">Price</th><th class="p-2">Stock</th><th class="p-2">Actions</th></tr></thead>
                <tbody>
                <?php while($prod = $products_result->fetch_assoc()): ?>
                    <tr id="prod-row-<?= $prod['id'] ?>" class="border-b">
                        <td class="p-2 flex items-center"><img src="../uploads/products/<?= $prod['image'] ?>" class="w-12 h-12 mr-3 rounded-md object-cover"><span><?= htmlspecialchars($prod['name']) ?></span></td>
                        <td class="p-2"><?= htmlspecialchars($prod['category_name']) ?></td>
                        <td class="p-2">₹<?= number_format($prod['price']) ?></td>
                        <td class="p-2"><?= $prod['stock'] ?></td>
                        <td class="p-2 space-x-2">
                             <button onclick="editProduct(<?= htmlspecialchars(json_encode($prod)) ?>)" class="text-blue-500"><i class="fas fa-edit"></i></button>
                            <button onclick="deleteProduct(<?= $prod['id'] ?>)" class="text-red-500"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>.input-style{px-4 py-2 rounded-md bg-gray-100 border-transparent}.file-input-style{text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100}.btn-primary{bg-blue-600 text-white font-bold py-2 rounded-md}.btn-secondary{bg-gray-300 text-gray-800 font-bold py-2 rounded-md}</style>
<script>
// Similar JS logic as category.php for form reset, edit, delete, and submit.
const form = document.getElementById('product-form');
function editProduct(prod) {
    document.getElementById('form-title').textContent = 'Edit Product';
    document.getElementById('submit-btn').textContent = 'Update Product';
    document.getElementById('prod-action').value = 'edit';
    document.getElementById('prod-id').value = prod.id;
    document.getElementById('prod-name').value = prod.name;
    document.getElementById('prod-cat').value = prod.cat_id;
    document.getElementById('prod-price').value = prod.price;
    document.getElementById('prod-stock').value = prod.stock;
    document.getElementById('prod-desc').value = prod.description;
    document.getElementById('existing-image').value = prod.image;
    const preview = document.getElementById('image-preview');
    preview.src = `../uploads/products/${prod.image}`;
    preview.classList.remove('hidden');
    document.getElementById('cancel-btn').classList.remove('hidden');
    window.scrollTo(0, 0);
}
// Delete and Submit functions are very similar to category.php
document.getElementById('cancel-btn').addEventListener('click', () => location.reload());
async function deleteProduct(id) {
    if(!confirm('Delete this product?')) return;
    const formData = new FormData();
    formData.append('action', 'delete');
    formData.append('id', id);
    const res = await window.adminAjax('product.php', { method: 'POST', body: formData });
    if(res.success) { alert(res.message); location.reload(); } else { alert(res.message); }
}
form.addEventListener('submit', async function(e){
    e.preventDefault();
    const res = await window.adminAjax('product.php', { method: 'POST', body: new FormData(this) });
    if(res.success) { alert(res.message); location.reload(); } else { alert(res.message); }
});
</script>
<?php include 'common/bottom.php'; ?>