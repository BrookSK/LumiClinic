<?php

declare(strict_types=1);

namespace App\Services\Billing\Gateways;

use App\Core\Container\Container;
use App\Services\System\SystemSettingsService;
use App\Services\Http\HttpClient;

final class AsaasClient
{
    public function __construct(private readonly Container $container) {}

    /** @return array<string,mixed> */
    public function createCustomer(string $name, ?string $email = null, ?string $cpfCnpj = null, ?string $phone = null, ?string $postalCode = null, ?string $addressNumber = null): array
    {
        $cfg = $this->container->get('config');
        $settings = new SystemSettingsService($this->container);
        $baseUrl = $settings->getText('billing.asaas.base_url') ?? (string)($cfg['billing']['asaas']['base_url'] ?? '');
        $apiKey = $settings->getText('billing.asaas.api_key') ?? (string)($cfg['billing']['asaas']['api_key'] ?? '');
        $baseUrl = rtrim((string)$baseUrl, '/');

        if ($baseUrl === '' || $apiKey === '') {
            throw new \RuntimeException('Asaas não configurado. Verifique Base URL e API Key em Configurações → Assinatura.');
        }

        $payload = ['name' => $name];
        if ($email !== null && trim($email) !== '') {
            $payload['email'] = $email;
        }
        if ($cpfCnpj !== null && trim($cpfCnpj) !== '') {
            $payload['cpfCnpj'] = preg_replace('/\D+/', '', $cpfCnpj);
        }
        if ($phone !== null && trim($phone) !== '') {
            $payload['mobilePhone'] = preg_replace('/\D+/', '', $phone);
        }
        if ($postalCode !== null && trim($postalCode) !== '') {
            $payload['postalCode'] = preg_replace('/\D+/', '', $postalCode);
        }
        if ($addressNumber !== null && trim($addressNumber) !== '') {
            $payload['addressNumber'] = $addressNumber;
        }

        $http = new HttpClient();
        $resp = $http->request('POST', $baseUrl . '/customers', [
            'access_token' => $apiKey,
        ], $payload);

        if ($resp['status'] < 200 || $resp['status'] >= 300) {
            $msg = 'Falha ao criar customer no Asaas.';

            // Try to extract error details from JSON response
            $jsonResp = $resp['json'];
            if ($jsonResp === null && !empty($resp['body'])) {
                $jsonResp = json_decode((string)$resp['body'], true);
            }

            if (is_array($jsonResp) && isset($jsonResp['errors']) && is_array($jsonResp['errors'])) {
                $parts = [];
                foreach ($jsonResp['errors'] as $e) {
                    if (is_array($e)) {
                        $desc = trim((string)($e['description'] ?? ''));
                        $code = trim((string)($e['code'] ?? ''));
                        if ($desc !== '') {
                            $parts[] = $desc;
                        } elseif ($code !== '') {
                            $parts[] = $code;
                        }
                    }
                }
                if ($parts !== []) {
                    $msg .= ' ' . implode(' | ', array_slice($parts, 0, 4));
                }
            } elseif (!empty($resp['body'])) {
                $bodySnippet = mb_substr(trim((string)$resp['body']), 0, 200, 'UTF-8');
                if ($bodySnippet !== '') {
                    $msg .= ' (HTTP ' . $resp['status'] . ': ' . $bodySnippet . ')';
                }
            }

            throw new \RuntimeException($msg);
        }

        $json = $resp['json'];
        if (!is_array($json)) {
            throw new \RuntimeException('Resposta inválida do Asaas.');
        }

        return $json;
    }

    /** @return array<string,mixed> */
    /** @param string|null $nextDueDate vencimento da primeira cobranca (Y-m-d); usado no periodo gratuito */
    public function createSubscription(string $customerId, float $value, string $billingType = 'BOLETO', ?string $description = null, ?array $card = null, ?string $nextDueDate = null): array
    {
        $cfg = $this->container->get('config');
        $settings = new SystemSettingsService($this->container);
        $baseUrl = $settings->getText('billing.asaas.base_url') ?? (string)($cfg['billing']['asaas']['base_url'] ?? '');
        $apiKey = $settings->getText('billing.asaas.api_key') ?? (string)($cfg['billing']['asaas']['api_key'] ?? '');
        $baseUrl = rtrim((string)$baseUrl, '/');

        if ($baseUrl === '' || $apiKey === '') {
            throw new \RuntimeException('Asaas não configurado (ASAAS_BASE_URL/ASAAS_API_KEY).');
        }

        $payload = [
            'customer' => $customerId,
            'billingType' => $billingType,
            'value' => $value,
            'cycle' => 'MONTHLY',
        ];
        if ($nextDueDate !== null && preg_match('/^\d{4}-\d{2}-\d{2}$/', $nextDueDate)) {
            $payload['nextDueDate'] = $nextDueDate;
        }
        if ($description !== null && trim($description) !== '') {
            $payload['description'] = $description;
        }

        // Attach credit card data if provided (required for CREDIT_CARD billing type)
        if ($card !== null && !empty($card['cc_number'])) {
            $payload['creditCard'] = [
                'holderName' => trim((string)($card['cc_holder'] ?? '')),
                'number' => preg_replace('/\D+/', '', (string)($card['cc_number'] ?? '')),
                'expiryMonth' => preg_replace('/\D+/', '', (string)($card['cc_exp_month'] ?? '')),
                'expiryYear' => preg_replace('/\D+/', '', (string)($card['cc_exp_year'] ?? '')),
                'ccv' => preg_replace('/\D+/', '', (string)($card['cc_cvv'] ?? '')),
            ];
            $payload['creditCardHolderInfo'] = [
                'name' => trim((string)($card['cc_holder'] ?? '')),
                'email' => trim((string)($card['email'] ?? '')),
                'cpfCnpj' => preg_replace('/\D+/', '', (string)($card['cpf'] ?? '')),
                'postalCode' => preg_replace('/\D+/', '', (string)($card['postal_code'] ?? '')),
                'addressNumber' => trim((string)($card['address_number'] ?? '')),
                'phone' => !empty($card['phone']) ? preg_replace('/\D+/', '', (string)$card['phone']) : null,
                'mobilePhone' => !empty($card['mobile']) ? preg_replace('/\D+/', '', (string)$card['mobile']) : null,
            ];
            if (!empty($card['remote_ip'])) {
                $payload['remoteIp'] = $card['remote_ip'];
            }
        }

        $http = new HttpClient();
        $resp = $http->request('POST', $baseUrl . '/subscriptions', [
            'access_token' => $apiKey,
        ], $payload);

        if ($resp['status'] < 200 || $resp['status'] >= 300) {
            $msg = 'Falha ao criar assinatura no Asaas.';
            if (is_array($resp['json']) && isset($resp['json']['errors']) && is_array($resp['json']['errors'])) {
                $parts = [];
                foreach ($resp['json']['errors'] as $e) {
                    if (is_array($e)) {
                        $desc = trim((string)($e['description'] ?? ''));
                        $code = trim((string)($e['code'] ?? ''));
                        if ($desc !== '') {
                            $parts[] = $desc;
                        } elseif ($code !== '') {
                            $parts[] = $code;
                        }
                    }
                }
                if ($parts !== []) {
                    $msg .= ' ' . implode(' | ', array_slice($parts, 0, 4));
                }
            }
            throw new \RuntimeException($msg);
        }

        $json = $resp['json'];
        if (!is_array($json)) {
            throw new \RuntimeException('Resposta inválida do Asaas.');
        }

        return $json;
    }

    /** @return list<array<string,mixed>> */
    public function listPaymentsBySubscription(string $subscriptionId, int $limit = 50): array
    {
        $subscriptionId = trim($subscriptionId);
        if ($subscriptionId === '') {
            return [];
        }

        $cfg = $this->container->get('config');
        $settings = new SystemSettingsService($this->container);
        $baseUrl = $settings->getText('billing.asaas.base_url') ?? (string)($cfg['billing']['asaas']['base_url'] ?? '');
        $apiKey = $settings->getText('billing.asaas.api_key') ?? (string)($cfg['billing']['asaas']['api_key'] ?? '');
        $baseUrl = rtrim((string)$baseUrl, '/');

        if ($baseUrl === '' || $apiKey === '') {
            throw new \RuntimeException('Asaas não configurado (ASAAS_BASE_URL/ASAAS_API_KEY).');
        }

        $limit = max(1, min(100, $limit));
        $url = $baseUrl . '/payments?subscription=' . urlencode($subscriptionId) . '&limit=' . $limit;

        $http = new HttpClient();
        $resp = $http->request('GET', $url, [
            'access_token' => $apiKey,
        ]);

        if ($resp['status'] < 200 || $resp['status'] >= 300) {
            return [];
        }

        $json = $resp['json'];
        if (!is_array($json)) {
            return [];
        }

        $data = $json['data'] ?? null;
        if (!is_array($data)) {
            return [];
        }

        /** @var list<array<string,mixed>> */
        return array_values(array_filter($data, 'is_array'));
    }

    /** @return array<string,mixed> */
    /**
     * @param bool $updatePendingPayments true = o Asaas tambem atualiza as cobrancas ja geradas e ainda pendentes
     */
    public function updateSubscriptionValue(string $subscriptionId, float $value, bool $updatePendingPayments = false): array
    {
        $subscriptionId = trim($subscriptionId);
        if ($subscriptionId === '') {
            throw new \RuntimeException('Assinatura inválida.');
        }

        $cfg = $this->container->get('config');
        $settings = new SystemSettingsService($this->container);
        $baseUrl = $settings->getText('billing.asaas.base_url') ?? (string)($cfg['billing']['asaas']['base_url'] ?? '');
        $apiKey = $settings->getText('billing.asaas.api_key') ?? (string)($cfg['billing']['asaas']['api_key'] ?? '');
        $baseUrl = rtrim((string)$baseUrl, '/');

        if ($baseUrl === '' || $apiKey === '') {
            throw new \RuntimeException('Asaas não configurado (ASAAS_BASE_URL/ASAAS_API_KEY).');
        }

        $http = new HttpClient();
        $body = ['value' => $value];
        if ($updatePendingPayments) {
            $body['updatePendingPayments'] = true;
        }

        $resp = $http->request('PUT', $baseUrl . '/subscriptions/' . urlencode($subscriptionId), [
            'access_token' => $apiKey,
        ], $body);

        if ($resp['status'] < 200 || $resp['status'] >= 300) {
            throw new \RuntimeException('Falha ao atualizar assinatura no Asaas.');
        }

        $json = $resp['json'];
        if (!is_array($json)) {
            throw new \RuntimeException('Resposta inválida do Asaas.');
        }

        return $json;
    }

    public function cancelSubscription(string $subscriptionId): void
    {
        $subscriptionId = trim($subscriptionId);
        if ($subscriptionId === '') {
            throw new \RuntimeException('Assinatura inválida.');
        }

        $cfg = $this->container->get('config');
        $settings = new SystemSettingsService($this->container);
        $baseUrl = $settings->getText('billing.asaas.base_url') ?? (string)($cfg['billing']['asaas']['base_url'] ?? '');
        $apiKey = $settings->getText('billing.asaas.api_key') ?? (string)($cfg['billing']['asaas']['api_key'] ?? '');
        $baseUrl = rtrim((string)$baseUrl, '/');

        if ($baseUrl === '' || $apiKey === '') {
            throw new \RuntimeException('Asaas não configurado (ASAAS_BASE_URL/ASAAS_API_KEY).');
        }

        $http = new HttpClient();
        $resp = $http->request('DELETE', $baseUrl . '/subscriptions/' . urlencode($subscriptionId), [
            'access_token' => $apiKey,
        ]);

        if ($resp['status'] < 200 || $resp['status'] >= 300) {
            throw new \RuntimeException('Falha ao cancelar assinatura no Asaas.');
        }
    }

    /** @param array<string,mixed> $payload @return array<string,mixed> */
    public function createPayment(array $payload): array
    {
        $cfg = $this->container->get('config');
        $settings = new SystemSettingsService($this->container);
        $baseUrl = $settings->getText('billing.asaas.base_url') ?? (string)($cfg['billing']['asaas']['base_url'] ?? '');
        $apiKey = $settings->getText('billing.asaas.api_key') ?? (string)($cfg['billing']['asaas']['api_key'] ?? '');
        $baseUrl = rtrim((string)$baseUrl, '/');

        if ($baseUrl === '' || $apiKey === '') {
            throw new \RuntimeException('Asaas não configurado (ASAAS_BASE_URL/ASAAS_API_KEY).');
        }

        $http = new HttpClient();
        $resp = $http->request('POST', $baseUrl . '/payments', [
            'access_token' => $apiKey,
        ], $payload);

        if ($resp['status'] < 200 || $resp['status'] >= 300) {
            $msg = 'Falha ao criar cobrança no Asaas.';
            if (is_array($resp['json']) && isset($resp['json']['errors']) && is_array($resp['json']['errors'])) {
                $msg .= ' (verifique dados do cartão)';
            }
            throw new \RuntimeException($msg);
        }

        $json = $resp['json'];
        if (!is_array($json)) {
            throw new \RuntimeException('Resposta inválida do Asaas.');
        }

        return $json;
    }

    /** @return array{0:string,1:string} [baseUrl, apiKey] */
    private function credentials(): array
    {
        $cfg = $this->container->get('config');
        $settings = new SystemSettingsService($this->container);
        $baseUrl = $settings->getText('billing.asaas.base_url') ?? (string)($cfg['billing']['asaas']['base_url'] ?? '');
        $apiKey = $settings->getText('billing.asaas.api_key') ?? (string)($cfg['billing']['asaas']['api_key'] ?? '');
        $baseUrl = rtrim((string)$baseUrl, '/');

        if ($baseUrl === '' || $apiKey === '') {
            throw new \RuntimeException('Asaas não configurado (ASAAS_BASE_URL/ASAAS_API_KEY).');
        }

        return [$baseUrl, $apiKey];
    }

    /**
     * Muda o vencimento da proxima cobranca que a assinatura ainda vai gerar (Y-m-d).
     * Cobrancas ja geradas nao mudam (ver deletePayment).
     */
    public function updateSubscriptionNextDueDate(string $subscriptionId, string $nextDueDate): array
    {
        $subscriptionId = trim($subscriptionId);
        if ($subscriptionId === '' || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $nextDueDate)) {
            throw new \RuntimeException('Parâmetros inválidos.');
        }

        [$baseUrl, $apiKey] = $this->credentials();
        $resp = (new HttpClient())->request('PUT', $baseUrl . '/subscriptions/' . urlencode($subscriptionId), [
            'access_token' => $apiKey,
        ], ['nextDueDate' => $nextDueDate]);

        if ($resp['status'] < 200 || $resp['status'] >= 300) {
            throw new \RuntimeException('Falha ao alterar o vencimento da assinatura ' . $subscriptionId . ' no Asaas. ' . self::errorDetail($resp, 'Assinatura'));
        }

        return is_array($resp['json']) ? $resp['json'] : [];
    }

    /**
     * Motivo legivel de uma resposta de erro do Asaas (codigo HTTP + descricao dos erros).
     * @param array{status:int,body:string,json:mixed} $resp
     */
    public static function errorDetail(array $resp, string $what = 'Registro'): string
    {
        $status = (int)($resp['status'] ?? 0);
        $json = $resp['json'] ?? null;
        if (!is_array($json)) {
            $decoded = json_decode((string)($resp['body'] ?? ''), true);
            $json = is_array($decoded) ? $decoded : null;
        }

        $parts = [];
        if (is_array($json) && isset($json['errors']) && is_array($json['errors'])) {
            foreach (array_slice($json['errors'], 0, 3) as $err) {
                if (!is_array($err)) {
                    continue;
                }
                $desc = trim((string)($err['description'] ?? ''));
                $code = trim((string)($err['code'] ?? ''));
                $parts[] = $desc !== '' ? $desc . ($code !== '' ? ' (' . $code . ')' : '') : $code;
            }
        }
        $parts = array_values(array_filter($parts, fn ($p) => $p !== ''));

        if ($parts === []) {
            if ($status === 404) {
                $parts[] = $what . ' não encontrada no Asaas. Pode ter sido removida lá ou ter sido criada no outro ambiente (sandbox x produção) do que está ativo em Configurações → Assinatura';
            } elseif ($status === 401 || $status === 403) {
                $parts[] = 'Chave de API do Asaas recusada';
            } else {
                $body = trim(preg_replace('/\s+/', ' ', strip_tags((string)($resp['body'] ?? ''))));
                $parts[] = $body !== '' ? mb_substr($body, 0, 200) : 'sem descrição na resposta';
            }
        }

        return 'Resposta do Asaas (HTTP ' . $status . '): ' . implode(' | ', $parts) . '.';
    }

    /** Exclui uma cobranca ainda nao paga. */
    public function deletePayment(string $paymentId): void
    {
        $paymentId = trim($paymentId);
        if ($paymentId === '') {
            throw new \RuntimeException('Cobrança inválida.');
        }

        [$baseUrl, $apiKey] = $this->credentials();
        $resp = (new HttpClient())->request('DELETE', $baseUrl . '/payments/' . urlencode($paymentId), [
            'access_token' => $apiKey,
        ]);

        if ($resp['status'] < 200 || $resp['status'] >= 300) {
            throw new \RuntimeException('Falha ao excluir a cobrança ' . $paymentId . ' no Asaas. ' . self::errorDetail($resp, 'Cobrança'));
        }
    }

    /** @param array<string,mixed> $payload @return array<string,mixed> */
    public function updateSubscriptionCreditCard(string $subscriptionId, array $payload): array
    {
        $subscriptionId = trim($subscriptionId);
        if ($subscriptionId === '') {
            throw new \RuntimeException('Assinatura inválida.');
        }

        $cfg = $this->container->get('config');
        $settings = new SystemSettingsService($this->container);
        $baseUrl = $settings->getText('billing.asaas.base_url') ?? (string)($cfg['billing']['asaas']['base_url'] ?? '');
        $apiKey = $settings->getText('billing.asaas.api_key') ?? (string)($cfg['billing']['asaas']['api_key'] ?? '');
        $baseUrl = rtrim((string)$baseUrl, '/');

        if ($baseUrl === '' || $apiKey === '') {
            throw new \RuntimeException('Asaas não configurado (ASAAS_BASE_URL/ASAAS_API_KEY).');
        }

        $http = new HttpClient();
        $resp = $http->request('PUT', $baseUrl . '/subscriptions/' . urlencode($subscriptionId) . '/creditCard', [
            'access_token' => $apiKey,
        ], $payload);

        if ($resp['status'] < 200 || $resp['status'] >= 300) {
            throw new \RuntimeException('Falha ao atualizar cartão da assinatura no Asaas.');
        }

        $json = $resp['json'];
        if (!is_array($json)) {
            throw new \RuntimeException('Resposta inválida do Asaas.');
        }

        return $json;
    }
}
