/**
 * Admin panel interactions: sidebar toggle, delete confirmations, and the
 * live percentage readout on the skill form.
 */
(() => {
  "use strict";

  const doc = document;

  doc.addEventListener("DOMContentLoaded", () => {
    // --- Sidebar (mobile) --------------------------------------------------
    const side = doc.querySelector("[data-admin-side]");
    const toggle = doc.querySelector("[data-admin-toggle]");

    if (side && toggle) {
      toggle.addEventListener("click", () => side.classList.toggle("open"));

      doc.addEventListener("click", (event) => {
        if (window.innerWidth > 900) return;
        if (side.contains(event.target) || toggle.contains(event.target)) return;
        side.classList.remove("open");
      });
    }

    // --- Confirm destructive submits ---------------------------------------
    doc.querySelectorAll("form[data-confirm]").forEach((form) => {
      form.addEventListener("submit", (event) => {
        if (!window.confirm(form.getAttribute("data-confirm"))) {
          event.preventDefault();
        }
      });
    });

    // --- Range readout ------------------------------------------------------
    doc.querySelectorAll("[data-range]").forEach((range) => {
      const output = doc.querySelector("[data-range-out]");
      if (!output) return;
      range.addEventListener("input", () => {
        output.textContent = range.value;
      });
    });

    // --- Auto-dismiss success alerts ---------------------------------------
    doc.querySelectorAll(".alert.success").forEach((alert) => {
      setTimeout(() => {
        alert.style.transition = "opacity .4s ease";
        alert.style.opacity = "0";
        setTimeout(() => alert.remove(), 400);
      }, 4000);
    });
  });
})();
