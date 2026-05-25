<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

if (isset($_GET['approve'])) {
    $id = (int)$_GET['approve'];
    $pdo->prepare("UPDATE comments SET status = 'approved' WHERE id = :id")->execute(['id' => $id]);
    $_SESSION['message'] = 'Comment approved.';
    header('Location: comments.php');
    exit;
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $pdo->prepare("DELETE FROM comments WHERE id = :id")->execute(['id' => $id]);
    $_SESSION['message'] = 'Comment deleted.';
    header('Location: comments.php');
    exit;
}

$filter = $_GET['filter'] ?? 'all';
$sql = "SELECT comments.*, posts.title as post_title, posts.slug as post_slug FROM comments JOIN posts ON comments.post_id = posts.id";
$params = [];

if ($filter === 'pending') {
    $sql .= " WHERE comments.status = 'pending'";
} elseif ($filter === 'approved') {
    $sql .= " WHERE comments.status = 'approved'";
}
$sql .= " ORDER BY comments.created_at DESC";

$comments = $pdo->query($sql)->fetchAll();

$pendingCount = $pdo->query("SELECT COUNT(*) FROM comments WHERE status='pending'")->fetchColumn();
$approvedCount = $pdo->query("SELECT COUNT(*) FROM comments WHERE status='approved'")->fetchColumn();
$totalCount = $pdo->query("SELECT COUNT(*) FROM comments")->fetchColumn();

$pageTitle = 'Manage Comments';
include __DIR__ . '/../includes/header.php';
?>

<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Manage Comments</h1>
            <p class="text-gray-500 mt-1"><?php echo $totalCount; ?> total comment(s)</p>
        </div>
    </div>

    <?php if (isset($_SESSION['message'])): ?>
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6 flex items-center justify-between">
            <span><i class="bi bi-check-circle me-2"></i><?php echo $_SESSION['message']; ?></span>
            <button onclick="this.parentElement.remove()" class="text-green-500 hover:text-green-700"><i class="bi bi-x"></i></button>
        </div>
        <?php unset($_SESSION['message']); ?>
    <?php endif; ?>

    <div class="flex space-x-2 mb-6">
        <a href="?filter=all" class="px-4 py-2 text-sm font-medium rounded-lg transition <?php echo $filter === 'all' ? 'bg-indigo-600 text-white' : 'bg-white text-gray-700 border border-gray-300 hover:bg-gray-50'; ?>">
            All (<?php echo $totalCount; ?>)
        </a>
        <a href="?filter=pending" class="px-4 py-2 text-sm font-medium rounded-lg transition <?php echo $filter === 'pending' ? 'bg-amber-600 text-white' : 'bg-white text-gray-700 border border-gray-300 hover:bg-gray-50'; ?>">
            Pending (<?php echo $pendingCount; ?>)
        </a>
        <a href="?filter=approved" class="px-4 py-2 text-sm font-medium rounded-lg transition <?php echo $filter === 'approved' ? 'bg-green-600 text-white' : 'bg-white text-gray-700 border border-gray-300 hover:bg-gray-50'; ?>">
            Approved (<?php echo $approvedCount; ?>)
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="divide-y divide-gray-200">
            <?php if (empty($comments)): ?>
            <div class="px-6 py-12 text-center text-gray-500">
                <i class="bi bi-chat-dots text-4xl block mb-2 text-gray-300"></i>
                No comments found.
            </div>
            <?php else: ?>
                <?php foreach ($comments as $comment): ?>
                <div class="px-6 py-5 hover:bg-gray-50 transition">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <div class="flex items-center space-x-2 mb-1">
                                <span class="text-sm font-semibold text-gray-900"><?php echo htmlspecialchars($comment['name']); ?></span>
                                <span class="text-xs text-gray-400">on</span>
                                <a href="<?php echo getBaseUrl(); ?>/single.php?slug=<?php echo $comment['post_slug']; ?>" class="text-sm text-indigo-600 hover:text-indigo-700 font-medium"><?php echo htmlspecialchars($comment['post_title']); ?></a>
                            </div>
                            <p class="text-sm text-gray-600 mb-2"><?php echo nl2br(htmlspecialchars($comment['comment'])); ?></p>
                            <div class="flex items-center space-x-3 text-xs text-gray-400">
                                <span><i class="bi bi-clock me-1"></i><?php echo date('M j, Y g:i A', strtotime($comment['created_at'])); ?></span>
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium
                                    <?php echo $comment['status'] === 'approved' ? 'bg-green-100 text-green-800' : ($comment['status'] === 'pending' ? 'bg-amber-100 text-amber-800' : 'bg-red-100 text-red-800'); ?>">
                                    <?php echo ucfirst($comment['status']); ?>
                                </span>
                            </div>
                        </div>
                        <div class="flex items-center space-x-1 ms-4">
                            <?php if ($comment['status'] !== 'approved'): ?>
                            <a href="?approve=<?php echo $comment['id']; ?>" class="p-2 text-gray-500 hover:text-green-600 hover:bg-green-50 rounded-lg transition" title="Approve">
                                <i class="bi bi-check-lg"></i>
                            </a>
                            <?php endif; ?>
                            <a href="?delete=<?php echo $comment['id']; ?>" class="p-2 text-gray-500 hover:text-red-600 hover:bg-red-50 rounded-lg transition" title="Delete" onclick="return confirm('Delete this comment?')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
