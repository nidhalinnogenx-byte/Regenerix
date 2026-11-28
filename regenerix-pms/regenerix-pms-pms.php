<?php
/**
 * Plugin Name: Regenerix PMS
 * Plugin URI: https://theregenerix.com
 * Description: Complete Physiotherapy Clinic Management System (CRM/PMS) — extends Regenerix Lead Admin
 * Version: 0.1.0
 * Author: Regenerix Healthcare
 * Text Domain: regenerix-pms
 * Requires at least: 5.8
 * Requires PHP: 7.4
 */

if (!defined('ABSPATH')) {
    exit;
}

define('RLA_PMS_VERSION', '0.1.0');
define('RLA_PMS_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('RLA_PMS_PLUGIN_URL', plugin_dir_url(__FILE__));

require_once RLA_PMS_PLUGIN_DIR . 'includes/class-pms-schema.php';
require_once RLA_PMS_PLUGIN_DIR . 'includes/class-pms-auth.php';
require_once RLA_PMS_PLUGIN_DIR . 'includes/class-pms-permissions.php';
require_once RLA_PMS_PLUGIN_DIR . 'includes/class-pms-audit.php';
require_once RLA_PMS_PLUGIN_DIR . 'includes/class-pms-workflow.php';
require_once RLA_PMS_PLUGIN_DIR . 'includes/class-pms-routes.php';
require_once RLA_PMS_PLUGIN_DIR . 'includes/class-pms-ajax-handler.php';
require_once RLA_PMS_PLUGIN_DIR . 'includes/class-pms-settings.php';

final class Regenerix_PMS {

    private static $instance = null;

    public static function instance() {
        if (is_null(self::$instance)) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        add_action('init', array(__CLASS__, 'init'), 25);
        add_action('admin_menu', array(__CLASS__, 'admin_menu'));
        register_activation_hook(__FILE__, array('RLA_PMS_Schema', 'install'));
    }

    public static function init() {
        RLA_PMS_Schema::maybe_install();
        RLA_PMS_Auth::init();
        RLA_PMS_Permissions::init();
        RLA_PMS_Audit::init();
        RLA_PMS_Workflow::init();
        RLA_PMS_Routes::init();
        RLA_PMS_Ajax_Handler::init();
        RLA_PMS_Settings::init();
    }

    public static function admin_menu() {
        add_menu_page(
            'Regenerix PMS',
            'PMS Dashboard',
            'read',
            'regenerix-pms',
            array(__CLASS__, 'dashboard_page'),
            'dashicons-heart-pulse',
            81
        );
        add_submenu_page('regenerix-pms', 'Patients', 'Patients', 'read', 'regenerix-pms-patients', array(__CLASS__, 'patients_page'));
        add_submenu_page('regenerix-pms', 'Appointments', 'Appointments', 'read', 'regenerix-pms-appointments', array(__CLASS__, 'appointments_page'));
        add_submenu_page('regenerix-pms', 'Clinical', 'Clinical', 'read', 'regenerix-pms-clinical', array(__CLASS__, 'clinical_page'));
        add_submenu_page('regenerix-pms', 'Billing', 'Billing', 'read', 'regenerix-pms-billing', array(__CLASS__, 'billing_page'));
        add_submenu_page('regenerix-pms', 'Reports', 'Reports', 'read', 'regenerix-pms-reports', array(__CLASS__, 'reports_page'));
        add_submenu_page('regenerix-pms', 'Staff', 'Staff', 'read', 'regenerix-pms-staff', array(__CLASS__, 'staff_page'));
        add_submenu_page('regenerix-pms', 'Settings', 'Settings', 'manage_options', 'regenerix-pms-settings', array(__CLASS__, 'settings_page'));
    }

    private static function render_page($template) {
        $file = RLA_PMS_PLUGIN_DIR . 'templates/pms/' . $template . '.php';
        if (file_exists($file)) {
            include $file;
        } else {
            echo '<div class="wrap"><h1>Page not found</h1></div>';
        }
    }

    public static function dashboard_page() { self::render_page('dashboard'); }
    public static function patients_page() { self::render_page('patients'); }
    public static function appointments_page() { self::render_page('appointments'); }
    public static function clinical_page() { self::render_page('clinical'); }
    public static function billing_page() { self::render_page('billing'); }
    public static function reports_page() { self::render_page('reports'); }
    public static function staff_page() { self::render_page('staff'); }
    public static function settings_page() { self::render_page('settings'); }
}

Regenerix_PMS::instance();