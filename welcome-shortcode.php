<?php
/**
 * Plugin Name: Welcome Shortcode MVC
 * Description: Shortcode de bienvenida con MVC y validaciones
 */

if (!defined('ABSPATH')) {
    exit;
}

// Includes seguros
$base_path = plugin_dir_path(__FILE__);

require_once $base_path . 'WelcomeModel.php';
require_once $base_path . 'WelcomeView.php';
require_once $base_path . 'WelcomeController.php';

// Registro del shortcode
add_shortcode('welcome_message', function () {
    return WelcomeController::handle_shortcode();
});
