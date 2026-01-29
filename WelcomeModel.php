<?php
if (!defined('ABSPATH')) {
    exit;
}

class WelcomeModel
{
    public static function get_current_user_name()
    {
        if (!function_exists('is_user_logged_in')) {
            return null;
        }

        if (!is_user_logged_in()) {
            return null;
        }

        $user = wp_get_current_user();

        if (!$user || !isset($user->display_name)) {
            return null;
        }

        return esc_html($user->display_name);
    }
}
