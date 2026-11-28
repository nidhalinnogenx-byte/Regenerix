<?php
if (!defined('ABSPATH')) { exit; }

class RLA_PMS_Workflow {

    public static function init() {}

    public static function fire($trigger_event, $context = array()) {
        global $wpdb;
        $p = $wpdb->prefix;
        $setting = $wpdb->get_row($wpdb->prepare(
            "SELECT actions_json FROM {$p}rla_pms_workflow_settings WHERE trigger_event=%s AND is_active=1",
            $trigger_event
        ));
        if (!$setting || !$setting->actions_json) {
            return array('fired' => false, 'reason' => 'no_workflow_configured');
        }

        $actions = json_decode($setting->actions_json, true);
        if (!is_array($actions)) $actions = array();

        $results = array();
        foreach ($actions as $action) {
            $result = self::execute_reaction($action, $context);
            $results[] = $result;
            if (!$result['success']) {
                return array('fired' => true, 'results' => $results, 'failed_at' => $action);
            }
        }
        return array('fired' => true, 'results' => $results);
    }

    private static function execute_reaction($action, $context) {
        $type = isset($action['type']) ? $action['type'] : '';
        switch ($type) {
            case 'audit':
                RLA_PMS_Audit::log('workflow.' . $action['name'], 'workflow', 0, $context);
                return array('success' => true, 'type' => $type);

            case 'notify':
                do_action('rla_pms_workflow_notify', $action, $context);
                return array('success' => true, 'type' => $type);

            case 'custom':
                do_action('rla_pms_workflow_custom', $action, $context);
                return array('success' => true, 'type' => $type);

            default:
                return array('success' => false, 'type' => $type, 'error' => 'unknown_reaction_type');
        }
    }

    public static function register_reaction($type, $callback) {
        add_action('rla_pms_workflow_reaction_' . $type, $callback);
    }
}