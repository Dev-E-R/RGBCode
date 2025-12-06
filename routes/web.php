<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\WebSocketController;


Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/home', function () {
    return view('user.home');
})->middleware('auth')->name('home');

Route::get('/files', function () {
    return view('user.files');
})->middleware('auth')->name('files');

Route::get('/collaborations', [FileController::class, 'getCollaborations'])->middleware('auth')->name('collaborations');

Route::middleware('auth')->group(function () {

    Route::post('/files/create', [FileController::class, 'createFile'])->name('file.create');

    Route::get('/files/{id}', function ($id) {
        return view('user.file_editor', ['fileId' => $id]);
    })->name('file.editor');
    
    // API routes for file auto-save and sync
    Route::post('/files/{id}/update', [FileController::class, 'updateContent'])->name('file.update');
    Route::get('/files/{id}/content', [FileController::class, 'getContent'])->name('file.content');
    
    // Collaborators management
    Route::get('/files/{id}/collaborators', [FileController::class, 'getCollaborators'])->name('file.collaborators');
    Route::post('/files/{id}/collaborators/add', [FileController::class, 'addCollaborator'])->name('file.collaborators.add');
    Route::post('/files/{id}/collaborators/remove', [FileController::class, 'removeCollaborator'])->name('file.collaborators.remove');
});

// API routes for WebSocket authentication (no CSRF needed)
Route::post('/api/websocket/validate', [WebSocketController::class, 'validateConnection']);