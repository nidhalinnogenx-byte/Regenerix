<?php if (!defined('ABSPATH')) exit; ?>
<section class="rla-page rla-login">
  <div class="rla-login-card">
    <div class="rla-login-brand">
      <svg width="48" height="48" viewBox="0 0 32 32"><circle cx="16" cy="16" r="14" fill="#4A7C59"/><path d="M8 16h4l3-8 4 16 3-8h4" stroke="#fff" stroke-width="2" fill="none"/></svg>
      <h1>Regenerix PMS</h1>
      <p>Clinic Management System</p>
    </div>
    <form id="rla-login-form" class="rla-form">
      <div class="rla-form-row"><label>Username</label><input type="text" name="user_login" required class="rla-input" autocomplete="username"></div>
      <div class="rla-form-row"><label>Password</label><input type="password" name="password" required class="rla-input" autocomplete="current-password"></div>
      <button type="submit" class="rla-btn rla-btn-primary rla-btn-block">Sign In</button>
    </form>
    <div id="rla-login-error" class="rla-login-error"></div>
  </div>
</section>
<script>
document.getElementById('rla-login-form').addEventListener('submit', async function(e) {
  e.preventDefault();
  const btn = e.target.querySelector('button[type=submit]');
  btn.disabled = true; btn.textContent = 'Signing in...';
  const res = await fetch(RLA_PMS.ajaxUrl, {
    method:'POST',
    headers:{'Content-Type':'application/x-www-form-urlencoded'},
    body: new URLSearchParams({ action:'rla_pms_login', rla_nonce: RLA_PMS.nonce, user_login: e.target.user_login.value, password: e.target.password.value })
  });
  const json = await res.json();
  if (json.success) { window.location.href = '/admin/pms-dashboard'; }
  else { document.getElementById('rla-login-error').textContent = json.data?.message || 'Login failed'; btn.disabled=false; btn.textContent='Sign In'; }
});
</script>