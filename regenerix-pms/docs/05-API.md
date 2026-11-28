# 05 — API Documentation (AJAX contract)

## Conventions
- Transport: WordPress AJAX (`wp_ajax_*` + `wp_ajax_nopriv_*`, security via verify — same pattern as existing code).
- Action name: `rla_pms_<domain>_<verb>` (e.g. `rla_pms_patient_create`).
- Every request includes `rla_nonce`; auth + permission + branch scope checked before dispatch.
- Request: POST, `application/x-www-form-urlencoded`, all values `wp_unslash`+`sanitize`.
- Response (canonical JSON):
```json
{ "ok": true,  "data": { ... } }
{ "ok": false, "error": { "code": "validation|auth|forbidden|notfound|conflict|server", "message": "...", "fields": { "field":"reason" } } }
```
- Pagination envelope for lists: `data:{ items:[], total, page, per_page }`.
- Money as string decimals; dates ISO-8601 (UTC).

## Endpoint groups (representative; finalized per module in build phase)

**Auth/session** (extends existing RLA_Auth): `rla_pms_session_get`, `rla_pms_user_update_password`.

**Patients:** `rla_pms_patient_list` (filters: search, branch, status, therapist; paginated), `rla_pms_patient_get`, `rla_pms_patient_create`, `rla_pms_patient_update` (validated), `rla_pms_patient_softdelete`, `rla_pms_patient_timeline`, `rla_pms_patient_document_upload`, `rla_pms_patient_document_get`.

**Appointments:** `rla_pms_appt_list` (date range, branch, therapist, status), `rla_pms_appt_create` (conflict-checked → 409 conflict), `rla_pms_appt_reschedule`, `rla_pms_appt_cancel`, `rla_pms_appt_set_status` (check-in/waiting/started/completed/no-show), `rla_pms_appt_recurring_create`, `rla_pms_availability_get`.

**Consultations/Assessment:** `rla_pms_consult_create`, `rla_pms_consult_update`, `rla_pms_template_list`, `rla_pms_template_save`.

**Treatment plans:** `rla_pms_plan_list`, `rla_pms_plan_create`, `rla_pms_plan_update`, `rla_pms_plan_review`.

**Sessions:** `rla_pms_session_create`, `rla_pms_session_complete` (runs the transaction-safe completion workflow; idempotent by session id), `rla_pms_session_list`.

**Packages:** `rla_pms_package_list`, `rla_pms_package_create`, `rla_pms_package_purchase`, `rla_pms_package_renew`, `rla_pms_package_extend`, `rla_pms_package_cancel`, `rla_pms_package_balance`.

**Billing:** `rla_pms_invoice_create`, `rla_pms_invoice_get`, `rla_pms_invoice_void`, `rla_pms_payment_record`, `rla_pms_refund_create`, `rla_pms_credit_note_create`, `rla_pms_receipt_pdf` (returns PDF), `rla_pms_invoice_pdf`.

**Wallet:** `rla_pms_wallet_get`, `rla_pms_wallet_credit`, `rla_pms_wallet_debit`, `rla_pms_wallet_txns`.

**Expenses:** `rla_pms_expense_create`, `rla_pms_expense_list`, `rla_pms_expense_approve`.

**Staff:** `rla_pms_staff_save`, `rla_pms_attendance_check`, `rla_pms_leave_request`, `rla_pms_leave_approve`.

**Communication:** `rla_pms_comm_test`, `rla_pms_comm_log_list`, `rla_pms_automation_save`.

**Reports:** `rla_pms_report_run` (type + filters), `rla_pms_report_export` (format=csv|xlsx|pdf).

**Admin:** `rla_pms_branch_save`, `rla_pms_role_permission_save`, `rla_pms_setting_save`, `rla_pms_plugin_registry_get`.

## Backward compatibility
Existing `rla_*` (non-`pms`) actions are untouched. New actions are additive. No existing option/HMAC/response shape changes.

## Security
Nonce + session + `RLA_PMS_Permissions::can()` on every action; prepared statements in repos; output escaped; uploads validated; PHI scoped to authorized branch/role; errors generic to client, detailed only in server audit log.