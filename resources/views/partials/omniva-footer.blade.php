<footer class="sf-foot" id="site-footer">
    <div class="sf-foot__panel">
        <div class="sf-foot__grid">
            <div>
                <a href="{{ route('home') }}" class="sf-foot__logo">
                    <img src="{{ asset('images/logo-safir.png') }}" alt="Safir Forest">
                </a>
                <p class="sf-foot__name">SAFIR FOREST TRANS SRL</p>
                <p>Șoseaua Centurii, Jilava, Ilfov, 077120, România</p>
                <p>CUI 35873873 · RO35873873 · J23/1303/2016</p>
                <p><a href="tel:+40758277399">+40 758 277 399</a></p>
                <p><a href="{{ route('contact') }}">{{ __('Contattaci') }}</a></p>
                <p>Plata: numai transfer bancar în avans.</p>
            </div>
            <div>
                <p class="sf-foot__title">{{ __('Il nostro magazzino') }}</p>
                <a href="{{ route('page', 'despre-noi') }}">{{ __('Chi siamo') }}</a>
                <a href="{{ route('shop') }}">{{ __('Negozio') }}</a>
                <a href="{{ route('category', 'peleti-din-lemn') }}">{{ __('Pellet di legno') }}</a>
                <a href="{{ route('category', 'lemn-de-foc') }}">{{ __('Legna da ardere') }}</a>
                <a href="{{ route('category', 'sobe-pe-peleti') }}">{{ __('Stufe a pellet') }}</a>
                <a href="{{ route('category', 'brichete-din-lemn') }}">{{ __('Bricchetti di legno') }}</a>
            </div>
            <div>
                <p class="sf-foot__title">{{ __('Le nostre politiche') }}</p>
                <a href="{{ route('page', 'confidentialitate') }}">{{ __('Privacy') }}</a>
                <a href="{{ route('page', 'expediere-si-livrare') }}">{{ __('Spedizione e consegna') }}</a>
                <a href="{{ route('page', 'returnari-si-rambursari') }}">{{ __('Resi e rimborsi') }}</a>
                <a href="{{ route('page', 'note-legale') }}">{{ __('Note legali') }}</a>
                <a href="{{ route('page', 'metode-de-plata') }}">{{ __('Metodi di pagamento') }}</a>
                <a href="{{ route('page', 'termeni-si-conditii') }}">{{ __('Termini e condizioni') }}</a>
            </div>
            <div>
                <p class="sf-foot__title">{{ __('Il mio account') }}</p>
                <a href="{{ route('tracking-order') }}">{{ __('Traccia ordine') }}</a>
                <a href="{{ route('page', 'expediere-si-livrare') }}">{{ __('Spedizione e consegna') }}</a>
                <a href="{{ route('page', 'returnari-si-rambursari') }}">{{ __('Resi e cambi') }}</a>
                <a href="{{ route('cart') }}">{{ __('Carrello') }}</a>
                <a href="{{ route('account') }}">{{ __('Account') }}</a>
            </div>
        </div>
        <div class="sf-foot__bottom">
            <p>© {{ date('Y') }} SAFIR FOREST TRANS SRL</p>
            <div class="rizzo-payment-logos">
                <img src="{{ asset('images/payments/visa.png') }}" alt="Visa">
                <img src="{{ asset('images/payments/mastercard.png') }}" alt="Mastercard">
                <img src="{{ asset('images/payments/paypal.svg') }}" alt="PayPal">
                <img src="{{ asset('images/payments/satispay.webp') }}" alt="Satispay">
                <img src="{{ asset('images/payments/scalapay.png') }}" alt="Scalapay">
                <img src="{{ asset('images/payments/klarna.png') }}" alt="Klarna">
            </div>
        </div>
    </div>
</footer>
<style>
    .sf-foot { padding: 28px 16px 20px; background: transparent; }
    .sf-foot__panel { width: min(1440px, 100%); margin: 0 auto; background: #0e0037; color: #fff; border-radius: 12px; padding: 42px 36px 22px; }
    .sf-foot__grid { display: grid; grid-template-columns: 1.4fr 1fr 1fr 1fr; gap: 28px; }
    .sf-foot__logo img { height: 48px; width: auto; background: #fff; border-radius: 8px; padding: 6px 10px; }
    .sf-foot__name, .sf-foot__title { font-weight: 650; margin: 16px 0 10px; }
    .sf-foot p, .sf-foot a { color: #fff; font-size: 14px; line-height: 1.7; text-decoration: none; }
    .sf-foot__grid a { display: block; }
    .sf-foot a:hover { text-decoration: underline; }
    .sf-foot__bottom { display: flex; justify-content: space-between; align-items: center; gap: 16px; flex-wrap: wrap; margin-top: 28px; padding-top: 16px; border-top: 1px solid rgba(255,255,255,.2); }
    .sf-foot .rizzo-payment-logos { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; }
    .sf-foot .rizzo-payment-logos img { height: 22px; width: auto; background: #fff; border-radius: 4px; padding: 3px 6px; }
    @media (max-width: 900px) {
        .sf-foot__panel { padding: 28px 18px 16px; }
        .sf-foot__grid { grid-template-columns: 1fr 1fr; }
        .sf-foot__bottom { justify-content: center; }
    }
    @media (max-width: 560px) {
        .sf-foot__grid { grid-template-columns: 1fr; }
    }
</style>
