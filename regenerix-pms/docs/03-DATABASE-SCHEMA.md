# 03 — Database Schema

All PMS tables prefixed `rla_pms_`, created/updated via one idempotent `dbDelta` migration runner (`RLA_PMS_Schema::install()`), fired on `init` version check. Charset via `get_charset_collate()`. All tables use InnoDB. Convention: `id BIGINT UNSIGNED AUTO_INCREMENT PK`, `created_at`, `updated_at`, `deleted_at NULL` (soft delete) unless noted. All FKs indexed.

Existing tables (`rla_patients`, `rla_consent`, `rla_meta_lead_local`, `rla_meta_lead_queue`) are preserved. `rla_pms_patients` references `rla_patients.patient_id` as the identity link (1:1) — it does not duplicate demographic identity already held there; clinical/operational fields live in the PMS tables.

## Core / identity & access
- **rla_pms_branches** — id, name, code(unique), address, phone, email, is_active, settings_json.
- **rla_pms_users** — id, user_login(unique), display_name, email, password_hash, role_id FK, is_active, last_login_at. (App-level users; may map to WP user id.)
- **rla_pms_roles** — id, name(unique), description.
- **rla_pms_permissions** — id, name(unique), module, description.
- **rla_pms_role_permissions** — role_id FK, permission_id FK (unique pair).
- **rla_pms_user_branches** — user_id FK, branch_id FK, scope(own/all) (unique triple) — branch-level data access.
- **rla_pms_settings** — id, scope(clinic/branch/global), scope_ref, setting_key, setting_value, UNIQUE(scope,scope_ref,setting_key).

## Patients (clinical/operational extension)
- **rla_pms_patients** — id, patient_id (FK→rla_patients.patient_id, unique), branch_id FK, assigned_therapist_id FK→users, category, referral_source, registration_date, status, notes, lead_ref(nullable). (Demographics remain in rla_patients; DOB/gender/etc. read from there.)
- **rla_pms_patient_documents** — id, patient_id FK, doc_type, file_path, file_name, mime, size, uploaded_by FK, uploaded_at.
- **rla_pms_medical_history** — id, patient_id FK, condition, notes, recorded_by FK, recorded_at.
- **rla_pms_allergies** — id, patient_id FK, allergen, reaction, severity.
- **rla_pms_patient_timeline** — id, patient_id FK, event_type, event_ref, summary, occurred_at (denormalized feed; rebuildable).

## Scheduling
- **rla_pms_services** — id, branch_id FK(nullable=global), name, duration_min, price, is_active.
- **rla_pms_treatment_types** — id, name, description, is_active (modalities catalogue).
- **rla_pms_appointment_types** — id, name, duration_default, is_active.
- **rla_pms_rooms** — id, branch_id FK, name, is_active.
- **rla_pms_therapist_availability** — id, user_id FK, branch_id FK, weekday, start_time, end_time.
- **rla_pms_appointments** — id, patient_id FK, branch_id FK, therapist_id FK→users, room_id FK(nullable), service_id FK(nullable), appointment_type_id FK, status_id FK, start_at, end_at, duration_min, is_recurring, recurrence_rule, parent_appointment_id FK(nullable), notes, checked_in_at, started_at, completed_at, created_by FK.
- **rla_pms_appointment_statuses** — id, name, slug(unique), color, is_final, sort_order (configurable).
- Conflict prevention: service + repo check overlapping (therapist,branch,room,start_at,end_at) where deleted_at IS NULL before insert.

## Clinical
- **rla_pms_assessment_templates** — id, name, json_schema (fields), is_active.
- **rla_pms_consultations** — id, patient_id FK, appointment_id FK(nullable), therapist_id FK, complaint, hpi, medical_history_txt, pain_location, pain_score, functional_limitations, examination, assessment, diagnosis, goals, recommendations, notes, follow_up_at, template_id FK(nullable).
- **rla_pms_consultation_answers** — id, consultation_id FK, field_key, field_value (for template-driven fields).
- **rla_pms_diagnoses** — id, patient_id FK, code, description, diagnosed_by FK, diagnosed_at.
- **rla_pms_treatment_plans** — id, patient_id FK, branch_id FK, diagnosis_id FK(nullable), therapist_id FK, goals, recommended_sessions, duration_weeks, frequency, modalities_json, exercises_json, status, started_at, review_at, created_by FK.
- **rla_pms_treatment_plan_items** — id, plan_id FK, item_type(exercise/modality), name, detail, sort_order.
- **rla_pms_treatment_sessions** — id, patient_id FK, appointment_id FK, plan_id FK, therapist_id FK, branch_id FK, session_number, performed, exercises_json, modalities_json, notes, patient_response, pain_before, pain_after, progress, recommendations, next_appointment_id FK(nullable), status(completed), completed_at, created_by FK. UNIQUE(plan_id, session_number) to prevent dup numbering.

## Packages
- **rla_pms_packages** — id, branch_id FK(nullable), name, description, session_count, price, discount, validity_days, is_active.
- **rla_pms_package_purchases** — id, patient_id FK, package_id FK, branch_id FK, invoice_id FK(nullable), total_sessions, used_sessions, remaining_sessions, purchased_at, expires_at, status(active/expired/cancelled), refunded_sessions.
- **rla_pms_package_transactions** — id, purchase_id FK, session_id FK(nullable, the completed session that caused deduction), txn_type(purchase/deduct/renew/extend/refund/cancel), sessions_delta, balance_after, notes, created_by FK, created_at. UNIQUE(session_id) WHERE txn_type='deduct' → guarantees no double deduction.

## Financial
- **rla_pms_invoices** — id, invoice_number(unique), patient_id FK, branch_id FK, status(draft/issued/paid/partial/void), subtotal, discount, tax_rate, tax_amount, total, paid_amount, balance, issued_at, due_at, created_by FK.
- **rla_pms_invoice_items** — id, invoice_id FK, item_type(service/consult/treatment/package/other), ref_id, description, qty, unit_price, line_total.
- **rla_pms_payment_methods** — id, name, is_active, sort_order (Cash/Card/UPI/Bank/Online/Other configurable).
- **rla_pms_payments** — id, invoice_id FK, patient_id FK, branch_id FK, method_id FK, amount, reference, paid_at, received_by FK.
- **rla_pms_refunds** — id, payment_id FK(nullable), invoice_id FK, patient_id FK, amount, reason, method_id FK, processed_by FK, processed_at.
- **rla_pms_credit_notes** — id, invoice_id FK, patient_id FK, amount, reason, created_by FK, created_at.
- **rla_pms_wallet_accounts** — id, patient_id FK(unique), balance.
- **rla_pms_wallet_transactions** — id, patient_id FK, txn_type(credit/debit/refund), amount, balance_after, ref_type, ref_id, notes, created_by FK, created_at (auditable).

## Expenses
- **rla_pms_expense_categories** — id, name, is_active.
- **rla_pms_expenses** — id, branch_id FK, category_id FK, amount, expense_date, method_id FK, vendor, notes, receipt_path, approval_status, approved_by FK, created_by FK.

## Staff / HR
- **rla_pms_staff_profiles** — id, user_id FK, staff_type(therapist/admin), branch_id FK, working_hours_json, is_active.
- **rla_pms_attendance** — id, user_id FK, branch_id FK, date, check_in, check_out, status.
- **rla_pms_leave** — id, user_id FK, type, start_date, end_date, status, reason, approved_by FK.

## Communication
- **rla_pms_comm_channels** — id, type(whatsapp/sms/email/push), name, config_ref (no secrets in DB; secrets via settings/wp-config), is_active.
- **rla_pms_comm_templates** — id, channel_id FK, name, subject, body, variables_json.
- **rla_pms_comm_automations** — id, trigger_event, channel_id FK, template_id FK, delay, is_active, conditions_json.
- **rla_pms_comm_logs** — id, patient_id FK, channel_id FK, template_id FK, automation_id FK(nullable), recipient, status(queued/sent/failed), provider_ref, payload_hash, sent_at, error.

## System
- **rla_pms_audit_logs** — id, user_id FK(nullable), action, entity_type, entity_id, branch_id FK(nullable), changes_json, ip, created_at. Append-only.
- **rla_pms_plugin_registry** — id, name, version, purpose, type, enabled, config_status, dependencies_json, integration_method, api_status, permissions_json, related_modules_json, current_functionality, modified_at.
- **rla_pms_workflow_settings** — id, trigger_event, actions_json (ordered reactions), is_active.
- **rla_pms_reports** — id, name, type, definition_json (filters/columns) for saved custom reports.

## Index & integrity rules
- FK on every relationship column; composite indexes on hot query paths: appointments(branch_id,start_at), appointments(therapist_id,start_at), sessions(patient_id), package_transactions(purchase_id), invoices(patient_id,status), audit_logs(entity_type,entity_id).
- Soft delete via deleted_at; unique constraints include only active rows where duplication must be prevented at DB level is not directly expressible in MySQL — enforced in service + the UNIQUE(session_id) deduction guard.
- Money stored as DECIMAL(12,2). Dates DATETIME (UTC), with branch timezone in settings.
- Validation at service layer (required, type, range, enum) + DB NOT NULL/constraints as backstop.