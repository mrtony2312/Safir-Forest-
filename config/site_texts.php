<?php

return [

    'locales' => [
        'it' => 'Română',
    ],

    'fallback' => 'it',

    'groups' => [
        [
            'label' => 'Message de paiement',
            'hint' => 'Texte vu par le client sur la page de paiement et après la commande. HTML simple autorisé : entourez chaque phrase avec <p> et </p>.',
            'keys' => [
                'bank.message_html',
            ],
        ],
        [
            'label' => 'Compte bancaire',
            'hint' => 'Ces informations s’affichent après la commande et sur la page Méthodes de paiement. Utilisez « Supprimer le compte » pour tout effacer, puis saisissez un nouveau compte si besoin.',
            'keys' => [
                'bank.holder',
                'bank.iban',
                'bank.bic',
                'bank.bank',
                'bank.currency',
                'bank.transfer_type',
            ],
        ],
    ],

    'fields' => [
        'bank.message_html' => [
            'label' => 'Texte complet',
            'type' => 'html',
        ],
        'bank.show_on_confirmation' => [
            'label' => 'Afficher le compte sur la page de confirmation',
            'type' => 'checkbox',
        ],
        'bank.holder' => ['label' => 'Nom du titulaire', 'type' => 'text'],
        'bank.iban' => ['label' => 'IBAN / numéro de compte', 'type' => 'text'],
        'bank.bic' => ['label' => 'BIC / SWIFT', 'type' => 'text'],
        'bank.bank' => ['label' => 'Banque', 'type' => 'text'],
        'bank.currency' => ['label' => 'Devise', 'type' => 'text'],
        'bank.transfer_type' => ['label' => 'Type de virement (ex. transfer bancar)', 'type' => 'text'],
    ],

    'defaults' => [
        'bank.message_html' => '<p>Plata se face numai prin transfer bancar în avans, în lei (RON). Comanda este expediată după primirea plății. Nu acceptăm cardul, PayPal sau alte metode.</p>',
        'bank.show_on_confirmation' => '1',
        'bank.holder' => '',
        'bank.iban' => '',
        'bank.bic' => '',
        'bank.bank' => '',
        'bank.currency' => '',
        'bank.transfer_type' => '',
    ],

];
