<?php

namespace App\Console\Commands;

use App\Support\OrderNotifier;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('orders:process-payments')]
#[Description('Send order mails, payment reminders, deadline warnings and cancel unpaid orders')]
class ProcessOrderPayments extends Command
{
    public function handle(OrderNotifier $notifier): int
    {
        $notifier->process();

        return self::SUCCESS;
    }
}
