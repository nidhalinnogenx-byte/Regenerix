# 02 — System Architecture

## 1. Shape
A single WordPress plugin, **Regenerix PMS**, that extends the existing `regenerix-lead-admin` plugin in place. We add new classes, templates, DB tables, and routes alongside the existing ones without altering existing contracts. New code lives under new, clearly-namespaced files (prefix `RLA_PMS_` / tables `rla_pms_*`) to avoid collisions with the legacy `RLA_` lead code.

## 2. Layered design
```
Routing layer      RLA_PMS_Routes        /admin/<page> rewrite rules → templates
Controller layer   RLA_PMS_Ajax_Handler  wp_ajax_* endpoints (single dispatcher, per-action methods)
Service layer      RLA_PMS_*_Service      business logic (Patients, Appointments, Plans, Sessions,
                                          Billing, Packages, Reports, ...) — transaction boundaries here
Repository layer   RLA_PMS_*_Repo         $wpdb data access, prepared statements, schema-aware
Domain/Support     RLA_PMS_Validator, RLA_PMS_Audit, RLA_PMS_Permissions,
                   RLA_PMS_Workflow, RLA_PMS_Money, RLA_PMS_Pdf (wraps dompdf)
Presentation       templates/pms/*.php     server-rendered screens
Assets             assets/pms/*.css|js      design-system styles + AJAX scripts
```

Rules:
- Controllers never touch `$wpdb` directly; they call services.
- Services own DB transactions (`$wpdb->query('START TRANSACTION')` / COMMIT / ROLLBACK) and write audit entries.
- Repos use `wpdb->prepare` for all user input; table names via a central helper.
- All new tables are prefixed `rla_pms_` and created/updated through one idempotent migration runner using `dbDelta`.

## 3. Request lifecycle (AJAX)
1. JS POSTs `action=rla_pms_<domain>_<verb>` + `rla_nonce` + args.
2. `RLA_PMS_Ajax_Handler` verifies nonce + session (reuses `RLA_Auth`) and permissions (`RLA_PMS_Permissions::can($user,$perm,$branch)`).
3. Validates input (`RLA_PMS_Validator`).
4. Calls service method; service runs in a transaction and writes audit logs.
5. Returns canonical JSON `{ ok:bool, data:..., error:{code,message} }`.

## 4. Compatibility guarantees (do not break)
- Existing `rla_*` AJAX actions, option names, HMAC strings, response shapes remain untouched.
- Existing routes (`/admin/`, `/admin/appointments`, `/admin/patients`, etc.) unchanged; new routes are additive (`/admin/pms/...` or new `rla_page` values).
- Existing tables (`rla_patients`, `rla_consent`, `rla_meta_*`) are **extended, not replaced**. The PMS patient record links to `rla_patients.patient_id` rather than duplicating identity.

## 5. Data storage split
- **Leads** (website + Meta) → Google Sheets via existing bridge (unchanged).
- **Clinical/financial PMS** → new relational tables `rla_pms_*` in MySQL.
- A thin sync/relationship links a converted lead to a PMS patient (optional, via `lead_ref`).

## 6. Security architecture
- Auth: extend `RLA_Auth` (bcrypt, lockout, HMAC cookie) with user id + role + branch claims in the session.
- RBAC + branch scoping enforced in `RLA_PMS_Permissions` on every request.
- Audit: `rla_pms_audit_logs` append-only (created by services).
- Uploads: validate type/size, store outside webroot or with randomized names, serve through permission-checked endpoint.
- Secrets: wp-config constants only. PHI never logged; never sent to client beyond authorized scope.
- Soft delete: `deleted_at` columns; queries exclude by default.

## 7. Extensibility
- Workflow engine: `rla_pms_workflow_settings` + `RLA_PMS_Workflow` fires configurable post-session actions via pluggable "reactions" (deduct package, invoice, schedule follow-up).
- Communication: channel adapters (WhatsApp/SMS/Email/Push) behind an interface; credentials from settings, not code.
- Templates: assessment/treatment templates stored as data, rendered by form builders.

## 8. Testing
- Unit tests for services (PHPUnit) using synthetic fixtures; integration tests for AJAX contracts; manual regression checklist for legacy features each phase (doc 12).