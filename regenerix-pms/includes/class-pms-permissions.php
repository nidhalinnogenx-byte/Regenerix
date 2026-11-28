<?php
if (!defined('ABSPATH')) { exit; }

class RLA_PMS_Permissions {

    public static function init() {}

    public static function can($user_id, $permission, $branch_id = null) {
        global $wpdb;
        $p = $wpdb->prefix;

        $role_id = (int)$wpdb->get_var($wpdb->prepare("SELECT role_id FROM {$p}rla_pms_users WHERE id=%d AND is_active=1 AND deleted_at IS NULL", $user_id));
        if (!$role_id) return false;

        $role_name = $wpdb->get_var($wpdb->prepare("SELECT name FROM {$p}rla_pms_roles WHERE id=%d", $role_id));
        if ($role_name === 'Super Admin') return true;
        if ($role_name === 'Auditor') return true;

        $has_perm = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM {$p}rla_pms_role_permissions rp
             INNER JOIN {$p}rla_pms_permissions pm ON rp.permission_id=pm.id
             WHERE rp.role_id=%d AND pm.name=%s",
            $role_id, $permission
        ));
        if (!$has_perm) return false;

        if ($branch_id !== null && $role_name !== 'Super Admin' && $role_name !== 'Auditor') {
            $has_branch = $wpdb->get_var($wpdb->prepare(
                "SELECT COUNT(*) FROM {$p}rla_pms_user_branches WHERE user_id=%d AND branch_id=%d",
                $user_id, $branch_id
            ));
            if (!$has_branch) return false;
        }

        return true;
    }

    public static function get_user_branch_ids($user_id) {
        global $wpdb;
        $p = $wpdb->prefix;
        $role_id = (int)$wpdb->get_var($wpdb->prepare("SELECT role_id FROM {$p}rla_pms_users WHERE id=%d", $user_id));
        $role_name = $wpdb->get_var($wpdb->prepare("SELECT name FROM {$p}rla_pms_roles WHERE id=%d", $role_id));
        if ($role_name === 'Super Admin' || $role_name === 'Auditor') {
            return $wpdb->get_col("SELECT id FROM {$p}rla_pms_branches WHERE is_active=1 AND deleted_at IS NULL");
        }
        return $wpdb->get_col($wpdb->prepare("SELECT branch_id FROM {$p}rla_pms_user_branches WHERE user_id=%d", $user_id));
    }

    public static function require_permission($permission, $branch_id = null) {
        $user = RLA_PMS_Auth::require_auth();
        if (!self::can($user['user_id'], $permission, $branch_id)) {
            wp_send_json_error(array('code'=>'forbidden', 'message'=>'Insufficient permissions.'), 403);
            exit;
        }
        return $user;
    }
}