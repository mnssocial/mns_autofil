<?php

declare(strict_types=1);

defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Check if MNS AutoFill module is enabled
 */
function mns_autofill_is_enabled(): bool
{
    $enable_cnpj = get_option('mns_autofill_enable_cnpj');
    $enable_cep = get_option('mns_autofill_enable_cep');

    return $enable_cnpj === '1' || $enable_cep === '1';
}

/**
 * Format CNPJ with mask
 */
function mns_autofill_format_cnpj(string $cnpj): string
{
    $cnpj = preg_replace('/\D/', '', $cnpj);

    if (strlen($cnpj) !== 14) {
        return $cnpj;
    }

    return preg_replace(
        '/^(\d{2})(\d{3})(\d{3})(\d{4})(\d{2})$/',
        '$1.$2.$3/$4-$5',
        $cnpj
    );
}

/**
 * Format CPF with mask
 */
function mns_autofill_format_cpf(string $cpf): string
{
    $cpf = preg_replace('/\D/', '', $cpf);

    if (strlen($cpf) !== 11) {
        return $cpf;
    }

    return preg_replace(
        '/^(\d{3})(\d{3})(\d{3})(\d{2})$/',
        '$1.$2.$3-$4',
        $cpf
    );
}

/**
 * Format CEP with mask
 */
function mns_autofill_format_cep(string $cep): string
{
    $cep = preg_replace('/\D/', '', $cep);

    if (strlen($cep) !== 8) {
        return $cep;
    }

    return preg_replace(
        '/^(\d{5})(\d{3})$/',
        '$1-$2',
        $cep
    );
}

/**
 * Validate CNPJ
 */
function mns_autofill_validate_cnpj(string $cnpj): bool
{
    $cnpj = preg_replace('/\D/', '', $cnpj);

    if (strlen($cnpj) !== 14) {
        return false;
    }

    if (preg_match('/^(\d)\1+$/', $cnpj)) {
        return false;
    }

    $sum = 0;
    $multipliers1 = [5, 4, 3, 2, 9, 8, 7, 6, 5, 4, 3, 2];

    for ($i = 0; $i < 12; $i++) {
        $sum += (int)$cnpj[$i] * $multipliers1[$i];
    }

    $remainder = $sum % 11;
    $digit1 = $remainder < 2 ? 0 : 11 - $remainder;

    if ((int)$cnpj[12] !== $digit1) {
        return false;
    }

    $sum = 0;
    $multipliers2 = [6, 5, 4, 3, 2, 9, 8, 7, 6, 5, 4, 3, 2];

    for ($i = 0; $i < 13; $i++) {
        $sum += (int)$cnpj[$i] * $multipliers2[$i];
    }

    $remainder = $sum % 11;
    $digit2 = $remainder < 2 ? 0 : 11 - $remainder;

    return (int)$cnpj[13] === $digit2;
}

/**
 * Validate CPF
 */
function mns_autofill_validate_cpf(string $cpf): bool
{
    $cpf = preg_replace('/\D/', '', $cpf);

    if (strlen($cpf) !== 11) {
        return false;
    }

    if (preg_match('/^(\d)\1+$/', $cpf)) {
        return false;
    }

    $sum = 0;
    for ($i = 0; $i < 9; $i++) {
        $sum += (int)$cpf[$i] * (10 - $i);
    }

    $remainder = $sum % 11;
    $digit1 = $remainder < 2 ? 0 : 11 - $remainder;

    if ((int)$cpf[9] !== $digit1) {
        return false;
    }

    $sum = 0;
    for ($i = 0; $i < 10; $i++) {
        $sum += (int)$cpf[$i] * (11 - $i);
    }

    $remainder = $sum % 11;
    $digit2 = $remainder < 2 ? 0 : 11 - $remainder;

    return (int)$cpf[10] === $digit2;
}

/**
 * Validate CEP
 */
function mns_autofill_validate_cep(string $cep): bool
{
    $cep = preg_replace('/\D/', '', $cep);
    return strlen($cep) === 8;
}

/**
 * Get Brazil states array
 */
function mns_autofill_get_brazil_states(): array
{
    return [
        'AC' => 'Acre',
        'AL' => 'Alagoas',
        'AP' => 'Amapá',
        'AM' => 'Amazonas',
        'BA' => 'Bahia',
        'CE' => 'Ceará',
        'DF' => 'Distrito Federal',
        'ES' => 'Espírito Santo',
        'GO' => 'Goiás',
        'MA' => 'Maranhão',
        'MT' => 'Mato Grosso',
        'MS' => 'Mato Grosso do Sul',
        'MG' => 'Minas Gerais',
        'PA' => 'Pará',
        'PB' => 'Paraíba',
        'PR' => 'Paraná',
        'PE' => 'Pernambuco',
        'PI' => 'Piauí',
        'RJ' => 'Rio de Janeiro',
        'RN' => 'Rio Grande do Norte',
        'RS' => 'Rio Grande do Sul',
        'RO' => 'Rondônia',
        'RR' => 'Roraima',
        'SC' => 'Santa Catarina',
        'SP' => 'São Paulo',
        'SE' => 'Sergipe',
        'TO' => 'Tocantins',
    ];
}
