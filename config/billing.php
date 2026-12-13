<?php

return [

    'countries' => [
        'RO' => 'România',
    ],

    'payment_methods' => [
        'bonifico' => 'Bonifico anticipato',
        'vorkasse' => 'Bonifico anticipato',
    ],

    'statuses' => [
        'pending_payment' => 'În așteptarea plății',
        'payment_proof_submitted' => 'Dovadă de plată trimisă',
        'payment_verification' => 'Verificare plată',
        'paid' => 'Plătită',
        'processing' => 'În pregătire',
        'shipped' => 'Expediată',
        'delivered' => 'Livrată',
        'cancelled' => 'Anulată',
        'pending' => 'În așteptarea plății',
        'completed' => 'Livrată',
    ],

    'payment_deadline_hours' => 24,

    'payment_warning_hours' => 12,

    // Les commandes créées avant cette heure ne reçoivent pas les relances automatiques.
    'payment_automation_starts_at' => '2026-12-13 18:00:00',

    'provinces' => [
        'AB' => 'Alba',
        'AR' => 'Arad',
        'AG' => 'Argeș',
        'BC' => 'Bacău',
        'BH' => 'Bihor',
        'BN' => 'Bistrița-Năsăud',
        'BT' => 'Botoșani',
        'BV' => 'Brașov',
        'BR' => 'Brăila',
        'B' => 'București',
        'BZ' => 'Buzău',
        'CS' => 'Caraș-Severin',
        'CL' => 'Călărași',
        'CJ' => 'Cluj',
        'CT' => 'Constanța',
        'CV' => 'Covasna',
        'DB' => 'Dâmbovița',
        'DJ' => 'Dolj',
        'GL' => 'Galați',
        'GR' => 'Giurgiu',
        'GJ' => 'Gorj',
        'HR' => 'Harghita',
        'HD' => 'Hunedoara',
        'IL' => 'Ialomița',
        'IS' => 'Iași',
        'IF' => 'Ilfov',
        'MM' => 'Maramureș',
        'MH' => 'Mehedinți',
        'MS' => 'Mureș',
        'NT' => 'Neamț',
        'OT' => 'Olt',
        'PH' => 'Prahova',
        'SM' => 'Satu Mare',
        'SJ' => 'Sălaj',
        'SB' => 'Sibiu',
        'SV' => 'Suceava',
        'TR' => 'Teleorman',
        'TM' => 'Timiș',
        'TL' => 'Tulcea',
        'VS' => 'Vaslui',
        'VL' => 'Vâlcea',
        'VN' => 'Vrancea',
    ],

];
