<?php
$user     = $data['user'];
$settings = $data['settings'];
?>

<div class="settings-layout animate-in">

  <!-- Settings Sidebar -->
  <div class="card settings-nav" style="height:fit-content;padding:8px 0">
    <div style="padding:8px 16px 6px;font-size:10px;text-transform:uppercase;letter-spacing:1.5px;color:var(--muted);font-weight:500">Settings</div>
    <div class="nav-item active settings-tab-btn" data-tab="profile"    style="padding:9px 16px;border-radius:0"><span class="nav-icon">👤</span> Profile</div>
    <div class="nav-item settings-tab-btn"         data-tab="notifpref" style="padding:9px 16px;border-radius:0"><span class="nav-icon">🔔</span> Notifications</div>
    <div class="nav-item settings-tab-btn"         data-tab="billing"   style="padding:9px 16px;border-radius:0"><span class="nav-icon">💳</span> Billing</div>
    <div class="nav-item settings-tab-btn"         data-tab="integrations" style="padding:9px 16px;border-radius:0"><span class="nav-icon">🔌</span> Integrations</div>
    <div class="nav-item settings-tab-btn"         data-tab="appearance" style="padding:9px 16px;border-radius:0"><span class="nav-icon">🎨</span> Appearance</div>
  </div>

  <!-- Tab Panels -->
  <div>

    <!-- Profile -->
    <div class="card settings-tab active" id="tab-profile">
      <div class="card-header">
        <div><div class="card-title">Profile Settings</div><div class="card-sub">Update your personal information</div></div>
      </div>
      <div id="profileAlert" class="auth-alert" style="display:none"></div>
      <div style="display:flex;align-items:center;gap:20px;margin-bottom:24px;padding-bottom:24px;border-bottom:1px solid var(--border)">
        <div class="avatar xl" style="background:var(--gradient)"><?php echo htmlspecialchars($_SESSION['user_initials'] ?? 'U'); ?></div>
        <div>
          <div style="font-size:16px;font-weight:700"><?php echo htmlspecialchars($user->name ?? ''); ?></div>
          <div class="text-muted text-sm" style="margin:4px 0 12px"><?php echo ucfirst($user->role ?? ''); ?></div>
          <button class="btn btn-outline btn-sm" onclick="showToast('Photo upload coming soon','info')">📷 Change Photo</button>
        </div>
      </div>
      <form id="profileForm">
        <div class="form-group">
          <label class="form-label">Full Name</label>
          <input type="text" class="form-input" name="name" id="pfName" value="<?php echo htmlspecialchars($user->name ?? ''); ?>">
          <div class="field-error" id="err-name"></div>
        </div>
        <div class="form-group">
          <label class="form-label">Email Address</label>
          <input type="email" class="form-input" name="email" id="pfEmail" value="<?php echo htmlspecialchars($user->email ?? ''); ?>">
          <div class="field-error" id="err-email"></div>
        </div>
        <div class="form-group">
          <label class="form-label">Role</label>
          <input type="text" class="form-input" value="<?php echo ucfirst($user->role ?? ''); ?>" disabled style="opacity:.5">
        </div>
        <div style="display:flex;gap:10px">
          <button type="button" class="btn" id="saveProfileBtn">Save Changes</button>
          <button type="button" class="btn btn-outline" onclick="document.getElementById('profileForm').reset()">Discard</button>
        </div>
      </form>
    </div>

    <!-- Notification Prefs -->
    <div class="card settings-tab" id="tab-notifpref" style="display:none">
      <div class="card-header">
        <div><div class="card-title">Notification Preferences</div><div class="card-sub">Control what alerts you receive</div></div>
      </div>
      <div id="notifPrefAlert" class="auth-alert" style="display:none"></div>
      <form id="notifPrefForm">
        <?php
        $toggles = [
          'notify_signups'    => ['New Sign-ups',         'Get notified when someone new joins'],
          'notify_churn'      => ['Churn Alerts',          'Alert when a customer cancels'],
          'notify_milestones' => ['Revenue Milestones',    'Celebrate when MRR hits targets'],
          'notify_invoices'   => ['Invoice Reminders',     'Remind me about upcoming invoices'],
          'notify_digest'     => ['Weekly Digest',         'Summary email every Monday morning'],
        ];
        foreach ($toggles as $key => [$title, $sub]):
          $checked = ($settings[$key] ?? '1') === '1' ? 'checked' : '';
        ?>
        <div class="toggle-wrap">
          <div class="toggle-info">
            <div class="toggle-title"><?php echo $title; ?></div>
            <div class="toggle-sub"><?php echo $sub; ?></div>
          </div>
          <label class="toggle">
            <input type="checkbox" name="<?php echo $key; ?>" <?php echo $checked; ?>>
            <span class="toggle-slider"></span>
          </label>
        </div>
        <?php endforeach; ?>
        <div style="margin-top:20px">
          <button type="button" class="btn" id="saveNotifPrefBtn">Save Preferences</button>
        </div>
      </form>
    </div>

    <!-- Billing -->
    <div class="card settings-tab" id="tab-billing" style="display:none">
      <div class="card-header">
        <div><div class="card-title">Billing & Plan</div><div class="card-sub">Manage your subscription</div></div>
      </div>
      <div class="card" style="background:var(--surface2);border:1px solid rgba(108,99,255,.3);margin-bottom:20px">
        <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px">
          <div>
            <div style="font-size:14px;font-weight:600;margin-bottom:4px">Business Plan</div>
            <div class="text-muted text-sm">$799/month · Renews Jul 1, 2025</div>
          </div>
          <span class="status-pill active">● Active</span>
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Card on File</label>
        <input type="text" class="form-input" value="•••• •••• •••• 4242" readonly style="opacity:.7;cursor:default">
      </div>
      <div style="display:flex;gap:10px">
        <button class="btn btn-outline btn-sm" onclick="showToast('Card update coming soon','info')">Update Card</button>
        <button class="btn btn-ghost btn-sm text-danger" onclick="showConfirm('Cancel Plan','Are you sure you want to cancel your plan?',()=>showToast('Plan cancellation requested','info'))">Cancel Plan</button>
      </div>
    </div>

    <!-- Integrations -->
    <div class="card settings-tab" id="tab-integrations" style="display:none">
      <div class="card-header">
        <div><div class="card-title">Integrations</div><div class="card-sub">Connect your tools</div></div>
      </div>
      <?php
      $integrations = [
        ['💬','Slack',           'Send alerts to your Slack channels',  false],
        ['📊','Google Analytics','Connected · UA-29384729',              true],
        ['📬','Mailchimp',        'Sync subscribers automatically',       false],
        ['💳','Stripe',           'Payment processing integration',       false],
        ['🔗','Zapier',           'Automate workflows across apps',        false],
      ];
      foreach ($integrations as [$icon, $name, $desc, $connected]):
        $borderStyle = $connected ? 'border:1px solid rgba(67,233,123,.3)' : 'border:1px solid var(--border)';
      ?>
      <div style="display:flex;align-items:center;justify-content:space-between;padding:14px;background:var(--surface2);<?php echo $borderStyle;?>;border-radius:12px;margin-bottom:10px;flex-wrap:wrap;gap:10px">
        <div style="display:flex;align-items:center;gap:12px">
          <span style="font-size:22px"><?php echo $icon; ?></span>
          <div>
            <div style="font-weight:600;font-size:14px"><?php echo $name; ?></div>
            <div class="text-sm" style="color:<?php echo $connected ? 'var(--accent3)' : 'var(--muted)'; ?>;margin-top:2px"><?php echo $desc; ?></div>
          </div>
        </div>
        <?php if ($connected): ?>
          <button class="btn btn-outline btn-sm" onclick="showToast('<?php echo $name; ?> disconnected','info')">Disconnect</button>
        <?php else: ?>
          <button class="btn btn-sm" onclick="showToast('Connecting to <?php echo $name; ?>…','info')">Connect</button>
        <?php endif; ?>
      </div>
      <?php endforeach; ?>
    </div>

    <!-- Appearance -->
    <div class="card settings-tab" id="tab-appearance" style="display:none">
      <div class="card-header">
        <div><div class="card-title">Appearance</div><div class="card-sub">Customize your dashboard</div></div>
      </div>
      <div id="appearanceAlert" class="auth-alert" style="display:none"></div>
      <form id="appearanceForm">
        <div class="form-group">
          <label class="form-label">Theme</label>
          <div style="display:flex;gap:12px">
            <?php
            $themes = [['dark','🌙 Dark'],['light','☀️ Light'],['system','🖥️ System']];
            $currentTheme = $settings['theme'] ?? 'dark';
            foreach ($themes as [$val, $label]):
              $active = $val === $currentTheme ? 'border:2px solid var(--accent)' : 'border:1px solid var(--border);color:var(--muted)';
            ?>
            <div style="flex:1;padding:14px;background:var(--surface3);<?php echo $active;?>;border-radius:12px;cursor:pointer;text-align:center;font-size:13px;font-weight:600"
                 onclick="selectTheme('<?php echo $val; ?>', this)"><?php echo $label; ?></div>
            <?php endforeach; ?>
          </div>
          <input type="hidden" name="theme" id="themeInput" value="<?php echo htmlspecialchars($currentTheme); ?>">
        </div>
        <div class="form-group">
          <label class="form-label">Accent Color</label>
          <div style="display:flex;gap:12px;align-items:center">
            <?php
            $colors = ['#6c63ff','#38bdf8','#43e97b','#ff6584','#f9ca24'];
            $currentAccent = $settings['accent_color'] ?? '#6c63ff';
            foreach ($colors as $c):
              $border = $c === $currentAccent ? 'border:3px solid white;transform:scale(1.2)' : 'opacity:0.6';
            ?>
            <div style="width:32px;height:32px;border-radius:50%;background:<?php echo $c;?>;cursor:pointer;transition:transform .15s;<?php echo $border;?>"
                 data-color="<?php echo $c; ?>"
                 onclick="selectAccent('<?php echo $c; ?>', this)"></div>
            <?php endforeach; ?>
            <input type="hidden" name="accent_color" id="accentInput" value="<?php echo htmlspecialchars($currentAccent); ?>">
          </div>
        </div>
        <button type="button" class="btn" id="saveAppearanceBtn">Save Appearance</button>
      </form>
    </div>

  </div><!-- /tab panels -->
</div><!-- /settings-layout -->

<script>
(function(){
  // Tab switching
  document.querySelectorAll('.settings-tab-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      document.querySelectorAll('.settings-tab-btn').forEach(b => b.classList.remove('active'));
      document.querySelectorAll('.settings-tab').forEach(t => t.style.display = 'none');
      btn.classList.add('active');
      document.getElementById('tab-' + btn.dataset.tab).style.display = 'block';
    });
  });

  // Save profile
  document.getElementById('saveProfileBtn')?.addEventListener('click', () => {
    document.querySelectorAll('.field-error').forEach(e => e.textContent = '');
    const fd = new FormData(document.getElementById('profileForm'));
    ajaxPostForm(URLROOT + '/settings/saveProfile', fd, d => {
      if (d.success) {
        showToast(d.message, 'success');
        // Update sidebar user info live
        document.querySelectorAll('.user-name').forEach(el => el.textContent = document.getElementById('pfName').value);
        document.querySelectorAll('.avatar').forEach(el => { if (el.textContent.length <= 3) el.textContent = d.initials; });
      } else if (d.errors) {
        Object.entries(d.errors).forEach(([k,v]) => { const el = document.getElementById('err-'+k); if(el) el.textContent = v; });
      } else showFormAlert('profileAlert', d.message || 'Error saving profile.');
    });
  });

  // Save notification prefs
  document.getElementById('saveNotifPrefBtn')?.addEventListener('click', () => {
    const fd = new FormData(document.getElementById('notifPrefForm'));
    ajaxPostForm(URLROOT + '/settings/saveNotifications', fd, d => {
      if (d.success) showToast(d.message, 'success');
      else showFormAlert('notifPrefAlert', d.message || 'Error saving preferences.');
    });
  });

  // Appearance
  window.selectTheme = function(val, el) {
    document.querySelectorAll('#tab-appearance [onclick^="selectTheme"]').forEach(e => {
      e.style.border = '1px solid var(--border)'; e.style.color = 'var(--muted)';
    });
    el.style.border = '2px solid var(--accent)'; el.style.color = 'var(--text)';
    document.getElementById('themeInput').value = val;
    // Live preview
    const accent = document.getElementById('accentInput').value;
    if (typeof applyTheme === 'function') applyTheme(val, accent);
  };
  window.selectAccent = function(color, el) {
    document.querySelectorAll('#tab-appearance [data-color]').forEach(e => {
      e.style.border = 'none'; e.style.opacity = '0.6'; e.style.transform = 'scale(1)';
    });
    el.style.border = '3px solid white'; el.style.opacity = '1'; el.style.transform = 'scale(1.2)';
    document.getElementById('accentInput').value = color;
    // Live preview
    const theme = document.getElementById('themeInput').value;
    if (typeof applyTheme === 'function') applyTheme(theme, color);
  };
  document.getElementById('saveAppearanceBtn')?.addEventListener('click', () => {
    const fd = new FormData(document.getElementById('appearanceForm'));
    ajaxPostForm(URLROOT + '/settings/saveAppearance', fd, d => {
      if (d.success) {
        showToast(d.message + ' Changes applied! 🎨', 'success');
      } else showFormAlert('appearanceAlert', d.message || 'Error.');
    });
  });
})();
</script>
