<?php if (!defined('ABSPATH')) exit; ?>
<section class="rla-page rla-clinical">
  <div class="rla-page-header"><h1>Clinical</h1></div>
  <div class="rla-widget"><h3>Consultation & Assessment</h3><p>Select a patient to begin consultation.</p><button class="rla-btn rla-btn-primary" onclick="RLA_PMS.openPatientPicker()">Select Patient</button></div>
  <div class="rla-widget"><h3>Treatment Plans</h3><p>Manage active treatment plans.</p></div>
  <div class="rla-widget"><h3>Treatment Sessions</h3><p>Record and complete sessions.</p></div>
</section>
<script>document.addEventListener('DOMContentLoaded',function(){if(typeof RLA_PMS!=='undefined'&&RLA_PMS.initClinical)RLA_PMS.initClinical();});</script>