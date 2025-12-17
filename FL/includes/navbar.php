<!-- NAVBAR -->
<header class="sticky top-12 mt-9 z-50 px-3">
    <nav class="max-w-7xl mx-auto bg-white/90 backdrop-blur-md rounded-2xl shadow-sm border border-white/20
              flex items-center relative px-6 py-3 min-h-[100px]">

        <!-- LOGO & BRAND -->
        <a href="#" class="block group">
            <img src="./assets/images/logo-full.png" alt="Shri Maa Mahalaxmi Enterprises"
                class="h-24 w-auto object-contain group-hover:scale-105 transition-transform duration-300" />
        </a>

        <!-- DESKTOP MENU (CENTERED) -->
        <ul
            class="hidden lg:flex items-center absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 text-sm font-medium text-gray-800 divide-x divide-black/10">
            <li class="px-8">
                <a class="nav-item hover:text-tealMain transition-colors inline-block uppercase tracking-wide"
                    href="index.php">
                    Home
                </a>
            </li>
            <li class="px-8">
                <a class="nav-item hover:text-tealMain transition-colors inline-block uppercase tracking-wide"
                    href="index.php#about">
                    About Us
                </a>
            </li>
            <li class="px-8">
                <a class="nav-item hover:text-tealMain transition-colors inline-block uppercase tracking-wide"
                    href="materials.php">
                    Materials
                </a>
            </li>
            <li class="px-8">
                <a class="nav-item hover:text-tealMain transition-colors inline-block uppercase tracking-wide"
                    href="gallery.php">
                    Gallery
                </a>
            </li>
        </ul>

        <!-- RIGHT ACTION (CONTACT) -->
        <div class="hidden lg:block ml-auto">
            <a class="nav-item bg-tealMain text-white px-8 py-3 rounded-full hover:bg-teal-800 transition-all shadow-lg shadow-tealMain/20 inline-block font-medium"
                href="#contact">
                Contact Us
            </a>
        </div>

        <!-- MOBILE BUTTON -->
        <button id="menuBtn" class="lg:hidden border border-tealMain rounded-md p-2">
            <svg class="w-6 h-6 text-tealMain" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>

    </nav>
</header>

<!-- MOBILE MENU -->
<div id="mobileMenu" class="fixed inset-0 bg-white z-[60] hidden flex flex-col
            items-center justify-center space-y-5 text-lg">

    <button id="closeMenu" class="absolute top-5 right-6 text-4xl text-greyText">
        &times;
    </button>

    <a class="text-2xl font-medium text-gray-700 hover:text-tealMain transition-colors" href="index.php">Home</a>
    <a class="text-2xl font-medium text-gray-700 hover:text-tealMain transition-colors" href="index.php#about">About
        Us</a>

    <a class="text-2xl font-medium text-gray-700 hover:text-tealMain transition-colors"
        href="materials.php">Materials</a>
    <a class="text-2xl font-medium text-gray-700 hover:text-tealMain transition-colors" href="gallery.php">Gallery</a>
    <a class="text-2xl font-semibold text-tealMain mt-4" href="#contact">Contact Us</a>
</div>