
// Register Plugins
gsap.registerPlugin(ScrollTrigger);

// Navbar Entry Animation
gsap.from("nav", { y: -20, opacity: 0, duration: 0.6 });

// Hero Animations (Timeline)
const tl = gsap.timeline({ defaults: { ease: "power2.out" } });

tl.from("#heroContent > *", {
    y: 50,
    opacity: 0,
    duration: 0.8,
    stagger: 0.2,
    delay: 0.5
})
    .from(".hero-img", {
        opacity: 0,
        scale: 0.8,
        y: 30,
        duration: 0.8,
        stagger: 0.2
    }, "-=0.5");

// --- THREE.JS PARTICLE BACKGROUND (HERO) ---
const heroCanvas = document.getElementById('heroCanvas');
if (heroCanvas) {
    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(75, window.innerWidth / window.innerHeight, 0.1, 1000);
    const renderer = new THREE.WebGLRenderer({ canvas: heroCanvas, alpha: true, antialias: true });

    // Resize handler
    function onHeroResize() {
        if (!heroCanvas.parentElement) return;
        const width = heroCanvas.parentElement.clientWidth;
        const height = heroCanvas.parentElement.clientHeight;
        renderer.setSize(width, height);
        camera.aspect = width / height;
        camera.updateProjectionMatrix();
    }
    window.addEventListener('resize', onHeroResize);
    onHeroResize();

    // Particles
    const geometry = new THREE.BufferGeometry();
    const particlesCount = 300;
    const posArray = new Float32Array(particlesCount * 3);

    for (let i = 0; i < particlesCount * 3; i++) {
        posArray[i] = (Math.random() - 0.5) * 15;
    }

    geometry.setAttribute('position', new THREE.BufferAttribute(posArray, 3));

    const material = new THREE.PointsMaterial({
        size: 0.05,
        color: 0x0f766e,
        transparent: true,
        opacity: 0.6,
    });

    const particlesMesh = new THREE.Points(geometry, material);
    scene.add(particlesMesh);

    camera.position.z = 5;

    // Mouse Interaction
    let mouseX = 0;
    let mouseY = 0;

    const heroSection = heroCanvas.closest('section');
    if (heroSection) {
        heroSection.addEventListener('mousemove', (event) => {
            mouseX = event.clientX / window.innerWidth - 0.5;
            mouseY = event.clientY / window.innerHeight - 0.5;
        });
    }

    const clock = new THREE.Clock();

    function animateHero() {
        requestAnimationFrame(animateHero);
        const elapsedTime = clock.getElapsedTime();

        particlesMesh.rotation.y = elapsedTime * 0.05;
        particlesMesh.rotation.x = elapsedTime * 0.02;

        particlesMesh.rotation.y += 0.5 * (mouseX - particlesMesh.rotation.y) * 0.1;
        particlesMesh.rotation.x += 0.5 * (mouseY - particlesMesh.rotation.x) * 0.1;

        renderer.render(scene, camera);
    }
    animateHero();
}

// --- GSAP 3D TILT EFFECT (HERO) ---
const heroImages = document.querySelectorAll('.hero-img');
heroImages.forEach(imgContainer => {
    imgContainer.addEventListener('mousemove', (e) => {
        const rect = imgContainer.getBoundingClientRect();
        const x = e.clientX - rect.left;
        const y = e.clientY - rect.top;

        const centerX = rect.width / 2;
        const centerY = rect.height / 2;

        const rotateX = ((y - centerY) / centerY) * -10;
        const rotateY = ((x - centerX) / centerX) * 10;

        gsap.to(imgContainer, {
            rotateX: rotateX,
            rotateY: rotateY,
            transformPerspective: 1000,
            scale: 1.05,
            duration: 0.4,
            ease: "power2.out"
        });
    });

    imgContainer.addEventListener('mouseleave', () => {
        gsap.to(imgContainer, {
            rotateX: 0,
            rotateY: 0,
            scale: 1,
            duration: 0.6,
            ease: "elastic.out(1, 0.5)"
        });
    });
});

// --- FOOTER ANIMATIONS ---
// Staggered Entry
gsap.from(".footer-item", {
    scrollTrigger: {
        trigger: "footer",
        start: "top 80%",
        toggleActions: "play none none reverse"
    },
    y: 50,
    opacity: 0,
    duration: 0.8,
    stagger: 0.15,
    ease: "power2.out"
});

// Three.js Footer Background (Floating Orbs)
const footerCanvas = document.getElementById('footerCanvas');
if (footerCanvas) {
    const fScene = new THREE.Scene();
    fScene.fog = new THREE.FogExp2(0x0f172a, 0.05);

    const fCamera = new THREE.PerspectiveCamera(75, footerCanvas.clientWidth / footerCanvas.clientHeight, 0.1, 1000);
    const fRenderer = new THREE.WebGLRenderer({ canvas: footerCanvas, alpha: true, antialias: true });

    function resizeFooter() {
        if (!footerCanvas.parentElement) return;
        const w = footerCanvas.parentElement.clientWidth;
        const h = footerCanvas.parentElement.clientHeight;
        fRenderer.setSize(w, h);
        fCamera.aspect = w / h;
        fCamera.updateProjectionMatrix();
    }
    window.addEventListener('resize', resizeFooter);
    resizeFooter();

    // 1. Generate Round Texture
    function getParticleTexture() {
        const canvas = document.createElement('canvas');
        canvas.width = 32;
        canvas.height = 32;
        const context = canvas.getContext('2d');

        const gradient = context.createRadialGradient(16, 16, 0, 16, 16, 16);
        gradient.addColorStop(0, 'rgba(255,255,255,1)');
        gradient.addColorStop(1, 'rgba(0,0,0,0)');

        context.fillStyle = gradient;
        context.fillRect(0, 0, 32, 32);

        const texture = new THREE.CanvasTexture(canvas);
        return texture;
    }

    // 2. Create Particles
    const fGeo = new THREE.BufferGeometry();
    const fCount = 400;
    const fPos = new Float32Array(fCount * 3);
    const fSpeed = new Float32Array(fCount);

    for (let i = 0; i < fCount * 3; i += 3) {
        fPos[i] = (Math.random() - 0.5) * 25;
        fPos[i + 1] = (Math.random() - 0.5) * 10;
        fPos[i + 2] = (Math.random() - 0.5) * 10;

        fSpeed[i / 3] = 0.2 + Math.random() * 0.5;
    }

    fGeo.setAttribute('position', new THREE.BufferAttribute(fPos, 3));
    fGeo.setAttribute('speed', new THREE.BufferAttribute(fSpeed, 1));

    const initialPositions = fPos.slice();

    const fMat = new THREE.PointsMaterial({
        size: 0.2,
        map: getParticleTexture(),
        color: 0x2dd4bf,
        transparent: true,
        opacity: 0.6,
        depthWrite: false,
        blending: THREE.AdditiveBlending
    });

    const fMesh = new THREE.Points(fGeo, fMat);
    fScene.add(fMesh);

    fCamera.position.z = 5;

    const fClock = new THREE.Clock();

    function animateFooter() {
        requestAnimationFrame(animateFooter);
        const time = fClock.getElapsedTime();

        fMesh.rotation.y = time * 0.03;

        const positions = fMesh.geometry.attributes.position.array;
        const speeds = fMesh.geometry.attributes.speed.array;

        for (let i = 0; i < fCount; i++) {
            const ix = i * 3;
            const initialY = initialPositions[ix + 1];
            const speed = speeds[i];

            positions[ix + 1] = initialY + Math.sin(time * speed + initialPositions[ix]) * 0.5;
        }
        fMesh.geometry.attributes.position.needsUpdate = true;

        fRenderer.render(fScene, fCamera);
    }
    animateFooter();
}
