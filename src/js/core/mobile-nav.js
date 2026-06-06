(() => {
    const mobileIconClosed = document.getElementById("mobile-icon-closed");
    const mobileIconOpen = document.getElementById("mobile-icon-open");
    const mobileMenuToggle = document.getElementById("mobile-menu-toggle");
    const mobileMenu = document.getElementById("mobile-menu");

    if (!mobileMenuToggle || !mobileMenu || !mobileIconClosed || !mobileIconOpen) {
        return;
    }

    const toggleMobileMenu = () => {
        mobileMenu.classList.toggle("hidden");
        mobileIconClosed.classList.toggle("block");
        mobileIconClosed.classList.toggle("hidden");
        mobileIconOpen.classList.toggle("hidden");
        mobileIconOpen.classList.toggle("block");
    };

    mobileMenuToggle.addEventListener("click", toggleMobileMenu);

    const screenWidth = window.innerWidth;

    window.addEventListener("resize", () => {
        const newScreenWidth = window.innerWidth;
        if (newScreenWidth !== screenWidth && !mobileMenu.classList.contains("hidden")) {
            toggleMobileMenu();
        }
    });
})();
