<?php
if (!defined('ABSPATH')) {
    exit;
}

class WelcomeView
{
    public static function render_logged_in($user_name)
    {
        return sprintf(
            '<div class="welcome-message">👋 Bienvenido, <strong>%s</strong></div>',
            $user_name
        );
    }

    public static function render_guest()
    {
        return '<div class="welcome-message">👋 Bienvenido a nuestro sitio</div>';
    }

    public static function render_error()
    {
        return '<div class="welcome-message error">⚠️ Ocurrió un error al mostrar el mensaje</div>';
    }
}
