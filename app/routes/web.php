<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TopicController;
use App\Http\Controllers\TelegramController;

Route::get('/', [TopicController::class, 'index'])->name('dashboard');

Route::patch('/drafts/{draft}',              [TopicController::class, 'update'])->name('drafts.update');
Route::post('/drafts/{draft}/approve',       [TopicController::class, 'approve'])->name('drafts.approve');
Route::post('/drafts/{draft}/publish',       [TopicController::class, 'markAsPublished'])->name('drafts.publish');
Route::post('/drafts/{draft}/send-telegram', [TopicController::class, 'sendToTelegram'])->name('drafts.send_telegram');
Route::post('/drafts/{draft}/delete',        [TopicController::class, 'deleteDraft'])->name('drafts.delete');

Route::post('/generate',                     [TopicController::class, 'generate'])->name('generate');

Route::post('/topics',                       [TopicController::class, 'storeTopic'])->name('topics.store');
Route::post('/topics/{topic}/generate',      [TopicController::class, 'generateFromTopic'])->name('topics.generate');
Route::post('/topics/{topic}/delete',        [TopicController::class, 'deleteTopic'])->name('topics.delete');

Route::post('/telegram/webhook',             [TelegramController::class, 'handle'])->name('telegram.webhook');
