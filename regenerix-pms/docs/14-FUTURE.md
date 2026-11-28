# 14 — Future Improvements (Backlog)

## Post-launch / v2+
- **Standalone app** (per confirmed decision): decouple from WordPress; same core services, new frontend (React/Vue), own auth (JWT/OAuth2), containerized deploy.
- **Mobile app** for therapists (offline session notes, sync).
- **Patient portal** (booking, history, invoices, exercises, consent).
- **Telehealth integration** (video consults linked to sessions).
- **AI-assisted** assessment suggestions, exercise prescription, no-show prediction.
- **FHIR / HL7** interoperability for hospital/EMR exchange.
- **Advanced analytics** (cohort retention, therapist utilization heatmaps, revenue forecasting).
- **Multi-language** (i18n framework + RTL support).
- **Dark mode** (design tokens ready).
- **Webhooks outbound** (Zapier/Make/CRM push on events).
- **Custom form builder** for assessments/templates (drag-drop).
- **Inventory** (consumables, equipment tracking).
- **Payroll integration** (therapist session-based pay).

## Technical debt to avoid
- Don't hard-code branch logic in services — always use `RLA_PMS_Permissions`.
- Don't bypass the workflow engine for session completion — add reactions instead.
- Don't add columns to legacy tables (`rla_patients`, `rla_consent`, `rla_meta_*`) — extend via `rla_pms_*`.
- Keep dompdf usage wrapped in `RLA_PMS_Pdf` for future engine swap.

## Ideas from PhysioCare PMS (functional reference only)
- Referral source ROI tracking.
- Outcome measures (standardized: NDI, ODI, DASH, LEFS, etc.) with progress graphs.
- Clinical pathways / protocols per diagnosis.
- Equipment/room booking calendar.
- Waiting list management.
- Recurring payment mandates (Stripe/Razorpay mandates).