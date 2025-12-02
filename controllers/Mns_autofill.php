<?php

declare(strict_types=1);

defined('BASEPATH') or exit('No direct script access allowed');

class Mns_autofill extends AdminController
{
    private const RECEITAWS_API_URL = 'https://receitaws.com.br/v1/cnpj/';
    private const VIACEP_API_URL = 'https://viacep.com.br/ws/';

    public function __construct()
    {
        parent::__construct();
        $this->load->helper('mns_autofill/mns_autofill');
    }

    /**
     * Settings page
     */
    public function settings(): void
    {
        if (!is_admin()) {
            access_denied('MNS AutoFill Settings');
        }

        if ($this->input->post()) {
            $this->saveSettings();
        }

        $data = [
            'title' => _l('mns_autofill_settings'),
            'settings' => $this->getSettings(),
        ];

        $this->load->view('settings', $data);
    }

    /**
     * Consult CNPJ via API
     */
    public function consultar_cnpj(): void
    {
        if (!$this->input->is_ajax_request()) {
            show_404();
        }

        $cnpj = $this->input->post('cnpj');

        if (empty($cnpj)) {
            $this->outputJson([
                'success' => false,
                'message' => _l('mns_autofill_cnpj_required'),
            ]);
            return;
        }

        $cnpj = preg_replace('/\D/', '', $cnpj);

        if (strlen($cnpj) !== 14) {
            $this->outputJson([
                'success' => false,
                'message' => _l('mns_autofill_cnpj_invalid'),
            ]);
            return;
        }

        $result = $this->fetchCnpjData($cnpj);

        $this->outputJson($result);
    }

    /**
     * Consult CEP via API
     */
    public function consultar_cep(): void
    {
        if (!$this->input->is_ajax_request()) {
            show_404();
        }

        $cep = $this->input->post('cep');

        if (empty($cep)) {
            $this->outputJson([
                'success' => false,
                'message' => _l('mns_autofill_cep_required'),
            ]);
            return;
        }

        $cep = preg_replace('/\D/', '', $cep);

        if (strlen($cep) !== 8) {
            $this->outputJson([
                'success' => false,
                'message' => _l('mns_autofill_cep_invalid'),
            ]);
            return;
        }

        $result = $this->fetchCepData($cep);

        $this->outputJson($result);
    }

    /**
     * Fetch CNPJ data from ReceitaWS
     */
    private function fetchCnpjData(string $cnpj): array
    {
        $url = self::RECEITAWS_API_URL . $cnpj;

        $response = $this->makeHttpRequest($url);

        if ($response === null) {
            return [
                'success' => false,
                'message' => _l('mns_autofill_api_error'),
            ];
        }

        $data = json_decode($response, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            return [
                'success' => false,
                'message' => _l('mns_autofill_api_error'),
            ];
        }

        if (isset($data['status']) && $data['status'] === 'ERROR') {
            return [
                'success' => false,
                'message' => $data['message'] ?? _l('mns_autofill_cnpj_not_found'),
            ];
        }

        $phone = $data['telefone'] ?? '';
        if (!empty($phone)) {
            $phone = preg_replace('/[^\d\s\-\(\)\/]/', '', $phone);
            $phone = trim(explode('/', $phone)[0]);
        }

        $address = trim($data['logradouro'] ?? '');
        $number = trim($data['numero'] ?? '');
        $complement = trim($data['complemento'] ?? '');

        if (!empty($number)) {
            $address .= ', ' . $number;
        }
        if (!empty($complement)) {
            $address .= ' - ' . $complement;
        }

        return [
            'success' => true,
            'data' => [
                'company' => $data['nome'] ?? '',
                'fantasia' => $data['fantasia'] ?? '',
                'address' => $address,
                'number' => $number,
                'complement' => $complement,
                'bairro' => $data['bairro'] ?? '',
                'city' => $data['municipio'] ?? '',
                'state' => $data['uf'] ?? '',
                'zip' => preg_replace('/\D/', '', $data['cep'] ?? ''),
                'phonenumber' => $phone,
                'email' => $data['email'] ?? '',
                'situacao' => $data['situacao'] ?? '',
                'abertura' => $data['abertura'] ?? '',
                'natureza_juridica' => $data['natureza_juridica'] ?? '',
                'atividade_principal' => $data['atividade_principal'][0]['text'] ?? '',
                'capital_social' => $data['capital_social'] ?? '',
            ],
        ];
    }

    /**
     * Fetch CEP data from ViaCEP
     */
    private function fetchCepData(string $cep): array
    {
        $url = self::VIACEP_API_URL . $cep . '/json/';

        $response = $this->makeHttpRequest($url);

        if ($response === null) {
            return [
                'success' => false,
                'message' => _l('mns_autofill_api_error'),
            ];
        }

        $data = json_decode($response, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            return [
                'success' => false,
                'message' => _l('mns_autofill_api_error'),
            ];
        }

        if (isset($data['erro']) && $data['erro'] === true) {
            return [
                'success' => false,
                'message' => _l('mns_autofill_cep_not_found'),
            ];
        }

        return [
            'success' => true,
            'data' => [
                'address' => $data['logradouro'] ?? '',
                'bairro' => $data['bairro'] ?? '',
                'city' => $data['localidade'] ?? '',
                'state' => $data['uf'] ?? '',
                'complement' => $data['complemento'] ?? '',
                'ibge' => $data['ibge'] ?? '',
                'ddd' => $data['ddd'] ?? '',
            ],
        ];
    }

    /**
     * Make HTTP request
     */
    private function makeHttpRequest(string $url): ?string
    {
        $ch = curl_init();

        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_USERAGENT => 'PerfexCRM-MNS-AutoFill/1.0',
            CURLOPT_HTTPHEADER => [
                'Accept: application/json',
            ],
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);

        curl_close($ch);

        if ($error || $httpCode >= 400) {
            log_activity('MNS AutoFill: Erro na requisição HTTP - ' . ($error ?: "HTTP {$httpCode}"));
            return null;
        }

        return $response !== false ? $response : null;
    }

    /**
     * Save settings
     */
    private function saveSettings(): void
    {
        $settings = [
            'mns_autofill_enable_cnpj',
            'mns_autofill_enable_cep',
            'mns_autofill_auto_fill_on_blur',
            'mns_autofill_show_loading',
            'mns_autofill_enable_customer_portal',
        ];

        foreach ($settings as $setting) {
            $value = $this->input->post($setting) === '1' ? '1' : '0';
            update_option($setting, $value);
        }

        set_alert('success', _l('settings_updated'));
        redirect(admin_url('mns_autofill/settings'));
    }

    /**
     * Get current settings
     */
    private function getSettings(): array
    {
        return [
            'enable_cnpj' => get_option('mns_autofill_enable_cnpj'),
            'enable_cep' => get_option('mns_autofill_enable_cep'),
            'auto_fill_on_blur' => get_option('mns_autofill_auto_fill_on_blur'),
            'show_loading' => get_option('mns_autofill_show_loading'),
            'enable_customer_portal' => get_option('mns_autofill_enable_customer_portal'),
        ];
    }

    /**
     * Output JSON response
     */
    private function outputJson(array $data): void
    {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data);
        exit;
    }
}
