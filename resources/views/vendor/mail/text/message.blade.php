<x-mail::layout>
    {{-- Header --}}
    <x-slot:header>
        <x-mail::header :url="config('app.url')">
            Safir Forest
        </x-mail::header>
    </x-slot:header>

    {{-- Body --}}
    {{ $slot }}

    {{-- Subcopy --}}
    @isset($subcopy)
        <x-slot:subcopy>
            <x-mail::subcopy>
                {{ $subcopy }}
            </x-mail::subcopy>
        </x-slot:subcopy>
    @endisset

    {{-- Footer --}}
    <x-slot:footer>
        <x-mail::footer>
            Safir Forest · SAFIR FOREST TRANS SRL
            Șoseaua Centurii, Jilava, Ilfov, 077120, România
            Telefon: +40 758 277 399
            CUI 35873873 · RO35873873 · J23/1303/2016
            © {{ date('Y') }} SAFIR FOREST TRANS SRL. Tutti i diritti riservati.
        </x-mail::footer>
    </x-slot:footer>
</x-mail::layout>
