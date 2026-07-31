/* ==========================================================================
   Taskly - API Helper
   Centralized fetch wrapper for backend endpoints.
   ========================================================================== */
(function (global) {
  "use strict";

  // API base path - UI folder is served at /UI, so we go up one level
  const API_BASE = "../api";

  const Api = {
    base: API_BASE,

    async request(path, options = {}) {
      const url = `${API_BASE}/${path}`;
      const opts = {
        method: options.method || "GET",
        credentials: "include", // send cookies for session
        headers: {
          "Content-Type": "application/json",
          "X-Requested-With": "XMLHttpRequest",
        },
      };

      // Method override for servers that don't support PUT/DELETE
      if (opts.method === "PUT" || opts.method === "DELETE") {
        opts.headers["X-HTTP-Method-Override"] = opts.method;
      }

      if (options.body !== undefined) {
        opts.body = JSON.stringify(options.body);
      }

      try {
        const res = await fetch(url, opts);
        // Try to parse JSON response
        const text = await res.text();
        let data = null;
        try {
          data = text ? JSON.parse(text) : null;
        } catch (e) {
          data = { success: false, message: text || "Invalid server response" };
        }
        if (!res.ok && (!data || typeof data.success === "undefined")) {
          return {
            success: false,
            status: res.status,
            message: (data && data.message) || `HTTP ${res.status}`,
          };
        }
        return data || { success: res.ok, status: res.status };
      } catch (err) {
        return { success: false, message: "Network error: " + err.message };
      }
    },

    // -------- Auth --------
    login(email, password) {
      return this.request("auth.php?action=login", {
        method: "POST",
        body: { email, password },
      });
    },

    register(username, email, password, password_confirm) {
      return this.request("auth.php?action=register", {
        method: "POST",
        body: { username, email, password, password_confirm },
      });
    },

    logout() {
      return this.request("auth.php?action=logout", { method: "POST" });
    },

    me() {
      return this.request("auth.php?action=me", { method: "GET" });
    },

    // -------- Todos --------
    listTodos(params = {}) {
      const qs = new URLSearchParams({ action: "list", ...params }).toString();
      return this.request(`todos.php?${qs}`, { method: "GET" });
    },

    stats() {
      return this.request("todos.php?action=stats", { method: "GET" });
    },

    createTodo(data) {
      return this.request("todos.php?action=create", {
        method: "POST",
        body: data,
      });
    },

    updateTodo(id, data) {
      return this.request(`todos.php?action=update&id=${id}`, {
        method: "POST",
        body: { _method: "PUT", ...data },
      });
    },

    toggleTodo(id) {
      return this.request(`todos.php?action=toggle&id=${id}`, {
        method: "POST",
        body: { _method: "PUT" },
      });
    },

    deleteTodo(id) {
      return this.request(`todos.php?action=delete&id=${id}`, {
        method: "POST",
        body: { _method: "DELETE" },
      });
    },
  };

  // Notification helper (simple toast)
  Api.toast = function (message, type = "info") {
    let host = document.getElementById("toast-host");
    if (!host) {
      host = document.createElement("div");
      host.id = "toast-host";
      host.style.cssText =
        "position:fixed;top:24px;right:24px;z-index:9999;display:flex;flex-direction:column;gap:8px;";
      document.body.appendChild(host);
    }
    const el = document.createElement("div");
    const colors = {
      success: "#22c55e",
      error: "#ef4444",
      info: "#6366f1",
      warning: "#f59e0b",
    };
    el.style.cssText = `background:${colors[type] || colors.info};color:#fff;padding:12px 18px;border-radius:12px;font-size:14px;box-shadow:0 10px 30px rgba(0,0,0,.15);max-width:320px;animation:slideIn .3s ease`;
    el.textContent = message;
    host.appendChild(el);
    setTimeout(() => {
      el.style.opacity = "0";
      el.style.transition = "opacity .3s";
      setTimeout(() => el.remove(), 300);
    }, 3500);
  };

  global.Api = Api;
})(window);
