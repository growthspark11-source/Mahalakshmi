<?php
require_once '../config/db.php';
include 'includes/admin-header.php';

// Fetch Stats
$cat_count = $conn->query("SELECT count(*) as total FROM categories")->fetch_assoc()['total'];
$img_count = $conn->query("SELECT count(*) as total FROM images")->fetch_assoc()['total'];
?>

<div class="mb-8">
    <h2 class="text-2xl font-bold text-gray-800">Welcome Back, <span class="text-teal-600">Gopal Verma</span></h2>
    <p class="text-gray-500 text-sm mt-1">Here's what's happening in your gallery today.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
    <!-- Categories Widget -->
    <a href="categories.php"
        class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-lg transition-all transform hover:-translate-y-1 group">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-400 text-xs font-semibold uppercase tracking-wider">Total Categories</p>
                <p class="text-3xl font-bold text-gray-800 mt-1"><?php echo $cat_count; ?></p>
            </div>
            <div class="bg-blue-50 p-4 rounded-xl group-hover:bg-blue-600 transition-colors">
                <svg class="w-6 h-6 text-blue-600 group-hover:text-white transition-colors" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10">
                    </path>
                </svg>
            </div>
        </div>
        <div class="mt-4 flex items-center text-xs text-blue-600 font-medium">
            <span>Manage Categories</span>
            <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
        </div>
    </a>

    <!-- Images Widget -->
    <a href="images.php"
        class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-lg transition-all transform hover:-translate-y-1 group">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-400 text-xs font-semibold uppercase tracking-wider">Total Images</p>
                <p class="text-3xl font-bold text-gray-800 mt-1"><?php echo $img_count; ?></p>
            </div>
            <div class="bg-teal-50 p-4 rounded-xl group-hover:bg-teal-600 transition-colors">
                <svg class="w-6 h-6 text-teal-600 group-hover:text-white transition-colors" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                    </path>
                </svg>
            </div>
        </div>
        <div class="mt-4 flex items-center text-xs text-teal-600 font-medium">
            <span>Manage Gallery</span>
            <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
        </div>
    </a>

    <!-- Quick Action: Upload -->
    <a href="images.php"
        class="bg-gradient-to-br from-teal-500 to-teal-700 rounded-2xl shadow-lg shadow-teal-500/30 p-6 hover:shadow-xl transition-all transform hover:-translate-y-1 group text-white">
        <div class="flex items-center justify-between mb-2">
            <h3 class="font-bold text-lg">Upload Image</h3>
            <svg class="w-8 h-8 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
            </svg>
        </div>
        <p class="text-teal-100 text-sm mb-4">Add new photos to your gallery instantly.</p>
        <span class="inline-block bg-white/20 px-3 py-1 rounded-full text-xs font-medium backdrop-blur-sm">Action</span>
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mt-8">
    <!-- Recent Categories -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-lg font-bold text-gray-800 mb-4">Quick Stats</h3>
        <div class="relative pt-1">
            <div class="flex mb-2 items-center justify-between">
                <div>
                    <span
                        class="text-xs font-semibold inline-block py-1 px-2 uppercase rounded-full text-teal-600 bg-teal-200">
                        Storage Used (Simulated)
                    </span>
                </div>
                <div class="text-right">
                    <span class="text-xs font-semibold inline-block text-teal-600">
                        30%
                    </span>
                </div>
            </div>
            <div class="overflow-hidden h-2 mb-4 text-xs flex rounded bg-teal-100">
                <div style="width:30%"
                    class="shadow-none flex flex-col text-center whitespace-nowrap text-white justify-center bg-teal-500">
                </div>
            </div>
        </div>
        <p class="text-gray-500 text-sm">System is running smoothly. Upload folder permissions are active.</p>
    </div>

    <!-- System Info -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col justify-center">
        <div class="flex items-center space-x-4">
            <div class="p-3 bg-indigo-50 rounded-full">
                <svg class="w-8 h-8 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 01-2 2v4a2 2 0 012 2h14a2 2 0 012 2v-4a2 2 0 01-2-2m-2-4h.01M17 16h.01">
                    </path>
                </svg>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500">Server Time</p>
                <p class="text-lg font-bold text-gray-800"><?php echo date("H:i:s"); ?></p>
            </div>
        </div>
        <div class="mt-4 border-t border-gray-100 pt-4 flex gap-4">
            <div class="text-sm text-gray-500">
                PHP Version: <span class="font-medium text-gray-800"><?php echo phpversion(); ?></span>
            </div>
            <div class="text-sm text-gray-500">
                Status: <span class="text-green-500 font-medium">● Online</span>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/admin-footer.php'; ?>