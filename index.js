const input = document.getElementById("canadaPhone");

input.addEventListener("input", (e) => {
  let value = e.target.value.replace(/\D/g, "");

  // limit to 11 digits
  if (value.length > 11) {
    value = value.slice(0, 11);
  }

  // force +1 country code
  if (!value.startsWith("1")) {
    value = "1" + value;
  }

  let formatted = "+1";

  if (value.length > 1) {
    formatted += " (" + value.substring(1, 4);
  }
  if (value.length >= 5) {
    formatted += ") " + value.substring(4, 7);
  }
  if (value.length >= 8) {
    formatted += "-" + value.substring(7, 11);
  }

  e.target.value = formatted;
});

// prevent non-number keys
input.addEventListener("keydown", (e) => {
  if (
    !/[0-9]/.test(e.key) &&
    !["Backspace", "Delete", "ArrowLeft", "ArrowRight", "Tab"].includes(e.key)
  ) {
    e.preventDefault();
  }
});
// GSAP

gsap.registerPlugin(ScrollTrigger);
const images = document.querySelectorAll(".service-image-box");
const sections = document.querySelectorAll(".service-block");

/* Z-index stacking */
images.forEach((img, i) => {
  img.style.zIndex = images.length - i;
});

/* Initial state */
gsap.set(images, {
  clipPath: "inset(0 0 0 0)",
});

/* Animation */
const revealAnim = gsap.to(".service-image-box:not(:last-child)", {
  clipPath: "inset(0 0 100% 0)",
  stagger: 1,
  ease: "none",
});

/* ScrollTrigger */
ScrollTrigger.create({
  trigger: ".service-section",
  start: "top top",
  end: "bottom bottom",
  scrub: 1,
  animation: revealAnim,
});
// GASP

const swiper = new Swiper(".card-wrapper", {
  loop: true,

  autoplay: {
    delay: 1500,
    pauseOnMouseEnter: true,
  },
  spaceBetween: 30,
  // If we need pagination
  pagination: {
    el: ".swiper-pagination",
    clickable: true,
    dynamicBullets: true,
  },

  // Navigation arrows
  navigation: {
    nextEl: ".swiper-button-next",
    prevEl: ".swiper-button-prev",
  },
  breakpoints: {
    0: {
      slidesPerView: 1,
    },
    768: {
      slidesPerView: 1,
    },
    1024: {
      slidesPerView: 2,
    },
    1250: {
      slidesPerView: 3,
    },
  },
});
