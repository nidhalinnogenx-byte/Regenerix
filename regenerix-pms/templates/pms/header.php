<?php if (!defined('ABSPATH')) exit; ?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Regenerix PMS — <?php echo esc_html(get_the_title()); ?></title>
<?php wp_head(); ?>
<link rel="stylesheet" href="<?php echo RLA_PMS_PLUGIN_URL; ?>assets/pms/css/design-tokens.css">
<link rel="stylesheet" href="<?php echo RLA_PMS_PLUGIN_URL; ?>assets/pms/css/components.css">
<link rel="stylesheet" href="<?php echo RLA_PMS_PLUGIN_URL; ?>assets/pms/css/pages.css">
</head>
<body class="rla-pms-body">
<div id="rla-pms-app" class="rla-pms-app">
  <aside class="rla-sidebar" id="rla-sidebar">
    <div class="rla-sidebar-brand">
      <svg width="32" height="32" viewBox="0 0 32 32"><circle cx="16" cy="16" r="14" fill="#4A7C59"/><path d="M8 16h4l3-8 4 16 3-8h4" stroke="#fff" stroke-width="2" fill="none"/></svg>
      <span>Regenerix PMS</span>
    </div>
    <div class="rla-sidebar-search">
      <input type="search" id="rla-global-search" placeholder="Search patients, appointments...">
    </div>
    <nav class="rla-sidebar-nav">
      <a href="/admin/pms-dashboard" class="rla-nav-item active"><span>📊</span> Dashboard</a>
      <a href="/admin/pms-patients" class="rla-nav-item"><span>👥</span> Patients</a>
      <a href="/admin/pms-appointments" class="rla-nav-item"><span>📅</span> Appointments</a>
      <a href="/admin/pms-clinical" class="rla-nav-item"><span>🩺</span> Clinical</a>
      <a href="/admin/pms-billing" class="rla-nav-item"><span>💳</span> Billing</a>
      <a href="/admin/pms-reports" class="rla-nav-item"><span>📈</span> Reports</a>
      <a href="/admin/pms-staff" class="rla-nav-item"><span>👔</span> Staff</a>
      <a href="/admin/pms-settings" class="rla-nav-item"><span>⚙️</span> Settings</a>
      <a href="/admin/pms-branches" class="rla-nav-item"><span>🏥</span> Branches</a>
    </nav>
    <div class="rla-sidebar-footer">
      <a href="/admin/pms-logout" class="rla-nav-item"><span>🚪</span> Logout</a>
    </div>
  </aside>
  <main class="rla-main">
    <header class="rla-topbar">
      <button class="rla-sidebar-toggle" id="rla-sidebar-toggle">☰</button>
      <div class="rla-topbar-breadcrumb" id="rla-breadcrumb">Dashboard</div>
      <div class="rla-topbar-actions">
        <div class="rla-notif-btn" id="rla-notif-btn">🔔 <span class="rla-notif-count" id="rla-notif-count">0</span></div>
        <div class="rla-branch-switcher">
          <select id="rla-branch-switcher"><option value="">All Branches</option></select>
        </div>
        <div class="rla-user-menu">
          <span class="rla-avatar" id="rla-avatar">?</span>
          <span id="rla-user-name">User</span>
        </div>
      </div>
    </header>
    <div class="rla-content" id="rla-content">
      <?php
      $template = isset($template) ? $template : 'dashboard';
      $file = RLA_PMS_PLUGIN_DIR . 'templates/pms/' . $template . '.php';
      if (file_exists($file)) include $file;
      ?>
    </div>
  </main>
</div>
<div id="rla-modal-root"></div>
<div id="rla-toast-root" class="rla-toast-root"></div>
<script>
window.RLA_PMS = {
  ajaxUrl: '<?php echo admin_url('admin-ajax.php'); ?>',
  nonce: '<?php echo wp_create_nonce('rla_pms_nonce'); ?>',
  pluginUrl: '<?php echo RLA_PMS_PLUGIN_URL; ?>'
};
</script>
<?php wp_footer(); ?>
<script src="<?php echo RLA_PMS_PLUGIN_URL; ?>assets/pms/js/core.js"></script>
</body>
</html>