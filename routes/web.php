<?php

use App\Http\Controllers\ChatController;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    return view('welcome');
});

Route::post('/chat/message', [ChatController::class, 'sendMessage'])->name('chat.message');
Route::get('/proposal/{proposal}/view', [ChatController::class, 'viewProposal'])->name('proposal.view');

Route::middleware('admin.auth')->group(function () {
    Route::get('/admin/leads/export', [AdminController::class, 'export'])->name('admin.leads.export');
    Route::get('/admin/leads/{lead}/proposal/download', [AdminController::class, 'downloadProposal'])->name('admin.leads.proposal.download');
    Route::get('/admin/leads/{lead}', [AdminController::class, 'show'])->name('admin.leads.show');
    Route::get('/admin/leads', [AdminController::class, 'index'])->name('admin.leads');
});
