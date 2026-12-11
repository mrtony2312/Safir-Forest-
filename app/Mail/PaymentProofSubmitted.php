<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PaymentProofSubmitted extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Order $order,
        public string $proofPath,
        public string $proofName,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: __('Prova di pagamento per l’ordine #:reference', ['reference' => $this->order->reference]),
            replyTo: [$this->order->email],
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.payment-proof-submitted',
        );
    }

    /**
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        return [
            Attachment::fromStorageDisk('local', $this->proofPath)->as($this->proofName),
        ];
    }
}
