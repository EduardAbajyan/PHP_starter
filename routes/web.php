<?php

Route::get('route/{id}/{username}', 'HomeController@showRouteParams')->name('route.params');
Route::get('', 'HomeController@index')->name('home');