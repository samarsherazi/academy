<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SSO\SSOController;


/* ---------------------------- SSO Controllers ----------------------------------------*/
Route::get("/sso/login", [SSOController::class, 'getLogin'])->name("sso.login");
Route::get("/callback", [SSOController::class, 'getCallback'])->name("sso.callback");
Route::get("/sso/connect", [SSOController::class, 'connectUser'])->name("sso.connect");
// Auth::routes(['register' => false, 'reset' => false, 'verify' => false]);
/* -------------------------------------------------------------------------------------*/
// UnauthController
Route::get('/', [App\Http\Controllers\UnauthController::class, 'main'])->name('main');
Route::get('/tos', [App\Http\Controllers\UnauthController::class, 'tos'])->name('tos');
Route::get('/faq', [App\Http\Controllers\UnauthController::class, 'faq'])->name('faq');

Route::get('/updates', [App\Http\Controllers\UnauthController::class, 'updates'])->name('updates');
Route::get('/pricing', [App\Http\Controllers\UnauthController::class, 'pricing'])->name('pricing');
Route::get('/search-guide', [App\Http\Controllers\UnauthController::class, 'guide'])->name('guide');
Route::get('/validate/lifetime', [App\Http\Controllers\PaymentController::class, 'validateLifetimePlanView'])->name('validateLifetimePlanView');
Route::post('/validate/lifetime', [App\Http\Controllers\PaymentController::class, 'validateLifetimePlan'])
->name('validateLifetimePlan')
->middleware('throttle:3,1,planValidation');

// Search Functionality
Route::get('/search', [App\Http\Controllers\SearchController::class, 'searchChooser'])
->name('search')
->middleware('throttle:30,1,search');

Route::get('/search/suggestions', [App\Http\Controllers\SearchController::class, 'searchSuggestions'])->name('search.suggestions')
->middleware('throttle:50,1,suggestions');

Route::get('/file/{folder}/{file}', [App\Http\Controllers\SearchController::class, 'downloadExternalFile'])
->where(['folder' => '[A-Za-z0-9\/_]+', 'file' => '[A-Za-z0-9\._]+'])
->middleware('throttle:30,1,downloadExternalFile');


// Upload functionality - Auth required
Route::get('/bqcrqyfhpktebqy/upload', [App\Http\Controllers\UploadController::class, 'ShowUploadForm'])->name('upload.form');
Route::post('/bqcrqyfhpktebqy/upload', [App\Http\Controllers\UploadController::class, 'uploadSnippets'])->name('snippets.upload');

// Auth stuff
Auth::routes(['verify' => false]);
// Route::get('/setup/mfa', [App\Http\Controllers\Mfa\SetupMfaController::class, 'setupMfaForm'])->name('setupMfa.form');
// Route::post('/setup/mfa', [App\Http\Controllers\Mfa\SetupMfaController::class, 'verifyMfa'])->name('setupMfa.form.submit');

// Profile - Auth required
Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'viewProfile'])->name('viewProfile');
Route::post('/change/password', [App\Http\Controllers\ProfileController::class, 'changePassword'])->name('changePassword');

// Billing - Auth required
Route::get('/billing', [App\Http\Controllers\BillingController::class, 'billingView'])->name('billingView');

// Star functionality - Auth  & active account required
Route::get('/starred', [App\Http\Controllers\StarController::class, 'viewStarred'])->name('viewStarred');
Route::get('/snippets/{encryptedSnippetId}/star', [App\Http\Controllers\StarController::class, 'toggleStar'])
->name('toggleStar')
->middleware('throttle:30,1,star');

// Report functionality - Auth & active account required
Route::post('/report', [App\Http\Controllers\ReportController::class, 'reportSnippet'])
->name('reportSnippet')
->middleware('throttle:5,1,report');

// Refresh CSRF Token
Route::get('/refresh-csrf-token', function () {
    return response()->json(['token' => csrf_token()]);
})->name('refresh-csrf-token');


// Payment Controller stuff
Route::post('/paddle/webhook', [App\Http\Controllers\PaymentController::class, 'handleWebhook'])->name('handleWebhook');
Route::get('/payment-success', [App\Http\Controllers\PaymentController::class, 'paymentSuccessView'])->name('paymentSuccessView');

Route::get('/cancel/{subscription_id}', [App\Http\Controllers\PaymentController::class, 'cancelSubscription'])
->name('cancelSubscription')
->middleware('throttle:2,1,cancel');

Route::get('/reinstate/{subscription_id}', [App\Http\Controllers\PaymentController::class, 'reinstateSubscription'])
->name('reinstateSubscription')
->middleware('throttle:2,1,reinstate');

Route::get('/update/payment/{subscription_id}', [App\Http\Controllers\PaymentController::class, 'updatePaymentDetails'])
->name('updatePaymentDetails')
->middleware('throttle:3,1,updatePaymentDetails');

// Route::post('/update/invoice/business', [App\Http\Controllers\PaymentController::class, 'updateInvoiceInformation'])
// ->name('updateInvoiceInformation')
// ->middleware('throttle:3,1,updateInvoiceInformation');

Route::post('/update/invoice/address', [App\Http\Controllers\PaymentController::class, 'updateAddress'])
->name('updateAddress')
->middleware('throttle:3,1,updateAddress');

// Route::get('/generate/invoice/{transaction_id}', [App\Http\Controllers\PaymentController::class, 'generateInvoice'])
// ->name('generateInvoice')
// ->middleware('throttle:3,1,generateInvoice');