<?php

use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Auth\SignUpController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\GroupChatController;
use App\Http\Controllers\PostContoller;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UsersController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'home'])->name('home');


Route::middleware('guest')->group(function () {
   Route::get('login', [LoginController::class, 'login'])->name('login');
   Route::post('login', [LoginController::class, 'attempt'])->name('login.attempt');

   Route::get('signup', [SignUpController::class, 'signUp'])->name('signup');
   Route::post('signup', [SignUpController::class, 'store'])->name('signup.store');

   Route::get('forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
   Route::post('forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
   Route::get('reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');

   Route::post('reset-password/update', [ResetPasswordController::class, 'reset'])->name('password.update');
});

Route::middleware('auth')->group(function () {
   Route::post('logout', [LoginController::class, 'logout'])->name('logout');


   // Profile Routes
   Route::get('/profile', [ProfileController::class, 'profile'])->name('profile');
   Route::POST('/profile/update/{user}', [ProfileController::class, 'updateProfile'])->name('profile.update');
   Route::POST('/profile/password/update/{user}', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
   Route::get('/profile/delete', [ProfileController::class, 'delete'])->name('profile.delete');
   Route::delete('/profile/destroy/{user}', [ProfileController::class, 'destroy'])->name('profile.destroy');


   // Post Routes
   Route::get('post', [PostController::class, 'index'])->name('post.index');
   Route::post('post/store', [PostController::class, 'store'])->name('post.store');
   Route::post('post/update{post}', [PostController::class, 'update'])->name('post.update');
   Route::delete('post/delete{post}', [PostController::class, 'delete'])->name('post.delete');

   // Chat Routes
   Route::get('chat', [ChatController::class, 'index'])->name('chat');
   Route::get('/chat/{chat}', [ChatController::class, 'show'])->name('chat.show');
   Route::get('private-chat/{user}', [ChatController::class, 'getPrivateChat'])->name('chat.private');
   Route::post('send-message/{chat}', [ChatController::class, 'sendMessage'])->name('message.send');
   Route::get('group-create', [GroupChatController::class, 'createGroupForm'])->name('group.create');
   Route::post('group-create', [GroupChatController::class, 'createGroup'])->name('group.create.store');
   Route::get('leave-group-form/{chat}', [GroupChatController::class, 'leaveGroupFrom'])->name('group.leave.form');
   Route::post('leave-group/{chat}', [GroupChatController::class, 'leaveGroup'])->name('group.leave');
   Route::get('update-group-form/{chat}', [GroupChatController::class, 'updateGroupForm'])->name('group.update.form');
   Route::post('update-group/{chat}', [GroupChatController::class, 'updateGroup'])->name('group.update');



   // Users Route
   Route::get('users', [UsersController::class, 'users'])->name('users');
   Route::get('search-users', [UsersController::class, 'searchUser'])->name('users.search');
});
