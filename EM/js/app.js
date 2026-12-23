/**
 * General UI Helpers: Mobile sidebar drawer, photo preview, alert dismiss, delete confirm.
 */

(function () {
  // Mobile sidebar toggle
  const toggleBtn = document.getElementById("menuToggle");
  const sidebar = document.getElementById("sidebar");
  const overlay = document.getElementById("sidebarOverlay");

  function closeSidebar() {
    if (sidebar) sidebar.classList.remove("open");
    if (overlay) overlay.classList.remove("open");
  }

  if (toggleBtn && sidebar && overlay) {
    toggleBtn.addEventListener("click", function () {
      sidebar.classList.toggle("open");
      overlay.classList.toggle("open");
    });
    overlay.addEventListener("click", closeSidebar);
  }

  // Dismiss alerts
  document.querySelectorAll(".alert-close").forEach(function (btn) {
    btn.addEventListener("click", function () {
      const alert = btn.closest(".alert");
      if (alert) alert.remove();
    });
  });

  // Photo upload live preview
  document.querySelectorAll("[data-preview-target]").forEach(function (input) {
    input.addEventListener("change", function () {
      const targetId = input.getAttribute("data-preview-target");
      const preview = document.getElementById(targetId);
      if (preview && input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function (ev) {
          preview.src = ev.target.result;
        };
        reader.readAsDataURL(input.files[0]);
      }
    });
  });

  // Confirmation prompt on destructive forms
  document.querySelectorAll("form[data-confirm]").forEach(function (form) {
    form.addEventListener("submit", function (e) {
      const msg = form.getAttribute("data-confirm") || "Are you sure?";
      if (!window.confirm(msg)) {
        e.preventDefault();
      }
    });
  });
})();
