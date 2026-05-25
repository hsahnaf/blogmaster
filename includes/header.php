<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' : ''; ?>BlogMaster</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?php echo getBaseUrl(); ?>/assets/css/style.css">
</head>
<body class="bg-gray-50 font-sans antialiased">

<nav class="bg-white shadow-lg border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <a href="<?php echo getBaseUrl(); ?>/index.php" class="flex items-center space-x-2">
                    <i class="bi bi-pencil-square text-2xl text-indigo-600"></i>
                    <span class="text-xl font-bold text-gray-800">BlogMaster</span>
                </a>
                <div class="hidden md:flex ml-10 space-x-1">
                    <a href="<?php echo getBaseUrl(); ?>/index.php" class="px-4 py-2 rounded-lg text-sm font-medium text-gray-700 hover:text-indigo-600 hover:bg-indigo-50 transition">Home</a>
                    <a href="<?php echo getBaseUrl(); ?>/index.php" class="px-4 py-2 rounded-lg text-sm font-medium text-gray-700 hover:text-indigo-600 hover:bg-indigo-50 transition">Blog</a>
                    <?php
                    $stmt = $pdo->query("SELECT * FROM categories ORDER BY name ASC");
                    $navCategories = $stmt->fetchAll();
                    foreach ($navCategories as $cat):
                    ?>
                    <a href="<?php echo getBaseUrl(); ?>/category.php?slug=<?php echo $cat['slug']; ?>" class="px-4 py-2 rounded-lg text-sm font-medium text-gray-700 hover:text-indigo-600 hover:bg-indigo-50 transition"><?php echo htmlspecialchars($cat['name']); ?></a>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="flex items-center space-x-3">
                <a href="<?php echo getBaseUrl(); ?>/search.php" class="p-2 rounded-full text-gray-500 hover:text-indigo-600 hover:bg-indigo-50 transition">
                    <i class="bi bi-search text-lg"></i>
                </a>
                <a href="<?php echo getBaseUrl(); ?>/admin/login.php" class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition">
                    <i class="bi bi-shield-lock me-1"></i>Admin
                </a>
                <button id="mobile-menu-btn" class="md:hidden p-2 rounded-lg text-gray-500 hover:text-indigo-600 hover:bg-indigo-50 transition">
                    <i class="bi bi-list text-xl"></i>
                </button>
            </div>
        </div>
    </div>
    <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-gray-100 pb-3">
        <div class="px-4 space-y-1">
            <a href="<?php echo getBaseUrl(); ?>/index.php" class="block px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:text-indigo-600 hover:bg-indigo-50 transition">Home</a>
            <a href="<?php echo getBaseUrl(); ?>/index.php" class="block px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:text-indigo-600 hover:bg-indigo-50 transition">Blog</a>
            <?php foreach ($navCategories as $cat): ?>
            <a href="<?php echo getBaseUrl(); ?>/category.php?slug=<?php echo $cat['slug']; ?>" class="block px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:text-indigo-600 hover:bg-indigo-50 transition"><?php echo htmlspecialchars($cat['name']); ?></a>
            <?php endforeach; ?>
            <a href="<?php echo getBaseUrl(); ?>/search.php" class="block px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:text-indigo-600 hover:bg-indigo-50 transition"><i class="bi bi-search me-1"></i>Search</a>
        </div>
    </div>
</nav>

<main class="min-h-screen">
