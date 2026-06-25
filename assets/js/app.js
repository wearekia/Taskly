/**
 * Todo App - Frontend JavaScript
 */

const API_BASE = "/todo-app/api/todos.php";

// اعتبارسنجی ساده فرم‌ها
document.addEventListener("DOMContentLoaded", () => {
  const forms = document.querySelectorAll("form");
  forms.forEach((form) => {
    form.addEventListener("submit", (e) => {
      const required = form.querySelectorAll("[required]");
      let valid = true;
      required.forEach((input) => {
        if (!input.value.trim()) {
          input.style.borderColor = "var(--danger)";
          valid = false;
        } else {
          input.style.borderColor = "";
        }
      });
      if (!valid) e.preventDefault();
    });
  });

  // تغییر وضعیت تسک (toggle) با کلیک روی checkbox
  document.querySelectorAll(".todo-toggle").forEach((cb) => {
    cb.addEventListener("change", async (e) => {
      const item = e.target.closest(".todo-item");
      const id = item.dataset.id;
      try {
        const res = await fetch(`${API_BASE}?action=toggle&id=${id}`, {
          method: "PUT",
        });
        const data = await res.json();
        if (data.success) {
          item.classList.toggle("completed");
        }
      } catch (err) {
        console.error("خطا در تغییر وضعیت:", err);
      }
    });
  });

  // حذف تسک
  document.querySelectorAll(".btn-delete").forEach((btn) => {
    btn.addEventListener("click", async (e) => {
      const item = e.target.closest(".todo-item");
      const id = item.dataset.id;
      if (!confirm("آیا از حذف این تسک مطمئن هستید؟")) return;

      try {
        const res = await fetch(`${API_BASE}?action=delete&id=${id}`, {
          method: "DELETE",
        });
        const data = await res.json();
        if (data.success) {
          item.style.transition = "opacity 0.3s";
          item.style.opacity = "0";
          setTimeout(() => item.remove(), 300);
        }
      } catch (err) {
        console.error("خطا در حذف:", err);
      }
    });
  });

  // ناپدید شدن خودکار alert پس از 4 ثانیه
  document.querySelectorAll(".alert").forEach((alert) => {
    setTimeout(() => {
      alert.style.transition = "opacity 0.5s";
      alert.style.opacity = "0";
      setTimeout(() => alert.remove(), 500);
    }, 4000);
  });
});
