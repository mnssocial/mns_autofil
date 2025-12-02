<?php

defined('BASEPATH') or exit('No direct script access allowed');

$lang['mns_autofill_settings'] = 'AutoFill Settings';
$lang['mns_autofill_description'] = 'This module automatically fills in customer and lead data when you enter a valid CNPJ or CEP. It uses the free ReceitaWS and ViaCEP APIs.';

$lang['mns_autofill_general_settings'] = 'General Settings';
$lang['mns_autofill_behavior_settings'] = 'Behavior';
$lang['mns_autofill_portal_settings'] = 'Customer Portal';
$lang['mns_autofill_apis_info'] = 'APIs Used';

$lang['mns_autofill_enable_cnpj'] = 'Enable CNPJ lookup';
$lang['mns_autofill_enable_cnpj_help'] = 'When entering a valid CNPJ in the VAT field, company data will be filled automatically.';

$lang['mns_autofill_enable_cep'] = 'Enable CEP lookup';
$lang['mns_autofill_enable_cep_help'] = 'When entering a valid CEP, the address will be filled automatically.';

$lang['mns_autofill_auto_fill_on_blur'] = 'Auto-fill when leaving field';
$lang['mns_autofill_auto_fill_on_blur_help'] = 'If disabled, a button click will be required to fetch data.';

$lang['mns_autofill_show_loading'] = 'Show loading indicator';
$lang['mns_autofill_show_loading_help'] = 'Displays a visual indicator while data is being fetched.';

$lang['mns_autofill_enable_customer_portal'] = 'Enable in customer portal';
$lang['mns_autofill_enable_customer_portal_help'] = 'Allows customers to use auto-fill when editing their profile.';

$lang['mns_autofill_receitaws_info'] = 'Free API for CNPJ data lookup from Brazilian Federal Revenue.';
$lang['mns_autofill_viacep_info'] = 'Free API for address lookup by CEP (Brazilian postal code).';

$lang['mns_autofill_loading'] = 'Fetching data...';
$lang['mns_autofill_cnpj_not_found'] = 'CNPJ not found in Federal Revenue database';
$lang['mns_autofill_cep_not_found'] = 'CEP not found';
$lang['mns_autofill_error_occurred'] = 'An error occurred while fetching data';
$lang['mns_autofill_data_filled'] = 'Data filled successfully!';
$lang['mns_autofill_confirm_fill'] = 'Do you want to fill the fields with the found data?';

$lang['mns_autofill_cnpj_required'] = 'CNPJ is required';
$lang['mns_autofill_cnpj_invalid'] = 'Invalid CNPJ';
$lang['mns_autofill_cep_required'] = 'CEP is required';
$lang['mns_autofill_cep_invalid'] = 'Invalid CEP';
$lang['mns_autofill_api_error'] = 'Error connecting to API';
