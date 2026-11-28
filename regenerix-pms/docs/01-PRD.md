# 01 — Product Requirements Document (PRD)

## 1. Product
Regenerix PMS — a production-ready Physiotherapy Clinic Management System (CRM/PMS) for single- and multi-branch physiotherapy / rehabilitation practices. Delivered as a WordPress plugin that extends the existing **Regenerix Lead Admin** plugin. Functionally inspired by PhysioCare PMS; independent codebase, schema, and design. No proprietary third-party code is copied.

## 2. Goals
- One connected platform for the full patient lifecycle: registration → booking → check-in → consultation → assessment → treatment plan → session → billing/package → receipt → follow-up.
- Real, persisted, validated functionality — no mock screens.
- Preserve all existing functionality and integrations (leads, Meta, consent, Google Sheets).
- Multi-branch with branch-level data permissions and consolidated reporting.
- Security and auditability appropriate for healthcare data.

## 3. Out of scope (this phase)
- Standalone (non-WordPress) app — deferred until the plugin is complete.
- Real patient data — synthetic data only during development.

## 4. Personas / roles
Administrator, Branch Manager, Therapist, Front Desk / Reception, Accountant, (read-only) Auditor. See Permissions Matrix (doc 09).

## 5. Functional modules (15)

**M1 Dashboard** — KPI widgets: total/new patients, today's/completed/cancelled/no-show/pending appointments, revenue, collections, outstanding, active treatment plans, package balances, therapist performance, branch performance, follow-ups, upcoming. Filters: date, branch, therapist. Custom widgets + quick actions.

**M2 Patient Management** — registration (all demographic + clinical fields), profile, timeline, documents, appointment/treatment/billing/package/communication history, advanced search & filters, status.

**M3 Appointment Management** — day/week/month calendar, therapist & branch & room scheduling, booking/reschedule/cancel, check-in → waiting → started → completed / no-show, configurable statuses, reminders, duration, type, notes, recurring, conflict prevention, availability.

**M4 Consultation & Assessment** — initial consult, complaint, HPI, medical history, pain (location/score), functional limits, ROM, strength, exam, diagnosis, goals, recommendations, therapist notes, follow-up eval, configurable templates.

**M5 Treatment Plan** — plan creation, diagnosis-based, goals, recommended sessions/duration, modalities, exercises, therapist, frequency, progress, review/modify, history.

**M6 Treatment Session** — links patient+appointment+plan; session record, date, therapist, session #, treatment performed, exercises, modalities, notes, patient response, pain before/after, progress, recommendations, next appointment, completion. Configurable completion workflow (package deduction, billing, progress update, follow-up) — **transaction-safe & auditable**.

**M7 Packages** — create (name, desc, session count, price, discount, validity/expiry), purchase/assign, balance/used/remaining, renew/extend/cancel, refund rules, history. Deductions tied to **actual completed sessions**, never duplicated.

**M8 Billing & Invoicing** — invoices (number, patient/service/consult/treatment/package), discounts, tax config, payments (full/partial), outstanding, history, refunds, credit notes, receipts, PDF invoices/receipts. Configurable payment methods (Cash/Card/UPI/Bank/Online/Other).

**M9 Wallet / Advance** — advance payment, balance, transactions, usage, refunds, auditable history.

**M10 Expenses** — entry, category, amount, date, branch, method, vendor, notes, receipt attach, approval (optional), reports.

**M11 Staff** — profiles (therapist/admin), roles, permissions, branch assignment, working hours, availability, attendance, leave, performance.

**M12 Communication** — integration architecture for WhatsApp/SMS/Email/Push; automations (reminders, confirmations, cancellations, follow-ups, package expiry, payment reminders, reactivation, feedback); communication logs. No hard-coded credentials; reuse existing integrations where possible.

**M13 Reports** — registration, appointment, attendance, no-show, therapist, treatment, revenue, collection, outstanding, package, expense, branch, referral, retention. Filters + export CSV/Excel/PDF.

**M14 Multi-branch** — branch details/address/contact/staff/services/appointments/patients/billing/reports/settings; consolidated cross-branch reports for authorized admins; branch-level data permissions.

**M15 Admin & Settings** — clinic profile, branches, users, roles, permissions, services, treatments, appointment types, assessment/treatment templates, packages, payment methods, invoice settings, notification settings, communication integrations, workflow settings, reports, plugins, system config.

## 6. Non-functional requirements
- **Security:** secure auth (extend existing), RBAC + branch scoping, permission-based module access, secure password handling, session mgmt, audit logs, secure uploads, validation, OWASP protections, backup/recovery, encryption, privacy controls.
- **Data integrity:** relational model, FKs, constraints, indexes, soft deletion, audit logging, transactions; no duplicate data.
- **UX:** premium responsive healthcare UI, sidebar nav, global search, notifications, clean tables w/ filters+pagination, modals, detail panels, patient tabs, calendar, charts, status indicators, quick actions, keyboard-friendly, reusable components.
- **Compatibility:** do not break existing AJAX actions/options/HMAC/response shapes.
- **Quality:** every module tested; synthetic data only.

## 7. Acceptance (phase-level)
Each module ships only when: CRUD + validation + persistence verified, permissions enforced, audit logged where required, tests pass, docs + changelog updated, existing functionality regression-tested.