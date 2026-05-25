<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = :id");
$stmt->execute(['id' => $id]);
$post = $stmt->fetch();

if (!$post) {
    header('Location: posts.php');
    exit;
}

$categories = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $content = $_POST['content'] ?? '';
    $category_id = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
    $status = $_POST['status'] ?? 'draft';

    if (empty($title)) {
        $error = 'Title is required.';
    } elseif (empty($content)) {
        $error = 'Content is required.';
    } else {
        $slug = slugify($title);

        $stmtCheck = $pdo->prepare("SELECT COUNT(*) FROM posts WHERE slug = :slug AND id != :id");
        $stmtCheck->execute(['slug' => $slug, 'id' => $id]);
        $count = $stmtCheck->fetchColumn();
        if ($count > 0) {
            $slug .= '-' . time();
        }

        $imagePath = $post['image'];
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            $maxSize = 5 * 1024 * 1024;

            if (!in_array($_FILES['image']['type'], $allowedTypes)) {
                $error = 'Only JPG, PNG, GIF & WEBP images are allowed.';
            } elseif ($_FILES['image']['size'] > $maxSize) {
                $error = 'Image size must be less than 5MB.';
            } else {
                if ($post['image'] && file_exists(__DIR__ . '/../' . $post['image'])) {
                    unlink(__DIR__ . '/../' . $post['image']);
                }
                $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $filename = 'post-' . time() . '-' . uniqid() . '.' . $ext;
                $uploadDir = __DIR__ . '/../assets/images/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }
                $uploadPath = $uploadDir . $filename;
                if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
                    $imagePath = 'assets/images/' . $filename;
                } else {
                    $error = 'Failed to upload image.';
                }
            }
        }

        if (empty($error)) {
            $stmt = $pdo->prepare("UPDATE posts SET title = :title, slug = :slug, content = :content, image = :image, category_id = :category_id, status = :status WHERE id = :id");
            $stmt->execute([
                'title' => $title,
                'slug' => $slug,
                'content' => $content,
                'image' => $imagePath,
                'category_id' => $category_id,
                'status' => $status,
                'id' => $id
            ]);
            $_SESSION['message'] = 'Post updated successfully!';
            header('Location: posts.php');
            exit;
        }
    }
}

$pageTitle = 'Edit Post';
include __DIR__ . '/../includes/header.php';
?>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Edit Post</h1>
            <p class="text-gray-500 mt-1">Editing: <?php echo htmlspecialchars($post['title']); ?></p>
        </div>
        <a href="posts.php" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition">
            <i class="bi bi-arrow-left me-1"></i>Back to Posts
        </a>
    </div>

    <?php if ($error): ?>
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6 flex items-center">
            <i class="bi bi-exclamation-circle me-2"></i><?php echo $error; ?>
        </div>
    <?php endif; ?>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <form method="POST" action="" enctype="multipart/form-data">
            <div class="mb-5">
                <label class="block text-sm font-medium text-gray-700 mb-2">Post Title <span class="text-red-500">*</span></label>
                <input type="text" name="title" id="title" required value="<?php echo htmlspecialchars($post['title']); ?>"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition"
                    placeholder="Enter post title">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Category</label>
                    <select name="category_id" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition">
                        <option value="">-- Select Category --</option>
                        <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>" <?php echo $post['category_id'] == $cat['id'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($cat['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                    <select name="status" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition">
                        <option value="draft" <?php echo $post['status'] === 'draft' ? 'selected' : ''; ?>>Draft</option>
                        <option value="published" <?php echo $post['status'] === 'published' ? 'selected' : ''; ?>>Published</option>
                    </select>
                </div>
            </div>

            <div class="mb-5">
                <label class="block text-sm font-medium text-gray-700 mb-2">Featured Image</label>
                <?php if ($post['image']): ?>
                <div class="mb-3">
                    <img src="<?php echo getBaseUrl() . '/' . htmlspecialchars($post['image']); ?>" alt="Current image" class="w-full max-h-48 object-cover rounded-lg">
                    <p class="text-xs text-gray-400 mt-1">Current image</p>
                </div>
                <?php endif; ?>
                <div class="border-2 border-dashed border-gray-300 rounded-lg p-8 text-center hover:border-indigo-400 transition cursor-pointer" onclick="document.getElementById('image').click()">
                    <i class="bi bi-cloud-arrow-up text-4xl text-gray-300 block mb-2"></i>
                    <p class="text-sm text-gray-500">Click to change featured image</p>
                    <p class="text-xs text-gray-400 mt-1">JPG, PNG, GIF, WEBP (max 5MB)</p>
                    <input type="file" name="image" id="image" accept="image/*" class="hidden" onchange="previewImage(event)">
                </div>
                <div id="imagePreview" class="mt-3 hidden">
                    <img src="" alt="Preview" class="w-full max-h-64 object-cover rounded-lg">
                </div>
            </div>

            <div class="mb-5">
                <label class="block text-sm font-medium text-gray-700 mb-2">Content <span class="text-red-500">*</span></label>
                <textarea name="content" id="content" rows="15" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition"><?php echo htmlspecialchars($post['content']); ?></textarea>
            </div>

            <div class="flex items-center justify-end space-x-3 pt-4 border-t border-gray-200">
                <a href="posts.php" class="px-6 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition">Cancel</a>
                <button type="submit" class="px-6 py-2.5 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition shadow-sm">
                    <i class="bi bi-check-lg me-1"></i>Update Post
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function previewImage(event) {
    const preview = document.getElementById('imagePreview');
    const img = preview.querySelector('img');
    img.src = URL.createObjectURL(event.target.files[0]);
    preview.classList.remove('hidden');
}
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
