<?php
require_once __DIR__ . '/includes/db.php';

$slug = $_GET['slug'] ?? '';

$stmt = $pdo->prepare("SELECT p.*, c.name as category_name, c.slug as category_slug FROM posts p LEFT JOIN categories c ON p.category_id = c.id WHERE p.slug = :slug AND p.status = 'published' LIMIT 1");
$stmt->execute(['slug' => $slug]);
$post = $stmt->fetch();

if (!$post) {
    header('HTTP/1.0 404 Not Found');
    $pageTitle = 'Post Not Found';
    include __DIR__ . '/includes/header.php';
    echo '<div class="max-w-3xl mx-auto px-4 py-20 text-center"><i class="bi bi-emoji-frown text-6xl text-gray-300 block mb-4"></i><h1 class="text-3xl font-bold text-gray-900 mb-2">Post Not Found</h1><p class="text-gray-500 mb-6">The post you are looking for does not exist.</p><a href="index.php" class="px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">Back to Home</a></div>';
    include __DIR__ . '/includes/footer.php';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_comment'])) {
    $name = trim($_POST['name'] ?? '');
    $comment = trim($_POST['comment'] ?? '');
    if (!empty($name) && !empty($comment)) {
        $stmt = $pdo->prepare("INSERT INTO comments (post_id, name, comment, status) VALUES (:post_id, :name, :comment, 'pending')");
        $stmt->execute(['post_id' => $post['id'], 'name' => $name, 'comment' => $comment]);
        $commentSuccess = 'Thank you! Your comment has been submitted for moderation.';
    }
}

$comments = $pdo->prepare("SELECT * FROM comments WHERE post_id = :post_id AND status = 'approved' ORDER BY created_at DESC");
$comments->execute(['post_id' => $post['id']]);
$comments = $comments->fetchAll();

$relatedStmt = $pdo->prepare("SELECT p.*, c.name as category_name FROM posts p LEFT JOIN categories c ON p.category_id = c.id WHERE p.category_id = :category_id AND p.id != :post_id AND p.status = 'published' ORDER BY p.created_at DESC LIMIT 3");
$relatedStmt->execute(['category_id' => $post['category_id'], 'post_id' => $post['id']]);
$relatedPosts = $relatedStmt->fetchAll();

$pageTitle = htmlspecialchars($post['title']);
include __DIR__ . '/includes/header.php';
?>

<article class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="mb-8">
        <div class="flex items-center space-x-3 mb-4">
            <?php if (!empty($post['category_name'])): ?>
            <a href="category.php?slug=<?php echo $post['category_slug']; ?>" class="text-xs font-semibold text-indigo-600 bg-indigo-50 px-3 py-1.5 rounded-full hover:bg-indigo-100 transition"><?php echo htmlspecialchars($post['category_name']); ?></a>
            <?php endif; ?>
            <span class="text-sm text-gray-400"><i class="bi bi-clock me-1"></i><?php echo date('F j, Y', strtotime($post['created_at'])); ?></span>
            <span class="text-sm text-gray-400"><i class="bi bi-chat me-1"></i><?php echo count($comments); ?> comments</span>
        </div>
        <h1 class="text-3xl md:text-4xl lg:text-5xl font-bold text-gray-900 leading-tight mb-6"><?php echo htmlspecialchars($post['title']); ?></h1>
        <div class="flex items-center space-x-4 pb-6 border-b border-gray-200">
            <div class="w-12 h-12 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-bold text-lg">A</div>
            <div>
                <p class="text-sm font-semibold text-gray-900">Admin</p>
                <p class="text-xs text-gray-400">BlogMaster Author</p>
            </div>
        </div>
    </div>

    <?php if ($post['image']): ?>
    <div class="rounded-2xl overflow-hidden mb-10 shadow-lg">
        <img src="<?php echo getBaseUrl() . '/' . htmlspecialchars($post['image']); ?>" alt="<?php echo htmlspecialchars($post['title']); ?>" class="w-full h-auto max-h-[500px] object-cover">
    </div>
    <?php endif; ?>

    <div class="prose prose-lg max-w-none mb-12">
        <?php echo $post['content']; ?>
    </div>

    <div class="flex items-center justify-between py-6 border-t border-b border-gray-200 mb-10">
        <div class="flex items-center space-x-3">
            <span class="text-sm text-gray-500">Share:</span>
            <a href="#" class="w-9 h-9 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 hover:bg-indigo-100 hover:text-indigo-600 transition"><i class="bi bi-twitter-x"></i></a>
            <a href="#" class="w-9 h-9 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 hover:bg-indigo-100 hover:text-indigo-600 transition"><i class="bi bi-facebook"></i></a>
            <a href="#" class="w-9 h-9 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 hover:bg-indigo-100 hover:text-indigo-600 transition"><i class="bi bi-linkedin"></i></a>
        </div>
        <a href="index.php" class="text-sm text-indigo-600 hover:text-indigo-700 font-medium"><i class="bi bi-arrow-left me-1"></i>Back to Posts</a>
    </div>

    <?php if (!empty($relatedPosts)): ?>
    <section class="mb-12">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Related Posts</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <?php foreach ($relatedPosts as $rp): ?>
            <a href="single.php?slug=<?php echo $rp['slug']; ?>" class="group bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden hover:shadow-lg transition">
                <div class="h-40 bg-gray-100 overflow-hidden">
                    <?php if ($rp['image']): ?>
                    <img src="<?php echo getBaseUrl() . '/' . htmlspecialchars($rp['image']); ?>" alt="" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <?php else: ?>
                    <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-indigo-50 to-purple-50">
                        <i class="bi bi-image text-4xl text-indigo-200"></i>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="p-4">
                    <p class="text-xs text-gray-400 mb-1"><?php echo date('M j, Y', strtotime($rp['created_at'])); ?></p>
                    <h3 class="text-sm font-bold text-gray-900 group-hover:text-indigo-600 transition"><?php echo htmlspecialchars($rp['title']); ?></h3>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

    <section class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 md:p-8">
        <h2 class="text-xl font-bold text-gray-900 mb-2">Leave a Comment</h2>
        <p class="text-sm text-gray-500 mb-6">Your email address will not be published.</p>

        <?php if (isset($commentSuccess)): ?>
            <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6"><?php echo $commentSuccess; ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Name <span class="text-red-500">*</span></label>
                <input type="text" name="name" required placeholder="Your name"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Comment <span class="text-red-500">*</span></label>
                <textarea name="comment" required rows="5" placeholder="Write your comment..."
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition"></textarea>
            </div>
            <button type="submit" name="submit_comment" class="px-6 py-3 bg-indigo-600 text-white font-medium rounded-lg hover:bg-indigo-700 transition shadow-sm">
                <i class="bi bi-send me-2"></i>Post Comment
            </button>
        </form>
    </section>

    <?php if (!empty($comments)): ?>
    <section class="mt-8">
        <h2 class="text-xl font-bold text-gray-900 mb-6">Comments (<?php echo count($comments); ?>)</h2>
        <div class="space-y-4">
            <?php foreach ($comments as $cm): ?>
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
                <div class="flex items-start space-x-3">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-indigo-400 to-purple-500 flex items-center justify-center text-white font-bold text-sm flex-shrink-0">
                        <?php echo strtoupper(substr($cm['name'], 0, 1)); ?>
                    </div>
                    <div class="flex-1">
                        <div class="flex items-center justify-between mb-1">
                            <h4 class="text-sm font-semibold text-gray-900"><?php echo htmlspecialchars($cm['name']); ?></h4>
                            <span class="text-xs text-gray-400"><?php echo timeAgo($cm['created_at']); ?></span>
                        </div>
                        <p class="text-sm text-gray-600"><?php echo nl2br(htmlspecialchars($cm['comment'])); ?></p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>
</article>

<?php include __DIR__ . '/includes/footer.php'; ?>
