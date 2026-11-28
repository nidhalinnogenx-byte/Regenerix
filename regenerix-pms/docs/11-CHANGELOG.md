# 11 — Changelog

## [Unreleased] — Phase 2 Design
- Created design docs 01–14 (PRD, Architecture, DB Schema, Workflows, API, UI Design System, Plugin Registry, Integration Registry, Permissions Matrix, Roadmap, Changelog, Test Cases, Known Bugs, Future Improvements).
- Documented existing system baseline (Phase 1 audit).
- Confirmed project decisions: WP plugin, Sheets for leads only, 7-phase plan, extend in place.

## [2.3.2] — 2026-??-?? (Existing Regenerix Lead Admin)
- Bugfix 2.2.0: dashboard blank-row filter, white text fix, Apps Script 302 handling, notes save/display, priority normalize, careers stats, opened positions stats + refresh, new editable columns option for opened positions.
- Refactor: `update_lead()` added; stray `ajax_update_lead` removed; PII logging removed; cache keys fixed; `wp_unslash` + sanitize on updates; editable columns per tab.
- Preserved: AJAX action names, option names, response shapes, HMAC strings, canonical JSON, payload contract, read-only whitelist, 60s cache, both auth modes.
- Apps Script re-deploy required for 302/notes/priority/opened-positions fixes.

## [2.2.0] — Earlier
- Initial production release of lead management + Meta leads + consent + partial patients.

---

**Conventions (going forward):**
- SemVer for the plugin version (`RLA_VERSION` constant).
- Entries: `## [x.y.z] — YYYY-MM-DD` with sections: Added, Changed, Fixed, Security, Removed.
- Every commit that touches architecture, DB, API, permissions, or integrations gets a line.
- Changelog updated **before** PR merge.
- Plugin Registry (`rla_pms_plugin_registry`) mirrors module-level changes.