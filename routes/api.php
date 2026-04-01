<?php


use App\Http\Controllers\API\ForumComment\StoreController as ForumCommentStoreController;
use App\Http\Controllers\API\ForumComment\DeleteController as ForumCommentDeleteController;

use App\Http\Controllers\API\ForumLike\LikeController;
use App\Http\Controllers\API\ForumThread\IndexController as ForumThreadIndexController;
use App\Http\Controllers\API\ForumThread\ShowController as ForumThreadShowController;
use App\Http\Controllers\API\ForumThread\StoreController as ForumThreadStoreController;
use App\Http\Controllers\API\ForumThread\DeleteController as ForumThreadDeleteController;
// use App\Http\Controllers\API\LikeController;
// use App\Http\Controllers\API\LikeController;
use Illuminate\Support\Facades\Route;

Route::get('/api/forums/threads', ForumThreadIndexController::class);
Route::get('/api/forums/threads/{id}', ForumThreadShowController::class);
Route::post('/api/forums/threads', ForumThreadStoreController::class);
Route::delete('/api/forums/threads/{thread}', ForumThreadDeleteController::class);

Route::post('/api/forums/threads/{threadId}/comments', ForumCommentStoreController::class);
Route::delete('/api/forums/threads/{thread}/comments/{comment}', ForumCommentDeleteController::class)
    ->scopeBindings();


Route::post('/api/forums/threads/{threadId}/like', LikeController::class);
