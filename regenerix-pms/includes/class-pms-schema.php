<?php
if (!defined('ABSPATH')) { exit; }

class RLA_PMS_Schema {

    const DB_VERSION = '0.1.0';
    const OPT_DB_VERSION = 'rla_pms_db_version';

    public static function maybe_install() {
        if (get_option(self::OPT_DB_VERSION) !== self::DB_VERSION) {
            self::install();
        }
    }

    public static function install() {
        global $wpdb;
        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        $charset = $wpdb->get_charset_collate();
        $p = $wpdb->prefix;

        $tables = array();

        $tables[] = "CREATE TABLE {$p}rla_pms_branches (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            name VARCHAR(190) NOT NULL,
            code VARCHAR(50) NOT NULL,
            address TEXT NULL,
            phone VARCHAR(60) NOT NULL DEFAULT '',
            email VARCHAR(190) NOT NULL DEFAULT '',
            is_active TINYINT(1) NOT NULL DEFAULT 1,
            settings_json LONGTEXT NULL,
            created_at DATETIME NOT NULL,
            updated_at DATETIME NOT NULL,
            deleted_at DATETIME NULL DEFAULT NULL,
            PRIMARY KEY (id),
            UNIQUE KEY code (code)
        ) {$charset};";

        $tables[] = "CREATE TABLE {$p}rla_pms_users (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            user_login VARCHAR(190) NOT NULL,
            display_name VARCHAR(190) NOT NULL DEFAULT '',
            email VARCHAR(190) NOT NULL DEFAULT '',
            password_hash TEXT NOT NULL,
            role_id BIGINT UNSIGNED NOT NULL DEFAULT 0,
            is_active TINYINT(1) NOT NULL DEFAULT 1,
            last_login_at DATETIME NULL DEFAULT NULL,
            created_at DATETIME NOT NULL,
            updated_at DATETIME NOT NULL,
            deleted_at DATETIME NULL DEFAULT NULL,
            PRIMARY KEY (id),
            UNIQUE KEY user_login (user_login),
            KEY role_id (role_id)
        ) {$charset};";

        $tables[] = "CREATE TABLE {$p}rla_pms_roles (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            name VARCHAR(100) NOT NULL,
            description TEXT NULL,
            created_at DATETIME NOT NULL,
            updated_at DATETIME NOT NULL,
            PRIMARY KEY (id),
            UNIQUE KEY name (name)
        ) {$charset};";

        $tables[] = "CREATE TABLE {$p}rla_pms_permissions (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            name VARCHAR(100) NOT NULL,
            module VARCHAR(50) NOT NULL,
            description TEXT NULL,
            created_at DATETIME NOT NULL,
            PRIMARY KEY (id),
            UNIQUE KEY name (name),
            KEY module (module)
        ) {$charset};";

        $tables[] = "CREATE TABLE {$p}rla_pms_role_permissions (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            role_id BIGINT UNSIGNED NOT NULL,
            permission_id BIGINT UNSIGNED NOT NULL,
            created_at DATETIME NOT NULL,
            PRIMARY KEY (id),
            UNIQUE KEY role_perm (role_id, permission_id)
        ) {$charset};";

        $tables[] = "CREATE TABLE {$p}rla_pms_user_branches (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            user_id BIGINT UNSIGNED NOT NULL,
            branch_id BIGINT UNSIGNED NOT NULL,
            scope VARCHAR(10) NOT NULL DEFAULT 'own',
            created_at DATETIME NOT NULL,
            PRIMARY KEY (id),
            UNIQUE KEY user_branch (user_id, branch_id)
        ) {$charset};";

        $tables[] = "CREATE TABLE {$p}rla_pms_settings (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            scope VARCHAR(20) NOT NULL DEFAULT 'global',
            scope_ref BIGINT UNSIGNED NOT NULL DEFAULT 0,
            setting_key VARCHAR(190) NOT NULL,
            setting_value LONGTEXT NULL,
            created_at DATETIME NOT NULL,
            updated_at DATETIME NOT NULL,
            PRIMARY KEY (id),
            UNIQUE KEY scope_key (scope, scope_ref, setting_key)
        ) {$charset};";

        $tables[] = "CREATE TABLE {$p}rla_pms_audit_logs (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            user_id BIGINT UNSIGNED NULL DEFAULT NULL,
            action VARCHAR(190) NOT NULL,
            entity_type VARCHAR(100) NOT NULL DEFAULT '',
            entity_id BIGINT UNSIGNED NOT NULL DEFAULT 0,
            branch_id BIGINT UNSIGNED NULL DEFAULT NULL,
            changes_json LONGTEXT NULL,
            ip VARCHAR(45) NOT NULL DEFAULT '',
            created_at DATETIME NOT NULL,
            PRIMARY KEY (id),
            KEY entity (entity_type, entity_id),
            KEY user_id (user_id),
            KEY created_at (created_at)
        ) {$charset};";

        $tables[] = "CREATE TABLE {$p}rla_pms_workflow_settings (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            trigger_event VARCHAR(100) NOT NULL,
            actions_json LONGTEXT NULL,
            is_active TINYINT(1) NOT NULL DEFAULT 1,
            created_at DATETIME NOT NULL,
            updated_at DATETIME NOT NULL,
            PRIMARY KEY (id),
            UNIQUE KEY trigger_event (trigger_event)
        ) {$charset};";

        $tables[] = "CREATE TABLE {$p}rla_pms_plugin_registry (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            name VARCHAR(190) NOT NULL,
            version VARCHAR(20) NOT NULL DEFAULT '',
            purpose TEXT NULL,
            type VARCHAR(50) NOT NULL DEFAULT '',
            enabled TINYINT(1) NOT NULL DEFAULT 0,
            config_status VARCHAR(50) NOT NULL DEFAULT '',
            dependencies_json LONGTEXT NULL,
            integration_method VARCHAR(190) NOT NULL DEFAULT '',
            api_status VARCHAR(50) NOT NULL DEFAULT '',
            permissions_json LONGTEXT NULL,
            related_modules_json LONGTEXT NULL,
            current_functionality LONGTEXT NULL,
            modified_at DATETIME NOT NULL,
            PRIMARY KEY (id),
            UNIQUE KEY name (name)
        ) {$charset};";

        foreach ($tables as $sql) {
            dbDelta($sql);
        }

        self::seed_defaults();
        update_option(self::OPT_DB_VERSION, self::DB_VERSION);
        self::register_plugins();
    }

    private static function seed_defaults() {
        global $wpdb;
        $p = $wpdb->prefix;
        $now = current_time('mysql');

        $roles = array(
            array('Super Admin', 'Full system access, all branches'),
            array('Branch Admin', 'Full access within assigned branch(es)'),
            array('Therapist', 'Own patients, sessions, schedule'),
            array('Receptionist', 'Booking, check-in, billing, comms'),
            array('Accountant', 'Billing, payments, expenses, reports'),
            array('Auditor', 'Read-only all branches'),
        );
        foreach ($roles as $r) {
            $exists = $wpdb->get_var($wpdb->prepare("SELECT id FROM {$p}rla_pms_roles WHERE name=%s", $r[0]));
            if (!$exists) {
                $wpdb->insert("{$p}rla_pms_roles", array('name'=>$r[0], 'description'=>$r[1], 'created_at'=>$now, 'updated_at'=>$now));
            }
        }

        $perms = array(
            array('dashboard.view', 'Dashboard', 'View dashboard'),
            array('patient.list', 'Patients', 'List patients'),
            array('patient.create', 'Patients', 'Create patient'),
            array('patient.read', 'Patients', 'Read patient'),
            array('patient.update', 'Patients', 'Update patient'),
            array('patient.delete', 'Patients', 'Soft delete patient'),
            array('appt.list', 'Appointments', 'List appointments'),
            array('appt.create', 'Appointments', 'Create appointment'),
            array('appt.reschedule', 'Appointments', 'Reschedule'),
            array('appt.cancel', 'Appointments', 'Cancel'),
            array('appt.set_status', 'Appointments', 'Set status'),
            array('consult.create', 'Clinical', 'Create consultation'),
            array('consult.update', 'Clinical', 'Update consultation'),
            array('consult.read', 'Clinical', 'Read consultation'),
            array('plan.create', 'Clinical', 'Create treatment plan'),
            array('plan.update', 'Clinical', 'Update plan'),
            array('plan.read', 'Clinical', 'Read plan'),
            array('session.create', 'Clinical', 'Create session'),
            array('session.complete', 'Clinical', 'Complete session'),
            array('session.read', 'Clinical', 'Read session'),
            array('package.list', 'Packages', 'List packages'),
            array('package.create', 'Packages', 'Create package'),
            array('package.purchase', 'Packages', 'Purchase/assign'),
            array('billing.invoice.create', 'Billing', 'Create invoice'),
            array('billing.payment.record', 'Billing', 'Record payment'),
            array('billing.refund', 'Billing', 'Refund'),
            array('billing.receipt', 'Billing', 'View receipt/PDF'),
            array('wallet.credit', 'Wallet', 'Credit wallet'),
            array('wallet.debit', 'Wallet', 'Debit wallet'),
            array('wallet.view', 'Wallet', 'View wallet'),
            array('expense.create', 'Expenses', 'Create expense'),
            array('expense.approve', 'Expenses', 'Approve expense'),
            array('expense.read', 'Expenses', 'Read expenses'),
            array('staff.profiles', 'Staff', 'Staff profiles'),
            array('staff.attendance', 'Staff', 'Attendance'),
            array('staff.leave', 'Staff', 'Leave'),
            array('comm.send', 'Communication', 'Send communication'),
            array('comm.templates', 'Communication', 'Templates'),
            array('comm.automations', 'Communication', 'Automations'),
            array('comm.logs', 'Communication', 'View logs'),
            array('report.run', 'Reports', 'Run reports'),
            array('report.export', 'Reports', 'Export reports'),
            array('branch.settings', 'Multi-Branch', 'Branch settings'),
            array('branch.cross_reports', 'Multi-Branch', 'Cross-branch reports'),
            array('admin.roles', 'Admin', 'Roles/permissions'),
            array('admin.services', 'Admin', 'Services/types'),
            array('admin.packages', 'Admin', 'Package definitions'),
            array('admin.payment_methods', 'Admin', 'Payment methods'),
            array('admin.notification', 'Admin', 'Notification settings'),
            array('admin.workflow', 'Admin', 'Workflow settings'),
            array('admin.plugin_registry', 'Admin', 'Plugin registry'),
        );
        foreach ($perms as $pm) {
            $exists = $wpdb->get_var($wpdb->prepare("SELECT id FROM {$p}rla_pms_permissions WHERE name=%s", $pm[0]));
            if (!$exists) {
                $wpdb->insert("{$p}rla_pms_permissions", array('name'=>$pm[0], 'module'=>$pm[1], 'description'=>$pm[2], 'created_at'=>$now));
            }
        }

        $wpdb->query("UPDATE {$p}rla_pms_role_permissions rp INNER JOIN {$p}rla_pms_roles r ON rp.role_id=r.id SET rp.role_id=rp.role_id WHERE 1=0");
    }

    private static function register_plugins() {
        global $wpdb;
        $p = $wpdb->prefix;
        $now = current_time('mysql');
        $plugins = array(
            array('Regenerix PMS Core', '0.1.0', 'Schema, auth extensions, permissions, audit, workflow engine', 'Core', 1, 'Configured', '[]', 'WP hooks', '', '[]', '[]', 'Foundation layer', $now),
            array('RLA PMS Patients', '0.1.0', 'Clinical/operational patient profile', 'Feature', 0, '—', '[]', '—', '', '[]', '[]', '—', $now),
            array('RLA PMS Appointments', '0.1.0', 'Real scheduler', 'Feature', 0, '—', '[]', '—', '', '[]', '[]', '—', $now),
            array('RLA PMS Clinical', '0.1.0', 'Consultations, Assessments, Plans', 'Feature', 0, '—', '[]', '—', '', '[]', '[]', '—', $now),
            array('RLA PMS Sessions', '0.1.0', 'Treatment sessions + completion', 'Feature', 0, '—', '[]', '—', '', '[]', '[]', '—', $now),
            array('RLA PMS Packages', '0.1.0', 'Package management', 'Feature', 0, '—', '[]', '—', '', '[]', '[]', '—', $now),
            array('RLA PMS Billing', '0.1.0', 'Invoices, payments, receipts', 'Feature', 0, '—', '[]', '—', '', '[]', '[]', '—', $now),
            array('RLA PMS Expenses', '0.1.0', 'Expense tracking', 'Feature', 0, '—', '[]', '—', '', '[]', '[]', '—', $now),
            array('RLA PMS Staff', '0.1.0', 'Staff profiles, attendance, leave', 'Feature', 0, '—', '[]', '—', '', '[]', '[]', '—', $now),
            array('RLA PMS Communication', '0.1.0', 'Channels, templates, automations', 'Feature', 0, '—', '[]', '—', '', '[]', '[]', '—', $now),
            array('RLA PMS Reports', '0.1.0', '14 report types + export', 'Feature', 0, '—', '[]', '—', '', '[]', '[]', '—', $now),
            array('RLA PMS Multi-Branch', '0.1.0', 'Branch settings, consolidated reports', 'Core', 0, '—', '[]', '—', '', '[]', '[]', '—', $now),
            array('RLA PMS Admin', '0.1.0', 'Central settings panel', 'Feature', 0, '—', '[]', '—', '', '[]', '[]', '—', $now),
        );
        foreach ($plugins as $pl) {
            $exists = $wpdb->get_var($wpdb->prepare("SELECT id FROM {$p}rla_pms_plugin_registry WHERE name=%s", $pl[0]));
            if (!$exists) {
                $wpdb->insert("{$p}rla_pms_plugin_registry", array(
                    'name'=>$pl[0], 'version'=>$pl[1], 'purpose'=>$pl[2], 'type'=>$pl[3],
                    'enabled'=>$pl[4], 'config_status'=>$pl[5], 'dependencies_json'=>$pl[6],
                    'integration_method'=>$pl[7], 'api_status'=>$pl[8], 'permissions_json'=>$pl[9],
                    'related_modules_json'=>$pl[10], 'current_functionality'=>$pl[11], 'modified_at'=>$pl[12]
                ));
            }
        }
    }
}