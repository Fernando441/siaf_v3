<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NotificacionSeminuevos extends Mailable
{
    use Queueable, SerializesModels;

    public $unidad;

    public function __construct($unidad)
    {
        $this->unidad = $unidad;
    }

    public function build()
    {
        // return $this->subject('Confirmación de apartado de vehículo')
        //             ->view('emails.seminuevos-apartado');

        return $this->subject('Confirmación de apartado de vehículo')
                    ->view('emails.seminuevos-apartado')
                    ->with([
                        'logo' => $this->embed(
                            public_path('theme/assets/media/logos/LogoJetVan-sin-fondo.png')
                        )
                    ]);
                    
    }
}
