<?php
$title = 'Admin - Assinatura';
$csrf = $_SESSION['_csrf'] ?? '';
$row = $row ?? [];
$plans = $plans ?? [];
$free = isset($free) && is_array($free) ? $free : ['schema_ready' => false];
$ok = isset($ok) ? (string)$ok : '';
$error = isset($error) ? (string)$error : '';

$statusLabel = ['trial'=>'Teste','active'=>'Ativa','past_due'=>'Em atraso','canceled'=>'Cancelada','suspended'=>'Suspensa',''=>'—'];
$statusColor = ['trial'=>'#eeb810','active'=>'#16a34a','past_due'=>'#b5841e','canceled'=>'#b91c1c','suspended'=>'#6b7280',''=>'#6b7280'];
$gatewayLabel = ['asaas'=>'Asaas','mercadopago'=>'Mercado Pago',''=>'—'];

$planLabel = [];
foreach ($plans as $p) {
    $name = trim((string)($p['name'] ?? ''));
    $code = trim((string)($p['code'] ?? ''));
    $planLabel[(int)($p['id'] ?? 0)] = $name !== '' ? $name : $code;
}

$fmt = function ($v, string $f = 'd/m/Y H:i'): string {
    $s = trim((string)($v ?? ''));
    if ($s === '') return '—';
    try { return (new \DateTimeImmutable($s))->format($f); } catch (\Throwable $e) { return $s; }
};

$subStatus = (string)($row['subscription_status'] ?? '');
$stLbl = $statusLabel[$subStatus] ?? $subStatus;
$stClr = $statusColor[$subStatus] ?? '#6b7280';
$gateway = (string)($row['gateway_provider'] ?? '');
$gwLbl = $gatewayLabel[$gateway] ?? ($gateway !== '' ? $gateway : '—');
$planName = trim((string)($row['plan_name'] ?? $row['plan_code'] ?? ''));
$curPlanId = (int)($row['plan_id'] ?? 0);

$price = '—';
if (isset($row['plan_price_cents']) && $row['plan_price_cents'] !== null) {
    $price = 'R$ ' . number_format(max(0, (int)$row['plan_price_cents']) / 100, 2, ',', '.');
}

ob_start();
?>

<a href="/sys/billing" style="display:inline-flex;align-items:center;gap:6px;color:rgba(31,41,55,.60);font-weight:650;font-size:13px;text-decoration:none;margin-bottom:16px;">
    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="m15 18-6-6 6-6"/></svg>
    Voltar para assinaturas
</a>

<?php if ($ok !== ''): ?>
    <div class="lc-alert lc-alert--success" style="margin-bottom:14px;"><?= htmlspecialchars($ok, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>
<?php if ($error !== ''): ?>
    <div class="lc-alert lc-alert--danger" style="margin-bottom:14px;"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>

<!-- Header -->
<div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:18px;">
    <div style="font-weight:850;font-size:20px;color:rgba(31,41,55,.96);"><?= htmlspecialchars((string)($row['name'] ?? ''), ENT_QUOTES, 'UTF-8') ?></div>
    <?php $ownerEmail = trim((string)($row['owner_email'] ?? '')); if ($ownerEmail !== ''): ?>
    <span style="font-size:12px;color:rgba(31,41,55,.50);">📧 <?= htmlspecialchars($ownerEmail, ENT_QUOTES, 'UTF-8') ?></span>
    <?php endif; ?>
    <span style="display:inline-flex;padding:3px 8px;border-radius:999px;font-size:11px;font-weight:700;background:<?= $stClr ?>18;color:<?= $stClr ?>;border:1px solid <?= $stClr ?>30"><?= htmlspecialchars($stLbl, ENT_QUOTES, 'UTF-8') ?></span>
</div>

<!-- Resumo -->
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;margin-bottom:18px;">
    <div style="padding:16px;border-radius:14px;border:1px solid rgba(17,24,39,.08);background:var(--lc-surface);box-shadow:0 4px 16px rgba(17,24,39,.06);">
        <div style="font-size:12px;color:rgba(31,41,55,.45);font-weight:600;">Plano</div>
        <div style="font-weight:800;font-size:16px;margin-top:4px;"><?= htmlspecialchars($planName !== '' ? $planName : '—', ENT_QUOTES, 'UTF-8') ?></div>
        <div style="font-size:12px;color:rgba(31,41,55,.45);margin-top:2px;"><?= htmlspecialchars($price, ENT_QUOTES, 'UTF-8') ?>/mês</div>
    </div>
    <div style="padding:16px;border-radius:14px;border:1px solid rgba(17,24,39,.08);background:var(--lc-surface);box-shadow:0 4px 16px rgba(17,24,39,.06);">
        <div style="font-size:12px;color:rgba(31,41,55,.45);font-weight:600;">Gateway</div>
        <div style="font-weight:800;font-size:16px;margin-top:4px;"><?= htmlspecialchars($gwLbl, ENT_QUOTES, 'UTF-8') ?></div>
    </div>
    <div style="padding:16px;border-radius:14px;border:1px solid rgba(17,24,39,.08);background:var(--lc-surface);box-shadow:0 4px 16px rgba(17,24,39,.06);">
        <div style="font-size:12px;color:rgba(31,41,55,.45);font-weight:600;">Período atual</div>
        <div style="font-weight:700;font-size:13px;margin-top:4px;"><?= htmlspecialchars($fmt($row['current_period_start'] ?? null, 'd/m/Y'), ENT_QUOTES, 'UTF-8') ?></div>
        <div style="font-size:12px;color:rgba(31,41,55,.45);">até <?= htmlspecialchars($fmt($row['current_period_end'] ?? null, 'd/m/Y'), ENT_QUOTES, 'UTF-8') ?></div>
    </div>
    <div style="padding:16px;border-radius:14px;border:1px solid rgba(17,24,39,.08);background:var(--lc-surface);box-shadow:0 4px 16px rgba(17,24,39,.06);">
        <div style="font-size:12px;color:rgba(31,41,55,.45);font-weight:600;">Teste até</div>
        <div style="font-weight:700;font-size:13px;margin-top:4px;"><?= htmlspecialchars($fmt($row['trial_ends_at'] ?? null, 'd/m/Y'), ENT_QUOTES, 'UTF-8') ?></div>
    </div>
</div>

<!-- Ações -->
<div style="padding:18px;border-radius:14px;border:1px solid rgba(17,24,39,.08);background:var(--lc-surface);box-shadow:0 4px 16px rgba(17,24,39,.06);margin-bottom:16px;">
    <div style="font-weight:750;font-size:14px;color:rgba(31,41,55,.90);margin-bottom:14px;">Gerenciar</div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:14px;">
        <form method="post" action="/sys/billing/set-plan" style="margin:0;">
            <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8') ?>" />
            <input type="hidden" name="clinic_id" value="<?= (int)($row['id'] ?? 0) ?>" />
            <div class="lc-field">
                <label class="lc-label">Alterar plano</label>
                <select class="lc-select" name="plan_id" required>
                    <?php foreach ($plans as $p): ?>
                        <option value="<?= (int)$p['id'] ?>" <?= ((int)$p['id'] === $curPlanId) ? 'selected' : '' ?>><?= htmlspecialchars($planLabel[(int)$p['id']] ?? '', ENT_QUOTES, 'UTF-8') ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button class="lc-btn lc-btn--secondary lc-btn--sm" type="submit" style="margin-top:8px;">Salvar plano</button>
        </form>

        <form method="post" action="/sys/billing/set-status" style="margin:0;">
            <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8') ?>" />
            <input type="hidden" name="clinic_id" value="<?= (int)($row['id'] ?? 0) ?>" />
            <div class="lc-field">
                <label class="lc-label">Alterar status</label>
                <select class="lc-select" name="status" required>
                    <?php foreach ($statusLabel as $k=>$v): if ($k === '') continue; ?>
                        <option value="<?= htmlspecialchars($k, ENT_QUOTES, 'UTF-8') ?>" <?= $subStatus === $k ? 'selected' : '' ?>><?= htmlspecialchars($v, ENT_QUOTES, 'UTF-8') ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button class="lc-btn lc-btn--secondary lc-btn--sm" type="submit" style="margin-top:8px;">Salvar status</button>
        </form>
    </div>

    <div style="display:flex;gap:10px;flex-wrap:wrap;">
        <form method="post" action="/sys/billing/grant-month" style="margin:0;" onsubmit="return confirm('Conceder +1 mês de acesso?');">
            <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8') ?>" />
            <input type="hidden" name="clinic_id" value="<?= (int)($row['id'] ?? 0) ?>" />
            <button class="lc-btn lc-btn--primary lc-btn--sm" type="submit">Conceder +1 mês</button>
        </form>
        <form method="post" action="/sys/billing/ensure-gateway" style="margin:0;" onsubmit="return confirm('Criar/atualizar cobrança no gateway?');">
            <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8') ?>" />
            <input type="hidden" name="clinic_id" value="<?= (int)($row['id'] ?? 0) ?>" />
            <button class="lc-btn lc-btn--secondary lc-btn--sm" type="submit">Sincronizar gateway</button>
        </form>
    </div>
</div>

<!-- Período gratuito -->
<?php $clinicIdFp = (int)($row['id'] ?? 0); $planIsPaid = (int)($row['plan_price_cents'] ?? 0) > 0; ?>
<style>
.fp-grid{display:grid;grid-template-columns:140px 160px auto;gap:10px;align-items:end}
@media(max-width:560px){.fp-grid{grid-template-columns:1fr 1fr}.fp-grid .fp-btn{grid-column:1 / -1}}
</style>
<div style="padding:18px;border-radius:14px;border:1px solid <?= !empty($free['active']) ? 'rgba(22,163,74,.28)' : 'rgba(17,24,39,.08)' ?>;background:var(--lc-surface);box-shadow:0 4px 16px rgba(17,24,39,.06);margin-bottom:16px;">
    <div style="font-weight:750;font-size:14px;color:rgba(31,41,55,.90);margin-bottom:4px;">Período gratuito</div>
    <div style="font-size:12px;color:rgba(31,41,55,.50);margin-bottom:12px;line-height:1.5;">A clínica continua no plano escolhido (<?= htmlspecialchars($planName !== '' ? $planName : '—', ENT_QUOTES, 'UTF-8') ?>) e não paga durante o período. Ao fim dele, o Asaas cobra o cartão automaticamente.</div>

    <?php if (empty($free['schema_ready'])): ?>
        <div style="font-size:13px;color:#b5841e;">Disponível depois de executar a migração pendente em <a href="/sys/settings/server#migracoes">Servidor → Migrações do banco</a>.</div>
    <?php else: ?>
        <?php if (!empty($free['active'])): ?>
            <div style="padding:12px 14px;border-radius:12px;border:1px solid rgba(22,163,74,.22);background:rgba(22,163,74,.06);font-size:13px;color:rgba(31,41,55,.80);line-height:1.6;margin-bottom:12px;">
                <span style="display:inline-flex;padding:2px 8px;border-radius:999px;font-size:11px;font-weight:700;background:rgba(22,163,74,.12);color:#15803d;border:1px solid rgba(22,163,74,.25);">Grátis até <?= htmlspecialchars($fmt($free['ends_at'], 'd/m/Y'), ENT_QUOTES, 'UTF-8') ?></span><br>
                Concedido em <?= htmlspecialchars($fmt($free['starts_at'], 'd/m/Y'), ENT_QUOTES, 'UTF-8') ?><?= (string)($free['duration_label'] ?? '') !== '' ? ' (' . htmlspecialchars((string)$free['duration_label'], ENT_QUOTES, 'UTF-8') . ')' : '' ?>.
                Primeira cobrança em <strong><?= htmlspecialchars($fmt($free['ends_at'], 'd/m/Y'), ENT_QUOTES, 'UTF-8') ?></strong>.
            </div>
            <?php if (empty($free['has_gateway_subscription'])): ?>
                <div style="font-size:12px;color:#b5841e;margin-bottom:12px;line-height:1.5;">Esta clínica ainda não tem cartão/assinatura no Asaas, então a cobrança automática não vai acontecer. Sem cartão até o fim do período, o acesso é bloqueado <?= \App\Services\Billing\FreePeriodService::GRACE_DAYS ?> dias depois.</div>
            <?php endif; ?>
        <?php elseif (!empty($free['has_record'])): ?>
            <div style="font-size:12px;color:rgba(31,41,55,.50);margin-bottom:12px;">Último período gratuito terminou em <?= htmlspecialchars($fmt($free['ends_at'], 'd/m/Y H:i'), ENT_QUOTES, 'UTF-8') ?>.</div>
        <?php endif; ?>

        <?php if (!$planIsPaid): ?>
            <div style="font-size:13px;color:#b5841e;">A clínica está num plano gratuito/teste. Primeiro defina o plano pago em “Alterar plano”.</div>
        <?php else: ?>
            <form method="post" action="/sys/billing/free-period" style="margin:0;" onsubmit="return confirm('<?= !empty($free['active']) ? 'Substituir o período gratuito atual? O novo período começa a contar agora.' : 'Conceder o período gratuito? A clínica deixa de ser cobrada até o fim do período.' ?>');">
                <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8') ?>" />
                <input type="hidden" name="clinic_id" value="<?= $clinicIdFp ?>" />
                <div class="fp-grid">
                    <div class="lc-field">
                        <label class="lc-label">Duração</label>
                        <input class="lc-input" type="number" name="duration_value" min="1" step="1" value="6" required />
                    </div>
                    <div class="lc-field">
                        <label class="lc-label">Período em</label>
                        <select class="lc-select" name="duration_unit">
                            <?php foreach (\App\Services\Billing\FreePeriodService::UNITS as $uk => $ul): ?>
                                <option value="<?= $uk ?>" <?= $uk === 'months' ? 'selected' : '' ?>><?= $ul ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="fp-btn">
                        <button class="lc-btn lc-btn--primary lc-btn--sm" type="submit"><?= !empty($free['active']) ? 'Substituir período' : 'Conceder período gratuito' ?></button>
                    </div>
                </div>
            </form>
        <?php endif; ?>

        <?php if (!empty($free['active'])): ?>
            <form method="post" action="/sys/billing/free-period/end" style="margin:12px 0 0;" onsubmit="return confirm('Encerrar o período gratuito agora? O Asaas passa a cobrar a partir de hoje.');">
                <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8') ?>" />
                <input type="hidden" name="clinic_id" value="<?= $clinicIdFp ?>" />
                <button class="lc-btn lc-btn--secondary lc-btn--sm" type="submit">Encerrar período gratuito agora</button>
            </form>
        <?php endif; ?>
    <?php endif; ?>
</div>

<!-- Info técnica -->
<details>
    <summary style="font-size:12px;color:rgba(31,41,55,.40);cursor:pointer;list-style:none;">Informações técnicas</summary>
    <div style="margin-top:8px;padding:14px;border-radius:12px;border:1px solid rgba(17,24,39,.06);background:rgba(0,0,0,.01);font-size:12px;color:rgba(31,41,55,.50);">
        <div>Asaas ID: <code><?= htmlspecialchars((string)($row['asaas_subscription_id'] ?? '—'), ENT_QUOTES, 'UTF-8') ?></code></div>
        <div>Mercado Pago ID: <code><?= htmlspecialchars((string)($row['mp_preapproval_id'] ?? '—'), ENT_QUOTES, 'UTF-8') ?></code></div>
        <div>Em atraso desde: <?= htmlspecialchars($fmt($row['past_due_since'] ?? null), ENT_QUOTES, 'UTF-8') ?></div>
        <div>Criada em: <?= htmlspecialchars($fmt($row['subscription_created_at'] ?? null), ENT_QUOTES, 'UTF-8') ?></div>
        <div>Atualizada em: <?= htmlspecialchars($fmt($row['subscription_updated_at'] ?? null), ENT_QUOTES, 'UTF-8') ?></div>
    </div>
</details>

<?php
$content = (string)ob_get_clean();
require dirname(__DIR__, 2) . '/layout/app.php';
