<?php

use App\Http\Controllers\Api\BlogApiController;
use App\Http\Controllers\Api\ServiceApiController;
use App\Http\Controllers\Api\ProductApiController;
use App\Http\Controllers\Api\PricingApiController;
use App\Http\Controllers\Api\TeamApiController;
use App\Http\Controllers\Api\TestimonialApiController;
use App\Http\Controllers\Api\FaqApiController;
use App\Http\Controllers\Api\ContactApiController;
use App\Http\Controllers\Api\CaseStudyApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
});

Route::prefix('v1')->group(function () {
    Route::get('/blog', [BlogApiController::class, 'index'])->name('api.blog.index');
    Route::get('/blog/{post:slug}', [BlogApiController::class, 'show'])->name('api.blog.show');
    Route::get('/services', [ServiceApiController::class, 'index'])->name('api.services.index');
    Route::get('/services/{service:slug}', [ServiceApiController::class, 'show'])->name('api.services.show');
    Route::get('/products', [ProductApiController::class, 'index'])->name('api.products.index');
    Route::get('/products/{product:slug}', [ProductApiController::class, 'show'])->name('api.products.show');
    Route::get('/pricing', [PricingApiController::class, 'index'])->name('api.pricing.index');
    Route::get('/team', [TeamApiController::class, 'index'])->name('api.team.index');
    Route::get('/team/{teamMember:slug}', [TeamApiController::class, 'show'])->name('api.team.show');
    Route::get('/testimonials', [TestimonialApiController::class, 'index'])->name('api.testimonials.index');
    Route::get('/faqs', [FaqApiController::class, 'index'])->name('api.faqs.index');
    Route::get('/case-studies', [CaseStudyApiController::class, 'index'])->name('api.case-studies.index');
    Route::get('/case-studies/{caseStudy:slug}', [CaseStudyApiController::class, 'show'])->name('api.case-studies.show');
    Route::post('/contact', [ContactApiController::class, 'store'])->name('api.contact.store');
});

Route::post('/graphql', \App\Http\Controllers\GraphqlController::class)->name('api.graphql');

Route::prefix('marketing')->middleware('web')->group(function () {
    Route::post('/ab-test/{testSlug}/variant', [\App\Http\Controllers\MarketingController::class, 'assignVariant'])->name('api.ab-test.variant');
    Route::post('/ab-test/{testSlug}/convert', [\App\Http\Controllers\MarketingController::class, 'recordConversion'])->name('api.ab-test.convert');
    Route::post('/track', [\App\Http\Controllers\MarketingController::class, 'trackConversion'])->name('api.marketing.track');
    Route::post('/feedback', [\App\Http\Controllers\MarketingController::class, 'submitFeedback'])->name('api.marketing.feedback');
    Route::post('/nps', [\App\Http\Controllers\MarketingController::class, 'submitNps'])->name('api.marketing.nps');
    Route::post('/cookie-consent', [\App\Http\Controllers\MarketingController::class, 'storeCookieConsent'])->name('api.marketing.consent');
});
