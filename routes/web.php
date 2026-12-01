<?php

use App\Livewire\Registration\IndividualWizard;
use App\Livewire\Registration\OrganizationForm;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');
Route::get('/register', IndividualWizard::class)->name('registration.individual');
Route::get('/register/organization', OrganizationForm::class)->name('registration.organization');
Route::view('/register/success', 'registration.success')->name('registration.success');
Route::view('/privacy', 'legal.privacy')->name('privacy');
