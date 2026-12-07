<?php
use App\Http\Controllers\PeopleController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\EventRegistrationController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/people');
Route::get('/people', [PeopleController::class, 'people'])->name('people');
Route::get('/events', [EventController::class, 'events'])->name('events');
Route::get('/donations', [DonationController::class, 'donations'])->name('donations');
Route::get('/people/{person}', [PeopleController::class, 'showPerson'])->name('people.show');
Route::get('/people/{person}/register', [EventRegistrationController::class, 'showRegistrationForm'])->name('people.register');
Route::post('/people/{person}/register', [EventRegistrationController::class, 'registerForEvent']);
Route::get('/people/{person}/donate', [DonationController::class, 'showDonationForm'])->name('people.donate');
Route::post('/people/{person}/donate', [DonationController::class, 'saveDonation']);
