<?php

use App\Http\Controllers\Api\V1\DomainAvailabilityController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function (): void {
    Route::get('/health', fn () => response()->json([
        'name' => config('app.name'),
        'status' => 'ok',
        'version' => 'v1',
    ]));

    Route::post('/domains/availability', DomainAvailabilityController::class)
        ->name('api.v1.domains.availability');
});
