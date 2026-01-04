<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SellerController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\InvoiceItemController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\InvoiceGenerateController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpencessController;
use App\Http\Controllers\CourierDetailsController;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use App\Http\Controllers\ExportDataController;
// TO Check The QR working or not

// Route::get('/qr/{text}', function ($text) {
//     return QrCode::size(120)->generate($text);
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('invoices', InvoiceController::class);
Route::get('/invoices/get-products/{seller_id}', [InvoiceController::class, 'getProductsBySeller'])
    ->name('invoices.getProductsBySeller');

Route::get('/invoices/search-products', [InvoiceController::class, 'searchProducts'])
    ->name('invoices.searchProducts');

Route::resource('sellers', SellerController::class);
Route::get('/sellers/{seller}/products', [ProductController::class, 'index'])
    ->name('sellers.products.index');

Route::resource('products', ProductController::class);

Route::get('/sellers/{seller}/products', [ProductController::class, 'bySeller'])->name('products.bySeller');

Route::resource('customers', CustomerController::class);

Route::resource('invoices', InvoiceController::class);

Route::get('invoice/{id}', [InvoiceGenerateController::class, 'template'])->name('invoices.template');

Route::resource('invoice-items', InvoiceItemController::class);

Route::resource('payments', PaymentController::class);

Route::post('/invoices/{id}/generate-irn', [InvoiceController::class, 'generateIrn'])
    ->name('invoices.generateIrn');


Route::get('/', [GuestController::class, 'create'])->name('guest-access');
Route::post('/guest/store', [GuestController::class, 'store'])->name('guest.store');

Route::get('/guest-logout', function(){
    session()->forget(['guest_token', 'guest_name', 'guest_email', 'guest_expires_at']);
     return redirect()->route('guest-access');
})->name('guest.logout');

// Expencess
Route::resource('expencess', ExpencessController::class);
// Courier Details
Route::resource('courier_details', CourierDetailsController::class);

Route::get('download/{type}', [ExportDataController::class, 'download'])->name('data.download');

