  </div><!-- /content -->
</div><!-- /main -->

<!-- ═══ NOTIFICATION PANEL ═══ -->
<div class="notif-panel" id="notifPanel">
  <div class="notif-panel-header">
    <div>
      <div style="font-size:15px;font-weight:600">Notifications</div>
      <div class="text-muted text-sm" id="notifPanelCount">Loading…</div>
    </div>
    <span id="closeNotifPanel" style="cursor:pointer;font-size:20px;color:var(--muted)">✕</span>
  </div>
  <div class="notif-panel-body" id="notifPanelBody">
    <div class="notif-item"><div class="activity-icon blue">⏳</div><div>Loading notifications…</div></div>
  </div>
  <div style="padding:12px 16px;border-top:1px solid var(--border)">
    <button class="btn btn-outline btn-sm" style="width:100%" id="markAllReadPanelBtn">Mark all read</button>
  </div>
</div>

<!-- ═══ SEARCH MODAL ═══ -->
<div class="search-modal" id="searchModal">
  <div class="search-modal-box">
    <div class="search-input-wrap">
      <span style="font-size:18px;color:var(--muted)">🔍</span>
      <input id="searchModalInput" type="text" placeholder="Search pages, customers, orders…" autocomplete="off">
      <span class="kbd" id="closeSearchModal" style="cursor:pointer">ESC</span>
    </div>
    <div class="search-results" id="searchResults">
      <div class="search-hint">Jump to any page</div>
      <a class="search-result-item" href="<?php echo URLROOT;?>/dashboard"><span class="search-result-icon">🏠</span>Overview Dashboard</a>
      <a class="search-result-item" href="<?php echo URLROOT;?>/analytics"><span class="search-result-icon">📊</span>Analytics</a>
      <a class="search-result-item" href="<?php echo URLROOT;?>/customers"><span class="search-result-icon">👥</span>Customers</a>
      <a class="search-result-item" href="<?php echo URLROOT;?>/revenue"><span class="search-result-icon">💳</span>Revenue</a>
      <a class="search-result-item" href="<?php echo URLROOT;?>/orders"><span class="search-result-icon">🛒</span>Orders</a>
      <a class="search-result-item" href="<?php echo URLROOT;?>/products"><span class="search-result-icon">📦</span>Products</a>
      <a class="search-result-item" href="<?php echo URLROOT;?>/notifications"><span class="search-result-icon">🔔</span>Notifications</a>
      <a class="search-result-item" href="<?php echo URLROOT;?>/settings"><span class="search-result-icon">⚙️</span>Settings</a>
      <a class="search-result-item" href="<?php echo URLROOT;?>/security"><span class="search-result-icon">🛡️</span>Security</a>
    </div>
  </div>
</div>

<!-- ═══ GENERIC MODAL ═══ -->
<div class="modal-backdrop" id="genericModal">
  <div class="modal" id="genericModalBox">
    <div class="modal-header">
      <div class="modal-title" id="genericModalTitle">Modal</div>
      <span class="modal-close" onclick="closeModal('genericModal')">✕</span>
    </div>
    <div id="genericModalBody"></div>
    <div class="modal-footer" id="genericModalFooter"></div>
  </div>
</div>

<!-- ═══ CONFIRM DIALOG ═══ -->
<div class="modal-backdrop" id="confirmModal">
  <div class="modal" style="max-width:380px">
    <div class="modal-header">
      <div class="modal-title" id="confirmTitle">Confirm Action</div>
      <span class="modal-close" onclick="closeModal('confirmModal')">✕</span>
    </div>
    <p id="confirmMessage" style="font-size:14px;color:var(--muted);margin-bottom:8px"></p>
    <div class="modal-footer">
      <button class="btn btn-outline" onclick="closeModal('confirmModal')">Cancel</button>
      <button class="btn btn-danger" id="confirmOkBtn">Confirm</button>
    </div>
  </div>
</div>

<!-- ═══ TOAST CONTAINER ═══ -->
<div id="toast-container"></div>

<!-- Scripts -->
<script>
  const URLROOT = '<?php echo URLROOT; ?>';
  const CSRF    = document.querySelector('meta[name="csrf-token"]')?.content || '';
</script>
<script src="<?php echo URLROOT; ?>/public/js/main.js"></script>
</body>
</html>
