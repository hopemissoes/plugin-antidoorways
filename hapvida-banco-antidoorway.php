<?php
/**
 * Plugin Name: Hapvida Banco Anti-Doorway
 * Plugin URI: https://github.com/hopemissoes/plugin-antidoorways
 * Description: Sistema de controle de qualidade para artigos sobre planos de saúde Hapvida em diferentes cidades brasileiras. Previne doorway pages através de validação automática e API para consulta por IA.
 * Version: 1.0.0
 * Author: Hope Missões
 * Author URI: https://hopemissoes.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: hapvida-banco-antidoorway
 * Domain Path: /languages
 * Requires at least: 6.0
 * Requires PHP: 8.0
 */

// Se este arquivo for chamado diretamente, abortar.
if (!defined('WPINC')) {
    die;
}

/**
 * Versão atual do plugin
 */
define('HBD_VERSION', '1.0.0');

/**
 * Diretório do plugin
 */
define('HBD_PLUGIN_DIR', plugin_dir_path(__FILE__));

/**
 * URL do plugin
 */
define('HBD_PLUGIN_URL', plugin_dir_url(__FILE__));

/**
 * Código que roda durante a ativação do plugin
 */
function activate_hapvida_banco_antidoorway() {
    require_once HBD_PLUGIN_DIR . 'includes/class-activator.php';
    HBD_Activator::activate();
}

/**
 * Código que roda durante a desativação do plugin
 */
function deactivate_hapvida_banco_antidoorway() {
    require_once HBD_PLUGIN_DIR . 'includes/class-deactivator.php';
    HBD_Deactivator::deactivate();
}

register_activation_hook(__FILE__, 'activate_hapvida_banco_antidoorway');
register_deactivation_hook(__FILE__, 'deactivate_hapvida_banco_antidoorway');

/**
 * Autoloader para as classes do plugin
 */
spl_autoload_register(function ($class_name) {
    // Apenas classes com prefixo HBD_
    if (strpos($class_name, 'HBD_') !== 0) {
        return;
    }

    // Converter nome da classe para nome do arquivo
    $class_name = str_replace('HBD_', '', $class_name);
    $class_name = str_replace('_', '-', strtolower($class_name));
    $file = HBD_PLUGIN_DIR . 'includes/class-' . $class_name . '.php';

    if (file_exists($file)) {
        require_once $file;
    }
});

/**
 * Inicializar o plugin
 */
function run_hapvida_banco_antidoorway() {
    // Carregar classes principais
    $custom_post_type = new HBD_Custom_Post_Type();
    $meta_boxes = new HBD_Meta_Boxes();
    $rest_api = new HBD_REST_API();
    $json_export = new HBD_JSON_Export();
    $admin_interface = new HBD_Admin_Interface();
}

add_action('plugins_loaded', 'run_hapvida_banco_antidoorway');

/**
 * Carregar estilos e scripts do admin
 */
function hbd_enqueue_admin_assets($hook) {
    // Apenas carregar nas páginas do nosso post type
    global $post_type;
    if ('banco_cidade' !== $post_type && strpos($hook, 'hbd-') === false) {
        return;
    }

    wp_enqueue_style(
        'hbd-admin-style',
        HBD_PLUGIN_URL . 'admin/css/admin-style.css',
        [],
        HBD_VERSION
    );

    wp_enqueue_script(
        'hbd-admin-script',
        HBD_PLUGIN_URL . 'admin/js/admin-script.js',
        ['jquery', 'jquery-ui-tabs', 'jquery-ui-sortable'],
        HBD_VERSION,
        true
    );

    // Passar dados para o JavaScript
    wp_localize_script('hbd-admin-script', 'hbdData', [
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('hbd_ajax_nonce'),
        'restUrl' => rest_url('hapvida/v1/'),
        'restNonce' => wp_create_nonce('wp_rest')
    ]);
}
add_action('admin_enqueue_scripts', 'hbd_enqueue_admin_assets');
