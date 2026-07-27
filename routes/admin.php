<?php

use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\EnsureUserIsAdmin;

Route::middleware(['auth', EnsureUserIsAdmin::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Pages
    Route::resource('pages', \App\Http\Controllers\Admin\AdminPageController::class);

    // Blog (views use admin.blog.* routes)
    Route::resource('blog', \App\Http\Controllers\Admin\AdminBlogController::class)->parameters([
        'blog' => 'article',
    ]);

    // Categories
    Route::resource('categories', \App\Http\Controllers\Admin\AdminCategoryController::class);

    // Authors
    Route::resource('authors', \App\Http\Controllers\Admin\AdminAuthorController::class);

    // Services
    Route::resource('services', \App\Http\Controllers\Admin\AdminServiceController::class);

    // Products
    Route::resource('products', \App\Http\Controllers\Admin\AdminProductController::class);

    // Pricing (views use admin.pricing.* routes)
    Route::resource('pricing', \App\Http\Controllers\Admin\AdminPricingController::class)->parameters([
        'pricing' => 'plan',
    ]);

    // Case Studies
    Route::resource('case-studies', \App\Http\Controllers\Admin\AdminCaseStudyController::class);

    // Testimonials
    Route::resource('testimonials', \App\Http\Controllers\Admin\AdminTestimonialController::class);

    // Team (views use admin.team.* routes)
    Route::resource('team', \App\Http\Controllers\Admin\AdminTeamController::class)->parameters([
        'team' => 'member',
    ]);

    // Customers
    Route::resource('customers', \App\Http\Controllers\Admin\AdminCustomerController::class);

    // Careers
    Route::resource('careers', \App\Http\Controllers\Admin\AdminCareerController::class);
    Route::post('careers/{career}/restore', [\App\Http\Controllers\Admin\AdminCareerController::class, 'restore'])->name('careers.restore');

    // FAQs
    Route::resource('faqs', \App\Http\Controllers\Admin\AdminFaqController::class);

    // Settings
    Route::get('settings', [\App\Http\Controllers\Admin\AdminSettingController::class, 'index'])->name('settings.index');
    Route::put('settings', [\App\Http\Controllers\Admin\AdminSettingController::class, 'update'])->name('settings.update');

    // Contact Messages (views use admin.contacts.* routes)
    Route::get('contacts', [\App\Http\Controllers\Admin\AdminContactController::class, 'index'])->name('contacts.index');
    Route::get('contacts/{message}', [\App\Http\Controllers\Admin\AdminContactController::class, 'show'])->name('contacts.show');
    Route::delete('contacts/{message}', [\App\Http\Controllers\Admin\AdminContactController::class, 'destroy'])->name('contacts.destroy');

    // Newsletter
    Route::get('newsletter', [\App\Http\Controllers\Admin\AdminNewsletterController::class, 'index'])->name('newsletter.index');
    Route::delete('newsletter/{subscriber}', [\App\Http\Controllers\Admin\AdminNewsletterController::class, 'destroy'])->name('newsletter.destroy');

    // Analytics
    Route::get('analytics', [\App\Http\Controllers\Admin\AnalyticsController::class, 'index'])->name('analytics.index');
    Route::get('analytics/export', [\App\Http\Controllers\Admin\AnalyticsController::class, 'export'])->name('analytics.export');

    // Webhooks
    Route::resource('webhooks', \App\Http\Controllers\WebhookController::class);
    Route::post('webhooks/{webhook}/test', [\App\Http\Controllers\WebhookController::class, 'test'])->name('webhooks.test');

    // A/B Tests
    Route::resource('ab-tests', \App\Http\Controllers\Admin\AbTestController::class);

    // Landing Pages
    Route::resource('landing-pages', \App\Http\Controllers\Admin\LandingPageController::class);

    // Email Campaigns
    Route::resource('campaigns', \App\Http\Controllers\Admin\EmailCampaignController::class);
    Route::post('campaigns/{campaign}/send', [\App\Http\Controllers\Admin\EmailCampaignController::class, 'send'])->name('campaigns.send');

    // Feedback Surveys
    Route::resource('feedback', \App\Http\Controllers\Admin\FeedbackController::class);
    Route::get('feedback/{survey}/export', [\App\Http\Controllers\Admin\FeedbackController::class, 'export'])->name('feedback.export');

    // NPS
    Route::get('nps', [\App\Http\Controllers\Admin\NpsController::class, 'index'])->name('nps.index');
    Route::post('nps', [\App\Http\Controllers\Admin\NpsController::class, 'store'])->name('nps.store');
    Route::delete('nps/{npsScore}', [\App\Http\Controllers\Admin\NpsController::class, 'destroy'])->name('nps.destroy');
    Route::get('nps/export', [\App\Http\Controllers\Admin\NpsController::class, 'export'])->name('nps.export');

    // SEO Audit
    Route::get('seo-audit', [\App\Http\Controllers\Admin\SeoAuditController::class, 'index'])->name('seo-audit.index');
});
