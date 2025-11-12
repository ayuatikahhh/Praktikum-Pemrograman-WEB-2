<?php

use Illuminate\Support\Facades\Route;
use App\Mail\TestEmail;
use Illuminate\Support\Facades\Mail;

// send email witH queue
Route::get('/send-email-queue', function () {
    $data = ['name' => 'Ayu Atikah'];

    Mail::to('ayuatikah@mail.ugm.ac.id')->queue(new TestEmail($data));

    return 'Email dimasukkan ke antrian (queue)!';
});


// send email without queue
Route::get('/send-email', function () {
    $data = ['name' => 'Ayu Atikah'];
    Mail::to('ayuatikah@mail.ugm.ac.id')->send(new TestEmail($data)); 
    return 'Email telah dikirimkan!';
});
