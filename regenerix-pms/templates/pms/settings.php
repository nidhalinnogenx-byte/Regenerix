<?php if (!defined('ABSPATH')) exit; ?>
<section class="rla-page rla-settings">
  <div class="rla-page-header"><h1>Settings</h1></div>
  <div class="rla-settings-grid">
    <div class="rla-widget">
      <h3>Clinic Profile</h3>
      <form id="rla-clinic-form" class="rla-form">
        <div class="rla-form-row"><label>Clinic Name</label><input type="text" name="clinic_name" class="rla-input"></div>
        <div class="rla-form-row"><label>Address</label><textarea name="clinic_address" class="rla-input" rows="2"></textarea></div>
        <div class="rla-form-row"><label>Phone</label><input type="tel" name="clinic_phone" class="rla-input"></div>
        <div class="rla-form-row"><label>Email</label><input type="email" name="clinic_email" class="rla-input"></div>
        <button type="submit" class="rla-btn rla-btn-primary">Save</button>
      </form>
    </div>
    <div class="rla-widget">
      <h3>Roles & Permissions</h3>
      <div id="rla-roles-list">Loading...</div>
    </div>
    <div class="rla-widget">
      <h3>Branches</h3>
      <div id="rla-branches-list">Loading...</div>
    </div>
    <div class="rla-widget">
      <h3>Payment Methods</h3>
      <div id="rla-payment-methods-list">Loading...</div>
    </div>
    <div class="rla-widget">
      <h3>Workflow Settings</h3>
      <div id="rla-workflow-list">Loading...</div>
    </div>
    <div class="rla-widget">
      <h3>Plugin Registry</h3>
      <div id="rla-plugin-list">Loading...</div>
    </div>
    <div class="rla-widget">
      <h3>Integrations</h3>
      <div id="rla-integration-list">Loading...</div>
    </div>
  </div>
</section>
<script>document.addEventListener('DOMContentLoaded',function(){if(typeof RLA_PMS!=='undefined'&&RLA_PMS.initSettings)RLA_PMS.initSettings();});</script>