<?php

declare(strict_types=1);

defined('BASEPATH') or exit('No direct script access allowed');

/*
Module Name: MNS AutoFill - Preenchimento Automático CNPJ/CEP
Description: Preenche automaticamente dados de clientes e leads ao digitar CNPJ ou CEP, utilizando APIs ReceitaWS e ViaCEP
Author: MNS -> Lucas Vasconcelos
Version: 1.0.0
Requires at least: 3.0.0
Author URI: http://mns.marketing
*/

define('MNS_AUTOFILL_MODULE_NAME', 'mns_autofill');

register_activation_hook(MNS_AUTOFILL_MODULE_NAME, 'mns_autofill_activation_hook');
register_deactivation_hook(MNS_AUTOFILL_MODULE_NAME, 'mns_autofill_deactivation_hook');
register_uninstall_hook(MNS_AUTOFILL_MODULE_NAME, 'mns_autofill_uninstall_hook');

hooks()->add_filter('module_' . MNS_AUTOFILL_MODULE_NAME . '_action_links', 'module_mns_autofill_action_links');
hooks()->add_action('app_admin_footer', 'mns_autofill_inject_scripts');
hooks()->add_action('app_customers_footer', 'mns_autofill_inject_scripts_customers');

$CI = &get_instance();
$CI->load->helper(MNS_AUTOFILL_MODULE_NAME . '/mns_autofill');

// Register language files
register_language_files(MNS_AUTOFILL_MODULE_NAME, [MNS_AUTOFILL_MODULE_NAME]);

/**
 * Module action links
 */
function module_mns_autofill_action_links(array $actions): array
{
    $actions[] = '<a href="' . admin_url('mns_autofill/settings') . '">Configurações</a>';
    return $actions;
}

/**
 * Activation hook
 */
function mns_autofill_activation_hook(): void
{
    $CI = &get_instance();
    require(__DIR__ . '/install.php');
    log_activity('MNS AutoFill: Módulo ativado com sucesso');
}

/**
 * Deactivation hook
 */
function mns_autofill_deactivation_hook(): void
{
    log_activity('MNS AutoFill: Módulo desativado');
}

/**
 * Uninstall hook
 */
function mns_autofill_uninstall_hook(): void
{
    $CI = &get_instance();

    $CI->db->where('name LIKE', 'mns_autofill_%');
    $CI->db->delete(db_prefix() . 'options');

    log_activity('MNS AutoFill: Módulo desinstalado');
}

/**
 * Inject scripts in admin footer
 */
function mns_autofill_inject_scripts(): void
{
    $CI = &get_instance();

    if (!mns_autofill_is_enabled()) {
        return;
    }

    // Always load on admin pages - the JS will handle field detection
    // This ensures it works with AJAX-loaded modals like leads

    $config = [
        'base_url' => admin_url('mns_autofill/'),
        'enable_cnpj' => get_option('mns_autofill_enable_cnpj') === '1',
        'enable_cep' => get_option('mns_autofill_enable_cep') === '1',
        'auto_fill_on_blur' => get_option('mns_autofill_auto_fill_on_blur') === '1',
        'show_loading' => get_option('mns_autofill_show_loading') === '1',
        'csrf_token_name' => $CI->security->get_csrf_token_name(),
        'csrf_hash' => $CI->security->get_csrf_hash(),
        'lang' => [
            'loading' => _l('mns_autofill_loading'),
            'cnpj_not_found' => _l('mns_autofill_cnpj_not_found'),
            'cep_not_found' => _l('mns_autofill_cep_not_found'),
            'error_occurred' => _l('mns_autofill_error_occurred'),
            'data_filled' => _l('mns_autofill_data_filled'),
            'confirm_fill' => _l('mns_autofill_confirm_fill'),
        ],
    ];

    echo '<script>var MNS_AUTOFILL_CONFIG = ' . json_encode($config) . ';</script>';
    echo '<script src="' . module_dir_url(MNS_AUTOFILL_MODULE_NAME, 'assets/js/mns_autofill.js') . '?v=' . time() . '"></script>';
    echo '<link rel="stylesheet" href="' . module_dir_url(MNS_AUTOFILL_MODULE_NAME, 'assets/css/mns_autofill.css') . '?v=' . time() . '">';
}

/**
 * Inject scripts in customer portal footer
 */
function mns_autofill_inject_scripts_customers(): void
{
    if (!mns_autofill_is_enabled()) {
        return;
    }

    if (get_option('mns_autofill_enable_customer_portal') !== '1') {
        return;
    }

    mns_autofill_inject_scripts();
}
