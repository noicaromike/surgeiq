<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo isset($data['title']) ? $data['title'].' — '.SITENAME : SITENAME; ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?php echo URLROOT; ?>/public/css/style.css">
<meta name="csrf-token" content="<?php echo csrf_token(); ?>">
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<?php
// Apply saved appearance — use data passed from controller
$savedTheme  = isset($data['settings']['theme'])        ? $data['settings']['theme']        : (isset($data['theme_pref'])  ? $data['theme_pref']  : 'dark');
$savedAccent = isset($data['settings']['accent_color']) ? $data['settings']['accent_color'] : (isset($data['accent_pref']) ? $data['accent_pref'] : '#6c63ff');
// Sanitize
$savedTheme  = in_array($savedTheme, ['dark','light','system']) ? $savedTheme : 'dark';
$savedAccent = preg_match('/^#[0-9a-fA-F]{6}$/', $savedAccent) ? $savedAccent : '#6c63ff';
?>
<script>
(function(){
  var theme  = '<?php echo htmlspecialchars($savedTheme); ?>';
  var accent = '<?php echo htmlspecialchars($savedAccent); ?>';
  var body   = document.documentElement;
  // Apply accent immediately
  document.addEventListener('DOMContentLoaded', function() {
    applyTheme(theme, accent);
  });
  // Also apply right away in case DOMContentLoaded already fired
  if (document.readyState !== 'loading') applyTheme(theme, accent);
  function applyTheme(t, a) {
    document.body.classList.remove('theme-light','theme-dark','theme-system');
    var resolved = t;
    if (t === 'system') resolved = window.matchMedia('(prefers-color-scheme: light)').matches ? 'light' : 'dark';
    if (resolved === 'light') document.body.classList.add('theme-light');
    document.documentElement.style.setProperty('--accent', a);
    // Update gradient to match accent
    document.documentElement.style.setProperty('--gradient', 'linear-gradient(135deg,' + a + ' 0%,#a78bfa 100%)');
    window.__currentTheme  = t;
    window.__currentAccent = a;
  }
  window.applyTheme = applyTheme;
})();
</script>
</head>
<body>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
