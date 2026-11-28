<?php if (!defined('ABSPATH')) exit; ?>
<section class="rla-page rla-billing">
  <div class="rla-page-header">
    <h1>Billing</h1>
    <div class="rla-page-actions"><button class="rla-btn rla-btn-primary" onclick="RLA_PMS.openInvoiceModal()">+ Create Invoice</button></div>
  </div>
  <div class="rla-filters">
    <select id="rla-invoice-status" class="rla-select"><option value="">All Statuses</option><option value="draft">Draft</option><option value="issued">Issued</option><option value="paid">Paid</option><option value="partial">Partial</option><option value="void">Void</option></select>
    <input type="search" id="rla-invoice-search" placeholder="Search invoice # or patient..." class="rla-input">
  </div>
  <div class="rla-table-wrap">
    <table class="rla-table" id="rla-invoices-table">
      <thead><tr><th>Invoice #</th><th>Patient</th><th>Total</th><th>Paid</th><th>Balance</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody></tbody>
    </table>
  </div>
</section>
<script>document.addEventListener('DOMContentLoaded',function(){if(typeof RLA_PMS!=='undefined'&&RLA_PMS.initBilling)RLA_PMS.initBilling();});</script>