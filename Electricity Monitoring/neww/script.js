// index.js - ticker, hero slider, language snippets (instant text swap)
document.addEventListener("DOMContentLoaded", () => {
    // ---------- TICKER ----------
    const tickerEl = document.getElementById("ticker-text");
    async function loadTicker() {
        try {
            const res = await fetch("/api/ticker", { cache: "no-store" });
            if (!res.ok) throw new Error("no ticker");
            const data = await res.json();
            const msg = (typeof data === "string") ? data : (data?.message || "");
            tickerEl.textContent = msg || "Maximum Demand Catered: 20581 MW — Save Energy, Save Future.";
        } catch (err) {
            tickerEl.textContent = "Maximum Demand Catered: 20581 MW — Save Energy, Save Future.";
        }
    }
    loadTicker();
    setInterval(loadTicker, 300000);

    // ---------- HERO SLIDER ----------
    const slider = document.getElementById("heroSlider");
    const slides = slider.querySelectorAll(".slide");
    let current = 0;
    let autoPlayTimer = null;

    function showSlide(idx) {
        current = (idx + slides.length) % slides.length;
        slider.style.transform = `translateX(-${current * 100}%)`;
    }

    function nextSlide() { showSlide(current + 1); }
    function prevSlide() { showSlide(current - 1); }

    document.getElementById("nextSlide").addEventListener("click", () => { nextSlide(); resetAutoPlay(); });
    document.getElementById("prevSlide").addEventListener("click", () => { prevSlide(); resetAutoPlay(); });

    function startAutoPlay() { stopAutoPlay(); autoPlayTimer = setInterval(nextSlide, 6000); }
    function stopAutoPlay() { if (autoPlayTimer) clearInterval(autoPlayTimer); autoPlayTimer = null; }
    function resetAutoPlay() { startAutoPlay(); }

    showSlide(0);
    startAutoPlay();

    slider.addEventListener("mouseenter", stopAutoPlay);
    slider.addEventListener("mouseleave", startAutoPlay);

    // ---------- LANGUAGE SWITCH (simple keys)
    const translations = {
        en: {
            "nav-home": "Home", "nav-about": "About", "nav-planner": "Power Planner", "nav-login": "Login", "nav-register": "Register",
            "hero-1-title": "Monitor. Automate. Save.", "hero-1-sub": "Real-time energy insights that help you reduce consumption and cost.", "hero-cta": "Get Started",
            "hero-2-title": "Smart Automation for Buildings", "hero-2-sub": "Automate devices using intelligent rules and sensor data.", "hero-2-cta": "Open Power Planner",
            "hero-3-title": "Insights & Billing", "hero-3-sub": "Track monthly consumption and get actionable recommendations.", "hero-3-cta": "View Consumption",
            "about-title": "About Smart Energy Monitor", "about-paragraph": "Smart Energy Monitor provides device-level monitoring, intelligent automation, and analytics to optimize energy usage for institutions and businesses. Deploy sensors, view alerts, and plan power requirements using our Power Planner tool.",
            "about-feat-1": "Real-time monitoring & device-level insights", "about-feat-2": "Automated control & scheduling", "about-feat-3": "Billing analytics & reports", "about-feat-4": "Power Planner for room-level design",
            "features-heading": "Key Features", "ft-1": "Real-time Monitoring", "ft-2": "Smart Automation", "ft-3": "Power Planner", "ft-4": "Alerts & Reports"
        },
        hi: { /* same keys in hindi — omitted for brevity in this paste */ },
        mr: { /* same keys in marathi — omitted for brevity in this paste */ }
    };

    const applyLanguage = (lang) => {
        const nodes = document.querySelectorAll("[data-key]");
        nodes.forEach(node => {
            const k = node.getAttribute("data-key");
            if (translations[lang] && translations[lang][k]) node.textContent = translations[lang][k];
        });
    };

    const langSelect = document.getElementById("language-select");
    if (langSelect) {
        langSelect.addEventListener("change", (e) => applyLanguage(e.target.value));
        applyLanguage("en"); // default
    }
});
