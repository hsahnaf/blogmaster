<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

$totalPosts = $pdo->query("SELECT COUNT(*) FROM posts")->fetchColumn();
$totalCategories = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
$totalComments = $pdo->query("SELECT COUNT(*) FROM comments")->fetchColumn();
$pendingComments = $pdo->query("SELECT COUNT(*) FROM comments WHERE status='pending'")->fetchColumn();
$publishedPosts = $pdo->query("SELECT COUNT(*) FROM posts WHERE status='published'")->fetchColumn();
$draftPosts = $pdo->query("SELECT COUNT(*) FROM posts WHERE status='draft'")->fetchColumn();

$recentPosts = $pdo->query("SELECT p.*, c.name as category_name FROM posts p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.created_at DESC LIMIT 5")->fetchAll();

$pageTitle = 'Dashboard';
include __DIR__ . '/../includes/header.php';
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Dashboard</h1>
            <p class="text-gray-500 mt-1">Welcome back, <?php echo htmlspecialchars($_SESSION['admin_username']); ?>!</p>
        </div>
        <div class="flex items-center space-x-3">
            <a href="<?php echo getBaseUrl(); ?>/index.php" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition" target="_blank">
                <i class="bi bi-eye me-1"></i>View Site
            </a>
            <a href="logout.php" class="px-4 py-2 text-sm font-medium text-red-600 bg-white border border-red-300 rounded-lg hover:bg-red-50 transition">
                <i class="bi bi-box-arrow-right me-1"></i>Logout
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Posts</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1"><?php echo $totalPosts; ?></p>
                </div>
                <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center">
                    <i class="bi bi-file-text text-2xl text-indigo-600"></i>
                </div>
            </div>
            <div class="mt-4 flex space-x-4 text-xs text-gray-500">
                <span class="flex items-center"><span class="w-2 h-2 bg-green-400 rounded-full me-1"></span><?php echo $publishedPosts; ?> Published</span>
                <span class="flex items-center"><span class="w-2 h-2 bg-yellow-400 rounded-full me-1"></span><?php echo $draftPosts; ?> Drafts</span>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Categories</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1"><?php echo $totalCategories; ?></p>
                </div>
                <div class="w-12 h-12 bg-emerald-100 rounded-xl flex items-center justify-center">
                    <i class="bi bi-folder text-2xl text-emerald-600"></i>
                </div>
            </div>
            <div class="mt-4">
                <a href="categories.php" class="text-sm text-emerald-600 hover:text-emerald-700 font-medium">Manage Categories <i class="bi bi-arrow-right ms-1"></i></a>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Comments</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1"><?php echo $totalComments; ?></p>
                </div>
                <div class="w-12 h-12 bg-amber-100 rounded-xl flex items-center justify-center">
                    <i class="bi bi-chat-dots text-2xl text-amber-600"></i>
                </div>
            </div>
            <?php if ($pendingComments > 0): ?>
            <div class="mt-4">
                <a href="comments.php" class="text-sm text-amber-600 hover:text-amber-700 font-medium"><?php echo $pendingComments; ?> pending <i class="bi bi-arrow-right ms-1"></i></a>
            </div>
            <?php endif; ?>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Quick Actions</p>
                </div>
                <div class="w-12 h-12 bg-rose-100 rounded-xl flex items-center justify-center">
                    <i class="bi bi-plus-circle text-2xl text-rose-600"></i>
                </div>
            </div>
            <div class="mt-4 space-y-2">
                <a href="add-post.php" class="block text-sm text-rose-600 hover:text-rose-700 font-medium"><i class="bi bi-pencil me-1"></i>New Post</a>
                <a href="categories.php" class="block text-sm text-rose-600 hover:text-rose-700 font-medium"><i class="bi bi-folder-plus me-1"></i>New Category</a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold text-gray-900">Recent Posts</h2>
                <a href="posts.php" class="text-sm text-indigo-600 hover:text-indigo-700 font-medium">View All <i class="bi bi-arrow-right ms-1"></i></a>
            </div>
            <div class="space-y-3">
                <?php if (empty($recentPosts)): ?>
                    <p class="text-gray-500 text-sm py-4 text-center">No posts yet.</p>
                <?php else: ?>
                    <?php foreach ($recentPosts as $post): ?>
                    <div class="flex items-center justify-between py-2 border-b border-gray-100 last:border-0">
                        <div class="flex-1 min-w-0">
                            <a href="edit-post.php?id=<?php echo $post['id']; ?>" class="text-sm font-medium text-gray-900 hover:text-indigo-600 truncate block"><?php echo htmlspecialchars($post['title']); ?></a>
                            <p class="text-xs text-gray-500 mt-0.5">
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium <?php echo $post['status'] === 'published' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800'; ?>">
                                    <?php echo ucfirst($post['status']); ?>
                                </span>
                                <span class="ms-2"><?php echo htmlspecialchars($post['category_name'] ?? 'Uncategorized'); ?></span>
                            </p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">System Info</h2>
            <div class="space-y-3">
                <div class="flex justify-between py-2 border-b border-gray-100">
                    <span class="text-sm text-gray-500">PHP Version</span>
                    <span class="text-sm font-medium text-gray-900"><?php echo phpversion(); ?></span>
                </div>
                <div class="flex justify-between py-2 border-b border-gray-100">
                    <span class="text-sm text-gray-500">Database</span>
                    <span class="text-sm font-medium text-gray-900">MySQL (blogmaster)</span>
                </div>
                <div class="flex justify-between py-2 border-b border-gray-100">
                    <span class="text-sm text-gray-500">Server</span>
                    <span class="text-sm font-medium text-gray-900"><?php echo $_SERVER['SERVER_SOFTWARE'] ?? 'N/A'; ?></span>
                </div>
                <div class="flex justify-between py-2">
                    <span class="text-sm text-gray-500">Session Status</span>
                    <span class="text-sm font-medium text-green-600">Active</span>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
