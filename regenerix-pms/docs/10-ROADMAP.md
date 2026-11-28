# 10 — Development Roadmap

## Phase overview
| Phase | Focus | Status | Exit Criteria |
|-------|-------|--------|---------------|
| 1 | Audit | ✅ Done | Report signed off |
| 2 | Design docs | 🟡 In progress | All 14 docs written + approved |
| 3 | Foundation | ⏳ Pending | Auth/RBAC/branches/migration runner/audit + UI shell working; legacy regression green |
| 4 | Core clinical | ⏳ Pending | Patients, Appointments, Consultations, Plans, Sessions CRUD + workflow; perms enforced |
| 5 | Financial | ⏳ Pending | Packages, Billing, Payments, Wallet, Expenses CRUD + PDF; transaction-safe completion |
| 6 | Operations | ⏳ Pending | Staff, Reports, Communication, Multi-branch consolidated; automations |
| 7 | Testing & Optimization | ⏳ Pending | Test suite, security review, perf, docs complete, changelog current |

## Phase 3 — Foundation (starts after design sign-off)
- **3.1** Extend `RLA_Auth`: add `user_id`, `role_id`, `branch_ids[]` to session; new `RLA_PMS_Permissions`.
- **3.2** `RLA_PMS_Routes`: new `rla_page` values for PMS screens (`pms-dashboard`, `pms-patients`, `pms-appointments`, `pms-clinical`, `pms-billing`, `pms-reports`, `pms-staff`, `pms-settings`, `pms-branches`).
- **3.3** `RLA_PMS_Schema::install()` — creates all `rla_pms_*` tables via `dbDelta`; versioned migrations.
- **3.4** `RLA_PMS_Permissions` class + matrix (doc 09) enforced on every new AJAX.
- **3.5** `RLA_PMS_Audit` service + `rla_pms_audit_logs`.
- **3.6** `RLA_PMS_Workflow` engine (trigger → reactions).
- **3.7** UI shell: sidebar, top bar, branch switcher, global search, notifications, design tokens loaded.
- **3.8** Settings page (clinic, branches, roles, permissions, payment methods, notification defaults).
- **3.9** Regression: all existing `rla_*` actions + routes + lead/consent/meta flows still work.

## Phase 4 — Core Clinical Workflow
- **4.1** Patients: extended profile (`rla_pms_patients` + docs + medical history + allergies + timeline), search/filters, profile tabs.
- **4.2** Appointments: services, types, rooms, therapist availability, calendar (day/week/month), booking/reschedule/cancel, check-in→waiting→started→completed/no-show, conflict prevention, recurring.
- **4.3** Consultation/Assessment: templates, initial consult, pain/ROM/strength, diagnosis, goals, follow-up eval.
- **4.4** Treatment Plans: diagnosis-linked, goals, sessions/duration, modalities/exercises, therapist, frequency, progress, review.
- **4.5** Treatment Sessions: links patient+appt+plan, record, exercises/modalities, notes, pain before/after, progress, recommendations, next appt, **completion transaction**.
- **4.6** Workflow on session completion (doc 04): package deduction (guarded by UNIQUE), billing, progress update, follow-up, notifications (enqueued), audit.

## Phase 5 — Financial Workflow
- **5.1** Packages: CRUD, purchase/assign, balance tracking, renewal/extension/cancel/refund, history.
- **5.2** Billing: invoices (service/consult/treatment/package), discounts, tax, PDF (dompdf), statuses.
- **5.3** Payments: record (full/partial), methods, references, receipts (PDF), outstanding, history.
- **5.4** Refunds/Credit notes.
- **5.5** Wallet: advance, balance, transactions, refunds, audit trail.
- **5.6** Expenses: categories, entry, receipts, approval, reports.

## Phase 6 — Operations
- **6.1** Staff: profiles, roles, branch assignment, hours, availability, attendance, leave, performance.
- **6.2** Reports: all 14 types (doc 01 §5 M13) with date/branch/therapist filters, CSV/XLSX/PDF export.
- **6.3** Communication: channel adapters (WhatsApp/SMS/Email/Push), templates, automations (reminders, confirmations, follow-ups, expiry, reactivation, feedback), logs.
- **6.4** Multi-branch: branch details/settings/services, consolidated cross-branch reports (Super Admin), branch-level data scoping (doc 09).

## Phase 7 — Testing & Optimization
- **7.1** Unit tests (PHPUnit): services, validators, workflow engine.
- **7.2** Integration tests: AJAX contracts, permissions, transactions.
- **7.3** Security review: auth, RBAC, uploads, PHI handling, OWASP.
- **7.4** Performance: query indexes, N+1 elimination, caching strategy.
- **7.5** Documentation sweep: all 14 docs current; changelog complete; plugin/integration registries synced.
- **7.6** Regression: full legacy flow + all PMS modules.

## Milestones & sign-off
- Phase 2 sign-off → Phase 3 starts.
- Phase 3 demo (shell + perms + audit) → Phase 4 starts.
- Phase 4 demo (clinical flow + session completion transaction) → Phase 5 starts.
- Phase 5 demo (billing + package deduction + PDF) → Phase 6 starts.
- Phase 6 demo (reports + comms + multi-branch) → Phase 7 starts.
- Phase 7 complete → **Release Candidate**.