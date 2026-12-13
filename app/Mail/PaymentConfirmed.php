<?php

namespace App\Mail;

use App\Models\Order;
use App\Support\OrderDocuments;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PaymentConfirmed extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Order $order) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: __('Conferma di pagamento #:reference – SAFIR FOREST', ['reference' => $this->order->reference]),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.payment-confirmed',
        );
    }

    /**
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        $documents = app(OrderDocuments::class);

        return [
            Attachment::fromData(
                fn () => $documents->paymentConfirmationPdf($this->order),
                $documents->paymentConfirmationFilename($this->order),
            )->withMime('application/pdf'),
        ];
    }
}
