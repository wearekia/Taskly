<?php
require_once __DIR__ . '/../config.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: auth.php');
    exit;
}
$user = $_SESSION['user'] ?? null;
if (!$user) {
    require_once __DIR__ . '/../classes/Database.php';
    $db = Database::getConnection();
    $stmt = $db->prepare("SELECT id, username, email, full_name, avatar, theme FROM users WHERE id = :id");
    $stmt->execute(['id' => $_SESSION['user_id']]);
    $user = $stmt->fetch();
    $_SESSION['user'] = $user;
}
$displayName = !empty($user['full_name']) ? $user['full_name'] : ($user['username'] ?? 'User');
?>
<!doctype html>
<html lang="en" data-theme="light">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Dashboard — Taskly</title>
    <link rel="icon" type="image/svg+xml" href="assets/images/logo.svg" />
    <link rel="stylesheet" href="assets/css/style.css" />
  </head>
  <body>
    <div class="dashboard">
      <!-- Sidebar Overlay (mobile) -->
      <div class="sidebar-overlay"></div>

      <!-- Sidebar -->
      <aside class="sidebar">
        <a href="dashboard.php" class="logo">
          <img src="assets/images/logo.svg" alt="Taskly" />
          <span>Taskly</span>
        </a>

        <button class="btn-new-task">
          <span data-icon="plus"></span>
          <span>New Task</span>
        </button>

        <nav>
          <div class="nav-section">
            <a href="#" class="nav-item active" data-nav>
              <span data-icon="grid"></span>
              <span>Dashboard</span>
            </a>
            <a href="#" class="nav-item" data-nav>
              <span data-icon="sun2"></span>
              <span>Today</span>
            </a>
            <a href="#" class="nav-item" data-nav>
              <span data-icon="calendar"></span>
              <span>Upcoming</span>
              <span class="count">5</span>
            </a>
            <a href="#" class="nav-item" data-nav>
              <span data-icon="inbox"></span>
              <span>Inbox</span>
              <span class="count">3</span>
            </a>
          </div>

          <div class="nav-section">
            <div class="nav-title">My Lists</div>
            <a href="#" class="nav-item" data-nav>
              <span class="dot" style="background: var(--cat-work)"></span>
              <span>Work</span>
              <span class="count">12</span>
            </a>
            <a href="#" class="nav-item" data-nav>
              <span class="dot" style="background: var(--cat-study)"></span>
              <span>Study</span>
              <span class="count">8</span>
            </a>
            <a href="#" class="nav-item" data-nav>
              <span class="dot" style="background: var(--cat-personal)"></span>
              <span>Personal</span>
              <span class="count">4</span>
            </a>
            <a href="#" class="nav-item" data-nav>
              <span class="dot" style="background: var(--cat-shopping)"></span>
              <span>Shopping</span>
              <span class="count">6</span>
            </a>
            <a href="#" class="nav-item" data-nav>
              <span class="dot" style="background: var(--cat-ideas)"></span>
              <span>Ideas</span>
              <span class="count">9</span>
            </a>
          </div>
        </nav>

        <div class="sidebar-footer">
          <a href="#" class="nav-item">
            <span data-icon="settings"></span>
            <span>Settings</span>
          </a>
          <a href="#" id="logout-btn" class="nav-item">
            <span data-icon="logout"></span>
            <span>Logout</span>
          </a>
        </div>
      </aside>

      <!-- Main Content -->
      <main class="main">
        <!-- Header -->
        <header class="header">
          <div style="display: flex; align-items: center; gap: 12px">
            <button
              class="icon-btn mobile-only"
              data-sidebar-toggle
              aria-label="Open menu"
              data-icon="menu"
            ></button>
            <div class="search-box">
              <span data-icon="search"></span>
              <input type="text" placeholder="Search tasks..." />
            </div>
          </div>

          <div class="header-actions">
            <button class="icon-btn desktop-only" aria-label="Notifications">
              <span data-icon="bell"></span>
              <span class="dot-indicator"></span>
            </button>
            <button
              class="icon-btn"
              data-theme-toggle
              aria-label="Toggle theme"
            ></button>
            <button class="profile-chip">
              <img src="assets/images/avatar.svg" alt="User" />
              <span class="name"><?php echo htmlspecialchars($displayName); ?></span>
              <span data-icon="chevron"></span>
            </button>
          </div>
        </header>

        <!-- Page Title -->
        <div class="page-title fade-up">
          <h1>Dashboard</h1>
          <p>Good morning, <?php echo htmlspecialchars($displayName); ?> 👋 — let's make today productive.</p>
        </div>

        <!-- Stats -->
        <section class="stats-grid">
          <div class="stat-card fade-up fade-up-1">
            <div class="stat-info">
              <span class="stat-label">All Tasks</span>
              <span class="stat-value" data-stat="all">5</span>
            </div>
            <div class="stat-icon all"><span data-icon="list"></span></div>
          </div>
          <div class="stat-card fade-up fade-up-2">
            <div class="stat-info">
              <span class="stat-label">Completed</span>
              <span class="stat-value" data-stat="completed">1</span>
            </div>
            <div class="stat-icon completed">
              <span data-icon="check"></span>
            </div>
          </div>
          <div class="stat-card fade-up fade-up-3">
            <div class="stat-info">
              <span class="stat-label">In Progress</span>
              <span class="stat-value" data-stat="progress">20%</span>
            </div>
            <div class="stat-icon progress"><span data-icon="zap"></span></div>
          </div>
          <div class="stat-card fade-up fade-up-4">
            <div class="stat-info">
              <span class="stat-label">Pending</span>
              <span class="stat-value" data-stat="pending">4</span>
            </div>
            <div class="stat-icon pending"><span data-icon="alert"></span></div>
          </div>
        </section>

        <!-- Today Tasks -->
        <section class="section-card fade-up fade-up-5">
          <div class="section-header">
            <h2>Today's Tasks</h2>
            <a href="#" class="see-all">See all →</a>
          </div>

          <ul class="task-list">
            <li class="task-row completed">
              <button class="task-checkbox" aria-label="Toggle task">
                <span data-icon="check"></span>
              </button>
              <span class="task-title">Design landing page</span>
              <span class="badge badge-work">Work</span>
              <span class="task-time">9:00 AM</span>
              <div class="task-row-actions">
                <button class="fav" aria-label="Favorite">
                  <span data-icon="star"></span>
                </button>
                <button aria-label="More">
                  <span data-icon="more"></span>
                </button>
              </div>
            </li>
            <li class="task-row">
              <button class="task-checkbox" aria-label="Toggle task">
                <span data-icon="check"></span>
              </button>
              <span class="task-title">Review requirements</span>
              <span class="badge badge-work">Work</span>
              <span class="task-time">10:30 AM</span>
              <div class="task-row-actions">
                <button class="fav active" aria-label="Favorite">
                  <span data-icon="star"></span>
                </button>
                <button aria-label="More">
                  <span data-icon="more"></span>
                </button>
              </div>
            </li>
            <li class="task-row">
              <button class="task-checkbox" aria-label="Toggle task">
                <span data-icon="check"></span>
              </button>
              <span class="task-title">Study PHP Session</span>
              <span class="badge badge-study">Study</span>
              <span class="task-time">1:00 PM</span>
              <div class="task-row-actions">
                <button class="fav" aria-label="Favorite">
                  <span data-icon="star"></span>
                </button>
                <button aria-label="More">
                  <span data-icon="more"></span>
                </button>
              </div>
            </li>
            <li class="task-row">
              <button class="task-checkbox" aria-label="Toggle task">
                <span data-icon="check"></span>
              </button>
              <span class="task-title">Buy groceries</span>
              <span class="badge badge-shopping">Shopping</span>
              <span class="task-time">4:00 PM</span>
              <div class="task-row-actions">
                <button class="fav" aria-label="Favorite">
                  <span data-icon="star"></span>
                </button>
                <button aria-label="More">
                  <span data-icon="more"></span>
                </button>
              </div>
            </li>
            <li class="task-row">
              <button class="task-checkbox" aria-label="Toggle task">
                <span data-icon="check"></span>
              </button>
              <span class="task-title">Call client</span>
              <span class="badge badge-personal">Personal</span>
              <span class="task-time">5:30 PM</span>
              <div class="task-row-actions">
                <button class="fav active" aria-label="Favorite">
                  <span data-icon="star"></span>
                </button>
                <button aria-label="More">
                  <span data-icon="more"></span>
                </button>
              </div>
            </li>
            <li class="task-row">
              <button class="task-checkbox" aria-label="Toggle task">
                <span data-icon="check"></span>
              </button>
              <span class="task-title">Read a book</span>
              <span class="badge badge-ideas">Ideas</span>
              <span class="task-time">8:00 PM</span>
              <div class="task-row-actions">
                <button class="fav" aria-label="Favorite">
                  <span data-icon="star"></span>
                </button>
                <button aria-label="More">
                  <span data-icon="more"></span>
                </button>
              </div>
            </li>
          </ul>
        </section>
      </main>

      <!-- Right Panel -->
      <aside class="right-panel">
        <section class="widget fade-up">
          <h3>Upcoming Tasks</h3>

          <div class="upcoming-item">
            <div class="upcoming-date">
              <span class="day">12</span>
              <span class="month">NOV</span>
            </div>
            <div class="upcoming-content">
              <h4>Team sync meeting</h4>
              <span class="time">10:00 AM • 30 min</span>
            </div>
          </div>

          <div class="upcoming-item">
            <div
              class="upcoming-date"
              style="background: rgba(34, 197, 94, 0.12); color: var(--success)"
            >
              <span class="day">14</span>
              <span class="month">NOV</span>
            </div>
            <div class="upcoming-content">
              <h4>Project deadline</h4>
              <span class="time">All day</span>
            </div>
          </div>

          <div class="upcoming-item">
            <div
              class="upcoming-date"
              style="
                background: rgba(245, 158, 11, 0.12);
                color: var(--warning);
              "
            >
              <span class="day">18</span>
              <span class="month">NOV</span>
            </div>
            <div class="upcoming-content">
              <h4>Doctor appointment</h4>
              <span class="time">2:30 PM</span>
            </div>
          </div>
        </section>

        <section class="widget productivity-card fade-up fade-up-2">
          <h3>Productivity</h3>

          <!-- SVG gradient for the ring -->
          <svg width="0" height="0" style="position: absolute">
            <defs>
              <linearGradient
                id="progressGrad"
                x1="0%"
                y1="0%"
                x2="100%"
                y2="100%"
              >
                <stop offset="0%" stop-color="#6366F1" />
                <stop offset="100%" stop-color="#8B5CF6" />
              </linearGradient>
            </defs>
          </svg>

          <div class="progress-ring">
            <svg viewBox="0 0 140 140">
              <circle class="bg" cx="70" cy="70" r="60"></circle>
              <circle
                class="fill"
                cx="70"
                cy="70"
                r="60"
                stroke-dasharray="376.99"
                stroke-dashoffset="94.25"
              ></circle>
            </svg>
            <div class="center">
              <div class="percent">75%</div>
              <div class="label">Complete</div>
            </div>
          </div>

          <div class="chart-bars">
            <div class="bar-col">
              <div class="bar" style="height: 40%"></div>
              <span class="day-label">Mon</span>
            </div>
            <div class="bar-col">
              <div class="bar" style="height: 65%"></div>
              <span class="day-label">Tue</span>
            </div>
            <div class="bar-col">
              <div class="bar" style="height: 80%"></div>
              <span class="day-label">Wed</span>
            </div>
            <div class="bar-col">
              <div class="bar" style="height: 55%"></div>
              <span class="day-label">Thu</span>
            </div>
            <div class="bar-col">
              <div class="bar" style="height: 90%"></div>
              <span class="day-label">Fri</span>
            </div>
            <div class="bar-col">
              <div class="bar" style="height: 30%"></div>
              <span class="day-label">Sat</span>
            </div>
            <div class="bar-col">
              <div class="bar" style="height: 45%"></div>
              <span class="day-label">Sun</span>
            </div>
          </div>
        </section>
      </aside>
    </div>

    <!-- Floating Action Button (mobile) -->
    <button class="fab" aria-label="New task">
      <span data-icon="plus"></span>
    </button>

    <!-- Bottom Navigation (mobile) -->
    <nav class="bottom-nav">
      <div class="bottom-nav-inner">
        <button class="bottom-nav-item active">
          <span data-icon="grid"></span>
          <span>Dashboard</span>
        </button>
        <button class="bottom-nav-item">
          <span data-icon="sun2"></span>
          <span>Today</span>
        </button>
        <button class="bottom-nav-item">
          <span data-icon="list"></span>
          <span>Lists</span>
        </button>
        <button class="bottom-nav-item">
          <span data-icon="user"></span>
          <span>Profile</span>
        </button>
      </div>
    </nav>

    <script src="assets/js/app.js"></script>
    <script src="assets/js/api.js"></script>
  </body>
</html>
