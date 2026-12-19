
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MidtransNotificationController;

Route::post('/midtrans/notification', MidtransNotificationController::class)
    ->name('api.midtrans.notification');
