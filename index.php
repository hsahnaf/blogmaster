<?php
require_once __DIR__ . '/includes/db.php';

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 6;
$offset = ($page - 1) * $limit;

$totalStmt = $pdo->query("SELECT COUNT(*) FROM posts WHERE status='published'");
$totalPosts = $totalStmt->fetchColumn();
$totalPages = ceil($totalPosts / $limit);

$stmt = $pdo->prepare("SELECT p.*, c.name as category_name, c.slug as category_slug,
    (SELECT COUNT(*) FROM comments WHERE post_id = p.id AND status='approved') as comment_count
    FROM posts p
    LEFT JOIN categories c ON p.category_id = c.id
    WHERE p.status = 'published'
    ORDER BY p.created_at DESC
    LIMIT :limit OFFSET :offset");
$stmt->bindValue('limit', $limit, PDO::PARAM_INT);
$stmt->bindValue('offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$posts = $stmt->fetchAll();

$featuredPosts = $pdo->query("SELECT p.*, c.name as category_name FROM posts p LEFT JOIN categories c ON p.category_id = c.id WHERE p.status='published' ORDER BY p.created_at DESC LIMIT 3")->fetchAll();

$pageTitle = 'Home';
include __DIR__ . '/includes/header.php';
?>

<section class="relative bg-gradient-to-br from-indigo-600 via-indigo-700 to-purple-800 text-white overflow-hidden">
    <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 20% 50%, rgba(255,255,255,0.1) 0%, transparent 50%), radial-gradient(circle at 80% 20%, rgba(255,255,255,0.1) 0%, transparent 50%);"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 md:py-28">
        <div class="max-w-3xl">
            <h1 class="text-4xl md:text-6xl font-bold leading-tight mb-6">Discover Stories & Ideas</h1>
            <p class="text-lg md:text-xl text-indigo-200 mb-8 leading-relaxed">A modern blog platform built with PHP and MySQL. Explore insightful articles on technology, lifestyle, business, and more.</p>
            <div class="flex flex-wrap gap-3">
                <a href="#posts" class="px-6 py-3 bg-white text-indigo-700 font-semibold rounded-xl hover:bg-indigo-50 transition shadow-lg">
                    <i class="bi bi-arrow-down me-2"></i>Latest Posts
                </a>
                <?php
                $catStmt = $pdo->query("SELECT * FROM categories ORDER BY name ASC LIMIT 4");
                while ($cat = $catStmt->fetch()):
                ?>
                <a href="category.php?slug=<?php echo $cat['slug']; ?>" class="px-6 py-3 bg-white/10 backdrop-blur text-white font-medium rounded-xl hover:bg-white/20 transition border border-white/10">
                    <?php echo htmlspecialchars($cat['name']); ?>
                </a>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16" id="posts">
    <?php if (!empty($featuredPosts)): ?>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-16">
        <?php foreach ($featuredPosts as $i => $fp): ?>
        <a href="single.php?slug=<?php echo $fp['slug']; ?>" class="group relative rounded-xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 <?php echo $i === 0 ? 'md:col-span-2 md:row-span-2' : ''; ?>">
            <div class="aspect-w-16 aspect-h-9 <?php echo $i === 0 ? 'h-80 md:h-full' : 'h-56'; ?> bg-gray-200">
                <?php if ($fp['image']): ?>
                <img src="<?php echo getBaseUrl() . '/' . htmlspecialchars($fp['image']); ?>" alt="<?php echo htmlspecialchars($fp['title']); ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                <?php else: ?>
                <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-indigo-100 to-purple-100">
                    <i class="bi bi-image text-6xl text-indigo-300"></i>
                </div>
                <?php endif; ?>
            </div>
            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent"></div>
            <div class="absolute bottom-0 left-0 right-0 p-6">
                <?php if (!empty($fp['category_name'])): ?>
                <span class="inline-block px-3 py-1 bg-indigo-500 text-white text-xs font-semibold rounded-full mb-2"><?php echo htmlspecialchars($fp['category_name']); ?></span>
                <?php endif; ?>
                <h3 class="text-xl font-bold text-white group-hover:text-indigo-200 transition"><?php echo htmlspecialchars($fp['title']); ?></h3>
                <p class="text-sm text-gray-300 mt-1"><?php echo date('M j, Y', strtotime($fp['created_at'])); ?></p>
            </div>
        </a>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <div class="flex items-center justify-between mb-8">
        <h2 class="text-3xl font-bold text-gray-900">Latest Posts</h2>
        <div class="flex space-x-2">
            <?php
            $allCats = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();
            foreach ($allCats as $cat):
            ?>
            <a href="category.php?slug=<?php echo $cat['slug']; ?>" class="px-4 py-2 text-sm font-medium text-gray-600 bg-gray-100 rounded-full hover:bg-indigo-100 hover:text-indigo-700 transition"><?php echo htmlspecialchars($cat['name']); ?></a>
            <?php endforeach; ?>
        </div>
    </div>

    <?php if (empty($posts)): ?>
    <div class="text-center py-20">
        <i class="bi bi-journal-text text-6xl text-gray-300 block mb-4"></i>
        <h3 class="text-xl font-semibold text-gray-600 mb-2">No posts yet</h3>
        <p class="text-gray-400">Check back soon for new content!</p>
    </div>
    <?php else: ?>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <?php foreach ($posts as $post): ?>
        <article class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden hover:shadow-lg transition-all duration-300 group">
            <a href="single.php?slug=<?php echo $post['slug']; ?>" class="block">
                <div class="h-52 bg-gray-100 overflow-hidden">
                    <?php if ($post['image']): ?>
                    <img src="<?php echo getBaseUrl() . '/' . htmlspecialchars($post['image']); ?>" alt="<?php echo htmlspecialchars($post['title']); ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <?php else: ?>
                    <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-indigo-50 to-purple-50">
                        <i class="bi bi-image text-5xl text-indigo-200"></i>
                    </div>
                    <?php endif; ?>
                </div>
            </a>
            <div class="p-6">
                <div class="flex items-center space-x-2 mb-3">
                    <?php if (!empty($post['category_name'])): ?>
                    <a href="category.php?slug=<?php echo $post['category_slug']; ?>" class="text-xs font-semibold text-indigo-600 bg-indigo-50 px-2.5 py-1 rounded-full hover:bg-indigo-100 transition"><?php echo htmlspecialchars($post['category_name']); ?></a>
                    <?php endif; ?>
                    <span class="text-xs text-gray-400"><?php echo date('M j, Y', strtotime($post['created_at'])); ?></span>
                </div>
                <h3 class="text-lg font-bold text-gray-900 mb-2 group-hover:text-indigo-600 transition">
                    <a href="single.php?slug=<?php echo $post['slug']; ?>"><?php echo htmlspecialchars($post['title']); ?></a>
                </h3>
                <p class="text-sm text-gray-500 leading-relaxed mb-4"><?php echo substr(strip_tags($post['content']), 0, 150); ?>...</p>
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
                <a href="?page=<?php echo $page - 1; ?>" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition">&laquo; Previous</a>
            <?php endif; ?>
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a href="?page=<?php echo $i; ?>" class="px-4 py-2 text-sm font-medium rounded-lg transition <?php echo $i === $page ? 'bg-indigo-600 text-white' : 'text-gray-700 bg-white border border-gray-300 hover:bg-gray-50'; ?>"><?php echo $i; ?></a>
            <?php endfor; ?>
            <?php if ($page < $totalPages): ?>
                <a href="?page=<?php echo $page + 1; ?>" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition">Next &raquo;</a>
            <?php endif; ?>
        </nav>
    </div>
    <?php endif; ?>
    <?php endif; ?>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
