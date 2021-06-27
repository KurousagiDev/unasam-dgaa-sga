<?php


Route::get('', function () {
    return redirect('/tesoreria/vouchers');
});
Route::get('vouchers','VouchersController@index');
Route::get('vouchers/{voucher}','VouchersController@edit');
Route::patch('vouchers/{voucher}','VouchersController@update');
Route::delete('vouchers/{voucher}','VouchersController@destroy');