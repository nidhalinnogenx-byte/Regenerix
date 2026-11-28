# Regenerix PMS — Master Documentation Index

Status: **Phase 2 (Design) — pending sign-off.** No application code written yet.

This folder is the single source of truth for the build. Each document is updated whenever architecture or implementation changes.

| # | Document | File | Purpose |
|---|----------|------|---------|
| 1 | Product Requirements | `01-PRD.md` | Scope, modules, functional requirements |
| 2 | System Architecture | `02-ARCHITECTURE.md` | Layered design, request lifecycle, conventions |
| 3 | Database Schema | `03-DATABASE-SCHEMA.md` | All tables, keys, relationships, indexes |
| 4 | Workflow Documentation | `04-WORKFLOWS.md` | Patient lifecycle + transaction-safe session completion |
| 5 | API Documentation | `05-API.md` | AJAX endpoints, contracts, auth |
| 6 | UI Component / Design System | `06-UI-DESIGN-SYSTEM.md` | Visual language, components |
| 7 | Plugin Registry | `07-PLUGIN-REGISTRY.md` | Every plugin/module + status + history |
| 8 | Integration Registry | `08-INTEGRATION-REGISTRY.md` | External services, config, secrets |
| 9 | Permissions Matrix | `09-PERMISSIONS-MATRIX.md` | Roles × modules × branch scoping |
| 10 | Development Roadmap | `10-ROADMAP.md` | Phases, status, exit criteria |
| 11 | Changelog | `11-CHANGELOG.md` | Chronological changes |
| 12 | Test Cases | `12-TEST-CASES.md` | Test plan + cases |
| 13 | Known Bugs | `13-KNOWN-BUGS.md` | Open defects |
| 14 | Future Improvements | `14-FUTURE.md` | Backlog incl. standalone app |

Plus: `00-PHASE-1-AUDIT.md` (the completed read-only audit).

## Confirmed project decisions (2026-11-28)
1. Deploy as a **WordPress plugin** extending the existing Regenerix Lead Admin plugin in place. Standalone app deferred to post-completion.
2. **Google Sheets = leads only.** Clinical/financial PMS uses **new relational DB tables**.
3. Proceed with the 7-phase plan.
4. Extend existing plugin, preserving all integrations; full 15-module scope.

## Prime directives (from brief §9)
Inspect before modifying · preserve plugins/integrations · preserve working functionality · never rewrite wholesale · never remove features without approval · no fake functionality · every button real · validate every form · persist all data · consistent UI · document architectural changes · test every module · backward compatibility · maintain changelog + registries + master docs · modular architecture · synthetic test data only · never copy third-party proprietary code · never expose credentials/tokens/PHI.