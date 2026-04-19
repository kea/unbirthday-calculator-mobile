<?php

use App\Http\Controllers\ApplinksController;
use Illuminate\Support\Facades\Route;

Route::livewire('/onboarding', 'pages::onboarding')->name('onboarding');
Route::livewire('/', 'pages::home')->name('home');
Route::livewire('/people', 'pages::people.index')->name('people.index');
Route::livewire('/milestones', 'pages::milestones.index')->name('milestones.index');
Route::livewire('/settings', 'pages::settings')->name('settings');
Route::livewire('/person/create', 'pages::person.create')->name('person.create');
Route::livewire('/person/{person}/share', 'pages::person.share')->name('person.share');
Route::livewire('/person/{person}', 'pages::person.show')->name('person.show');

Route::get('.well-known/assetlinks.json', [ApplinksController::class, 'assetLinks']);
Route::get('.well-known/apple-app-site-association', [ApplinksController::class, 'appSiteAssociation']);
