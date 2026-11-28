# Regenerix Lead Admin — Phase 1 Audit & Proposed Roadmap

**Audit type:** Read-only inspection (no files modified)
**Goal of audit:** Establish a baseline inventory of the existing system before building the Physiotherapy CRM/PMS, and propose a roadmap for approval.

---

## 1. What already exists (baseline inventory)

The uploaded project `regenerix-lead-admin.zip` is **not** a physiotherapy PMS. It is a **WordPress plugin** (v2.3.2, "Regenerix Lead Admin") that provides a **standalone frontend lead-management portal** for a healthcare business (theregenerix.com), plus a **Meta (Facebook/Instagram) Lead Ads module**, a **consent-form module**, and a **partial patient registry**.

It is ~21,700 lines of application PHP across 31 app files (plus bundled Composer vendor libraries). It is a working, in-production-style plugin with its own changelog files.

### File / module map (non-vendor)

| Area | Files | Purpose |
|------|-------|---------|
| Plugin bootstrap | `regenerix-lead-admin.php` (1077 lines) | Loads classes, registers patient module + table |
| Auth | `includes/class-auth.php` (987) | Custom frontend auth, bcrypt, brute-force lockout, HMAC sessions |
| Routing | `includes/class-routes.php` (427) | Custom `/admin/*` rewrite routes → templates |
| Website leads | `includes/class-sheets-service.php` (1922), `class-ajax-handler.php` (1582), `class-dashboard.php` (48) | Google Sheets–backed lead mgmt (Appointments / Careers / Opened Positions) |
| Meta Lead Ads | `class-meta-*.php` (api 814, sheets 666, leads 473, ajax 504, queue 419, webhook 327, sheet-map 333, local-data 184) | Facebook/Instagram lead ingestion, queue, webhook, sync |
| Consent | `includes/class-consent.php` (1622), `class-consent-pdf.php` (783) | Consent capture, PDF generation, pre-assessment file upload, email |
| Patients (partial) | `includes/class-patients.php` (125), patient code in main plugin | `rla_patients` table + basic lookup helpers |
| Templates (UI) | `templates/*.php` (dashboard, appointments, careers, consent-forms, patients, settings, login, meta-leads, etc.) | Frontend screens |
| Assets | `assets/css/*`, `assets/js/*` | Admin styling + scripts |
| Google Apps Script | `google-apps-script-production.js`, `google-apps-script-meta.js` | Server-side Google Sheets bridge |
| Vendor | `vendor/` (dompdf, sabberworm/php-css-parser, masterminds/html5, php-font-lib, php-svg-lib) | PDF + HTML/CSS parsing |

---

## 2. Technologies in use

- **Backend:** PHP 7.4+ (tested to WP 6.7), WordPress plugin architecture (`add_action`, `wp_ajax_*`, `dbDelta`, `$wpdb`, rewrite rules, nonces, transients).
- **Database:** MySQL/MariaDB via WordPress `$wpdb` (custom tables with `dbDelta`).
- **Frontend:** Server-rendered PHP templates, custom CSS (`olive/green healthcare` theme), vanilla JS with AJAX. No SPA framework, no build step.
- **PDF:** dompdf (+ php-font-lib, php-svg-lib, html5, css-parser).
- **External services:** Google Sheets (via Apps Script bridge), Meta Graph API (Lead Ads), SMTP/`wp_mail` for email.
- **Dependency mgmt:** Composer (`vendor/autoload.php`).

---

## 3. Existing database schema (custom tables)

All created via `dbDelta`, prefixed `{$wpdb->prefix}`:

1. **`rla_patients`** — id, patient_id (unique), consent_id, appointment_id, patient_name, dob/age, gender, phone, email, emergency_contact_name/relationship, referred_by, primary_consultant, consultation_type, current_status (default 'Active'), assigned_staff, created_at, updated_at. Indexed on patient_id, appointment_id, consent_id, phone, email.
2. **`rla_consent`** (via `class-consent.php`) — submission_id, email, phone, first/last name, age, gender, injury_details, referral_source, cancellation_accepted, consent_accepted, pdf_path/url, pre_assessment_file, timestamps.
3. **`rla_meta_lead_local`** — meta_lead_id (PK), assigned_to, follow_up_date, priority, follow_up_notes, updated_at (admin-editable overlay for Meta leads).
4. **`rla_meta_lead_queue`** — ingestion queue: meta_lead_id (unique), page_id, form_id, ad_id, adgroup_id, created_time, received_at, processing_status, retry_count, next_attempt_at, locked_at, last_error, processed_at.

**Note:** Website leads (Appointments/Careers/Opened Positions) are **not** in the DB — they live in **Google Sheets** and are cached in WP transients (60s). This is a key architectural constraint.

---

## 4. Plugins / integrations active (Integration Registry baseline)

| Integration | Type | Method | Config source | Status |
|-------------|------|--------|---------------|--------|
| Google Sheets (website leads) | Data backend | Apps Script HTTP bridge + HMAC secret | WP options (`rla_sheet_id`, tab names) + `RLA_APPS_SCRIPT_SECRET` | Active |
| Google Sheets (Meta leads) | Data backend | Apps Script bridge | `RLA_META_APPS_SCRIPT_URL/SECRET`, `RLA_META_SPREADSHEET_ID` | Active |
| Meta / Facebook Lead Ads | Inbound API | Graph API (`graph.facebook.com`), Bearer token + `appsecret_proof` | `wp-config.php`: `RLA_META_PAGE_ID`, `RLA_META_PAGE_ACCESS_TOKEN`, `RLA_META_APP_ID`, `RLA_META_APP_SECRET`, `RLA_META_GRAPH_API_VERSION` | Active |
| Meta Webhook | Inbound webhook | Signed webhook verify | `RLA_META_WEBHOOK_VERIFY_TOKEN` | Active |
| Email | Outbound | `wp_mail` (consent + notifications) | WP | Active |
| dompdf | Library | In-process | Composer | Active |

**Secrets handling:** External credentials are read from `wp-config.php` constants (good — not hard-coded in plugin files), not exposed to the frontend. The refactor log notes removal of PII logging — a positive security sign.

---

## 5. Existing functionality (what works today)

- Custom frontend login at `/admin/` (separate from wp-admin), bcrypt hashing, 5-attempt / 15-min lockout, HMAC-signed session cookie (24h), nonce checks.
- Lead management portal: list/search/filter/paginate leads from Google Sheets; edit **admin-editable** workflow columns only (Status, Assigned To, Follow-up, Notes, Priority, etc.); strict **read-only** protection on user-submitted fields (frontend + backend enforced).
- Dashboard with per-tab stats; dashboard reset baseline (currently disabled via flag).
- Meta Lead Ads: webhook ingestion → durable queue with retry/lock → sheet sync; connection/token diagnostics; page subscription.
- Consent forms: capture, PDF generation, pre-assessment file upload, confirmation email, recent-consents list.
- Settings page (password change, sheet IDs, editable-column config, connection tests).
- Partial patient registry (table + lookup by id / appointment).

---

## 6. What is MISSING (vs. the physiotherapy PMS brief)

Essentially the entire clinical/financial PMS. Missing modules:

- **Dashboard** as specified (today's appts, revenue, collections, outstanding, package balances, therapist/branch performance) — current dashboard is lead-count only.
- **Full Patient Management** (medical history, allergies, documents, timeline, linked billing/package/communication history). Current patient table is a stub.
- **Appointment Management** with calendar/day/week/month, therapist & room scheduling, conflict prevention, recurring appts, check-in/waiting/started/completed/no-show lifecycle. (Today "Appointments" = a lead sheet, not a scheduling engine.)
- **Consultation & Assessment** (pain, ROM, strength, diagnosis, goals, configurable templates).
- **Treatment Plans** and **Treatment Sessions** (the clinical core — entirely absent).
- **Packages** (session counts, balances, deduction tied to completed sessions, refunds).
- **Billing/Invoicing/Payments/Receipts** (only dompdf is present; no invoice/payment engine). Wallet/advance.
- **Expenses**, **Staff/attendance/leave**, **Communication/automations** (WhatsApp/SMS/reminders), **Reports** (CSV/Excel/PDF), **Multi-branch**, and a full **Admin/Settings** with RBAC + branch permissions.
- **Relational clinical data model** — current storage is lead/sheet oriented, not a normalized patient→appt→plan→session→invoice graph.
- **Audit logging, soft deletion, transaction-safe workflows** as first-class concerns.

---

## 7. What can be REUSED

- **Auth scaffold** (`class-auth.php`) — extend to RBAC + branch scoping rather than rebuild.
- **Routing + template + asset architecture** — proven pattern for adding new admin pages.
- **Settings/options infrastructure** and **connection-test** UX.
- **dompdf** — reuse for invoices/receipts/PDF reports.
- **Meta/Google Sheets integrations + queue pattern** — preserve; the queue/retry design is reusable for communication/automation jobs.
- **Patient table + consent module** — keep and extend (add clinical columns/related tables) rather than replace.
- **The olive/green design system** — evolve into the PMS design system.

---

## 8. Risks & constraints

1. **Storage model mismatch:** Leads live in Google Sheets, not the DB. A clinical PMS needs a real relational DB. Decision needed: keep Sheets for leads, build PMS on DB tables (recommended), avoid mixing the two.
2. **No framework:** Custom PHP/WP. Building a 15-module PMS on raw WP is feasible but needs a disciplined structure (services, repositories, schema migrations) to stay maintainable.
3. **Security scope increase:** Healthcare data raises the bar (PHI/privacy, encryption at rest, audit). Current auth is solid but single-role; RBAC + branch permissions must be added carefully without breaking existing login.
4. **Backward compatibility:** Existing AJAX action names, option names, HMAC strings, and response shapes are explicitly contractual (per refactor log). New work must not rename/break them.
5. **Vendor lock-in to WP:** The PMS will be a WordPress plugin. Confirm that is the intended deployment target.
6. **No automated tests present** — testing strategy must be introduced (brief Phase 7).
7. **Default credentials in README** (`ChangeThisPassword!123`) — must be forced-change on install; ensure not shipped as a real default.

---

## 9. Proposed development roadmap (for approval)

> No architectural changes made yet. Awaiting approval before Phase 2+.

- **Phase 1 — Audit (this document).** ✅ Complete, read-only.
- **Phase 2 — Specification & design (no code):** PRD, workflow diagrams, module architecture, **relational DB schema** (new clinical tables), API/AJAX contract, UI design system, **Plugin & Integration Registry** (formalize Section 4), Permissions Matrix. *Deliverable: docs for sign-off.*
- **Phase 3 — Foundation:** RBAC (roles/permissions), branch scoping, settings, navigation, DB migration layer, audit-log + soft-delete primitives. Built **on top of** existing auth (no rewrite).
- **Phase 4 — Core clinical workflow:** Patients (extended), Appointments (real scheduler), Consultations/Assessments, Treatment Plans, Treatment Sessions — with configurable, transaction-safe session-completion hooks.
- **Phase 5 — Financial workflow:** Packages (+deduction tied to completed sessions), Billing/Invoices/Payments/Receipts (reuse dompdf), Expenses, Wallet.
- **Phase 6 — Operations:** Staff/attendance/leave, Reports (+CSV/Excel/PDF export), Communication + automations (reuse queue pattern), Multi-branch consolidated reporting.
- **Phase 7 — Testing & optimization:** test cases, security review, performance, changelog, known-issues, future improvements.

**Documentation to maintain throughout (per brief §10):** PRD, System Architecture, DB Schema, Workflow Docs, API Docs, UI Component Docs, Plugin Registry, Integration Registry, Permissions Matrix, Roadmap, Changelog, Test Cases, Known Bugs, Future Improvements.

---

## 10. Decisions I need from you before Phase 2

1. **Deployment target** — keep it as a WordPress plugin (recommended, matches existing), or standalone app?
2. **Data model** — confirm: keep Google Sheets for *leads* only, and build the *clinical PMS* on new relational DB tables (recommended)?
3. **Scope sequencing** — proceed with the 7-phase plan above, or reprioritize modules?
4. **Build approach** — extend the existing plugin in place (preserving all current integrations), vs. a new plugin that reuses its auth/integrations? (Brief mandates preserve-and-extend, so I recommend in-place extension.)