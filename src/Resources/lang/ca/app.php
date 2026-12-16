<?php

return [
    'admin' => [
        'acl' => [
            'create' => 'Crear',
            'delete' => 'Eliminar',
            'edit' => 'Editar',
            'index' => 'Crear',
            'manage' => 'Create & Edit',
            'settings' => 'Configuració',
            'view' => 'Veure',
        ],

        'datagrid' => [
            'action' => 'Accions',
            'allowed-orders' => 'Comandes permeses',
            'billed-to' => 'Facturat a',
            'customer-name' => 'Nom del client',
            'delivery-date' => 'Data de lliurament',
            'delivery-day' => 'Dia de lliurament',
            'delivery-orders' => 'Comandes de lliurament',
            'delivery-time-from' => 'Hora d\'inici',
            'delivery-time-slots' => 'Franges horàries de lliurament',
            'delivery-time-to' => 'Hora de finalització',
            'end-time' => 'Hora de finalització',
            'guest' => 'Convidat',
            'order' => 'Comanda#',
            'order-id' => 'ID de comanda',
            'per-page' => 'Per pàgina',
            'select-action' => 'Seleccionar acció',
            'seller-name' => 'Nom del venedor',
            'shipped-to' => 'Enviat a',
            'start-time' => 'Hora d\'inici',

            'status' => [
                'canceled' => 'Cancel·lat',
                'closed' => 'Tancat',
                'completed' => 'Completat',
                'fraud' => 'Frau',
                'pending' => 'Pendent',
                'pending-payment' => 'Pagament pendent',
                'processing' => 'Processant',
                'title' => 'Estat',
            ],
        ],

        'delivery-time-slot' => [
            'action' => 'Acció',
            'activate' => 'Activate',
            'active' => 'Active',
            'add-slot' => 'Add Slot',
            'admin-delivery-time-slots' => 'Franges horàries d\'administrador',
            'back-btn' => 'Enrere',
            'booked-locked' => 'Has bookings — deactivate instead of deleting',
            'booked-of' => ':booked of :quota booked',
            'cancel' => 'Cancel',
            'create-error' => 'Crea franges horàries abans d\'eliminar.',
            'create-failed' => 'No s\'han creat les franges horàries. Omple tots els camps.',
            'create-success' => 'Franges horàries creades correctament.',
            'date' => 'Date',
            'day' => 'Dia',
            'day-saved' => 'Dia de lliurament desat. Afegiu-ne les franges horàries a continuació.',
            'deactivate' => 'Deactivate',
            'delete-confirm' => 'Segur que vols eliminar aquesta franja?',
            'delete-failed' => 'No s\'han eliminat les franges horàries.',
            'delete-success' => 'Franges horàries eliminades correctament.',
            'delivery-date-day' => 'Data/Dia de lliurament',
            'delivery-date-error' => 'La data i el dia no coincideixen',
            'delivery-orders' => 'Comandes de lliurament',
            'delivery-slots' => 'Franges horàries',
            'delivery-time' => 'Hora de lliurament',
            'delivery-time-slots' => 'Franges horàries de lliurament',
            'disable' => 'Desactiva',
            'edit' => 'Edit',
            'enable' => 'Activa',
            'end-time' => 'Hora de finalització',
            'end-time-exception' => '*L\'hora de finalització ha de ser superior a l\'hora d\'inici',
            'from' => 'From',
            'full' => 'Full',
            'general' => 'General',
            'inactive' => 'Inactive',
            'minimum-time-updated' => 'Minimum required time updated for all slots.',
            'no-capacity' => 'No capacity — not bookable',
            'no-slots' => 'No delivery time slots have been created yet.',
            'past' => 'Past',
            'past-locked' => 'Past dates are locked and cannot be edited.',
            'quota' => 'Quota',
            'quota-hint' => 'Leave blank for 0. A slot with a quota of 0 accepts no bookings.',
            'quota-placeholder' => 'Quota',
            'quotas' => 'Quotes',
            'save-btn' => 'Desa franges horàries',
            'save-row' => 'Save',
            'saving' => 'Saving…',
            'select-date' => 'Selecciona data',
            'selected-count' => ':count selected',
            'settings' => 'Configuració',
            'slot-count' => ':count slot(s)',
            'start-time' => 'Hora d\'inici',
            'start-time-exception' => '*L\'hora d\'inici ha de ser inferior a l\'hora de finalització',
            'status' => 'Estat',
            'status-updated' => 'Status updated for :count slot(s).',
            'time-slots' => 'Franges horàries',
            'title' => 'Franja horària de lliurament',
            'to' => 'To',
            'today' => 'Today',
            'unsaved' => 'Unsaved',
            'update-success' => 'Delivery time slot updated successfully.',

            'btn' => [
                'add-time-slot' => 'Afegeix franja horària',
                'delete' => 'Elimina',
            ],

            'copy' => [
                'action' => 'Copy to…',
                'copying' => 'Copying…',
                'done' => ':copied slot(s) copied, :skipped skipped as overlapping.',
                'from' => 'Copying from',
                'same-date' => 'Pick a different date to copy to.',
                'submit' => 'Copy Slots',
                'summary' => ':count slot(s) will be copied.',
                'title' => 'Copy Slots',
                'to' => 'Copy to date',
            ],

            'datagrid' => [
                'booked' => 'Reserves',
                'slots' => 'Franges',
            ],

            'days' => [
                'friday' => 'Divendres',
                'monday' => 'Dilluns',
                'saturday' => 'Dissabte',
                'sunday' => 'Diumenge',
                'thursday' => 'Dijous',
                'tuesday' => 'Dimarts',
                'wednesday' => 'Dimecres',
            ],

            'errors' => [
                'already-created' => 'La franja horària ja s\'ha creat.',
                'booked-delete' => 'A slot that already has bookings cannot be deleted. Set it to Inactive instead so it stops being offered at checkout.',
                'date-booked' => 'This day has bookings, so its date cannot be changed. Customers have already chosen it at checkout.',
                'date-taken' => 'Slots already exist on :date. Open that day to add slots to it.',
                'delivery-date-array' => 'Les dates de lliurament han de ser una llista vàlida.',
                'delivery-date-each' => 'Cada entrada de data de lliurament és obligatòria.',
                'delivery-date-required' => 'Selecciona almenys una data de lliurament.',
                'delivery-day-array' => 'Els dies de lliurament han de ser una llista vàlida.',
                'delivery-day-each' => 'Cada entrada de dia de lliurament és obligatòria.',
                'delivery-day-required' => 'Selecciona almenys un dia de lliurament.',
                'end-time-array' => 'Les hores de finalització han de ser una llista vàlida.',
                'end-time-each' => 'Indica l\'hora de finalització per cada franja horària.',
                'end-time-required' => 'L\'hora de finalització és obligatòria per cada franja horària.',
                'minimum-time-required' => 'Indica el temps mínim de preparació abans del lliurament.',
                'not-found' => 'That delivery time slot no longer exists.',
                'overlap' => 'This overlaps an existing slot (:start–:end) on the same date.',
                'overlap-short' => 'Overlaps an existing slot.',
                'past-date' => 'The delivery date cannot be in the past.',
                'past-delete' => 'A slot whose delivery date has already passed cannot be deleted.',
                'past-edit' => 'A slot whose delivery date has already passed cannot be edited.',
                'quota-array' => 'Les quotes han de ser una llista vàlida.',
                'quota-below-booked' => 'Quota cannot be lower than the :booked booking(s) already taken on this slot.',
                'quota-each' => 'Cada franja horària ha de tenir un valor de quota.',
                'quota-min' => 'La quota ha de ser almenys 1 per cada franja horària.',
                'quota-numeric' => 'Els valors de quota han de ser numèrics.',
                'quota-required' => 'La quota és obligatòria per cada franja horària.',
                'start-time-array' => 'Les hores d\'inici han de ser una llista vàlida.',
                'start-time-each' => 'Indica l\'hora d\'inici per cada franja horària.',
                'start-time-error' => 'L\'hora d\'inici ha de ser diferent pel mateix dia de lliurament.',
                'start-time-required' => 'L\'hora d\'inici és obligatòria per cada franja horària.',
                'status-array' => 'Els estats han de ser una llista vàlida.',
                'status-each' => 'Cada franja horària ha de tenir un estat (actiu/inactiu).',
                'status-required' => 'L\'estat és obligatori per cada franja horària.',
            ],

            'generator' => [
                'create' => 'Create Slots',
                'date' => 'Delivery Date',
            ],

            'minimum-required-time' => [
                'hint' => 'Applies to every slot. Orders placed fewer than this many days before a delivery date cannot use that slot.',
                'info' => 'Introdueix el nombre de dies, ex: 5. \\\\\"Zero\\\\\" és el dia actual',
                'minimum-time-exception' => 'El temps mínim ha de ser entre 1 i 7',
                'save' => 'Save',
                'title' => 'Dies mínims requerits per processar l\'enviament',
            ],
        ],

        'emails' => [
            'dear' => 'Benvolgut/da :admin_name',

            'orders' => [
                'billing-address' => 'Adreça de facturació',
                'carrier' => 'Transportista',
                'contact' => 'Contacte',
                'discount' => 'Descompte',
                'excl-tax' => 'Sense impostos: ',
                'grand-total' => 'Total',
                'name' => 'Nom',
                'payment' => 'Pagament',
                'price' => 'Preu',
                'qty' => 'Quantitat',
                'shipping' => 'Enviament',
                'shipping-address' => 'Adreça d\'enviament',
                'shipping-handling' => 'Enviament',
                'shipping-handling-excl-tax' => 'Enviament (sense impostos)',
                'shipping-handling-incl-tax' => 'Enviament (amb impostos)',
                'sku' => 'SKU',
                'subtotal' => 'Subtotal',
                'subtotal-excl-tax' => 'Subtotal (sense impostos)',
                'subtotal-incl-tax' => 'Subtotal (amb impostos)',
                'tax' => 'Impostos',
                'tracking-number' => 'Número de seguiment : :tracking_number',

                'canceled' => [
                    'greeting' => 'Has cancel·lat la comanda :order_id el :created_at',
                    'subject' => 'Comanda cancel·lada',
                    'summary' => 'Resum de la comanda',
                    'title' => 'Comanda cancel·lada!',
                ],

                'created' => [
                    'greeting' => 'Tens una nova comanda :order_id el :created_at',
                    'subject' => 'Confirmació de nova comanda',
                    'summary' => 'Resum de la comanda',
                    'title' => 'Comanda confirmada!',
                ],

                'inventory-source' => [
                    'greeting' => 'Has enviat la comanda :order_id el :created_at',
                    'subject' => 'Confirmació d\'enviament',
                    'summary' => 'Resum de l\'enviament',
                    'title' => 'Comanda enviada!',
                ],

                'invoiced' => [
                    'greeting' => 'La teva factura #:invoice_id per la comanda :order_id s\'ha creat el :created_at',
                    'subject' => 'Confirmació de nova factura',
                    'summary' => 'Resum de la factura',
                    'title' => 'Factura confirmada!',
                ],

                'refunded' => [
                    'greeting' => 'Has reemborsat la comanda :order_id el :created_at',
                    'subject' => 'Confirmació de reemborsament',
                    'summary' => 'Resum del reemborsament',
                    'title' => 'Comanda reemborsada!',
                ],

                'shipped' => [
                    'greeting' => 'Has enviat la comanda :order_id el :created_at',
                    'subject' => 'Confirmació d\'enviament',
                    'summary' => 'Resum de l\'enviament',
                    'title' => 'Comanda enviada!',
                ],
            ],
        ],

        'system' => [
            'display-time-format' => 'Mostra format d\'hora',
            'display-total-days' => 'Mostra dies totals',
            'enable' => 'Activa',
            'error-message' => 'Missatge d\'error',
            'minimum-time' => 'Temps mínim requerit en el procés de comanda',
            'success-message' => ':name desat correctament.',
            'total-days-info' => 'Introdueix el nombre de dies, ex: 7',

            'delivery-time-setting' => [
                'info' => 'La franja horària permet als clients escollir la seva preferència d\'hora per a lliuraments o serveis.',
                'title' => 'Configuració de franja horària',
            ],

            'delivery-time-slot' => [
                'info' => 'Franja horària de lliurament.',
                'title' => 'Franja horària de lliurament',
            ],

            'setting' => [
                'info' => 'Configura els ajustos i missatges d\'error pel mòdul de franja horària.',
                'title' => 'Configuració',
            ],
        ],

        'zipcode' => [
            'back-btn' => 'Tornar',
            'create-success' => 'Codi postal creat correctament.',
            'delete-success' => 'Codi postal eliminat correctament.',
            'update-success' => 'Codi postal actualitzat correctament.',

            'create' => [
                'save-btn' => 'Desa codi postal',
                'success' => 'Codi postal creat correctament.',
                'title' => 'Crear codi postal per franja horària',
                'zip-from' => 'Codi postal des de',
                'zip-to' => 'Codi postal fins a',

                'status' => [
                    'title' => 'Estat',

                    'options' => [
                        'active' => 'Actiu',
                        'inactive' => 'Inactiu',
                    ],
                ],
            ],

            'edit' => [
                'save-btn' => 'Actualitza codi postal',
                'title' => 'Edita codi postal',
                'update-success' => 'Codi postal actualitzat correctament.',
                'zip-from' => 'Codi postal des de',
                'zip-to' => 'Codi postal fins a',

                'status' => [
                    'title' => 'Estat',

                    'options' => [
                        'active' => 'Actiu',
                        'inactive' => 'Inactiu',
                    ],
                ],
            ],

            'index' => [
                'create-btn' => 'Crear nou',
                'title' => 'Codis postals',

                'datagrid' => [
                    'delete' => 'Elimina',
                    'edit' => 'Editar',
                    'id' => 'ID',
                    'zip-from' => 'Codi postal des de',
                    'zip-to' => 'Codi postal fins a',

                    'status' => [
                        'title' => 'Estat',

                        'options' => [
                            'active' => 'Actiu',
                            'inactive' => 'Inactiu',
                        ],
                    ],
                ],
            ],
        ],
    ],

    'shop' => [
        'no-slots' => 'Delivery is not available for this zip code.',
        'tracking-number' => 'Número de seguiment',

        'checkout' => [
            'admin' => 'Administrador',
            'choose-date' => 'Choose a date',
            'choose-time' => 'Choose a time',
            'date-day' => 'Dia/Data',
            'full' => 'Full',
            'message' => 'No hi ha franja horària disponible.',
            'no-times' => 'No delivery windows left on this date.',
            'select-slot' => 'Please select a delivery slot to continue.',
            'selected' => 'Selected:',
            'seller' => 'Venedor',
            'shipping-method-required' => 'El camp \\\\\"Mètode d\'enviament\\\\\" és obligatori.',
            'slots-left' => 'left',
            'time' => 'Hora',
            'time-slots' => 'Franges horàries de lliurament',
        ],

        'customers' => [
            'account' => [
                'orders' => [
                    'delivery-date-day' => 'Data/dia de lliurament',
                    'delivery-time' => 'Hora de lliurament',
                ],
            ],
        ],

        'delivery-time-slot' => [
            'delivery-time-configuration' => 'Configuració de franja horària',
            'save-btn' => 'Desa',
            'title' => 'Franja horària de lliurament',
        ],

        'emails' => [
            'dear' => 'Benvolgut/da :customer_name',

            'customer' => [
                'time-slots' => 'Franges horàries',
            ],

            'orders' => [
                'billing-address' => 'Adreça de facturació',
                'carrier' => 'Transportista',
                'contact' => 'Contacte',
                'delivery-time-slot' => 'Franja horària de lliurament',
                'delivery-time-slot-details' => ':date - de :start a :end (:day)',
                'discount' => 'Descompte',
                'excl-tax' => 'Sense impostos: ',
                'grand-total' => 'Total',
                'name' => 'Nom',
                'payment' => 'Pagament',
                'price' => 'Preu',
                'qty' => 'Quantitat',
                'shipping' => 'Enviament',
                'shipping-address' => 'Adreça d\'enviament',
                'shipping-handling' => 'Enviament',
                'shipping-handling-excl-tax' => 'Enviament (sense impostos)',
                'shipping-handling-incl-tax' => 'Enviament (amb impostos)',
                'sku' => 'SKU',
                'subtotal' => 'Subtotal',
                'subtotal-excl-tax' => 'Subtotal (sense impostos)',
                'subtotal-incl-tax' => 'Subtotal (amb impostos)',
                'tax' => 'Impostos',
                'tracking-number' => 'Número de seguiment : :tracking_number',

                'canceled' => [
                    'greeting' => 'La teva comanda :order_id s\'ha cancel·lat el :created_at',
                    'subject' => 'Comanda cancel·lada',
                    'summary' => 'Resum de la comanda',
                    'title' => 'Comanda cancel·lada!',
                ],

                'commented' => [
                    'subject' => 'S\'ha afegit un nou comentari',
                    'title' => 'S\'ha afegit un nou comentari a la teva comanda :order_id el :created_at',
                ],

                'created' => [
                    'greeting' => 'Gràcies per la teva comanda :order_id el :created_at',
                    'subject' => 'Confirmació de nova comanda',
                    'summary' => 'Resum de la comanda',
                    'title' => 'Comanda confirmada!',
                ],

                'invoiced' => [
                    'greeting' => 'La teva factura #:invoice_id per la comanda :order_id s\'ha creat el :created_at',
                    'subject' => 'Confirmació de nova factura',
                    'summary' => 'Resum de la factura',
                    'title' => 'Factura confirmada!',
                ],

                'refunded' => [
                    'greeting' => 'S\'ha iniciat un reemborsament per la comanda :order_id el :created_at',
                    'subject' => 'Confirmació de reemborsament',
                    'summary' => 'Resum del reemborsament',
                    'title' => 'Comanda reemborsada!',
                ],

                'shipped' => [
                    'greeting' => 'La teva comanda :order_id s\'ha enviat el :created_at',
                    'subject' => 'Confirmació d\'enviament',
                    'summary' => 'Resum de l\'enviament',
                    'title' => 'Comanda enviada!',
                ],
            ],
        ],

        'product' => [
            'delivery' => [
                'available-slots' => 'Franges horàries disponibles',
                'check-availability' => 'Comprova disponibilitat',
                'checking' => 'Comprovant...',
                'date-day' => 'Data',
                'delivery-slot-check' => 'Comprova la disponibilitat de lliurament',
                'enter-zipcode' => 'Introdueix el codi postal',
                'loading-slots' => 'Carregant franges horàries disponibles...',
                'no-slots' => 'No hi ha franges horàries disponibles per aquesta zona.',
                'time-slots' => 'Franges horàries disponibles',
                'title' => 'Franges horàries de lliurament',
                'zipcode-placeholder' => 'Ex: 123456',
            ],
        ],
    ],
];
