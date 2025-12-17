<?php require_once 'auth.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Mahalaxmi Enterprises</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Outfit', sans-serif;
        }

        .nav-active {
            @apply bg-teal-800 text-white border-r-4 border-teal-400;
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-800 min-h-screen flex flex-col md:flex-row overflow-x-hidden">

    <!-- Mobile Header -->
    <header class="bg-slate-900 text-white p-4 flex justify-between items-center md:hidden sticky top-0 z-50 shadow-md">
        <span class="font-bold text-lg tracking-wider">Mahalaxmi Admin</span>
        <button id="mobileMenuBtn" class="focus:outline-none">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16">
                </path>
            </svg>
        </button>
    </header>

    <!-- Sidebar -->
    <aside id="sidebar"
        class="bg-slate-900 text-slate-300 w-64 flex-shrink-0 hidden md:flex flex-col h-screen fixed top-0 left-0 z-40 transition-transform duration-300 shadow-xl border-r border-slate-800">

        <!-- Logo Area -->
        <div class="h-20 flex items-center justify-center border-b border-slate-800 bg-slate-950 p-4">
            <a href="dashboard.php" class="block">
                <img src="../assets/images/logo-full.png" alt="Mahalaxmi Enterprises"
                    class="h-12 w-auto object-contain">
            </a>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 overflow-y-auto py-6 space-y-1">
            <?php $currentPage = basename($_SERVER['PHP_SELF']); ?>

            <p class="px-6 text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Main</p>

            <a href="dashboard.php"
                class="flex items-center px-6 py-3 hover:bg-slate-800 hover:text-teal-400 transition-colors <?php echo $currentPage == 'dashboard.php' ? 'bg-slate-800 text-teal-400 border-r-4 border-teal-400' : ''; ?>">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z">
                    </path>
                </svg>
                Dashboard
            </a>

            <p class="px-6 text-xs font-semibold text-slate-500 uppercase tracking-wider mt-6 mb-2">Content</p>

            <a href="categories.php"
                class="flex items-center px-6 py-3 hover:bg-slate-800 hover:text-teal-400 transition-colors <?php echo $currentPage == 'categories.php' ? 'bg-slate-800 text-teal-400 border-r-4 border-teal-400' : ''; ?>">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z">
                    </path>
                </svg>
                Categories
            </a>

            <a href="images.php"
                class="flex items-center px-6 py-3 hover:bg-slate-800 hover:text-teal-400 transition-colors <?php echo $currentPage == 'images.php' ? 'bg-slate-800 text-teal-400 border-r-4 border-teal-400' : ''; ?>">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                    </path>
                </svg>
                Gallery Images
            </a>

            <p class="px-6 text-xs font-semibold text-slate-500 uppercase tracking-wider mt-6 mb-2">System</p>

            <a href="../index.php" target="_blank"
                class="flex items-center px-6 py-3 hover:bg-slate-800 hover:text-blue-400 transition-colors">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                </svg>
                View Website
            </a>

            <a href="logout.php"
                class="flex items-center px-6 py-3 hover:bg-red-900/50 hover:text-red-400 transition-colors">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                    </path>
                </svg>
                Logout
            </a>
        </nav>

        <!-- Profile Widget -->
        <div class="p-4 border-t border-slate-800 bg-slate-950/50">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-teal-600 flex items-center justify-center text-white font-bold">
                    G
                </div>
                <div>
                    <p class="text-sm font-medium text-white">Gopal Verma</p>
                    <p class="text-xs text-slate-500">Super Admin</p>
                </div>
            </div>
        </div>
    </aside>

    <!-- Overlay for Mobile -->
    <div id="sidebarOverlay" class="fixed inset-0 bg-black/50 z-30 hidden md:hidden glass"></div>

    <!-- Main Content -->
    <main class="flex-1 md:ml-64 flex flex-col min-h-screen transition-all duration-300">

        <!-- Top Header for Desktop -->
        <header
            class="bg-white border-b border-gray-200 h-16 hidden md:flex items-center justify-between px-8 sticky top-0 z-20">
            <h1 class="text-xl font-bold text-gray-800">
                <?php
                $pageName = basename($_SERVER['PHP_SELF'], '.php');
                echo ucfirst($pageName == 'index' ? 'Dashboard' : $pageName);
                ?>
            </h1>
            <div class="flex items-center space-x-4">
                <span class="text-sm text-gray-500 bg-gray-100 px-3 py-1 rounded-full">
                    <?php echo date("l, d M Y"); ?>
                </span>
            </div>
        </header>

        <!-- Page Content -->
        <div class="p-6 md:p-8 space-y-6">