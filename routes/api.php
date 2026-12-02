<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AdmsController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Route::apiResource('/slipgaji', App\Http\Controllers\Api\SlipgajiController::class);
// Route::get('/slipgaji/{bulan}/{tahun}/{nik}', [App\Http\Controllers\Api\SlipgajiController::class, 'show']);
// Route::get('/api/slipgaji', [App\Http\Controllers\Api\SlipgajiController::class, 'index']);

// API Employee Auth
Route::get('/karyawan/{filename}', function ($filename) {
    $path = public_path('storage/karyawan/' . $filename);
    if (!file_exists($path)) {
        return response()->json(['message' => 'Image not found.'], 404);
    }
    return response()->file($path);
});

Route::post('/login-karyawan', [App\Http\Controllers\Api\Auth\EmployeeAuthController::class, 'login']);
Route::post('/sfa/login', [\App\Http\Controllers\Api\SfaApiController::class, 'login']);
Route::post('/sfa/tracking', [\App\Http\Controllers\Api\TrackingController::class, 'store']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::get('/me-karyawan', [App\Http\Controllers\Api\Auth\EmployeeAuthController::class, 'me']);
    Route::get('/slipgaji-months', [App\Http\Controllers\Api\SlipgajiController::class, 'getMonths']);
    Route::get('/slipgaji/{bulangaji}/{tahungaji}/{nik}', [App\Http\Controllers\Api\SlipgajiController::class, 'show']);
    Route::get('/pinjaman', [App\Http\Controllers\Api\PinjamanController::class, 'index']);
    Route::get('/pinjaman/{type}/{id}', [App\Http\Controllers\Api\PinjamanController::class, 'show']);
    Route::get('/pinjaman-simulation-rules', [App\Http\Controllers\Api\PinjamanController::class, 'getSimulationRules']);
    Route::get('/izin', [App\Http\Controllers\Api\IzinController::class, 'index']);
    Route::get('/izin/form-data', [App\Http\Controllers\Api\IzinController::class, 'getFormData']);
    Route::post('/izin/store', [App\Http\Controllers\Api\IzinController::class, 'store']);
    Route::delete('/izin/{type}/{id}', [App\Http\Controllers\Api\IzinController::class, 'destroy']);
    Route::post('/logout-karyawan', [App\Http\Controllers\Api\Auth\EmployeeAuthController::class, 'logout']);
    Route::post('/update-password', [App\Http\Controllers\Api\Auth\EmployeeAuthController::class, 'updatePassword']);
    Route::get('/attendance-history', [\App\Http\Controllers\Api\AttendanceController::class, 'getHistory']);
    Route::get('/attendance-summary', [\App\Http\Controllers\Api\AttendanceController::class, 'getSummary']);
    Route::get('/attendance-today', [\App\Http\Controllers\Api\AttendanceController::class, 'getAttendanceToday']);
    Route::post('/attendance-store', [\App\Http\Controllers\Api\AttendanceController::class, 'store']);

    // Push Notification Subscriptions
    Route::post('/push-subscribe', [\App\Http\Controllers\Api\PushSubscriptionController::class, 'subscribe']);
    Route::post('/push-unsubscribe', [\App\Http\Controllers\Api\PushSubscriptionController::class, 'unsubscribe']);

    // SFA Protected API Routes
    Route::get('/sfa/dashboard', [\App\Http\Controllers\Api\SfaApiController::class, 'dashboard']);
    Route::get('/sfa/pelanggan', [\App\Http\Controllers\Api\SfaApiController::class, 'pelanggan']);
    Route::get('/sfa/pelanggan/options', [\App\Http\Controllers\Api\SfaApiController::class, 'pelangganOptions']);
    Route::post('/sfa/pelanggan/store', [\App\Http\Controllers\Api\SfaApiController::class, 'storePelanggan']);
    Route::get('/sfa/pelanggan/ajuan-limit', [\App\Http\Controllers\Api\SfaApiController::class, 'ajuanLimitList']);
    Route::post('/sfa/pelanggan/ajuan-limit/{kode_pelanggan}', [\App\Http\Controllers\Api\SfaApiController::class, 'storeAjuanLimit']);
    Route::delete('/sfa/pelanggan/ajuan-limit/{no_pengajuan}', [\App\Http\Controllers\Api\SfaApiController::class, 'cancelAjuanLimit']);
    Route::get('/sfa/pelanggan/ajuan-faktur', [\App\Http\Controllers\Api\SfaApiController::class, 'ajuanFakturList']);
    Route::post('/sfa/pelanggan/ajuan-faktur/{kode_pelanggan}', [\App\Http\Controllers\Api\SfaApiController::class, 'storeAjuanFaktur']);
    Route::delete('/sfa/pelanggan/ajuan-faktur/{no_pengajuan}', [\App\Http\Controllers\Api\SfaApiController::class, 'cancelAjuanFaktur']);
    Route::get('/sfa/produk', [\App\Http\Controllers\Api\SfaApiController::class, 'produk']);
    Route::get('/sfa/diskon', [\App\Http\Controllers\Api\SfaApiController::class, 'diskon']);
    Route::post('/sfa/penjualan', [\App\Http\Controllers\Api\SfaApiController::class, 'penjualan']);
    Route::get('/sfa/pelanggan/{kode_pelanggan}/penjualan', [\App\Http\Controllers\Api\SfaApiController::class, 'historiPenjualan']);
    Route::get('/sfa/pelanggan/{kode_pelanggan}/faktur-list', [\App\Http\Controllers\Api\SfaApiController::class, 'fakturListByPelanggan']);
    Route::post('/sfa/retur/store', [\App\Http\Controllers\Api\SfaApiController::class, 'storeRetur']);
    Route::get('/sfa/pelanggan/{kode_pelanggan}/retur', [\App\Http\Controllers\Api\SfaApiController::class, 'historiRetur']);
    Route::get('/sfa/retur/{no_retur}', [\App\Http\Controllers\Api\SfaApiController::class, 'detailRetur']);
    Route::post('/sfa/pelanggan/update-foto', [\App\Http\Controllers\Api\SfaApiController::class, 'updateFoto']);
    Route::post('/sfa/penjualan/detail', [\App\Http\Controllers\Api\SfaApiController::class, 'detailPenjualan']);
    Route::post('/sfa/penjualan/update-print', [\App\Http\Controllers\Api\SfaApiController::class, 'updatePrintStatus']);
    Route::post('/sfa/penjualan/signature', [\App\Http\Controllers\Api\SfaApiController::class, 'uploadSignature']);
    Route::post('/sfa/penjualan/pembayaran/{no_faktur}', [\App\Http\Controllers\Api\SfaApiController::class, 'storePembayaran']);
    Route::post('/sfa/penjualan/giro/{no_faktur}', [\App\Http\Controllers\Api\SfaApiController::class, 'storeGiro']);
    Route::post('/sfa/penjualan/transfer/{no_faktur}', [\App\Http\Controllers\Api\SfaApiController::class, 'storeTransfer']);
    Route::delete('/sfa/penjualan/giro/{kode_giro}', [\App\Http\Controllers\Api\SfaApiController::class, 'deleteGiro']);
    Route::delete('/sfa/penjualan/transfer/{kode_transfer}', [\App\Http\Controllers\Api\SfaApiController::class, 'deleteTransfer']);
    Route::post('/sfa/update-fcm-token', [\App\Http\Controllers\Api\TrackingController::class, 'updateFcmToken']);
    Route::get('/sfa/laporan/penjualan', [\App\Http\Controllers\Api\SfaApiController::class, 'laporanPenjualan']);
    Route::get('/sfa/laporan/penjualan/excel', [\App\Http\Controllers\Api\SfaApiController::class, 'laporanPenjualanExcel']);
    Route::get('/sfa/laporan/lhp', [\App\Http\Controllers\Api\SfaApiController::class, 'laporanLhp']);
});

// API Sync Jurnal Umum
Route::prefix('sync')->group(function () {
    Route::post('/jurnalumum', [App\Http\Controllers\Api\SyncJurnalumumController::class, 'sync']);
    Route::delete('/jurnalumum', [App\Http\Controllers\Api\SyncJurnalumumController::class, 'delete']);
    Route::post('/jurnalumum/check', [App\Http\Controllers\Api\SyncJurnalumumController::class, 'check']);
    Route::post('/jurnalumum/batch', [App\Http\Controllers\Api\SyncJurnalumumController::class, 'syncBatch']);
    Route::delete('/jurnalumum/batch', [App\Http\Controllers\Api\SyncJurnalumumController::class, 'deleteBatch']);

    // API Sync Penjualan
    Route::post('/penjualan/batch', [App\Http\Controllers\Api\SyncPenjualanController::class, 'batchStore']);

    // API Sync Kas Kecil
    Route::post('/kaskecil/batch', [App\Http\Controllers\Api\SyncKaskecilController::class, 'batchStore']);

    // API Sync Ledger
    Route::post('/ledger/batch', [App\Http\Controllers\Api\SyncLedgerController::class, 'batchStore']);
});

// ADMS Machine Interface
Route::any('/adms/capture', [AdmsController::class, 'capture']);
Route::any('/adms/receive', [AdmsController::class, 'receiveX100c']);

// WA AI Customer Service Webhook
Route::middleware('webhook.token')->post('/wa-complain/store', [\App\Http\Controllers\Api\WaComplainController::class, 'store']);

// Public Landing Page API (Produk & Cabang Aktif)
Route::get('/landingpage/products', [\App\Http\Controllers\Api\LandingPageApiController::class, 'products']);
Route::get('/landingpage/cabang', [\App\Http\Controllers\Api\LandingPageApiController::class, 'cabang']);
