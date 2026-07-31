/* ==========================================================================
   Taskly - Dashboard Logic (connects to PHP API)
   ========================================================================== */
(function () {
  "use strict";

  const API = window.APP_CONFIG.apiBase;
  const AUTHAPI = window.APP_CONFIG.authApi;

  /* ---------- State ---------- */
  let state = {
    todos: [],
    filter: "all", // all | pending | completed
    navFilter: "all", // all | today | upcoming | pending
    search: "",
  };

  /* ---------- Helpers ---------- */
  async function api(action, options = {}) {
    const url = `${API}?action=${action}${options.id ? `&id=${options.id}` : ""}`;
    const init = {
      method: options.method || "GET",
      credentials: "same-origin",
      headers: options.body ? { "Content-Type": "application/json" } : {},
    };
    if (options.body) init.body = JSON.stringify(options.body);
    if (options.params) {
      const qs = new URLSearchParams(options.params).toString();
      return fetch(`${url}&${qs}`, init).then((r) => r.json());
    }
    return fetch(url, init).then((r) => r.json());
  }

  function escapeHtml(str) {
    if (str === null || str === undefined) return "";
    return String(str)
      .replace(/&/g, "&amp;")
      .replace(/</g, "&lt;")
      .replace(/>/g, "&gt;")
      .replace(/"/g, "&quot;")
      .replace(/'/g, "&#039;");
  }

  function priorityLabel(p) {
    if (p === "high") return "High";
    if (p === "low") return "Low";
    return "Medium";
  }

  function formatTime(dateStr) {
    if (!dateStr) return "";
    const d = new Date(dateStr);
    if (isNaN(d.getTime())) return dateStr;
    return d.toLocaleTimeString([], { hour: "2-digit", minute: "2-digit" });
  }

  function isToday(dateStr) {
    if (!dateStr) return false;
    const d = new Date(dateStr);
    const t = new Date();
    return (
      d.getFullYear() === t.getFullYear() &&
      d.getMonth() === t.getMonth() &&
      d.getDate() === t.getDate()
    );
  }

  function isUpcoming(dateStr) {
    if (!dateStr) return false;
    const d = new Date(dateStr);
    const t = new Date();
    t.setHours(0, 0, 0, 0);
    return d >= t;
  }

  function showToast(message, type = "info") {
    const el = document.getElementById("toast");
    if (!el) return;
    el.textContent = message;
    el.className = "toast toast-" + type;
    el.hidden = false;
    clearTimeout(showToast._t);
    showToast._t = setTimeout(() => {
      el.hidden = true;
    }, 3000);
  }

  function showListAlert(type, msg) {
    const el = document.getElementById("list-alert");
    if (!el) return;
    el.hidden = false;
    el.className = "form-alert alert-" + type;
    el.textContent = msg;
    setTimeout(() => {
      el.hidden = true;
    }, 4000);
  }

  /* ---------- Loaders ---------- */
  async function loadTodos() {
    const loading = document.getElementById("loading-state");
    if (loading) loading.style.display = "block";

    const params = {};
    if (state.filter && state.filter !== "all") params.status = state.filter;
    if (state.search) params.search = state.search;

    const res = await api("list", { params });
    if (loading) loading.style.display = "none";

    if (!res.success) {
      showListAlert("error", res.message || "Failed to load tasks.");
      return;
    }
    state.todos = res.data || [];
    renderTodos();
    updateStats();
    renderUpcoming();
    renderWeeklyChart();
  }

  async function loadStats() {
    const res = await api("stats");
    if (!res.success || !res.data) return;
    const d = res.data;
    const all = parseInt(d.total_count || 0, 10);
    const completed = parseInt(d.completed_count || 0, 10);
    const pending = parseInt(d.pending_count || 0, 10);
    const progress = all ? Math.round((completed / all) * 100) : 0;

    setText('[data-stat="all"]', all);
    setText('[data-stat="completed"]', completed);
    setText('[data-stat="pending"]', pending);
    setText('[data-stat="progress"]', progress + "%");

    const ring = document.querySelector(".progress-ring .fill");
    if (ring) {
      const radius = ring.r.baseVal.value;
      const circumference = 2 * Math.PI * radius;
      const offset = circumference - (progress / 100) * circumference;
      ring.style.strokeDasharray = `${circumference} ${circumference}`;
      ring.style.strokeDashoffset = offset;
    }
    const percentEl = document.querySelector(".progress-ring .percent");
    if (percentEl) percentEl.textContent = progress + "%";

    // Sidebar counts
    setText('[data-count="pending"]', pending);
    setText('[data-count="upcoming"]', computeUpcomingCount());
  }

  function computeUpcomingCount() {
    return state.todos.filter(
      (t) => t.status === "pending" && isUpcoming(t.due_date),
    ).length;
  }

  function setText(sel, val) {
    document.querySelectorAll(sel).forEach((el) => (el.textContent = val));
  }

  /* ---------- Render ---------- */
  function renderTodos() {
    const list = document.getElementById("task-list");
    const empty = document.getElementById("empty-state");
    if (!list) return;

    let items = state.todos.slice();

    // Apply nav filter (today / upcoming / pending)
    if (state.navFilter === "today") {
      items = items.filter((t) => isToday(t.due_date));
    } else if (state.navFilter === "upcoming") {
      items = items.filter(
        (t) => t.status === "pending" && isUpcoming(t.due_date),
      );
    } else if (state.navFilter === "pending") {
      items = items.filter((t) => t.status === "pending");
    }

    if (items.length === 0) {
      list.innerHTML = "";
      if (empty) empty.style.display = "block";
      return;
    }
    if (empty) empty.style.display = "none";

    list.innerHTML = items.map((t) => todoRowHtml(t)).join("");
  }

  function todoRowHtml(t) {
    const completed = t.status === "completed" ? "completed" : "";
    const checked = t.status === "completed" ? "checked" : "";
    const priority = escapeHtml(t.priority || "medium");
    const time = t.due_date ? formatTime(t.due_date) : "";
    const date = t.due_date ? new Date(t.due_date).toLocaleDateString() : "";
    return `
      <li class="task-row ${completed}" data-id="${t.id}">
        <button class="task-checkbox" aria-label="Toggle task" data-action="toggle">
          <span data-icon="check"></span>
        </button>
        <div class="task-content">
          <span class="task-title">${escapeHtml(t.title)}</span>
          ${t.description ? `<span class="task-desc">${escapeHtml(t.description)}</span>` : ""}
          <div class="task-meta">
            <span class="badge badge-priority-${priority}">${priorityLabel(t.priority)}</span>
            ${date ? `<span class="task-date">📅 ${escapeHtml(date)} ${time ? "· " + escapeHtml(time) : ""}</span>` : ""}
          </div>
        </div>
        <div class="task-row-actions">
          <button class="btn-icon" data-action="delete" aria-label="Delete" title="Delete">🗑️</button>
        </div>
        <input type="checkbox" class="todo-toggle-hidden" ${checked} hidden>
      </li>
    `;
  }

  function updateStats() {
    loadStats();
  }

  function renderUpcoming() {
    const container = document.getElementById("upcoming-list");
    if (!container) return;
    const upcoming = state.todos
      .filter(
        (t) => t.status === "pending" && t.due_date && isUpcoming(t.due_date),
      )
      .sort((a, b) => new Date(a.due_date) - new Date(b.due_date))
      .slice(0, 4);

    if (upcoming.length === 0) {
      container.innerHTML =
        '<p style="color:var(--text-muted);font-size:14px;">No upcoming tasks.</p>';
      return;
    }

    container.innerHTML = upcoming
      .map((t) => {
        const d = new Date(t.due_date);
        const day = d.getDate();
        const month = d
          .toLocaleString("en-US", { month: "short" })
          .toUpperCase();
        const time = formatTime(t.due_date);
        return `
        <div class="upcoming-item">
          <div class="upcoming-date">
            <span class="day">${day}</span>
            <span class="month">${month}</span>
          </div>
          <div class="upcoming-content">
            <h4>${escapeHtml(t.title)}</h4>
            <span class="time">${time ? time : "All day"}</span>
          </div>
        </div>
      `;
      })
      .join("");
  }

  function renderWeeklyChart() {
    const container = document.getElementById("weekly-chart");
    if (!container) return;
    // Last 7 days completion distribution
    const days = ["Sun", "Mon", "Tue", "Wed", "Thu", "Fri", "Sat"];
    const today = new Date();
    today.setHours(0, 0, 0, 0);
    const counts = {};
    for (let i = 0; i < 7; i++) {
      const d = new Date(today);
      d.setDate(today.getDate() - (6 - i));
      const key = d.toISOString().slice(0, 10);
      counts[key] = 0;
    }
    state.todos.forEach((t) => {
      if (t.status === "completed" && t.due_date) {
        const key = new Date(t.due_date).toISOString().slice(0, 10);
        if (counts[key] !== undefined) counts[key]++;
      }
    });
    const max = Math.max(1, ...Object.values(counts));
    const todayIdx = today.getDay();
    container.innerHTML = Object.keys(counts)
      .map((k, i) => {
        const height = Math.max(8, Math.round((counts[k] / max) * 90));
        return `
        <div class="bar-col">
          <div class="bar" style="height: ${height}%" title="${counts[k]} task(s)"></div>
          <span class="day-label">${days[(todayIdx - 6 + i + 7) % 7]}</span>
        </div>
      `;
      })
      .join("");
  }

  /* ---------- Actions ---------- */
  async function toggleTodo(id) {
    const res = await api("toggle", { id, method: "PUT" });
    if (!res.success) {
      showToast(res.message || "Failed to update task.", "error");
      return;
    }
    showToast("Task updated.", "success");
    await loadTodos();
  }

  async function deleteTodo(id) {
    if (!confirm("Are you sure you want to delete this task?")) return;
    const res = await api("delete", { id, method: "DELETE" });
    if (!res.success) {
      showToast(res.message || "Failed to delete task.", "error");
      return;
    }
    showToast("Task deleted.", "success");
    await loadTodos();
  }

  async function createTodo(payload) {
    const res = await api("create", { method: "POST", body: payload });
    if (!res.success) {
      showListAlert("error", res.message || "Failed to add task.");
      return false;
    }
    showToast("Task added.", "success");
    return true;
  }

  /* ---------- Event Wiring ---------- */
  function wireEvents() {
    // Toggle / delete task list (event delegation)
    const list = document.getElementById("task-list");
    if (list) {
      list.addEventListener("click", (e) => {
        const row = e.target.closest(".task-row");
        if (!row) return;
        const id = parseInt(row.dataset.id, 10);
        const action = e.target.closest("[data-action]")?.dataset.action;
        if (action === "toggle") toggleTodo(id);
        if (action === "delete") deleteTodo(id);
      });
    }

    // Show / hide add-task form
    const showForm = () => {
      const sec = document.getElementById("add-task-section");
      if (sec) sec.style.display = "block";
      const title = document.getElementById("task-title");
      if (title) title.focus();
    };
    const hideForm = () => {
      const sec = document.getElementById("add-task-section");
      if (sec) sec.style.display = "none";
    };

    document
      .getElementById("btn-new-task")
      ?.addEventListener("click", showForm);
    document
      .getElementById("fab-new-task")
      ?.addEventListener("click", showForm);
    document
      .getElementById("add-task-close")
      ?.addEventListener("click", (e) => {
        e.preventDefault();
        hideForm();
      });

    // Add task submit
    const form = document.getElementById("add-task-form");
    if (form) {
      form.addEventListener("submit", async (e) => {
        e.preventDefault();
        const title = form.title.value.trim();
        if (!title) {
          showListAlert("error", "Title is required.");
          return;
        }
        const payload = {
          title,
          description: form.description.value.trim(),
          priority: form.priority.value,
          due_date: form.due_date.value || null,
        };
        const btn = document.getElementById("add-task-btn");
        if (btn) {
          btn.disabled = true;
          btn.querySelector(".btn-text").textContent = "Adding...";
        }
        const ok = await createTodo(payload);
        if (btn) {
          btn.disabled = false;
          btn.querySelector(".btn-text").textContent = "Add Task";
        }
        if (ok) {
          form.reset();
          hideForm();
          await loadTodos();
        }
      });
    }

    // Filter status dropdown
    const filter = document.getElementById("filter-status");
    if (filter) {
      filter.addEventListener("change", () => {
        state.filter = filter.value;
        loadTodos();
      });
    }

    // Search
    let searchTimer;
    const search = document.getElementById("search-input");
    if (search) {
      search.addEventListener("input", () => {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => {
          state.search = search.value.trim();
          loadTodos();
        }, 350);
      });
    }

    // Sidebar nav filters
    document.querySelectorAll(".nav-item[data-filter]").forEach((item) => {
      item.addEventListener("click", (e) => {
        e.preventDefault();
        document
          .querySelectorAll(".nav-item[data-filter]")
          .forEach((i) => i.classList.remove("active"));
        item.classList.add("active");
        state.navFilter = item.dataset.filter || "all";
        const title = document.getElementById("list-title");
        if (title) {
          const map = {
            all: "All Tasks",
            today: "Today's Tasks",
            upcoming: "Upcoming Tasks",
            pending: "Inbox",
          };
          title.textContent = map[state.navFilter] || "All Tasks";
        }
        renderTodos();
      });
    });

    // Logout
    const logout = document.getElementById("logout-link");
    if (logout) {
      logout.addEventListener("click", async (e) => {
        e.preventDefault();
        try {
          await fetch(AUTHAPI + "?action=logout", {
            method: "POST",
            credentials: "same-origin",
          });
        } catch (err) {
          /* ignore */
        }
        window.location.href = window.APP_CONFIG.logoutUrl;
      });
    }
  }

  /* ---------- Init ---------- */
  document.addEventListener("DOMContentLoaded", () => {
    wireEvents();
    loadTodos();
  });
})();
