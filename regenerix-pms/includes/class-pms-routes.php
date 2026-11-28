<?php
if (!defined('ABSPATH')) { exit; }

class RLA_PMS_Routes {

    public static function init() {
        add_action('init', array(__CLASS__, 'add_rewrite_rules'));
        add_filter('query_vars', array(__CLASS__, 'add_query_vars'));
        add_action('template_redirect', array(__CLASS__, 'maybe_render_pms_page'));
        // Fallback: direct URL check (works when rewrite rules don't match)
        add_action('init', array(__CLASS__, 'direct_url_check'), 1);
    }

    public static function add_rewrite_rules() {
        $pages = array('pms-dashboard','pms-patients','pms-appointments','pms-clinical','pms-billing','pms-reports','pms-staff','pms-settings','pms-branches','pms-login','pms-logout');
        foreach ($pages as $page) {
            add_rewrite_rule('^admin/' . $page . '/?$', 'index.php?rla_pms_page=' . $page, 'top');
            add_rewrite_rule('^' . $page . '/?$', 'index.php?rla_pms_page=' . $page, 'top');
        }
        flush_rewrite_rules(); // ensure rules are active
    }

    public static function add_query_vars($vars) {
        $vars[] = 'rla_pms_page';
        return $vars;
    }

    public static function direct_url_check() {
        $uri = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
        if (!$uri) return;

        // Match /admin/pms-* or /pms-* directly
        if (preg_match('#/admin/(pms-[a-z-]+)/?$#', $uri, $m)) {
            self::handle_pms_page($m[1]);
        } elseif (preg_match('#/(pms-[a-z-]+)/?$#', $uri, $m)) {
            self::handle_pms_page($m[1]);
        }
    }

    private static function handle_pms_page($page) {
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
            wp_safe_redirect(home_url('/admin/pms-login'));
            exit;
        }

        $user = RLA_PMS_Auth::get_current_user();
        if (!$user && $page !== 'pms-login') {
            wp_safe_redirect(home_url('/admin/pms-login'));
            exit;
        }
        if ($user && $page === 'pms-login') {
            wp_safe_redirect(home_url('/admin/pms-dashboard'));
            exit;
        }

        $template = RLA_PMS_PLUGIN_DIR . 'templates/pms/' . $map[$page] . '.php';
        if (file_exists($template)) {
            status_header(200);
            include $template;
            exit;
        }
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
            wp_safe_redirect(home_url('/admin/pms-login'));
            exit;
        }

        $user = RLA_PMS_Auth::get_current_user();
        if (!$user && $page !== 'pms-login') {
            wp_safe_redirect(home_url('/admin/pms-login'));
            exit;
        }
        if ($user && $page === 'pms-login') {
            wp_safe_redirect(home_url('/admin/pms-dashboard'));
            exit;
        }

        $template = RLA_PMS_PLUGIN_DIR . 'templates/pms/' . $map[$page] . '.php';
        if (file_exists($template)) {
            include $template;
            exit;
        }
    }
}
