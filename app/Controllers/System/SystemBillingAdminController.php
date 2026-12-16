<?php

declare(strict_types=1);

namespace App\Controllers\System;

use App\Controllers\Controller;
use App\Core\Http\Request;
use App\Services\Billing\FreePeriodService;
use App\Services\System\SystemBillingService;

final class SystemBillingAdminController extends Controller
{
    private function ensureSuperAdmin(): void
    {
        if (!isset($_SESSION['is_super_admin']) || (int)$_SESSION['is_super_admin'] !== 1) {
            throw new \RuntimeException('Acesso negado.');
        }
    }

    public function index(Request $request)
    {
        $this->ensureSuperAdmin();

        $service = new SystemBillingService($this->container);

        return $this->view('system/billing/index', [
            'items' => $service->listClinicsWithBilling(),
            'plans' => $service->listActivePlans(),
            'error' => (string)$request->input('error', ''),
        ]);
    }

    public function details(Request $request)
    {
        $this->ensureSuperAdmin();

        $clinicId = (int)$request->input('clinic_id', 0);
        if ($clinicId <= 0) {
            return $this->redirect('/sys/billing');
        }

        $service = new SystemBillingService($this->container);
        $row = $service->getClinicWithBilling($clinicId);
        if ($row === null) {
            return $this->redirect('/sys/billing?error=' . urlencode('Assinatura não encontrada.'));
        }

        return $this->view('system/billing/view', [
            'row' => $row,
            'free' => (new FreePeriodService($this->container))->info($clinicId),
            'plans' => $service->listActivePlans(),
            'ok' => (string)$request->input('ok', ''),
            'error' => (string)$request->input('error', ''),
        ]);
    }

    public function setPlan(Request $request)
    {
        $this->ensureSuperAdmin();

        $clinicId = (int)$request->input('clinic_id', 0);
        $planId = (int)$request->input('plan_id', 0);

        try {
            (new SystemBillingService($this->container))->setPlan($clinicId, $planId, $request->ip());
            return $this->redirect('/sys/billing/view?clinic_id=' . $clinicId . '&ok=' . urlencode('Plano atualizado.'));
        } catch (\RuntimeException $e) {
            return $this->redirect('/sys/billing/view?clinic_id=' . $clinicId . '&error=' . urlencode($e->getMessage()));
        }
    }

    public function setStatus(Request $request)
    {
        $this->ensureSuperAdmin();

        $clinicId = (int)$request->input('clinic_id', 0);
        $status = (string)$request->input('status', '');

        try {
            (new SystemBillingService($this->container))->setStatus($clinicId, $status, $request->ip());
            return $this->redirect('/sys/billing/view?clinic_id=' . $clinicId . '&ok=' . urlencode('Status atualizado.'));
        } catch (\RuntimeException $e) {
            return $this->redirect('/sys/billing/view?clinic_id=' . $clinicId . '&error=' . urlencode($e->getMessage()));
        }
    }

    public function setGateway(Request $request)
    {
        $this->ensureSuperAdmin();

        $clinicId = (int)$request->input('clinic_id', 0);
        $provider = (string)$request->input('gateway_provider', '');

        (new SystemBillingService($this->container))->setGatewayProvider($clinicId, $provider, $request->ip());

        return $this->redirect('/sys/billing');
    }

    public function ensureGateway(Request $request)
    {
        $this->ensureSuperAdmin();

        $clinicId = (int)$request->input('clinic_id', 0);

        try {
            (new SystemBillingService($this->container))->ensureGateway($clinicId, $request->ip());
            return $this->redirect('/sys/billing/view?clinic_id=' . $clinicId . '&ok=' . urlencode('Gateway sincronizado com sucesso.'));
        } catch (\RuntimeException $e) {
            return $this->redirect('/sys/billing/view?clinic_id=' . $clinicId . '&error=' . urlencode($e->getMessage()));
        }
    }

    public function grantFreePeriod(Request $request)
    {
        $this->ensureSuperAdmin();

        $clinicId = (int)$request->input('clinic_id', 0);
        $back = '/sys/billing/view?clinic_id=' . $clinicId;

        $svc = new FreePeriodService($this->container);
        try {
            if ((string)$request->input('mode', 'month') === 'duration') {
                $res = $svc->grant(
                    $clinicId,
                    (string)$request->input('duration_value', ''),
                    (string)$request->input('duration_unit', ''),
                    $request->ip()
                );
            } else {
                $res = $svc->grantUntilMonth($clinicId, (string)$request->input('until_month', ''), $request->ip());
            }
        } catch (\RuntimeException $e) {
            return $this->redirect($back . '&error=' . urlencode($e->getMessage()));
        }

        $until = (new \DateTimeImmutable(FreePeriodService::lastFreeDay($res['ends_at'])))->format('d/m/Y');
        $charge = (new \DateTimeImmutable($res['ends_at']))->format('d/m/Y');
        if ($res['gateway'] === 'ok') {
            return $this->redirect($back . '&ok=' . urlencode('Período gratuito concedido até ' . $until . '. No Asaas, a próxima cobrança foi movida para ' . $charge . ' e as cobranças pendentes antes dessa data foram excluídas.'));
        }
        if ($res['gateway'] === 'none') {
            return $this->redirect($back . '&ok=' . urlencode('Período gratuito concedido até ' . $until . '. A clínica ainda não tem cartão cadastrado no Asaas: quando cadastrar, a primeira cobrança já sai para ' . $charge . '.'));
        }

        return $this->redirect($back . '&error=' . urlencode('Período gratuito salvo até ' . $until . ', mas o Asaas não foi atualizado: ' . $res['gateway'] . ' Confira a assinatura no Asaas antes da próxima cobrança.'));
    }

    public function resyncFreePeriod(Request $request)
    {
        $this->ensureSuperAdmin();

        $clinicId = (int)$request->input('clinic_id', 0);
        $back = '/sys/billing/view?clinic_id=' . $clinicId;

        try {
            $gateway = (new FreePeriodService($this->container))->resync($clinicId, $request->ip());
        } catch (\RuntimeException $e) {
            return $this->redirect($back . '&error=' . urlencode($e->getMessage()));
        }

        if ($gateway === 'ok') {
            return $this->redirect($back . '&ok=' . urlencode('Asaas atualizado: a próxima cobrança foi movida para o fim do período gratuito e as cobranças pendentes foram excluídas.'));
        }
        if ($gateway === 'none') {
            return $this->redirect($back . '&error=' . urlencode('A clínica não tem assinatura no Asaas para atualizar.'));
        }

        return $this->redirect($back . '&error=' . urlencode('O Asaas recusou de novo: ' . $gateway));
    }

    public function endFreePeriod(Request $request)
    {
        $this->ensureSuperAdmin();

        $clinicId = (int)$request->input('clinic_id', 0);
        $back = '/sys/billing/view?clinic_id=' . $clinicId;

        try {
            $res = (new FreePeriodService($this->container))->endNow($clinicId, $request->ip());
        } catch (\RuntimeException $e) {
            return $this->redirect($back . '&error=' . urlencode($e->getMessage()));
        }

        if ($res['gateway'] === 'ok' || $res['gateway'] === 'none') {
            return $this->redirect($back . '&ok=' . urlencode('Período gratuito encerrado. A cobrança volta a partir de hoje.'));
        }

        return $this->redirect($back . '&error=' . urlencode('Período gratuito encerrado no sistema, mas o Asaas não foi atualizado: ' . $res['gateway']));
    }

    public function grantMonth(Request $request)
    {
        $this->ensureSuperAdmin();

        $clinicId = (int)$request->input('clinic_id', 0);
        try {
            (new SystemBillingService($this->container))->grantOneMonth($clinicId, $request->ip());
            return $this->redirect('/sys/billing/view?clinic_id=' . $clinicId . '&ok=' . urlencode('Mais 1 mês concedido com sucesso.'));
        } catch (\RuntimeException $e) {
            return $this->redirect('/sys/billing/view?clinic_id=' . $clinicId . '&error=' . urlencode($e->getMessage()));
        }
    }

    public function skipMonth(Request $request)
    {
        $this->ensureSuperAdmin();

        $clinicId = (int)$request->input('clinic_id', 0);
        try {
            (new SystemBillingService($this->container))->skipOneMonth($clinicId, $request->ip());
            return $this->redirect('/sys/billing/view?clinic_id=' . $clinicId . '&ok=' . urlencode('Mais 1 mês concedido com sucesso.'));
        } catch (\RuntimeException $e) {
            return $this->redirect('/sys/billing/view?clinic_id=' . $clinicId . '&error=' . urlencode($e->getMessage()));
        }
    }
}
