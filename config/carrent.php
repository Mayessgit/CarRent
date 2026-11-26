<?php

/*
|--------------------------------------------------------------------------
| CarRent — paramètres de localisation (Tunisie)
|--------------------------------------------------------------------------
|
| Toute l'application (formatage des prix, formulaires, PDF, graphiques)
| lit ces valeurs : un seul endroit à modifier pour changer de marché.
|
*/

return [

    'country' => [
        'code' => 'TN',
        'name' => 'Tunisie',
        'name_ar' => 'تونس',
        'phone_code' => '+216',
    ],

    'currency' => [
        'code' => 'TND',
        'name' => 'Dinar tunisien',
        'symbol' => 'TND',
        'decimals' => 3,
        'decimal_separator' => ',',
        'thousands_separator' => ' ',
    ],

    'timezone' => 'Africa/Tunis',

    'locale' => 'fr',
    'fallback_locale' => 'fr',

    /*
    | Langues disponibles. La direction est utilisée par les layouts pour
    | préparer une interface RTL le jour où l'arabe sera traduit.
    */
    'locales' => [
        'fr' => ['label' => 'Français', 'dir' => 'ltr'],
        'ar' => ['label' => 'العربية', 'dir' => 'rtl'],
        'en' => ['label' => 'English', 'dir' => 'ltr'],
    ],

    'company' => [
        'name' => 'CarRent',
        'address' => '12 avenue Habib Bourguiba, 1001 Tunis',
        'phone' => '+216 71 250 300',
        'mobile' => '+216 22 145 780',
        'email' => 'contact@carrent.tn',
        'hours' => 'Lun – Dim : 8h00 – 20h00',
        'agencies_count' => 12,
    ],

    /*
    | Caution demandée à la prise en charge (empreinte bancaire), en TND.
    */
    'deposit' => 1500.000,

    'payments' => [
        'default_gateway' => 'manual',

        /*
        | Prestataires prévus pour le marché tunisien. Aucun n'est activé :
        | l'intégration réelle nécessite les identifiants marchands.
        */
        'providers' => [
            'manual' => ['label' => 'Paiement à l’agence', 'enabled' => true, 'env' => null],
            'konnect' => ['label' => 'Konnect', 'enabled' => false, 'env' => 'KONNECT_API_KEY'],
            'paymee' => ['label' => 'Paymee', 'enabled' => false, 'env' => 'PAYMEE_API_KEY'],
            'clictopay' => ['label' => 'ClicToPay', 'enabled' => false, 'env' => 'CLICTOPAY_API_KEY'],
        ],
    ],

    /*
    | Les 24 gouvernorats tunisiens.
    */
    'governorates' => [
        'Tunis',
        'Ariana',
        'Ben Arous',
        'Manouba',
        'Nabeul',
        'Zaghouan',
        'Bizerte',
        'Béja',
        'Jendouba',
        'Le Kef',
        'Siliana',
        'Sousse',
        'Monastir',
        'Mahdia',
        'Sfax',
        'Kairouan',
        'Kasserine',
        'Sidi Bouzid',
        'Gabès',
        'Médenine',
        'Tataouine',
        'Gafsa',
        'Tozeur',
        'Kébili',
    ],

    /*
    | Villes proposées dans les filtres et les formulaires.
    */
    'cities' => [
        'Tunis',
        'Ariana',
        'Ben Arous',
        'Manouba',
        'Sfax',
        'Sousse',
        'Monastir',
        'Hammamet',
        'Nabeul',
        'Bizerte',
        'Kairouan',
        'Gabès',
        'Djerba',
        'Mahdia',
        'Gafsa',
        'Tozeur',
        'Béja',
        'Jendouba',
        'Kasserine',
        'Médenine',
        'Tataouine',
        'Zaghouan',
        'Siliana',
        'Le Kef',
        'Sidi Bouzid',
        'Kébili',
    ],

    /*
    | Agences et points de retrait / restitution.
    */
    'pickup_locations' => [
        'Aéroport international de Tunis-Carthage',
        'Aéroport international de Djerba-Zarzis',
        'Aéroport international de Monastir Habib-Bourguiba',
        'Aéroport international de Sfax-Thyna',
        'Aéroport international d’Enfidha-Hammamet',
        'Gare de Tunis',
        'Centre-ville de Tunis',
        'Centre-ville de Sousse',
        'Centre-ville de Sfax',
        'Centre-ville de Nabeul',
    ],

];
