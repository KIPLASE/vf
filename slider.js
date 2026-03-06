(() => {
  const initSlider = (root) => {
    const slides = Array.from(root.querySelectorAll("[data-slide]"));
    const dots = Array.from(root.querySelectorAll(".slider__dot"));
    const prev = root.querySelector(".slider__nav--prev");
    const next = root.querySelector(".slider__nav--next");

    if (!slides.length || dots.length !== slides.length) return;

    let i = slides.findIndex((x) => x.classList.contains("is-active"));
    if (i < 0) i = 0;

    const set = (n) => {
      i = (n + slides.length) % slides.length;
      slides.forEach((s, idx) => s.classList.toggle("is-active", idx === i));
      dots.forEach((d, idx) => d.classList.toggle("is-active", idx === i));
    };

    const step = (dir) => set(i + dir);

    let timer = null;
    const start = () => {
      stop();
      timer = setInterval(() => step(1), 4000);
    };
    const stop = () => {
      if (timer) clearInterval(timer);
      timer = null;
    };

    prev?.addEventListener("click", () => { step(-1); start(); });
    next?.addEventListener("click", () => { step(1); start(); });

    dots.forEach((d, idx) => {
      d.addEventListener("click", () => { set(idx); start(); });
    });

    root.addEventListener("mouseenter", stop);
    root.addEventListener("mouseleave", start);
    root.addEventListener("focusin", stop);
    root.addEventListener("focusout", start);

    set(i);
    start();
  };

  const boot = () => {
    document.querySelectorAll("[data-slider]").forEach(initSlider);
  };

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", boot);
  } else {
    boot();
  }
})();