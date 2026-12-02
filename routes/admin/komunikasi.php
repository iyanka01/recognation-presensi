<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TelegramController;
use App\Http\Controllers\WhatsAppBroadcastController;
use App\Http\Controllers\PengumumanController;

// Notifikasi Telegram
Route::get('telegram/get-updates', [TelegramController::class, 'fetchUpdates'])->name('telegram.getUpdates');
Route::post('telegram/sync-bulk', [TelegramController::class, 'syncBulk'])->name('telegram.syncBulk');

// Broadcast & Laporan WhatsApp (Wanesia Gateway)
Route::get('whatsapp-broadcast', [WhatsAppBroadcastController::class, 'index'])->name('whatsapp-broadcast.index');
Route::post('whatsapp-broadcast/send', [WhatsAppBroadcastController::class, 'send'])->name('whatsapp-broadcast.send');
Route::post('whatsapp-broadcast/send-manual', [WhatsAppBroadcastController::class, 'sendManualBroadcast'])->name('whatsapp-broadcast.sendManual');
Route::post('whatsapp-broadcast/send-peringatan-guru', [WhatsAppBroadcastController::class, 'kirimPeringatanGuruManual'])->name('whatsapp-broadcast.sendPeringatanGuru');
Route::get('whatsapp-broadcast/preview', [WhatsAppBroadcastController::class, 'previewMessage'])->name('whatsapp-broadcast.preview');

// Pengumuman Sekolah
Route::resource('pengumuman', PengumumanController::class);
