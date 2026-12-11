(function () {
    "use strict";

    /* ---- Scroll-to-content button ---- */
    var scrollBtn = document.getElementById("go-to-bottom");
    if (scrollBtn) {
        scrollBtn.addEventListener("click", function () {
            var target = document.getElementById("go-to-bottom-div");
            if (target) {
                target.scrollIntoView({ behavior: "smooth", block: "start" });
            }
        });
    }

    /* ---- Mobile menu ---- */
    var mobileBtn = document.getElementById("mobile-btn");
    var mobileClose = document.getElementById("mobile-close");
    var mobileMenu = document.getElementById("mobile-menu");
    var mobileOverlay = document.getElementById("mobile-overlay");
    var mobileIcon = document.getElementById("nav-btn-icon");

    function openMobileMenu() {
        if (!mobileMenu) return;
        mobileMenu.classList.add("is-open");
        mobileMenu.setAttribute("aria-hidden", "false");
        if (mobileOverlay) mobileOverlay.classList.add("is-visible");
        if (mobileIcon) mobileIcon.className = "bi-x-lg";
        document.body.style.overflow = "hidden";
    }

    function closeMobileMenu() {
        if (!mobileMenu) return;
        mobileMenu.classList.remove("is-open");
        mobileMenu.setAttribute("aria-hidden", "true");
        if (mobileOverlay) mobileOverlay.classList.remove("is-visible");
        if (mobileIcon) mobileIcon.className = "bi-list";
        document.body.style.overflow = "";
    }

    if (mobileBtn) mobileBtn.addEventListener("click", openMobileMenu);
    if (mobileClose) mobileClose.addEventListener("click", closeMobileMenu);
    if (mobileOverlay) mobileOverlay.addEventListener("click", closeMobileMenu);

    /* ---- Mobile submenu accordion ---- */
    var toggleBtns = document.querySelectorAll(".mobile-dropdown-toggle");
    toggleBtns.forEach(function (btn) {
        btn.addEventListener("click", function () {
            var parent = btn.closest(".has-dropdown");
            var submenu = parent
                ? parent.querySelector(".mobile-submenu")
                : null;
            var arrow = btn.querySelector(".mobile-arrow");
            var isOpen = btn.getAttribute("aria-expanded") === "true";

            /* Close siblings */
            document.querySelectorAll(".has-dropdown").forEach(function (el) {
                var sibBtn = el.querySelector(".mobile-dropdown-toggle");
                var sibSub = el.querySelector(".mobile-submenu");
                var sibArrow = sibBtn
                    ? sibBtn.querySelector(".mobile-arrow")
                    : null;
                if (el !== parent) {
                    if (sibBtn) sibBtn.setAttribute("aria-expanded", "false");
                    if (sibSub) sibSub.style.maxHeight = null;
                    if (sibArrow) sibArrow.style.transform = "";
                }
            });

            if (isOpen) {
                btn.setAttribute("aria-expanded", "false");
                if (submenu) submenu.style.maxHeight = null;
                if (arrow) arrow.style.transform = "";
            } else {
                btn.setAttribute("aria-expanded", "true");
                if (submenu)
                    submenu.style.maxHeight = submenu.scrollHeight + "px";
                if (arrow) arrow.style.transform = "rotate(180deg)";
            }
        });
    });

    /* ---- Sticky navbar on scroll (non-home pages) ---- */
    var desktopNav = document.getElementById("desktop-nav");
    if (
        desktopNav &&
        !document.querySelector(".header-nav.small-header") === false
    ) {
        /* small-header pages: nav is already sticky via CSS */
    }

    /* ---- Scroll-reveal header hide on fullscreen home ---- */
    var header = document.getElementById("header");
    if (header && !header.classList.contains("small-header")) {
        var nav = header.querySelector(".navigation");
        var lastScroll = 0;
        window.addEventListener(
            "scroll",
            function () {
                var current = window.pageYOffset;
                if (current > lastScroll && current > 80) {
                    /* scrolling down — hide navbar */
                    if (nav) nav.style.transform = "translateY(-100%)";
                } else {
                    /* scrolling up — show navbar */
                    if (nav) nav.style.transform = "translateY(0)";
                }
                lastScroll = current <= 0 ? 0 : current;
            },
            { passive: true },
        );
    }
})();
