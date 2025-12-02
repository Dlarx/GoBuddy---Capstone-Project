<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PageController;
use App\Http\Controllers\BusinessController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\UserActionController;
use App\Http\Controllers\GoogleController;
use App\Http\Controllers\PreferenceController;
use App\Http\Controllers\UserReviewController;
use App\Http\Controllers\BuddyController;
use App\Livewire\ItineraryDetails;

Route::get('/business-information', [BusinessController::class, 'showBusinessForm'])->middleware('auth')->name('businessInfo');
Route::post('/business/store', [BusinessController::class, 'store'])->middleware('auth')->name('business.store');
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/hotels', [PageController::class, 'hotels'])->name('hotels');
Route::get('/restaurants', [PageController::class, 'restaurants'])->name('restaurants');
Route::get('/inns', [PageController::class, 'inns'])->name('inns');
Route::get('/churches', [PageController::class, 'churches'])->name('churches');
Route::get('/resorts', [PageController::class, 'resorts'])->name('resorts');
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
//Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/sign-up-option', [LoginController::class, 'signUpOption'])->name('signup.option');
Route::get('/business-account', [LoginController::class, 'businessAccount'])->name('signup.business');
Route::get('/profile', [UserController::class, 'profile'])->name('profile');
Route::get('/login-and-security', [UserController::class, 'security'])->name('security');
Route::get('/favorites', [UserController::class, 'favorites'])->name('favorites');
Route::get('/visited-places', [UserController::class, 'visitedPlaces'])->name('visited');
Route::get('/profile-help-center', [UserController::class, 'profileHelpCenter'])->name('profileHelpCenter');
Route::get('/user-account', [LoginController::class, 'userAccount'])->name('signup.user');
Route::get('/business-account', [BusinessController::class, 'addBusiness'])->name('add-business');
Route::get('/business/{business}', [BusinessController::class, 'show'])->name('business.show');
Route::get('/business/{id}', [App\Http\Controllers\BusinessController::class, 'show'])->name('business.show');
Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');
Route::get('/preferences', [UserController::class, 'preferences'])->name('preferences');
Route::put('/preferences', [PreferenceController::class, 'update'])->name('preferences.update');
Route::get('/user/{id}', [UserController::class, 'show'])->name('user.show');
Route::post('/user-reviews', [UserReviewController::class, 'store'])->name('user-reviews.store');
Route::get('/terms-of-use', [PageController::class, 'terms'])->name('terms');
Route::get('/privacy-policy', [PageController::class, 'privacy'])->name('privacy');
Route::get('/help-center', [PageController::class, 'help'])->name('help');
Route::get('/itinerary', [UserController::class, 'itinerary'])->name('itinerary');
Route::get('/itinerary/{itinerary}/details', [UserController::class, 'showDetails'])->name('itinerary.details');
Route::post('/itinerary/{itinerary}/items', [UserController::class, 'storeItem'])->name('itinerary.items.store');
Route::post('/itinerary/{itinerary}/items/{item}/activities', [UserController::class, 'storeActivity'])->name('itinerary.activities.store');
Route::get('/itinerary/{itinerary}/items/{item}/edit', [UserController::class, 'editItem'])->name('itinerary.item.edit');
Route::put('/itinerary/{itinerary}/items/{item}', [UserController::class, 'updateItem'])->name('itinerary.item.update');
Route::put('/itinerary/{itinerary}', [UserController::class, 'updateItinerary'])->name('itinerary.update');
Route::get('/buddy/{id}', [BuddyController::class, 'show'])->name('buddy.show');
Route::put('/reviews/{review}', [ReviewController::class, 'update'])->name('reviews.update');

// Google Sign-In
Route::get('auth/google', [GoogleController::class, 'redirectToGoogle'])->name('google.login');
Route::get('auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);

// Google Sign-Up
Route::get('auth/google/signup', [GoogleController::class, 'redirectToGoogleSignUp'])->name('google.signup');
Route::get('auth/google/signup/callback', [GoogleController::class, 'handleGoogleSignUpCallback']);

Route::middleware('auth')->group(function () {
    Route::post('/business/{business}/favorite', [UserActionController::class, 'toggleFavorite'])->name('business.favorite');
    Route::post('/business/{business}/visited', [UserActionController::class, 'toggleVisited'])->name('business.visited');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/buddy', [BuddyController::class, 'index'])->name('buddy');
});



Route::middleware(['auth', 'role:business'])->group(function () {
});

Route::middleware(['auth', 'role:admin'])->group(function () {
});

Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/home', [UserController::class, 'dashboard'])->name('user.dashboard');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/user-profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});


