<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('public_token', 64)->nullable()->unique();
            $table->string('checkout_token', 64)->nullable()->unique();
            $table->timestamp('order_mail_sent_at')->nullable();
            $table->timestamp('admin_notified_at')->nullable();
            $table->timestamp('reminder_sent_at')->nullable();
            $table->timestamp('cancel_warning_sent_at')->nullable();
            $table->timestamp('payment_confirmed_at')->nullable();
            $table->foreignId('payment_confirmed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->decimal('amount_received', 10, 2)->nullable();
            $table->string('bank_reference')->nullable();
            $table->timestamp('payment_mail_sent_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamp('cancel_mail_sent_at')->nullable();
            $table->text('internal_note')->nullable();
        });

        DB::table('orders')->where('status', 'pending')->update(['status' => 'pending_payment']);
        DB::table('orders')->where('status', 'completed')->update(['status' => 'delivered']);

        DB::table('orders')->whereNull('public_token')->orderBy('id')->lazyById()->each(function (object $order): void {
            DB::table('orders')->where('id', $order->id)->update([
                'public_token' => Str::random(48),
            ]);
        });

        Schema::create('payment_proofs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->string('path');
            $table->string('original_name');
            $table->string('mime', 127);
            $table->unsignedInteger('size');
            $table->timestamps();
        });

        Schema::create('order_status_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->string('from_status')->nullable();
            $table->string('to_status');
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('reason', 500);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_status_histories');
        Schema::dropIfExists('payment_proofs');

        DB::table('orders')->where('status', 'pending_payment')->update(['status' => 'pending']);

        Schema::table('orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('payment_confirmed_by');
            $table->dropColumn([
                'public_token',
                'checkout_token',
                'order_mail_sent_at',
                'admin_notified_at',
                'reminder_sent_at',
                'cancel_warning_sent_at',
                'payment_confirmed_at',
                'amount_received',
                'bank_reference',
                'payment_mail_sent_at',
                'cancelled_at',
                'cancel_mail_sent_at',
                'internal_note',
            ]);
        });
    }
};
