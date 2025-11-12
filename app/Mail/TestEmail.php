<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

// // send email with queue 
// class TestEmail extends Mailable implements ShouldQueue
// {
//     use Queueable, SerializesModels;

//     public $data;
//     public function __construct($data)
//     {
//         $this->data = $data;
//     }


//     public function build()
//     {
//         return $this->subject('Materi Petemuan 11 Complete')
//                     ->view('emails.test')
//                     ->with('data', $this->data);
//     }

// send email without queue
class TestEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $data;
    public function __construct($data)
    {
        $this->data = $data;
    }


    public function build()
    {
        return $this->subject('Materi Petemuan 11 Complete')
                    ->view('emails.test')
                    ->with('data', $this->data);
    }

}
