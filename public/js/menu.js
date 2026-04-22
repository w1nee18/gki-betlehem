// ======================================
// NAVBAR & DROPDOWN MENU SCRIPT
// ======================================

document.addEventListener("DOMContentLoaded", () => {
    // Get Elements
    const menuToggle = document.getElementById("menuToggle");
    const navMenu = document.getElementById("navMenu");
    const dropdownToggles = document.querySelectorAll(".dropdown-toggle");
    const navDropdowns = document.querySelectorAll(".nav-dropdown");
    const navbar = document.querySelector(".navbar");

    // ======================================
    // NAVBAR SCROLL EFFECT
    // ======================================
    if (navbar) {
        const handleScroll = () => {
            // Jika ada class force-scrolled (seperti di submenu), jangan ubah-ubah class
            if (navbar.classList.contains("force-scrolled")) return;

            if (window.scrollY > 50) {
                navbar.classList.add("scrolled");
            } else {
                navbar.classList.remove("scrolled");
            }
        };

        // Initial check
        handleScroll();

        // Listen for scroll
        window.addEventListener("scroll", handleScroll);
    }

    // ======================================
    // HAMBURGER MENU TOGGLE (Mobile)
    // ======================================
    if (menuToggle) {
        menuToggle.addEventListener("click", () => {
            menuToggle.classList.toggle("active");
            navMenu.classList.toggle("active");
        });
    }

    // ======================================
    // DROPDOWN FUNCTIONALITY
    // ======================================

    // Desktop: Hover to show dropdown
    navDropdowns.forEach((dropdown) => {
        if (window.innerWidth > 1024) {
            dropdown.addEventListener("mouseenter", function () {
                const menu = this.querySelector(".dropdown-menu");
                if (menu) {
                    menu.classList.add("active");
                }
            });

            dropdown.addEventListener("mouseleave", function () {
                const menu = this.querySelector(".dropdown-menu");
                if (menu) {
                    menu.classList.remove("active");
                }
            });
        }
    });

    // Mobile: Click to toggle dropdown
    dropdownToggles.forEach((toggle) => {
        toggle.addEventListener("click", function (e) {
            if (window.innerWidth <= 1024) {
                e.preventDefault();
                const parentItem = this.closest(".nav-dropdown");
                const dropdownMenu = parentItem.querySelector(".dropdown-menu");

                // Close other dropdowns
                document.querySelectorAll(".nav-dropdown").forEach((item) => {
                    if (item !== parentItem) {
                        item.classList.remove("active");
                        const otherMenu = item.querySelector(".dropdown-menu");
                        if (otherMenu) {
                            otherMenu.classList.remove("active");
                        }
                    }
                });

                // Toggle current dropdown
                parentItem.classList.toggle("active");
                if (dropdownMenu) {
                    dropdownMenu.classList.toggle("active");
                }
            }
        });
    });

    // ======================================
    // CLOSE MENU ON LINK CLICK (Mobile)
    // ======================================
    document.querySelectorAll(".dropdown-link, .nav-link:not(.dropdown-toggle)").forEach((link) => {
        link.addEventListener("click", () => {
            if (window.innerWidth <= 1024) {
                menuToggle?.classList.remove("active");
                navMenu?.classList.remove("active");
                document.querySelectorAll(".nav-dropdown").forEach((item) => {
                    item.classList.remove("active");
                });
                document.querySelectorAll(".dropdown-menu").forEach((menu) => {
                    menu.classList.remove("active");
                });
            }
        });
    });

    // ======================================
    // CLOSE DROPDOWN ON OUTSIDE CLICK
    // ======================================
    document.addEventListener("click", (e) => {
        if (!e.target.closest(".nav-dropdown") && !e.target.closest(".menu-toggle")) {
            document.querySelectorAll(".dropdown-menu").forEach((menu) => {
                menu.classList.remove("active");
            });
            document.querySelectorAll(".nav-dropdown").forEach((item) => {
                item.classList.remove("active");
            });
        }
    });

    // ======================================
    // WINDOW RESIZE HANDLER
    // ======================================
    window.addEventListener("resize", () => {
        if (window.innerWidth > 1024) {
            // Close mobile menu
            menuToggle?.classList.remove("active");
            navMenu?.classList.remove("active");

            // Re-enable hover for desktop
            navDropdowns.forEach((dropdown) => {
                dropdown.addEventListener("mouseenter", function () {
                    const menu = this.querySelector(".dropdown-menu");
                    if (menu) {
                        menu.classList.add("active");
                    }
                });

                dropdown.addEventListener("mouseleave", function () {
                    const menu = this.querySelector(".dropdown-menu");
                    if (menu) {
                        menu.classList.remove("active");
                    }
                });
            });
        }
    });

    // ======================================
    // KEYBOARD ACCESSIBILITY
    // ======================================
    dropdownToggles.forEach((toggle) => {
        toggle.addEventListener("keydown", (e) => {
            if (e.key === "Enter" || e.key === " ") {
                e.preventDefault();
                toggle.click();
            }
        });
    });
});
