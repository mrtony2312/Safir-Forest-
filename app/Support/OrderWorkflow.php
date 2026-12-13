<?php

namespace App\Support;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderWorkflow
{
    public function record(Order $order, ?string $from, OrderStatus $to, ?User $actor, string $reason): void
    {
        DB::transaction(function () use ($order, $from, $to, $actor, $reason): void {
            $order->forceFill(['status' => $to->value])->save();
            $order->statusHistories()->create([
                'from_status' => $from,
                'to_status' => $to->value,
                'user_id' => $actor?->id,
                'reason' => $reason,
            ]);
        });
    }

    public function markProofSubmitted(Order $order): void
    {
        $from = $order->normalizedStatus();

        if ($from === OrderStatus::PendingPayment->value) {
            $this->record(
                $order,
                $from,
                OrderStatus::PaymentProofSubmitted,
                null,
                'Le client a transmis une preuve de paiement.',
            );
        }
    }

    public function startVerification(Order $order, User $actor): void
    {
        $from = $order->normalizedStatus();
        $allowed = [
            OrderStatus::PendingPayment->value,
            OrderStatus::PaymentProofSubmitted->value,
        ];

        if (! in_array($from, $allowed, true)) {
            throw ValidationException::withMessages([
                'status' => 'Cette commande ne peut pas passer en vérification.',
            ]);
        }

        $this->record($order, $from, OrderStatus::PaymentVerification, $actor, 'Vérification bancaire ouverte.');
    }

    public function confirmPayment(Order $order, User $actor, float $amount, ?string $bankReference): void
    {
        $from = $order->normalizedStatus();

        if ($order->payment_confirmed_at !== null || $from === OrderStatus::Paid->value) {
            throw ValidationException::withMessages([
                'payment' => 'Ce paiement est déjà confirmé.',
            ]);
        }

        $allowed = [
            OrderStatus::PendingPayment->value,
            OrderStatus::PaymentProofSubmitted->value,
            OrderStatus::PaymentVerification->value,
            OrderStatus::Cancelled->value,
        ];

        if (! in_array($from, $allowed, true)) {
            throw ValidationException::withMessages([
                'payment' => 'Ce statut ne permet pas de confirmer le paiement.',
            ]);
        }

        DB::transaction(function () use ($order, $from, $actor, $amount, $bankReference): void {
            $order->forceFill([
                'status' => OrderStatus::Paid->value,
                'payment_confirmed_at' => now(),
                'payment_confirmed_by' => $actor->id,
                'amount_received' => round($amount, 2),
                'bank_reference' => $bankReference,
                'cancelled_at' => null,
            ])->save();

            $order->statusHistories()->create([
                'from_status' => $from,
                'to_status' => OrderStatus::Paid->value,
                'user_id' => $actor->id,
                'reason' => 'Paiement confirmé manuellement après contrôle du compte.',
            ]);
        });
    }

    public function rejectProof(Order $order, User $actor, string $reason): void
    {
        $from = $order->normalizedStatus();
        $allowed = [
            OrderStatus::PaymentProofSubmitted->value,
            OrderStatus::PaymentVerification->value,
        ];

        if (! in_array($from, $allowed, true)) {
            throw ValidationException::withMessages([
                'status' => 'Aucune preuve n’est en attente de décision.',
            ]);
        }

        $this->record($order, $from, OrderStatus::PendingPayment, $actor, $reason);
    }

    public function advance(Order $order, User $actor, OrderStatus $to): void
    {
        $expected = [
            OrderStatus::Paid->value => OrderStatus::Processing,
            OrderStatus::Processing->value => OrderStatus::Shipped,
            OrderStatus::Shipped->value => OrderStatus::Delivered,
        ];

        $from = $order->normalizedStatus();

        if (($expected[$from] ?? null) !== $to) {
            throw ValidationException::withMessages([
                'status' => 'Ce changement de statut n’est pas autorisé.',
            ]);
        }

        $reasons = [
            OrderStatus::Processing->value => 'Préparation lancée après paiement confirmé.',
            OrderStatus::Shipped->value => 'Commande expédiée.',
            OrderStatus::Delivered->value => 'Commande livrée.',
        ];

        $this->record($order, $from, $to, $actor, $reasons[$to->value]);
    }

    public function cancel(Order $order, User $actor, string $reason): void
    {
        $from = $order->normalizedStatus();

        if (in_array($from, [OrderStatus::Cancelled->value, OrderStatus::Delivered->value], true)) {
            throw ValidationException::withMessages([
                'status' => 'Cette commande ne peut plus être annulée.',
            ]);
        }

        DB::transaction(function () use ($order, $from, $actor, $reason): void {
            $order->forceFill([
                'status' => OrderStatus::Cancelled->value,
                'cancelled_at' => now(),
            ])->save();

            $order->statusHistories()->create([
                'from_status' => $from,
                'to_status' => OrderStatus::Cancelled->value,
                'user_id' => $actor->id,
                'reason' => $reason,
            ]);
        });
    }
}
