# 13 — Known Bugs & Open Defects

## From existing Regenerix Lead Admin (pre-PMS)
| ID | Area | Description | Severity | Status |
|----|------|-------------|----------|--------|
| LB-01 | Dashboard | Dashboard reset baseline filter disabled via constant `APPLY_RESET_BASELINE=false` (intentional, per refactor log) | Low | Known, documented |
| LB-02 | Sheets | Transient cache key for "Career_Form (Database)" was `rla_leads_careers` but actual key is `rla_leads_career_formdatabase` — fixed in refactor, but may reappear if cache keys drift | Medium | Fixed in code, monitor |
| LB-03 | Apps Script | Google Apps Script answers POST with 302 redirect; bridge manually follows with GET — fragile if Apps Script changes | Medium | Workaround in place |
| LB-04 | Meta | Webhook must be re-subscribed after Apps Script re-deploy (new version) | Low | Documented process |

## PMS (development) — tracked as we build
*None yet — Phase 2 design only. This section will populate during Phases 3–7.*

## Template for new entries
| ID | Area | Description | Severity | Repro Steps | Workaround | Target Fix |
|----|------|-------------|----------|-------------|------------|------------|
| PMS-XXX | Module | ... | High/Med/Low | ... | ... | Phase X |