<?php if (!defined('ABSPATH')) exit; ?>
<section class="rla-page rla-dashboard">
  <div class="rla-page-header">
    <h1>Dashboard</h1>
    <div class="rla-page-actions">
      <button class="rla-btn rla-btn-primary" onclick="RLA_PMS.refreshDashboard()">↻ Refresh</button>
    </div>
  </div>
  <div class="rla-kpi-grid" id="rla-kpi-grid">
    <div class="rla-kpi-card" data-kpi="total_patients"><span class="rla-kpi-label">Total Patients</span><span class="rla-kpi-value">—</span></div>
    <div class="rla-kpi-card" data-kpi="new_patients"><span class="rla-kpi-label">New Patients</span><span class="rla-kpi-value">—</span></div>
    <div class="rla-kpi-card" data-kpi="today_appointments"><span class="rla-kpi-label">Today's Appointments</span><span class="rla-kpi-value">—</span></div>
    <div class="rla-kpi-card" data-kpi="completed_appointments"><span class="rla-kpi-label">Completed</span><span class="rla-kpi-value">—</span></div>
    <div class="rla-kpi-card" data-kpi="cancelled_appointments"><span class="rla-kpi-label">Cancelled</span><span class="rla-kpi-value">—</span></div>
    <div class="rla-kpi-card" data-kpi="no_show_appointments"><span class="rla-kpi-label">No-Shows</span><span class="rla-kpi-value">—</span></div>
    <div class="rla-kpi-card" data-kpi="pending_appointments"><span class="rla-kpi-label">Pending</span><span class="rla-kpi-value">—</span></div>
    <div class="rla-kpi-card" data-kpi="revenue"><span class="rla-kpi-label">Revenue</span><span class="rla-kpi-value">—</span></div>
    <div class="rla-kpi-card" data-kpi="collections"><span class="rla-kpi-label">Collections</span><span class="rla-kpi-value">—</span></div>
    <div class="rla-kpi-card" data-kpi="outstanding"><span class="rla-kpi-label">Outstanding</span><span class="rla-kpi-value">—</span></div>
    <div class="rla-kpi-card" data-kpi="active_plans"><span class="rla-kpi-label">Active Plans</span><span class="rla-kpi-value">—</span></div>
    <div class="rla-kpi-card" data-kpi="package_balances"><span class="rla-kpi-label">Package Balances</span><span class="rla-kpi-value">—</span></div>
  </div>
  <div class="rla-widgets-row">
    <div class="rla-widget rla-widget-therapist" id="rla-widget-therapist">
      <h3>Therapist Performance</h3>
      <div class="rla-widget-body">Loading...</div>
    </div>
    <div class="rla-widget rla-widget-branch" id="rla-widget-branch">
      <h3>Branch Performance</h3>
      <div class="rla-widget-body">Loading...</div>
    </div>
  </div>
  <div class="rla-widgets-row">
    <div class="rla-widget" id="rla-widget-followups">
      <h3>Patient Follow-ups</h3>
      <div class="rla-widget-body">Loading...</div>
    </div>
    <div class="rla-widget" id="rla-widget-upcoming">
      <h3>Upcoming Appointments</h3>
      <div class="rla-widget-body">Loading...</div>
    </div>
  </div>
</section>
<script>
document.addEventListener('DOMContentLoaded', function() {
  if (typeof RLA_PMS !== 'undefined' && RLA_PMS.initDashboard) RLA_PMS.initDashboard();
});
</script>