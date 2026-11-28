<?php if (!defined('ABSPATH')) exit; ?>
<section class="rla-page rla-branches">
  <div class="rla-page-header">
    <h1>Branches</h1>
    <div class="rla-page-actions"><button class="rla-btn rla-btn-primary" onclick="RLA_PMS.openBranchModal()">+ Add Branch</button></div>
  </div>
  <div class="rla-table-wrap">
    <table class="rla-table" id="rla-branches-table">
      <thead><tr><th>Name</th><th>Code</th><th>Phone</th><th>Email</th><th>Active</th><th>Actions</th></tr></thead>
      <tbody></tbody>
    </table>
  </div>
</section>
<script>document.addEventListener('DOMContentLoaded',function(){if(typeof RLA_PMS!=='undefined'&&RLA_PMS.initBranches)RLA_PMS.initBranches();});</script>