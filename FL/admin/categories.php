<?php
require_once '../config/db.php';
include 'includes/admin-header.php';

$message = '';
$messageType = '';

// Handle Add Category
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_category'])) {
    $name = trim($_POST['name']);

    if (!empty($name)) {
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));

        $stmt = $conn->prepare("INSERT INTO categories (name, slug) VALUES (?, ?)");
        $stmt->bind_param("ss", $name, $slug);

        try {
            if ($stmt->execute()) {
                $message = "Category added successfully!";
                $messageType = "success";
            }
        } catch (mysqli_sql_exception $e) {
            $message = "Error: Category already exists or invalid name.";
            $messageType = "error";
        }
    } else {
        $message = "Category name cannot be empty.";
        $messageType = "error";
    }
}

// Handle Delete Category
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_category'])) {
    $id = intval($_POST['category_id']);
    if ($id) {
        $stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            $message = "Category deleted successfully!";
            $messageType = "success";
        } else {
            $message = "Error deleting category.";
            $messageType = "error";
        }
    }
}

$categories = $conn->query("SELECT * FROM categories ORDER BY created_at DESC");
?>

<div class="flex justify-between items-center mb-8">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Categories</h2>
        <p class="text-gray-500 text-sm">Manage image categories for your gallery.</p>
    </div>
</div>

<?php if ($message): ?>
    <div
        class="p-4 mb-6 rounded-lg border-l-4 <?php echo $messageType === 'success' ? 'bg-green-50 text-green-700 border-green-500' : 'bg-red-50 text-red-700 border-red-500'; ?> flex items-center shadow-sm">
        <span class="font-medium mr-2"><?php echo $messageType === 'success' ? 'Success:' : 'Error:'; ?></span>
        <?php echo htmlspecialchars($message); ?>
    </div>
<?php endif; ?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Add Category Form -->
    <div class="lg:col-span-1">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <h3 class="text-lg font-bold mb-4 text-gray-800 border-b border-gray-100 pb-2">Add New</h3>
            <form method="POST" action="">
                <div class="mb-4">
                    <label class="block text-gray-700 text-xs font-bold uppercase tracking-wide mb-2">Name</label>
                    <input type="text" name="name"
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500 transition"
                        placeholder="e.g. Statues" required>
                </div>
                <button type="submit" name="add_category"
                    class="w-full bg-slate-900 text-white font-semibold py-3 px-4 rounded-lg hover:bg-slate-800 transition shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                    Create Category
                </button>
            </form>
        </div>
    </div>

    <!-- Category List -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th
                                class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                Name</th>
                            <th
                                class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                Slug</th>
                            <th
                                class="px-6 py-4 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        <?php if ($categories->num_rows > 0): ?>
                            <?php while ($cat = $categories->fetch_assoc()): ?>
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-800">
                                        <?php echo htmlspecialchars($cat['name']); ?></td>
                                    <td
                                        class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 font-mono text-xs bg-gray-100/50 inline-block rounded px-2 py-1 mt-2">
                                        <?php echo htmlspecialchars($cat['slug']); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <form method="POST"
                                            onsubmit="return confirm('Are you sure? All images in this category will also be deleted.');"
                                            class="inline">
                                            <input type="hidden" name="category_id" value="<?php echo $cat['id']; ?>">
                                            <button type="submit" name="delete_category"
                                                class="text-red-500 hover:text-red-700 bg-red-50 hover:bg-red-100 px-3 py-1 rounded-md transition-colors">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="3" class="px-6 py-8 text-center text-gray-400">No categories found. Start by
                                    adding one.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/admin-footer.php'; ?>