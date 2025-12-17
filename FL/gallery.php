<?php
require_once 'config/db.php';

// AJAX Handler for fetching images
if (isset($_GET['ajax_fetch'])) {
    header('Content-Type: application/json');

    $catId = isset($_GET['category_id']) && $_GET['category_id'] != 'all' ? intval($_GET['category_id']) : null;

    $sql = "SELECT id, title, image_path FROM images";
    if ($catId) {
        $sql .= " WHERE category_id = $catId";
    }
    $sql .= " ORDER BY created_at DESC";

    $result = $conn->query($sql);
    $images = [];
    while ($row = $result->fetch_assoc()) {
        $images[] = $row;
    }

    echo json_encode($images);
    exit;
}

// Fetch Categories for Sidebar
$categories = $conn->query("SELECT * FROM categories ORDER BY name ASC");
?>

<?php include 'includes/head.php'; ?>

<body class="bg-lightBg font-main text-greyText">
    <?php include 'includes/topbar.php'; ?>
    <?php include 'includes/navbar.php'; ?>

    <main class="min-h-screen py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <h1 class="text-4xl font-bold text-center text-gray-800 mb-12">Our Gallery</h1>

            <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">

                <!-- Left Sidebar: Categories -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-xl shadow-sm p-6 sticky top-32">
                        <h3 class="text-xl font-bold mb-4 text-tealMain border-b pb-2">Categories</h3>
                        <ul class="space-y-2">
                            <li>
                                <button onclick="loadImages('all', this)"
                                    class="w-full text-left px-4 py-2 rounded-lg transition-all duration-300 font-medium hover:bg-teal-50 active-category bg-tealMain text-white"
                                    data-id="all">
                                    All Images
                                </button>
                            </li>
                            <?php while ($cat = $categories->fetch_assoc()): ?>
                                <li>
                                    <button onclick="loadImages(<?php echo $cat['id']; ?>, this)"
                                        class="w-full text-left px-4 py-2 rounded-lg transition-all duration-300 font-medium hover:bg-teal-50 text-gray-600 hover:text-tealMain"
                                        data-id="<?php echo $cat['id']; ?>">
                                        <?php echo htmlspecialchars($cat['name']); ?>
                                    </button>
                                </li>
                            <?php endwhile; ?>
                        </ul>
                    </div>
                </div>

                <!-- Right Column: Image Grid -->
                <div class="lg:col-span-3">
                    <div id="gallery-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        <!-- Images will be injected here via JS -->
                    </div>

                    <!-- Loading Spinner -->
                    <div id="loading" class="hidden flex justify-center py-12">
                        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-tealMain"></div>
                    </div>
                </div>

            </div>
        </div>
    </main>

    <!-- Fullscreen Modal -->
    <div id="imageModal" class="fixed inset-0 z-[100] hidden">
        <div class="absolute inset-0 bg-black/95 backdrop-blur-sm" id="modalBackdrop"></div>
        <button class="absolute top-6 right-8 text-white text-5xl hover:text-teal-400 transition z-[110]"
            onclick="closeModal()">&times;</button>

        <div class="absolute inset-0 flex items-center justify-center p-4">
            <img id="modalImage" src="" alt="Full view"
                class="max-h-[90vh] max-w-[90vw] object-contain shadow-2xl rounded-sm opacity-0 transform scale-95">
            <p id="modalTitle"
                class="absolute bottom-8 left-0 right-0 text-center text-white/80 text-lg font-light tracking-wide"></p>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>

    <!-- GSAP -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>

    <script>
        // Initial Load
        document.addEventListener('DOMContentLoaded', () => {
            loadImages('all');
        });

        // Load Images Function
        function loadImages(categoryId, btnElement = null) {
            // Update Active State
            if (btnElement) {
                document.querySelectorAll('button[onclick^="loadImages"]').forEach(btn => {
                    btn.classList.remove('bg-tealMain', 'text-white');
                    btn.classList.add('text-gray-600', 'hover:text-tealMain');
                });
                btnElement.classList.remove('text-gray-600', 'hover:text-tealMain');
                btnElement.classList.add('bg-tealMain', 'text-white');
            }

            const grid = document.getElementById('gallery-grid');
            const loader = document.getElementById('loading');

            // Animate Out
            gsap.to(grid.children, {
                opacity: 0,
                y: 20,
                duration: 0.3,
                stagger: 0.05,
                onComplete: () => {
                    grid.innerHTML = '';
                    loader.classList.remove('hidden');

                    // Fetch New Images
                    fetch(`gallery.php?ajax_fetch=1&category_id=${categoryId}`)
                        .then(response => response.json())
                        .then(data => {
                            loader.classList.add('hidden');

                            if (data.length === 0) {
                                grid.innerHTML = '<p class="col-span-full text-center text-gray-400 py-12">No images found in this category.</p>';
                                return;
                            }

                            data.forEach((img, index) => {
                                const div = document.createElement('div');
                                div.className = 'group relative aspect-square overflow-hidden rounded-lg shadow-md cursor-pointer bg-gray-200 opacity-0 transform translate-y-4';
                                div.onclick = () => openModal(img.image_path, img.title);

                                div.innerHTML = `
                                    <img src="${img.image_path}" 
                                         alt="${img.title}" 
                                         class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                                         loading="lazy">
                                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                                        <span class="text-white font-medium tracking-wider uppercase text-sm border border-white/50 px-4 py-2 rounded">View</span>
                                    </div>
                                `;
                                grid.appendChild(div);
                            });

                            // Animate In
                            gsap.to(grid.children, {
                                opacity: 1,
                                y: 0,
                                duration: 0.5,
                                stagger: 0.1,
                                ease: "power2.out"
                            });
                        })
                        .catch(err => {
                            console.error('Error:', err);
                            loader.classList.add('hidden');
                            grid.innerHTML = '<p class="text-red-500 text-center">Error loading images.</p>';
                        });
                }
            });
        }

        // Modal Logic
        const modal = document.getElementById('imageModal');
        const modalImg = document.getElementById('modalImage');
        const modalTitle = document.getElementById('modalTitle');
        const modalBackdrop = document.getElementById('modalBackdrop');

        function openModal(src, title) {
            modal.classList.remove('hidden');
            modalImg.src = src;
            modalTitle.textContent = title || '';

            // Lock Scroll
            document.body.style.overflow = 'hidden';

            // Animation
            gsap.fromTo(modalImg,
                { scale: 0.9, opacity: 0 },
                { scale: 1, opacity: 1, duration: 0.4, ease: "back.out(1.7)" }
            );
        }

        function closeModal() {
            gsap.to(modalImg, {
                scale: 0.9,
                opacity: 0,
                duration: 0.3,
                onComplete: () => {
                    modal.classList.add('hidden');
                    modalImg.src = '';
                    document.body.style.overflow = '';
                }
            });
        }

        // Close on backdrop click or ESC
        modalBackdrop.addEventListener('click', closeModal);
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
                closeModal();
            }
        });

    </script>
</body>