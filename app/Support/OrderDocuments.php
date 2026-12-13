<?php

namespace App\Support;

use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;

class OrderDocuments
{
    /**
     * @return array{name: string, address: string, cui: string, vat: string, reg: string, phone: string}
     */
    public function seller(): array
    {
        return [
            'name' => 'SAFIR FOREST TRANS SRL',
            'address' => 'Șoseaua Centurii, Jilava, Ilfov, 077120, România',
            'cui' => '35873873',
            'vat' => 'RO35873873',
            'reg' => 'J23/1303/2016',
            'phone' => '+40 758 277 399',
        ];
    }

    /**
     * @return array{holder: string, iban: string, bic: string, bank: string, currency: string}
     */
    public function bank(): array
    {
        return [
            'holder' => trim(SiteTexts::text('bank.holder')),
            'iban' => trim(SiteTexts::text('bank.iban')),
            'bic' => trim(SiteTexts::text('bank.bic')),
            'bank' => trim(SiteTexts::text('bank.bank')),
            'currency' => trim(SiteTexts::text('bank.currency')) ?: 'RON',
        ];
    }

    public function orderConfirmationPdf(Order $order): string
    {
        return $this->render('pdf.order-confirmation', $order);
    }

    public function paymentConfirmationPdf(Order $order): string
    {
        return $this->render('pdf.payment-confirmation', $order);
    }

    public function orderConfirmationFilename(Order $order): string
    {
        return 'Confirmare-Comanda-'.$this->safeReference($order).'.pdf';
    }

    public function paymentConfirmationFilename(Order $order): string
    {
        return 'Confirmare-Plata-'.$this->safeReference($order).'.pdf';
    }

    /**
     * @return array<string, mixed>
     */
    public function viewData(Order $order): array
    {
        $order->loadMissing('items');
        $ordered = $order->created_at?->timezone('Europe/Bucharest');
        $paid = $order->payment_confirmed_at?->timezone('Europe/Bucharest');
        $logoPath = public_path('images/logo-safir.png');

        return [
            'order' => $order,
            'seller' => $this->seller(),
            'bank' => $this->bank(),
            'orderedOn' => $ordered?->locale('ro')->translatedFormat('j F Y, H:i') ?? '',
            'paidOn' => $paid?->locale('ro')->translatedFormat('j F Y, H:i') ?? '',
            'logo' => is_file($logoPath) ? 'data:image/png;base64,'.base64_encode((string) file_get_contents($logoPath)) : null,
        ];
    }

    private function render(string $view, Order $order): string
    {
        return Pdf::loadView($view, $this->viewData($order))
            ->setPaper('a4')
            ->setOption('defaultFont', 'DejaVu Sans')
            ->setOption('isRemoteEnabled', false)
            ->output();
    }

    private function safeReference(Order $order): string
    {
        $reference = preg_replace('/[^A-Za-z0-9_-]/', '', (string) $order->reference);

        return $reference !== '' ? $reference : 'comanda';
    }
}
