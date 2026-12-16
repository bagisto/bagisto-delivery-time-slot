<?php

return [
    'admin' => [
        'acl' => [
            'create' => 'Aanmaken',
            'delete' => 'Verwijderen',
            'edit' => 'Bewerken',
            'index' => 'Aanmaken',
            'manage' => 'Create & Edit',
            'settings' => 'Instellingen',
            'view' => 'Bekijken',
        ],

        'datagrid' => [
            'action' => 'Acties',
            'allowed-orders' => 'Toegestane bestellingen',
            'billed-to' => 'Gefactureerd aan',
            'customer-name' => 'Klantnaam',
            'delivery-date' => 'Leveringsdatum',
            'delivery-day' => 'Leveringsdag',
            'delivery-orders' => 'Leveringsorders',
            'delivery-time-from' => 'Leveringstijd vanaf',
            'delivery-time-slots' => 'Leveringstijdsloten',
            'delivery-time-to' => 'Leveringstijd tot',
            'end-time' => 'Eindtijd',
            'guest' => 'Gast',
            'order' => 'Bestelling#',
            'order-id' => 'Bestel-ID',
            'per-page' => 'Per Pagina',
            'select-action' => 'Selecteer Actie',
            'seller-name' => 'Verkoper naam',
            'shipped-to' => 'Verzonden naar',
            'start-time' => 'Starttijd',

            'status' => [
                'canceled' => 'Geannuleerd',
                'closed' => 'Gesloten',
                'completed' => 'Voltooid',
                'fraud' => 'Fraude',
                'pending' => 'Wachtend',
                'pending-payment' => 'In afwachting van betaling',
                'processing' => 'Bezig met verwerken',
                'title' => 'Status',
            ],
        ],

        'delivery-time-slot' => [
            'action' => 'Actie',
            'activate' => 'Activate',
            'active' => 'Active',
            'add-slot' => 'Add Slot',
            'admin-delivery-time-slots' => 'Beheerder leveringstijdsloten',
            'back-btn' => 'Terug',
            'booked-locked' => 'Has bookings — deactivate instead of deleting',
            'booked-of' => ':booked of :quota booked',
            'cancel' => 'Cancel',
            'create-error' => 'Maak eerst leveringstijdsloten aan voordat u verwijdert.',
            'create-failed' => 'Leveringstijdsloten niet aangemaakt. Vul alle velden in.',
            'create-success' => 'Leveringstijdsloten succesvol aangemaakt.',
            'date' => 'Date',
            'day' => 'Dag',
            'day-saved' => 'Leverdag opgeslagen. Voeg hieronder de tijdvakken toe.',
            'deactivate' => 'Deactivate',
            'delete-confirm' => 'Weet u zeker dat u dit slot wilt verwijderen?',
            'delete-failed' => 'Leveringstijdsloten niet verwijderd.',
            'delete-success' => 'Leveringstijdsloten succesvol verwijderd.',
            'delivery-date-day' => 'Leveringsdatum/dag',
            'delivery-date-error' => 'Datum en dag komen niet overeen',
            'delivery-orders' => 'Leveringsorders',
            'delivery-slots' => 'Leveringsslots',
            'delivery-time' => 'Leveringstijd',
            'delivery-time-slots' => 'Leveringstijdsloten',
            'disable' => 'Uitschakelen',
            'edit' => 'Edit',
            'enable' => 'Inschakelen',
            'end-time' => 'Eindtijd',
            'end-time-exception' => '*Eindtijd moet later zijn dan starttijd',
            'from' => 'From',
            'full' => 'Full',
            'general' => 'Algemeen',
            'inactive' => 'Inactive',
            'minimum-time-updated' => 'Minimum required time updated for all slots.',
            'no-capacity' => 'No capacity — not bookable',
            'no-slots' => 'No delivery time slots have been created yet.',
            'past' => 'Past',
            'past-locked' => 'Past dates are locked and cannot be edited.',
            'quota' => 'Quota',
            'quota-hint' => 'Leave blank for 0. A slot with a quota of 0 accepts no bookings.',
            'quota-placeholder' => 'Quota',
            'quotas' => 'Quota',
            'save-btn' => 'Tijdsloten opslaan',
            'save-row' => 'Save',
            'saving' => 'Saving…',
            'select-date' => 'Selecteer datum',
            'selected-count' => ':count selected',
            'settings' => 'Instellingen',
            'slot-count' => ':count slot(s)',
            'start-time' => 'Starttijd',
            'start-time-exception' => '*Starttijd moet eerder zijn dan eindtijd',
            'status' => 'Status',
            'status-updated' => 'Status updated for :count slot(s).',
            'time-slots' => 'Tijdvakken',
            'title' => 'Leveringstijdslot',
            'to' => 'To',
            'today' => 'Today',
            'unsaved' => 'Unsaved',
            'update-success' => 'Delivery time slot updated successfully.',

            'btn' => [
                'add-time-slot' => 'Tijdslot toevoegen',
                'delete' => 'Verwijderen',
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
                'booked' => 'Boekingen',
                'slots' => 'Tijdvakken',
            ],

            'days' => [
                'friday' => 'Vrijdag',
                'monday' => 'Maandag',
                'saturday' => 'Zaterdag',
                'sunday' => 'Zondag',
                'thursday' => 'Donderdag',
                'tuesday' => 'Dinsdag',
                'wednesday' => 'Woensdag',
            ],

            'errors' => [
                'already-created' => 'Leveringstijdslot al aangemaakt.',
                'booked-delete' => 'A slot that already has bookings cannot be deleted. Set it to Inactive instead so it stops being offered at checkout.',
                'date-booked' => 'This day has bookings, so its date cannot be changed. Customers have already chosen it at checkout.',
                'date-taken' => 'Slots already exist on :date. Open that day to add slots to it.',
                'delivery-date-array' => 'Leveringsdata moeten in een geldige lijst worden opgegeven.',
                'delivery-date-each' => 'Elke leveringsdatum is verplicht.',
                'delivery-date-required' => 'Minstens één leveringsdatum moet worden geselecteerd.',
                'delivery-day-array' => 'Leveringsdagen moeten in een geldige lijst worden opgegeven.',
                'delivery-day-each' => 'Elke leveringsdag is verplicht.',
                'delivery-day-required' => 'Minstens één leveringsdag moet worden geselecteerd.',
                'end-time-array' => 'Eindtijden moeten in een geldige lijst worden opgegeven.',
                'end-time-each' => 'Geef een eindtijd op voor elk leveringsslot.',
                'end-time-required' => 'Eindtijd is verplicht voor elk leveringsslot.',
                'minimum-time-required' => 'Specificeer de minimale voorbereidingstijd voor levering.',
                'not-found' => 'That delivery time slot no longer exists.',
                'overlap' => 'This overlaps an existing slot (:start–:end) on the same date.',
                'overlap-short' => 'Overlaps an existing slot.',
                'past-date' => 'The delivery date cannot be in the past.',
                'past-delete' => 'A slot whose delivery date has already passed cannot be deleted.',
                'past-edit' => 'A slot whose delivery date has already passed cannot be edited.',
                'quota-array' => 'Leveringsquota moeten in een geldige lijst worden opgegeven.',
                'quota-below-booked' => 'Quota cannot be lower than the :booked booking(s) already taken on this slot.',
                'quota-each' => 'Elk leveringsslot moet een quotumwaarde hebben.',
                'quota-min' => 'Quotum moet minimaal 1 zijn per leveringsslot.',
                'quota-numeric' => 'Quotumwaarden mogen alleen cijfers bevatten.',
                'quota-required' => 'Leveringsquotum is verplicht voor elk tijdslot.',
                'start-time-array' => 'Starttijden moeten in een geldige lijst worden opgegeven.',
                'start-time-each' => 'Geef een starttijd op voor elk leveringsslot.',
                'start-time-error' => 'Starttijd moet verschillend zijn voor dezelfde leveringsdag.',
                'start-time-required' => 'Starttijd is verplicht voor elk leveringsslot.',
                'status-array' => 'Statussen moeten in een geldige lijst worden opgegeven.',
                'status-each' => 'Elk leveringsslot moet een status hebben (actief/inactief).',
                'status-required' => 'Status is verplicht voor elk leveringsslot.',
            ],

            'generator' => [
                'create' => 'Create Slots',
                'date' => 'Delivery Date',
            ],

            'minimum-required-time' => [
                'hint' => 'Applies to every slot. Orders placed fewer than this many days before a delivery date cannot use that slot.',
                'info' => 'Voer het aantal dagen in, bijv.: 5. En \\\\\"nul\\\\\" wordt beschouwd als de huidige dag',
                'minimum-time-exception' => 'De minimaal vereiste tijd moet tussen 1 en 7 liggen',
                'save' => 'Save',
                'title' => 'Minimale dagen vereist voor orderverwerking voor verzending',
            ],
        ],

        'emails' => [
            'dear' => 'Beste :admin_name',

            'orders' => [
                'billing-address' => 'Factuuradres',
                'carrier' => 'Vervoerder',
                'contact' => 'Contact',
                'discount' => 'Korting',
                'excl-tax' => 'Excl. btw: ',
                'grand-total' => 'Totaal',
                'name' => 'Naam',
                'payment' => 'Betaling',
                'price' => 'Prijs',
                'qty' => 'Aantal',
                'shipping' => 'Verzending',
                'shipping-address' => 'Verzendadres',
                'shipping-handling' => 'Verzend- en afhandelingskosten',
                'shipping-handling-excl-tax' => 'Verzend- en afhandelingskosten (excl. btw)',
                'shipping-handling-incl-tax' => 'Verzend- en afhandelingskosten (incl. btw)',
                'sku' => 'SKU',
                'subtotal' => 'Subtotaal',
                'subtotal-excl-tax' => 'Subtotaal (excl. btw)',
                'subtotal-incl-tax' => 'Subtotaal (incl. btw)',
                'tax' => 'Btw',
                'tracking-number' => 'Volgnummer: :tracking_number',

                'canceled' => [
                    'greeting' => 'U heeft de bestelling :order_id geplaatst op :created_at geannuleerd',
                    'subject' => 'Nieuwe bestelling geannuleerd',
                    'summary' => 'Samenvatting van de bestelling',
                    'title' => 'Bestelling geannuleerd!',
                ],

                'created' => [
                    'greeting' => 'U heeft een nieuwe bestelling :order_id geplaatst op :created_at',
                    'subject' => 'Nieuwe bestelbevestiging',
                    'summary' => 'Samenvatting van de bestelling',
                    'title' => 'Bestelbevestiging!',
                ],

                'inventory-source' => [
                    'greeting' => 'U heeft de bestelling :order_id geplaatst op :created_at verzonden',
                    'subject' => 'Nieuwe verzendbevestiging',
                    'summary' => 'Samenvatting van de verzending',
                    'title' => 'Bestelling verzonden!',
                ],

                'invoiced' => [
                    'greeting' => 'Uw factuur #:invoice_id voor bestelling :order_id gemaakt op :created_at',
                    'subject' => 'Nieuwe factuurbevestiging',
                    'summary' => 'Samenvatting van de factuur',
                    'title' => 'Factuurbevestiging!',
                ],

                'refunded' => [
                    'greeting' => 'U heeft een terugbetaling uitgevoerd voor bestelling :order_id geplaatst op :created_at',
                    'subject' => 'Nieuwe terugbetalingsbevestiging',
                    'summary' => 'Samenvatting van de terugbetaling',
                    'title' => 'Bestelling terugbetaald!',
                ],

                'shipped' => [
                    'greeting' => 'U heeft de bestelling :order_id geplaatst op :created_at verzonden',
                    'subject' => 'Nieuwe verzendbevestiging',
                    'summary' => 'Samenvatting van de verzending',
                    'title' => 'Bestelling verzonden!',
                ],
            ],
        ],

        'system' => [
            'display-time-format' => 'Tijdformaat weergeven',
            'display-total-days' => 'Totaal aantal dagen weergeven',
            'enable' => 'Inschakelen',
            'error-message' => 'Foutmelding',
            'minimum-time' => 'Minimaal vereiste tijd in orderverwerking',
            'success-message' => ':name Succesvol opgeslagen.',
            'total-days-info' => 'Voer het aantal dagen in, bijv.: 7',

            'delivery-time-setting' => [
                'info' => 'Leveringstijdslot stelt klanten in staat om hun voorkeurstijdsloten te kiezen voor levering of diensten op basis van hun beschikbaarheid of gemak.',
                'title' => 'Leveringstijdinstelling',
            ],

            'delivery-time-slot' => [
                'info' => 'Leveringstijdslot.',
                'title' => 'Leveringstijdslot',
            ],

            'setting' => [
                'info' => 'Stel configuratie-instellingen en foutmeldingen in voor de Leveringstijdslot module.',
                'title' => 'Instellingen',
            ],
        ],

        'zipcode' => [
            'back-btn' => 'Terug',
            'create-success' => 'Postcode succesvol aangemaakt.',
            'delete-success' => 'Postcode succesvol verwijderd.',
            'update-success' => 'Postcode succesvol bijgewerkt.',

            'create' => [
                'save-btn' => 'Postcode opslaan',
                'success' => 'Leveringstijdslot postcode succesvol aangemaakt.',
                'title' => 'Leveringstijdslot postcode aanmaken',
                'zip-from' => 'Postcode van',
                'zip-to' => 'Postcode tot',

                'status' => [
                    'title' => 'Status',

                    'options' => [
                        'active' => 'Actief',
                        'inactive' => 'Inactief',
                    ],
                ],
            ],

            'edit' => [
                'save-btn' => 'Postcode bijwerken',
                'title' => 'Postcode bewerken',
                'update-success' => 'Postcode succesvol bijgewerkt.',
                'zip-from' => 'Postcode van',
                'zip-to' => 'Postcode tot',

                'status' => [
                    'title' => 'Status',

                    'options' => [
                        'active' => 'Actief',
                        'inactive' => 'Inactief',
                    ],
                ],
            ],

            'index' => [
                'create-btn' => 'Nieuw aanmaken',
                'title' => 'Postcodes',

                'datagrid' => [
                    'delete' => 'Verwijderen',
                    'edit' => 'Bewerken',
                    'id' => 'ID',
                    'zip-from' => 'Postcode van',
                    'zip-to' => 'Postcode tot',

                    'status' => [
                        'title' => 'Status',

                        'options' => [
                            'active' => 'Actief',
                            'inactive' => 'Inactief',
                        ],
                    ],
                ],
            ],
        ],
    ],

    'shop' => [
        'no-slots' => 'Delivery is not available for this zip code.',
        'tracking-number' => 'Volgnummer',

        'checkout' => [
            'admin' => 'Beheerder',
            'choose-date' => 'Choose a date',
            'choose-time' => 'Choose a time',
            'date-day' => 'Dag/Datum',
            'full' => 'Full',
            'message' => 'Geen tijdslot beschikbaar.',
            'no-times' => 'No delivery windows left on this date.',
            'select-slot' => 'Please select a delivery slot to continue.',
            'selected' => 'Selected:',
            'seller' => 'Verkoper',
            'shipping-method-required' => 'Het veld \\\\\"Verzendmethode\\\\\" is verplicht.',
            'slots-left' => 'left',
            'time' => 'Tijd',
            'time-slots' => 'Leveringstijdsloten',
        ],

        'customers' => [
            'account' => [
                'orders' => [
                    'delivery-date-day' => 'Leveringsdatum/dag',
                    'delivery-time' => 'Leveringstijd',
                ],
            ],
        ],

        'delivery-time-slot' => [
            'delivery-time-configuration' => 'Tijdleveringsconfiguratie',
            'save-btn' => 'Opslaan',
            'title' => 'Leveringstijdslot',
        ],

        'emails' => [
            'dear' => 'Beste :customer_name',

            'customer' => [
                'time-slots' => 'Tijdsloten',
            ],

            'orders' => [
                'billing-address' => 'Factuuradres',
                'carrier' => 'Vervoerder',
                'contact' => 'Contact',
                'delivery-time-slot' => 'Leveringstijdslot',
                'delivery-time-slot-details' => ':date - :start tot :end (:day)',
                'discount' => 'Korting',
                'excl-tax' => 'Excl. btw: ',
                'grand-total' => 'Totaal',
                'name' => 'Naam',
                'payment' => 'Betaling',
                'price' => 'Prijs',
                'qty' => 'Aantal',
                'shipping' => 'Verzending',
                'shipping-address' => 'Verzendadres',
                'shipping-handling' => 'Verzend- en afhandelingskosten',
                'shipping-handling-excl-tax' => 'Verzend- en afhandelingskosten (excl. btw)',
                'shipping-handling-incl-tax' => 'Verzend- en afhandelingskosten (incl. btw)',
                'sku' => 'SKU',
                'subtotal' => 'Subtotaal',
                'subtotal-excl-tax' => 'Subtotaal (excl. btw)',
                'subtotal-incl-tax' => 'Subtotaal (incl. btw)',
                'tax' => 'Btw',
                'tracking-number' => 'Volgnummer: :tracking_number',

                'canceled' => [
                    'greeting' => 'Uw bestelling :order_id geplaatst op :created_at is geannuleerd',
                    'subject' => 'Nieuwe bestelling geannuleerd',
                    'summary' => 'Samenvatting van de bestelling',
                    'title' => 'Bestelling geannuleerd!',
                ],

                'commented' => [
                    'subject' => 'Nieuwe opmerking toegevoegd',
                    'title' => 'Nieuwe opmerking toegevoegd aan uw bestelling :order_id geplaatst op :created_at',
                ],

                'created' => [
                    'greeting' => 'Bedankt voor uw bestelling :order_id geplaatst op :created_at',
                    'subject' => 'Nieuwe bestelbevestiging',
                    'summary' => 'Samenvatting van de bestelling',
                    'title' => 'Bestelbevestiging!',
                ],

                'invoiced' => [
                    'greeting' => 'Uw factuur #:invoice_id voor bestelling :order_id gemaakt op :created_at',
                    'subject' => 'Nieuwe factuurbevestiging',
                    'summary' => 'Samenvatting van de factuur',
                    'title' => 'Factuurbevestiging!',
                ],

                'refunded' => [
                    'greeting' => 'Terugbetaling is gestart voor de bestelling :order_id geplaatst op :created_at',
                    'subject' => 'Nieuwe terugbetalingsbevestiging',
                    'summary' => 'Samenvatting van de terugbetaling',
                    'title' => 'Bestelling terugbetaald!',
                ],

                'shipped' => [
                    'greeting' => 'Uw bestelling :order_id geplaatst op :created_at is verzonden',
                    'subject' => 'Nieuwe verzendbevestiging',
                    'summary' => 'Samenvatting van de verzending',
                    'title' => 'Bestelling verzonden!',
                ],
            ],
        ],

        'product' => [
            'delivery' => [
                'available-slots' => 'Beschikbare leveringsslots',
                'check-availability' => 'Beschikbaarheid controleren',
                'checking' => 'Bezig met controleren...',
                'date-day' => 'Datum',
                'delivery-slot-check' => 'Controleer leveringsbeschikbaarheid',
                'enter-zipcode' => 'Voer uw postcode in',
                'loading-slots' => 'Beschikbare leveringsslots laden...',
                'no-slots' => 'Geen leveringsslots beschikbaar voor dit gebied.',
                'time-slots' => 'Beschikbare tijdsloten',
                'title' => 'Leveringstijdsloten',
                'zipcode-placeholder' => 'bijv. 123456',
            ],
        ],
    ],
];
