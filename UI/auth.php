<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Taskly — Sign in to your account</title>
  <link rel="icon" type="image/svg+xml" href="assets/images/logo.svg">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <main class="auth-page">
    <div class="auth-wrapper fade-up">

      <!-- Left: Illustration -->
      <section class="auth-illustration" aria-hidden="true">
        <a href="auth.html" class="logo">
            <img src="assets/images/logo.svg" alt="Taskly">
            <span>Taskly</span>
          </a>

        <div class="illustration-content">
          <img src="assets/images/auth-illustration.svg" alt="">
          <h2>Welcome back 👋</h2>
          <p>Sign in to continue to your account and manage your tasks with style.</p>
        </div>
      </section>

      <!-- Right: Auth Form -->
      <section class="auth-form-side">
        <div class="auth-card">

          <!-- Theme toggle (positioned top-right) -->
          <div style="display:flex;justify-content:flex-end;margin-bottom:16px;">
            <button class="icon-btn" data-theme-toggle aria-label="Toggle theme"></button>
          </div>

          <!-- Tabs -->
          <div class="auth-tabs" role="tablist">
            <button class="auth-tab active" data-tab="signin" role="tab">Sign In</button>
            <button class="auth-tab" data-tab="signup" role="tab">Sign Up</button>
          </div>

          <!-- Sign In Form -->
          <form class="auth-form active" data-form="signin" novalidate>
            <h1 style="margin-bottom:8px;">Sign In</h1>
            <p class="subtitle" style="margin-bottom:24px;">Enter your credentials to access your tasks.</p>

            <div class="form-group">
              <label for="signin-email">Email</label>
              <div class="input-wrapper">
                <span class="icon" data-icon="mail"></span>
                <input type="email" id="signin-email" name="email" placeholder="you@example.com" required>
              </div>
            </div>

            <div class="form-group">
              <label for="signin-password">Password</label>
              <div class="input-wrapper">
                <span class="icon" data-icon="lock"></span>
                <input type="password" id="signin-password" name="password" placeholder="Enter your password" required>
                <span class="toggle-pass" data-icon="eye"></span>
              </div>
            </div>

            <div class="form-row-between">
              <label class="checkbox-label">
                <input type="checkbox" name="remember">
                <span>Remember me</span>
              </label>
              <a href="#" class="link">Forgot password?</a>
            </div>

            <button type="submit" class="btn btn-primary">
              <span>Sign In</span>
              <span data-icon="chevron" style="width:18px;height:18px;"></span>
            </button>

            <div class="divider-with-text">OR CONTINUE WITH</div>

            <div class="social-row">
              <button type="button" class="btn-social">
                <img src="assets/images/google.svg" alt="Google">
                <span>Google</span>
              </button>
              <button type="button" class="btn-social">
                <img src="assets/images/github.svg" alt="GitHub">
                <span>GitHub</span>
              </button>
            </div>

            <p class="auth-footer">
              Don't have an account? <a href="#" data-switch="signup">Sign Up</a>
            </p>
          </form>

          <!-- Sign Up Form -->
          <form class="auth-form" data-form="signup" novalidate>
            <h1 style="margin-bottom:8px;">Create Account</h1>
            <p class="subtitle" style="margin-bottom:24px;">Start managing your tasks in a beautiful way.</p>

            <div class="form-group">
              <label for="signup-name">Full Name</label>
              <div class="input-wrapper">
                <span class="icon" data-icon="user2"></span>
                <input type="text" id="signup-name" name="name" placeholder="John Doe" required>
              </div>
            </div>

            <div class="form-group">
              <label for="signup-email">Email</label>
              <div class="input-wrapper">
                <span class="icon" data-icon="mail"></span>
                <input type="email" id="signup-email" name="email" placeholder="you@example.com" required>
              </div>
            </div>

            <div class="form-group">
              <label for="signup-password">Password</label>
              <div class="input-wrapper">
                <span class="icon" data-icon="lock"></span>
                <input type="password" id="signup-password" name="password" placeholder="Create a strong password" required>
                <span class="toggle-pass" data-icon="eye"></span>
              </div>
            </div>

            <div class="form-group">
              <label for="signup-confirm">Confirm Password</label>
              <div class="input-wrapper">
                <span class="icon" data-icon="lock"></span>
                <input type="password" id="signup-confirm" name="password_confirm" placeholder="Repeat your password" required>
                <span class="toggle-pass" data-icon="eye"></span>
              </div>
            </div>

            <div class="form-row-between" style="margin-bottom:20px;">
              <label class="checkbox-label">
                <input type="checkbox" name="terms" required>
                <span>I agree to the <a href="#" class="link">Terms &amp; Privacy</a></span>
              </label>
            </div>

            <button type="submit" class="btn btn-primary">
              <span>Sign Up</span>
              <span data-icon="chevron" style="width:18px;height:18px;"></span>
            </button>

            <div class="divider-with-text">OR CONTINUE WITH</div>

            <div class="social-row">
              <button type="button" class="btn-social">
                <img src="assets/images/google.svg" alt="Google">
                <span>Google</span>
              </button>
              <button type="button" class="btn-social">
                <img src="assets/images/github.svg" alt="GitHub">
                <span>GitHub</span>
              </button>
            </div>

            <p class="auth-footer">
              Already have an account? <a href="#" data-switch="signin">Sign In</a>
            </p>
          </form>

        </div>
      </section>

    </div>
  </main>

  <script src="assets/js/app.js"></script>
  <script src="assets/js/api.js"></script>
  <script>
    // Switch tabs from inline links
    document.addEventListener('click', (e) => {
      const t = e.target.closest('[data-switch]');
      if (!t) return;
      e.preventDefault();
      const tab = document.querySelector(`.auth-tab[data-tab="${t.dataset.switch}"]`);
      tab?.click();
    });

    /* ---------- API Integration ---------- */
    (function () {
      const signinForm = document.querySelector('.auth-form[data-form="signin"]');
      const signupForm = document.querySelector('.auth-form[data-form="signup"]');

      function setLoading(form, loading) {
        const btn = form.querySelector('button[type="submit"]');
        if (!btn) return;
        if (loading) {
          btn.dataset.original = btn.innerHTML;
          btn.disabled = true;
          btn.innerHTML = '<span>Please wait...</span>';
        } else {
          btn.disabled = false;
          if (btn.dataset.original) btn.innerHTML = btn.dataset.original;
        }
      }

      function showError(form, msg) {
        let box = form.querySelector('.form-error');
        if (!box) {
          box = document.createElement('div');
          box.className = 'alert alert-error form-error';
          box.style.cssText = 'background:rgba(239,68,68,.1);color:#ef4444;padding:10px 14px;border-radius:10px;margin:8px 0 16px;font-size:14px;';
          form.insertBefore(box, form.firstChild.nextSibling);
        }
        box.textContent = msg;
      }

      function clearError(form) {
        const box = form.querySelector('.form-error');
        if (box) box.remove();
      }

      if (signinForm) {
        signinForm.addEventListener('submit', async (e) => {
          e.preventDefault();
          clearError(signinForm);
          const email = signinForm.querySelector('#signin-email').value.trim();
          const password = signinForm.querySelector('#signin-password').value;
          if (!email || !password) {
            showError(signinForm, 'Please enter email and password.');
            return;
          }
          setLoading(signinForm, true);
          const res = await window.Api.login(email, password);
          setLoading(signinForm, false);
          if (res.success) {
            window.Api.toast('Welcome back!', 'success');
            setTimeout(() => { window.location.href = '../public/dashboard.php'; }, 600);
          } else {
            showError(signinForm, res.message || 'Login failed');
          }
        });
      }

      if (signupForm) {
        signupForm.addEventListener('submit', async (e) => {
          e.preventDefault();
          clearError(signupForm);
          const name = signupForm.querySelector('#signup-name').value.trim();
          const email = signupForm.querySelector('#signup-email').value.trim();
          const password = signupForm.querySelector('#signup-password').value;
          const confirm = signupForm.querySelector('#signup-confirm').value;
          const terms = signupForm.querySelector('input[name="terms"]').checked;
          if (!name || !email || !password) {
            showError(signupForm, 'All fields are required.');
            return;
          }
          if (password !== confirm) {
            showError(signupForm, 'Passwords do not match.');
            return;
          }
          if (!terms) {
            showError(signupForm, 'Please agree to the terms.');
            return;
          }
          setLoading(signupForm, true);
          const res = await window.Api.register(name, email, password, confirm);
          setLoading(signupForm, false);
          if (res.success) {
            window.Api.toast('Account created! Redirecting...', 'success');
            setTimeout(() => { window.location.href = '../public/dashboard.php'; }, 600);
          } else {
            showError(signupForm, res.message || 'Registration failed');
          }
        });
      }

      // If already logged in, redirect to dashboard
      window.Api.me().then((r) => {
        if (r && r.success) { window.location.replace('../public/dashboard.php'); }
      });
    })();
  </script>
</body>
</html>
