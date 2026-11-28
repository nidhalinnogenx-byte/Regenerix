# 09 — Permissions Matrix

## Roles (rla_pms_roles)
| Role | Description | Typical User |
|------|-------------|--------------|
| Super Admin | Full system + all branches | Clinic owner, IT |
| Branch Admin | Full within assigned branch(es) | Branch manager |
| Therapist | Own patients, sessions, schedule | Physiotherapist |
| Receptionist | Booking, check-in, billing, comms | Front desk |
| Accountant | Billing, payments, expenses, reports | Finance |
| Auditor | Read-only all branches | Compliance |

## Permissions (rla_pms_permissions) — module × action
Format: `module.action` (e.g. `patient.create`). Branch scope enforced per `rla_pms_user_branches`.

| Module | Action | Super Admin | Branch Admin | Therapist | Receptionist | Accountant | Auditor |
|--------|--------|:-----------:|:------------:|:---------:|:------------:|:----------:|:-------:|
| **Dashboard** | view | ✅ | ✅ (branch) | ✅ (own) | ✅ (branch) | ✅ (branch) | ✅ |
| **Patients** | list | ✅ | ✅ (branch) | ✅ (own) | ✅ (branch) | ✅ (branch) | ✅ |
| | create | ✅ | ✅ | ❌ | ✅ | ❌ | ❌ |
| | read | ✅ | ✅ (branch) | ✅ (own) | ✅ (branch) | ✅ (branch) | ✅ |
| | update | ✅ | ✅ (branch) | ✅ (own clinical) | ✅ (branch demo) | ❌ | ❌ |
| | delete (soft) | ✅ | ✅ | ❌ | ❌ | ❌ | ❌ |
| | documents | ✅ | ✅ | ✅ (own) | ✅ | ✅ | ✅ |
| | timeline | ✅ | ✅ | ✅ (own) | ✅ | ✅ | ✅ |
| **Appointments** | list | ✅ | ✅ (branch) | ✅ (own) | ✅ (branch) | ✅ (branch) | ✅ |
| | create | ✅ | ✅ | ❌ | ✅ | ❌ | ❌ |
| | reschedule | ✅ | ✅ | ✅ (own) | ✅ | ❌ | ❌ |
| | cancel | ✅ | ✅ | ✅ (own) | ✅ | ❌ | ❌ |
| | set_status | ✅ | ✅ | ✅ (own) | ✅ (check-in) | ❌ | ❌ |
| | recurring | ✅ | ✅ | ❌ | ✅ | ❌ | ❌ |
| | calendar | ✅ | ✅ | ✅ (own) | ✅ | ✅ | ✅ |
| **Consultation** | create | ✅ | ✅ | ✅ (own) | ❌ | ❌ | ❌ |
| | update | ✅ | ✅ | ✅ (own) | ❌ | ❌ | ❌ |
| | read | ✅ | ✅ (branch) | ✅ (own) | ✅ (branch) | ✅ | ✅ |
| | templates | ✅ | ✅ | ✅ (use) | ❌ | ❌ | ✅ |
| **Treatment Plan** | create | ✅ | ✅ | ✅ (own) | ❌ | ❌ | ❌ |
| | update | ✅ | ✅ | ✅ (own) | ❌ | ❌ | ❌ |
| | review | ✅ | ✅ | ✅ (own) | ❌ | ❌ | ✅ |
| | read | ✅ | ✅ (branch) | ✅ (own) | ✅ (branch) | ✅ | ✅ |
| **Sessions** | create | ✅ | ✅ | ✅ (own) | ❌ | ❌ | ❌ |
| | complete | ✅ | ✅ | ✅ (own) | ❌ | ❌ | ❌ |
| | read | ✅ | ✅ (branch) | ✅ (own) | ✅ (branch) | ✅ | ✅ |
| **Packages** | list | ✅ | ✅ (branch) | ✅ (branch) | ✅ (branch) | ✅ (branch) | ✅ |
| | create | ✅ | ✅ | ❌ | ✅ | ❌ | ❌ |
| | purchase/assign | ✅ | ✅ | ❌ | ✅ | ✅ | ❌ |
| | renew/extend | ✅ | ✅ | ❌ | ✅ | ✅ | ❌ |
| | cancel/refund | ✅ | ✅ | ❌ | ❌ | ✅ | ❌ |
| **Billing** | invoice create | ✅ | ✅ | ❌ | ✅ | ✅ | ❌ |
| | invoice void | ✅ | ✅ | ❌ | ❌ | ✅ | ❌ |
| | payment record | ✅ | ✅ | ❌ | ✅ | ✅ | ❌ |
| | refund/credit | ✅ | ✅ | ❌ | ❌ | ✅ | ❌ |
| | receipt/pdf | ✅ | ✅ (branch) | ✅ (own) | ✅ (branch) | ✅ | ✅ |
| **Wallet** | credit/debit | ✅ | ✅ | ❌ | ✅ | ✅ | ❌ |
| | view | ✅ | ✅ (branch) | ✅ (own) | ✅ (branch) | ✅ | ✅ |
| **Expenses** | create | ✅ | ✅ | ❌ | ❌ | ✅ | ❌ |
| | approve | ✅ | ✅ | ❌ | ❌ | ✅ | ❌ |
| | read | ✅ | ✅ (branch) | ❌ | ❌ | ✅ | ✅ |
| **Staff** | profiles | ✅ | ✅ (branch) | ❌ | ❌ | ❌ | ✅ |
| | attendance | ✅ | ✅ (branch) | ✅ (own) | ✅ (branch) | ❌ | ✅ |
| | leave | ✅ | ✅ | ✅ (own) | ✅ (own) | ❌ | ✅ |
| **Communication** | send | ✅ | ✅ | ✅ (own) | ✅ | ✅ | ❌ |
| | templates | ✅ | ✅ | ❌ | ❌ | ❌ | ✅ |
| | automations | ✅ | ✅ | ❌ | ❌ | ❌ | ✅ |
| | logs | ✅ | ✅ (branch) | ✅ (own) | ✅ (branch) | ✅ | ✅ |
| **Reports** | run | ✅ | ✅ (branch) | ✅ (own) | ✅ (branch) | ✅ (branch) | ✅ |
| | export | ✅ | ✅ (branch) | ✅ (own) | ✅ (branch) | ✅ | ✅ |
| **Multi-Branch** | branch settings | ✅ | ❌ | ❌ | ❌ | ❌ | ✅ |
| | cross-branch reports | ✅ | ❌ | ❌ | ❌ | ❌ | ✅ |
| **Admin/Settings** | roles/perms | ✅ | ❌ | ❌ | ❌ | ❌ | ❌ |
| | services/types | ✅ | ✅ | ❌ | ❌ | ❌ | ✅ |
| | packages | ✅ | ✅ | ❌ | ❌ | ❌ | ✅ |
| | payment methods | ✅ | ✅ | ❌ | ❌ | ✅ | ✅ |
| | notification/comm | ✅ | ✅ | ❌ | ❌ | ❌ | ✅ |
| | workflow | ✅ | ✅ | ❌ | ❌ | ❌ | ✅ |
| | plugin registry | ✅ | ❌ | ❌ | ❌ | ❌ | ✅ |

## Branch scoping rules
- A user sees **only** data where `branch_id IN (assigned_branches)`, except Super Admin (all) and Auditor (all, read-only).
- Therapist "own" = `therapist_id = user_id` OR `patient.assigned_therapist = user_id`.
- Receptionist branch = their assigned branch(es).
- Cross-branch consolidated reports: Super Admin + Auditor only.

## Enforcement
`RLA_PMS_Permissions::can($user_id, 'module.action', $branch_id = null)` called at start of every service method and AJAX handler. Branch auto-resolved from context if not passed.