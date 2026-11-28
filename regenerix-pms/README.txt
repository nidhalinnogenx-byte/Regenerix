=== Regenerix Lead Admin ===
Contributors: Regenerix Healthcare
Requires at least: 5.8
Tested up to: 6.7
Requires PHP: 7.4
Stable tag: 2.3.2
License: Proprietary

Standalone, secure frontend administration portal for lead management at theregenerix.com.

== DESCRIPTION ==

Complete lead management portal decoupled from WordPress wp-admin:
- Frontend URL: https://theregenerix.com/admin/
- Independent authentication (separate from WordPress users) with bcrypt hashing & brute-force protection.
- Google Sheets integration for Appointments and Careers sheets (Sheet ID: 1L7DAvnuCbFtqu0JKAZ4LbXIUl0qQOa3kKwGZqHebciQ).
- STRICT READ-ONLY protection for original user-submitted fields (name, email, phone, service, date, message, resume, etc.) enforced on both frontend and backend.
- Admin-editable workflow columns: Status / Lead Status, Assigned To, Follow-up Date, Follow-up Status, Notes, Priority, Internal Remarks.
- Complete search, multi-filter, pagination, and lead inspection modal.
- Modern olive/green healthcare UI, fully responsive for desktop, tablet, and mobile.

== INSTALLATION ==

1. Download `regenerix-lead-admin.zip`.
2. In your WordPress admin dashboard, navigate to:
   Plugins -> Add New Plugin -> Upload Plugin
3. Select `regenerix-lead-admin.zip` and click "Install Now".
4. Click "Activate Plugin".

== INITIAL ACCESS ==

1. Access URL: https://theregenerix.com/admin/
2. Initial Login Credentials:
   - Username: regenerixadmin
   - Password: ChangeThisPassword!123
3. Once logged in, go to the "Settings" tab to change your password immediately.

== TROUBLESHOOTING 404 ON /admin/ ==

If navigating to https://theregenerix.com/admin/ produces a 404 error:
1. Go to WordPress Admin -> Settings -> Permalinks.
2. Click "Save Changes" at the bottom of the page (without changing any settings).
3. This refreshes WordPress rewrite rules so the custom routes are active immediately.
