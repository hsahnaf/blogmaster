<?php
require_once __DIR__ . '/includes/db.php';

$query = trim($_GET['q'] ?? '');

$posts = [];
$totalResults = 0;

if (!empty($query)) {
    $searchTerm = '%' . $query . '%';
    $stmt = $pdo->prepare("SELECT p.*, c.name as category_name, c.slug as category_slug,
        (SELECT COUNT(*) FROM comments WHERE post_id = p.id AND status='approved') as comment_count
        FROM posts p
        LEFT JOIN categories c ON p.category_id = c.id
        WHERE p.status = 'published' AND (p.title LIKE :query OR p.content LIKE :query2)
        ORDER BY p.created_at DESC");
    $stmt->execute(['query' => $searchTerm, 'query2' => $searchTerm]);
    $posts = $stmt->fetchAll();
    $totalResults = count($posts);
}

$pageTitle = 'Search';
include __DIR__ . '/includes/header.php';
?>

<section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="text-center mb-12">
        <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Search Blog</h1>
        <p class="text-gray-500">Find the articles you're looking for</p>
    </div>

    <form method="GET" action="" class="max-w-2xl mx-auto mb-12">
        <div class="relative">
            <input type="text" name="q" value="<?php echo htmlspecialchars($query); ?>" placeholder="Search articles..." required
                class="w-full px-6 py-4 pr-14 text-lg border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition shadow-sm">
            <button type="submit" class="absolute right-2 top-1/2 -translate-y-1/2 p-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                <i class="bi bi-search"></i>
            </button>
        </div>
    </form>

    <?php if (!empty($query)): ?>
        <div class="mb-8">
            <p class="text-gray-500">
                <?php if ($totalResults > 0): ?>
                    Found <span class="font-semibold text-gray-900"><?php echo $totalResults; ?></span> result(s) for "<span class="font-semibold text-indigo-600"><?php echo htmlspecialchars($query); ?></span>"
                <?php else: ?>
                    No results found for "<span class="font-semibold text-indigo-600"><?php echo htmlspecialchars($query); ?></span>"
                <?php endif; ?>
            </p>
        </div>

        <?php if (empty($posts)): ?>
        <div class="text-center py-16">
            <i class="bi bi-search text-6xl text-gray-300 block mb-4"></i>
            <h3 class="text-xl font-semibold text-gray-600 mb-2">No results found</h3>
            <p class="text-gray-400 mb-6">Try different keywords or browse categories.</p>
            <div class="flex flex-wrap justify-center gap-2">
                <?php
                $catStmt = $pdo->query("SELECT * FROM categories ORDER BY name ASC");
                while ($cat = $catStmt->fetch()):
                ?>
                <a href="category.php?slug=<?php echo $cat['slug']; ?>" class="px-4 py-2 text-sm font-medium text-gray-600 bg-gray-100 rounded-full hover:bg-indigo-100 hover:text-indigo-700 transition"><?php echo htmlspecialchars($cat['name']); ?></a>
                <?php endwhile; ?>
            </div>
        </div>
        <?php else: ?>
        <div class="space-y-6">
            <?php foreach ($posts as $post): ?>
            <article class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden hover:shadow-lg transition group">
                <a href="single.php?slug=<?php echo $post['slug']; ?>" class="flex flex-col md:flex-row">
                    <div class="md:w-56 h-48 md:h-auto bg-gray-100 overflow-hidden flex-shrink-0">
                        <?php if ($post['image']): ?>
                        <img src="<?php echo getBaseUrl() . '/' . htmlspecialchars($post['image']); ?>" alt="<?php echo htmlspecialchars($post['title']); ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <?php else: ?>
                        <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-indigo-50 to-purple-50">
                            <i class="bi bi-image text-4xl text-indigo-200"></i>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="p-6 flex-1">
                        <div class="flex items-center space-x-2 mb-2">
                            <?php if (!empty($post['category_name'])): ?>
                            <span class="text-xs font-semibold text-indigo-600 bg-indigo-50 px-2.5 py-1 rounded-full"><?php echo htmlspecialchars($post['category_name']); ?></span>
                            <?php endif; ?>
                            <span class="text-xs text-gray-400"><?php echo date('M j, Y', strtotime($post['created_at'])); ?></span>
                        </div>
                        <h2 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-indigo-600 transition"><?php echo htmlspecialchars($post['title']); ?></h2>
                        <p class="text-sm text-gray-500 leading-relaxed mb-3"><?php echo substr(strip_tags($post['content']), 0, 200); ?>...</p>
                        <div class="flex items-center text-sm text-gray-400">
                            <span><i class="bi bi-chat me-1"></i><?php echo $post['comment_count']; ?> comments</span>
                        </div>
                    </div>
                </a>
            </article>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    <?php else: ?>
        <div class="text-center py-16">
            <i class="bi bi-search text-6xl text-gray-300 block mb-4"></i>
            <h3 class="text-xl font-semibold text-gray-600 mb-2">Search for articles</h3>
            <p class="text-gray-400">Enter a keyword above to find relevant posts.</p>
        </div>
    <?php endif; ?>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
