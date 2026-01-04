<?php

use App\Mail\TestMail;

use Illuminate\Support\Facades\{
    Mail,
    Route
};

Route::get('/', function () {
    return view('welcome');
});

Route::get('/send-mail', function () {
    Mail::to('fill_your_email_here@example.com')->send(new TestMail());
    return 'Email sent successfully';
});
