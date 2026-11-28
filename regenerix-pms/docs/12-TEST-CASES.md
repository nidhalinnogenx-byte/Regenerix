# 12 — Test Cases & Test Plan

## Strategy
- **Unit** (PHPUnit): services, validators, workflow engine, permissions, money, PDF generation. Synthetic fixtures only.
- **Integration** (WordPress test suite): AJAX contracts, DB transactions, branch scoping, audit logging.
- **E2E/Manual**: full clinical flow, billing flow, multi-branch reports, legacy regression.
- **Security**: auth, RBAC, uploads, PHI handling, OWASP top 10.
- **Performance**: query plans, N+1, cache hits.

## Test suites by phase

### Phase 3 — Foundation
| ID | Area | Case | Expected |
|----|------|------|----------|
| F-01 | Auth | Login with valid credentials → session cookie set, user_id+role+branches in session | ✅ |
| F-02 | Auth | 5 failed logins → IP locked for 15 min | ✅ |
| F-03 | Auth | Session expiry → redirect to login | ✅ |
| F-04 | Permissions | Super Admin can access all branches | ✅ |
| F-05 | Permissions | Therapist sees only own patients | ✅ |
| F-06 | Permissions | Receptionist cannot create treatment plan | ✅ |
| F-07 | Schema | `RLA_PMS_Schema::install()` creates all tables idempotently | ✅ |
| F-08 | Audit | Any service call writes `rla_pms_audit_logs` with changes_json | ✅ |
| F-09 | Workflow | Trigger event fires ordered reactions; failure rolls back transaction | ✅ |
| F-10 | Legacy | Existing `rla_get_leads` still returns leads | ✅ |
| F-11 | Legacy | Consent form still submits, PDF generates | ✅ |
| F-12 | Legacy | Meta webhook still queues leads | ✅ |

### Phase 4 — Core Clinical
| ID | Area | Case | Expected |
|----|------|------|----------|
| C-01 | Patients | Create patient with all fields → persists, timeline event | ✅ |
| C-02 | Patients | Search by phone/email/name + branch filter | ✅ |
| C-03 | Patients | Soft delete hides from lists, audit logged | ✅ |
| C-04 | Appointments | Book conflicting time → 409 conflict | ✅ |
| C-05 | Appointments | Recurring series created correctly | ✅ |
| C-06 | Appointments | Check-in → waiting → started → completed timestamps | ✅ |
| C-07 | Consultation | Template-driven assessment saves structured answers | ✅ |
| C-08 | Treatment Plan | Diagnosis-linked plan with modalities/exercises | ✅ |
| C-09 | Sessions | Session linked to patient+appt+plan; session# auto | ✅ |
| C-10 | Session completion | Package deduction: remaining--, transaction row, UNIQUE guard | ✅ |
| C-11 | Session completion | Billing path creates invoice when no package | ✅ |
| C-12 | Session completion | Both paths: progress update + follow-up appt + audit | ✅ |
| C-13 | Session completion | Idempotent: second complete returns same result | ✅ |

### Phase 5 — Financial
| ID | Area | Case | Expected |
|----|------|------|----------|
| FN-01 | Packages | Purchase assigns balance; expiry date set | ✅ |
| FN-02 | Packages | Deduct on session completion → balance correct | ✅ |
| FN-03 | Packages | Duplicate deduction attempt → rejected by UNIQUE | ✅ |
| FN-04 | Billing | Invoice with multiple item types totals correctly | ✅ |
| FN-05 | Billing | Partial payment reduces balance | ✅ |
| FN-06 | Billing | PDF invoice/receipt renders (dompdf) | ✅ |
| FN-07 | Wallet | Credit/Debit updates balance, transaction logged | ✅ |
| FN-08 | Refunds | Refund creates credit note, adjusts balance | ✅ |
| FN-09 | Expenses | Approved expense appears in branch report | ✅ |

### Phase 6 — Operations
| ID | Area | Case | Expected |
|----|------|------|----------|
| O-01 | Reports | Each of 14 report types returns data + filters | ✅ |
| O-02 | Reports | CSV/XLSX/PDF export downloads valid file | ✅ |
| O-03 | Communication | Automation trigger → queued job → sent → log entry | ✅ |
| O-04 | Communication | Template variable substitution works | ✅ |
| O-05 | Multi-branch | Super Admin sees consolidated revenue | ✅ |
| O-06 | Multi-branch | Branch Admin sees only their branch | ✅ |

### Phase 7 — Security & Performance
| ID | Area | Case | Expected |
|----|------|------|----------|
| S-01 | Auth | Session fixation prevented (regenerate on login) | ✅ |
| S-02 | Upload | Non-image rejected, size limit enforced | ✅ |
| S-03 | SQLi | All repo queries use prepare() | ✅ |
| S-04 | XSS | Output escaped in templates | ✅ |
| S-05 | PHI | No PHI in logs, error messages generic | ✅ |
| P-01 | Perf | Dashboard loads <500ms with 10k patients | ✅ |
| P-02 | Perf | Appointment calendar no N+1 | ✅ |

## CI / automation
- PHPUnit on every push.
- Manual regression checklist (F-10 to F-12 + legacy flows) at each phase gate.
- Synthetic dataset: 5 branches, 20 users, 500 patients, 2000 appointments, 5000 sessions, 100 packages, 500 invoices.