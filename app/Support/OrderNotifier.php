<?php

namespace App\Support;

use App\Enums\OrderStatus;
use App\Mail\NewOrderAdminNotification;
use App\Mail\OrderCancelledUnpaid;
use App\Mail\OrderConfirmation;
use App\Mail\OrderPlaced;
use App\Mail\PaymentConfirmed;
use App\Mail\PaymentDeadlineWarning;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;
use Throwable;

class OrderNotifier
{
    public function process(): void
    {
        $this->sendMissingOrderMails();
        $this->sendReminders();
        $this->sendDeadlineWarnings();
        $this->cancelExpired();
        $this->sendMissingPaymentMails();
        $this->sendMissingCancellationMails();
    }

    public function sendOrderReceived(Order $order): void
    {
        $this->sendOnce($order, 'order_mail_sent_at', function (Order $fresh): void {
            Mail::to($fresh->email)->send(new OrderPlaced($fresh));
        });
    }

    public function sendAdminAlert(Order $order): void
    {
        $adminAddress = config('mail.admin_address');
        if (! is_string($adminAddress) || $adminAddress === '') {
            return;
        }

        $this->sendOnce($order, 'admin_notified_at', function (Order $fresh) use ($adminAddress): void {
            Mail::to($adminAddress)->send(new NewOrderAdminNotification($fresh));
        });
    }

    public function sendPaymentConfirmed(Order $order): void
    {
        $this->sendOnce($order, 'payment_mail_sent_at', function (Order $fresh): void {
            Mail::to($fresh->email)->send(new PaymentConfirmed($fresh));
        });
    }

    public function sendCancellation(Order $order): void
    {
        $this->sendOnce($order, 'cancel_mail_sent_at', function (Order $fresh): void {
            Mail::to($fresh->email)->send(new OrderCancelledUnpaid($fresh));
        });
    }

    public function sendReminders(): void
    {
        $this->automated()
            ->whereIn('status', [OrderStatus::PendingPayment->value, 'pending'])
            ->whereIn('payment_method', ['bonifico', 'vorkasse'])
            ->whereNull('proof_uploaded_at')
            ->whereNull('payment_confirmed_at')
            ->whereNull('reminder_sent_at')
            ->where('created_at', '<=', now()->subMinutes(5))
            ->orderBy('id')
            ->each(function (Order $order): void {
                $this->sendOnce($order, 'reminder_sent_at', function (Order $fresh): void {
                    Mail::to($fresh->email)->send(new OrderConfirmation($fresh));
                }, function (Builder $query): void {
                    $query->whereNull('proof_uploaded_at')->whereNull('payment_confirmed_at');
                });
            });
    }

    public function sendDeadlineWarnings(): void
    {
        $warningHours = (int) config('billing.payment_warning_hours', 12);

        $this->automated()
            ->whereIn('status', [OrderStatus::PendingPayment->value, 'pending'])
            ->whereIn('payment_method', ['bonifico', 'vorkasse'])
            ->whereNull('payment_confirmed_at')
            ->whereNull('cancel_warning_sent_at')
            ->where('created_at', '<=', now()->subHours($warningHours))
            ->orderBy('id')
            ->each(function (Order $order): void {
                $this->sendOnce($order, 'cancel_warning_sent_at', function (Order $fresh): void {
                    Mail::to($fresh->email)->send(new PaymentDeadlineWarning($fresh));
                }, function (Builder $query): void {
                    $query->whereNull('payment_confirmed_at')->whereIn('status', [OrderStatus::PendingPayment->value, 'pending']);
                });
            });
    }

    public function cancelExpired(): void
    {
        $deadlineHours = (int) config('billing.payment_deadline_hours', 24);

        $this->automated()
            ->whereIn('status', [OrderStatus::PendingPayment->value, 'pending'])
            ->whereIn('payment_method', ['bonifico', 'vorkasse'])
            ->whereNull('payment_confirmed_at')
            ->whereNotNull('cancel_warning_sent_at')
            ->where('cancel_warning_sent_at', '<=', now()->subHours(12))
            ->where('created_at', '<=', now()->subHours($deadlineHours))
            ->orderBy('id')
            ->each(function (Order $order): void {
                $updated = Order::query()
                    ->whereKey($order->id)
                    ->whereIn('status', [OrderStatus::PendingPayment->value, 'pending'])
                    ->whereNull('payment_confirmed_at')
                    ->update([
                        'status' => OrderStatus::Cancelled->value,
                        'cancelled_at' => now(),
                    ]);

                if ($updated !== 1) {
                    return;
                }

                $order->refresh();
                OrderStatusHistory::query()->create([
                    'order_id' => $order->id,
                    'from_status' => OrderStatus::PendingPayment->value,
                    'to_status' => OrderStatus::Cancelled->value,
                    'user_id' => null,
                    'reason' => 'Annulation automatique : virement non confirmé après 24 heures, avertissement déjà envoyé.',
                ]);

                $this->sendCancellation($order);
            });
    }

    public function sendMissingOrderMails(): void
    {
        $this->automated()
            ->whereNull('order_mail_sent_at')
            ->where('status', '!=', OrderStatus::Cancelled->value)
            ->orderBy('id')
            ->each(fn (Order $order) => $this->sendOrderReceived($order));

        $this->automated()
            ->whereNull('admin_notified_at')
            ->where('status', '!=', OrderStatus::Cancelled->value)
            ->orderBy('id')
            ->each(fn (Order $order) => $this->sendAdminAlert($order));
    }

    public function sendMissingPaymentMails(): void
    {
        $this->automated()
            ->where('status', OrderStatus::Paid->value)
            ->whereNotNull('payment_confirmed_at')
            ->whereNull('payment_mail_sent_at')
            ->orderBy('id')
            ->each(fn (Order $order) => $this->sendPaymentConfirmed($order));
    }

    public function sendMissingCancellationMails(): void
    {
        $this->automated()
            ->where('status', OrderStatus::Cancelled->value)
            ->whereNotNull('cancelled_at')
            ->whereNull('cancel_mail_sent_at')
            ->orderBy('id')
            ->each(fn (Order $order) => $this->sendCancellation($order));
    }

    private function automated(): Builder
    {
        $query = Order::query();
        $starts = config('billing.payment_automation_starts_at');

        if (is_string($starts) && $starts !== '') {
            $query->where('created_at', '>=', Carbon::parse($starts, 'Europe/Bucharest'));
        }

        return $query;
    }

    /**
     * @param  callable(Order): void  $send
     * @param  (callable(Builder): void)|null  $constrain
     */
    private function sendOnce(Order $order, string $column, callable $send, ?callable $constrain = null): void
    {
        $claim = Order::query()->whereKey($order->id)->whereNull($column);
        if ($constrain !== null) {
            $constrain($claim);
        }

        if ($claim->update([$column => now()]) !== 1) {
            return;
        }

        try {
            $fresh = $order->fresh();
            if ($fresh === null) {
                Order::query()->whereKey($order->id)->update([$column => null]);

                return;
            }

            $fresh->load('items');
            $send($fresh);
        } catch (Throwable $exception) {
            Order::query()->whereKey($order->id)->update([$column => null]);
            report($exception);
        }
    }
}
