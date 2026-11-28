/* Regenerix PMS Core JS */
(() => {
  'use strict';

  const API = {
    async post(action, data = {}) {
      const params = new URLSearchParams({ action, rla_nonce: window.RLA_PMS?.nonce, ...data });
      const res = await fetch(window.RLA_PMS?.ajaxUrl, { method: 'POST', headers: { 'Content-Type': 'application/x-www-form-urlencoded' }, body: params });
      return res.json();
    }
  };

  const State = { user: null, branches: [], selectedBranch: null };

  async function init() {
    await loadSession();
    if (!State.user && !location.pathname.includes('/pms-login')) {
      location.href = '/admin/pms-login'; return;
    }
    bindUI();
    await loadBranches();
    pageInit();
  }

  async function loadSession() {
    try {
      const res = await API.post('rla_pms_session_get');
      if (res.success) { State.user = res.data.user; updateUserUI(); }
    } catch (e) { console.error(e); }
  }

  function updateUserUI() {
    const el = document.getElementById('rla-user-name');
    if (el && State.user) el.textContent = State.user.display_name || State.user.user_login;
    const av = document.getElementById('rla-avatar');
    if (av && State.user) av.textContent = (State.user.display_name || State.user.user_login).charAt(0).toUpperCase();
  }

  async function loadBranches() {
    try {
      const res = await API.post('rla_pms_branch_list');
      if (res.success) { State.branches = res.data.branches; renderBranchSwitcher(); }
    } catch (e) { console.error(e); }
  }

  function renderBranchSwitcher() {
    const sel = document.getElementById('rla-branch-switcher');
    if (!sel) return;
    sel.innerHTML = '<option value="">All Branches</option>';
    State.branches.forEach(b => { const o = document.createElement('option'); o.value = b.id; o.textContent = b.name; sel.appendChild(o); });
    sel.addEventListener('change', () => { State.selectedBranch = sel.value ? parseInt(sel.value) : null; triggerBranchChange(); });
  }

  function triggerBranchChange() {
    if (window.RLA_PMS.onBranchChange) window.RLA_PMS.onBranchChange(State.selectedBranch);
  }

  function bindUI() {
    const toggle = document.getElementById('rla-sidebar-toggle');
    const sidebar = document.getElementById('rla-sidebar');
    const main = document.querySelector('.rla-main');
    toggle?.addEventListener('click', () => { sidebar.classList.toggle('collapsed'); main.classList.toggle('sidebar-collapsed'); });

    const notif = document.getElementById('rla-notif-btn');
    notif?.addEventListener('click', () => toast('Notifications coming soon', 'info'));
  }

  function pageInit() {
    const path = location.pathname;
    if (path.includes('/pms-dashboard')) initDashboard();
    else if (path.includes('/pms-patients')) initPatients();
    else if (path.includes('/pms-appointments')) initAppointments();
    else if (path.includes('/pms-clinical')) initClinical();
    else if (path.includes('/pms-billing')) initBilling();
    else if (path.includes('/pms-reports')) initReports();
    else if (path.includes('/pms-staff')) initStaff();
    else if (path.includes('/pms-settings')) initSettings();
    else if (path.includes('/pms-branches')) initBranches();
  }

  function initDashboard() {
    refreshDashboard();
  }

  async function refreshDashboard() {
    const kpis = ['total_patients','new_patients','today_appointments','completed_appointments','cancelled_appointments','no_show_appointments','pending_appointments','revenue','collections','outstanding','active_plans','package_balances'];
    for (const kpi of kpis) {
      document.querySelectorAll(`[data-kpi="${kpi}"] .rla-kpi-value`).forEach(el => el.textContent = '...');
    }
    try {
      const res = await API.post('rla_pms_report_run', { type: 'patient_registration', branch_id: State.selectedBranch || 0 });
      if (res.success && res.data.report) {
        setKPI('total_patients', res.data.report.total);
        setKPI('new_patients', '—');
      }
      const res2 = await API.post('rla_pms_report_run', { type: 'appointment_summary', branch_id: State.selectedBranch || 0 });
      if (res2.success && res2.data.report) {
        setKPI('today_appointments', res2.data.report.total);
      }
      const res3 = await API.post('rla_pms_report_run', { type: 'revenue', branch_id: State.selectedBranch || 0 });
      if (res3.success && res3.data.report) {
        setKPI('revenue', formatCurrency(res3.data.report.total_revenue || 0));
        setKPI('collections', formatCurrency(res3.data.report.total_collected || 0));
        setKPI('outstanding', formatCurrency(res3.data.report.outstanding || 0));
      }
    } catch (e) { console.error(e); }
  }

  function setKPI(key, value) {
    document.querySelectorAll(`[data-kpi="${key}"] .rla-kpi-value`).forEach(el => el.textContent = value);
  }

  function formatCurrency(n) { return '₹' + n.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 }); }

  function initPatients() {
    loadPatients(1);
    document.getElementById('rla-patient-form')?.addEventListener('submit', savePatient);
    document.getElementById('rla-patient-search')?.addEventListener('input', debounce(() => loadPatients(1), 300));
    document.getElementById('rla-patient-status')?.addEventListener('change', () => loadPatients(1));
    document.getElementById('rla-patient-branch')?.addEventListener('change', () => loadPatients(1));
    loadBranchOptions('rla-patient-branch');
  }

  async function loadPatients(page = 1) {
    const search = document.getElementById('rla-patient-search')?.value || '';
    const status = document.getElementById('rla-patient-status')?.value || '';
    const branch = document.getElementById('rla-patient-branch')?.value || '';
    const res = await API.post('rla_pms_patient_list', { search, status, branch_id: branch, page, per_page: 20 });
    if (!res.success) return;
    const tbody = document.querySelector('#rla-patients-table tbody');
    if (!tbody) return;
    tbody.innerHTML = res.data.patients.map(p => `
      <tr>
        <td>${escapeHtml(p.patient_id || '')}</td>
        <td>${escapeHtml(p.patient_name || '')}</td>
        <td>${escapeHtml(p.phone || '')}</td>
        <td>${escapeHtml(p.email || '')}</td>
        <td>${escapeHtml(p.branch_name || '')}</td>
        <td><span class="rla-badge ${(p.status||'').toLowerCase()}">${escapeHtml(p.status||'')}</span></td>
        <td><button class="rla-btn" onclick="RLA_PMS.editPatient(${p.id})">Edit</button></td>
      </tr>
    `).join('');
    renderPagination('rla-patients-pagination', res.data.page, Math.ceil(res.data.total / res.data.per_page), loadPatients);
  }

  async function savePatient(e) {
    e.preventDefault();
    const data = Object.fromEntries(new FormData(e.target));
    data.branch_id = parseInt(data.branch_id);
    data.assigned_therapist_id = parseInt(data.assigned_therapist_id || 0);
    data.age = parseInt(data.age || 0);
    const action = data.id ? 'rla_pms_patient_update' : 'rla_pms_patient_create';
    const res = await API.post(action, data);
    if (res.success) { toast(data.id ? 'Patient updated' : 'Patient created', 'success'); closeModal('rla-patient-modal'); loadPatients(); }
    else toast(res.data?.message || 'Failed', 'error');
  }

  window.RLA_PMS = {
    API, State, init, loadSession, loadBranches, refreshDashboard, formatCurrency, setKPI,
    initPatients, loadPatients, savePatient,
    openPatientModal() { document.getElementById('rla-patient-modal-title').textContent = 'Add Patient'; document.getElementById('rla-patient-form').reset(); document.getElementById('rla-patient-id').value = ''; document.getElementById('rla-patient-modal').style.display = 'flex'; },
    editPatient(id) { API.post('rla_pms_patient_get', { id }).then(res => { if (res.success) { const p = res.data.patient; document.getElementById('rla-patient-modal-title').textContent = 'Edit Patient'; document.getElementById('rla-patient-id').value = p.id; document.querySelector('[name=patient_name]').value = p.patient_name || ''; document.querySelector('[name=phone]').value = p.phone || ''; document.querySelector('[name=email]').value = p.email || ''; document.querySelector('[name=gender]').value = p.gender || ''; document.querySelector('[name=age]').value = p.age || ''; document.querySelector('[name=branch_id]').value = p.branch_id || ''; document.querySelector('[name=category]').value = p.category || ''; document.querySelector('[name=referral_source]').value = p.referral_source || ''; document.querySelector('[name=emergency_contact_name]').value = p.emergency_contact_name || ''; document.querySelector('[name=notes]').value = p.notes || ''; document.getElementById('rla-patient-modal').style.display = 'flex'; } }); },
    closeModal(id) { document.getElementById(id).style.display = 'none'; },
    onBranchChange: null
  };

  function debounce(fn, ms) { let t; return (...a) => { clearTimeout(t); t = setTimeout(() => fn(...a), ms); }; }
  function escapeHtml(s) { return String(s).replace(/[&<>"']/g, c => ({'&':'&','<':'<','>':'>','"':'"',"'":'''}[c])); }
  function toast(msg, type = 'success') { const root = document.getElementById('rla-toast-root'); if (!root) return; const t = document.createElement('div'); t.className = 'rla-toast' + (type ? ' ' + type : ''); t.textContent = msg; root.appendChild(t); setTimeout(() => t.remove(), 4000); }
  function renderPagination(id, page, total, onPage) { const el = document.getElementById(id); if (!el) return; el.innerHTML = ''; if (total <= 1) return; const max = Math.min(total, 5); let start = Math.max(1, page - 2); start = Math.min(start, total - max + 1); for (let i = start; i < start + max; i++) { const b = document.createElement('button'); b.textContent = i; b.className = i === page ? 'active' : ''; b.onclick = () => onPage(i); el.appendChild(b); } }
  function loadBranchOptions(selectId) { const sel = document.getElementById(selectId); if (!sel) return; sel.innerHTML = '<option value="">Select Branch</option>'; State.branches.forEach(b => { const o = document.createElement('option'); o.value = b.id; o.textContent = b.name; sel.appendChild(o); }); }

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init); else init();
})();