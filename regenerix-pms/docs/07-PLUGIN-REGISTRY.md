# 07 — Plugin Registry

Purpose: track every plugin/module in the system (existing + PMS modules), status, and change history. This registry is maintained in the `rla_pms_plugin_registry` table and also in the admin UI.

## Existing (legacy) plugins — preserved, not modified

| # | Name | Version | Purpose | Type | Enabled | Config Status | Dependencies | Integration Method | API Status | Permissions | Related Modules | Current Functionality | Modification History |
|---|------|---------|---------|------|---------|---------------|--------------|-------------------|------------|-------------|-----------------|----------------------|---------------------|
| 1 | RLA Auth | 2.3.2 | Custom frontend auth (bcrypt, lockout, HMAC session) | Core | ✅ | ✅ Configured | wp-config RLA_* | WP hooks + cookie | N/A | Internal | All | Login, session, password change | — |
| 2 | RLA Routes | 2.3.2 | Custom /admin rewrite routing | Core | ✅ | ✅ Configured | — | WP rewrite | N/A | Internal | All | 9 routes (login, dashboard, appointments, careers, consents, opened-pos, patients, meta-leads, settings) | — |
| 3 | RLA Sheets Service | 2.3.2 | Google Sheets bridge for website leads (Appts/Careers/OpenPos) | Integration | ✅ | ✅ Configured | Apps Script, dompdf | HTTP HMAC + WP transient cache | Active | Admin only | Leads, Dashboard | Read/fetch/cached leads; editable columns per tab | Bugfix 2.2.0, Refactor (cache key, auth modes, PII logging removed) |
| 4 | RLA Ajax Handler | 2.3.2 | AJAX dispatcher for lead mgmt + patients | Core | ✅ | ✅ Configured | RLA Sheets, RLA Auth | wp_ajax_* | Active | Admin only | Leads, Patients | get/update/delete leads; account settings; patient CRUD | Refactor (auth modes, unslash, editable columns) |
| 5 | RLA Dashboard | 2.3.2 | Lead stats cards (per tab) | UI | ✅ | ✅ Configured | RLA Sheets | — | — | Admin only | Leads | Stats, reset baseline (disabled) | Bugfix 2.2.0 (blank row filter, white text fix) |
| 6 | RLA Consent | 2.3.2 | Consent capture, PDF (dompdf), pre-assessment upload, email | Feature | ✅ | ✅ Configured | dompdf, wp_mail | Form POST + AJAX | — | Admin only | Consents | Create, list, PDF, email | — |
| 7 | RLA Meta Leads | 2.3.2 | Meta (FB/IG) Lead Ads ingestion → queue → sheets | Integration | ✅ | ✅ Configured | Meta API, Apps Script | Graph API + Webhook | Active | Admin only | Meta Leads | Sync, retry, subscribe, diagnostics | Bugfix 2.2.0 (notes, priority, webhook 302) |
| 8 | RLA Meta Queue | 2.3.2 | Durable queue with retry/lock for Meta leads | Core | ✅ | ✅ Configured | rla_meta_lead_queue table | WP cron / AJAX | — | Internal | Meta Leads | Enqueue, process, retry, lock | — |
| 9 | RLA Meta Sheets Service | 2.3.2 | Google Sheets bridge for Meta leads | Integration | ✅ | ✅ Configured | Apps Script | HTTP HMAC | Active | Admin only | Meta Leads | Sync to sheets | — |
| 10 | RLA Patients (partial) | 2.3.2 | Patient table + basic lookup | Feature | ✅ | ✅ Configured | rla_patients table | — | — | Admin only | Patients | Table + get/find_by_appointment | New in v2.3+ |

## PMS modules (to be built) — each registered as it ships

| # | Name | Version | Purpose | Type | Enabled | Config Status | Dependencies | Integration Method | API Status | Permissions | Related Modules | Current Functionality | Modification History |
|---|------|---------|---------|------|---------|---------------|--------------|-------------------|------------|-------------|-----------------|----------------------|---------------------|
| 11 | RLA PMS Core | 0.1.0 (dev) | Schema, auth extensions, permissions, audit, workflow engine | Core | ❌ | — | RLA Auth, RLA Routes | — | — | Internal | All PMS | — | — |
| 12 | RLA PMS Patients | 0.1.0 (dev) | Clinical/operational patient profile (extends rla_patients) | Feature | ❌ | — | RLA PMS Core, RLA Patients | — | — | Branch-scoped | Appointments, Clinical, Billing | — | — |
| 13 | RLA PMS Appointments | 0.1.0 (dev) | Real scheduler (calendar, conflicts, availability) | Feature | ❌ | — | RLA PMS Core, Services, Rooms | — | — | Branch-scoped | Patients, Sessions, Billing | — | — |
| 14 | RLA PMS Clinical | 0.1.0 (dev) | Consultations, Assessments, Treatment Plans | Feature | ❌ | — | RLA PMS Core, Templates | — | — | Branch-scoped | Patients, Sessions | — | — |
| 15 | RLA PMS Sessions | 0.1.0 (dev) | Treatment sessions + completion workflow | Feature | ❌ | — | RLA PMS Core, Packages, Billing, Workflow | — | — | Branch-scoped | Clinical, Packages, Billing | — | — |
| 16 | RLA PMS Packages | 0.1.0 (dev) | Package mgmt + deduction tied to sessions | Feature | ❌ | — | RLA PMS Core, Sessions | — | — | Branch-scoped | Sessions, Billing | — | — |
| 17 | RLA PMS Billing | 0.1.0 (dev) | Invoices, payments, receipts (PDF), wallet | Feature | ❌ | — | RLA PMS Core, dompdf | — | — | Branch-scoped | Packages, Sessions, Wallet | — | — |
| 18 | RLA PMS Expenses | 0.1.0 (dev) | Expense tracking + reports | Feature | ❌ | — | RLA PMS Core | — | — | Branch-scoped | Reports | — | — |
| 19 | RLA PMS Staff | 0.1.0 (dev) | Staff profiles, attendance, leave, performance | Feature | ❌ | — | RLA PMS Core, Users | — | — | Branch-scoped | Appointments, Reports | — | — |
| 20 | RLA PMS Communication | 0.1.0 (dev) | Channel adapters, templates, automations, logs | Feature | ❌ | — | RLA PMS Core, Queue pattern | — | — | Branch-scoped | All | — | — |
| 21 | RLA PMS Reports | 0.1.0 (dev) | All 14 report types + export (CSV/XLSX/PDF) | Feature | ❌ | — | RLA PMS Core | — | — | Branch-scoped | All | — | — |
| 22 | RLA PMS Multi-Branch | 0.1.0 (dev) | Branch settings, consolidated reports, data scoping | Core | ❌ | — | RLA PMS Core, User Branches | — | — | Admin | All | — | — |
| 23 | RLA PMS Admin | 0.1.0 (dev) | Central settings panel (services, templates, roles, plugins) | Feature | ❌ | — | RLA PMS Core | — | — | Admin | All | — | — |

**Registry rules:**
- New modules added here on first PR merge.
- `Enabled` flips to ✅ only after Phase X acceptance tests pass.
- `Modification History` appended on every structural change.
- This table is the canonical source; the DB table `rla_pms_plugin_registry` mirrors it.