<?php
if (!defined('ABSPATH')) {
    exit;
}

class WelcomeController
{
    public static function handle_shortcode()
    {
        try {
            if (!class_exists('WelcomeModel') || !class_exists('WelcomeView')) {
                return WelcomeView::render_error();
            }

            $user_name = WelcomeModel::get_current_user_name();

            if ($user_name) {
                return WelcomeView::render_logged_in($user_name);
            }

            return WelcomeView::render_guest();

        } catch (Throwable $e) {
            error_log('Welcome Shortcode Error: ' . $e->getMessage());
            return WelcomeView::render_error();
        }
    }
}
