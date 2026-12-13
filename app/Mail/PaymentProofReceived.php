<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PaymentProofReceived extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Order $order) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: __('Documento ricevuto per la comanda #:reference — Safir Forest', ['reference' => $this->order->reference]),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.payment-proof-received',
        );
    }
}
