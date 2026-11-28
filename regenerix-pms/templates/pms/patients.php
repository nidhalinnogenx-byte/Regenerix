<?php if (!defined('ABSPATH')) exit; ?>
<section class="rla-page rla-patients">
  <div class="rla-page-header">
    <h1>Patients</h1>
    <div class="rla-page-actions">
      <button class="rla-btn rla-btn-primary" onclick="RLA_PMS.openPatientModal()">+ Add Patient</button>
    </div>
  </div>
  <div class="rla-filters">
    <input type="search" id="rla-patient-search" placeholder="Search by name, phone, email..." class="rla-input">
    <select id="rla-patient-status" class="rla-select"><option value="">All Statuses</option><option value="Active">Active</option><option value="Inactive">Inactive</option></select>
    <select id="rla-patient-branch" class="rla-select"><option value="">All Branches</option></select>
  </div>
  <div class="rla-table-wrap">
    <table class="rla-table" id="rla-patients-table">
      <thead><tr><th>Patient ID</th><th>Name</th><th>Phone</th><th>Email</th><th>Branch</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody></tbody>
    </table>
  </div>
  <div class="rla-pagination" id="rla-patients-pagination"></div>
</section>
<div id="rla-patient-modal" class="rla-modal-overlay" style="display:none">
  <div class="rla-modal">
    <div class="rla-modal-header"><h2 id="rla-patient-modal-title">Add Patient</h2><button class="rla-modal-close" onclick="RLA_PMS.closeModal('rla-patient-modal')">×</button></div>
    <form id="rla-patient-form" class="rla-form">
      <input type="hidden" name="id" id="rla-patient-id">
      <div class="rla-form-row"><label>First Name *</label><input type="text" name="patient_name" required class="rla-input"></div>
      <div class="rla-form-row"><label>Phone *</label><input type="tel" name="phone" required class="rla-input"></div>
      <div class="rla-form-row"><label>Email</label><input type="email" name="email" class="rla-input"></div>
      <div class="rla-form-row"><label>Gender</label><select name="gender" class="rla-select"><option value="">Select</option><option>Male</option><option>Female</option><option>Other</option></select></div>
      <div class="rla-form-row"><label>Age</label><input type="number" name="age" min="0" max="120" class="rla-input"></div>
      <div class="rla-form-row"><label>Branch *</label><select name="branch_id" required class="rla-select"></select></div>
      <div class="rla-form-row"><label>Category</label><input type="text" name="category" class="rla-input"></div>
      <div class="rla-form-row"><label>Referral Source</label><input type="text" name="referral_source" class="rla-input"></div>
      <div class="rla-form-row"><label>Emergency Contact</label><input type="text" name="emergency_contact_name" class="rla-input"></div>
      <div class="rla-form-row"><label>Notes</label><textarea name="notes" class="rla-input" rows="3"></textarea></div>
      <div class="rla-form-actions">
        <button type="button" class="rla-btn" onclick="RLA_PMS.closeModal('rla-patient-modal')">Cancel</button>
        <button type="submit" class="rla-btn rla-btn-primary">Save</button>
      </div>
    </form>
  </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
  if (typeof RLA_PMS !== 'undefined' && RLA_PMS.initPatients) RLA_PMS.initPatients();
});
</script>