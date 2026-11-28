<?php if (!defined('ABSPATH')) exit; ?>
<section class="rla-page rla-appointments">
  <div class="rla-page-header">
    <h1>Appointments</h1>
    <div class="rla-page-actions">
      <button class="rla-btn rla-btn-primary" onclick="RLA_PMS.openApptModal()">+ Book Appointment</button>
    </div>
  </div>
  <div class="rla-calendar-controls">
    <button class="rla-btn" onclick="RLA_PMS.apptPrev()">◀</button>
    <span id="rla-cal-date"></span>
    <button class="rla-btn" onclick="RLA_PMS.apptNext()">▶</button>
    <button class="rla-btn" onclick="RLA_PMS.apptToday()">Today</button>
    <select id="rla-appt-view" class="rla-select"><option value="day">Day</option><option value="week" selected>Week</option><option value="month">Month</option></select>
  </div>
  <div id="rla-calendar" class="rla-calendar"></div>
</section>
<div id="rla-appt-modal" class="rla-modal-overlay" style="display:none">
  <div class="rla-modal">
    <div class="rla-modal-header"><h2>Book Appointment</h2><button class="rla-modal-close" onclick="RLA_PMS.closeModal('rla-appt-modal')">×</button></div>
    <form id="rla-appt-form" class="rla-form">
      <div class="rla-form-row"><label>Patient *</label><select name="patient_id" required class="rla-select"></select></div>
      <div class="rla-form-row"><label>Therapist *</label><select name="therapist_id" required class="rla-select"></select></div>
      <div class="rla-form-row"><label>Branch *</label><select name="branch_id" required class="rla-select"></select></div>
      <div class="rla-form-row"><label>Date *</label><input type="datetime-local" name="start_at" required class="rla-input"></div>
      <div class="rla-form-row"><label>Duration (min)</label><input type="number" name="duration_min" value="30" class="rla-input"></div>
      <div class="rla-form-row"><label>Notes</label><textarea name="notes" class="rla-input" rows="2"></textarea></div>
      <div class="rla-form-actions">
        <button type="button" class="rla-btn" onclick="RLA_PMS.closeModal('rla-appt-modal')">Cancel</button>
        <button type="submit" class="rla-btn rla-btn-primary">Book</button>
      </div>
    </form>
  </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
  if (typeof RLA_PMS !== 'undefined' && RLA_PMS.initAppointments) RLA_PMS.initAppointments();
});
</script>