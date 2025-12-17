<?php
require_once '../config/db.php';
include 'includes/admin-header.php';

$message = '';
$messageType = '';
define('MAX_FILE_SIZE', 3 * 1024 * 1024);
define('UPLOAD_DIR', '../assets/uploads/categories/');

// Handle Image Upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload_image'])) {
    $category_id = intval($_POST['category_id']);
    $title = trim($_POST['title']);

    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['image']['tmp_name'];
        $fileName = $_FILES['image']['name'];
        $fileSize = $_FILES['image']['size'];

        $fileNameCmps = explode(".", $fileName);
        $fileExtension = strtolower(end($fileNameCmps));
        $allowedfileExtensions = array('jpg', 'jpeg', 'png', 'webp');

        if (in_array($fileExtension, $allowedfileExtensions)) {
            if ($fileSize <= MAX_FILE_SIZE) {
                $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
                if (!is_dir(UPLOAD_DIR)) {
                    mkdir(UPLOAD_DIR, 0777, true);
                }

                $dest_path = UPLOAD_DIR . $newFileName;
                $db_path = 'assets/uploads/categories/' . $newFileName;

                if (move_uploaded_file($fileTmpPath, $dest_path)) {
                    $stmt = $conn->prepare("INSERT INTO images (category_id, title, image_path) VALUES (?, ?, ?)");
                    $stmt->bind_param("iss", $category_id, $title, $db_path);
                    if ($stmt->execute()) {
                        $message = "Image uploaded successfully!";
                        $messageType = "success";
                    } else {
                        $message = "Database error.";
                        $messageType = "error";
                    }
                } else {
                    $message = "Error moving file.";
                    $messageType = "error";
                }
            } else {
                $message = "File too large (>3MB).";
                $messageType = "error";
            }
        } else {
            $message = "Invalid format.";
            $messageType = "error";
        }
    } else {
        $message = "Select a file.";
        $messageType = "error";
    }
}

// Handle Delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_image'])) {
    $id = intval($_POST['image_id']);
    $stmt = $conn->prepare("SELECT image_path FROM images WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res->num_rows > 0) {
        $row = $res->fetch_assoc();
        $path = '../' . $row['image_path'];
        $del = $conn->prepare("DELETE FROM images WHERE id = ?");
        $del->bind_param("i", $id);
        if ($del->execute()) {
            if (file_exists($path))
                unlink($path);
            $message = "Deleted successfully.";
            $messageType = "success";
        }
    }
}

$categories = $conn->query("SELECT * FROM categories ORDER BY name ASC");
$sql = "SELECT i.*, c.name as category_name FROM images i JOIN categories c ON i.category_id = c.id ORDER BY i.created_at DESC";
$images = $conn->query($sql);
?>

<div class="flex justify-between items-center mb-8">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Gallery Images</h2>
        <p class="text-gray-500 text-sm">Upload and manage visual content.</p>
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
    <!-- Upload Form -->
    <div class="lg:col-span-1">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 sticky top-24">
            <h3 class="text-lg font-bold mb-4 text-gray-800 border-b border-gray-100 pb-2">Upload Photo</h3>
            <form method="POST" action="" enctype="multipart/form-data" class="space-y-4">
                <div>
                    <label class="block text-gray-700 text-xs font-bold uppercase tracking-wide mb-2">Category</label>
                    <select name="category_id"
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500"
                        required>
                        <option value="">Select...</option>
                        <?php
                        $categories->data_seek(0);
                        while ($cat = $categories->fetch_assoc()): ?>
                            <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div>
                    <label class="block text-gray-700 text-xs font-bold uppercase tracking-wide mb-2">Title <span
                            class="text-gray-400 font-normal">(Optional)</span></label>
                    <input type="text" name="title"
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500"
                        placeholder="Image Title">
                </div>

                <div>
                    <label class="block text-gray-700 text-xs font-bold uppercase tracking-wide mb-2">File</label>
                    <label
                        class="flex flex-col items-center px-4 py-6 bg-gray-50 text-blue rounded-lg shadow-sm tracking-wide border border-dashed border-gray-300 cursor-pointer hover:bg-gray-100 hover:border-teal-400 transition-colors">
                        <svg class="w-8 h-8 text-teal-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12">
                            </path>
                        </svg>
                        <span class="mt-2 text-sm text-gray-600 leading-normal">Select a file</span>
                        <input type='file' name="image" class="hidden" accept=".jpg,.jpeg,.png,.webp" required />
                    </label>
                    <p class="text-xs text-gray-400 mt-2 text-center">JPG, PNG, WEBP (Max 3MB)</p>
                </div>

                <button type="submit" name="upload_image"
                    class="w-full bg-teal-600 text-white font-semibold py-3 px-4 rounded-lg hover:bg-teal-700 transition shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                    Upload Now
                </button>
            </form>
        </div>
    </div>

    <!-- Gallery Grid -->
    <div class="lg:col-span-2">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <h3 class="text-lg font-bold mb-4 text-gray-800">Library</h3>

            <?php if ($images->num_rows > 0): ?>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                    <?php while ($img = $images->fetch_assoc()): ?>
                        <div class="group relative aspect-square bg-gray-200 rounded-lg overflow-hidden border border-gray-200">
                            <img src="../<?php echo htmlspecialchars($img['image_path']); ?>"
                                alt="<?php echo htmlspecialchars($img['title']); ?>"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">

                            <!-- Overlay -->
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-3">
                                <p class="text-xs text-teal-300 font-bold uppercase truncate">
                                    <?php echo htmlspecialchars($img['category_name']); ?></p>
                                <p class="text-white text-sm font-medium truncate mb-2">
                                    <?php echo htmlspecialchars($img['title'] ?: 'Untitled'); ?></p>

                                <form method="POST" onsubmit="return confirm('Delete this image?');">
                                    <input type="hidden" name="image_id" value="<?php echo $img['id']; ?>">
                                    <button type="submit" name="delete_image"
                                        class="w-full bg-red-600/90 hover:bg-red-600 text-white text-xs py-1.5 rounded backdrop-blur-sm transition">Delete</button>
                                </form>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="text-center py-12 bg-gray-50 rounded-lg border-2 border-dashed border-gray-200">
                    <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                        </path>
                    </svg>
                    <p class="text-gray-500">No images uploaded yet.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/admin-footer.php'; ?>