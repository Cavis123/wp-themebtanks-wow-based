(function () {
  function init(el) {
    const slides = Array.from(el.querySelectorAll(".bt-slide"));
    if (!slides.length) return;

    const interval = parseInt(el.getAttribute("data-interval") || "4500", 10);
    let idx = 0;

    slides.forEach((s, i) => {
      s.setAttribute("aria-hidden", i === 0 ? "false" : "true");
      s.classList.toggle("is-active", i === 0);
    });

    const dots = Array.from(el.querySelectorAll(".bt-dot"));
    function setActive(n) {
      idx = (n + slides.length) % slides.length;
      slides.forEach((s, i) => {
        const active = i === idx;
        s.classList.toggle("is-active", active);
        s.setAttribute("aria-hidden", active ? "false" : "true");
      });
      dots.forEach((d, i) => d.classList.toggle("is-active", i === idx));
    }

    let timer = setInterval(() => setActive(idx + 1), interval);

    dots.forEach((d, i) => {
      d.addEventListener("click", () => {
        clearInterval(timer);
        setActive(i);
        timer = setInterval(() => setActive(idx + 1), interval);
      });
    });

    // pause on hover
    el.addEventListener("mouseenter", () => clearInterval(timer));
    el.addEventListener("mouseleave", () => {
      clearInterval(timer);
      timer = setInterval(() => setActive(idx + 1), interval);
    });
  }

  document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll(".bt-slideshow").forEach(init);
  });
})();