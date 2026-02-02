document.addEventListener("DOMContentLoaded", () => {
  const sidebar = document.getElementById("sidebar");

  // Toggle sidebar collapse on double click
  if (sidebar) {
    sidebar.addEventListener("dblclick", () => {
      sidebar.classList.toggle("collapsed");
    });
  }

  // ===============================
  // LOGOUT HANDLER
  // ===============================
  window.logout = function () {
    alert("You have been logged out successfully!");
    window.location.href = "login.html";
  };

  // ===============================
  // NUMBER COUNTER ANIMATION
  // ===============================
  const counters = document.querySelectorAll("#powerUsage, #activeDevices, #alertCount, #estBill");
  counters.forEach((counter) => {
    const targetValue = parseFloat(counter.textContent.replace(/[₹,]/g, ""));
    counter.textContent = "0";

    let duration = 2000;
    let startTime = null;

    function updateCounter(timestamp) {
      if (!startTime) startTime = timestamp;
      const progress = Math.min((timestamp - startTime) / duration, 1);
      const current = Math.floor(progress * targetValue);
      counter.textContent = counter.id === "estBill" ? `₹${current}` : current;
      if (progress < 1) requestAnimationFrame(updateCounter);
    }

    requestAnimationFrame(updateCounter);
  });

  // ===============================
  // SECTION FADE-IN ON SCROLL
  // ===============================
  const fadeElements = document.querySelectorAll(".fadeUp");
  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.style.opacity = "1";
          entry.target.style.transform = "translateY(0)";
        }
      });
    },
    { threshold: 0.1 }
  );

  fadeElements.forEach((el) => {
    el.style.opacity = "0";
    el.style.transform = "translateY(20px)";
    observer.observe(el);
  });
});
