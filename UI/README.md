# Taskly — Premium SaaS Todo UI

A production-ready, pixel-perfect **Taskly** todo app UI inspired by Linear, Notion and modern SaaS dashboards. Built with pure **HTML5 + CSS3 + Vanilla JS** — no frameworks, no build step.

![Status](https://img.shields.io/badge/Status-Production%20Ready-6366F1?style=flat-square)
![Stack](https://img.shields.io/badge/Stack-HTML%20%7C%20CSS%20%7C%20JS-8B5CF6?style=flat-square)
![License](https://img.shields.io/badge/License-MIT-22C55E?style=flat-square)

---

## ✨ Features

- 🎨 **Premium SaaS Design** — Linear / Notion inspired
- 🌗 **Light & Dark Mode** with smooth color transitions
- 📱 **Fully Responsive** — Desktop, Tablet & Mobile
- 🧩 **Reusable Components** — cards, badges, buttons, form elements
- ✨ **Micro-animations** — hover, transform, fade-in
- 🎯 **Accessible** — semantic HTML, ARIA labels, keyboard friendly
- 🚀 **Zero Dependencies** — pure HTML / CSS / JS

---

## 📂 File Structure

```
UI/
├── auth.html              # Sign In / Sign Up page
├── dashboard.html         # Main dashboard
│
├── assets/
│   ├── css/
│   │   └── style.css      # Complete design system
│   │
│   ├── js/
│   │   └── app.js         # Theme, tabs, sidebar, tasks, charts
│   │
│   └── images/
│       ├── logo.svg              # Purple checkmark logo
│       ├── auth-illustration.svg # Auth page illustration
│       ├── avatar.svg            # Default user avatar
│       ├── google.svg            # Google icon
│       └── github.svg            # GitHub icon
│
└── README.md
```

---

## 🎨 Design System

### Color Tokens

**Light Mode**
| Token | Value |
|---|---|
| `--bg` | `#F8FAFC` |
| `--card` | `#FFFFFF` |
| `--border` | `#E5E7EB` |
| `--text` | `#0F172A` |
| `--muted` | `#64748B` |
| `--primary` | `#6366F1` |
| `--primary-light` | `#8B5CF6` |
| `--success` | `#22C55E` |
| `--warning` | `#F59E0B` |
| `--danger` | `#EF4444` |

**Dark Mode** — same gradient accents, deep navy background, slate cards.

### Typography

- **Font:** Inter (Google Fonts)
- **Sizes:** 12 / 14 / 16 / 18 / 24 / 32 px
- **Weights:** 400 / 500 / 600 / 700

### Spacing Scale

4 · 8 · 12 · 16 · 24 · 32 · 40 · 48

### Border Radius

12 · 16 · 20 · 24

---

## 🖥️ Pages

### 1. Authentication — `auth.html`

- **Two-column layout** (1400px container, 90vh)
- **Left:** Logo, illustration, welcome message
- **Right:** Tabbed form (Sign In / Sign Up) with social login (Google, GitHub)
- Mobile: single column, illustration moves to top

### 2. Dashboard — `dashboard.html`

- **Three-column grid:** Sidebar (280px) · Main · Right panel (320px)
- **Sidebar:** Logo, "+ New Task" CTA, navigation, my lists, footer
- **Header:** Search, notifications, theme toggle, profile
- **Stats Cards:** All Tasks, Completed, In Progress, Pending
- **Today's Tasks:** Checkbox, category badge, time, favorite, more menu
- **Right Panel:** Upcoming tasks, productivity (progress ring + bar chart)
- **Mobile:** Slide-out sidebar, bottom navigation, floating action button

---

## ⚙️ JavaScript Modules

All wired in `assets/js/app.js`:

- `injectIcons()` — Replaces `<span data-icon="...">` with inline SVG
- `initTheme()` / `toggleTheme()` — Light / Dark mode (persisted in localStorage)
- `initAuthTabs()` — Switches between Sign In / Sign Up
- `initSidebar()` — Mobile slide-out menu with overlay
- `initTaskToggle()` — Checkbox toggles task completion
- `initFavorites()` — Star / unstar tasks
- `updateStats()` — Recalculates stat cards + progress ring on every change
- `initPasswordToggle()` — Show / hide password
- `initBottomNav()` / `initNavItems()` — Active state management

---

## 🚀 How to Use

1. Open the project in any modern browser:
   ```bash
   # Just open the file
   open auth.html
   open dashboard.html
   ```
2. Or serve it locally with any static server:

   ```bash
   # Python
   python -m http.server 8000

   # Node (npx)
   npx serve .

   # PHP built-in
   php -S localhost:8000
   ```

3. Navigate to `http://localhost:8000/auth.html`

---

## 🧪 Browser Support

- ✅ Chrome / Edge (latest)
- ✅ Firefox (latest)
- ✅ Safari (latest)
- ✅ Mobile Safari & Chrome Android

---

## 📐 Responsive Breakpoints

| Breakpoint | Behavior                                                        |
| ---------- | --------------------------------------------------------------- |
| `≤ 1200px` | Right panel moves below main, 2-col layout                      |
| `≤ 900px`  | Auth: single column                                             |
| `≤ 768px`  | Sidebar becomes slide-out, FAB & bottom nav appear, 2-col stats |
| `≤ 480px`  | Social buttons stack, illustration hidden                       |

---

## 🎯 Design Highlights

- **Glassmorphism** — subtle shadows + soft gradient backgrounds
- **Purple gradient identity** — `#6366F1 → #8B5CF6` on primary actions
- **Card hover lift** — `transform: translateY(-4px)` with shadow scaling
- **Sticky elements** — header & sidebar stay in view on scroll
- **Animated chart** — progress ring animates on load
- **Smooth tab transition** — animated purple underline

---

## 📜 License

MIT — free to use, modify and ship in personal or commercial projects.

---

**Crafted with care for premium SaaS experiences** 💜
