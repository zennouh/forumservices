<?php


use App\Http\Controllers\API\ForumComment\StoreController as ForumCommentStoreController;
use App\Http\Controllers\API\ForumThread\IndexController as ForumThreadIndexController;
use App\Http\Controllers\API\ForumThread\ShowController as ForumThreadShowController;
use App\Http\Controllers\API\ForumThread\StoreController as ForumThreadStoreController;
use Illuminate\Support\Facades\Route;

Route::get('forum/threads', ForumThreadIndexController::class);
Route::get('forum/threads/{id}', ForumThreadShowController::class);
Route::post('forum/threads', ForumThreadStoreController::class);

Route::post('forum/threads/{threadId}/comments', ForumCommentStoreController::class);
