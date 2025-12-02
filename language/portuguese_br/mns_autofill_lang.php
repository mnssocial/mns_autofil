<?php

defined('BASEPATH') or exit('No direct script access allowed');

$lang['mns_autofill_settings'] = 'Configurações do AutoFill';
$lang['mns_autofill_description'] = 'Este módulo preenche automaticamente os dados de clientes e leads quando você digita um CNPJ ou CEP válido. Utiliza as APIs gratuitas ReceitaWS e ViaCEP.';

$lang['mns_autofill_general_settings'] = 'Configurações Gerais';
$lang['mns_autofill_behavior_settings'] = 'Comportamento';
$lang['mns_autofill_portal_settings'] = 'Portal do Cliente';
$lang['mns_autofill_apis_info'] = 'APIs Utilizadas';

$lang['mns_autofill_enable_cnpj'] = 'Habilitar consulta de CNPJ';
$lang['mns_autofill_enable_cnpj_help'] = 'Ao digitar um CNPJ válido no campo VAT, os dados da empresa serão preenchidos automaticamente.';

$lang['mns_autofill_enable_cep'] = 'Habilitar consulta de CEP';
$lang['mns_autofill_enable_cep_help'] = 'Ao digitar um CEP válido, o endereço será preenchido automaticamente.';

$lang['mns_autofill_auto_fill_on_blur'] = 'Preencher automaticamente ao sair do campo';
$lang['mns_autofill_auto_fill_on_blur_help'] = 'Se desabilitado, será necessário clicar em um botão para buscar os dados.';

$lang['mns_autofill_show_loading'] = 'Mostrar indicador de carregamento';
$lang['mns_autofill_show_loading_help'] = 'Exibe um indicador visual enquanto os dados estão sendo buscados.';

$lang['mns_autofill_enable_customer_portal'] = 'Habilitar no portal do cliente';
$lang['mns_autofill_enable_customer_portal_help'] = 'Permite que o cliente use o preenchimento automático ao editar seu perfil.';

$lang['mns_autofill_receitaws_info'] = 'API gratuita para consulta de dados de CNPJ na Receita Federal.';
$lang['mns_autofill_viacep_info'] = 'API gratuita para consulta de endereços por CEP.';

$lang['mns_autofill_loading'] = 'Buscando dados...';
$lang['mns_autofill_cnpj_not_found'] = 'CNPJ não encontrado na base da Receita Federal';
$lang['mns_autofill_cep_not_found'] = 'CEP não encontrado';
$lang['mns_autofill_error_occurred'] = 'Ocorreu um erro ao buscar os dados';
$lang['mns_autofill_data_filled'] = 'Dados preenchidos com sucesso!';
$lang['mns_autofill_confirm_fill'] = 'Deseja preencher os campos com os dados encontrados?';

$lang['mns_autofill_cnpj_required'] = 'CNPJ é obrigatório';
$lang['mns_autofill_cnpj_invalid'] = 'CNPJ inválido';
$lang['mns_autofill_cep_required'] = 'CEP é obrigatório';
$lang['mns_autofill_cep_invalid'] = 'CEP inválido';
$lang['mns_autofill_api_error'] = 'Erro ao conectar com a API';
