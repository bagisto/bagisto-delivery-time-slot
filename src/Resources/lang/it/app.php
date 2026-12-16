<?php

return [
    'admin' => [
        'acl' => [
            'create' => 'Crea',
            'delete' => 'Elimina',
            'edit' => 'Modifica',
            'index' => 'Crea',
            'manage' => 'Create & Edit',
            'settings' => 'Impostazioni',
            'view' => 'Vedi',
        ],

        'datagrid' => [
            'action' => 'Azioni',
            'allowed-orders' => 'Ordini consentiti',
            'billed-to' => 'Fatturato a',
            'customer-name' => 'Nome cliente',
            'delivery-date' => 'Data di consegna',
            'delivery-day' => 'Giorno di consegna',
            'delivery-orders' => 'Ordini di consegna',
            'delivery-time-from' => 'Orario di consegna da',
            'delivery-time-slots' => 'Fasce orarie di consegna',
            'delivery-time-to' => 'Orario di consegna a',
            'end-time' => 'Orario di fine',
            'guest' => 'Ospite',
            'order' => 'Ordine#',
            'order-id' => 'ID ordine',
            'per-page' => 'Per Pagina',
            'select-action' => 'Seleziona Azione',
            'seller-name' => 'Nome venditore',
            'shipped-to' => 'Spedito a',
            'start-time' => 'Orario di inizio',

            'status' => [
                'canceled' => 'Annullato',
                'closed' => 'Chiuso',
                'completed' => 'Completato',
                'fraud' => 'Frode',
                'pending' => 'In Attesa',
                'pending-payment' => 'Pagamento in Sospeso',
                'processing' => 'In Elaborazione',
                'title' => 'Stato',
            ],
        ],

        'delivery-time-slot' => [
            'action' => 'Azione',
            'activate' => 'Activate',
            'active' => 'Active',
            'add-slot' => 'Add Slot',
            'admin-delivery-time-slots' => 'Fasce orarie di consegna amministratore',
            'back-btn' => 'Indietro',
            'booked-locked' => 'Has bookings — deactivate instead of deleting',
            'booked-of' => ':booked of :quota booked',
            'cancel' => 'Cancel',
            'create-error' => 'Crea prima le fasce orarie di consegna prima di eliminarle.',
            'create-failed' => 'Fasce orarie di consegna non create. Compila tutti i campi.',
            'create-success' => 'Fasce orarie di consegna create con successo.',
            'date' => 'Date',
            'day' => 'Giorno',
            'day-saved' => 'Giorno di consegna salvato. Aggiungi le sue fasce orarie qui sotto.',
            'deactivate' => 'Deactivate',
            'delete-confirm' => 'Sei sicuro di voler eliminare questa fascia oraria?',
            'delete-failed' => 'Fasce orarie di consegna non eliminate.',
            'delete-success' => 'Fasce orarie di consegna eliminate con successo.',
            'delivery-date-day' => 'Data/Giorno di consegna',
            'delivery-date-error' => 'La data e il giorno non corrispondono',
            'delivery-orders' => 'Ordini di consegna',
            'delivery-slots' => 'Fasce di consegna',
            'delivery-time' => 'Orario di consegna',
            'delivery-time-slots' => 'Fasce orarie di consegna',
            'disable' => 'Disattiva',
            'edit' => 'Edit',
            'enable' => 'Attiva',
            'end-time' => 'Orario di fine',
            'end-time-exception' => '*L\'orario di fine deve essere successivo all\'orario di inizio',
            'from' => 'From',
            'full' => 'Full',
            'general' => 'Generale',
            'inactive' => 'Inactive',
            'minimum-time-updated' => 'Minimum required time updated for all slots.',
            'no-capacity' => 'No capacity — not bookable',
            'no-slots' => 'No delivery time slots have been created yet.',
            'past' => 'Past',
            'past-locked' => 'Past dates are locked and cannot be edited.',
            'quota' => 'Quota',
            'quota-hint' => 'Leave blank for 0. A slot with a quota of 0 accepts no bookings.',
            'quota-placeholder' => 'Quota',
            'quotas' => 'Quote',
            'save-btn' => 'Salva fasce orarie',
            'save-row' => 'Save',
            'saving' => 'Saving…',
            'select-date' => 'Seleziona data',
            'selected-count' => ':count selected',
            'settings' => 'Impostazioni',
            'slot-count' => ':count slot(s)',
            'start-time' => 'Orario di inizio',
            'start-time-exception' => '*L\'orario di inizio deve essere inferiore all\'orario di fine',
            'status' => 'Stato',
            'status-updated' => 'Status updated for :count slot(s).',
            'time-slots' => 'Fasce orarie',
            'title' => 'Fascia oraria di consegna',
            'to' => 'To',
            'today' => 'Today',
            'unsaved' => 'Unsaved',
            'update-success' => 'Delivery time slot updated successfully.',

            'btn' => [
                'add-time-slot' => 'Aggiungi fascia oraria',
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
                'booked' => 'Prenotazioni',
                'slots' => 'Fasce',
            ],

            'days' => [
                'friday' => 'Venerdì',
                'monday' => 'Lunedì',
                'saturday' => 'Sabato',
                'sunday' => 'Domenica',
                'thursday' => 'Giovedì',
                'tuesday' => 'Martedì',
                'wednesday' => 'Mercoledì',
            ],

            'errors' => [
                'already-created' => 'Fascia oraria di consegna già creata.',
                'booked-delete' => 'A slot that already has bookings cannot be deleted. Set it to Inactive instead so it stops being offered at checkout.',
                'date-booked' => 'This day has bookings, so its date cannot be changed. Customers have already chosen it at checkout.',
                'date-taken' => 'Slots already exist on :date. Open that day to add slots to it.',
                'delivery-date-array' => 'Le date di consegna devono essere fornite in un elenco valido.',
                'delivery-date-each' => 'È richiesta ogni voce di data di consegna.',
                'delivery-date-required' => 'È necessario selezionare almeno una data di consegna.',
                'delivery-day-array' => 'I giorni di consegna devono essere forniti in un elenco valido.',
                'delivery-day-each' => 'È richiesta ogni voce di giorno di consegna.',
                'delivery-day-required' => 'È necessario selezionare almeno un giorno di consegna.',
                'end-time-array' => 'Gli orari di fine devono essere forniti in un elenco valido.',
                'end-time-each' => 'Fornisci un orario di fine per ogni fascia di consegna.',
                'end-time-required' => 'L\'orario di fine è obbligatorio per ogni fascia di consegna.',
                'minimum-time-required' => 'Specifica il tempo minimo di preparazione prima della consegna.',
                'not-found' => 'That delivery time slot no longer exists.',
                'overlap' => 'This overlaps an existing slot (:start–:end) on the same date.',
                'overlap-short' => 'Overlaps an existing slot.',
                'past-date' => 'The delivery date cannot be in the past.',
                'past-delete' => 'A slot whose delivery date has already passed cannot be deleted.',
                'past-edit' => 'A slot whose delivery date has already passed cannot be edited.',
                'quota-array' => 'Le quote di consegna devono essere fornite in un elenco valido.',
                'quota-below-booked' => 'Quota cannot be lower than the :booked booking(s) already taken on this slot.',
                'quota-each' => 'Ogni fascia di consegna deve avere un valore di quota.',
                'quota-min' => 'La quota deve essere almeno 1 per ogni fascia di consegna.',
                'quota-numeric' => 'I valori delle quote devono essere solo numerici.',
                'quota-required' => 'La quota di consegna è obbligatoria per ogni fascia oraria.',
                'start-time-array' => 'Gli orari di inizio devono essere forniti in un elenco valido.',
                'start-time-each' => 'Fornisci un orario di inizio per ogni fascia di consegna.',
                'start-time-error' => 'L\'orario di inizio deve essere diverso per lo stesso giorno di consegna.',
                'start-time-required' => 'L\'orario di inizio è obbligatorio per ogni fascia di consegna.',
                'status-array' => 'Gli stati devono essere forniti in un elenco valido.',
                'status-each' => 'Ogni fascia di consegna deve avere uno stato (attivo/inattivo).',
                'status-required' => 'Lo stato è obbligatorio per ogni fascia di consegna.',
            ],

            'generator' => [
                'create' => 'Create Slots',
                'date' => 'Delivery Date',
            ],

            'minimum-required-time' => [
                'hint' => 'Applies to every slot. Orders placed fewer than this many days before a delivery date cannot use that slot.',
                'info' => 'Inserisci il numero di giorni, es.: 5. \\\\\"Zero\\\\\" considererà il giorno corrente',
                'minimum-time-exception' => 'Il tempo minimo richiesto deve essere compreso tra 1 e 7',
                'save' => 'Save',
                'title' => 'Giorni minimi richiesti per l\'elaborazione dell\'ordine per la spedizione',
            ],
        ],

        'emails' => [
            'dear' => 'Caro :admin_name',

            'orders' => [
                'billing-address' => 'Indirizzo di fatturazione',
                'carrier' => 'Corriere',
                'contact' => 'Contatto',
                'discount' => 'Sconto',
                'excl-tax' => 'Escl. IVA: ',
                'grand-total' => 'Totale complessivo',
                'name' => 'Nome',
                'payment' => 'Pagamento',
                'price' => 'Prezzo',
                'qty' => 'Quantità',
                'shipping' => 'Spedizione',
                'shipping-address' => 'Indirizzo di spedizione',
                'shipping-handling' => 'Spese di spedizione',
                'shipping-handling-excl-tax' => 'Spese di spedizione (Escl. IVA)',
                'shipping-handling-incl-tax' => 'Spese di spedizione (Incl. IVA)',
                'sku' => 'SKU',
                'subtotal' => 'Subtotale',
                'subtotal-excl-tax' => 'Subtotale (Escl. IVA)',
                'subtotal-incl-tax' => 'Subtotale (Incl. IVA)',
                'tax' => 'IVA',
                'tracking-number' => 'Numero di tracciamento: :tracking_number',

                'canceled' => [
                    'greeting' => 'Hai annullato l\'ordine :order_id effettuato il :created_at',
                    'subject' => 'Annullamento nuovo ordine',
                    'summary' => 'Riepilogo ordine',
                    'title' => 'Ordine annullato!',
                ],

                'created' => [
                    'greeting' => 'Hai un nuovo ordine :order_id effettuato il :created_at',
                    'subject' => 'Conferma nuovo ordine',
                    'summary' => 'Riepilogo ordine',
                    'title' => 'Conferma ordine!',
                ],

                'inventory-source' => [
                    'greeting' => 'Hai spedito l\'ordine :order_id effettuato il :created_at',
                    'subject' => 'Conferma nuova spedizione',
                    'summary' => 'Riepilogo spedizione',
                    'title' => 'Ordine spedito!',
                ],

                'invoiced' => [
                    'greeting' => 'La tua fattura #:invoice_id per l\'ordine :order_id creato il :created_at',
                    'subject' => 'Conferma nuova fattura',
                    'summary' => 'Riepilogo fattura',
                    'title' => 'Conferma fattura!',
                ],

                'refunded' => [
                    'greeting' => 'Hai rimborsato l\'ordine :order_id effettuato il :created_at',
                    'subject' => 'Conferma nuovo rimborso',
                    'summary' => 'Riepilogo rimborso',
                    'title' => 'Ordine rimborsato!',
                ],

                'shipped' => [
                    'greeting' => 'Hai spedito l\'ordine :order_id effettuato il :created_at',
                    'subject' => 'Conferma nuova spedizione',
                    'summary' => 'Riepilogo spedizione',
                    'title' => 'Ordine spedito!',
                ],
            ],
        ],

        'system' => [
            'display-time-format' => 'Formato orario visualizzato',
            'display-total-days' => 'Visualizza totale giorni',
            'enable' => 'Attiva',
            'error-message' => 'Messaggio di errore',
            'minimum-time' => 'Tempo minimo richiesto per l\'elaborazione dell\'ordine',
            'success-message' => ':name Salvato con successo.',
            'total-days-info' => 'Inserisci il numero di giorni, es.: 7',

            'delivery-time-setting' => [
                'info' => 'La fascia oraria di consegna consente ai clienti di selezionare le fasce orarie preferite per la consegna o i servizi in base alla loro disponibilità o convenienza.',
                'title' => 'Impostazioni orario di consegna',
            ],

            'delivery-time-slot' => [
                'info' => 'Fascia oraria di consegna.',
                'title' => 'Fascia oraria di consegna',
            ],

            'setting' => [
                'info' => 'Imposta configurazione e messaggi di errore per il modulo Fascia oraria di consegna.',
                'title' => 'Impostazioni',
            ],
        ],

        'zipcode' => [
            'back-btn' => 'Indietro',
            'create-success' => 'Codice postale creato con successo.',
            'delete-success' => 'Codice postale eliminato con successo.',
            'update-success' => 'Codice postale aggiornato con successo.',

            'create' => [
                'save-btn' => 'Salva codice postale',
                'success' => 'Codice postale per fascia oraria di consegna creato con successo.',
                'title' => 'Crea codice postale per fascia oraria di consegna',
                'zip-from' => 'Da codice postale',
                'zip-to' => 'A codice postale',

                'status' => [
                    'title' => 'Stato',

                    'options' => [
                        'active' => 'Attivo',
                        'inactive' => 'Inattivo',
                    ],
                ],
            ],

            'edit' => [
                'save-btn' => 'Aggiorna codice postale',
                'title' => 'Modifica codice postale',
                'update-success' => 'Codice postale aggiornato con successo.',
                'zip-from' => 'Da codice postale',
                'zip-to' => 'A codice postale',

                'status' => [
                    'title' => 'Stato',

                    'options' => [
                        'active' => 'Attivo',
                        'inactive' => 'Inattivo',
                    ],
                ],
            ],

            'index' => [
                'create-btn' => 'Crea nuovo',
                'title' => 'Codici postali',

                'datagrid' => [
                    'delete' => 'Elimina',
                    'edit' => 'Modifica',
                    'id' => 'ID',
                    'zip-from' => 'Da codice postale',
                    'zip-to' => 'A codice postale',

                    'status' => [
                        'title' => 'Stato',

                        'options' => [
                            'active' => 'Attivo',
                            'inactive' => 'Inattivo',
                        ],
                    ],
                ],
            ],
        ],
    ],

    'shop' => [
        'no-slots' => 'Delivery is not available for this zip code.',
        'tracking-number' => 'Numero di tracciamento',

        'checkout' => [
            'admin' => 'Amministratore',
            'choose-date' => 'Choose a date',
            'choose-time' => 'Choose a time',
            'date-day' => 'Giorno/Data',
            'full' => 'Full',
            'message' => 'Nessuna fascia oraria disponibile.',
            'no-times' => 'No delivery windows left on this date.',
            'select-slot' => 'Please select a delivery slot to continue.',
            'selected' => 'Selected:',
            'seller' => 'Venditore',
            'shipping-method-required' => 'Il campo \\\\\"Metodo di spedizione\\\\\" è obbligatorio.',
            'slots-left' => 'left',
            'time' => 'Orario',
            'time-slots' => 'Fasce orarie di consegna',
        ],

        'customers' => [
            'account' => [
                'orders' => [
                    'delivery-date-day' => 'Data/Giorno di consegna',
                    'delivery-time' => 'Orario di consegna',
                ],
            ],
        ],

        'delivery-time-slot' => [
            'delivery-time-configuration' => 'Configurazione orario di consegna',
            'save-btn' => 'Salva',
            'title' => 'Fascia oraria di consegna',
        ],

        'emails' => [
            'dear' => 'Caro :customer_name',

            'customer' => [
                'time-slots' => 'Fasce orarie',
            ],

            'orders' => [
                'billing-address' => 'Indirizzo di fatturazione',
                'carrier' => 'Corriere',
                'contact' => 'Contatto',
                'delivery-time-slot' => 'Fascia oraria di consegna',
                'delivery-time-slot-details' => ':date - dalle :start alle :end (:day)',
                'discount' => 'Sconto',
                'excl-tax' => 'Escl. IVA: ',
                'grand-total' => 'Totale complessivo',
                'name' => 'Nome',
                'payment' => 'Pagamento',
                'price' => 'Prezzo',
                'qty' => 'Quantità',
                'shipping' => 'Spedizione',
                'shipping-address' => 'Indirizzo di spedizione',
                'shipping-handling' => 'Spese di spedizione',
                'shipping-handling-excl-tax' => 'Spese di spedizione (Escl. IVA)',
                'shipping-handling-incl-tax' => 'Spese di spedizione (Incl. IVA)',
                'sku' => 'SKU',
                'subtotal' => 'Subtotale',
                'subtotal-excl-tax' => 'Subtotale (Escl. IVA)',
                'subtotal-incl-tax' => 'Subtotale (Incl. IVA)',
                'tax' => 'IVA',
                'tracking-number' => 'Numero di tracciamento: :tracking_number',

                'canceled' => [
                    'greeting' => 'Il tuo ordine :order_id effettuato il :created_at è stato annullato',
                    'subject' => 'Annullamento nuovo ordine',
                    'summary' => 'Riepilogo ordine',
                    'title' => 'Ordine annullato!',
                ],

                'commented' => [
                    'subject' => 'Nuovo commento aggiunto',
                    'title' => 'Nuovo commento aggiunto al tuo ordine :order_id effettuato il :created_at',
                ],

                'created' => [
                    'greeting' => 'Grazie per il tuo ordine :order_id effettuato il :created_at',
                    'subject' => 'Conferma nuovo ordine',
                    'summary' => 'Riepilogo ordine',
                    'title' => 'Conferma ordine!',
                ],

                'invoiced' => [
                    'greeting' => 'La tua fattura #:invoice_id per l\'ordine :order_id creato il :created_at',
                    'subject' => 'Conferma nuova fattura',
                    'summary' => 'Riepilogo fattura',
                    'title' => 'Conferma fattura!',
                ],

                'refunded' => [
                    'greeting' => 'È stato avviato un rimborso per l\'ordine :order_id effettuato il :created_at',
                    'subject' => 'Conferma nuovo rimborso',
                    'summary' => 'Riepilogo rimborso',
                    'title' => 'Ordine rimborsato!',
                ],

                'shipped' => [
                    'greeting' => 'Il tuo ordine :order_id effettuato il :created_at è stato spedito',
                    'subject' => 'Conferma nuova spedizione',
                    'summary' => 'Riepilogo spedizione',
                    'title' => 'Ordine spedito!',
                ],
            ],
        ],

        'product' => [
            'delivery' => [
                'available-slots' => 'Fasce orarie di consegna disponibili',
                'check-availability' => 'Verifica disponibilità',
                'checking' => 'Verifica in corso...',
                'date-day' => 'Data',
                'delivery-slot-check' => 'Verifica disponibilità di consegna',
                'enter-zipcode' => 'Inserisci il tuo codice postale',
                'loading-slots' => 'Caricamento delle fasce orarie disponibili...',
                'no-slots' => 'Nessuna fascia oraria disponibile per questa zona.',
                'time-slots' => 'Fasce orarie disponibili',
                'title' => 'Fasce orarie di consegna',
                'zipcode-placeholder' => 'es. 123456',
            ],
        ],
    ],
];
