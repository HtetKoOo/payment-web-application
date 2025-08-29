<?php

use App\Http\Controllers\Api\PageController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::namespace('Api')->group(function () {
    Route::post('register', 'AuthController@register');
    Route::post('login', 'AuthController@login');

    Route::middleware('auth:api')->group(function () {
        Route::post('logout', 'AuthController@logout');
        Route::get('profile', 'PageController@profile');

        Route::get('transaction', 'PageController@transaction');
        Route::get('transaction/{trx_id}', 'PageController@transactionDetail');

        Route::get('notification', 'PageController@notification');
        Route::get('notification/{id}', 'PageController@notificationDetail');

        Route::get('to-account-verify', 'PageController@toAccountVerify');

        Route::get('transfer/confirm', 'PageController@transferConfirm');
        Route::post('transfer/complete', 'PageController@transferComplete');

        Route::get('scan-and-pay-form', 'PageController@scanAndPayForm');
        Route::get('/scan-and-pay/confirm', 'PageController@scanAndPayConfirm');
        Route::post('/scan-and-pay/complete', 'PageController@scanAndPayComplete');
    });
});