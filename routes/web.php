<?php

use App\Http\Middleware\HandleInertiaRequests;
use App\Http\Middleware\RequirePrivateFrontendPreview;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('foundation')->name('foundation.')
    ->middleware([RequirePrivateFrontendPreview::class, HandleInertiaRequests::class])
    ->group(function (): void {
        Route::get('/', fn () => Inertia::render('Foundation/Overview', [
            'title' => 'Overview',
        ]))->name('overview');

        Route::get('/details', fn () => Inertia::render('Foundation/Details', [
            'title' => 'Details',
        ]))->name('details');

        Route::get('/design-system', fn () => Inertia::render('Foundation/DesignSystem', [
            'title' => 'Design system',
        ]))->name('design-system');
    });
