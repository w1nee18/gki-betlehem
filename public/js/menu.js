// ======================================
// NAVBAR & DROPDOWN MENU SCRIPT (SPA Safe)
// ======================================

// Ensure we only bind global event listeners ONCE across SPA navigations
if (!window.menuInitialized) {

    // ======================================
    // NAVBAR SCROLL EFFECT
    // ======================================
    window.addEventListener("scroll", () => {
        const navbar = document.querySelector(".navbar");
        if (!navbar) return;
        if (navbar.classList.contains("force-scrolled")) return;

        if (window.scrollY > 50) {
            navbar.classList.add("scrolled");
        } else {
            navbar.classList.remove("scrolled");
        }
    });

    // ======================================
    // GLOBAL CLICK HANDLER (Event Delegation)
    // ======================================
    document.addEventListener("click", (e) => {
        // 1. HAMBURGER MENU TOGGLE
        const menuToggle = e.target.closest("#menuToggle");
        if (menuToggle) {
            const navMenu = document.getElementById("navMenu");
            menuToggle.classList.toggle("active");
            if (navMenu) navMenu.classList.toggle("active");
            return;
        }

        // 2. DROPDOWN TOGGLE (Mobile)
        const dropdownToggle = e.target.closest(".dropdown-toggle");
        if (dropdownToggle && window.innerWidth <= 1024) {
            e.preventDefault();
            const parentItem = dropdownToggle.closest(".nav-dropdown");
            const dropdownMenu = parentItem.querySelector(".dropdown-menu");

            // Close other dropdowns
            document.querySelectorAll(".nav-dropdown").forEach((item) => {
                if (item !== parentItem) {
                    item.classList.remove("active");
                    const otherMenu = item.querySelector(".dropdown-menu");
                    if (otherMenu) otherMenu.classList.remove("active");
                }
            });

            // Toggle current dropdown
            parentItem.classList.toggle("active");
            if (dropdownMenu) dropdownMenu.classList.toggle("active");
            return;
        }

        // 3. CLOSE MENU ON LINK CLICK (Mobile)
        if (e.target.closest(".dropdown-link") || (e.target.closest(".nav-link") && !e.target.closest(".dropdown-toggle"))) {
            if (window.innerWidth <= 1024) {
                const currentToggle = document.getElementById("menuToggle");
                const currentNavMenu = document.getElementById("navMenu");
                if (currentToggle) currentToggle.classList.remove("active");
                if (currentNavMenu) currentNavMenu.classList.remove("active");
                
                document.querySelectorAll(".nav-dropdown").forEach(item => item.classList.remove("active"));
                document.querySelectorAll(".dropdown-menu").forEach(menu => menu.classList.remove("active"));
            }
            return;
        }

        // 4. CLOSE DROPDOWN ON OUTSIDE CLICK
        if (!e.target.closest(".nav-dropdown") && !e.target.closest("#menuToggle")) {
            document.querySelectorAll(".dropdown-menu").forEach(menu => menu.classList.remove("active"));
            document.querySelectorAll(".nav-dropdown").forEach(item => item.classList.remove("active"));
        }
    });

    // ======================================
    // GLOBAL MOUSEOVER FOR DROPDOWNS (Desktop)
    // ======================================
    document.addEventListener("mouseover", (e) => {
        if (window.innerWidth > 1024) {
            const navDropdown = e.target.closest(".nav-dropdown");
            if (navDropdown) {
                const menu = navDropdown.querySelector(".dropdown-menu");
                if (menu) menu.classList.add("active");
            }
        }
    });

    document.addEventListener("mouseout", (e) => {
        if (window.innerWidth > 1024) {
            const navDropdown = e.target.closest(".nav-dropdown");
            if (navDropdown) {
                // Check if we are really leaving the dropdown
                if (!navDropdown.contains(e.relatedTarget)) {
                    const menu = navDropdown.querySelector(".dropdown-menu");
                    if (menu) menu.classList.remove("active");
                }
            }
        }
    });

    // ======================================
    // KEYBOARD ACCESSIBILITY
    // ======================================
    document.addEventListener("keydown", (e) => {
        const toggle = e.target.closest(".dropdown-toggle");
        if (toggle && (e.key === "Enter" || e.key === " ")) {
            e.preventDefault();
            toggle.click();
        }
    });

    // ======================================
    // WINDOW RESIZE HANDLER
    // ======================================
    window.addEventListener("resize", () => {
        if (window.innerWidth > 1024) {
            // Close mobile menu when switching to desktop
            const menuToggle = document.getElementById("menuToggle");
            const navMenu = document.getElementById("navMenu");
            if (menuToggle) menuToggle.classList.remove("active");
            if (navMenu) navMenu.classList.remove("active");
        }
    });

    window.menuInitialized = true;
}

// ======================================
// INIT/RE-INIT UI STATE ON NAVIGATION
// ======================================
function initMenuUI() {
    // Initial check for navbar scroll state on page load
    const navbar = document.querySelector(".navbar");
    if (navbar && !navbar.classList.contains("force-scrolled")) {
        if (window.scrollY > 50) {
            navbar.classList.add("scrolled");
        } else {
            navbar.classList.remove("scrolled");
        }
    }
}

document.addEventListener("DOMContentLoaded", initMenuUI);
document.addEventListener("livewire:navigated", initMenuUI);
