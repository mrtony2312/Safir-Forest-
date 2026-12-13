<?php

namespace App\Support;

use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;

class PaymentReceipt
{
    /**
     * @return array{
     *     order: Order,
     *     orderedOn: string,
     *     deliveryFrom: string,
     *     deliveryTo: string,
     *     seller: array{name: string, address: string, cui: string, vat: string, reg: string, phone: string}
     * }
     */
    public function data(Order $order): array
    {
        $order->loadMissing('items');
        $ordered = $order->created_at->timezone('Europe/Bucharest');

        return [
            'order' => $order,
            'orderedOn' => $ordered->copy()->locale('ro')->translatedFormat('j F Y'),
            'deliveryFrom' => $ordered->copy()->addDays(3)->locale('ro')->translatedFormat('j F Y'),
            'deliveryTo' => $ordered->copy()->addDays(5)->locale('ro')->translatedFormat('j F Y'),
            'seller' => [
                'name' => 'SAFIR FOREST TRANS SRL',
                'address' => 'Șoseaua Centurii, Jilava, Ilfov, 077120, România',
                'cui' => '35873873',
                'vat' => 'RO35873873',
                'reg' => 'J23/1303/2016',
                'phone' => '+40 758 277 399',
            ],
        ];
    }

    public function pdf(Order $order): string
    {
        return Pdf::loadView('pdf.payment-receipt', $this->data($order))
            ->setPaper('a4')
            ->setOption('defaultFont', 'DejaVu Sans')
            ->output();
    }

    public function filename(Order $order): string
    {
        return 'Chitanta-'.$order->reference.'.pdf';
    }
}
