<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login — <?php echo SITENAME; ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?php echo URLROOT; ?>/public/css/style.css">
  <meta name="csrf-token" content="<?php echo csrf_token(); ?>">
</head>

<body class="auth-body">

  <div class="auth-wrap">

    <!-- Left panel -->
    <div class="auth-left">
      <div class="auth-brand">
        <div class="logo-icon" style="width:48px;height:48px;font-size:24px">⚡</div>
        <div class="auth-brand-name">Surge<span>IQ</span></div>
      </div>
      <div class="auth-tagline">
        <h1>The dashboard<br>that works for you.</h1>
        <p>Real-time analytics, customer insights, and revenue tracking — all in one place.</p>
      </div>
      <div class="auth-stats-row">
        <div class="auth-stat">
          <div class="auth-stat-val">$1.01M</div>
          <div class="auth-stat-lbl">ARR</div>
        </div>
        <div class="auth-stat">
          <div class="auth-stat-val">12,847</div>
          <div class="auth-stat-lbl">Active Users</div>
        </div>
        <div class="auth-stat">
          <div class="auth-stat-val">3.2%</div>
          <div class="auth-stat-lbl">Churn Rate</div>
        </div>
      </div>
    </div>

    <!-- Right panel — form -->
    <div class="auth-right">
      <div class="auth-card">
        <div class="auth-card-header">
          <h2>Welcome back</h2>
          <p>Sign in to your SurgeIQ account</p>
        </div>

        <!-- Flash messages -->
        <?php flash('login_error'); ?>

        <!-- Alert box (JS fills this) -->
        <div id="authAlert" class="auth-alert" style="display:none"></div>

        <form id="loginForm" novalidate>
          <?php echo csrf_field(); ?>

          <div class="form-group">
            <label class="form-label">Email Address</label>
            <div class="input-wrap">
              <span class="input-icon">📧</span>
              <input type="email" id="loginEmail" name="email"
                class="form-input with-icon"
                placeholder="you@example.com"
                autocomplete="email"
                value="admin@surgeiq.io">
            </div>
            <div class="field-error" id="err-email"></div>
          </div>

          <div class="form-group">
            <label class="form-label">
              Password
              <a href="#" class="forgot-link" tabindex="-1">Forgot password?</a>
            </label>
            <div class="input-wrap">
              <span class="input-icon">🔒</span>
              <input type="password" id="loginPassword" name="password"
                class="form-input with-icon"
                placeholder="••••••••"
                autocomplete="current-password">
              <button type="button" class="pw-toggle" id="pwToggle" tabindex="-1">👁</button>
            </div>
            <div class="field-error" id="err-password"></div>
          </div>

          <div class="form-check-row">
            <label class="check-label">
              <input type="checkbox" name="remember" id="rememberMe" class="check-input">
              <span class="check-box"></span>
              Remember me for 30 days
            </label>
          </div>

          <button type="submit" class="btn btn-lg" style="width:100%;margin-top:8px" id="loginBtn">
            <span id="loginBtnText">Sign In</span>
            <span id="loginBtnSpinner" style="display:none">⏳ Signing in…</span>
          </button>
        </form>

        <div class="auth-hint">
          <div style="font-size:12px;color:var(--muted);margin-top:18px;text-align:center;padding:10px;background:var(--surface2);border-radius:8px;">
            Demo: <strong>admin@surgeiq.io</strong> / <strong>password</strong>
          </div>
        </div>

      </div><!-- /auth-card -->
    </div><!-- /auth-right -->

  </div><!-- /auth-wrap -->

  <div id="toast-container"></div>
  <script>
    const URLROOT = '<?php echo URLROOT; ?>';
    const CSRF = document.querySelector('meta[name="csrf-token"]')?.content || '';
  </script>
  <script src="<?php echo URLROOT; ?>/public/js/main.js"></script>
</body>

</html>