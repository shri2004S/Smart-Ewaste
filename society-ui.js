/* GreenCycle — Shared UI helpers (mobile menu + alert auto-dismiss) */
(function () {
  function initMenu() {
    var burger = document.querySelector("[data-gc-menu-toggle]");
    var drawer = document.querySelector("[data-gc-drawer]");
    if (!burger || !drawer) return;

    burger.addEventListener("click", function () {
      var isOpen = drawer.classList.toggle("open");
      burger.setAttribute("aria-expanded", isOpen ? "true" : "false");
      burger.textContent = isOpen ? "✕" : "☰";
    });
  }

  function initAutoDismissAlerts() {
    var alerts = document.querySelectorAll(".gc-alert-success[data-autodismiss]");
    if (!alerts.length) return;
    setTimeout(function () {
      alerts.forEach(function (el) {
        el.style.display = "none";
      });
    }, 5000);
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", function () {
      initMenu();
      initAutoDismissAlerts();
    });
  } else {
    initMenu();
    initAutoDismissAlerts();
  }
})();
