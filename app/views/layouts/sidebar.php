<?php
$currentUri = strtolower(trim($_SERVER['REQUEST_URI'],'/'));
$base       = strtolower(trim(str_replace(URLROOT,'',URLROOT.'/'),'/'));
function isActive($page) {
    $uri = strtolower($_SERVER['REQUEST_URI']);
    return strpos($uri, strtolower($page)) !== false ? 'active' : '';
}
$unreadCount = $data['unread'] ?? 0;
$userName    = $_SESSION['user_name']     ?? 'User';
$userRole    = $_SESSION['user_role']     ?? 'admin';
$userInit    = $_SESSION['user_initials'] ?? 'U';
?>
<aside class="sidebar" id="sidebar">
  <div class="logo">
    <div class="logo-icon">⚡</div>
    <div class="logo-text">Surge<span>IQ</span></div>
  </div>

  <div class="nav-section">
    <div class="nav-label">Main Menu</div>
    <a class="nav-item <?php echo isActive('/dashboard'); ?>" href="<?php echo URLROOT; ?>/dashboard">
      <span class="nav-icon">🏠</span><span class="nav-text">Overview</span>
    </a>
    <a class="nav-item <?php echo isActive('/analytics'); ?>" href="<?php echo URLROOT; ?>/analytics">
      <span class="nav-icon">📊</span><span class="nav-text">Analytics</span>
    </a>
    <a class="nav-item <?php echo isActive('/customers'); ?>" href="<?php echo URLROOT; ?>/customers">
      <span class="nav-icon">👥</span><span class="nav-text">Customers</span>
    </a>
    <a class="nav-item <?php echo isActive('/revenue'); ?>" href="<?php echo URLROOT; ?>/revenue">
      <span class="nav-icon">💳</span><span class="nav-text">Revenue</span>
    </a>
    <a class="nav-item <?php echo isActive('/orders'); ?>" href="<?php echo URLROOT; ?>/orders">
      <span class="nav-icon">🛒</span><span class="nav-text">Orders</span>
    </a>
  </div>

  <div class="nav-section">
    <div class="nav-label">Management</div>
    <a class="nav-item <?php echo isActive('/products'); ?>" href="<?php echo URLROOT; ?>/products">
      <span class="nav-icon">📦</span><span class="nav-text">Products</span>
    </a>
    <a class="nav-item <?php echo isActive('/notifications'); ?>" href="<?php echo URLROOT; ?>/notifications">
      <span class="nav-icon">🔔</span><span class="nav-text">Notifications</span>
      <?php if ($unreadCount > 0): ?>
        <span class="badge red"><?php echo $unreadCount; ?></span>
      <?php endif; ?>
    </a>
    <a class="nav-item <?php echo isActive('/settings'); ?>" href="<?php echo URLROOT; ?>/settings">
      <span class="nav-icon">⚙️</span><span class="nav-text">Settings</span>
    </a>
    <a class="nav-item <?php echo isActive('/security'); ?>" href="<?php echo URLROOT; ?>/security">
      <span class="nav-icon">🛡️</span><span class="nav-text">Security</span>
    </a>
  </div>

  <!-- User card — popup opens UPWARD inside sidebar (no overflow clipping issue) -->
  <div class="sidebar-bottom">
    <div class="user-popup" id="userPopup">
      <a class="user-popup-item" href="<?php echo URLROOT; ?>/settings">⚙️ &nbsp;Settings</a>
      <a class="user-popup-item" href="<?php echo URLROOT; ?>/security">🛡️ &nbsp;Security</a>
      <div class="user-popup-divider"></div>
      <a class="user-popup-item user-popup-logout" href="<?php echo URLROOT; ?>/auth/logout">🚪 &nbsp;Sign Out</a>
    </div>
    <div class="user-card" id="userCardBtn">
      <div class="avatar"><?php echo htmlspecialchars($userInit); ?></div>
      <div class="user-info">
        <div class="user-name"><?php echo htmlspecialchars($userName); ?></div>
        <div class="user-role"><?php echo ucfirst($userRole); ?></div>
      </div>
      <span id="userChevron" style="font-size:10px;color:var(--muted);transition:transform .2s">▲</span>
    </div>
  </div>
</aside>

<div class="main">
  <!-- TOP BAR -->
  <header class="topbar">
    <button class="hamburger" id="hamburgerBtn">☰</button>
    <div class="topbar-left">
      <div class="page-title"><?php echo htmlspecialchars($data['title'] ?? 'Dashboard'); ?></div>
      <div class="page-sub" id="pageSub">Welcome back, <?php echo htmlspecialchars($userName); ?> 👋</div>
    </div>
    <div class="topbar-actions">
      <div class="search-box" id="searchBoxBtn">🔍 &nbsp;Search... <span class="kbd">Ctrl K</span></div>
      <div class="icon-btn" id="notifBtn" title="Notifications">
        🔔
        <?php if ($unreadCount > 0): ?>
          <span class="notif-dot" id="notifDot"></span>
        <?php endif; ?>
      </div>
      <button class="btn" id="topbarActionBtn">＋ <span class="btn-label">New</span></button>
    </div>
  </header>

  <!-- PAGE CONTENT -->
  <div class="content" id="pageContent">
