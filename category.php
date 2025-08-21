<?php
$admin_page_title = 'Categories';
include 'common/header.php';

// --- AJAX HANDLER ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_SERVER['HTTP_X_REQUESTED_WITH'])) {
    header('Content-Type: application/json');
    $response = ['success' => false, 'message' => 'Invalid Request'];

    // ADD / UPDATE CATEGORY
    if (isset($_POST['action']) && ($_POST['action'] === 'add' || $_POST['action'] === 'edit')) {
        $name = trim($_POST['name']);
        $cat_id = isset($_POST['id']) ? intval($_POST['id']) : 0;
        $image_name = $_POST['existing_image'] ?? '';

        if (empty($name)) {
            $response['message'] = 'Category name is required.';
            echo json_encode($response);
            exit();
        }

        // Handle file upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $target_dir = __DIR__ . "/../uploads/categories/";
            $image_name = uniqid() . basename($_FILES["image"]["name"]);
            $target_file = $target_dir . $image_name;
            if (!move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                $response['message'] = 'Failed to upload image.';
                echo json_encode($response);
                exit();
            }
        }

        if ($_POST['action'] === 'add') {
            $stmt = $conn->prepare("INSERT INTO categories (name, image) VALUES (?, ?)");
            $stmt->bind_param("ss", $name, $image_name);
            if($stmt->execute()){
                $response = ['success' => true, 'message' => 'Category added successfully!'];
            }
        } else { // Edit
            $stmt = $conn->prepare("UPDATE categories SET name=?, image=? WHERE id=?");
            $stmt->bind_param("ssi", $name, $image_name, $cat_id);
            if($stmt->execute()){
                $response = ['success' => true, 'message' => 'Category updated successfully!'];
            }
        }
    }
    
    // DELETE CATEGORY
    if(isset($_POST['action']) && $_POST['action'] === 'delete'){
        $cat_id = intval($_POST['id']);
        // Optional: Also delete image file from server
        $stmt = $conn->prepare("DELETE FROM categories WHERE id=?");
        $stmt->bind_param("i", $cat_id);
        if($stmt->execute()){
            $response = ['success' => true, 'message' => 'Category deleted.'];
        }
    }

    echo json_encode($response);
    exit();
}

// Fetch all categories for display
$categories_result = $conn->query("SELECT * FROM categories ORDER BY name ASC");
?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Add/Edit Category Form -->
    <div class="lg:col-span-1 bg-white p-6 rounded-lg shadow-md">
        <h2 id="form-title" class="text-xl font-bold mb-4">Add New Category</h2>
        <form id="category-form" enctype="multipart/form-data">
            <input type="hidden" name="id" id="cat-id">
            <input type="hidden" name="action" id="cat-action" value="add">
            <input type="hidden" name="existing_image" id="existing-image">
            <div class="space-y-4">
                <div>
                    <label for="name" class="font-medium">Category Name</label>
                    <input type="text" name="name" id="cat-name" required class="w-full mt-1 px-4 py-2 rounded-md bg-gray-100 border-transparent">
                </div>
                <div>
                    <label for="image" class="font-medium">Category Image</label>
                    <input type="file" name="image" id="cat-image" class="w-full mt-1 text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                    <img id="image-preview" src="" class="mt-2 h-20 rounded-md hidden">
                </div>
                <div class="flex space-x-2">
                    <button type="submit" id="submit-btn" class="flex-1 bg-blue-600 text-white font-bold py-2 rounded-md">Add Category</button>
                    <button type="button" id="cancel-btn" class="flex-1 bg-gray-300 text-gray-800 font-bold py-2 rounded-md hidden">Cancel</button>
                </div>
            </div>
        </form>
    </div>

    <!-- Category List -->
    <div class="lg:col-span-2 bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-xl font-bold mb-4">Existing Categories</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="border-b">
                        <th class="p-2">Image</th>
                        <th class="p-2">Name</th>
                        <th class="p-2">Actions</th>
                    </tr>
                </thead>
                <tbody id="category-table-body">
                    <?php while($cat = $categories_result->fetch_assoc()): ?>
                    <tr id="cat-row-<?= $cat['id'] ?>">
                        <td class="p-2"><img src="../uploads/categories/<?= $cat['image'] ?>" class="w-12 h-12 rounded-md object-cover"></td>
                        <td class="p-2 font-medium"><?= htmlspecialchars($cat['name']) ?></td>
                        <td class="p-2 space-x-2">
                            <button onclick="editCategory(<?= $cat['id'] ?>, '<?= htmlspecialchars(addslashes($cat['name'])) ?>', '<?= $cat['image'] ?>')" class="text-blue-500"><i class="fas fa-edit"></i></button>
                            <button onclick="deleteCategory(<?= $cat['id'] ?>)" class="text-red-500"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
const form = document.getElementById('category-form');
const formTitle = document.getElementById('form-title');
const catId = document.getElementById('cat-id');
const catName = document.getElementById('cat-name');
const catAction = document.getElementById('cat-action');
const catImage = document.getElementById('cat-image');
const existingImage = document.getElementById('existing-image');
const imagePreview = document.getElementById('image-preview');
const submitBtn = document.getElementById('submit-btn');
const cancelBtn = document.getElementById('cancel-btn');

function resetForm() {
    form.reset();
    formTitle.textContent = 'Add New Category';
    submitBtn.textContent = 'Add Category';
    catAction.value = 'add';
    catId.value = '';
    existingImage.value = '';
    imagePreview.classList.add('hidden');
    cancelBtn.classList.add('hidden');
}

cancelBtn.addEventListener('click', resetForm);

function editCategory(id, name, image) {
    formTitle.textContent = 'Edit Category';
    submitBtn.textContent = 'Update Category';
    catAction.value = 'edit';
    catId.value = id;
    catName.value = name;
    existingImage.value = image;
    imagePreview.src = `../uploads/categories/${image}`;
    imagePreview.classList.remove('hidden');
    cancelBtn.classList.remove('hidden');
    window.scrollTo(0,0);
}

async function deleteCategory(id) {
    if (!confirm('Are you sure you want to delete this category? Products in this category will not be deleted.')) return;
    const formData = new FormData();
    formData.append('action', 'delete');
    formData.append('id', id);
    const response = await window.adminAjax('category.php', { method: 'POST', body: formData });
    if (response.success) {
        alert(response.message);
        document.getElementById(`cat-row-${id}`).remove();
    } else {
        alert(response.message || 'Failed to delete.');
    }
}

form.addEventListener('submit', async function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    const response = await window.adminAjax('category.php', { method: 'POST', body: formData });
    if(response.success) {
        alert(response.message);
        location.reload();
    } else {
        alert(response.message || 'An error occurred.');
    }
});

</script>
<?php include 'common/bottom.php'; ?>