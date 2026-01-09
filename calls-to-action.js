function whatshap_message() {
  window.location.href =
    "https://wa.me/9560034244?text=Hello%20I%20want%20to%20know%20about%20your%20services";
}

function Call_to_action() {
  window.location.href = "tel:919876543210";
}

let btns = document.querySelectorAll(".ai-pricing .ai-pricing-cards .wp-btn");

btns.forEach((bn, i) => {
  bn.innerHTML = "Get Pricing";
  bn.addEventListener("click", () => {
    window.location.href =
      "https://wa.me/919560034244?text=I%20want%20AI%20SEO%20service%20price";
  });
});

let seo_package_btns = document.querySelectorAll(
  ".seo-package-container .packeges-card .btn-div button"
);

seo_package_btns.forEach((btn, i) => {
  btn.addEventListener("click", () => {
    window.location.href =
      "https://wa.me/919560034244?text=I%20want%20SEO%20package%20price";
  });
});
