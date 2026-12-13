<?php

namespace App\Console\Commands;

use App\Support\OrderNotifier;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('orders:send-pending-confirmations')]
#[Description('Send the pending-payment reminder five minutes after an order when no proof was uploaded')]
class SendPendingOrderConfirmations extends Command
{
    public function handle(OrderNotifier $notifier): int
    {
        $notifier->sendReminders();

        return self::SUCCESS;
    }
}
