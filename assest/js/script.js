//  --------------- Top Builder --------------------
const slider = document.getElementById("builderSlider");
const leftBtn = document.getElementById("leftBtn");
const rightBtn = document.getElementById("rightBtn");

/* Button Scroll */

rightBtn.addEventListener("click", () => {
  slider.scrollBy({ left: 250, behavior: "smooth" });
});

leftBtn.addEventListener("click", () => {
  slider.scrollBy({ left: -250, behavior: "smooth" });
});

/* Auto Scroll (Optional) */

let autoScroll = setInterval(() => {
  slider.scrollBy({ left: 1, behavior: "smooth" });

  if (slider.scrollLeft + slider.clientWidth >= slider.scrollWidth) {
    slider.scrollLeft = 0;
  }
}, 40);

/* Pause on Hover */

slider.addEventListener("mouseenter", () => {
  clearInterval(autoScroll);
});

slider.addEventListener("mouseleave", () => {
  autoScroll = setInterval(() => {
    slider.scrollBy({ left: 1, behavior: "smooth" });

    if (slider.scrollLeft + slider.clientWidth >= slider.scrollWidth) {
      slider.scrollLeft = 0;
    }
  }, 40);
});

// --------------- Features Property -----------------


