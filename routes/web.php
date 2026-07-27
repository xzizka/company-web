<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ServicesController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\PricingController;
use App\Http\Controllers\CaseStudiesController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CareersController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\PageController;
use App\Models\NewsletterSubscriber;
use App\Http\Controllers\Auth\AuthController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Social OAuth
Route::get('/auth/{provider}', [\App\Http\Controllers\Auth\SocialAuthController::class, 'redirect'])->name('social.redirect');
Route::get('/auth/{provider}/callback', [\App\Http\Controllers\Auth\SocialAuthController::class, 'callback'])->name('social.callback');

Route::middleware('auth')->group(function () {
    Route::get('/2fa/enable', [\App\Http\Controllers\TwoFactorController::class, 'showEnableForm'])->name('2fa.enable.form');
    Route::post('/2fa/enable', [\App\Http\Controllers\TwoFactorController::class, 'enable'])->name('2fa.enable');
    Route::get('/2fa/verify', [\App\Http\Controllers\TwoFactorController::class, 'showVerifyForm'])->name('2fa.verify.form');
    Route::post('/2fa/verify', [\App\Http\Controllers\TwoFactorController::class, 'verify'])->name('2fa.verify');
    Route::post('/2fa/disable', [\App\Http\Controllers\TwoFactorController::class, 'disable'])->name('2fa.disable');
});

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/about', [AboutController::class, 'index'])->name('about');

Route::get('/services', [ServicesController::class, 'index'])->name('services.index');
Route::get('/services/{slug}', [ServicesController::class, 'show'])->name('services.show');

Route::get('/products', [ProductsController::class, 'index'])->name('products.index');
Route::get('/products/{slug}', [ProductsController::class, 'show'])->name('products.show');

Route::get('/pricing', [PricingController::class, 'index'])->name('pricing.index');

Route::get('/case-studies', [CaseStudiesController::class, 'index'])->name('case-studies.index');
Route::get('/case-studies/{slug}', [CaseStudiesController::class, 'show'])->name('case-studies.show');

Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

Route::get('/careers', [CareersController::class, 'index'])->name('careers.index');
Route::get('/careers/{slug}', [CareersController::class, 'show'])->name('careers.show');
Route::post('/careers/{career:slug}/apply', [\App\Http\Controllers\CareerApplyController::class, 'store'])->name('careers.apply');

Route::get('/faq', [FaqController::class, 'index'])->name('faq.index');

Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::get('/privacy-policy', fn () => view('privacy-policy'))->name('privacy-policy');
Route::get('/terms', fn () => view('terms'))->name('terms');

Route::post('/newsletter', function (Request $request) {
    $request->validate([
        'email' => 'required|email|max:255|unique:newsletter_subscribers,email',
        'name' => 'nullable|string|max:255',
    ]);

    NewsletterSubscriber::create([
        'email' => $request->email,
        'name' => $request->name,
        'subscribed_at' => now(),
    ]);

    \App\Jobs\SendEmailNotification::dispatch(
        'newsletter_welcome',
        $request->email,
        ['email' => $request->email]
    )->delay(now()->addSeconds(5));

    return redirect()->back()->with('success', 'Thank you for subscribing!');
})->name('newsletter.subscribe');

Route::get('/newsletter/thank-you', fn () => view('newsletter.thank-you'))->name('newsletter.thank-you');

Route::get('/search', [SearchController::class, 'index'])->name('search.index');

Route::get('/sitemap.xml', [\App\Http\Controllers\SitemapController::class, 'index'])->name('sitemap');
Route::get('/rss', [\App\Http\Controllers\RssController::class, 'index'])->name('rss');

Route::get('/robots.txt', function () {
    $robots = "User-agent: *\nAllow: /\nDisallow: /admin/\nDisallow: /api/\n\nSitemap: " . config('seo.site_url', 'https://nexuscore.io') . "/sitemap.xml\n";
    return response($robots, 200)->header('Content-Type', 'text/plain');
})->name('robots');

Route::post('/locale/{locale}', function (string $locale) {
    if (!in_array($locale, ['en', 'ga'])) {
        abort(400);
    }
    cookie()->queue(cookie('locale', $locale, 60 * 24 * 365));
    return redirect()->back();
})->name('locale.set');

Route::get('/health', \App\Http\Controllers\HealthCheckController::class)->name('health');

Route::post('/webhooks/inbound/{provider}', [\App\Http\Controllers\InboundWebhookController::class, 'handle'])
    ->name('webhooks.inbound')
    ->where('provider', 'stripe|github');
