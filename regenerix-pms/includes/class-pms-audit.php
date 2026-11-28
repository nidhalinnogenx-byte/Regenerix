<?php
if (!defined('ABSPATH')) { exit; }

class RLA_PMS_Audit {

    public static function init() {}

    public static function log($action, $entity_type = '', $entity_id = 0, $changes = array(), $branch_id = null) {
        global $wpdb;
        $p = $wpdb->prefix;
        $user = RLA_PMS_Auth::get_current_user();
        $user_id = $user ? (int)$user['user_id'] : null;
        $ip = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '';

        $wpdb->insert("{$p}rla_pms_audit_logs", array(
            'user_id' => $user_id,
            'action' => $action,
            'entity_type' => $entity_type,
            'entity_id' => (int)$entity_id,
            'branch_id' => $branch_id !== null ? (int)$branch_id : null,
            'changes_json' => wp_json_encode($changes),
            'ip' => $ip,
            'created_at' => current_time('mysql'),
        ));
        return $wpdb->insert_id;
    }

    public static function get_logs($filters = array(), $limit = 100, $offset = 0) {
        global $wpdb;
        $p = $wpdb->prefix;
        $where = array('1=1');
        if (!empty($filters['entity_type'])) {
            $where[] = $wpdb->prepare("entity_type=%s", $filters['entity_type']);
        }
        if (!empty($filters['entity_id'])) {
            $where[] = $wpdb->prepare("entity_id=%d", $filters['entity_id']);
        }
        if (!empty($filters['user_id'])) {
            $where[] = $wpdb->prepare("user_id=%d", $filters['user_id']);
        }
        if (!empty($filters['action'])) {
            $where[] = $wpdb->prepare("action LIKE %s", '%' . $wpdb->esc_like($filters['action']) . '%');
        }
        $where_sql = implode(' AND ', $where);
        return $wpdb->get_results($wpdb->prepare(
            "SELECT * FROM {$p}rla_pms_audit_logs WHERE {$where_sql} ORDER BY id DESC LIMIT %d OFFSET %d",
            $limit, $offset
        ));
    }
}