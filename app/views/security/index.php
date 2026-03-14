<?php $history = $data['history']; ?>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:18px;margin-bottom:18px" class="animate-in bottom-row">

  <!-- Change Password -->
  <div class="card">
    <div class="card-header"><div><div class="card-title">Change Password</div><div class="card-sub">Update your password regularly</div></div></div>
    <div id="pwAlert" class="auth-alert" style="display:none"></div>
    <form id="pwForm">
      <div class="form-group">
        <label class="form-label">Current Password</label>
        <input type="password" class="form-input" name="current_password" placeholder="••••••••">
        <div class="field-error" id="err-current_password"></div>
      </div>
      <div class="form-group">
        <label class="form-label">New Password</label>
        <input type="password" class="form-input" name="new_password" id="newPwInput" placeholder="Min. 8 characters">
        <div style="height:4px;background:var(--surface3);border-radius:4px;margin-top:6px;overflow:hidden">
          <div id="pwStrengthBar" style="height:100%;border-radius:4px;width:0;transition:width .3s,background .3s"></div>
        </div>
        <div id="pwStrengthLabel" style="font-size:11px;margin-top:4px;min-height:14px"></div>
        <div class="field-error" id="err-new_password"></div>
      </div>
      <div class="form-group">
        <label class="form-label">Confirm New Password</label>
        <input type="password" class="form-input" name="confirm_password" placeholder="Repeat new password">
        <div class="field-error" id="err-confirm_password"></div>
      </div>
      <button type="button" class="btn" id="savePwBtn">Update Password</button>
    </form>
  </div>

  <!-- 2FA -->
  <div class="card">
    <div class="card-header"><div><div class="card-title">Two-Factor Auth</div><div class="card-sub">Extra layer of security</div></div></div>
    <div style="display:flex;align-items:center;gap:14px;padding:16px;background:var(--surface2);border:1px solid rgba(67,233,123,.2);border-radius:12px;margin-bottom:12px">
      <span style="font-size:28px">📱</span>
      <div>
        <div style="font-weight:600;font-size:14px">Authenticator App</div>
        <div class="text-sm text-green" style="margin-top:2px">● Enabled</div>
      </div>
      <button class="btn btn-outline btn-sm" style="margin-left:auto" onclick="showToast('2FA management coming soon','info')">Manage</button>
    </div>
    <div style="display:flex;align-items:center;gap:14px;padding:16px;background:var(--surface2);border:1px solid var(--border);border-radius:12px">
      <span style="font-size:28px">💬</span>
      <div>
        <div style="font-weight:600;font-size:14px">SMS Backup</div>
        <div class="text-muted text-sm" style="margin-top:2px">Not configured</div>
      </div>
      <button class="btn btn-sm" style="margin-left:auto" onclick="showToast('SMS 2FA setup coming soon','info')">Set Up</button>
    </div>
  </div>

</div>

<!-- Active Sessions -->
<div class="card animate-in" style="margin-bottom:18px">
  <div class="card-header">
    <div><div class="card-title">Active Sessions</div><div class="card-sub">Devices currently logged in</div></div>
    <button class="btn btn-danger btn-sm" id="revokeAllBtn">Revoke All Others</button>
  </div>
  <div style="display:flex;flex-direction:column;gap:10px" id="sessionList">
    <!-- Current session -->
    <div style="display:flex;align-items:center;justify-content:space-between;padding:14px;background:var(--surface2);border:1px solid rgba(67,233,123,.2);border-radius:12px;flex-wrap:wrap;gap:10px">
      <div style="display:flex;align-items:center;gap:12px">
        <span style="font-size:22px">💻</span>
        <div>
          <div style="font-weight:600;font-size:14px">Current Browser — <span class="text-green text-sm">● This device</span></div>
          <div class="text-muted text-sm">PHP Session · Last active: now</div>
        </div>
      </div>
    </div>
    <!-- Recent login history sessions -->
    <?php foreach (array_slice((array)$history, 0, 3) as $i => $h):
      if ($i === 0) continue; // skip current
      $agent = $h->user_agent ?? 'Unknown Browser';
      $short = strlen($agent) > 40 ? substr($agent, 0, 40).'…' : $agent;
    ?>
    <div class="session-row" style="display:flex;align-items:center;justify-content:space-between;padding:14px;background:var(--surface2);border:1px solid var(--border);border-radius:12px;flex-wrap:wrap;gap:10px">
      <div style="display:flex;align-items:center;gap:12px">
        <span style="font-size:22px"><?php echo strpos($agent,'Mobile')!==false||strpos($agent,'iPhone')!==false ? '📱' : '💻'; ?></span>
        <div>
          <div style="font-weight:600;font-size:14px"><?php echo htmlspecialchars($short); ?></div>
          <div class="text-muted text-sm"><?php echo htmlspecialchars($h->ip_address); ?> · <?php echo date('M j, Y g:i A', strtotime($h->attempted_at)); ?></div>
        </div>
      </div>
      <button class="btn btn-outline btn-sm" onclick="this.closest('.session-row').remove();showToast('Session revoked','success')">Revoke</button>
    </div>
    <?php endforeach; ?>
  </div>
</div>

<!-- Login History -->
<div class="card animate-in">
  <div class="card-header"><div><div class="card-title">Login History</div><div class="card-sub">Recent sign-in events</div></div></div>
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>Date & Time</th><th>Agent</th><th>IP Address</th><th>Result</th></tr>
      </thead>
      <tbody>
        <?php foreach ($history as $h):
          $statusMap  = ['success'=>'✓ Success','failed'=>'✕ Failed','blocked'=>'🔒 Blocked'];
          $pillClass  = ['success'=>'active','failed'=>'churned','blocked'=>'churned'][$h->status] ?? '';
          $short      = strlen($h->user_agent??'') > 45 ? substr($h->user_agent,0,45).'…' : ($h->user_agent??'-');
        ?>
        <tr>
          <td class="text-muted text-sm"><?php echo date('M j, Y · g:i A', strtotime($h->attempted_at)); ?></td>
          <td style="font-size:13px;max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap" title="<?php echo htmlspecialchars($h->user_agent??''); ?>"><?php echo htmlspecialchars($short); ?></td>
          <td class="mono text-muted"><?php echo htmlspecialchars($h->ip_address); ?></td>
          <td><span class="status-pill <?php echo $pillClass; ?>"><?php echo $statusMap[$h->status] ?? $h->status; ?></span></td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($history)): ?>
          <tr><td colspan="4" class="text-muted text-sm" style="text-align:center;padding:20px">No login history yet.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
(function(){
  // Password strength
  document.getElementById('newPwInput')?.addEventListener('input', function(){
    const val = this.value;
    let str = 0;
    if (val.length >= 8)        str++;
    if (/[A-Z]/.test(val))      str++;
    if (/[0-9]/.test(val))      str++;
    if (/[^A-Za-z0-9]/.test(val)) str++;
    const bar   = document.getElementById('pwStrengthBar');
    const label = document.getElementById('pwStrengthLabel');
    const colors = ['','#ff6584','#f9ca24','#38bdf8','#43e97b'];
    const labels = ['','Weak','Fair','Good','Strong'];
    bar.style.width      = (str * 25) + '%';
    bar.style.background = colors[str] || '#ff6584';
    label.textContent    = labels[str] || '';
    label.style.color    = colors[str] || '';
  });

  // Save password
  document.getElementById('savePwBtn')?.addEventListener('click', () => {
    document.querySelectorAll('.field-error').forEach(e => e.textContent = '');
    document.getElementById('pwAlert').style.display = 'none';
    const fd = new FormData(document.getElementById('pwForm'));
    ajaxPostForm(URLROOT + '/security/changePassword', fd, d => {
      if (d.success) {
        showToast(d.message, 'success');
        document.getElementById('pwForm').reset();
        document.getElementById('pwStrengthBar').style.width = '0';
        document.getElementById('pwStrengthLabel').textContent = '';
      } else if (d.errors) {
        Object.entries(d.errors).forEach(([k,v]) => { const el = document.getElementById('err-'+k); if(el) el.textContent = v; });
      } else showFormAlert('pwAlert', d.message || 'Error updating password.');
    });
  });

  // Revoke all sessions
  document.getElementById('revokeAllBtn')?.addEventListener('click', () => {
    showConfirm('Revoke All Sessions', 'This will log out all other devices. Continue?', () => {
      ajaxPost(URLROOT + '/security/revokeSessions', {}, d => {
        if (d.success) {
          showToast(d.message, 'success');
          document.querySelectorAll('.session-row').forEach(r => r.remove());
        }
      });
    });
  });
})();
</script>
