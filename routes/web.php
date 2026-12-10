<?php

use App\Http\Controllers\AccessKeyController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StaffAuthController;
use App\Http\Controllers\StaffDashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AccessKeyController::class, 'index'])
    ->name('access-key.index');

Route::post('/akses-key', [AccessKeyController::class, 'verify'])
    ->middleware('throttle:5,1')
    ->name('access-key.verify');

Route::get('/akses-key', fn () => redirect()->route('access-key.index'));

Route::post('/akses-key/hapus', [AccessKeyController::class, 'forget'])
    ->name('access-key.forget');

Route::get('/lapor', [ReportController::class, 'create'])
    ->name('reports.create');

Route::post('/lapor', [ReportController::class, 'store'])
    ->middleware('throttle:5,10')
    ->name('reports.store');

Route::get('/laporan/berhasil', [ReportController::class, 'success'])
    ->name('reports.success');

Route::get('/chat', [ChatController::class, 'index'])
    ->name('chat.index');

Route::get('/chat/pesan', [ChatController::class, 'messages'])
    ->name('chat.messages');

Route::post('/chat', [ChatController::class, 'send'])
    ->middleware('throttle:10,1')
    ->name('chat.send');

Route::get('/admin', [StaffAuthController::class, 'showLogin'])
    ->name('staff.login');

Route::post('/admin', [StaffAuthController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('staff.login.submit');

Route::middleware('staff.auth')->group(function () {
    Route::post('/admin/logout', [StaffAuthController::class, 'logout'])
        ->name('staff.logout');

    Route::post('/admin/sampah/laporan/pulihkan', [StaffDashboardController::class, 'bulkRestore'])
        ->name('staff.reports.bulk-restore');

    Route::delete('/admin/sampah/laporan/permanen', [StaffDashboardController::class, 'bulkForceDelete'])
        ->name('staff.reports.bulk-force-delete');

    Route::post('/admin/sampah/chat/pulihkan', [StaffDashboardController::class, 'bulkRestoreChat'])
        ->name('staff.chat.bulk-restore');

    Route::delete('/admin/sampah/chat/permanen', [StaffDashboardController::class, 'bulkForceDeleteChat'])
        ->name('staff.chat.bulk-force-delete');

    Route::get('/admin/dashboard', [StaffDashboardController::class, 'index'])
        ->name('staff.dashboard');

    Route::get('/admin/sampah', [StaffDashboardController::class, 'trash'])
    ->name('staff.trash');

    Route::post('/admin/sampah/laporan/{report}/restore', [StaffDashboardController::class, 'restore'])
        ->name('staff.reports.restore');

    Route::post('/admin/sampah/chat/{report}/restore', [StaffDashboardController::class, 'restoreChat'])
        ->name('staff.chat.restore');

    Route::put('/admin/laporan/{report}/status', [StaffDashboardController::class, 'updateStatus'])
        ->name('staff.reports.update');

    Route::put('/admin/laporan/{report}/akses/perpanjang', [StaffDashboardController::class, 'extendAccess'])
        ->name('staff.reports.access.extend');

    Route::put('/admin/laporan/{report}/akses/tutup', [StaffDashboardController::class, 'revokeAccess'])
        ->name('staff.reports.access.revoke');

    Route::delete('/admin/laporan/{report}', [StaffDashboardController::class, 'destroy'])
        ->name('staff.reports.destroy');

    Route::get('/admin/chat', [StaffDashboardController::class, 'chat'])
        ->name('staff.chat');

    Route::delete('/admin/chat/{report}', [StaffDashboardController::class, 'destroyChat'])
        ->name('staff.chat.destroy');

    Route::get('/admin/chat/{report}', [StaffDashboardController::class, 'conversation'])
        ->name('staff.chat.conversation');

    Route::get('/admin/chat/{report}/pesan', [StaffDashboardController::class, 'messages'])
        ->name('staff.chat.messages');

    Route::post('/admin/chat/{report}/pesan', [StaffDashboardController::class, 'send'])
        ->middleware('throttle:10,1')
        ->name('staff.chat.send');
});
