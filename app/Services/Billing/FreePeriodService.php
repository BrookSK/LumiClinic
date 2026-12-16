<?php
declare(strict_types=1);

namespace App\Services\Billing;

use App\Core\Container\Container;
use App\Repositories\AuditLogRepository;
use App\Repositories\ClinicSubscriptionRepository;
use App\Repositories\SaasPlanRepository;
use App\Services\Billing\Gateways\AsaasClient;

/**
 * Periodo gratuito concedido pelo Super Admin.
 * A clinica fica com o plano que ja escolheu, nao paga durante o periodo
 * e, ao fim dele, o Asaas cobra o cartao sozinho (a proxima cobranca da assinatura
 * passa a vencer na data de fim do periodo).
 *
 * Toda leitura tolera o banco sem a migration 0178.
 */
final class FreePeriodService
{
    public const UNITS = ['days' => 'Dias', 'months' => 'Meses', 'years' => 'Anos'];
    public const MAX_DURATION = ['days' => 1095, 'months' => 36, 'years' => 3];

    /** Dias de tolerancia depois do vencimento para o cartao ser cobrado e o pagamento confirmado. */
    public const GRACE_DAYS = 3;

    private static ?bool $schemaReady = null;

    public function __construct(private readonly Container $container) {}

    private function pdo(): \PDO
    {
        return $this->container->get(\PDO::class);
    }

    public function schemaReady(): bool
    {
        if (self::$schemaReady === null) {
            try {
                $this->pdo()->query('SELECT free_period_starts_at, free_period_ends_at, free_period_duration_value, free_period_duration_unit FROM clinic_subscriptions LIMIT 0');
                self::$schemaReady = true;
            } catch (\Throwable $e) {
                self::$schemaReady = false;
            }
        }

        return self::$schemaReady;
    }

    /** @return array<string,mixed>|null */
    private function loadRow(int $clinicId): ?array
    {
        if ($clinicId <= 0 || !$this->schemaReady()) {
            return null;
        }

        $stmt = $this->pdo()->prepare('
            SELECT clinic_id, plan_id, status, gateway_provider, asaas_subscription_id,
                   free_period_starts_at, free_period_ends_at, free_period_duration_value, free_period_duration_unit
            FROM clinic_subscriptions
            WHERE clinic_id = :clinic_id
            LIMIT 1
        ');
        $stmt->execute(['clinic_id' => $clinicId]);
        $row = $stmt->fetch(\PDO::FETCH_ASSOC);

        return is_array($row) ? $row : null;
    }

    public static function durationLabel(int $value, string $unit): string
    {
        return PilotDiscountService::durationLabel($value, $unit);
    }

    /** Ultimo dia gratis (Y-m-d) a partir do fim do periodo; '' se invalido. */
    public static function lastFreeDay(string $endsAt): string
    {
        if (trim($endsAt) === '') {
            return '';
        }
        try {
            return (new \DateTimeImmutable($endsAt))->modify('-1 second')->format('Y-m-d');
        } catch (\Throwable $e) {
            return '';
        }
    }

    /** Fim do periodo gratuito ativo (null = nao tem periodo gratuito agora). */
    public function activeEndsAt(int $clinicId): ?\DateTimeImmutable
    {
        try {
            $row = $this->loadRow($clinicId);
        } catch (\Throwable $e) {
            return null;
        }
        if ($row === null || trim((string)($row['free_period_ends_at'] ?? '')) === '') {
            return null;
        }

        try {
            $ends = new \DateTimeImmutable((string)$row['free_period_ends_at']);
        } catch (\Throwable $e) {
            return null;
        }

        return $ends > new \DateTimeImmutable('now') ? $ends : null;
    }

    /**
     * Situacao para a tela do Super Admin e para "Minha assinatura".
     * @return array<string,mixed>
     */
    public function info(int $clinicId): array
    {
        if (!$this->schemaReady()) {
            return ['schema_ready' => false];
        }

        $row = $this->loadRow($clinicId) ?? [];
        $endsRaw = trim((string)($row['free_period_ends_at'] ?? ''));
        $active = false;
        if ($endsRaw !== '') {
            try {
                $active = new \DateTimeImmutable($endsRaw) > new \DateTimeImmutable('now');
            } catch (\Throwable $e) {
                $active = false;
            }
        }

        return [
            'schema_ready' => true,
            'has_record' => $endsRaw !== '',
            'active' => $active,
            'starts_at' => (string)($row['free_period_starts_at'] ?? ''),
            'ends_at' => $endsRaw,
            // ultimo dia sem pagar (o fim e exclusivo: no instante ends_at a cobranca ja vence)
            'last_free_day' => self::lastFreeDay($endsRaw),
            'duration_label' => self::durationLabel((int)($row['free_period_duration_value'] ?? 0), (string)($row['free_period_duration_unit'] ?? '')),
            'has_gateway_subscription' => (string)($row['gateway_provider'] ?? '') === 'asaas' && trim((string)($row['asaas_subscription_id'] ?? '')) !== '',
        ];
    }

    /** Maior mes que pode ser escolhido em "gratis ate o fim de" (a partir do mes atual). */
    public const MAX_MONTHS_AHEAD = 36;

    /**
     * Fim do periodo quando se escolhe "gratis ate o fim de AAAA-MM":
     * o mes inteiro e gratis e a primeira cobranca vence no dia 1o do mes seguinte.
     */
    public static function endsAtForMonth(string $month, ?\DateTimeImmutable $now = null): \DateTimeImmutable
    {
        $month = trim($month);
        if (!preg_match('/^(\d{4})-(\d{2})$/', $month, $m) || (int)$m[2] < 1 || (int)$m[2] > 12) {
            throw new \RuntimeException('Escolha o mês até quando a clínica fica sem pagar.');
        }

        $now = $now ?? new \DateTimeImmutable('now');
        $chosen = new \DateTimeImmutable($m[1] . '-' . $m[2] . '-01 00:00:00');
        $thisMonth = new \DateTimeImmutable($now->format('Y-m-01 00:00:00'));
        if ($chosen < $thisMonth) {
            throw new \RuntimeException('O mês escolhido já passou.');
        }
        if ($chosen > $thisMonth->modify('+' . self::MAX_MONTHS_AHEAD . ' months')) {
            throw new \RuntimeException('Mês muito distante. Máximo: ' . self::MAX_MONTHS_AHEAD . ' meses a partir de agora.');
        }

        return $chosen->modify('+1 month');
    }

    /**
     * Concede o periodo gratuito ate o fim do mes escolhido (AAAA-MM).
     * @return array{ends_at:string,gateway:string}
     */
    public function grantUntilMonth(int $clinicId, string $month, string $ip): array
    {
        if (!$this->schemaReady()) {
            throw new \RuntimeException('O banco ainda não tem as colunas do período gratuito. Abra Servidor → Migrações do banco e execute a pendente (0178).');
        }

        return $this->applyGrant($clinicId, self::endsAtForMonth($month), null, null, $ip);
    }

    /**
     * Concede o periodo gratuito a partir de agora (substitui um periodo anterior).
     * @return array{ends_at:string,gateway:string} gateway: 'ok' | 'none' (sem assinatura no Asaas) | mensagem de erro
     */
    public function grant(int $clinicId, string $durationRaw, string $unit, string $ip): array
    {
        if (!$this->schemaReady()) {
            throw new \RuntimeException('O banco ainda não tem as colunas do período gratuito. Abra Servidor → Migrações do banco e execute a pendente (0178).');
        }
        if (!isset(self::UNITS[$unit])) {
            throw new \RuntimeException('Unidade de duração inválida.');
        }
        $durationRaw = trim($durationRaw);
        if ($durationRaw === '' || !ctype_digit($durationRaw) || (int)$durationRaw <= 0) {
            throw new \RuntimeException('Informe a duração como um número inteiro maior que zero.');
        }
        $duration = (int)$durationRaw;
        if ($duration > self::MAX_DURATION[$unit]) {
            throw new \RuntimeException('Duração muito longa. Máximo: ' . self::durationLabel(self::MAX_DURATION[$unit], $unit) . '.');
        }

        return $this->applyGrant($clinicId, (new \DateTimeImmutable('now'))->modify('+' . $duration . ' ' . $unit), $duration, $unit, $ip);
    }

    /** @return array{ends_at:string,gateway:string} */
    private function applyGrant(int $clinicId, \DateTimeImmutable $endsAt, ?int $duration, ?string $unit, string $ip): array
    {
        $data = (new BillingService($this->container))->getOrCreateClinicSubscription($clinicId);
        $plan = $data['plan'];
        if (!is_array($plan) || (int)($plan['price_cents'] ?? 0) <= 0) {
            throw new \RuntimeException('A clínica está num plano gratuito/teste. Defina antes o plano pago que ela escolheu (em "Alterar plano") e depois conceda o período gratuito.');
        }

        $now = new \DateTimeImmutable('now');
        $accessUntil = $endsAt->modify('+' . self::GRACE_DAYS . ' days');

        $sub = $data['subscription'];
        $currentEnd = null;
        try {
            $currentEnd = trim((string)($sub['current_period_end'] ?? '')) !== '' ? new \DateTimeImmutable((string)$sub['current_period_end']) : null;
        } catch (\Throwable $e) {
            $currentEnd = null;
        }
        // Nao encurta um periodo ja pago. Mas se o periodo atual veio de um periodo gratuito
        // anterior (substituicao), segue o novo: encurtar o gratis encurta o acesso tambem.
        $replacing = $this->activeEndsAt($clinicId) !== null;
        $periodEnd = (!$replacing && $currentEnd !== null && $currentEnd > $accessUntil) ? $currentEnd : $accessUntil;

        $pdo = $this->pdo();
        $pdo->prepare("
            UPDATE clinic_subscriptions
            SET free_period_starts_at = :starts_at,
                free_period_ends_at = :ends_at,
                free_period_duration_value = :duration,
                free_period_duration_unit = :unit,
                status = 'active',
                past_due_since = NULL,
                current_period_start = :period_start,
                current_period_end = :period_end,
                updated_at = NOW()
            WHERE clinic_id = :clinic_id
            LIMIT 1
        ")->execute([
            'starts_at' => $now->format('Y-m-d H:i:s'),
            'ends_at' => $endsAt->format('Y-m-d H:i:s'),
            'duration' => $duration,
            'unit' => $unit,
            'period_start' => $now->format('Y-m-d H:i:s'),
            'period_end' => $periodEnd->format('Y-m-d H:i:s'),
            'clinic_id' => $clinicId,
        ]);

        $gateway = $this->pushNextDueDate($clinicId, $endsAt);

        (new AuditLogRepository($pdo))->log((int)($_SESSION['user_id'] ?? 0) ?: null, null, 'system.billing.free_period_grant', [
            'clinic_id' => $clinicId,
            'duration' => $duration,
            'unit' => $unit,
            'ends_at' => $endsAt->format('Y-m-d H:i:s'),
            'plan_id' => (int)($plan['id'] ?? 0),
            'gateway' => $gateway,
        ], $ip);

        return ['ends_at' => $endsAt->format('Y-m-d H:i:s'), 'gateway' => $gateway];
    }

    /**
     * Encerra o periodo gratuito agora: o Asaas passa a cobrar hoje.
     * @return array{gateway:string}
     */
    public function endNow(int $clinicId, string $ip): array
    {
        if ($this->activeEndsAt($clinicId) === null) {
            throw new \RuntimeException('Esta clínica não está em período gratuito.');
        }

        $now = new \DateTimeImmutable('now');
        $pdo = $this->pdo();
        $pdo->prepare("
            UPDATE clinic_subscriptions
            SET free_period_ends_at = :now,
                current_period_end = :period_end,
                updated_at = NOW()
            WHERE clinic_id = :clinic_id
            LIMIT 1
        ")->execute([
            'now' => $now->format('Y-m-d H:i:s'),
            'period_end' => $now->modify('+' . self::GRACE_DAYS . ' days')->format('Y-m-d H:i:s'),
            'clinic_id' => $clinicId,
        ]);

        $gateway = $this->pushNextDueDate($clinicId, $now);

        (new AuditLogRepository($pdo))->log((int)($_SESSION['user_id'] ?? 0) ?: null, null, 'system.billing.free_period_end', [
            'clinic_id' => $clinicId,
            'gateway' => $gateway,
        ], $ip);

        return ['gateway' => $gateway];
    }

    /**
     * Reenvia ao Asaas as datas do periodo gratuito atual (quando a atualizacao falhou).
     * @return string 'ok' | 'none' | mensagem de erro
     */
    public function resync(int $clinicId, string $ip): string
    {
        $ends = $this->activeEndsAt($clinicId);
        if ($ends === null) {
            throw new \RuntimeException('Esta clínica não está em período gratuito.');
        }

        $gateway = $this->pushNextDueDate($clinicId, $ends);

        (new AuditLogRepository($this->pdo()))->log((int)($_SESSION['user_id'] ?? 0) ?: null, null, 'system.billing.free_period_resync', [
            'clinic_id' => $clinicId,
            'ends_at' => $ends->format('Y-m-d H:i:s'),
            'gateway' => $gateway,
        ], $ip);

        return $gateway;
    }

    /**
     * Joga a proxima cobranca da assinatura no Asaas para $dueAt e exclui TODAS as cobrancas
     * pendentes/vencidas ja geradas: as anteriores seriam cobradas durante o periodo gratuito e,
     * ao encurtar ou trocar o periodo, as geradas para a data antiga ficariam duplicadas.
     * A cobranca da nova data e gerada pelo proprio Asaas a partir do nextDueDate.
     * @return string 'ok' | 'none' | mensagem de erro
     */
    private function pushNextDueDate(int $clinicId, \DateTimeImmutable $dueAt): string
    {
        $sub = (new ClinicSubscriptionRepository($this->pdo()))->findByClinicId($clinicId);
        $asaasSubId = $sub !== null ? trim((string)($sub['asaas_subscription_id'] ?? '')) : '';
        if ($sub === null || (string)($sub['gateway_provider'] ?? '') !== 'asaas' || $asaasSubId === '') {
            return 'none';
        }

        $dueDate = $dueAt->format('Y-m-d');
        $client = new AsaasClient($this->container);

        try {
            foreach ($client->listPaymentsBySubscription($asaasSubId, 100) as $p) {
                $status = strtoupper((string)($p['status'] ?? ''));
                $pDue = (string)($p['dueDate'] ?? '');
                $pId = (string)($p['id'] ?? '');
                if ($pId !== '' && in_array($status, ['PENDING', 'OVERDUE'], true) && $pDue !== '') {
                    $client->deletePayment($pId);
                }
            }

            $client->updateSubscriptionNextDueDate($asaasSubId, $dueDate);
            return 'ok';
        } catch (\Throwable $e) {
            error_log('[LumiClinic] Free period gateway update failed for clinic ' . $clinicId . ': ' . $e->getMessage());
            return $e->getMessage();
        }
    }

    /**
     * Vencimento da primeira cobranca ao CRIAR a assinatura no Asaas (cartao cadastrado durante o periodo gratuito).
     * null = sem periodo gratuito, segue o padrao do Asaas.
     */
    public function nextDueDateForNewSubscription(int $clinicId): ?string
    {
        $ends = $this->activeEndsAt($clinicId);
        return $ends !== null ? $ends->format('Y-m-d') : null;
    }

    /**
     * Preco que sera cobrado ao fim do periodo (ja com desconto piloto, se houver).
     * @param array<string,mixed>|null $plan
     */
    public function chargeAfterCents(int $clinicId, ?array $plan): int
    {
        if ($plan === null) {
            return 0;
        }
        $planId = (int)($plan['id'] ?? 0);
        $fresh = $planId > 0 ? (new SaasPlanRepository($this->pdo()))->findById($planId) : null;

        return (new PilotProgramService($this->container))->effectivePriceCents($clinicId, $fresh ?? $plan);
    }
}
