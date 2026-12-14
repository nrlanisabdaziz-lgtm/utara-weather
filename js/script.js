/* =========================================
   UTARA WEATHER - DASHBOARD INTERACTIONS
   Branch 02: Weather Dashboard
   ========================================= */

// Mobile navigation menu
const menuToggle = document.getElementById("menuToggle");
const mainNav = document.getElementById("mainNav");

if (menuToggle && mainNav) {
    menuToggle.addEventListener("click", () => {
        const isOpen = mainNav.classList.toggle("open");
        menuToggle.setAttribute("aria-expanded", String(isOpen));
    });

    // Close the mobile menu after selecting a navigation link.
    mainNav.querySelectorAll("a").forEach((link) => {
        link.addEventListener("click", () => {
            mainNav.classList.remove("open");
            menuToggle.setAttribute("aria-expanded", "false");
        });
    });
}

// Display today's date in the dashboard header.
const todayLabel = document.getElementById("todayLabel");

if (todayLabel) {
    todayLabel.textContent = new Intl.DateTimeFormat("en-MY", {
        weekday: "long",
        day: "numeric",
        month: "long",
        year: "numeric"
    }).format(new Date());
}

console.log("Utara Weather dashboard UI loaded.");
