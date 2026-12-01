<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NotificacionVoluntMatchMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $titulo;
    public string $nombreDestinatario;
    public string $mensajePrincipal;
    public ?string $detalleExtra;
    public ?string $textoBoton;
    public ?string $urlBoton;

    public function __construct(
        string $titulo,
        string $nombreDestinatario,
        string $mensajePrincipal,
        ?string $detalleExtra = null,
        ?string $textoBoton = 'Ir a mi Panel VoluntMatch',
        ?string $urlBoton = null
    ) {
        $this->titulo = $titulo;
        $this->nombreDestinatario = $nombreDestinatario;
        $this->mensajePrincipal = $mensajePrincipal;
        $this->detalleExtra = $detalleExtra;
        $this->textoBoton = $textoBoton;
        $this->urlBoton = $urlBoton ?: url('/dashboard');
    }

    public function build()
    {
        return $this->subject($this->titulo . ' | VoluntMatch Cusco')
                    ->view('emails.notificacion');
    }
}