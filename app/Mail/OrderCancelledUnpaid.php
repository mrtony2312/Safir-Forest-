<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderCancelledUnpaid extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Order $order) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: __('Comanda annullata #:reference – SAFIR FOREST', ['reference' => $this->order->reference]),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.order-cancelled-unpaid',
        );
    }
}
