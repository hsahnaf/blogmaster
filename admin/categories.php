<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $pdo->prepare("DELETE FROM categories WHERE id = :id")->execute(['id' => $id]);
    $_SESSION['message'] = 'Category deleted successfully.';
    header('Location: categories.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $name = trim($_POST['name'] ?? '');
    if (!empty($name)) {
        $slug = slugify($name);
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM categories WHERE slug = :slug");
        $stmt->execute(['slug' => $slug]);
        if ($stmt->fetchColumn() > 0) {
            $slug .= '-' . time();
        }
        $stmt = $pdo->prepare("INSERT INTO categories (name, slug) VALUES (:name, :slug)");
        $stmt->execute(['name' => $name, 'slug' => $slug]);
        $_SESSION['message'] = 'Category added successfully.';
    }
    header('Location: categories.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit'])) {
    $id = (int)$_POST['id'];
    $name = trim($_POST['name'] ?? '');
    if (!empty($name)) {
        $slug = slugify($name);
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM categories WHERE slug = :slug AND id != :id");
        $stmt->execute(['slug' => $slug, 'id' => $id]);
        if ($stmt->fetchColumn() > 0) {
            $slug .= '-' . time();
        }
        $stmt = $pdo->prepare("UPDATE categories SET name = :name, slug = :slug WHERE id = :id");
        $stmt->execute(['name' => $name, 'slug' => $slug, 'id' => $id]);
        $_SESSION['message'] = 'Category updated successfully.';
    }
    header('Location: categories.php');
    exit;
}

$categories = $pdo->query("SELECT c.*, (SELECT COUNT(*) FROM posts WHERE category_id = c.id) as post_count FROM categories c ORDER BY c.name ASC")->fetchAll();

$pageTitle = 'Manage Categories';
include __DIR__ . '/../includes/header.php';
?>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Manage Categories</h1>
            <p class="text-gray-500 mt-1"><?php echo count($categories); ?> total category(s)</p>
        </div>
    </div>

    <?php if (isset($_SESSION['message'])): ?>
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6 flex items-center justify-between">
            <span><i class="bi bi-check-circle me-2"></i><?php echo $_SESSION['message']; ?></span>
            <button onclick="this.parentElement.remove()" class="text-green-500 hover:text-green-700"><i class="bi bi-x"></i></button>
        </div>
        <?php unset($_SESSION['message']); ?>
    <?php endif; ?>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Add New Category</h2>
            <form method="POST" action="">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Category Name</label>
                    <input type="text" name="name" required placeholder="e.g. Technology"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition">
                </div>
                <button type="submit" name="add" class="w-full px-4 py-2.5 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition shadow-sm">
                    <i class="bi bi-plus-lg me-1"></i>Add Category
                </button>
            </form>
        </div>

        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">All Categories</h2>
            </div>
            <div class="divide-y divide-gray-200">
                <?php if (empty($categories)): ?>
                <div class="px-6 py-12 text-center text-gray-500">
                    <i class="bi bi-folder text-4xl block mb-2 text-gray-300"></i>
                    No categories found.
                </div>
                <?php else: ?>
                    <?php foreach ($categories as $cat): ?>
                    <div class="px-6 py-4 flex items-center justify-between hover:bg-gray-50 transition">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 rounded-lg bg-indigo-100 flex items-center justify-center">
                                <i class="bi bi-folder text-indigo-600"></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($cat['name']); ?></p>
                                <p class="text-xs text-gray-500"><?php echo $cat['post_count']; ?> post(s) | /<?php echo htmlspecialchars($cat['slug']); ?></p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2">
                            <button onclick="openEditModal(<?php echo $cat['id']; ?>, '<?php echo htmlspecialchars(addslashes($cat['name'])); ?>')" class="p-2 text-gray-500 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <a href="?delete=<?php echo $cat['id']; ?>" class="p-2 text-gray-500 hover:text-red-600 hover:bg-red-50 rounded-lg transition" title="Delete" onclick="return confirm('Delete category \'<?php echo htmlspecialchars(addslashes($cat['name'])); ?>\'?')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div id="editModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-xl shadow-xl p-6 w-full max-w-md mx-4">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-900">Edit Category</h3>
            <button onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600"><i class="bi bi-x text-xl"></i></button>
        </div>
        <form method="POST" action="">
            <input type="hidden" name="id" id="edit-id">
            <input type="hidden" name="edit" value="1">
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Category Name</label>
                <input type="text" name="name" id="edit-name" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition">
            </div>
            <div class="flex justify-end space-x-3">
                <button type="button" onclick="closeEditModal()" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition">Update</button>
            </div>
        </form>
    </div>
</div>

<script>
function openEditModal(id, name) {
    document.getElementById('edit-id').value = id;
    document.getElementById('edit-name').value = name;
    document.getElementById('editModal').classList.remove('hidden');
    document.getElementById('editModal').classList.add('flex');
}

function closeEditModal() {
    document.getElementById('editModal').classList.add('hidden');
    document.getElementById('editModal').classList.remove('flex');
}

document.getElementById('editModal').addEventListener('click', function(e) {
    if (e.target === this) closeEditModal();
});
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
