<?php

return [
    'admin' => [
        'acl' => [
            'create' => 'Unda',
            'delete' => 'Futa',
            'edit' => 'Hariri',
            'index' => 'Unda',
            'manage' => 'Unda na Hariri',
            'settings' => 'Mipangilio',
            'view' => 'Tazama',
        ],

        'datagrid' => [
            'action' => 'Vitendo',
            'allowed-orders' => 'Oda Zinazoruhusiwa',
            'billed-to' => 'Aliyeandikiwa Bili',
            'customer-name' => 'Jina la Mteja',
            'delivery-date' => 'Tarehe ya Uwasilishaji',
            'delivery-day' => 'Siku ya Uwasilishaji',
            'delivery-orders' => 'Oda za Uwasilishaji',
            'delivery-time-from' => 'Muda wa Uwasilishaji Kuanzia',
            'delivery-time-slots' => 'Nafasi za Muda wa Uwasilishaji',
            'delivery-time-to' => 'Muda wa Uwasilishaji Hadi',
            'end-time' => 'Muda wa Mwisho',
            'guest' => 'Mgeni',
            'order' => 'Oda#',
            'order-id' => 'Kitambulisho cha Oda',
            'per-page' => 'Kila Ukurasa',
            'select-action' => 'Chagua Kitendo',
            'seller-name' => 'Jina la Muuzaji',
            'shipped-to' => 'Imesafirishwa Kwa',
            'start-time' => 'Muda wa Kuanza',

            'status' => [
                'canceled' => 'Imeghairiwa',
                'closed' => 'Imefungwa',
                'completed' => 'Imekamilika',
                'fraud' => 'Utapeli',
                'pending' => 'Inasubiri',
                'pending-payment' => 'Inasubiri Malipo',
                'processing' => 'Inachakatwa',
                'title' => 'Hali',
            ],
        ],

        'delivery-time-slot' => [
            'action' => 'Kitendo',
            'activate' => 'Washa',
            'active' => 'Hai',
            'add-slot' => 'Ongeza Nafasi',
            'admin-delivery-time-slots' => 'Nafasi za Muda wa Uwasilishaji za Msimamizi',
            'back-btn' => 'Rudi',
            'booked-locked' => 'Ina uhifadhi — zima badala ya kufuta',
            'booked-of' => ':booked kati ya :quota zimehifadhiwa',
            'cancel' => 'Ghairi',
            'create-error' => 'Tafadhali unda nafasi za muda wa uwasilishaji kabla ya kufuta.',
            'create-failed' => 'Nafasi za Muda wa Uwasilishaji hazikuundwa. Tafadhali jaza sehemu zote.',
            'create-success' => 'Nafasi za Muda wa Uwasilishaji Zimeundwa kwa Mafanikio.',
            'date' => 'Tarehe',
            'day' => 'Siku',
            'day-saved' => 'Siku ya uwasilishaji imehifadhiwa. Ongeza nafasi zake za muda hapa chini.',
            'deactivate' => 'Zima',
            'delete-confirm' => 'Una uhakika unataka kufuta nafasi hii?',
            'delete-failed' => 'Nafasi za Muda wa Uwasilishaji hazikufutwa.',
            'delete-success' => 'Nafasi za Muda wa Uwasilishaji zimefutwa kwa Mafanikio.',
            'delivery-date-day' => 'Tarehe/Siku ya Uwasilishaji',
            'delivery-date-error' => 'Tarehe na siku hazilingani',
            'delivery-orders' => 'Oda za Uwasilishaji',
            'delivery-slots' => 'Nafasi za Uwasilishaji',
            'delivery-time' => 'Muda-wa-Uwasilishaji',
            'delivery-time-slots' => 'Nafasi za Muda wa Uwasilishaji',
            'disable' => 'Zima',
            'edit' => 'Hariri',
            'enable' => 'Washa',
            'end-time' => 'Muda wa Mwisho',
            'end-time-exception' => '*Muda wa mwisho unapaswa kuwa mkubwa kuliko muda wa kuanza',
            'from' => 'Kuanzia',
            'full' => 'Imejaa',
            'general' => 'Jumla',
            'inactive' => 'Haitumiki',
            'minimum-time-updated' => 'Muda wa chini unaohitajika umesasishwa kwa nafasi zote.',
            'no-capacity' => 'Hakuna nafasi — haiwezi kuhifadhiwa',
            'no-slots' => 'Bado hakuna nafasi za muda wa uwasilishaji zilizoundwa.',
            'past' => 'Imepita',
            'past-locked' => 'Tarehe zilizopita zimefungwa na haziwezi kuhaririwa.',
            'quota' => 'Kiwango',
            'quota-hint' => 'Acha wazi kwa 0. Nafasi yenye kiwango cha 0 haipokei uhifadhi wowote.',
            'quota-placeholder' => 'Kiwango',
            'quotas' => 'Viwango',
            'save-btn' => 'Hifadhi Nafasi za Muda',
            'save-row' => 'Hifadhi',
            'saving' => 'Inahifadhi…',
            'select-date' => 'Chagua Tarehe',
            'selected-count' => ':count zimechaguliwa',
            'settings' => 'Mipangilio',
            'slot-count' => 'Nafasi :count',
            'start-time' => 'Muda wa Kuanza',
            'start-time-exception' => '*Muda wa kuanza unapaswa kuwa mdogo kuliko muda wa mwisho',
            'status' => 'Hali',
            'status-updated' => 'Hali imesasishwa kwa nafasi :count.',
            'time-slots' => 'Nafasi za Muda',
            'title' => 'Nafasi ya Muda wa Uwasilishaji',
            'to' => 'Hadi',
            'today' => 'Leo',
            'unsaved' => 'Haijahifadhiwa',
            'update-success' => 'Nafasi ya muda wa uwasilishaji imesasishwa kwa mafanikio.',

            'btn' => [
                'add-time-slot' => 'Ongeza Nafasi ya Muda',
                'delete' => 'Futa',
            ],

            'copy' => [
                'action' => 'Nakili kwenda…',
                'copying' => 'Inanakili…',
                'done' => 'Nafasi :copied zimenakiliwa, :skipped zimerukwa kwa kuingiliana.',
                'from' => 'Inanakili kutoka',
                'same-date' => 'Chagua tarehe tofauti ya kunakili kwenda.',
                'submit' => 'Nakili Nafasi',
                'summary' => 'Nafasi :count zitanakiliwa.',
                'title' => 'Nakili Nafasi',
                'to' => 'Nakili kwenda tarehe',
            ],

            'datagrid' => [
                'booked' => 'Uhifadhi',
                'slots' => 'Nafasi',
            ],

            'days' => [
                'friday' => 'Ijumaa',
                'monday' => 'Jumatatu',
                'saturday' => 'Jumamosi',
                'sunday' => 'Jumapili',
                'thursday' => 'Alhamisi',
                'tuesday' => 'Jumanne',
                'wednesday' => 'Jumatano',
            ],

            'errors' => [
                'already-created' => 'Nafasi ya Muda wa Uwasilishaji Tayari imeundwa.',
                'booked-delete' => 'Nafasi ambayo tayari ina uhifadhi haiwezi kufutwa. Iweke kuwa Haitumiki badala yake ili isitolewe tena wakati wa kulipa.',
                'date-booked' => 'Siku hii ina uhifadhi, kwa hivyo tarehe yake haiwezi kubadilishwa. Wateja tayari wameichagua wakati wa kulipa.',
                'date-taken' => 'Nafasi tayari zipo tarehe :date. Fungua siku hiyo ili kuongeza nafasi.',
                'delivery-date-array' => 'Tarehe za uwasilishaji lazima zitolewe katika orodha halali.',
                'delivery-date-each' => 'Kila ingizo la tarehe ya uwasilishaji linahitajika.',
                'delivery-date-required' => 'Angalau tarehe moja ya uwasilishaji lazima ichaguliwe.',
                'delivery-day-array' => 'Siku za uwasilishaji lazima zitolewe katika orodha halali.',
                'delivery-day-each' => 'Kila ingizo la siku ya uwasilishaji linahitajika.',
                'delivery-day-required' => 'Angalau siku moja ya uwasilishaji lazima ichaguliwe.',
                'end-time-array' => 'Muda wa mwisho lazima utolewe katika orodha halali.',
                'end-time-each' => 'Tafadhali weka muda wa mwisho kwa kila nafasi ya uwasilishaji.',
                'end-time-required' => 'Muda wa mwisho unahitajika kwa kila nafasi ya uwasilishaji.',
                'minimum-time-required' => 'Tafadhali bainisha muda wa chini wa maandalizi kabla ya uwasilishaji.',
                'not-found' => 'Nafasi hiyo ya muda wa uwasilishaji haipo tena.',
                'overlap' => 'Hii inaingiliana na nafasi iliyopo (:start–:end) katika tarehe hiyo hiyo.',
                'overlap-short' => 'Inaingiliana na nafasi iliyopo.',
                'past-date' => 'Tarehe ya uwasilishaji haiwezi kuwa ya zamani.',
                'past-delete' => 'Nafasi ambayo tarehe yake ya uwasilishaji imeshapita haiwezi kufutwa.',
                'past-edit' => 'Nafasi ambayo tarehe yake ya uwasilishaji imeshapita haiwezi kuhaririwa.',
                'quota-array' => 'Viwango vya uwasilishaji lazima vitolewe katika orodha halali.',
                'quota-below-booked' => 'Kiwango hakiwezi kuwa chini ya uhifadhi :booked ambao tayari umefanywa kwenye nafasi hii.',
                'quota-each' => 'Kila nafasi ya uwasilishaji lazima iwe na thamani ya kiwango.',
                'quota-min' => 'Kiwango lazima kiwe angalau 1 kwa kila nafasi ya uwasilishaji.',
                'quota-numeric' => 'Thamani za kiwango lazima ziwe nambari pekee.',
                'quota-required' => 'Kiwango cha uwasilishaji kinahitajika kwa kila nafasi ya muda.',
                'start-time-array' => 'Muda wa kuanza lazima utolewe katika orodha halali.',
                'start-time-each' => 'Tafadhali weka muda wa kuanza kwa kila nafasi ya uwasilishaji.',
                'start-time-error' => 'Muda wa kuanza unapaswa kuwa tofauti kwa siku moja ya uwasilishaji.',
                'start-time-required' => 'Muda wa kuanza unahitajika kwa kila nafasi ya uwasilishaji.',
                'status-array' => 'Hali lazima zitolewe katika orodha halali.',
                'status-each' => 'Kila nafasi ya uwasilishaji lazima iwe na hali (hai/haitumiki).',
                'status-required' => 'Hali inahitajika kwa kila nafasi ya uwasilishaji.',
            ],

            'generator' => [
                'create' => 'Unda Nafasi',
                'date' => 'Tarehe ya Uwasilishaji',
            ],

            'minimum-required-time' => [
                'hint' => 'Inatumika kwa kila nafasi. Oda zilizowekwa chini ya idadi hii ya siku kabla ya tarehe ya uwasilishaji haziwezi kutumia nafasi hiyo.',
                'info' => 'Weka idadi ya siku, k.m: 5. Na \\\\\"sifuri\\\\\" itachukuliwa kama siku ya sasa',
                'minimum-time-exception' => 'Muda wa chini unaohitajika lazima uwe kati ya 1 na 7',
                'save' => 'Hifadhi',
                'title' => 'Siku za chini zinazohitajika katika uchakataji wa oda kwa usafirishaji',
            ],
        ],

        'emails' => [
            'dear' => 'Mpendwa :admin_name',

            'orders' => [
                'billing-address' => 'Anwani ya Malipo',
                'carrier' => 'Msafirishaji',
                'contact' => 'Mawasiliano',
                'discount' => 'Punguzo',
                'excl-tax' => 'Bila Kodi: ',
                'grand-total' => 'Jumla Kuu',
                'name' => 'Jina',
                'payment' => 'Malipo',
                'price' => 'Bei',
                'qty' => 'Kiasi',
                'shipping' => 'Usafirishaji',
                'shipping-address' => 'Anwani ya Usafirishaji',
                'shipping-handling' => 'Usafirishaji na Utunzaji',
                'shipping-handling-excl-tax' => 'Usafirishaji na Utunzaji (Bila Kodi)',
                'shipping-handling-incl-tax' => 'Usafirishaji na Utunzaji (Pamoja na Kodi)',
                'sku' => 'SKU',
                'subtotal' => 'Jumla Ndogo',
                'subtotal-excl-tax' => 'Jumla Ndogo (Bila Kodi)',
                'subtotal-incl-tax' => 'Jumla Ndogo (Pamoja na Kodi)',
                'tax' => 'Kodi',
                'tracking-number' => 'Namba ya Ufuatiliaji : :tracking_number',

                'canceled' => [
                    'greeting' => 'Umeghairi oda :order_id iliyowekwa tarehe :created_at',
                    'subject' => 'Oda Mpya Imeghairiwa',
                    'summary' => 'Muhtasari wa Oda',
                    'title' => 'Oda Imeghairiwa!',
                ],

                'created' => [
                    'greeting' => 'Una Oda mpya :order_id iliyowekwa tarehe :created_at',
                    'subject' => 'Uthibitisho wa Oda Mpya',
                    'summary' => 'Muhtasari wa Oda',
                    'title' => 'Uthibitisho wa Oda!',
                ],

                'inventory-source' => [
                    'greeting' => 'Umesafirisha oda :order_id iliyowekwa tarehe :created_at',
                    'subject' => 'Uthibitisho wa Usafirishaji Mpya',
                    'summary' => 'Muhtasari wa Usafirishaji',
                    'title' => 'Oda Imesafirishwa!',
                ],

                'invoiced' => [
                    'greeting' => 'Faktura yako #:invoice_id ya oda :order_id iliundwa tarehe :created_at',
                    'subject' => 'Uthibitisho wa Faktura Mpya',
                    'summary' => 'Muhtasari wa Faktura',
                    'title' => 'Uthibitisho wa Faktura!',
                ],

                'refunded' => [
                    'greeting' => 'Umerejesha pesa kwa oda :order_id iliyowekwa tarehe :created_at',
                    'subject' => 'Uthibitisho wa Rejesho Jipya',
                    'summary' => 'Muhtasari wa Rejesho',
                    'title' => 'Pesa ya Oda Imerejeshwa!',
                ],

                'shipped' => [
                    'greeting' => 'Umesafirisha oda :order_id iliyowekwa tarehe :created_at',
                    'subject' => 'Uthibitisho wa Usafirishaji Mpya',
                    'summary' => 'Muhtasari wa Usafirishaji',
                    'title' => 'Oda Imesafirishwa!',
                ],
            ],
        ],

        'system' => [
            'display-time-format' => 'Muundo wa Kuonyesha Muda',
            'display-total-days' => 'Onyesha Jumla ya Siku',
            'enable' => 'Washa',
            'error-message' => 'Ujumbe wa Hitilafu',
            'minimum-time' => 'Muda wa Chini Unaohitajika katika Uchakataji wa Oda',
            'success-message' => ':name Imehifadhiwa kwa mafanikio.',
            'total-days-info' => 'Weka idadi ya siku, k.m: 7',

            'delivery-time-setting' => [
                'info' => 'Nafasi ya Muda wa Uwasilishaji inawaruhusu wateja kuchagua nafasi za muda wanazopendelea kwa uwasilishaji au huduma kulingana na upatikanaji au urahisi wao.',
                'title' => 'Mpangilio wa Muda wa Uwasilishaji',
            ],

            'delivery-time-slot' => [
                'info' => 'Nafasi ya Muda wa Uwasilishaji.',
                'title' => 'Nafasi ya Muda wa Uwasilishaji',
            ],

            'setting' => [
                'info' => 'Weka mipangilio ya usanidi na ujumbe wa hitilafu kwa moduli ya Nafasi ya Muda wa Uwasilishaji.',
                'title' => 'Mipangilio',
            ],
        ],

        'zipcode' => [
            'back-btn' => 'Rudi',
            'create-success' => 'Msimbo wa Barua umeundwa kwa mafanikio.',
            'delete-success' => 'Msimbo wa Barua umefutwa kwa mafanikio.',
            'update-success' => 'Msimbo wa Barua umesasishwa kwa mafanikio.',

            'create' => [
                'save-btn' => 'Hifadhi Msimbo wa Barua',
                'success' => 'Msimbo wa Barua wa Nafasi ya Muda wa Uwasilishaji umeundwa kwa mafanikio.',
                'title' => 'Unda Msimbo wa Barua wa Nafasi ya Muda wa Uwasilishaji',
                'zip-from' => 'Msimbo Kuanzia',
                'zip-to' => 'Msimbo Hadi',

                'status' => [
                    'title' => 'Hali',

                    'options' => [
                        'active' => 'Hai',
                        'inactive' => 'Haitumiki',
                    ],
                ],
            ],

            'edit' => [
                'save-btn' => 'Sasisha Msimbo wa Barua',
                'title' => 'Hariri Msimbo wa Barua',
                'update-success' => 'Msimbo wa Barua umesasishwa kwa mafanikio.',
                'zip-from' => 'Msimbo Kuanzia',
                'zip-to' => 'Msimbo Hadi',

                'status' => [
                    'title' => 'Hali',

                    'options' => [
                        'active' => 'Hai',
                        'inactive' => 'Haitumiki',
                    ],
                ],
            ],

            'index' => [
                'create-btn' => 'Unda Mpya',
                'title' => 'Misimbo ya Barua',

                'datagrid' => [
                    'delete' => 'Futa',
                    'edit' => 'Hariri',
                    'id' => 'Kitambulisho',
                    'zip-from' => 'Msimbo Kuanzia',
                    'zip-to' => 'Msimbo Hadi',

                    'status' => [
                        'title' => 'Hali',

                        'options' => [
                            'active' => 'Hai',
                            'inactive' => 'Haitumiki',
                        ],
                    ],
                ],
            ],
        ],
    ],

    'shop' => [
        'no-slots' => 'Uwasilishaji haupatikani kwa msimbo huu wa barua.',
        'tracking-number' => 'Namba ya Ufuatiliaji',

        'checkout' => [
            'admin' => 'Msimamizi',
            'choose-date' => 'Chagua tarehe',
            'choose-time' => 'Chagua muda',
            'date-day' => 'Siku/Tarehe',
            'full' => 'Imejaa',
            'message' => 'Hakuna Nafasi ya Muda inayopatikana.',
            'no-times' => 'Hakuna nafasi za uwasilishaji zilizobaki katika tarehe hii.',
            'select-slot' => 'Tafadhali chagua nafasi ya uwasilishaji ili kuendelea.',
            'selected' => 'Imechaguliwa:',
            'seller' => 'Muuzaji',
            'shipping-method-required' => 'Sehemu ya \\\\\"Njia ya Usafirishaji\\\\\" inahitajika.',
            'slots-left' => 'zimebaki',
            'time' => 'Muda',
            'time-slots' => 'Nafasi za Muda wa Uwasilishaji',
        ],

        'customers' => [
            'account' => [
                'orders' => [
                    'delivery-date-day' => 'Tarehe/Siku ya Uwasilishaji',
                    'delivery-time' => 'Muda wa Uwasilishaji',
                ],
            ],
        ],

        'delivery-time-slot' => [
            'delivery-time-configuration' => 'Usanidi wa Muda wa Uwasilishaji',
            'save-btn' => 'Hifadhi',
            'title' => 'Nafasi ya Muda wa Uwasilishaji',
        ],

        'emails' => [
            'dear' => 'Mpendwa :customer_name',

            'customer' => [
                'time-slots' => 'Nafasi za Muda',
            ],

            'orders' => [
                'billing-address' => 'Anwani ya Malipo',
                'carrier' => 'Msafirishaji',
                'contact' => 'Mawasiliano',
                'delivery-time-slot' => 'Nafasi ya Muda wa Uwasilishaji',
                'delivery-time-slot-details' => ':date - :start hadi :end (:day)',
                'discount' => 'Punguzo',
                'excl-tax' => 'Bila Kodi: ',
                'grand-total' => 'Jumla Kuu',
                'name' => 'Jina',
                'payment' => 'Malipo',
                'price' => 'Bei',
                'qty' => 'Kiasi',
                'shipping' => 'Usafirishaji',
                'shipping-address' => 'Anwani ya Usafirishaji',
                'shipping-handling' => 'Usafirishaji na Utunzaji',
                'shipping-handling-excl-tax' => 'Usafirishaji na Utunzaji (Bila Kodi)',
                'shipping-handling-incl-tax' => 'Usafirishaji na Utunzaji (Pamoja na Kodi)',
                'sku' => 'SKU',
                'subtotal' => 'Jumla Ndogo',
                'subtotal-excl-tax' => 'Jumla Ndogo (Bila Kodi)',
                'subtotal-incl-tax' => 'Jumla Ndogo (Pamoja na Kodi)',
                'tax' => 'Kodi',
                'tracking-number' => 'Namba ya Ufuatiliaji : :tracking_number',

                'canceled' => [
                    'greeting' => 'Oda yako :order_id iliyowekwa tarehe :created_at imeghairiwa',
                    'subject' => 'Oda Mpya Imeghairiwa',
                    'summary' => 'Muhtasari wa Oda',
                    'title' => 'Oda Imeghairiwa!',
                ],

                'commented' => [
                    'subject' => 'Maoni Mapya Yameongezwa',
                    'title' => 'Maoni mapya yameongezwa kwenye oda yako :order_id iliyowekwa tarehe :created_at',
                ],

                'created' => [
                    'greeting' => 'Asante kwa Oda yako :order_id iliyowekwa tarehe :created_at',
                    'subject' => 'Uthibitisho wa Oda Mpya',
                    'summary' => 'Muhtasari wa Oda',
                    'title' => 'Uthibitisho wa Oda!',
                ],

                'invoiced' => [
                    'greeting' => 'Faktura yako #:invoice_id ya Oda :order_id iliundwa tarehe :created_at',
                    'subject' => 'Uthibitisho wa Faktura Mpya',
                    'summary' => 'Muhtasari wa Faktura',
                    'title' => 'Uthibitisho wa Faktura!',
                ],

                'refunded' => [
                    'greeting' => 'Urejeshaji wa pesa umeanzishwa kwa oda :order_id iliyowekwa tarehe :created_at',
                    'subject' => 'Uthibitisho wa Rejesho Jipya',
                    'summary' => 'Muhtasari wa Rejesho',
                    'title' => 'Pesa ya Oda Imerejeshwa!',
                ],

                'shipped' => [
                    'greeting' => 'Oda yako :order_id iliyowekwa tarehe :created_at imesafirishwa',
                    'subject' => 'Uthibitisho wa Usafirishaji Mpya',
                    'summary' => 'Muhtasari wa Usafirishaji',
                    'title' => 'Oda Imesafirishwa!',
                ],
            ],
        ],

        'product' => [
            'delivery' => [
                'available-slots' => 'Nafasi za Uwasilishaji Zinazopatikana',
                'check-availability' => 'Angalia Upatikanaji',
                'checking' => 'Inaangalia...',
                'date-day' => 'Tarehe',
                'delivery-slot-check' => 'Angalia Upatikanaji wa Uwasilishaji',
                'enter-zipcode' => 'Weka Msimbo wako wa Barua',
                'loading-slots' => 'Inapakia nafasi za uwasilishaji zinazopatikana...',
                'no-slots' => 'Hakuna nafasi za uwasilishaji zinazopatikana kwa eneo hili.',
                'time-slots' => 'Nafasi za Muda Zinazopatikana',
                'title' => 'Nafasi za Muda wa Uwasilishaji',
                'zipcode-placeholder' => 'k.m. 123456',
            ],
        ],
    ],
];
