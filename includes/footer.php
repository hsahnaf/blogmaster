</main>

<footer class="bg-gray-900 text-gray-300 mt-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div>
                <div class="flex items-center space-x-2 mb-4">
                    <i class="bi bi-pencil-square text-2xl text-indigo-400"></i>
                    <span class="text-xl font-bold text-white">BlogMaster</span>
                </div>
                <p class="text-sm leading-relaxed">A modern blog platform built with PHP, MySQL, and Tailwind CSS. Discover stories, insights, and ideas from around the world.</p>
            </div>
            <div>
                <h3 class="text-white font-semibold mb-4">Quick Links</h3>
                <ul class="space-y-2 text-sm">
                    <li><a href="<?php echo getBaseUrl(); ?>/index.php" class="hover:text-indigo-400 transition">Home</a></li>
                    <li><a href="<?php echo getBaseUrl(); ?>/index.php" class="hover:text-indigo-400 transition">All Posts</a></li>
                    <?php
                    $stmt = $pdo->query("SELECT * FROM categories ORDER BY name ASC");
                    $footerCategories = $stmt->fetchAll();
                    foreach ($footerCategories as $cat):
                    ?>
                    <li><a href="<?php echo getBaseUrl(); ?>/category.php?slug=<?php echo $cat['slug']; ?>" class="hover:text-indigo-400 transition"><?php echo htmlspecialchars($cat['name']); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div>
                <h3 class="text-white font-semibold mb-4">Connect</h3>
                <div class="flex space-x-3">
                    <a href="#" class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center hover:bg-indigo-600 transition"><i class="bi bi-twitter-x"></i></a>
                    <a href="#" class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center hover:bg-indigo-600 transition"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center hover:bg-indigo-600 transition"><i class="bi bi-github"></i></a>
                    <a href="#" class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center hover:bg-indigo-600 transition"><i class="bi bi-linkedin"></i></a>
                </div>
                <p class="text-xs mt-4">© <?php echo date('Y'); ?> BlogMaster. All rights reserved.</p>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
<script src="<?php echo getBaseUrl(); ?>/assets/js/script.js"></script>
</body>
</html>
