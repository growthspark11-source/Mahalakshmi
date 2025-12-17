<?php include 'includes/head.php'; ?>
<style type="text/tailwindcss">
    .material-card:hover .material-overlay { opacity: 1; }
    .timeline-dot::after { content: ''; @apply absolute w-4 h-4 bg-tealMain rounded-full top-1.5 -left-2 border-2 border-white; }
</style>

<body class="bg-gray-50 font-main text-greyText">
    <?php include 'includes/topbar.php'; ?>
    <?php include 'includes/navbar.php'; ?>

    <!-- HERO SECTION -->
    <header class="relative h-[60vh] bg-slate-900 overflow-hidden flex items-center justify-center">
        <!-- Image: Stone Carver at work -->
        <div
            class="absolute inset-0 bg-[url('https://upload.wikimedia.org/wikipedia/commons/2/2e/NH11India20080212-17.jpg')] bg-cover bg-center opacity-40">
        </div>
        <div class="relative z-10 text-center px-6 max-w-4xl mx-auto" data-aos="fade-up">
            <p class="text-teal-400 font-cursive text-3xl mb-4">The Soul of the Statue</p>
            <h1 class="text-5xl md:text-7xl font-bold text-white mb-6">Our Materials</h1>
            <p class="text-gray-300 text-lg md:text-xl leading-relaxed">
                A statue is only as divine as the element it is born from. We meticulously select the world's finest
                stones
                and purest metals to ensure every creation is not just an idol, but an eternal legacy.
            </p>
        </div>
    </header>

    <!-- HISTORY / EVOLUTION SECTION -->
    <section class="py-24 max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
            <span class="text-tealMain font-bold tracking-widest uppercase text-sm">Timeless Craft</span>
            <h2 class="text-4xl font-bold text-gray-800 mt-2">Evolution of Materials</h2>
            <div class="w-24 h-1 bg-tealMain mx-auto mt-6 rounded-full"></div>
        </div>

        <div class="relative border-l-2 border-tealMain/20 ml-4 md:ml-1/2 space-y-12">
            <!-- Timeline Item 1 -->
            <div class="relative pl-8 md:pl-0">
                <!-- Dot -->
                <div
                    class="absolute -left-[9px] top-0 w-5 h-5 bg-tealMain rounded-full border-4 border-white shadow-sm">
                </div>

                <div class="grid md:grid-cols-2 gap-8 items-start">
                    <div class="md:text-right md:pr-12 md:order-1">
                        <span
                            class="text-6xl font-black text-gray-100 absolute -top-10 right-1/2 translate-x-1/2 md:-translate-x-0 md:right-12 -z-10">Ancient</span>
                        <h3 class="text-2xl font-bold text-gray-800 mb-2">The Stone Age Origins</h3>
                        <p class="text-gray-600 leading-relaxed">
                            Since the dawn of civilization, mankind has used stone to capture the divine. From the
                            primitive tools of the
                            early ages to the monolithic temples of India, stone has been the primary medium of
                            expression for its
                            durability and grounding energy.
                        </p>
                    </div>
                    <div class="md:pl-12 md:order-2">
                        <!-- Image: Sandstone Vishnu -->
                        <img src="https://upload.wikimedia.org/wikipedia/commons/2/24/Sandstone_sculpture_of_Lord_Vishnu.jpg"
                            class="rounded-lg shadow-lg aspect-video object-cover hover:scale-105 transition duration-500"
                            alt="Ancient Stone Art">
                    </div>
                </div>
            </div>

            <!-- Timeline Item 2 -->
            <div class="relative pl-8 md:pl-0">
                <div
                    class="absolute -left-[9px] top-0 w-5 h-5 bg-tealMain rounded-full border-4 border-white shadow-sm">
                </div>

                <div class="grid md:grid-cols-2 gap-8 items-start">
                    <div class="md:text-right md:pr-12 md:order-1 hidden md:block">
                        <!-- Image: Bronze Nataraja -->
                        <img src="https://upload.wikimedia.org/wikipedia/commons/6/66/Nataraja._Bronze_statue_from_12th_Century,_CE,_Tamil_Nadu.jpg"
                            class="rounded-lg shadow-lg aspect-video object-cover hover:scale-105 transition duration-500"
                            alt="Metal Casting">
                    </div>
                    <div class="md:pl-12 md:order-2">
                        <span
                            class="text-6xl font-black text-gray-100 absolute -top-10 left-8 md:left-1/2 md:translate-x-6 -z-10">Metal</span>
                        <h3 class="text-2xl font-bold text-gray-800 mb-2">The Era of Metallurgy</h3>
                        <p class="text-gray-600 leading-relaxed">
                            With the discovery of fire and metal, the 'Lost Wax' technique (Panchaloha) emerged. Bronze
                            and Brass allowed for
                            intricate details, flowing robes, and dynamic postures that were impossible in hard stone.
                            This era brought
                            fluidity and shine to sacred art.
                        </p>
                    </div>
                    <div class="md:text-right md:pr-12 md:order-1 md:hidden">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/6/66/Nataraja._Bronze_statue_from_12th_Century,_CE,_Tamil_Nadu.jpg"
                            class="rounded-lg shadow-lg aspect-video object-cover hover:scale-105 transition duration-500"
                            alt="Metal Casting">
                    </div>
                </div>
            </div>

            <!-- Timeline Item 3 -->
            <div class="relative pl-8 md:pl-0">
                <div
                    class="absolute -left-[9px] top-0 w-5 h-5 bg-tealMain rounded-full border-4 border-white shadow-sm">
                </div>

                <div class="grid md:grid-cols-2 gap-8 items-start">
                    <div class="md:text-right md:pr-12 md:order-1">
                        <span
                            class="text-6xl font-black text-gray-100 absolute -top-10 right-1/2 translate-x-1/2 md:-translate-x-0 md:right-12 -z-10">Modern</span>
                        <h3 class="text-2xl font-bold text-gray-800 mb-2">Modern Precision</h3>
                        <p class="text-gray-600 leading-relaxed">
                            Today, we blend ancient scripture-based proportions (Shilpa Shastra) with modern polishing
                            tools.
                            From the pristine white Makrana marble used in the Taj Mahal to the dense black granite of
                            the South,
                            we source only the finest blocks, ensuring zero cracks and uniform color.
                        </p>
                    </div>
                    <div class="md:pl-12 md:order-2">
                        <!-- Image: White Marble Shiva -->
                        <img src="https://upload.wikimedia.org/wikipedia/commons/d/db/Shiva_marble_statue.JPG"
                            class="rounded-lg shadow-lg aspect-video object-cover hover:scale-105 transition duration-500"
                            alt="Modern Marble Work">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- MATERIAL SHOWCASE -->
    <section class="bg-gray-900 py-24 text-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold font-cursive text-teal-400">Our Materials</h2>
                <p class="text-gray-400 mt-4 max-w-2xl mx-auto">We specialize in two distinct categories of materials.
                </p>
            </div>

            <!-- Stones Grid -->
            <div class="mb-20">
                <h3 class="text-2xl font-bold border-l-4 border-tealMain pl-4 mb-8">Divine Stones</h3>
                <div class="grid md:grid-cols-3 gap-6">
                    <!-- Card 1: White Marble -->
                    <div class="material-card group relative bg-gray-800 rounded-xl overflow-hidden h-80">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/d/db/Shiva_marble_statue.JPG"
                            class="w-full h-full object-cover transition duration-700 group-hover:scale-110"
                            alt="White Marble">
                        <div
                            class="material-overlay absolute inset-0 bg-black/70 opacity-0 transition duration-300 flex flex-col justify-center items-center p-6 text-center">
                            <h4 class="text-xl font-bold text-teal-400 mb-2">Makrana White Marble</h4>
                            <p class="text-sm text-gray-300">Purest white marble known for its luster and ability to
                                hold fine details. The choice for serene deities.</p>
                        </div>
                        <div class="absolute bottom-0 left-0 w-full p-4 bg-gradient-to-t from-black/90 to-transparent">
                            <span class="text-lg font-bold">White Marble</span>
                        </div>
                    </div>
                    <!-- Card 2: Black Granite -->
                    <div class="material-card group relative bg-gray-800 rounded-xl overflow-hidden h-80">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/7/75/Vishnu,_Stone_statue_from_the_Pala_period.jpg"
                            class="w-full h-full object-cover transition duration-700 group-hover:scale-110"
                            alt="Black Granite">
                        <div
                            class="material-overlay absolute inset-0 bg-black/70 opacity-0 transition duration-300 flex flex-col justify-center items-center p-6 text-center">
                            <h4 class="text-xl font-bold text-teal-400 mb-2">Black Granite</h4>
                            <p class="text-sm text-gray-300">Extremely hard and durable. Used for powerful deities like
                                Kali and Vishnu. Lasts for thousands of years.</p>
                        </div>
                        <div class="absolute bottom-0 left-0 w-full p-4 bg-gradient-to-t from-black/90 to-transparent">
                            <span class="text-lg font-bold">Black Stone</span>
                        </div>
                    </div>
                    <!-- Card 3: Pink Sandstone -->
                    <div class="material-card group relative bg-gray-800 rounded-xl overflow-hidden h-80">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/2/24/Sandstone_sculpture_of_Lord_Vishnu.jpg"
                            class="w-full h-full object-cover transition duration-700 group-hover:scale-110"
                            alt="Sandstone">
                        <div
                            class="material-overlay absolute inset-0 bg-black/70 opacity-0 transition duration-300 flex flex-col justify-center items-center p-6 text-center">
                            <h4 class="text-xl font-bold text-teal-400 mb-2">Pink Sandstone</h4>
                            <p class="text-sm text-gray-300">Traditional stone of Rajasthan. Warm, earthy tones perfect
                                for architectural idols and temples.</p>
                        </div>
                        <div class="absolute bottom-0 left-0 w-full p-4 bg-gradient-to-t from-black/90 to-transparent">
                            <span class="text-lg font-bold">Pink Sandstone</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Metals Grid -->
            <div>
                <h3 class="text-2xl font-bold border-l-4 border-yellow-500 pl-4 mb-8">Sacred Metals</h3>
                <div class="grid md:grid-cols-3 gap-6">
                    <!-- Card 1: Brass -->
                    <div class="material-card group relative bg-gray-800 rounded-xl overflow-hidden h-80">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/c/ce/Sculpture_of_brass_from_India.jpg"
                            class="w-full h-full object-cover transition duration-700 group-hover:scale-110"
                            alt="Brass">
                        <div
                            class="material-overlay absolute inset-0 bg-black/70 opacity-0 transition duration-300 flex flex-col justify-center items-center p-6 text-center">
                            <h4 class="text-xl font-bold text-yellow-500 mb-2">Brass</h4>
                            <p class="text-sm text-gray-300">An alloy of copper and zinc. Known for its golden-like
                                appearance and acoustic resonance.</p>
                        </div>
                        <div class="absolute bottom-0 left-0 w-full p-4 bg-gradient-to-t from-black/90 to-transparent">
                            <span class="text-lg font-bold">Brass</span>
                        </div>
                    </div>
                    <!-- Card 2: Bronze -->
                    <div class="material-card group relative bg-gray-800 rounded-xl overflow-hidden h-80">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/6/66/Nataraja._Bronze_statue_from_12th_Century,_CE,_Tamil_Nadu.jpg"
                            class="w-full h-full object-cover transition duration-700 group-hover:scale-110"
                            alt="Bronze">
                        <div
                            class="material-overlay absolute inset-0 bg-black/70 opacity-0 transition duration-300 flex flex-col justify-center items-center p-6 text-center">
                            <h4 class="text-xl font-bold text-yellow-500 mb-2">Bronze</h4>
                            <p class="text-sm text-gray-300">The classic media for 'Panchaloha' idols. Durable and
                                acquires a beautiful patina over time.</p>
                        </div>
                        <div class="absolute bottom-0 left-0 w-full p-4 bg-gradient-to-t from-black/90 to-transparent">
                            <span class="text-lg font-bold">Bronze</span>
                        </div>
                    </div>
                    <!-- Card 3: Copper (Using Brass image as placeholder/variant) -->
                    <div class="material-card group relative bg-gray-800 rounded-xl overflow-hidden h-80">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/c/ce/Sculpture_of_brass_from_India.jpg"
                            class="w-full h-full object-cover transition duration-700 group-hover:scale-110"
                            alt="Copper">
                        <div
                            class="material-overlay absolute inset-0 bg-black/70 opacity-0 transition duration-300 flex flex-col justify-center items-center p-6 text-center">
                            <h4 class="text-xl font-bold text-yellow-500 mb-2">Copper</h4>
                            <p class="text-sm text-gray-300">Considered a spiritually pure metal. Often used for small
                                household deities and yantras.</p>
                        </div>
                        <div class="absolute bottom-0 left-0 w-full p-4 bg-gradient-to-t from-black/90 to-transparent">
                            <span class="text-lg font-bold">Copper</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CALL TO ACTION -->
    <section class="py-20 bg-teal-900 text-white text-center">
        <h2 class="text-3xl font-bold mb-6">Have a Specific Material in Mind?</h2>
        <p class="text-lg text-teal-100 max-w-2xl mx-auto mb-8">
            We accept custom orders in any stone or size. Let us know your requirements.
        </p>
        <a href="#contact"
            class="bg-white text-teal-900 font-bold py-3 px-8 rounded-full shadow-lg hover:shadow-xl hover:bg-gray-100 transition transform hover:-translate-y-1 inline-block">
            Contact Us Today
        </a>
    </section>

    <?php include 'includes/footer.php'; ?>

    <!-- AOS Animation Script -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script>
        AOS.init({
            duration: 800,
            once: true,
        });
    </script>
</body>