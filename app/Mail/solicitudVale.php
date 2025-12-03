<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

use App\Models\valeEquipo;

class solicitudVale extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $valesRegistrados = valeEquipo::all();
        $ultimoRegistro = valeEquipo::select('id')->orderBy('id', 'desc')->first();

        return $this->view('mail.solicitud', compact('valesRegistrados', 'ultimoRegistro'));
    }
}
