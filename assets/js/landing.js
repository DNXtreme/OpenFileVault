document.addEventListener("DOMContentLoaded", function () {
    var nav = document.getElementById("topnav");
    var toggle = document.getElementById("navToggle");
    var links = document.getElementById("navLinks");
    var menuOpen = false;

    /* --- HAMBURGER TOGGLE --- */
    if (toggle && links) {
        toggle.addEventListener("click", function () {
            menuOpen = !menuOpen;
            links.classList.toggle("open", menuOpen);
            toggle.classList.toggle("menu-open", menuOpen);
            document.body.style.overflow = menuOpen ? "hidden" : "";
        });
        links.querySelectorAll("a").forEach(function (a) {
            a.addEventListener("click", function () {
                menuOpen = false;
                links.classList.remove("open");
                toggle.classList.remove("menu-open");
                document.body.style.overflow = "";
            });
        });
    }

    /* --- NAV SCROLL --- */
    if (nav) {
        var scrolled = false;
        window.addEventListener("scroll", function () {
            var s = window.scrollY > 40;
            if (s !== scrolled) {
                scrolled = s;
                nav.classList.toggle("scrolled", s);
            }
        });
    }

    /* --- SMOOTH SCROLL --- */
    document.querySelectorAll('a[href^="#"]').forEach(function (a) {
        a.addEventListener("click", function (e) {
            var target = document.querySelector(a.getAttribute("href"));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: "smooth", block: "start" });
            }
        });
    });

    /* --- APPLE-GRADE SCROLL REVEAL --- */
    var reveals = document.querySelectorAll(".reveal, .text-reveal, .scale-reveal, .slide-left, .slide-right");
    if (reveals.length && "IntersectionObserver" in window) {
        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add("visible");
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12, rootMargin: "0px 0px -50px 0px" });
        reveals.forEach(function (el) { observer.observe(el); });
    } else {
        reveals.forEach(function (el) { el.classList.add("visible"); });
    }

    /* --- ANIMATED COUNTERS --- */
    var counters = document.querySelectorAll("[data-count]");
    if (counters.length && "IntersectionObserver" in window) {
        var cObserver = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    animateCounter(entry.target);
                    cObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });
        counters.forEach(function (el) { cObserver.observe(el); });
    }

    function animateCounter(el) {
        var target = el.getAttribute("data-count");
        var prefix = el.getAttribute("data-prefix") || "";
        var suffix = el.getAttribute("data-suffix") || "";
        var isNumber = /^\d+/.test(target);
        if (!isNumber) {
            el.textContent = prefix + target + suffix;
            return;
        }
        var num = parseInt(target, 10);
        var duration = 1400;
        var start = performance.now();
        function tick(now) {
            var elapsed = now - start;
            var progress = Math.min(elapsed / duration, 1);
            var eased = 1 - Math.pow(1 - progress, 4);
            var current = Math.round(eased * num);
            el.textContent = prefix + current + suffix;
            if (progress < 1) requestAnimationFrame(tick);
        }
        requestAnimationFrame(tick);
    }

    /* --- FEATURE CARD MOUSE TRACKING (radial gradient follow) --- */
    var feats = document.querySelectorAll(".lp-feat");
    feats.forEach(function (feat) {
        feat.addEventListener("mousemove", function (e) {
            var rect = feat.getBoundingClientRect();
            var x = ((e.clientX - rect.left) / rect.width) * 100;
            var y = ((e.clientY - rect.top) / rect.height) * 100;
            feat.style.setProperty("--mx", x + "%");
            feat.style.setProperty("--my", y + "%");
        });
    });

    /* --- TERMINAL TYPING EFFECT --- */
    var termBody = document.querySelector(".lp-term-body");
    if (termBody) {
        var lines = termBody.innerHTML.split("\n");
        termBody.innerHTML = "";
        termBody.style.opacity = "1";
        var i = 0;
        function typeLine() {
            if (i < lines.length) {
                var line = document.createElement("div");
                line.innerHTML = lines[i];
                line.style.opacity = "0";
                line.style.transform = "translateY(4px)";
                line.style.transition = "opacity .3s, transform .3s";
                termBody.appendChild(line);
                requestAnimationFrame(function () {
                    line.style.opacity = "1";
                    line.style.transform = "translateY(0)";
                });
                i++;
                var delay = lines[i - 1].indexOf("cmd") > -1 ? 120 : 60;
                setTimeout(typeLine, delay);
            }
        }
        if ("IntersectionObserver" in window) {
            var termObserver = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        setTimeout(typeLine, 400);
                        termObserver.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.3 });
            termObserver.observe(termBody);
        } else {
            typeLine();
        }
    }

    /* --- STAT VALUE GLOW ON HOVER --- */
    var stats = document.querySelectorAll(".lp-stat");
    stats.forEach(function (stat) {
        stat.addEventListener("mouseenter", function () {
            var val = stat.querySelector(".lp-stat-val");
            if (val) val.style.textShadow = "0 0 25px rgba(34,197,94,.4)";
        });
        stat.addEventListener("mouseleave", function () {
            var val = stat.querySelector(".lp-stat-val");
            if (val) val.style.textShadow = "none";
        });
    });
});
