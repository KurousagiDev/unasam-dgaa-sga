<?php


Route::get('', function () {
    return redirect('/tesoreria/vouchers');
});
Route::get('vouchers','VouchersController@index');