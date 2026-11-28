# 04 — Workflow Documentation

## 1. Primary patient lifecycle
```
Patient Registration → Patient Profile → Appointment Booking → Check-in →
Consultation → Assessment → Treatment Plan → Treatment Session →
Session Completion → (Package Deduction | Billing) → Payment → Receipt →
Follow-up → Next Appointment
```
Each step emits events that update connected modules (timeline, dashboard counts, notifications). Workflows are **configurable** — not every clinic follows the same path (see `rla_pms_workflow_settings`).

## 2. Session completion (transaction-safe, auditable) — critical path
Trigger: therapist marks a treatment session `completed`.

All of the following run inside a **single DB transaction**; any failure rolls back the whole thing and writes a failed audit entry:

1. Insert/update `rla_pms_treatment_sessions` (status=completed, completed_at, pain_after, progress).
2. **Package deduction (if patient has an active package & workflow says deduct):**
   - Lock the purchase row (`SELECT ... FOR UPDATE`).
   - Insert `rla_pms_package_transactions` (txn_type='deduct', session_id=THIS session). The `UNIQUE(session_id)` constraint guarantees a session can never be deducted twice, even under retries/concurrency.
   - Decrement `remaining_sessions`, increment `used_sessions`. If it hits 0 → status stays active until expiry; if expired → mark expired.
3. **Billing (if workflow says bill and no package covered it):** create invoice + invoice_items (status=issued, balance=total).
4. **Progress update:** roll up plan progress (sessions done vs recommended); if complete → plan.status update + optional review task.
5. **Follow-up / next appointment:** if `next_appointment_id` set or workflow schedules one, create appointment (status pending) — conflict-checked.
6. **Notifications:** enqueue communication jobs (package low/expired, follow-up) — out of the DB transaction, via the queue (retryable), so notification failure never rolls back clinical data.
7. **Audit:** write `rla_pms_audit_logs` entry with full change set.

Idempotency: completion is keyed by session id; re-submitting returns the existing result rather than re-deducting/re-billing.

## 3. Appointment status flow
`booked → checked_in → waiting → in_progress → completed` with branches to `cancelled` / `no_show`. Statuses configurable (`rla_pms_appointment_statuses`); `is_final` marks terminal states. Check-in/started/completed timestamps recorded.

## 4. Package lifecycle
`purchase → active → (renew|extend) → expired|cancelled`. Refund uses `refunded_sessions` + a refund transaction; deductions already tied to completed sessions are never reversed implicitly.

## 5. Billing flow
`draft → issued → (partial|paid) → void`. Payments reduce balance; refunds/credit notes adjust. Receipts (PDF) generated on payment via dompdf wrapper.

## 6. Lead → patient conversion (optional)
A lead (Sheets/Meta) can be converted to a PMS patient: create/link `rla_pms_patients` with `lead_ref`, copy allowed fields. Read-only lead fields remain read-only in the lead system.

## 7. Configurability
`rla_pms_workflow_settings` maps trigger_event → ordered actions_json. The `RLA_PMS_Workflow` engine interprets this; adding a clinic-specific step = adding a reaction, not changing code paths.