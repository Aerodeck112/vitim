<?php

use App\Http\Controllers\Admin\AiController;
use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DriveController as AdminDriveController;
use App\Http\Controllers\Admin\MonitorController;
use App\Http\Controllers\Admin\OfficeController as AdminOfficeController;
use App\Http\Controllers\Admin\OrganizationController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SiteController;
use App\Http\Controllers\Admin\SiteHealthController;
use App\Http\Controllers\Admin\SubscriptionController;
use App\Http\Controllers\Admin\SystemController;
use App\Http\Controllers\Admin\VoiceController as AdminVoiceController;
use App\Http\Controllers\Admin\WorkLogController;
use App\Http\Controllers\Api\V1 as Api;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\SetupController;
use App\Http\Controllers\Auth\TwoFactorController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Portal;
use App\Http\Middleware\LogApiRequest;
use Illuminate\Support\Facades\Route;

// --- vizitatori ---
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:20,1');
    Route::get('/parola', [PasswordController::class, 'request'])->name('password.request');
    Route::post('/parola', [PasswordController::class, 'email'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/parola/{token}', [PasswordController::class, 'edit'])->name('password.reset');
    Route::post('/parola/noua', [PasswordController::class, 'update'])->middleware('throttle:10,1')->name('password.update');
    Route::get('/setup', [SetupController::class, 'show'])->name('setup');
    Route::post('/setup', [SetupController::class, 'store'])->middleware('throttle:5,1');
});

// --- autentificat, înainte de 2FA ---
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/2fa', [TwoFactorController::class, 'challenge'])->name('2fa.challenge');
    Route::post('/2fa', [TwoFactorController::class, 'verify'])->middleware('throttle:10,1');
    Route::get('/2fa/activare', [TwoFactorController::class, 'setup'])->name('2fa.setup');
    Route::post('/2fa/activare', [TwoFactorController::class, 'confirm'])->middleware('throttle:10,1');
});

// --- API intern v1 (sesiune + CSRF; vezi docs/VITIM-AI-API.md) ---
Route::prefix('api/v1')->name('api.')->middleware(['auth', '2fa', 'throttle:api-v1', LogApiRequest::class])->group(function () {
    Route::prefix('admin')->name('admin.')->middleware('platform')->group(function () {
        Route::get('organizations', [Api\Admin\OrganizationController::class, 'index'])->name('organizations.index');
        Route::post('organizations', [Api\Admin\OrganizationController::class, 'store'])->name('organizations.store');
        Route::get('organizations/{organization}', [Api\Admin\OrganizationController::class, 'show'])->whereNumber('organization')->name('organizations.show');
        Route::patch('organizations/{organization}', [Api\Admin\OrganizationController::class, 'update'])->whereNumber('organization')->name('organizations.update');
    });

    Route::prefix('orgs/{organization}')->middleware('org')->group(function () {
        $id = '[0-9]+';
        Route::get('sites', [Api\SiteController::class, 'index'])->middleware('can:view_reports')->name('sites.index');
        Route::post('sites', [Api\SiteController::class, 'store'])->middleware('can:manage_sites')->name('sites.store');
        Route::get('sites/{site}', [Api\SiteController::class, 'show'])->middleware('can:view_reports')->where('site', $id)->name('sites.show');
        Route::patch('sites/{site}', [Api\SiteController::class, 'update'])->middleware('can:manage_sites')->where('site', $id)->name('sites.update');
        Route::post('sites/{site}/rotate-keys', [Api\SiteController::class, 'rotateKeys'])->middleware('can:manage_sites')->where('site', $id)->name('sites.rotate');

        Route::get('agents', [Api\AgentController::class, 'index'])->middleware('can:view_reports')->name('agents.index');
        Route::post('agents', [Api\AgentController::class, 'store'])->middleware('can:manage_agents')->name('agents.store');
        Route::get('agents/{agent}', [Api\AgentController::class, 'show'])->middleware('can:view_reports')->where('agent', $id)->name('agents.show');
        Route::patch('agents/{agent}', [Api\AgentController::class, 'update'])->middleware('can:manage_agents')->where('agent', $id)->name('agents.update');
        Route::delete('agents/{agent}', [Api\AgentController::class, 'destroy'])->middleware('can:manage_agents')->where('agent', $id)->name('agents.destroy');

        Route::get('users', [Api\MemberController::class, 'index'])->middleware('can:manage_users')->name('users.index');
        Route::post('users', [Api\MemberController::class, 'store'])->middleware('can:manage_users')->name('users.store');
        Route::patch('users/{member}', [Api\MemberController::class, 'update'])->middleware('can:manage_users')->where('member', $id)->name('users.update');
        Route::delete('users/{member}', [Api\MemberController::class, 'destroy'])->middleware('can:manage_users')->where('member', $id)->name('users.destroy');

        Route::get('contacts', [Api\ContactController::class, 'index'])->middleware('can:view_contacts')->name('contacts.index');
        Route::post('contacts', [Api\ContactController::class, 'store'])->middleware('can:manage_contacts')->name('contacts.store');
        Route::get('contacts/{contact}', [Api\ContactController::class, 'show'])->middleware('can:view_contacts')->where('contact', $id)->name('contacts.show');
        Route::patch('contacts/{contact}', [Api\ContactController::class, 'update'])->middleware('can:manage_contacts')->where('contact', $id)->name('contacts.update');
        Route::delete('contacts/{contact}', [Api\ContactController::class, 'destroy'])->middleware('can:delete_data')->where('contact', $id)->name('contacts.destroy');
        Route::get('contacts/{contact}/consents', [Api\ContactController::class, 'consents'])->middleware('can:view_contacts')->where('contact', $id)->name('contacts.consents');
        Route::post('contacts/{contact}/consents', [Api\ContactController::class, 'recordConsent'])->middleware('can:manage_consent')->where('contact', $id)->name('contacts.consents.store');

        Route::get('leads', [Api\LeadController::class, 'index'])->middleware('can:view_leads')->name('leads.index');
        Route::post('leads', [Api\LeadController::class, 'store'])->middleware('can:manage_leads')->name('leads.store');
        Route::get('leads/{lead}', [Api\LeadController::class, 'show'])->middleware('can:view_leads')->where('lead', $id)->name('leads.show');
        Route::patch('leads/{lead}', [Api\LeadController::class, 'update'])->middleware('can:manage_leads')->where('lead', $id)->name('leads.update');
        Route::delete('leads/{lead}', [Api\LeadController::class, 'destroy'])->middleware('can:delete_data')->where('lead', $id)->name('leads.destroy');
    });
});

// --- aplicația ---
Route::middleware(['auth', '2fa'])->group(function () {
    Route::get('/', [HomeController::class, 'home'])->name('home');

    // echipa VITIM
    Route::prefix('admin')->name('admin.')->middleware('platform')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('organizations.index');
        Route::get('/site-uri', [DashboardController::class, 'sites'])->name('sites.index');
        Route::get('/agenti', [DashboardController::class, 'agents'])->name('agents.index');
        Route::get('/utilizatori', [DashboardController::class, 'users'])->name('users.index');
        Route::get('/agent-ai', [AiController::class, 'show'])->name('ai');
        Route::put('/agent-ai/cheie', [AiController::class, 'saveKey'])->middleware('throttle:10,1')->name('ai.key');
        Route::delete('/agent-ai/cheie', [AiController::class, 'clearKey'])->middleware('throttle:10,1')->name('ai.key.clear');
        Route::post('/agent-ai/test', [AiController::class, 'test'])->middleware('throttle:20,1')->name('ai.test');
        Route::post('/agent-ai/site-uri/{site}', [AiController::class, 'toggle'])->whereNumber('site')->middleware('throttle:120,1')->name('ai.toggle');
        Route::post('/agent-ai/toate', [AiController::class, 'bulk'])->middleware('throttle:10,1')->name('ai.bulk');
        Route::put('/agent-ai/voce', [AdminVoiceController::class, 'save'])->middleware('throttle:10,1')->name('voice.key');
        Route::delete('/agent-ai/voce', [AdminVoiceController::class, 'clear'])->middleware('throttle:10,1')->name('voice.key.clear');
        Route::put('/agent-ai/drive', [AdminDriveController::class, 'save'])->middleware('throttle:10,1')->name('drive.key');
        Route::delete('/agent-ai/drive', [AdminDriveController::class, 'clear'])->middleware('throttle:10,1')->name('drive.key.clear');
        Route::get('/sistem', [SystemController::class, 'show'])->name('system');
        Route::post('/sistem/actualizare', [SystemController::class, 'upload'])->middleware('throttle:5,1')->name('system.upload');
        Route::post('/sistem/actualizare-urcata', [SystemController::class, 'applyPending'])->middleware('throttle:5,1')->name('system.pending');
        Route::get('/noutati', [AnnouncementController::class, 'index'])->name('announcements.index');
        Route::put('/noutati/setari', [AnnouncementController::class, 'settings'])->name('announcements.settings');
        Route::get('/noutati/nou', [AnnouncementController::class, 'create'])->name('announcements.create');
        Route::post('/noutati', [AnnouncementController::class, 'store'])->name('announcements.store');
        Route::get('/noutati/{announcement}', [AnnouncementController::class, 'edit'])->whereNumber('announcement')->name('announcements.edit');
        Route::put('/noutati/{announcement}', [AnnouncementController::class, 'update'])->whereNumber('announcement')->name('announcements.update');
        Route::get('/noutati/{announcement}/previzualizare', [AnnouncementController::class, 'preview'])->whereNumber('announcement')->name('announcements.preview');
        Route::post('/noutati/{announcement}/test', [AnnouncementController::class, 'test'])->whereNumber('announcement')->middleware('throttle:10,1')->name('announcements.test');
        Route::post('/noutati/{announcement}/trimite', [AnnouncementController::class, 'send'])->whereNumber('announcement')->name('announcements.send');
        Route::post('/noutati/{announcement}/opreste', [AnnouncementController::class, 'cancel'])->whereNumber('announcement')->name('announcements.cancel');
        Route::delete('/noutati/{announcement}', [AnnouncementController::class, 'destroy'])->whereNumber('announcement')->name('announcements.destroy');
        Route::get('/birou', AdminOfficeController::class)->name('office');
        Route::get('/monitorizare', [MonitorController::class, 'show'])->name('monitor');
        Route::put('/monitorizare', [MonitorController::class, 'settings'])->name('monitor.settings');
        Route::post('/monitorizare/actualizari', [MonitorController::class, 'updates'])->name('monitor.updates');
        Route::post('/monitorizare/trimite', [MonitorController::class, 'send'])->middleware('throttle:6,1')->name('monitor.send');
        Route::post('/abonamente/activeaza-expirate', [SubscriptionController::class, 'activateExpired'])->name('subscriptions.activate');
        Route::get('/clienti/nou', [OrganizationController::class, 'create'])->name('organizations.create');
        Route::post('/clienti', [OrganizationController::class, 'store'])->name('organizations.store');
        Route::prefix('clienti/{organization}')->middleware('org')->group(function () {
            Route::get('/', [OrganizationController::class, 'show'])->name('organizations.show');
            Route::put('/abonament', [SubscriptionController::class, 'update'])->name('organizations.subscription');
            Route::post('/site-uri', [SiteController::class, 'store'])->name('sites.store');
            Route::post('/utilizatori/{member}/invitatie', [OrganizationController::class, 'resendInvite'])->whereNumber('member')->middleware('throttle:10,1')->name('organizations.resend');
            Route::post('/site-uri/{site}/chei', [SiteController::class, 'rotate'])->whereNumber('site')->name('sites.rotate');
            Route::get('/site-uri/{site}', [SiteHealthController::class, 'show'])->whereNumber('site')->name('sites.health');
            Route::post('/site-uri/{site}/audit', [SiteHealthController::class, 'audit'])->whereNumber('site')->middleware('throttle:10,1')->name('sites.audit');
            Route::post('/site-uri/{site}/remediere', [SiteHealthController::class, 'command'])->whereNumber('site')->middleware('throttle:20,1')->name('sites.command');
            Route::post('/site-uri/{site}/pilot-actualizari', [SiteHealthController::class, 'updates'])->whereNumber('site')->name('sites.updates');
            Route::post('/site-uri/{site}/pilot-actualizari/ruleaza', [SiteHealthController::class, 'updatesRun'])->whereNumber('site')->middleware('throttle:6,1')->name('sites.updates.run');
            Route::post('/site-uri/{site}/pilot-seo', [SiteHealthController::class, 'autopilot'])->whereNumber('site')->name('sites.autopilot');
            Route::post('/site-uri/{site}/pilot-seo/ruleaza', [SiteHealthController::class, 'autopilotRun'])->whereNumber('site')->middleware('throttle:10,1')->name('sites.autopilot.run');
            Route::get('/rapoarte', [ReportController::class, 'index'])->name('reports.index');
            Route::post('/servicii', [ReportController::class, 'services'])->name('reports.services');
            Route::get('/rapoarte/{period}', [ReportController::class, 'edit'])->where('period', '\d{4}-\d{2}')->name('reports.edit');
            Route::put('/rapoarte/{period}', [ReportController::class, 'update'])->where('period', '\d{4}-\d{2}')->name('reports.update');
            Route::post('/rapoarte/{period}/retrage', [ReportController::class, 'unpublish'])->where('period', '\d{4}-\d{2}')->name('reports.unpublish');
            Route::get('/lucrari', [WorkLogController::class, 'index'])->name('worklogs.index');
            Route::post('/lucrari', [WorkLogController::class, 'store'])->name('worklogs.store');
            Route::get('/lucrari/{log}/editare', [WorkLogController::class, 'edit'])->whereNumber('log')->name('worklogs.edit');
            Route::put('/lucrari/{log}', [WorkLogController::class, 'update'])->whereNumber('log')->name('worklogs.update');
            Route::delete('/lucrari/{log}', [WorkLogController::class, 'destroy'])->whereNumber('log')->name('worklogs.destroy');
        });
    });

    // dashboardul firmei (permisiunile se verifică pe fiecare rută; butoanele din pagini doar le reflectă)
    Route::prefix('app/{organization}')->name('portal.')->middleware('org')->group(function () {
        $id = '[0-9]+';
        Route::get('/', [Portal\OverviewController::class, 'show'])->middleware('can:view_reports')->name('home');
        Route::get('/birou', Portal\OfficeController::class)->middleware('can:view_reports')->name('office');
        Route::get('/acum', Portal\LiveController::class)->middleware('throttle:60,1')->name('live');
        Route::get('/in-curand/{section}', [Portal\OverviewController::class, 'upcoming'])->middleware('can:view_reports')->name('upcoming');

        Route::get('/agent', [Portal\AgentController::class, 'index'])->middleware('can:view_reports')->name('agents.index');
        Route::post('/agent', [Portal\AgentController::class, 'store'])->middleware('can:manage_agents')->name('agents.store');
        Route::get('/agent/{agent}', [Portal\AgentController::class, 'edit'])->middleware('can:view_reports')->where('agent', $id)->name('agents.edit');
        Route::put('/agent/{agent}', [Portal\AgentController::class, 'update'])->middleware('can:manage_agents')->where('agent', $id)->name('agents.update');
        Route::get('/agent/{agent}/site', [Portal\AgentKnowledgeController::class, 'show'])->middleware('can:view_reports')->where('agent', $id)->name('agents.knowledge');
        Route::post('/agent/{agent}/site/citeste', [Portal\AgentKnowledgeController::class, 'learn'])->middleware(['can:manage_knowledge', 'throttle:6,1'])->where('agent', $id)->name('agents.knowledge.learn');
        Route::post('/agent/{agent}/site/auto', [Portal\AgentKnowledgeController::class, 'auto'])->middleware('can:manage_knowledge')->where('agent', $id)->name('agents.knowledge.auto');
        Route::post('/agent/{agent}/site/pagini/{page}', [Portal\AgentKnowledgeController::class, 'page'])->middleware('can:manage_knowledge')->where(['agent' => $id, 'page' => $id])->name('agents.knowledge.page');
        Route::put('/agent/{agent}/widget', [Portal\AgentController::class, 'widget'])->middleware('can:manage_agents')->where('agent', $id)->name('agents.widget');
        // testul consumă din plafonul de cost AI, deci cere drept de administrare a agentului
        Route::get('/agent/{agent}/test', [Portal\AgentTestController::class, 'show'])->middleware('can:manage_agents')->where('agent', $id)->name('agents.test');
        Route::post('/agent/{agent}/test', [Portal\AgentTestController::class, 'send'])->middleware(['can:manage_agents', 'throttle:agent-test'])->where('agent', $id)->name('agents.test.send');

        Route::get('/contacte', [Portal\ContactController::class, 'index'])->middleware('can:view_contacts')->name('contacts.index');
        Route::get('/contacte/nou', [Portal\ContactController::class, 'create'])->middleware('can:manage_contacts')->name('contacts.create');
        Route::get('/contacte/import', [Portal\ContactImportController::class, 'show'])->middleware('can:manage_contacts')->name('contacts.import');
        Route::post('/contacte/import', [Portal\ContactImportController::class, 'store'])->middleware(['can:manage_contacts', 'can:manage_consent', 'throttle:10,1'])->name('contacts.import.store');
        Route::post('/contacte/actiuni', Portal\ContactBulkController::class)->middleware(['can:manage_contacts', 'throttle:20,1'])->name('contacts.bulk');
        Route::post('/contacte', [Portal\ContactController::class, 'store'])->middleware('can:manage_contacts')->name('contacts.store');
        Route::get('/contacte/{contact}', [Portal\ContactController::class, 'show'])->middleware('can:view_contacts')->where('contact', $id)->name('contacts.show');
        Route::get('/contacte/{contact}/editare', [Portal\ContactController::class, 'edit'])->middleware('can:manage_contacts')->where('contact', $id)->name('contacts.edit');
        Route::put('/contacte/{contact}', [Portal\ContactController::class, 'update'])->middleware('can:manage_contacts')->where('contact', $id)->name('contacts.update');
        Route::delete('/contacte/{contact}', [Portal\ContactController::class, 'destroy'])->middleware('can:delete_data')->where('contact', $id)->name('contacts.destroy');
        Route::post('/contacte/{contact}/consimtamant', [Portal\ContactController::class, 'consent'])->middleware('can:manage_consent')->where('contact', $id)->name('contacts.consent');

        Route::get('/site-uri/{site}', [Portal\SiteReportController::class, 'show'])->middleware('can:view_reports')->where('site', $id)->name('sites.report');
        Route::get('/site-uri/{site}/clasament', [Portal\RankingController::class, 'show'])->middleware('can:view_reports')->where('site', $id)->name('sites.rankings');
        Route::post('/site-uri/{site}/clasament', [Portal\RankingController::class, 'refresh'])->middleware(['can:manage_sites', 'throttle:6,1'])->where('site', $id)->name('sites.rankings.refresh');
        Route::get('/conversatii', [Portal\ConversationController::class, 'index'])->middleware('can:view_contacts')->name('conversations.index');
        Route::get('/conversatii/{conversation}', [Portal\ConversationController::class, 'show'])->middleware('can:view_contacts')->where('conversation', $id)->name('conversations.show');
        Route::get('/conversatii/{conversation}/mesaje', [Portal\ConversationController::class, 'poll'])->middleware('can:view_contacts')->where('conversation', $id)->name('conversations.poll');
        Route::post('/conversatii/{conversation}/raspuns', [Portal\ConversationController::class, 'reply'])->middleware('can:handle_conversations')->where('conversation', $id)->name('conversations.reply');
        Route::post('/conversatii/{conversation}/actiune', [Portal\ConversationController::class, 'action'])->middleware('can:handle_conversations')->where('conversation', $id)->name('conversations.action');
        Route::post('/conversatii/{conversation}/scrie', [Portal\ConversationController::class, 'typing'])->middleware('can:handle_conversations')->where('conversation', $id)->name('conversations.typing');
        Route::middleware('can:manage_campaigns')->group(function () use ($id) {
            Route::get('/social', [Portal\SocialController::class, 'index'])->name('social');
            Route::post('/social/plan', [Portal\SocialController::class, 'plan'])->middleware('throttle:20,1')->name('social.plan');
            Route::put('/social/setari', [Portal\SocialController::class, 'settings'])->name('social.settings');
            Route::post('/social/postari', [Portal\SocialController::class, 'store'])->name('social.store');
            Route::get('/social/postari/{post}', [Portal\SocialController::class, 'show'])->where('post', $id)->name('social.show');
            Route::put('/social/postari/{post}', [Portal\SocialController::class, 'update'])->where('post', $id)->name('social.update');
            Route::post('/social/postari/{post}/stare', [Portal\SocialController::class, 'status'])->where('post', $id)->name('social.status');
            Route::post('/social/postari/{post}/rescrie', [Portal\SocialController::class, 'rewrite'])->middleware('throttle:20,1')->where('post', $id)->name('social.rewrite');
            Route::get('/social/materiale', [Portal\SocialController::class, 'media'])->name('social.media');
            Route::post('/social/materiale', [Portal\SocialController::class, 'upload'])->middleware('throttle:20,1')->name('social.media.upload');
            Route::post('/social/materiale/site', [Portal\SocialController::class, 'collect'])->middleware('throttle:20,1')->name('social.media.collect');
            Route::get('/social/materiale/{asset}/fisier', [Portal\SocialController::class, 'file'])->where('asset', $id)->name('social.media.file');
            Route::delete('/social/materiale/{asset}', [Portal\SocialController::class, 'deleteAsset'])->where('asset', $id)->name('social.media.delete');
            Route::put('/social/drive', [Portal\SocialController::class, 'driveConnect'])->middleware('throttle:20,1')->name('social.drive');
            Route::delete('/social/drive', [Portal\SocialController::class, 'driveDisconnect'])->name('social.drive.disconnect');
            Route::post('/social/drive/citeste', [Portal\SocialController::class, 'driveSync'])->middleware('throttle:20,1')->name('social.drive.sync');
            Route::put('/social/meta', [Portal\SocialController::class, 'connect'])->middleware('throttle:20,1')->name('social.meta');
            Route::delete('/social/meta', [Portal\SocialController::class, 'disconnect'])->name('social.meta.disconnect');
            Route::post('/social/meta/citeste', [Portal\SocialController::class, 'sync'])->middleware('throttle:20,1')->name('social.meta.sync');
            Route::post('/social/postari/{post}/voce', [Portal\SocialController::class, 'voice'])->middleware('throttle:20,1')->where('post', $id)->name('social.voice');
            Route::get('/social/postari/{post}/voce', [Portal\SocialController::class, 'voiceFile'])->where('post', $id)->name('social.voice.file');
            Route::delete('/social/postari/{post}/voce', [Portal\SocialController::class, 'voiceDelete'])->where('post', $id)->name('social.voice.delete');
            Route::delete('/social/postari/{post}', [Portal\SocialController::class, 'destroy'])->where('post', $id)->name('social.destroy');
        });
        Route::get('/campanii', [Portal\CampaignController::class, 'index'])->middleware('can:manage_campaigns')->name('campaigns.index');
        Route::post('/campanii', [Portal\CampaignController::class, 'store'])->middleware('can:manage_campaigns')->name('campaigns.store');
        Route::get('/campanii/{campaign}', [Portal\CampaignController::class, 'show'])->middleware('can:manage_campaigns')->where('campaign', $id)->name('campaigns.show');
        Route::put('/campanii/{campaign}', [Portal\CampaignController::class, 'update'])->middleware('can:manage_campaigns')->where('campaign', $id)->name('campaigns.update');
        Route::post('/campanii/{campaign}/test', [Portal\CampaignController::class, 'test'])->middleware(['can:manage_campaigns', 'throttle:10,1'])->where('campaign', $id)->name('campaigns.test');
        Route::post('/campanii/{campaign}/aprobare', [Portal\CampaignController::class, 'approve'])->middleware('can:manage_campaigns')->where('campaign', $id)->name('campaigns.approve');
        Route::post('/campanii/{campaign}/reluare', [Portal\CampaignController::class, 'relaunch'])->middleware('can:manage_campaigns')->where('campaign', $id)->name('campaigns.relaunch');
        Route::post('/campanii/{campaign}/actiune', [Portal\CampaignController::class, 'action'])->middleware('can:manage_campaigns')->where('campaign', $id)->name('campaigns.action');
        Route::get('/automatizari', [Portal\FlowController::class, 'index'])->middleware('can:manage_campaigns')->name('flows.index');
        Route::post('/automatizari', [Portal\FlowController::class, 'store'])->middleware('can:manage_campaigns')->name('flows.store');
        Route::get('/automatizari/{flow}', [Portal\FlowController::class, 'show'])->middleware('can:manage_campaigns')->where('flow', $id)->name('flows.show');
        Route::put('/automatizari/{flow}', [Portal\FlowController::class, 'update'])->middleware('can:manage_campaigns')->where('flow', $id)->name('flows.update');
        Route::delete('/automatizari/{flow}', [Portal\FlowController::class, 'destroy'])->middleware('can:manage_campaigns')->where('flow', $id)->name('flows.destroy');
        Route::post('/automatizari/{flow}/stare', [Portal\FlowController::class, 'status'])->middleware('can:manage_campaigns')->where('flow', $id)->name('flows.status');
        Route::post('/automatizari/{flow}/pasi', [Portal\FlowController::class, 'addStep'])->middleware('can:manage_campaigns')->where('flow', $id)->name('flows.steps.store');
        Route::put('/automatizari/{flow}/pasi/{step}', [Portal\FlowController::class, 'updateStep'])->middleware('can:manage_campaigns')->where(['flow' => $id, 'step' => $id])->name('flows.steps.update');
        Route::delete('/automatizari/{flow}/pasi/{step}', [Portal\FlowController::class, 'deleteStep'])->middleware('can:manage_campaigns')->where(['flow' => $id, 'step' => $id])->name('flows.steps.destroy');
        Route::get('/campanii/{campaign}/design', [Portal\DesignController::class, 'campaign'])->middleware('can:manage_campaigns')->where('campaign', $id)->name('design.campaign');
        Route::put('/campanii/{campaign}/design', [Portal\DesignController::class, 'saveCampaign'])->middleware('can:manage_campaigns')->where('campaign', $id)->name('design.campaign.save');
        Route::get('/automatizari/{flow}/pasi/{step}/design', [Portal\DesignController::class, 'step'])->middleware('can:manage_campaigns')->where(['flow' => $id, 'step' => $id])->name('flows.steps.design');
        Route::put('/automatizari/{flow}/pasi/{step}/design', [Portal\DesignController::class, 'saveStep'])->middleware('can:manage_campaigns')->where(['flow' => $id, 'step' => $id])->name('flows.steps.design.save');
        Route::post('/design/previzualizare', [Portal\DesignController::class, 'preview'])->middleware(['can:manage_campaigns', 'throttle:120,1'])->name('design.preview');
        Route::post('/design/imagini', [Portal\DesignController::class, 'upload'])->middleware(['can:manage_campaigns', 'throttle:30,1'])->name('design.upload');
        Route::post('/design/sabloane', [Portal\DesignController::class, 'saveTemplate'])->middleware('can:manage_campaigns')->name('design.templates.store');
        Route::get('/brand', [Portal\DesignController::class, 'brand'])->middleware('can:manage_campaigns')->name('brand');
        Route::put('/brand', [Portal\DesignController::class, 'saveBrand'])->middleware('can:manage_campaigns')->name('brand.save');
        Route::get('/analiza', [Portal\AnalyticsController::class, 'index'])->middleware('can:manage_campaigns')->name('analytics');
        Route::get('/formulare', [Portal\SignupFormController::class, 'index'])->middleware('can:manage_campaigns')->name('forms.index');
        Route::post('/formulare', [Portal\SignupFormController::class, 'store'])->middleware('can:manage_campaigns')->name('forms.store');
        Route::get('/formulare/{form}', [Portal\SignupFormController::class, 'show'])->middleware('can:manage_campaigns')->where('form', $id)->name('forms.show');
        Route::put('/formulare/{form}', [Portal\SignupFormController::class, 'update'])->middleware('can:manage_campaigns')->where('form', $id)->name('forms.update');
        Route::post('/formulare/{form}/stare', [Portal\SignupFormController::class, 'status'])->middleware('can:manage_campaigns')->where('form', $id)->name('forms.status');
        Route::delete('/formulare/{form}', [Portal\SignupFormController::class, 'destroy'])->middleware('can:manage_campaigns')->where('form', $id)->name('forms.destroy');
        Route::get('/audienta', [Portal\AudienceController::class, 'index'])->middleware('can:manage_campaigns')->name('audience');
        Route::post('/audienta/liste', [Portal\AudienceController::class, 'storeList'])->middleware('can:manage_campaigns')->name('audience.lists.store');
        Route::get('/audienta/liste/{list}', [Portal\AudienceController::class, 'showList'])->middleware('can:manage_campaigns')->where('list', $id)->name('audience.list');
        Route::post('/audienta/liste/{list}/membri', [Portal\AudienceController::class, 'members'])->middleware('can:manage_campaigns')->where('list', $id)->name('audience.list.members');
        Route::delete('/audienta/liste/{list}', [Portal\AudienceController::class, 'destroyList'])->middleware('can:manage_campaigns')->where('list', $id)->name('audience.list.destroy');
        Route::get('/audienta/segmente/nou', [Portal\AudienceController::class, 'segment'])->middleware('can:manage_campaigns')->name('audience.segment.create');
        Route::post('/audienta/segmente', [Portal\AudienceController::class, 'saveSegment'])->middleware('can:manage_campaigns')->name('audience.segment.store');
        Route::get('/audienta/segmente/{segment}', [Portal\AudienceController::class, 'segment'])->middleware('can:manage_campaigns')->where('segment', $id)->name('audience.segment');
        Route::put('/audienta/segmente/{segment}', [Portal\AudienceController::class, 'saveSegment'])->middleware('can:manage_campaigns')->where('segment', $id)->name('audience.segment.update');
        Route::delete('/audienta/segmente/{segment}', [Portal\AudienceController::class, 'destroySegment'])->middleware('can:manage_campaigns')->where('segment', $id)->name('audience.segment.destroy');
        Route::get('/canale', [Portal\ChannelController::class, 'index'])->middleware('can:manage_campaigns')->name('channels');
        Route::put('/canale/{channel}', [Portal\ChannelController::class, 'save'])->middleware('can:manage_campaigns')->name('channels.save');
        Route::post('/canale/{channel}/test', [Portal\ChannelController::class, 'test'])->middleware(['can:manage_campaigns', 'throttle:10,1'])->name('channels.test');
        Route::delete('/canale/{channel}', [Portal\ChannelController::class, 'destroy'])->middleware('can:manage_campaigns')->name('channels.destroy');
        Route::get('/noutati-vitim', [Portal\NewsController::class, 'index'])->middleware('can:view_reports')->name('news');
        Route::get('/noutati-vitim/{announcement}', [Portal\NewsController::class, 'show'])->middleware('can:view_reports')->where('announcement', $id)->name('news.show');
        Route::get('/rapoarte', [Portal\ReportController::class, 'index'])->middleware('can:view_reports')->name('reports.index');
        Route::get('/rapoarte/{period}', [Portal\ReportController::class, 'show'])->middleware('can:view_reports')->where('period', '\d{4}-\d{2}')->name('reports.show');
        Route::get('/lucrari', [Portal\WorkLogController::class, 'index'])->middleware('can:view_reports')->name('worklogs');

        Route::get('/leaduri', [Portal\LeadController::class, 'index'])->middleware('can:view_leads')->name('leads.index');
        Route::post('/leaduri', [Portal\LeadController::class, 'store'])->middleware('can:manage_leads')->name('leads.store');
        Route::put('/leaduri/{lead}', [Portal\LeadController::class, 'update'])->middleware('can:manage_leads')->where('lead', $id)->name('leads.update');

        Route::get('/cookie-uri', [Portal\CookieController::class, 'show'])->middleware('can:manage_sites')->name('cookies');
        Route::put('/cookie-uri/{site}', [Portal\CookieController::class, 'update'])->middleware('can:manage_sites')->where('site', $id)->name('cookies.update');
        Route::get('/cookie-uri/{site}/registru', [Portal\CookieController::class, 'export'])->middleware(['can:manage_sites', 'throttle:10,1'])->where('site', $id)->name('cookies.export');
        Route::get('/setari', [Portal\SettingsController::class, 'show'])->middleware('can:view_reports')->name('settings');
        Route::put('/setari/firma', [Portal\SettingsController::class, 'updateProfile'])->middleware('can:manage_organization')->name('settings.profile');
        Route::put('/setari/profil-public', [Portal\SettingsController::class, 'updatePublicProfile'])->middleware('can:manage_organization')->name('settings.public');
        Route::post('/setari/utilizatori', [Portal\SettingsController::class, 'invite'])->middleware('can:manage_users')->name('settings.invite');
        Route::put('/setari/utilizatori/{member}', [Portal\SettingsController::class, 'changeRole'])->middleware('can:manage_users')->where('member', $id)->name('settings.role');
        Route::delete('/setari/utilizatori/{member}', [Portal\SettingsController::class, 'removeMember'])->middleware('can:manage_users')->where('member', $id)->name('settings.remove');
        Route::post('/setari/utilizatori/{member}/invitatie', [Portal\SettingsController::class, 'resendInvite'])->middleware(['can:manage_users', 'throttle:10,1'])->where('member', $id)->name('settings.resend');
        Route::post('/setari/site-uri', [Portal\SettingsController::class, 'storeSite'])->middleware('can:manage_sites')->name('settings.sites');
    });
});
