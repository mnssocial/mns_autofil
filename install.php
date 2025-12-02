<?php

declare(strict_types=1);

defined('BASEPATH') or exit('No direct script access allowed');

/**
 * MNS AutoFill - Installation Script
 * Creates necessary options for module configuration
 */

log_activity('MNS AutoFill: Iniciando instalação do módulo');

$CI = &get_instance();

$default_options = [
    'mns_autofill_enable_cnpj' => '1',
    'mns_autofill_enable_cep' => '1',
    'mns_autofill_auto_fill_on_blur' => '1',
    'mns_autofill_show_loading' => '1',
    'mns_autofill_enable_customer_portal' => '0',
    'mns_autofill_cnpj_api_provider' => 'receitaws',
    'mns_autofill_cep_api_provider' => 'viacep',
];

foreach ($default_options as $option_name => $option_value) {
    $exists = $CI->db->where('name', $option_name)
        ->get(db_prefix() . 'options')
        ->num_rows();

    if ($exists === 0) {
        $CI->db->insert(db_prefix() . 'options', [
            'name' => $option_name,
            'value' => $option_value,
        ]);
        log_activity("MNS AutoFill: Opção '{$option_name}' criada com valor '{$option_value}'");
    }
}

log_activity('MNS AutoFill: Instalação concluída com sucesso');
