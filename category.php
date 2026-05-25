<?php
require_once __DIR__ . '/includes/db.php';

$slug = $_GET['slug'] ?? '';

$stmt = $pdo->prepare("SELECT * FROM categories WHERE slug = :slug LIMIT 1");
$stmt->execute(['slug' => $slug]);
$category = $stmt->fetch();

if (!$category) {
    header('HTTP/1.0 404 Not Found');
    $pageTitle = 'Category Not Found';
    include __DIR__ . '/includes/header.php';
    echo '<div class="max-w-3xl mx-auto px-4 py-20 text-center"><i class="bi bi-folder-x text-6xl text-gray-300 block mb-4"></i><h1 class="text-3xl font-bold text-gray-900 mb-2">Category Not Found</h1><p class="text-gray-500 mb-6">The category you are looking for does not exist.</p><a href="index.php" class="px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">Back to Home</a></div>';
    include __DIR__ . '/includes/footer.php';
    exit;
}

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 6;
$offset = ($page - 1) * $limit;

$countStmt = $pdo->prepare("SELECT COUNT(*) FROM posts WHERE category_id = :category_id AND status = 'published'");
$countStmt->execute(['category_id' => $category['id']]);
$totalPosts = $countStmt->fetchColumn();
$totalPages = ceil($totalPosts / $limit);

$stmt = $pdo->prepare("SELECT p.*, c.name as category_name, c.slug as category_slug,
    (SELECT COUNT(*) FROM comments WHERE post_id = p.id AND status='approved') as comment_count
    FROM posts p
    LEFT JOIN categories c ON p.category_id = c.id
    WHERE p.category_id = :category_id AND p.status = 'published'
    ORDER BY p.created_at DESC
    LIMIT :limit OFFSET :offset");
$stmt->bindValue('category_id', $category['id'], PDO::PARAM_INT);
$stmt->bindValue('limit', $limit, PDO::PARAM_INT);
$stmt->bindValue('offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$posts = $stmt->fetchAll();

$pageTitle = htmlspecialchars($category['name']);
include __DIR__ . '/includes/header.php';
?>

<section class="bg-gradient-to-br from-gray-50 to-indigo-50 border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="flex items-center space-x-3 mb-2">
            <a href="index.php" class="text-sm text-indigo-600 hover:text-indigo-700">Home</a>
            <span class="text-gray-300">/</span>
            <span class="text-sm text-gray-500"><?php echo htmlspecialchars($category['name']); ?></span>
        </div>
        <div class="flex items-center space-x-4">
            <div class="w-14 h-14 rounded-xl bg-indigo-100 flex items-center justify-center">
                <i class="bi bi-folder text-2xl text-indigo-600"></i>
            </div>
            <div>
                <h1 class="text-3xl md:text-4xl font-bold text-gray-900"><?php echo htmlspecialchars($category['name']); ?></h1>
                <p class="text-gray-500 mt-1"><?php echo $totalPosts; ?> post(s) in this category</p>
            </div>
        </div>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <?php if (empty($posts)): ?>
    <div class="text-center py-20">
        <i class="bi bi-journal-text text-6xl text-gray-300 block mb-4"></i>
        <h3 class="text-xl font-semibold text-gray-600 mb-2">No posts in this category yet</h3>
        <p class="text-gray-400 mb-6">Check back soon or browse other categories.</p>
        <a href="index.php" class="px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">Browse All Posts</a>
    </div>
    <?php else: ?>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <?php foreach ($posts as $post): ?>
        <article class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden hover:shadow-lg transition-all duration-300 group">
            <a href="single.php?slug=<?php echo $post['slug']; ?>" class="block">
                <div class="h-48 bg-gray-100 overflow-hidden">
                    <?php if ($post['image']): ?>
                    <img src="<?php echo getBaseUrl() . '/' . htmlspecialchars($post['image']); ?>" alt="<?php echo htmlspecialchars($post['title']); ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <?php else: ?>
                    <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-indigo-50 to-purple-50">
                        <i class="bi bi-image text-5xl text-indigo-200"></i>
                    </div>
                    <?php endif; ?>
                </div>
            </a>
            <div class="p-5">
                <div class="flex items-center space-x-2 mb-2">
                    <span class="text-xs text-gray-400"><?php echo date('M j, Y', strtotime($post['created_at'])); ?></span>
                </div>
                <h3 class="text-lg font-bold text-gray-900 mb-2 group-hover:text-indigo-600 transition">
                    <a href="single.php?slug=<?php echo $post['slug']; ?>"><?php echo htmlspecialchars($post['title']); ?></a>
                </h3>
                <p class="text-sm text-gray-500 leading-relaxed mb-3"><?php echo substr(strip_tags($post['content']), 0, 120); ?>...</p>
                <div class="flex items-center justify-between pt-3 border-t border-gray-100">
                    <span class="text-xs text-gray-400"><i class="bi bi-chat me-1"></i><?php echo $post['comment_count']; ?> comments</span>
                    <a href="single.php?slug=<?php echo $post['slug']; ?>" class="text-sm font-medium text-indigo-600 hover:text-indigo-700">Read More <i class="bi bi-arrow-right ms-1"></i></a>
                </div>
            </div>
        </article>
        <?php endforeach; ?>
    </div>

    <?php if ($totalPages > 1): ?>
    <div class="flex justify-center mt-12">
        <nav class="flex items-center space-x-2">
            <?php if ($page > 1): ?>
                <a href="?slug=<?php echo $slug; ?>&page=<?php echo $page - 1; ?>" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition">&laquo; Previous</a>
            <?php endif; ?>
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a href="?slug=<?php echo $slug; ?>&page=<?php echo $i; ?>" class="px-4 py-2 text-sm font-medium rounded-lg transition <?php echo $i === $page ? 'bg-indigo-600 text-white' : 'text-gray-700 bg-white border border-gray-300 hover:bg-gray-50'; ?>"><?php echo $i; ?></a>
            <?php endfor; ?>
            <?php if ($page < $totalPages): ?>
                <a href="?slug=<?php echo $slug; ?>&page=<?php echo $page + 1; ?>" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition">Next &raquo;</a>
            <?php endif; ?>
        </nav>
    </div>
    <?php endif; ?>
    <?php endif; ?>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
