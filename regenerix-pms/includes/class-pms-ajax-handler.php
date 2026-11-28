<?php
if (!defined('ABSPATH')) { exit; }

class RLA_PMS_Ajax_Handler {

    public static function init() {
        $actions = array(
            'rla_pms_login' => 'ajax_login',
            'rla_pms_logout' => 'ajax_logout',
            'rla_pms_session_get' => 'ajax_session_get',
            'rla_pms_user_update_password' => 'ajax_update_password',
            'rla_pms_setting_save' => 'ajax_save_setting',
            'rla_pms_setting_get' => 'ajax_get_setting',
            'rla_pms_branch_list' => 'ajax_branch_list',
            'rla_pms_branch_save' => 'ajax_branch_save',
            'rla_pms_role_list' => 'ajax_role_list',
            'rla_pms_permission_list' => 'ajax_permission_list',
            'rla_pms_role_permission_save' => 'ajax_role_permission_save',
            'rla_pms_user_branch_save' => 'ajax_user_branch_save',
            'rla_pms_audit_list' => 'ajax_audit_list',
            'rla_pms_workflow_save' => 'ajax_workflow_save',
            'rla_pms_workflow_list' => 'ajax_workflow_list',
            'rla_pms_plugin_registry_get' => 'ajax_plugin_registry',
            'rla_pms_integration_test' => 'ajax_integration_test',
            'rla_pms_patient_list' => 'ajax_patient_list',
            'rla_pms_patient_get' => 'ajax_patient_get',
            'rla_pms_patient_create' => 'ajax_patient_create',
            'rla_pms_patient_update' => 'ajax_patient_update',
            'rla_pms_patient_softdelete' => 'ajax_patient_softdelete',
            'rla_pms_appt_list' => 'ajax_appt_list',
            'rla_pms_appt_create' => 'ajax_appt_create',
            'rla_pms_appt_set_status' => 'ajax_appt_set_status',
            'rla_pms_report_run' => 'ajax_report_run',
        );
        foreach ($actions as $action => $method) {
            add_action('wp_ajax_' . $action, array(__CLASS__, $method));
            add_action('wp_ajax_nopriv_' . $action, array(__CLASS__, $method));
        }
    }

    private static function verify() {
        if (!isset($_POST['rla_nonce']) || !wp_verify_nonce($_POST['rla_nonce'], 'rla_pms_nonce')) {
            wp_send_json_error(array('code'=>'auth', 'message'=>'Invalid nonce.'), 403);
            exit;
        }
    }

    private static function json_input() {
        $input = json_decode(file_get_contents('php://input'), true);
        if (!is_array($input)) $input = $_POST;
        return $input;
    }

    public static function ajax_login() {
        self::verify();
        $in = self::json_input();
        $login = isset($in['user_login']) ? sanitize_text_field($in['user_login']) : '';
        $pass = isset($in['password']) ? $in['password'] : '';
        if (!$login || !$pass) {
            wp_send_json_error(array('code'=>'validation', 'message'=>'Username and password required.'));
            exit;
        }
        $user = RLA_PMS_Auth::login($login, $pass);
        if (!$user) {
            RLA_PMS_Audit::log('auth.login_failed', 'user', 0, array('login'=>$login));
            wp_send_json_error(array('code'=>'auth', 'message'=>'Invalid credentials.'), 401);
            exit;
        }
        RLA_PMS_Audit::log('auth.login', 'user', $user['user_id']);
        wp_send_json_success(array('user'=>$user));
    }

    public static function ajax_logout() {
        self::verify();
        $user = RLA_PMS_Auth::get_current_user();
        if ($user) RLA_PMS_Audit::log('auth.logout', 'user', $user['user_id']);
        RLA_PMS_Auth::logout();
        wp_send_json_success();
    }

    public static function ajax_session_get() {
        self::verify();
        $user = RLA_PMS_Auth::require_auth();
        wp_send_json_success(array('user'=>$user));
    }

    public static function ajax_update_password() {
        self::verify();
        $user = RLA_PMS_Auth::require_auth();
        $in = self::json_input();
        $current = isset($in['current_password']) ? $in['current_password'] : '';
        $new = isset($in['new_password']) ? $in['new_password'] : '';
        global $wpdb;
        $p = $wpdb->prefix;
        $hash = $wpdb->get_var($wpdb->prepare("SELECT password_hash FROM {$p}rla_pms_users WHERE id=%d", $user['user_id']));
        if (!wp_check_password($current, $hash)) {
            wp_send_json_error(array('code'=>'validation', 'message'=>'Current password incorrect.'));
            exit;
        }
        if (strlen($new) < 8) {
            wp_send_json_error(array('code'=>'validation', 'message'=>'Password must be at least 8 characters.'));
            exit;
        }
        $wpdb->update("{$p}rla_pms_users", array('password_hash'=>wp_hash_password($new), 'updated_at'=>current_time('mysql')), array('id'=>$user['user_id']));
        RLA_PMS_Audit::log('auth.password_change', 'user', $user['user_id']);
        wp_send_json_success();
    }

    public static function ajax_save_setting() {
        self::verify();
        RLA_PMS_Permissions::require_permission('admin.workflow');
        $in = self::json_input();
        $key = isset($in['setting_key']) ? sanitize_text_field($in['setting_key']) : '';
        $val = isset($in['setting_value']) ? wp_unslash($in['setting_value']) : '';
        $scope = isset($in['scope']) ? sanitize_text_field($in['scope']) : 'global';
        $ref = isset($in['scope_ref']) ? (int)$in['scope_ref'] : 0;
        if (!$key) { wp_send_json_error(array('code'=>'validation', 'message'=>'Setting key required.')); exit; }
        global $wpdb;
        $p = $wpdb->prefix;
        $wpdb->replace("{$p}rla_pms_settings", array(
            'scope'=>$scope, 'scope_ref'=>$ref, 'setting_key'=>$key,
            'setting_value'=>$val, 'updated_at'=>current_time('mysql')
        ));
        RLA_PMS_Audit::log('settings.save', 'setting', 0, array('key'=>$key, 'scope'=>$scope));
        wp_send_json_success();
    }

    public static function ajax_get_setting() {
        self::verify();
        RLA_PMS_Permissions::require_permission('dashboard.view');
        $in = self::json_input();
        $key = isset($in['setting_key']) ? sanitize_text_field($in['setting_key']) : '';
        $scope = isset($in['scope']) ? sanitize_text_field($in['scope']) : 'global';
        $ref = isset($in['scope_ref']) ? (int)$in['scope_ref'] : 0;
        global $wpdb;
        $p = $wpdb->prefix;
        $val = $wpdb->get_var($wpdb->prepare("SELECT setting_value FROM {$p}rla_pms_settings WHERE scope=%s AND scope_ref=%d AND setting_key=%s", $scope, $ref, $key));
        wp_send_json_success(array('value'=>$val));
    }

    public static function ajax_branch_list() {
        self::verify();
        RLA_PMS_Permissions::require_permission('dashboard.view');
        global $wpdb;
        $p = $wpdb->prefix;
        $rows = $wpdb->get_results("SELECT * FROM {$p}rla_pms_branches WHERE is_active=1 AND deleted_at IS NULL ORDER BY name");
        wp_send_json_success(array('branches'=>$rows));
    }

    public static function ajax_branch_save() {
        self::verify();
        RLA_PMS_Permissions::require_permission('branch.settings');
        $in = self::json_input();
        global $wpdb;
        $p = $wpdb->prefix;
        $data = array(
            'name' => sanitize_text_field($in['name'] ?? ''),
            'code' => sanitize_text_field($in['code'] ?? ''),
            'address' => sanitize_textarea_field($in['address'] ?? ''),
            'phone' => sanitize_text_field($in['phone'] ?? ''),
            'email' => sanitize_email($in['email'] ?? ''),
            'is_active' => !empty($in['is_active']) ? 1 : 0,
            'updated_at' => current_time('mysql'),
        );
        if (!empty($in['id'])) {
            $wpdb->update("{$p}rla_pms_branches", $data, array('id'=>(int)$in['id']));
            RLA_PMS_Audit::log('branch.update', 'branch', (int)$in['id']);
        } else {
            $data['created_at'] = current_time('mysql');
            $wpdb->insert("{$p}rla_pms_branches", $data);
            RLA_PMS_Audit::log('branch.create', 'branch', $wpdb->insert_id);
        }
        wp_send_json_success();
    }

    public static function ajax_role_list() {
        self::verify();
        RLA_PMS_Permissions::require_permission('admin.roles');
        global $wpdb;
        $p = $wpdb->prefix;
        $rows = $wpdb->get_results("SELECT * FROM {$p}rla_pms_roles ORDER BY id");
        wp_send_json_success(array('roles'=>$rows));
    }

    public static function ajax_permission_list() {
        self::verify();
        RLA_PMS_Permissions::require_permission('admin.roles');
        global $wpdb;
        $p = $wpdb->prefix;
        $rows = $wpdb->get_results("SELECT * FROM {$p}rla_pms_permissions ORDER BY module, name");
        wp_send_json_success(array('permissions'=>$rows));
    }

    public static function ajax_role_permission_save() {
        self::verify();
        RLA_PMS_Permissions::require_permission('admin.roles');
        $in = self::json_input();
        $role_id = (int)($in['role_id'] ?? 0);
        $perms = isset($in['permissions']) && is_array($in['permissions']) ? array_map('intval', $in['permissions']) : array();
        global $wpdb;
        $p = $wpdb->prefix;
        $wpdb->delete("{$p}rla_pms_role_permissions", array('role_id'=>$role_id));
        foreach ($perms as $pid) {
            $wpdb->insert("{$p}rla_pms_role_permissions", array('role_id'=>$role_id, 'permission_id'=>$pid, 'created_at'=>current_time('mysql')));
        }
        RLA_PMS_Audit::log('role_permissions.update', 'role', $role_id, array('permissions'=>$perms));
        wp_send_json_success();
    }

    public static function ajax_user_branch_save() {
        self::verify();
        RLA_PMS_Permissions::require_permission('admin.roles');
        $in = self::json_input();
        $user_id = (int)($in['user_id'] ?? 0);
        $branches = isset($in['branches']) && is_array($in['branches']) ? array_map('intval', $in['branches']) : array();
        $scope = isset($in['scope']) ? sanitize_text_field($in['scope']) : 'own';
        global $wpdb;
        $p = $wpdb->prefix;
        $wpdb->delete("{$p}rla_pms_user_branches", array('user_id'=>$user_id));
        foreach ($branches as $bid) {
            $wpdb->insert("{$p}rla_pms_user_branches", array('user_id'=>$user_id, 'branch_id'=>$bid, 'scope'=>$scope, 'created_at'=>current_time('mysql')));
        }
        RLA_PMS_Audit::log('user_branches.update', 'user', $user_id);
        wp_send_json_success();
    }

    public static function ajax_audit_list() {
        self::verify();
        RLA_PMS_Permissions::require_permission('report.run');
        $in = self::json_input();
        $filters = array(
            'entity_type' => sanitize_text_field($in['entity_type'] ?? ''),
            'entity_id' => (int)($in['entity_id'] ?? 0),
            'user_id' => (int)($in['user_id'] ?? 0),
            'action' => sanitize_text_field($in['action'] ?? ''),
        );
        $limit = min(500, max(1, (int)($in['limit'] ?? 100)));
        $offset = max(0, (int)($in['offset'] ?? 0));
        $rows = RLA_PMS_Audit::get_logs($filters, $limit, $offset);
        wp_send_json_success(array('logs'=>$rows));
    }

    public static function ajax_workflow_save() {
        self::verify();
        RLA_PMS_Permissions::require_permission('admin.workflow');
        $in = self::json_input();
        $trigger = sanitize_text_field($in['trigger_event'] ?? '');
        $actions = isset($in['actions_json']) ? wp_unslash($in['actions_json']) : '[]';
        $active = !empty($in['is_active']) ? 1 : 0;
        if (!$trigger) { wp_send_json_error(array('code'=>'validation', 'message'=>'Trigger event required.')); exit; }
        global $wpdb;
        $p = $wpdb->prefix;
        $wpdb->replace("{$p}rla_pms_workflow_settings", array(
            'trigger_event'=>$trigger, 'actions_json'=>$actions, 'is_active'=>$active,
            'updated_at'=>current_time('mysql')
        ));
        RLA_PMS_Audit::log('workflow.save', 'workflow', 0, array('trigger'=>$trigger));
        wp_send_json_success();
    }

    public static function ajax_workflow_list() {
        self::verify();
        RLA_PMS_Permissions::require_permission('admin.workflow');
        global $wpdb;
        $p = $wpdb->prefix;
        $rows = $wpdb->get_results("SELECT * FROM {$p}rla_pms_workflow_settings ORDER BY trigger_event");
        wp_send_json_success(array('workflows'=>$rows));
    }

    public static function ajax_plugin_registry() {
        self::verify();
        RLA_PMS_Permissions::require_permission('admin.plugin_registry');
        global $wpdb;
        $p = $wpdb->prefix;
        $rows = $wpdb->get_results("SELECT * FROM {$p}rla_pms_plugin_registry ORDER BY id");
        wp_send_json_success(array('plugins'=>$rows));
    }

    public static function ajax_integration_test() {
        self::verify();
        RLA_PMS_Permissions::require_permission('admin.notification');
        $in = self::json_input();
        $type = sanitize_text_field($in['type'] ?? '');
        $results = array();
        switch ($type) {
            case 'sheets':
                $url = defined('RLA_APPS_SCRIPT_URL') ? RLA_APPS_SCRIPT_URL : '';
                $results['sheets'] = $url ? array('status'=>'ok', 'message'=>'Configured') : array('status'=>'fail', 'message'=>'RLA_APPS_SCRIPT_URL not defined');
                break;
            case 'meta':
                $token = defined('RLA_META_PAGE_ACCESS_TOKEN') ? RLA_META_PAGE_ACCESS_TOKEN : '';
                $results['meta'] = $token ? array('status'=>'ok', 'message'=>'Configured') : array('status'=>'fail', 'message'=>'RLA_META_PAGE_ACCESS_TOKEN not defined');
                break;
            case 'email':
                $results['email'] = array('status'=>'ok', 'message'=>wp_mail('test@example.com', 'PMS Test', 'Integration test') ? 'wp_mail OK' : 'wp_mail failed');
                break;
            default:
                $results['error'] = array('status'=>'fail', 'message'=>'Unknown integration type');
        }
        wp_send_json_success(array('results'=>$results));
    }

    public static function ajax_patient_list() {
        self::verify();
        RLA_PMS_Permissions::require_permission('patient.list');
        $in = self::json_input();
        $search = sanitize_text_field($in['search'] ?? '');
        $branch_id = (int)($in['branch_id'] ?? 0);
        $status = sanitize_text_field($in['status'] ?? '');
        $page = max(1, (int)($in['page'] ?? 1));
        $per_page = min(100, max(1, (int)($in['per_page'] ?? 20)));
        global $wpdb;
        $p = $wpdb->prefix;
        $where = array("p.deleted_at IS NULL");
        if ($branch_id) $where[] = $wpdb->prepare("p.branch_id=%d", $branch_id);
        if ($status) $where[] = $wpdb->prepare("p.status=%s", $status);
        if ($search) $where[] = $wpdb->prepare("(pt.patient_name LIKE %s OR pt.phone LIKE %s OR pt.email LIKE %s)", '%'.$wpdb->esc_like($search).'%', '%'.$wpdb->esc_like($search).'%', '%'.$wpdb->esc_like($search).'%');
        $where_sql = implode(' AND ', $where);
        $total = (int)$wpdb->get_var("SELECT COUNT(*) FROM {$p}rla_pms_patients p LEFT JOIN {$p}rla_patients pt ON p.patient_id=pt.patient_id WHERE {$where_sql}");
        $rows = $wpdb->get_results($wpdb->prepare(
            "SELECT p.*, pt.patient_name, pt.phone, pt.email, pt.gender FROM {$p}rla_pms_patients p LEFT JOIN {$p}rla_patients pt ON p.patient_id=pt.patient_id WHERE {$where_sql} ORDER BY p.id DESC LIMIT %d OFFSET %d",
            $per_page, ($page-1)*$per_page
        ));
        wp_send_json_success(array('patients'=>$rows, 'total'=>$total, 'page'=>$page, 'per_page'=>$per_page));
    }

    public static function ajax_patient_get() {
        self::verify();
        RLA_PMS_Permissions::require_permission('patient.read');
        $in = self::json_input();
        $id = (int)($in['id'] ?? 0);
        global $wpdb;
        $p = $wpdb->prefix;
        $row = $wpdb->get_row($wpdb->prepare("SELECT p.*, pt.* FROM {$p}rla_pms_patients p LEFT JOIN {$p}rla_patients pt ON p.patient_id=pt.patient_id WHERE p.id=%d AND p.deleted_at IS NULL", $id));
        if (!$row) { wp_send_json_error(array('code'=>'notfound', 'message'=>'Patient not found.'), 404); exit; }
        wp_send_json_success(array('patient'=>$row));
    }

    public static function ajax_patient_create() {
        self::verify();
        RLA_PMS_Permissions::require_permission('patient.create');
        $in = self::json_input();
        global $wpdb;
        $p = $wpdb->prefix;
        $patient_id = 'PMS-' . strtoupper(substr(md5(uniqid('', true)), 0, 10));
        $now = current_time('mysql');
        $wpdb->insert("{$p}rla_patients", array(
            'patient_id'=>$patient_id, 'patient_name'=>sanitize_text_field($in['patient_name'] ?? ''),
            'phone'=>sanitize_text_field($in['phone'] ?? ''), 'email'=>sanitize_email($in['email'] ?? ''),
            'gender'=>sanitize_text_field($in['gender'] ?? ''), 'age'=>(int)($in['age'] ?? 0),
            'emergency_contact_name'=>sanitize_text_field($in['emergency_contact_name'] ?? ''),
            'emergency_contact_relationship'=>sanitize_text_field($in['emergency_contact_relationship'] ?? ''),
            'referred_by'=>sanitize_text_field($in['referred_by'] ?? ''),
            'current_status'=>'Active', 'created_at'=>$now, 'updated_at'=>$now
        ));
        $wpdb->insert("{$p}rla_pms_patients", array(
            'patient_id'=>$patient_id, 'branch_id'=>(int)($in['branch_id'] ?? 1),
            'assigned_therapist_id'=>(int)($in['assigned_therapist_id'] ?? 0),
            'category'=>sanitize_text_field($in['category'] ?? ''),
            'referral_source'=>sanitize_text_field($in['referral_source'] ?? ''),
            'registration_date'=>$now, 'status'=>'Active',
            'notes'=>sanitize_textarea_field($in['notes'] ?? ''),
            'created_at'=>$now, 'updated_at'=>$now
        ));
        RLA_PMS_Audit::log('patient.create', 'patient', $wpdb->insert_id);
        wp_send_json_success(array('patient_id'=>$patient_id));
    }

    public static function ajax_patient_update() {
        self::verify();
        RLA_PMS_Permissions::require_permission('patient.update');
        $in = self::json_input();
        $id = (int)($in['id'] ?? 0);
        global $wpdb;
        $p = $wpdb->prefix;
        $pms = $wpdb->get_row($wpdb->prepare("SELECT * FROM {$p}rla_pms_patients WHERE id=%d AND deleted_at IS NULL", $id));
        if (!$pms) { wp_send_json_error(array('code'=>'notfound', 'message'=>'Patient not found.')); exit; }
        $wpdb->update("{$p}rla_patients", array(
            'patient_name'=>sanitize_text_field($in['patient_name'] ?? ''), 'phone'=>sanitize_text_field($in['phone'] ?? ''),
            'email'=>sanitize_email($in['email'] ?? ''), 'gender'=>sanitize_text_field($in['gender'] ?? ''),
            'age'=>(int)($in['age'] ?? 0), 'updated_at'=>current_time('mysql')
        ), array('patient_id'=>$pms->patient_id));
        $wpdb->update("{$p}rla_pms_patients", array(
            'branch_id'=>(int)($in['branch_id'] ?? 1), 'assigned_therapist_id'=>(int)($in['assigned_therapist_id'] ?? 0),
            'category'=>sanitize_text_field($in['category'] ?? ''), 'referral_source'=>sanitize_text_field($in['referral_source'] ?? ''),
            'status'=>sanitize_text_field($in['status'] ?? 'Active'), 'notes'=>sanitize_textarea_field($in['notes'] ?? ''),
            'updated_at'=>current_time('mysql')
        ), array('id'=>$id));
        RLA_PMS_Audit::log('patient.update', 'patient', $id);
        wp_send_json_success();
    }

    public static function ajax_patient_softdelete() {
        self::verify();
        RLA_PMS_Permissions::require_permission('patient.delete');
        $in = self::json_input();
        $id = (int)($in['id'] ?? 0);
        global $wpdb;
        $p = $wpdb->prefix;
        $wpdb->update("{$p}rla_pms_patients", array('deleted_at'=>current_time('mysql')), array('id'=>$id));
        RLA_PMS_Audit::log('patient.delete', 'patient', $id);
        wp_send_json_success();
    }

    public static function ajax_appt_list() {
        self::verify();
        RLA_PMS_Permissions::require_permission('appt.list');
        $in = self::json_input();
        $branch_id = (int)($in['branch_id'] ?? 0);
        $therapist_id = (int)($in['therapist_id'] ?? 0);
        $date_from = sanitize_text_field($in['date_from'] ?? '');
        $date_to = sanitize_text_field($in['date_to'] ?? '');
        $status_id = (int)($in['status_id'] ?? 0);
        global $wpdb;
        $p = $wpdb->prefix;
        $where = array("a.deleted_at IS NULL");
        if ($branch_id) $where[] = $wpdb->prepare("a.branch_id=%d", $branch_id);
        if ($therapist_id) $where[] = $wpdb->prepare("a.therapist_id=%d", $therapist_id);
        if ($date_from) $where[] = $wpdb->prepare("a.start_at >= %s", $date_from);
        if ($date_to) $where[] = $wpdb->prepare("a.start_at <= %s", $date_to);
        if ($status_id) $where[] = $wpdb->prepare("a.status_id=%d", $status_id);
        $where_sql = implode(' AND ', $where);
        $rows = $wpdb->get_results("SELECT a.*, pt.patient_name FROM {$p}rla_pms_appointments a LEFT JOIN {$p}rla_patients pt ON a.patient_id=pt.patient_id WHERE {$where_sql} ORDER BY a.start_at ASC LIMIT 200");
        wp_send_json_success(array('appointments'=>$rows));
    }

    public static function ajax_appt_create() {
        self::verify();
        RLA_PMS_Permissions::require_permission('appt.create');
        $in = self::json_input();
        global $wpdb;
        $p = $wpdb->prefix;
        $therapist_id = (int)($in['therapist_id'] ?? 0);
        $branch_id = (int)($in['branch_id'] ?? 0);
        $start = sanitize_text_field($in['start_at'] ?? '');
        $end = sanitize_text_field($in['end_at'] ?? '');
        if (!$therapist_id || !$branch_id || !$start || !$end) {
            wp_send_json_error(array('code'=>'validation', 'message'=>'Therapist, branch, start and end required.')); exit;
        }
        $conflict = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM {$p}rla_pms_appointments WHERE therapist_id=%d AND branch_id=%d AND deleted_at IS NULL AND start_at < %s AND end_at > %s",
            $therapist_id, $branch_id, $end, $start
        ));
        if ($conflict) {
            wp_send_json_error(array('code'=>'conflict', 'message'=>'Therapist has a conflicting appointment.')); exit;
        }
        $now = current_time('mysql');
        $wpdb->insert("{$p}rla_pms_appointments", array(
            'patient_id'=>sanitize_text_field($in['patient_id'] ?? ''),
            'branch_id'=>$branch_id, 'therapist_id'=>$therapist_id,
            'room_id'=>(int)($in['room_id'] ?? 0),
            'service_id'=>(int)($in['service_id'] ?? 0),
            'appointment_type_id'=>(int)($in['appointment_type_id'] ?? 1),
            'status_id'=>(int)($in['status_id'] ?? 1),
            'start_at'=>$start, 'end_at'=>$end,
            'duration_min'=>(int)($in['duration_min'] ?? 30),
            'notes'=>sanitize_textarea_field($in['notes'] ?? ''),
            'created_at'=>$now, 'updated_at'=>$now
        ));
        $appt_id = $wpdb->insert_id;
        RLA_PMS_Audit::log('appointment.create', 'appointment', $appt_id);
        wp_send_json_success(array('appointment_id'=>$appt_id));
    }

    public static function ajax_appt_set_status() {
        self::verify();
        RLA_PMS_Permissions::require_permission('appt.set_status');
        $in = self::json_input();
        $id = (int)($in['id'] ?? 0);
        $status_id = (int)($in['status_id'] ?? 0);
        global $wpdb;
        $p = $wpdb->prefix;
        $update = array('status_id'=>$status_id, 'updated_at'=>current_time('mysql'));
        $status_slug = $wpdb->get_var($wpdb->prepare("SELECT slug FROM {$p}rla_pms_appointment_statuses WHERE id=%d", $status_id));
        if ($status_slug === 'checked_in') $update['checked_in_at'] = current_time('mysql');
        if ($status_slug === 'in_progress') $update['started_at'] = current_time('mysql');
        if ($status_slug === 'completed') $update['completed_at'] = current_time('mysql');
        $wpdb->update("{$p}rla_pms_appointments", $update, array('id'=>$id));
        RLA_PMS_Audit::log('appointment.status_change', 'appointment', $id, array('status_id'=>$status_id));
        wp_send_json_success();
    }

    public static function ajax_report_run() {
        self::verify();
        RLA_PMS_Permissions::require_permission('report.run');
        $in = self::json_input();
        $type = sanitize_text_field($in['type'] ?? '');
        $branch_id = (int)($in['branch_id'] ?? 0);
        global $wpdb;
        $p = $wpdb->prefix;
        $result = array();
        switch ($type) {
            case 'patient_registration':
                $where = "p.deleted_at IS NULL";
                if ($branch_id) $where .= $wpdb->prepare(" AND p.branch_id=%d", $branch_id);
                $result['total'] = (int)$wpdb->get_var("SELECT COUNT(*) FROM {$p}rla_pms_patients p WHERE {$where}");
                $result['by_status'] = $wpdb->get_results("SELECT status, COUNT(*) as cnt FROM {$p}rla_pms_patients p WHERE {$where} GROUP BY status");
                break;
            case 'appointment_summary':
                $where = "a.deleted_at IS NULL";
                if ($branch_id) $where .= $wpdb->prepare(" AND a.branch_id=%d", $branch_id);
                $result['total'] = (int)$wpdb->get_var("SELECT COUNT(*) FROM {$p}rla_pms_appointments a WHERE {$where}");
                $result['by_status'] = $wpdb->get_results("SELECT s.name, COUNT(*) as cnt FROM {$p}rla_pms_appointments a LEFT JOIN {$p}rla_pms_appointment_statuses s ON a.status_id=s.id WHERE {$where} GROUP BY a.status_id");
                break;
            case 'revenue':
                $where = "1=1";
                if ($branch_id) $where .= $wpdb->prepare(" AND branch_id=%d", $branch_id);
                $result['total_revenue'] = (float)$wpdb->get_var("SELECT COALESCE(SUM(total),0) FROM {$p}rla_pms_invoices WHERE {$where} AND status != 'void'");
                $result['total_collected'] = (float)$wpdb->get_var("SELECT COALESCE(SUM(paid_amount),0) FROM {$p}rla_pms_invoices WHERE {$where} AND status != 'void'");
                $result['outstanding'] = (float)$wpdb->get_var("SELECT COALESCE(SUM(balance),0) FROM {$p}rla_pms_invoices WHERE {$where} AND status NOT IN ('paid','void')");
                break;
            default:
                $result = array('error'=>'Unknown report type');
        }
        wp_send_json_success(array('report'=>$result));
    }
}