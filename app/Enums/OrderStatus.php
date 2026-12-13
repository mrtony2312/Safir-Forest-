<?php

namespace App\Enums;

enum OrderStatus: string
{
    case PendingPayment = 'pending_payment';
    case PaymentProofSubmitted = 'payment_proof_submitted';
    case PaymentVerification = 'payment_verification';
    case Paid = 'paid';
    case Processing = 'processing';
    case Shipped = 'shipped';
    case Delivered = 'delivered';
    case Cancelled = 'cancelled';

    public function customerLabel(): string
    {
        return match ($this) {
            self::PendingPayment => 'În așteptarea plății',
            self::PaymentProofSubmitted => 'Dovadă de plată trimisă',
            self::PaymentVerification => 'Verificare plată',
            self::Paid => 'Plătită',
            self::Processing => 'În pregătire',
            self::Shipped => 'Expediată',
            self::Delivered => 'Livrată',
            self::Cancelled => 'Anulată',
        };
    }

    public function adminLabel(): string
    {
        return match ($this) {
            self::PendingPayment => 'Paiement en attente',
            self::PaymentProofSubmitted => 'Preuve reçue',
            self::PaymentVerification => 'Vérification bancaire',
            self::Paid => 'Payée',
            self::Processing => 'En préparation',
            self::Shipped => 'Expédiée',
            self::Delivered => 'Livrée',
            self::Cancelled => 'Annulée',
        };
    }
}
