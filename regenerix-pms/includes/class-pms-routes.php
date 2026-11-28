<?php
if (!defined('ABSPATH')) { exit; }

class RLA_PMS_Routes {

    public static function init() {
        add_action('init', array(__CLASS__, 'add_rewrite_rules'));
        add_filter('query_vars', array(__CLASS__, 'add_query_vars'));
        add_action('template_redirect', array(__CLASS__, 'maybe_render_pms_page'));
    }

    public static function add_rewrite_rules() {
        $pages = array('pms-dashboard','pms-patients','pms-appointments','pms-clinical','pms-billing','pms-reports','pms-staff','pms-settings','pms-branches','pms-login','pms-logout');
        foreach ($pages as $page) {
            add_rewrite_rule('^admin/' . $page . '/?$', 'index.php?rla_pms_page=' . $page, 'top');
        }
    }

    public static function add_query_vars($vars) {
        $vars[] = 'rla_pms_page';
        return $vars;
    }

    public static function maybe_render_pms_page() {
        $page = get_query_var('rla_pms_page');
        if (!$page) return;

        $map = array(
            'pms-login' => 'login',
            'pms-logout' => 'logout',
            'pms-dashboard' => 'dashboard',
            'pms-patients' => 'patients',
            'pms-appointments' => 'appointments',
            'pms-clinical' => 'clinical',
            'pms-billing' => 'billing',
            'pms-reports' => 'reports',
            'pms-staff' => 'staff',
            'pms-settings' => 'settings',
            'pms-branches' => 'branches',
        );

        if (!isset($map[$page])) return;

        if ($page === 'pms-logout') {
            RLA_PMS_Auth::logout();
            wp_redirect(home_url('/admin/pms-login'));
            exit;
        }

        $user = RLA_PMS_Auth::get_current_user();
        if (!$user && $page !== 'pms-login') {
            wp_redirect(home_url('/admin/pms-login'));
            exit;
        }
        if ($user && $page === 'pms-login') {
            wp_redirect(home_url('/admin/pms-dashboard'));
            exit;
        }

        $template = $map[$page];
        $file = RLA_PMS_PLUGIN_DIR . 'templates/pms/' . $template . '.php';
        if (file_exists($file)) {
            include $file;
            exit;
        }
    }
}