<!-- HERO SECTION -->
<section
    class="relative min-h-[90vh] flex items-center bg-gradient-to-br from-lightBg to-teal-50 overflow-hidden pt-10 lg:pt-0">
    <!-- Background Decor -->
    <div class="absolute top-0 right-0 w-1/3 h-full bg-tealMain/5 blur-3xl rounded-l-full -z-10"></div>

    <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center w-full">
        <!-- CONTENT -->
        <div id="heroContent" class="space-y-6 text-center lg:text-left z-10">
            <h1 class="text-4xl lg:text-6xl font-bold text-tealMain leading-tight">
                Exquisite Handcrafted <br class="hidden lg:block" />
                <span class="text-slate-800">Hindu God, Buddha,</span> <br class="hidden lg:block" />
                and Garden Statues
            </h1>
            <p class="text-lg text-gray-600 leading-relaxed max-w-xl mx-auto lg:mx-0">
                Explore Our exquisite Garden statues, the divine beauty of Hindu God statues,
                and a serene sanctuary of mesmerising Buddha Statues.
            </p>
            <div class="pt-2">
                <a href="#" class="inline-block bg-tealMain text-white text-lg font-medium px-8 py-3.5 rounded-full shadow-xl 
                     shadow-tealMain/20 hover:bg-teal-800 hover:scale-105 transition-all duration-300">
                    Shop Now
                </a>
            </div>
        </div>

        <!-- IMAGE COLLAGE (GRID LAYOUT) -->
        <div id="heroImages"
            class="relative z-10 w-full lg:h-[600px] flex items-center justify-center perspective-1000">

            <!-- Three.js Background Canvas -->
            <canvas id="heroCanvas" class="absolute inset-0 w-full h-full -z-10"></canvas>
            <!-- Decorative Circle Background -->
            <div class="absolute inset-0 flex items-center justify-center -z-10">
                <div
                    class="w-[450px] h-[450px] lg:w-[700px] lg:h-[700px] border border-tealMain/10 rounded-full animate-[spin_30s_linear_infinite]">
                </div>
                <div
                    class="absolute w-[350px] h-[350px] lg:w-[600px] lg:h-[600px] border border-tealMain/20 rounded-full animate-[spin_25s_linear_infinite_reverse]">
                </div>
            </div>

            <!-- Grid Container -->
            <div class="w-full h-full grid grid-cols-2 lg:grid-cols-4 gap-4 p-4">

                <!-- LEFT COLUMN (2 Images) -->
                <div class="hidden lg:flex flex-col gap-4 h-full pt-12 pb-4">
                    <!-- Added padding to offset height visually -->
                    <!-- Krishna -->
                    <div
                        class="hero-img flex-1 rounded-2xl overflow-hidden shadow-lg border-2 border-white/80 relative group">
                        <img src="./assets/images/1-feet-krishna-statue-600x600.png" alt="Krishna Statue"
                            class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700">
                    </div>
                    <!-- Stone -->
                    <div
                        class="hero-img flex-1 rounded-2xl overflow-hidden shadow-lg border-2 border-white/80 relative group">
                        <img src="./assets/images/s1.jpeg" alt="Stone Statue"
                            class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700">
                    </div>
                </div>

                <!-- CENTER COLUMN (Main Image - Luxmi) -->
                <div class="col-span-2 lg:col-span-2 h-[400px] lg:h-full relative z-20">
                    <div
                        class="hero-img w-full h-full rounded-3xl overflow-hidden shadow-2xl border-4 border-white relative group">
                        <img src="./assets/images/luxmi.png" alt="Luxmi Statue"
                            class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-700">
                        <!-- Overlay Shadow -->
                        <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent pointer-events-none">
                        </div>
                    </div>
                </div>

                <!-- RIGHT COLUMN (2 Images) -->
                <div class="hidden lg:flex flex-col gap-4 h-full pb-12 pt-4">
                    <!-- Offset reverse to left col for dynamic feel -->
                    <!-- Om -->
                    <div
                        class="hero-img flex-1 rounded-2xl overflow-hidden shadow-lg border-2 border-white/80 relative group">
                        <img src="./assets/images/omm.jpg" alt="Om Statue"
                            class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700">
                    </div>
                    <!-- Buddha Choice -->
                    <div
                        class="hero-img flex-1 rounded-2xl overflow-hidden shadow-lg border-2 border-white/80 relative group">
                        <img src="./assets/images/product-jpeg-500x500.webp" alt="Buddha Statue"
                            class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700">
                    </div>
                </div>

                <!-- MOBILE ONLY BOTTOM ROW (To show other images on mobile) -->
                <div class="lg:hidden col-span-2 grid grid-cols-2 gap-3 mt-2 h-40">
                    <div class="hero-img rounded-xl overflow-hidden shadow-md border-2 border-white">
                        <img src="./assets/images/1-feet-krishna-statue-600x600.png" class="w-full h-full object-cover">
                    </div>
                    <div class="hero-img rounded-xl overflow-hidden shadow-md border-2 border-white">
                        <img src="./assets/images/product-jpeg-500x500.webp" class="w-full h-full object-cover">
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<style>
    /* Custom styles if needed */
</style>