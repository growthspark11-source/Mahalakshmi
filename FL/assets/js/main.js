// Mobile Menu Logic
const menuBtn = document.getElementById("menuBtn");
const mobileMenu = document.getElementById("mobileMenu");
const closeMenu = document.getElementById("closeMenu");

if (menuBtn && mobileMenu && closeMenu) {
    menuBtn.onclick = () => mobileMenu.classList.remove("hidden");
    closeMenu.onclick = () => mobileMenu.classList.add("hidden");
}

// Navbar Item Hover Animation
document.querySelectorAll(".nav-item").forEach(item => {
    item.addEventListener("mouseenter", () => {
        gsap.to(item, { scale: 1.1, duration: 0.2, ease: "power1.out" });
    });
    item.addEventListener("mouseleave", () => {
        gsap.to(item, { scale: 1, duration: 0.2, ease: "power1.out" });
    });
});
