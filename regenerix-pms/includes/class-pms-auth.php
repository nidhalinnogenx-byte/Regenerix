<?php
if (!defined('ABSPATH')) { exit; }

class RLA_PMS_Auth {

    const COOKIE_NAME = 'rla_pms_auth_session';
    const SESSION_EXPIRY = 86400;

    public static function init() {
        add_action('init', array(__CLASS__, 'maybe_start_session'));
    }

    public static function maybe_start_session() {
        if (session_status() === PHP_SESSION_NONE) {
            @session_start();
        }
    }

    public static function get_current_user() {
        if (isset($_SESSION['rla_pms_user'])) {
            return $_SESSION['rla_pms_user'];
        }
        $cookie = isset($_COOKIE[self::COOKIE_NAME]) ? $_COOKIE[self::COOKIE_NAME] : '';
        if ($cookie) {
            $data = self::verify_cookie($cookie);
            if ($data) {
                $_SESSION['rla_pms_user'] = $data;
                return $data;
            }
        }
        return null;
    }

    public static function login($user_login, $password) {
        global $wpdb;
        $p = $wpdb->prefix;
        $user = $wpdb->get_row($wpdb->prepare(
            "SELECT u.*, r.name as role_name FROM {$p}rla_pms_users u LEFT JOIN {$p}rla_pms_roles r ON u.role_id=r.id WHERE u.user_login=%s AND u.is_active=1 AND u.deleted_at IS NULL",
            $user_login
        ));
        if (!$user || !wp_check_password($password, $user->password_hash)) {
            return false;
        }
        $branches = $wpdb->get_col($wpdb->prepare(
            "SELECT branch_id FROM {$p}rla_pms_user_branches WHERE user_id=%d",
            $user->id
        ));
        $data = array(
            'user_id' => (int)$user->id,
            'user_login' => $user->user_login,
            'display_name' => $user->display_name,
            'role_id' => (int)$user->role_id,
            'role_name' => $user->role_name,
            'branch_ids' => array_map('intval', $branches),
            'login_time' => time(),
        );
        $_SESSION['rla_pms_user'] = $data;
        self::set_cookie($data);
        $wpdb->update("{$p}rla_pms_users", array('last_login_at'=>current_time('mysql')), array('id'=>$user->id));
        return $data;
    }

    public static function logout() {
        unset($_SESSION['rla_pms_user']);
        setcookie(self::COOKIE_NAME, '', time() - 3600, COOKIEPATH, COOKIE_DOMAIN);
    }

    private static function set_cookie($data) {
        $payload = json_encode($data);
        $sig = hash_hmac('sha256', $payload, wp_salt('auth'));
        $cookie_val = base64_encode($payload) . '.' . $sig;
        setcookie(self::COOKIE_NAME, $cookie_val, time() + self::SESSION_EXPIRY, COOKIEPATH, COOKIE_DOMAIN, is_ssl(), true);
    }

    private static function verify_cookie($cookie) {
        $parts = explode('.', $cookie, 2);
        if (count($parts) !== 2) return false;
        list($b64, $sig) = $parts;
        $expected = hash_hmac('sha256', base64_decode($b64), wp_salt('auth'));
        if (!hash_equals($expected, $sig)) return false;
        $data = json_decode(base64_decode($b64), true);
        if (!$data || !isset($data['user_id'])) return false;
        return $data;
    }

    public static function require_auth() {
        $user = self::get_current_user();
        if (!$user) {
            wp_send_json_error(array('code'=>'auth', 'message'=>'Authentication required.'), 401);
            exit;
        }
        return $user;
    }
}