# 08 — Integration Registry

Purpose: document every external service integration, its config, secrets location, and health. All secrets live in `wp-config.php` constants — never in the DB, never in code. The admin UI shows status only.

| # | Integration | Type | Purpose | Config (wp-config) | Secrets Location | Auth Method | Endpoint | Health Check | Status | Owner Module | Notes |
|---|-------------|------|---------|-------------------|------------------|-------------|----------|--------------|--------|--------------|-------|
| 1 | Google Sheets (Website Leads) | Data backend | Appointments / Careers / Opened Positions sheets | `RLA_APPS_SCRIPT_URL`, `RLA_APPS_SCRIPT_SECRET` | wp-config | HMAC (shared secret) | Apps Script deployed URL | `rla_test_connection` action | Active | RLA Sheets Service | 60s transient cache; strict read-only on user fields |
| 2 | Google Sheets (Meta Leads) | Data backend | Meta lead sync to sheet | `RLA_META_APPS_SCRIPT_URL`, `RLA_META_APPS_SCRIPT_SECRET`, `RLA_META_SPREADSHEET_ID` | wp-config | HMAC | Apps Script deployed URL | `rla_meta_test_connection` | Active | RLA Meta Sheets Service | Separate Apps Script from #1 |
| 3 | Meta Graph API (Lead Ads) | Inbound API | Fetch leads, page info, token debug, subscriptions | `RLA_META_PAGE_ID`, `RLA_META_PAGE_ACCESS_TOKEN`, `RLA_META_APP_ID`, `RLA_META_APP_SECRET`, `RLA_META_GRAPH_API_VERSION` | wp-config | Bearer + appsecret_proof (HMAC-SHA256) | `https://graph.facebook.com/v{version}/` | `rla_meta_test_connection` (page + token) | Active | RLA Meta API | Token must have `pages_manage_metadata`, `pages_show_list`, `leads_retrieval` |
| 4 | Meta Webhook | Inbound webhook | Real-time lead delivery | `RLA_META_WEBHOOK_VERIFY_TOKEN` | wp-config | SHA256 signature verification | `POST /admin/meta-webhook` | `rla_meta_get_sync_status` | Active | RLA Meta Webhook | Challenge-response verification; queue + retry |
| 5 | Email (wp_mail) | Outbound | Consent confirmations, notifications | WP mail settings (SMTP plugin) | WP config | N/A | localhost / SMTP | `wp_mail` test | Active | RLA Consent / PMS Communication | Use existing; PMS reuses |
| 6 | dompdf | Library | PDF generation (consent, invoices, receipts, reports) | — | — | N/A | In-process | — | Active | RLA Consent / PMS Billing / Reports | Bundled in vendor/ |
| 7 | WhatsApp Business API (planned) | Outbound | Appointment reminders, follow-ups | `RLA_PMS_WHATSAPP_TOKEN`, `RLA_PMS_WHATSAPP_PHONE_ID` | wp-config | Bearer | `https://graph.facebook.com/v{ver}/` | Template message send | Planned | PMS Communication | Channel adapter; config in settings UI |
| 8 | SMS Gateway (planned) | Outbound | Reminders, OTP | `RLA_PMS_SMS_API_KEY`, `RLA_PMS_SMS_SENDER_ID` | wp-config | API key / Basic | Provider-specific | Test SMS | Planned | PMS Communication | Adapter pattern; multiple providers |
| 9 | Email (transactional) (planned) | Outbound | Invoices, receipts, reports | `RLA_PMS_EMAIL_API_KEY`, `RLA_PMS_EMAIL_FROM` | wp-config | API key / SMTP | Provider-specific | Test email | Planned | PMS Communication | Adapter; can reuse wp_mail |

**Rules:**
- No new secrets added without a `RLA_PMS_` prefix constant in `wp-config.php`.
- Admin UI **never** displays secrets; only shows "configured ✓" / "missing ✗" + last health check timestamp.
- Integration tests run via AJAX `rla_pms_integration_test` action (per integration).
- Communication channels use the adapter pattern — swap providers without code change.