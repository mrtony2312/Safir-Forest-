<?php

namespace App\Http\Controllers;

use App\Mail\ContactAdminNotification;
use App\Mail\ContactConfirmation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function show(): View
    {
        return view('pages.contact');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['nullable', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        $contact = [
            'name' => $data['name'],
            'email' => $data['email'],
            'subject' => $data['subject'] ?? null,
            'message' => $data['message'],
        ];

        $adminAddress = config('mail.admin_address');
        if (! is_string($adminAddress) || $adminAddress === '') {
            return redirect()
                ->to(route('contact').'#contact-form')
                ->withInput()
                ->withErrors(['email' => __('Il messaggio non può essere inviato al momento. Riprova più tardi.')]);
        }

        try {
            Mail::to($adminAddress)->send(new ContactAdminNotification($contact));
        } catch (\Throwable $e) {
            report($e);

            return redirect()
                ->to(route('contact').'#contact-form')
                ->withInput()
                ->withErrors(['email' => __('Il messaggio non può essere inviato al momento. Riprova più tardi.')]);
        }

        try {
            Mail::to($contact['email'])->send(new ContactConfirmation($contact));
        } catch (\Throwable $e) {
            report($e);
        }

        return redirect()
            ->to(route('contact').'#contact-form')
            ->with('success', __('Grazie! La tua richiesta è stata inviata. Riceverai a breve una conferma via e-mail.'));
    }
}
