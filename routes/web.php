<?php

declare(strict_types=1);

use App\Controllers\Auth\LoginController;
use App\Controllers\Audit\AuditLogController;
use App\Controllers\Compliance\ComplianceLgpdController;
use App\Controllers\Compliance\ComplianceCertificationController;
use App\Controllers\Compliance\SecurityIncidentController;
use App\Controllers\Bi\BiController;
use App\Controllers\Clinics\ClinicController;
use App\Controllers\Clinics\ClinicLegalDocumentsController;
use App\Controllers\Clinics\ClinicLegalAcceptancesController;
use App\Controllers\Clinics\ClinicLegalSignaturesController;
use App\Controllers\DashboardController;
use App\Controllers\Rbac\RbacController;
use App\Controllers\Scheduling\BlockController;
use App\Controllers\Scheduling\ProfessionalController;
use App\Controllers\Scheduling\ProfessionalScheduleController;
use App\Controllers\Scheduling\ScheduleController;
use App\Controllers\Scheduling\ServiceController;
use App\Controllers\Scheduling\ServiceCategoryController;
use App\Controllers\Scheduling\ServiceMaterialsController;
use App\Controllers\Procedures\ProcedureController;
use App\Controllers\Settings\SettingsController;
use App\Controllers\Settings\OperationalController;
use App\Controllers\Settings\LegalDocumentsController as SettingsLegalDocumentsController;
use App\Controllers\Whatsapp\WhatsappTemplateController;
use App\Controllers\Whatsapp\WhatsappLogController;
use App\Controllers\System\SystemClinicController;
use App\Controllers\System\SystemBillingAdminController;
use App\Controllers\System\SystemPlanAdminController;
use App\Controllers\System\SystemQueueJobController;
use App\Controllers\System\SystemErrorLogController;
use App\Controllers\System\SystemLegalOwnerDocumentsController;
use App\Controllers\System\SystemLegalOwnerAcceptancesController;
use App\Controllers\Users\UserController;
use App\Controllers\Patients\PatientController;
use App\Controllers\Patients\PatientClinicalSheetController;
use App\Controllers\Patients\PatientPortalAccessController;
use App\Controllers\Patients\PatientContentController;
use App\Controllers\Patients\PatientProfileChangeRequestController;
use App\Controllers\MedicalRecords\MedicalRecordController;
use App\Controllers\MedicalRecords\MedicalRecordTemplateController;
use App\Controllers\MedicalImages\MedicalImageController;
use App\Controllers\MedicalImages\PatientUploadModerationController;
use App\Controllers\Anamnesis\AnamnesisController;
use App\Controllers\Consent\ConsentController;
use App\Controllers\Legal\LegalDocumentsController;
use App\Controllers\Finance\FinancialController;
use App\Controllers\Finance\PaymentController;
use App\Controllers\Finance\SalesController;
use App\Controllers\Stock\MaterialController;
use App\Controllers\Stock\MaterialMetaController;
use App\Controllers\Stock\StockAlertsController;
use App\Controllers\Stock\StockController;
use App\Controllers\Stock\StockInventoryController;
use App\Controllers\Stock\StockReportsController;
use App\Controllers\Marketing\MarketingAutomationController;
use App\Controllers\Marketing\MarketingAutomationUiController;
use App\Controllers\Portal\AuthPatientController;
use App\Controllers\Portal\PortalController;
use App\Controllers\Portal\PortalAgendaController;
use App\Controllers\Portal\PortalDocumentsController;
use App\Controllers\Portal\PortalUploadController;
use App\Controllers\Portal\PortalNotificationsController;
use App\Controllers\Portal\PortalContentController;
use App\Controllers\Portal\PortalMetricsController;
use App\Controllers\Portal\PortalLgpdController;
use App\Controllers\Portal\PortalApiTokensController;
use App\Controllers\Portal\PortalPushController;
use App\Controllers\Portal\PortalProfileController;
use App\Controllers\Portal\PortalSecurityController;
use App\Controllers\Portal\PortalSearchController;
use App\Controllers\Portal\PortalLegalDocumentsController;
use App\Controllers\Portal\RegisterPatientController;
use App\Controllers\Api\ApiV1Controller;
use App\Controllers\Billing\WebhookController;
use App\Controllers\Billing\ClinicSubscriptionController;
use App\Controllers\Dashboard\ClinicDashboardController;
use App\Controllers\Dashboard\ProfessionalDashboardController;
use App\Controllers\Dashboard\AdminDashboardController;
use App\Controllers\Dashboard\PlatformDashboardController;
use App\Controllers\Dashboard\SystemHealthController;
use App\Controllers\Ai\AiController;
use App\Controllers\Reports\ReportsController;
use App\Controllers\Private\PrivateTutorialController;
use App\Controllers\Manager\ManagerPanelController;
use App\Controllers\Tutorial\ApiTokensTutorialController;
use App\Controllers\Tutorial\SystemTutorialController;
use App\Controllers\Tutorial\PatientTutorialController;
use App\Controllers\Importer\ImporterController;
use App\Controllers\Account\MeController;
use App\Controllers\Auth\AccessChoiceController;
use App\Controllers\Public\AppointmentConfirmController;
use App\Controllers\Public\ClinicSignupController;
use App\Controllers\Public\LandingController;

$router->get('/', [LandingController::class, 'index']);
$router->get('/dashboard', [DashboardController::class, 'index']);

$router->get('/login', [LoginController::class, 'show']);
$router->post('/login', [LoginController::class, 'login']);
$router->get('/criar-conta', [ClinicSignupController::class, 'show']);
$router->post('/criar-conta', [ClinicSignupController::class, 'store']);
$router->get('/choose-access', [AccessChoiceController::class, 'show']);
$router->post('/choose-access', [AccessChoiceController::class, 'choose']);
$router->get('/forgot', [LoginController::class, 'showForgot']);
$router->post('/forgot', [LoginController::class, 'forgot']);
$router->get('/reset', [LoginController::class, 'showReset']);
$router->post('/reset', [LoginController::class, 'reset']);
$router->post('/logout', [LoginController::class, 'logout']);

$router->get('/a/confirm', [AppointmentConfirmController::class, 'show']);
$router->post('/a/confirm', [AppointmentConfirmController::class, 'submit']);
$router->get('/a/anamnese', [\App\Controllers\Public\AppointmentAnamnesisController::class, 'show']);
$router->post('/a/anamnese', [\App\Controllers\Public\AppointmentAnamnesisController::class, 'submit']);

$router->get('/legal/required', [LegalDocumentsController::class, 'required']);
$router->post('/legal/accept', [LegalDocumentsController::class, 'accept']);
$router->get('/legal/sign', [LegalDocumentsController::class, 'sign']);
$router->post('/legal/sign', [LegalDocumentsController::class, 'signStore']);

$router->get('/portal/login', [AuthPatientController::class, 'showLogin']);
$router->post('/portal/login', [AuthPatientController::class, 'login']);
$router->get('/portal/register', [RegisterPatientController::class, 'show']);
$router->post('/portal/register', [RegisterPatientController::class, 'submit']);
$router->post('/portal/logout', [AuthPatientController::class, 'logout']);
$router->get('/portal/forgot', [AuthPatientController::class, 'showForgot']);
$router->post('/portal/forgot', [AuthPatientController::class, 'forgot']);
$router->get('/portal/reset', [AuthPatientController::class, 'showReset']);
$router->post('/portal/reset', [AuthPatientController::class, 'reset']);
$router->get('/portal', [PortalController::class, 'dashboard']);

$router->get('/portal/agenda', [PortalAgendaController::class, 'index']);
$router->post('/portal/agenda/confirm', [PortalAgendaController::class, 'confirm']);
$router->post('/portal/agenda/cancel-request', [PortalAgendaController::class, 'requestCancel']);
$router->post('/portal/agenda/reschedule-request', [PortalAgendaController::class, 'requestReschedule']);

$router->get('/portal/documentos', [PortalDocumentsController::class, 'index']);
$router->get('/portal/signatures/file', [PortalDocumentsController::class, 'signatureFile']);
$router->get('/portal/medical-images/file', [PortalDocumentsController::class, 'medicalImageFile']);

$router->get('/portal/anamnesis/export-pdf', [\App\Controllers\Portal\PortalAnamnesisController::class, 'exportPdf']);
$router->get('/portal/anamnese', [\App\Controllers\Portal\PortalAnamnesisController::class, 'index']);
$router->get('/portal/anamnese/preencher', [\App\Controllers\Portal\PortalAnamnesisController::class, 'fill']);
$router->post('/portal/anamnese/preencher', [\App\Controllers\Portal\PortalAnamnesisController::class, 'submitFill']);

$router->get('/portal/busca', [PortalSearchController::class, 'index']);

$router->get('/portal/uploads', [PortalUploadController::class, 'index']);
$router->post('/portal/uploads', [PortalUploadController::class, 'submit']);

$router->get('/portal/notificacoes', [PortalNotificationsController::class, 'index']);
$router->post('/portal/notificacoes/read', [PortalNotificationsController::class, 'markRead']);

$router->get('/portal/push/config', [PortalPushController::class, 'config']);
$router->post('/portal/push/subscribe', [PortalPushController::class, 'subscribe']);
$router->post('/portal/push/unsubscribe', [PortalPushController::class, 'unsubscribe']);
$router->post('/portal/push/test', [PortalPushController::class, 'test']);

$router->get('/portal/perfil', [PortalProfileController::class, 'index']);
$router->post('/portal/perfil/request-change', [PortalProfileController::class, 'requestChange']);
$router->post('/portal/perfil/change-password', [PortalProfileController::class, 'changePassword']);
$router->post('/portal/perfil/photo', [PortalProfileController::class, 'uploadPhoto']);
$router->get('/portal/perfil/photo', [PortalProfileController::class, 'servePhoto']);
$router->get('/portal/required-consents', [PortalLegalDocumentsController::class, 'required']);
$router->get('/portal/legal/read', [PortalLegalDocumentsController::class, 'read']);
$router->post('/portal/legal/accept', [PortalLegalDocumentsController::class, 'accept']);
$router->get('/portal/legal/sign', [PortalLegalDocumentsController::class, 'sign']);
$router->post('/portal/legal/sign', [PortalLegalDocumentsController::class, 'signStore']);
$router->get('/portal/seguranca', [PortalSecurityController::class, 'index']);
$router->post('/portal/seguranca/reset', [PortalSecurityController::class, 'sendReset']);

$router->get('/portal/conteudos', [PortalContentController::class, 'index']);
$router->get('/portal/metricas', [PortalMetricsController::class, 'index']);
$router->get('/portal/lgpd', [PortalLgpdController::class, 'index']);
$router->post('/portal/lgpd', [PortalLgpdController::class, 'submit']);

$router->get('/portal/api-tokens', [PortalApiTokensController::class, 'index']);
$router->post('/portal/api-tokens/create', [PortalApiTokensController::class, 'create']);
$router->post('/portal/api-tokens/revoke', [PortalApiTokensController::class, 'revoke']);

$router->get('/api/v1/me', [ApiV1Controller::class, 'me']);
$router->get('/api/v1/appointments/upcoming', [ApiV1Controller::class, 'upcomingAppointments']);

$router->post('/webhooks/asaas', [WebhookController::class, 'asaas']);
$router->post('/webhooks/mercadopago', [WebhookController::class, 'mercadopago']);
$router->post('/webhooks/ai-billing/asaas', [\App\Controllers\Dev\AiBillingController::class, 'webhook']);

$router->get('/dev/ai-billing', [\App\Controllers\Dev\AiBillingController::class, 'index']);
$router->post('/dev/ai-billing/login', [\App\Controllers\Dev\AiBillingController::class, 'login']);
$router->post('/dev/ai-billing/logout', [\App\Controllers\Dev\AiBillingController::class, 'logout']);
$router->post('/dev/ai-billing/settings', [\App\Controllers\Dev\AiBillingController::class, 'saveSettings']);
$router->post('/dev/ai-billing/credit', [\App\Controllers\Dev\AiBillingController::class, 'manualCredit']);
$router->post('/dev/ai-billing/reset-sandbox', [\App\Controllers\Dev\AiBillingController::class, 'resetSandbox']);
$router->post('/dev/ai-billing/clear-pending', [\App\Controllers\Dev\AiBillingController::class, 'clearPending']);
$router->get('/dev/ai-billing/webhook-test', [\App\Controllers\Dev\AiBillingController::class, 'webhookTest']);

$router->get('/billing/subscription', [ClinicSubscriptionController::class, 'index']);
$router->post('/billing/subscription/change-plan', [ClinicSubscriptionController::class, 'changePlan']);
$router->get('/billing/subscription/checkout', [ClinicSubscriptionController::class, 'checkout']);
$router->post('/billing/subscription/checkout', [ClinicSubscriptionController::class, 'checkoutSubmit']);
$router->post('/billing/subscription/cancel', [ClinicSubscriptionController::class, 'cancel']);
$router->post('/billing/subscription/cancel-downgrade', [ClinicSubscriptionController::class, 'cancelDowngrade']);
$router->post('/billing/subscription/ensure-gateway', [ClinicSubscriptionController::class, 'ensureGateway']);

$router->get('/dashboard/clinic', [ClinicDashboardController::class, 'index']);
$router->get('/dashboard/professional', [ProfessionalDashboardController::class, 'index']);
$router->get('/dashboard/admin', [AdminDashboardController::class, 'index']);
$router->get('/dashboard/platform', [PlatformDashboardController::class, 'index']);
$router->get('/dashboard/system-health', [SystemHealthController::class, 'index']);

$router->get('/ai/insights', [AiController::class, 'insights']);
$router->get('/ai/forecast', [AiController::class, 'forecast']);
$router->get('/ai/anomalies', [AiController::class, 'anomalies']);

$router->get('/reports/metrics.csv', [ReportsController::class, 'metricsCsv']);
$router->get('/reports/performance.csv', [ReportsController::class, 'performanceCsv']);
$router->get('/reports/follow-up', [\App\Controllers\Reports\FollowUpReportController::class, 'index']);
$router->get('/reports/follow-up/export.pdf', [\App\Controllers\Reports\FollowUpReportController::class, 'exportPdf']);

$router->get('/m/click', [MarketingAutomationController::class, 'click']);
$router->post('/webhooks/marketing/whatsapp', [MarketingAutomationController::class, 'whatsappWebhook']);

$router->get('/manager/panel', [ManagerPanelController::class, 'index']);

$router->get('/private/tutorial/platform', [PrivateTutorialController::class, 'platform']);
$router->post('/private/tutorial/platform', [PrivateTutorialController::class, 'platform']);
$router->get('/private/tutorial/clinic', [PrivateTutorialController::class, 'clinic']);
$router->post('/private/tutorial/clinic', [PrivateTutorialController::class, 'clinic']);

$router->get('/tutorial/api-tokens/paciente', [ApiTokensTutorialController::class, 'patient']);

$router->get('/tutorial/sistema', [SystemTutorialController::class, 'index']);
$router->get('/tutorial/guia-completo', [\App\Controllers\Tutorial\UserGuideController::class, 'index']);
$router->get('/tutorial/guia-completo/export.pdf', [\App\Controllers\Tutorial\UserGuideController::class, 'exportPdf']);
$router->get('/tutorial/sistema/configuracao-inicial', [SystemTutorialController::class, 'onboarding']);
$router->get('/tutorial/sistema/primeiros-passos', [SystemTutorialController::class, 'primeirosPassos']);
$router->get('/tutorial/sistema/dashboard', [SystemTutorialController::class, 'dashboard']);
$router->get('/tutorial/sistema/agenda', [SystemTutorialController::class, 'agenda']);
$router->get('/tutorial/sistema/pacientes', [SystemTutorialController::class, 'pacientes']);
$router->get('/tutorial/sistema/prontuarios', [SystemTutorialController::class, 'prontuarios']);
$router->get('/tutorial/sistema/imagens', [SystemTutorialController::class, 'imagens']);
$router->get('/tutorial/sistema/financeiro', [SystemTutorialController::class, 'financeiro']);
$router->get('/tutorial/sistema/estoque', [SystemTutorialController::class, 'estoque']);
$router->get('/tutorial/sistema/servicos', [SystemTutorialController::class, 'servicos']);
$router->get('/tutorial/sistema/profissionais', [SystemTutorialController::class, 'profissionais']);
$router->get('/tutorial/sistema/configuracoes', [SystemTutorialController::class, 'configuracoes']);
$router->get('/tutorial/sistema/seguranca', [SystemTutorialController::class, 'seguranca']);
$router->get('/tutorial/sistema/portal-paciente', [SystemTutorialController::class, 'portalPaciente']);
$router->get('/tutorial/sistema/integracoes-api', [SystemTutorialController::class, 'integracoesApi']);

$router->get('/tutorial/paciente', [PatientTutorialController::class, 'index']);
$router->get('/tutorial/paciente/portal', [PatientTutorialController::class, 'portal']);
$router->get('/tutorial/paciente/busca', [PatientTutorialController::class, 'busca']);
$router->get('/tutorial/paciente/agenda', [PatientTutorialController::class, 'agenda']);
$router->get('/tutorial/paciente/documentos', [PatientTutorialController::class, 'documentos']);
$router->get('/tutorial/paciente/uploads', [PatientTutorialController::class, 'uploads']);
$router->get('/tutorial/paciente/notificacoes', [PatientTutorialController::class, 'notificacoes']);
$router->get('/tutorial/paciente/perfil', [PatientTutorialController::class, 'perfil']);
$router->get('/tutorial/paciente/seguranca', [PatientTutorialController::class, 'seguranca']);
$router->get('/tutorial/paciente/lgpd', [PatientTutorialController::class, 'lgpd']);
$router->get('/tutorial/paciente/api-tokens', [PatientTutorialController::class, 'apiTokens']);

$router->get('/me', [MeController::class, 'index']);
$router->post('/me', [MeController::class, 'update']);
$router->post('/me/change-password', [MeController::class, 'changePassword']);

$router->get('/clinic', [ClinicController::class, 'edit']);
$router->post('/clinic', [ClinicController::class, 'update']);
$router->post('/clinic/logo', [ClinicController::class, 'uploadLogo']);
$router->post('/clinic/logo/remove', [ClinicController::class, 'removeLogo']);
$router->get('/clinic/logo', [ClinicController::class, 'serveLogo']);
$router->get('/clinic/legal-documents', [ClinicLegalDocumentsController::class, 'index']);
$router->get('/clinic/legal-documents/edit', [ClinicLegalDocumentsController::class, 'edit']);
$router->post('/clinic/legal-documents/save', [ClinicLegalDocumentsController::class, 'save']);
$router->get('/clinic/legal-acceptances/portal', [ClinicLegalAcceptancesController::class, 'portal']);
$router->get('/clinic/legal-signatures', [ClinicLegalSignaturesController::class, 'index']);
$router->get('/clinic/legal-signatures/view', [ClinicLegalSignaturesController::class, 'show']);

$router->get('/clinic/working-hours', [ClinicController::class, 'workingHours']);
$router->post('/clinic/working-hours', [ClinicController::class, 'storeWorkingHour']);
$router->post('/clinic/working-hours/delete', [ClinicController::class, 'deleteWorkingHour']);
$router->post('/clinic/working-hours/delete-day', [ClinicController::class, 'deleteWorkingHoursByDay']);

$router->get('/clinic/closed-days', [ClinicController::class, 'closedDays']);
$router->post('/clinic/closed-days', [ClinicController::class, 'storeClosedDay']);
$router->post('/clinic/closed-days/update', [ClinicController::class, 'updateClosedDay']);
$router->post('/clinic/closed-days/ai', [ClinicController::class, 'aiGenerateClosedDays']);
$router->post('/clinic/closed-days/delete', [ClinicController::class, 'deleteClosedDay']);

$router->get('/users', [UserController::class, 'index']);
$router->get('/users/create', [UserController::class, 'create']);
$router->post('/users/create', [UserController::class, 'store']);

$router->get('/users/edit', [UserController::class, 'edit']);
$router->post('/users/edit', [UserController::class, 'update']);
$router->post('/users/disable', [UserController::class, 'disable']);
$router->post('/users/reactivate', [UserController::class, 'reactivate']);
$router->post('/users/delete', [UserController::class, 'delete']);

$router->get('/settings', [SettingsController::class, 'index']);
$router->post('/settings', [SettingsController::class, 'update']);

$router->get('/settings/ai', [SettingsController::class, 'ai']);
$router->post('/settings/ai', [SettingsController::class, 'aiUpdate']);
$router->post('/settings/ai/test', [SettingsController::class, 'aiTest']);
$router->post('/settings/ai/clear', [SettingsController::class, 'aiClear']);

$router->get('/settings/whatsapp', [SettingsController::class, 'whatsapp']);
$router->post('/settings/whatsapp', [SettingsController::class, 'whatsappUpdate']);
$router->post('/settings/whatsapp/connect', [SettingsController::class, 'whatsappConnect']);
$router->post('/settings/whatsapp/connect-reset', [SettingsController::class, 'whatsappConnectReset']);
$router->get('/settings/whatsapp/status-json', [SettingsController::class, 'whatsappStatusJson']);
$router->post('/settings/whatsapp/connect-json', [SettingsController::class, 'whatsappConnectJson']);
$router->post('/settings/whatsapp/disconnect', [SettingsController::class, 'whatsappDisconnect']);
$router->post('/settings/whatsapp/test', [SettingsController::class, 'whatsappTest']);
$router->post('/settings/whatsapp/clear', [SettingsController::class, 'whatsappClear']);
$router->post('/settings/whatsapp/diagnose', [SettingsController::class, 'whatsappDiagnose']);

$router->get('/settings/google-calendar', [\App\Controllers\Settings\GoogleCalendarController::class, 'index']);

$router->get('/settings/importer', [ImporterController::class, 'index']);
$router->post('/settings/importer/upload', [ImporterController::class, 'upload']);
$router->get('/settings/importer/log', [ImporterController::class, 'logDetail']);
$router->get('/settings/importer/log/export.csv', [ImporterController::class, 'logExportCsv']);
$router->get('/settings/tuquinha', [\App\Controllers\Settings\SettingsController::class, 'tuquinha']);
$router->post('/settings/google-calendar/connect', [\App\Controllers\Settings\GoogleCalendarController::class, 'connect']);
$router->get('/settings/google-calendar/callback', [\App\Controllers\Settings\GoogleCalendarController::class, 'callback']);
$router->post('/settings/google-calendar/disconnect', [\App\Controllers\Settings\GoogleCalendarController::class, 'disconnect']);

$router->get('/settings/google-calendar/logs', [\App\Controllers\Settings\GoogleCalendarLogsController::class, 'index']);
$router->post('/settings/google-calendar/logs/force-sync', [\App\Controllers\Settings\GoogleCalendarLogsController::class, 'forceSync']);

$router->get('/whatsapp-templates', [WhatsappTemplateController::class, 'index']);
$router->get('/whatsapp-templates/create', [WhatsappTemplateController::class, 'create']);
$router->post('/whatsapp-templates/create', [WhatsappTemplateController::class, 'store']);
$router->get('/whatsapp-templates/edit', [WhatsappTemplateController::class, 'edit']);
$router->post('/whatsapp-templates/edit', [WhatsappTemplateController::class, 'update']);

$router->get('/whatsapp-logs', [WhatsappLogController::class, 'index']);
$router->get('/whatsapp-logs/show', [WhatsappLogController::class, 'show']);
$router->post('/whatsapp-logs/retry-send', [WhatsappLogController::class, 'retrySend']);
$router->post('/whatsapp-logs/force-reconcile', [WhatsappLogController::class, 'forceReconcile']);

$router->get('/settings/operational', [OperationalController::class, 'index']);
$router->post('/settings/operational/funnel-stages/create', [OperationalController::class, 'createFunnelStage']);
$router->post('/settings/operational/funnel-stages/delete', [OperationalController::class, 'deleteFunnelStage']);
$router->post('/settings/operational/lost-reasons/create', [OperationalController::class, 'createLostReason']);
$router->post('/settings/operational/lost-reasons/delete', [OperationalController::class, 'deleteLostReason']);
$router->post('/settings/operational/patient-origins/create', [OperationalController::class, 'createPatientOrigin']);
$router->post('/settings/operational/patient-origins/delete', [OperationalController::class, 'deletePatientOrigin']);
$router->post('/settings/operational/reorder', [OperationalController::class, 'reorder']);

$router->get('/settings/legal-documents', [SettingsLegalDocumentsController::class, 'index']);
$router->get('/settings/legal-documents/edit', [SettingsLegalDocumentsController::class, 'edit']);
$router->post('/settings/legal-documents/save', [SettingsLegalDocumentsController::class, 'save']);

$router->get('/settings/lgpd', [\App\Controllers\Settings\LegalDocumentsUnifiedController::class, 'index']);
$router->get('/settings/lgpd/edit', [\App\Controllers\Settings\LegalDocumentsUnifiedController::class, 'edit']);
$router->post('/settings/lgpd/save', [\App\Controllers\Settings\LegalDocumentsUnifiedController::class, 'save']);

$router->get('/settings/terminology', [SettingsController::class, 'terminology']);
$router->post('/settings/terminology', [SettingsController::class, 'updateTerminology']);

$router->get('/audit-logs', [AuditLogController::class, 'index']);
$router->get('/audit-logs/export', [AuditLogController::class, 'export']);

$router->get('/compliance/lgpd-requests', [ComplianceLgpdController::class, 'index']);
$router->post('/compliance/lgpd-requests/process', [ComplianceLgpdController::class, 'process']);
$router->get('/compliance/lgpd-requests/export', [ComplianceLgpdController::class, 'export']);
$router->post('/compliance/lgpd-requests/anonymize', [ComplianceLgpdController::class, 'anonymize']);
$router->post('/compliance/lgpd-requests/delete', [ComplianceLgpdController::class, 'delete']);

$router->get('/compliance/lgpd-audit', [\App\Controllers\Compliance\ComplianceLgpdAuditController::class, 'index']);
$router->get('/compliance/lgpd-audit/export', [\App\Controllers\Compliance\ComplianceLgpdAuditController::class, 'export']);

$router->get('/compliance/certifications', [ComplianceCertificationController::class, 'index']);
$router->post('/compliance/certifications/policies/create', [ComplianceCertificationController::class, 'createPolicy']);
$router->post('/compliance/certifications/policies/update', [ComplianceCertificationController::class, 'updatePolicy']);
$router->post('/compliance/certifications/controls/create', [ComplianceCertificationController::class, 'createControl']);
$router->post('/compliance/certifications/controls/update', [ComplianceCertificationController::class, 'updateControl']);

$router->get('/compliance/incidents', [SecurityIncidentController::class, 'index']);
$router->post('/compliance/incidents/create', [SecurityIncidentController::class, 'create']);
$router->post('/compliance/incidents/update', [SecurityIncidentController::class, 'update']);

$router->get('/bi', [BiController::class, 'index']);
$router->post('/bi/refresh', [BiController::class, 'refresh']);

$router->get('/schedule', [ScheduleController::class, 'index']);
$router->get('/schedule/available', [ScheduleController::class, 'available']);
$router->get('/schedule/details', [ScheduleController::class, 'details']);
$router->post('/schedule/create', [ScheduleController::class, 'create']);
$router->post('/schedule/cancel', [ScheduleController::class, 'cancel']);
$router->post('/schedule/check-in', [ScheduleController::class, 'checkIn']);
$router->post('/schedule/start', [ScheduleController::class, 'start']);
$router->post('/schedule/status', [ScheduleController::class, 'updateStatus']);
$router->get('/schedule/complete-materials', [ScheduleController::class, 'completeMaterials']);
$router->post('/schedule/complete-materials', [ScheduleController::class, 'completeMaterialsSubmit']);
$router->get('/schedule/reschedule', [ScheduleController::class, 'reschedule']);
$router->post('/schedule/reschedule', [ScheduleController::class, 'rescheduleSubmit']);
$router->get('/schedule/ops', [ScheduleController::class, 'ops']);
$router->post('/schedule/ops/request/resolve', [ScheduleController::class, 'resolvePortalRequest']);
$router->get('/schedule/logs', [ScheduleController::class, 'logs']);
$router->get('/schedule/queue', [\App\Controllers\Scheduling\ProfessionalQueueController::class, 'index']);
$router->post('/schedule/gcal/force-sync', [ScheduleController::class, 'forceGoogleCalendarSync']);

$router->get('/marketing/calendar', [\App\Controllers\Marketing\MarketingCalendarController::class, 'index']);
$router->post('/marketing/calendar/create', [\App\Controllers\Marketing\MarketingCalendarController::class, 'create']);
$router->get('/marketing/calendar/edit', [\App\Controllers\Marketing\MarketingCalendarController::class, 'edit']);
$router->post('/marketing/calendar/update', [\App\Controllers\Marketing\MarketingCalendarController::class, 'update']);
$router->post('/marketing/calendar/delete', [\App\Controllers\Marketing\MarketingCalendarController::class, 'delete']);
$router->post('/marketing/calendar/tuquinha-config', [\App\Controllers\Marketing\MarketingCalendarController::class, 'tuquinhaConfig']);
$router->post('/marketing/calendar/tuquinha-sync', [\App\Controllers\Marketing\MarketingCalendarController::class, 'tuquinhaSync']);

$router->get('/marketing/automation/segments', [MarketingAutomationUiController::class, 'segments']);
$router->post('/marketing/automation/segment/create', [MarketingAutomationUiController::class, 'segmentCreate']);
$router->get('/marketing/automation/segment/edit', [MarketingAutomationUiController::class, 'segmentEdit']);
$router->post('/marketing/automation/segment/update', [MarketingAutomationUiController::class, 'segmentUpdate']);

$router->get('/marketing/automation/campaigns', [MarketingAutomationUiController::class, 'campaigns']);
$router->post('/marketing/automation/campaign/create', [MarketingAutomationUiController::class, 'campaignCreate']);
$router->get('/marketing/automation/campaign/edit', [MarketingAutomationUiController::class, 'campaignEdit']);
$router->post('/marketing/automation/campaign/update', [MarketingAutomationUiController::class, 'campaignUpdate']);
$router->post('/marketing/automation/campaign/run', [MarketingAutomationUiController::class, 'campaignRunNow']);

$router->get('/marketing/automation/logs', [MarketingAutomationUiController::class, 'logs']);
$router->post('/marketing/automation/log/retry', [MarketingAutomationUiController::class, 'logRetry']);

$router->get('/finance/sales', [SalesController::class, 'index']);
$router->get('/finance/sales/view', [SalesController::class, 'show']);
$router->post('/finance/sales/create', [SalesController::class, 'create']);
$router->get('/finance/sales/patients/search-json', [SalesController::class, 'patientSearchJson']);
$router->post('/finance/sales/items/add', [SalesController::class, 'addItem']);
$router->post('/finance/sales/items/remove', [SalesController::class, 'removeItem']);
$router->post('/finance/sales/budget-status', [SalesController::class, 'setBudgetStatus']);
$router->post('/finance/sales/print-payment-methods', [SalesController::class, 'setPrintPaymentMethods']);
$router->post('/finance/sales/generate-appointments', [SalesController::class, 'generateAppointments']);
$router->post('/finance/sales/cancel', [SalesController::class, 'cancel']);
$router->post('/finance/sales/delete', [SalesController::class, 'delete']);
$router->post('/finance/sales/send', [SalesController::class, 'sendBudget']);
$router->get('/finance/sales/print', [SalesController::class, 'printBudget']);
$router->get('/finance/sales/export.csv', [SalesController::class, 'exportCsv']);

$router->post('/finance/payments/create', [PaymentController::class, 'create']);
$router->post('/finance/payments/update', [PaymentController::class, 'update']);
$router->post('/finance/payments/delete', [PaymentController::class, 'delete']);
$router->post('/finance/payments/refund', [PaymentController::class, 'refund']);

$router->get('/finance/cashflow', [FinancialController::class, 'cashflow']);
$router->get('/finance/cashflow/edit', [FinancialController::class, 'editEntry']);
$router->post('/finance/entries/create', [FinancialController::class, 'createEntry']);
$router->post('/finance/cashflow/update', [FinancialController::class, 'updateEntry']);
$router->post('/finance/entries/delete', [FinancialController::class, 'deleteEntry']);

$router->get('/finance/accounts-payable', [\App\Controllers\Finance\AccountsPayableController::class, 'index']);
$router->post('/finance/accounts-payable/create', [\App\Controllers\Finance\AccountsPayableController::class, 'create']);
$router->post('/finance/accounts-payable/pay', [\App\Controllers\Finance\AccountsPayableController::class, 'pay']);
$router->post('/finance/accounts-payable/delete', [\App\Controllers\Finance\AccountsPayableController::class, 'delete']);

$router->get('/finance/cost-centers', [FinancialController::class, 'costCenters']);
$router->post('/finance/cost-centers/create', [FinancialController::class, 'createCostCenter']);
$router->get('/finance/cost-centers/edit', [FinancialController::class, 'editCostCenter']);
$router->post('/finance/cost-centers/update', [FinancialController::class, 'updateCostCenter']);
$router->post('/finance/cost-centers/status', [FinancialController::class, 'setCostCenterStatus']);
$router->post('/finance/cost-centers/delete', [FinancialController::class, 'deleteCostCenter']);

$router->get('/finance/chart-of-accounts', [\App\Controllers\Finance\ChartOfAccountsController::class, 'index']);
$router->post('/finance/chart-of-accounts/create', [\App\Controllers\Finance\ChartOfAccountsController::class, 'create']);
$router->get('/finance/chart-of-accounts/edit', [\App\Controllers\Finance\ChartOfAccountsController::class, 'edit']);
$router->post('/finance/chart-of-accounts/update', [\App\Controllers\Finance\ChartOfAccountsController::class, 'update']);
$router->post('/finance/chart-of-accounts/status', [\App\Controllers\Finance\ChartOfAccountsController::class, 'setStatus']);
$router->post('/finance/chart-of-accounts/delete', [\App\Controllers\Finance\ChartOfAccountsController::class, 'delete']);
$router->post('/finance/chart-of-accounts/apply-template', [\App\Controllers\Finance\ChartOfAccountsController::class, 'applyTemplate']);

$router->get('/finance/reports', [FinancialController::class, 'reports']);
$router->get('/finance/reports/export.csv', [FinancialController::class, 'reportsExportCsv']);
$router->get('/finance/reports/export.pdf', [FinancialController::class, 'reportsExportPdf']);
$router->get('/finance/accounting', [\App\Controllers\Finance\AccountingReportsController::class, 'index']);
$router->get('/finance/accounting/entries.csv', [\App\Controllers\Finance\AccountingReportsController::class, 'entriesCsv']);
$router->get('/finance/accounting/summary.csv', [\App\Controllers\Finance\AccountingReportsController::class, 'summaryCsv']);
$router->get('/finance/chart-of-accounts/export.csv', [\App\Controllers\Finance\AccountingReportsController::class, 'chartCsv']);

$router->get('/stock/materials', [MaterialController::class, 'index']);
$router->get('/stock/materials/create', [MaterialController::class, 'createForm']);
$router->post('/stock/materials/create', [MaterialController::class, 'create']);
$router->get('/stock/categories', [MaterialMetaController::class, 'categories']);
$router->post('/stock/categories/create', [MaterialMetaController::class, 'createCategory']);
$router->post('/stock/categories/delete', [MaterialMetaController::class, 'deleteCategory']);
$router->get('/stock/units', [MaterialMetaController::class, 'units']);
$router->post('/stock/units/create', [MaterialMetaController::class, 'createUnit']);
$router->post('/stock/units/delete', [MaterialMetaController::class, 'deleteUnit']);
$router->get('/stock/movements', [StockController::class, 'movements']);
$router->post('/stock/movements/create', [StockController::class, 'createMovement']);
$router->get('/stock/inventory', [StockInventoryController::class, 'index']);
$router->post('/stock/inventory/create', [StockInventoryController::class, 'create']);
$router->get('/stock/inventory/edit', [StockInventoryController::class, 'edit']);
$router->post('/stock/inventory/items/add', [StockInventoryController::class, 'addItem']);
$router->post('/stock/inventory/update', [StockInventoryController::class, 'update']);
$router->post('/stock/inventory/confirm', [StockInventoryController::class, 'confirm']);
$router->get('/stock/alerts', [StockAlertsController::class, 'index']);
$router->get('/stock/reports', [StockReportsController::class, 'index']);
$router->get('/stock/reports/export.csv', [StockReportsController::class, 'exportCsv']);
$router->get('/stock/reports/export.pdf', [StockReportsController::class, 'exportPdf']);

$router->get('/services', [ServiceController::class, 'index']);
$router->post('/services/create', [ServiceController::class, 'create']);
$router->post('/services/update', [ServiceController::class, 'update']);
$router->post('/services/delete', [ServiceController::class, 'delete']);

$router->get('/services/categories', [ServiceCategoryController::class, 'index']);
$router->post('/services/categories/create', [ServiceCategoryController::class, 'create']);
$router->post('/services/categories/delete', [ServiceCategoryController::class, 'delete']);

$router->get('/services/materials', [ServiceMaterialsController::class, 'index']);
$router->post('/services/materials/create', [ServiceMaterialsController::class, 'create']);
$router->post('/services/materials/update', [ServiceMaterialsController::class, 'create']);
$router->post('/services/materials/delete', [ServiceMaterialsController::class, 'delete']);

$router->get('/professionals', [ProfessionalController::class, 'index']);
$router->post('/professionals/create', [ProfessionalController::class, 'create']);
$router->get('/professionals/edit', [ProfessionalController::class, 'edit']);
$router->post('/professionals/edit', [ProfessionalController::class, 'update']);
$router->post('/professionals/delete', [ProfessionalController::class, 'delete']);

$router->get('/blocks', [BlockController::class, 'index']);
$router->post('/blocks/create', [BlockController::class, 'create']);

$router->get('/schedule-rules', [ProfessionalScheduleController::class, 'index']);
$router->post('/schedule-rules/create', [ProfessionalScheduleController::class, 'create']);
$router->post('/schedule-rules/delete', [ProfessionalScheduleController::class, 'delete']);
$router->post('/schedule-rules/delete-day', [ProfessionalScheduleController::class, 'deleteByDay']);

$router->get('/procedures', [ProcedureController::class, 'index']);
$router->post('/procedures/create', [ProcedureController::class, 'create']);
$router->post('/procedures/delete', [ProcedureController::class, 'delete']);
$router->get('/procedures/edit', [ProcedureController::class, 'edit']);
$router->post('/procedures/edit', [ProcedureController::class, 'update']);

$router->post('/procedures/protocols/create', [ProcedureController::class, 'protocolCreate']);
$router->post('/procedures/protocols/update', [ProcedureController::class, 'protocolUpdate']);
$router->post('/procedures/protocols/delete', [ProcedureController::class, 'protocolDelete']);

$router->post('/procedures/steps/create', [ProcedureController::class, 'stepCreate']);
$router->post('/procedures/steps/update', [ProcedureController::class, 'stepUpdate']);
$router->post('/procedures/steps/delete', [ProcedureController::class, 'stepDelete']);

$router->get('/rbac', [RbacController::class, 'index']);
$router->get('/rbac/edit', [RbacController::class, 'edit']);
$router->post('/rbac/edit', [RbacController::class, 'update']);
$router->post('/rbac/clone', [RbacController::class, 'clone']);
$router->post('/rbac/create', [RbacController::class, 'create']);
$router->post('/rbac/reset', [RbacController::class, 'reset']);

$router->get('/patients', [PatientController::class, 'index']);
$router->get('/patients/create', [PatientController::class, 'create']);
$router->post('/patients/create', [PatientController::class, 'store']);
$router->get('/patients/view', [PatientController::class, 'show']);
$router->get('/patients/edit', [PatientController::class, 'edit']);
$router->post('/patients/edit', [PatientController::class, 'update']);
$router->post('/patients/delete', [PatientController::class, 'delete']);
$router->get('/patients/search-json', [PatientController::class, 'searchJson']);
$router->get('/patients/packages-json', [PatientController::class, 'packagesJson']);
$router->get('/patients/export.csv', [PatientController::class, 'exportCsv']);
$router->post('/patients/photo/upload', [PatientController::class, 'uploadPhoto']);
$router->get('/patients/photo', [PatientController::class, 'servePhoto']);

$router->get('/patients/appointments', [\App\Controllers\Patients\PatientAppointmentsController::class, 'index']);

$router->get('/patients/birthdays', [\App\Controllers\Patients\PatientReportsController::class, 'birthdays']);
$router->get('/patients/follow-up', [\App\Controllers\Patients\PatientReportsController::class, 'followUp']);
$router->get('/patients/follow-up/export.pdf', [\App\Controllers\Patients\PatientReportsController::class, 'followUpPdf']);
$router->post('/patients/whatsapp/send-json', [\App\Controllers\Patients\PatientWhatsappController::class, 'sendJson']);

$router->get('/patients/prescriptions', [\App\Controllers\Patients\PrescriptionController::class, 'index']);
$router->post('/patients/prescriptions/create', [\App\Controllers\Patients\PrescriptionController::class, 'store']);
$router->get('/patients/prescription/edit', [\App\Controllers\Patients\PrescriptionController::class, 'edit']);
$router->post('/patients/prescriptions/update', [\App\Controllers\Patients\PrescriptionController::class, 'update']);
$router->post('/patients/prescriptions/delete', [\App\Controllers\Patients\PrescriptionController::class, 'delete']);
$router->get('/patients/prescription/print', [\App\Controllers\Patients\PrescriptionController::class, 'print']);

$router->get('/patients/documents', [\App\Controllers\Patients\PatientDocumentsController::class, 'index']);
$router->post('/patients/documents/upload', [\App\Controllers\Patients\PatientDocumentsController::class, 'upload']);
$router->get('/patients/documents/file', [\App\Controllers\Patients\PatientDocumentsController::class, 'file']);
$router->post('/patients/documents/delete', [\App\Controllers\Patients\PatientDocumentsController::class, 'delete']);

$router->get('/patients/document-sign', [\App\Controllers\Patients\PatientDocumentSignController::class, 'index']);
$router->post('/patients/document-sign/create', [\App\Controllers\Patients\PatientDocumentSignController::class, 'create']);
$router->get('/patients/document-sign/file', [\App\Controllers\Patients\PatientDocumentSignController::class, 'file']);

$router->get('/doc/sign', [\App\Controllers\Patients\PatientDocumentSignController::class, 'publicSign']);
$router->post('/doc/sign/submit', [\App\Controllers\Patients\PatientDocumentSignController::class, 'publicSignSubmit']);
$router->get('/doc/sign/file', [\App\Controllers\Patients\PatientDocumentSignController::class, 'publicFile']);

$router->get('/pub/budget', [\App\Controllers\Public\BudgetViewController::class, 'show']);

$router->get('/patients/timeline', [\App\Controllers\Patients\PatientTimelineController::class, 'index']);
$router->get('/patients/timeline/export.csv', [\App\Controllers\Patients\PatientTimelineController::class, 'exportCsv']);

$router->get('/patients/consultation', [\App\Controllers\Patients\ConsultationController::class, 'show']);
$router->post('/patients/consultation/save', [\App\Controllers\Patients\ConsultationController::class, 'save']);
$router->post('/patients/consultation/attachments/upload', [\App\Controllers\Patients\ConsultationController::class, 'upload']);
$router->get('/patients/consultation/attachments/file', [\App\Controllers\Patients\ConsultationController::class, 'file']);

$router->get('/patients/clinical-sheet', [PatientClinicalSheetController::class, 'show']);
$router->post('/patients/clinical-sheet/allergies/create', [PatientClinicalSheetController::class, 'createAllergy']);
$router->post('/patients/clinical-sheet/allergies/delete', [PatientClinicalSheetController::class, 'deleteAllergy']);
$router->post('/patients/clinical-sheet/conditions/create', [PatientClinicalSheetController::class, 'createCondition']);
$router->post('/patients/clinical-sheet/conditions/delete', [PatientClinicalSheetController::class, 'deleteCondition']);
$router->post('/patients/clinical-sheet/alerts/create', [PatientClinicalSheetController::class, 'createAlert']);
$router->post('/patients/clinical-sheet/alerts/resolve', [PatientClinicalSheetController::class, 'resolveAlert']);
$router->post('/patients/clinical-sheet/alerts/delete', [PatientClinicalSheetController::class, 'deleteAlert']);

$router->get('/patients/portal-access', [PatientPortalAccessController::class, 'show']);
$router->post('/patients/portal-access/ensure', [PatientPortalAccessController::class, 'ensure']);

$router->get('/patients/profile-requests', [PatientProfileChangeRequestController::class, 'index']);
$router->post('/patients/profile-requests/approve', [PatientProfileChangeRequestController::class, 'approve']);
$router->post('/patients/profile-requests/reject', [PatientProfileChangeRequestController::class, 'reject']);

$router->get('/patients/content', [PatientContentController::class, 'index']);
$router->post('/patients/content/create', [PatientContentController::class, 'create']);
$router->post('/patients/content/grant', [PatientContentController::class, 'grant']);

$router->get('/medical-records', [MedicalRecordController::class, 'index']);
$router->get('/medical-records/create', [MedicalRecordController::class, 'create']);
$router->post('/medical-records/create', [MedicalRecordController::class, 'store']);
$router->get('/medical-records/edit', [MedicalRecordController::class, 'edit']);
$router->post('/medical-records/edit', [MedicalRecordController::class, 'update']);
$router->post('/medical-records/audio/transcribe', [\App\Controllers\MedicalRecords\MedicalRecordAudioController::class, 'transcribe']);
$router->post('/medical-records/audio/transcribe-json', [\App\Controllers\MedicalRecords\MedicalRecordAudioController::class, 'transcribeJson']);
$router->get('/medical-records/audio/transcription-status', [\App\Controllers\MedicalRecords\MedicalRecordAudioController::class, 'transcriptionStatus']);

$router->get('/medical-record-templates', [MedicalRecordTemplateController::class, 'index']);
$router->get('/medical-record-templates/create', [MedicalRecordTemplateController::class, 'create']);
$router->post('/medical-record-templates/create', [MedicalRecordTemplateController::class, 'store']);
$router->get('/medical-record-templates/edit', [MedicalRecordTemplateController::class, 'edit']);
$router->post('/medical-record-templates/edit', [MedicalRecordTemplateController::class, 'update']);

$router->get('/medical-images', [MedicalImageController::class, 'index']);
$router->post('/medical-images/upload', [MedicalImageController::class, 'upload']);
$router->post('/medical-images/upload-pair', [MedicalImageController::class, 'uploadPair']);
$router->get('/medical-images/timeline', [MedicalImageController::class, 'timeline']);
$router->get('/medical-images/compare', [MedicalImageController::class, 'compare']);
$router->get('/medical-images/file', [MedicalImageController::class, 'file']);
$router->get('/medical-images/annotate', [MedicalImageController::class, 'annotate']);
$router->get('/medical-images/annotations.json', [MedicalImageController::class, 'annotationsJson']);
$router->post('/medical-images/annotations/create', [MedicalImageController::class, 'annotationsCreate']);
$router->post('/medical-images/annotations/delete', [MedicalImageController::class, 'annotationsDelete']);
$router->post('/medical-images/crop', [MedicalImageController::class, 'crop']);

$router->get('/medical-images/moderation', [PatientUploadModerationController::class, 'index']);
$router->post('/medical-images/moderation/approve', [PatientUploadModerationController::class, 'approve']);
$router->post('/medical-images/moderation/reject', [PatientUploadModerationController::class, 'reject']);

$router->get('/anamnesis/templates', [AnamnesisController::class, 'templates']);
$router->get('/anamnesis/templates/create', [AnamnesisController::class, 'createTemplate']);
$router->post('/anamnesis/templates/create', [AnamnesisController::class, 'storeTemplate']);
$router->get('/anamnesis/templates/edit', [AnamnesisController::class, 'editTemplate']);
$router->post('/anamnesis/templates/edit', [AnamnesisController::class, 'updateTemplate']);

$router->get('/anamnesis', [AnamnesisController::class, 'index']);
$router->get('/anamnesis/fill', [AnamnesisController::class, 'fill']);
$router->post('/anamnesis/fill', [AnamnesisController::class, 'submit']);
$router->get('/anamnesis/response', [AnamnesisController::class, 'response']);
$router->get('/anamnesis/export', [AnamnesisController::class, 'export']);
$router->get('/anamnesis/export-pdf', [AnamnesisController::class, 'exportPdf']);
$router->post('/anamnesis/send-link', [AnamnesisController::class, 'sendLink']);

$router->get('/consent-terms', [ConsentController::class, 'terms']);
$router->get('/consent-terms/create', [ConsentController::class, 'createTerm']);
$router->post('/consent-terms/create', [ConsentController::class, 'storeTerm']);
$router->get('/consent-terms/edit', [ConsentController::class, 'editTerm']);
$router->post('/consent-terms/edit', [ConsentController::class, 'updateTerm']);

$router->get('/consent', [ConsentController::class, 'index']);
$router->get('/consent/accept', [ConsentController::class, 'accept']);
$router->post('/consent/accept', [ConsentController::class, 'submit']);
$router->get('/consent/export', [ConsentController::class, 'export']);
$router->get('/signatures/file', [ConsentController::class, 'signatureFile']);

$router->get('/sys/dashboard', [\App\Controllers\Dashboard\SystemDashboardController::class, 'index']);

$router->get('/sys/clinics', [SystemClinicController::class, 'index']);
$router->get('/sys/clinics/create', [SystemClinicController::class, 'create']);
$router->post('/sys/clinics/create', [SystemClinicController::class, 'store']);
$router->get('/sys/clinics/edit', [SystemClinicController::class, 'edit']);
$router->post('/sys/clinics/update', [SystemClinicController::class, 'update']);
$router->post('/sys/clinics/set-status', [SystemClinicController::class, 'setStatus']);
$router->post('/sys/clinics/delete', [SystemClinicController::class, 'delete']);
$router->post('/sys/clinics/impersonate', [SystemClinicController::class, 'impersonate']);
$router->post('/sys/impersonate/stop', [\App\Controllers\System\ImpersonationController::class, 'stop']);

$router->get('/sys/billing', [SystemBillingAdminController::class, 'index']);
$router->get('/sys/billing/view', [SystemBillingAdminController::class, 'details']);
$router->post('/sys/billing/set-plan', [SystemBillingAdminController::class, 'setPlan']);
$router->post('/sys/billing/set-status', [SystemBillingAdminController::class, 'setStatus']);
$router->post('/sys/billing/set-gateway', [SystemBillingAdminController::class, 'setGateway']);
$router->post('/sys/billing/ensure-gateway', [SystemBillingAdminController::class, 'ensureGateway']);
$router->post('/sys/billing/grant-month', [SystemBillingAdminController::class, 'grantMonth']);
$router->post('/sys/billing/free-period', [SystemBillingAdminController::class, 'grantFreePeriod']);
$router->post('/sys/billing/free-period/end', [SystemBillingAdminController::class, 'endFreePeriod']);
$router->post('/sys/billing/free-period/resync', [SystemBillingAdminController::class, 'resyncFreePeriod']);
$router->post('/sys/billing/skip-month', [SystemBillingAdminController::class, 'skipMonth']);

$router->get('/sys/billing-events', [\App\Controllers\System\SystemBillingEventsController::class, 'index']);
$router->get('/sys/billing-events/show', [\App\Controllers\System\SystemBillingEventsController::class, 'show']);
$router->post('/sys/billing-events/reprocess', [\App\Controllers\System\SystemBillingEventsController::class, 'reprocess']);

$router->get('/sys/plans', [SystemPlanAdminController::class, 'index']);
$router->post('/sys/plans/create', [SystemPlanAdminController::class, 'create']);
$router->post('/sys/plans/update', [SystemPlanAdminController::class, 'update']);
$router->post('/sys/plans/set-status', [SystemPlanAdminController::class, 'setStatus']);

$router->get('/sys/settings/google-oauth', [\App\Controllers\System\SystemGoogleOauthSettingsController::class, 'index']);
$router->post('/sys/settings/google-oauth', [\App\Controllers\System\SystemGoogleOauthSettingsController::class, 'submit']);

$router->get('/sys/settings/billing', [\App\Controllers\System\SystemSettingsController::class, 'billing']);
$router->post('/sys/settings/billing', [\App\Controllers\System\SystemSettingsController::class, 'billingSubmit']);

$router->get('/sys/settings/pilot', [\App\Controllers\System\SystemSettingsController::class, 'pilot']);
$router->post('/sys/settings/pilot', [\App\Controllers\System\SystemSettingsController::class, 'pilotSubmit']);

$router->get('/sys/settings/seo', [\App\Controllers\System\SystemSettingsController::class, 'seo']);
$router->post('/sys/settings/seo', [\App\Controllers\System\SystemSettingsController::class, 'seoSubmit']);

$router->get('/sys/settings/support', [\App\Controllers\System\SystemSettingsController::class, 'support']);
$router->post('/sys/settings/support', [\App\Controllers\System\SystemSettingsController::class, 'supportSubmit']);

$router->get('/sys/settings/mail', [\App\Controllers\System\SystemSettingsController::class, 'mail']);
$router->post('/sys/settings/mail', [\App\Controllers\System\SystemSettingsController::class, 'mailSubmit']);
$router->post('/sys/settings/mail/test', [\App\Controllers\System\SystemSettingsController::class, 'mailTest']);

$router->get('/sys/settings/dev-alerts', [\App\Controllers\System\SystemSettingsController::class, 'devAlerts']);
$router->post('/sys/settings/dev-alerts', [\App\Controllers\System\SystemSettingsController::class, 'devAlertsSubmit']);

$router->get('/sys/settings/whatsapp', [\App\Controllers\System\SystemSettingsController::class, 'whatsapp']);
$router->post('/sys/settings/whatsapp', [\App\Controllers\System\SystemSettingsController::class, 'whatsappSubmit']);

$router->get('/sys/settings/ai', [\App\Controllers\System\SystemSettingsController::class, 'ai']);
$router->post('/sys/settings/ai', [\App\Controllers\System\SystemSettingsController::class, 'aiSubmit']);
$router->post('/sys/settings/ai/wallet', [\App\Controllers\System\AiWalletController::class, 'saveSettings']);
$router->post('/sys/settings/ai/wallet/recharge', [\App\Controllers\System\AiWalletController::class, 'manualRecharge']);

$router->get('/support/chat/bootstrap', [\App\Controllers\Support\SupportChatController::class, 'bootstrap']);
$router->post('/support/chat/message', [\App\Controllers\Support\SupportChatController::class, 'message']);
$router->get('/support/chat/history', [\App\Controllers\Support\SupportChatController::class, 'history']);

$router->get('/sys/support/tickets', [\App\Controllers\System\SystemSupportTicketsController::class, 'index']);
$router->get('/sys/support/tickets/show', [\App\Controllers\System\SystemSupportTicketsController::class, 'show']);
$router->post('/sys/support/tickets/status', [\App\Controllers\System\SystemSupportTicketsController::class, 'status']);
$router->post('/sys/support/tickets/note', [\App\Controllers\System\SystemSupportTicketsController::class, 'note']);
$router->post('/sys/support/tickets/resolve', [\App\Controllers\System\SystemSupportTicketsController::class, 'resolve']);
$router->post('/sys/support/tickets/resend-notification', [\App\Controllers\System\SystemSupportTicketsController::class, 'resendNotification']);

$router->get('/sys/support/whatsapp', [\App\Controllers\System\SystemSupportWhatsappController::class, 'index']);
$router->get('/sys/support/whatsapp/status-json', [\App\Controllers\System\SystemSupportWhatsappController::class, 'statusJson']);
$router->post('/sys/support/whatsapp/connect', [\App\Controllers\System\SystemSupportWhatsappController::class, 'connect']);
$router->post('/sys/support/whatsapp/disconnect', [\App\Controllers\System\SystemSupportWhatsappController::class, 'disconnect']);
$router->post('/sys/support/whatsapp/phones/save', [\App\Controllers\System\SystemSupportWhatsappController::class, 'phoneSave']);
$router->post('/sys/support/whatsapp/phones/delete', [\App\Controllers\System\SystemSupportWhatsappController::class, 'phoneDelete']);
$router->post('/sys/support/whatsapp/phones/toggle', [\App\Controllers\System\SystemSupportWhatsappController::class, 'phoneToggle']);
$router->post('/sys/support/whatsapp/test', [\App\Controllers\System\SystemSupportWhatsappController::class, 'test']);

$router->get('/sys/support/kb', [\App\Controllers\System\SystemSupportKbController::class, 'index']);
$router->get('/sys/support/kb/export.md', [\App\Controllers\System\SystemSupportKbController::class, 'export']);
$router->post('/sys/support/kb/generate', [\App\Controllers\System\SystemSupportKbController::class, 'generate']);
$router->post('/sys/support/kb/approve', [\App\Controllers\System\SystemSupportKbController::class, 'approve']);
$router->post('/sys/support/kb/reject', [\App\Controllers\System\SystemSupportKbController::class, 'reject']);
$router->post('/sys/support/kb/save', [\App\Controllers\System\SystemSupportKbController::class, 'save']);
$router->post('/sys/support/kb/delete', [\App\Controllers\System\SystemSupportKbController::class, 'delete']);

$router->get('/sys/support/settings', [\App\Controllers\System\SystemSupportSettingsController::class, 'index']);
$router->post('/sys/support/settings', [\App\Controllers\System\SystemSupportSettingsController::class, 'submit']);

$router->get('/sys/settings/server', [\App\Controllers\System\SystemSettingsController::class, 'serverRequirements']);
$router->post('/sys/settings/server', [\App\Controllers\System\SystemSettingsController::class, 'serverSubmit']);
$router->post('/sys/settings/server/migrate', [\App\Controllers\System\SystemSettingsController::class, 'serverMigrate']);
$router->post('/sys/settings/server/migrations-mark', [\App\Controllers\System\SystemSettingsController::class, 'serverMarkMigrations']);

$router->get('/sys/error-logs', [SystemErrorLogController::class, 'index']);
$router->get('/sys/error-logs/view', [SystemErrorLogController::class, 'details']);

$router->get('/sys/queue-jobs', [SystemQueueJobController::class, 'index']);
$router->post('/sys/queue-jobs/retry', [SystemQueueJobController::class, 'retry']);
$router->post('/sys/queue-jobs/enqueue-test', [SystemQueueJobController::class, 'enqueueTest']);

$router->get('/sys/legal-owner-documents', [SystemLegalOwnerDocumentsController::class, 'index']);
$router->get('/sys/legal-owner-documents/edit', [SystemLegalOwnerDocumentsController::class, 'edit']);
$router->post('/sys/legal-owner-documents/save', [SystemLegalOwnerDocumentsController::class, 'save']);

$router->get('/sys/legal-owner-acceptances', [SystemLegalOwnerAcceptancesController::class, 'index']);
