<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PruebasCorreo extends Mailable
{
    use Queueable, SerializesModels;

    public $user;

    public function __construct($user)
    {
        $this->user = $user;
    }

    public function build()
    {
        // return $this->subject('Confirmación de apartado de vehículo')
        //             ->view('emails.seminuevos-apartado');

        return $this->subject('Confirmación de apartado de vehículo')
                ->view('emails.pruebas-correo');

                    
    }
}
