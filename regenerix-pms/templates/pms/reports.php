<?php if (!defined('ABSPATH')) exit; ?>
<section class="rla-page rla-reports">
  <div class="rla-page-header"><h1>Reports</h1></div>
  <div class="rla-filters">
    <select id="rla-report-type" class="rla-select">
      <option value="patient_registration">Patient Registration</option>
      <option value="appointment_summary">Appointment Summary</option>
      <option value="revenue">Revenue</option>
      <option value="expense">Expenses</option>
      <option value="package">Packages</option>
      <option value="staff_performance">Staff Performance</option>
      <option value="branch_performance">Branch Performance</option>
    </select>
    <input type="date" id="rla-report-from" class="rla-input">
    <input type="date" id="rla-report-to" class="rla-input">
    <button class="rla-btn rla-btn-primary" onclick="RLA_PMS.runReport()">Run Report</button>
    <button class="rla-btn" onclick="RLA_PMS.exportReport('csv')">Export CSV</button>
    <button class="rla-btn" onclick="RLA_PMS.exportReport('pdf')">Export PDF</button>
  </div>
  <div id="rla-report-results" class="rla-report-results"></div>
</section>
<script>document.addEventListener('DOMContentLoaded',function(){if(typeof RLA_PMS!=='undefined'&&RLA_PMS.initReports)RLA_PMS.initReports();});</script>