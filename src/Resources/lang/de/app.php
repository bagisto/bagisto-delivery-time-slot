<?php

return [
    'admin' => [
        'acl' => [
            'create' => 'Erstellen',
            'delete' => 'Löschen',
            'edit' => 'Bearbeiten',
            'index' => 'Erstellen',
            'manage' => 'Create & Edit',
            'settings' => 'Einstellungen',
            'view' => 'Ansehen',
        ],

        'datagrid' => [
            'action' => 'Aktionen',
            'allowed-orders' => 'Erlaubte Bestellungen',
            'billed-to' => 'Rechnung an',
            'customer-name' => 'Kundenname',
            'delivery-date' => 'Lieferdatum',
            'delivery-day' => 'Liefertag',
            'delivery-orders' => 'Lieferaufträge',
            'delivery-time-from' => 'Lieferzeit von',
            'delivery-time-slots' => 'Lieferzeitfenster',
            'delivery-time-to' => 'Lieferzeit bis',
            'end-time' => 'Endzeit',
            'guest' => 'Gast',
            'order' => 'Bestellung#',
            'order-id' => 'Bestellnummer',
            'per-page' => 'Pro Seite',
            'select-action' => 'Aktion auswählen',
            'seller-name' => 'Verkäufername',
            'shipped-to' => 'Versandt an',
            'start-time' => 'Startzeit',

            'status' => [
                'canceled' => 'Storniert',
                'closed' => 'Geschlossen',
                'completed' => 'Abgeschlossen',
                'fraud' => 'Betrug',
                'pending' => 'Ausstehend',
                'pending-payment' => 'Zahlung ausstehend',
                'processing' => 'Bearbeitung',
                'title' => 'Status',
            ],
        ],

        'delivery-time-slot' => [
            'action' => 'Aktion',
            'activate' => 'Activate',
            'active' => 'Active',
            'add-slot' => 'Add Slot',
            'admin-delivery-time-slots' => 'Admin-Lieferzeitfenster',
            'back-btn' => 'Zurück',
            'booked-locked' => 'Has bookings — deactivate instead of deleting',
            'booked-of' => ':booked of :quota booked',
            'cancel' => 'Cancel',
            'create-error' => 'Bitte erstellen Sie Lieferzeitfenster vor dem Löschen.',
            'create-failed' => 'Lieferzeitfenster wurden nicht erstellt. Bitte alle Felder ausfüllen.',
            'create-success' => 'Lieferzeitfenster erfolgreich erstellt.',
            'date' => 'Date',
            'day' => 'Tag',
            'day-saved' => 'Liefertag gespeichert. Fügen Sie unten die Zeitfenster hinzu.',
            'deactivate' => 'Deactivate',
            'delete-confirm' => 'Möchten Sie dieses Zeitfenster wirklich löschen?',
            'delete-failed' => 'Lieferzeitfenster wurden nicht gelöscht.',
            'delete-success' => 'Lieferzeitfenster erfolgreich gelöscht.',
            'delivery-date-day' => 'Lieferdatum/-tag',
            'delivery-date-error' => 'Datum und Tag stimmen nicht überein',
            'delivery-orders' => 'Lieferaufträge',
            'delivery-slots' => 'Lieferzeitfenster',
            'delivery-time' => 'Lieferzeit',
            'delivery-time-slots' => 'Lieferzeitfenster',
            'disable' => 'Deaktivieren',
            'edit' => 'Edit',
            'enable' => 'Aktivieren',
            'end-time' => 'Endzeit',
            'end-time-exception' => '*Endzeit muss nach der Startzeit liegen',
            'from' => 'From',
            'full' => 'Full',
            'general' => 'Allgemein',
            'inactive' => 'Inactive',
            'minimum-time-updated' => 'Minimum required time updated for all slots.',
            'no-capacity' => 'No capacity — not bookable',
            'no-slots' => 'No delivery time slots have been created yet.',
            'past' => 'Past',
            'past-locked' => 'Past dates are locked and cannot be edited.',
            'quota' => 'Quota',
            'quota-hint' => 'Leave blank for 0. A slot with a quota of 0 accepts no bookings.',
            'quota-placeholder' => 'Quota',
            'quotas' => 'Kontingente',
            'save-btn' => 'Zeitfenster speichern',
            'save-row' => 'Save',
            'saving' => 'Saving…',
            'select-date' => 'Datum auswählen',
            'selected-count' => ':count selected',
            'settings' => 'Einstellungen',
            'slot-count' => ':count slot(s)',
            'start-time' => 'Startzeit',
            'start-time-exception' => '*Startzeit muss vor der Endzeit liegen',
            'status' => 'Status',
            'status-updated' => 'Status updated for :count slot(s).',
            'time-slots' => 'Zeitfenster',
            'title' => 'Lieferzeitfenster',
            'to' => 'To',
            'today' => 'Today',
            'unsaved' => 'Unsaved',
            'update-success' => 'Delivery time slot updated successfully.',

            'btn' => [
                'add-time-slot' => 'Zeitfenster hinzufügen',
                'delete' => 'Löschen',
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
                'booked' => 'Buchungen',
                'slots' => 'Zeitfenster',
            ],

            'days' => [
                'friday' => 'Freitag',
                'monday' => 'Montag',
                'saturday' => 'Samstag',
                'sunday' => 'Sonntag',
                'thursday' => 'Donnerstag',
                'tuesday' => 'Dienstag',
                'wednesday' => 'Mittwoch',
            ],

            'errors' => [
                'already-created' => 'Lieferzeitfenster wurde bereits erstellt.',
                'booked-delete' => 'A slot that already has bookings cannot be deleted. Set it to Inactive instead so it stops being offered at checkout.',
                'date-booked' => 'This day has bookings, so its date cannot be changed. Customers have already chosen it at checkout.',
                'date-taken' => 'Slots already exist on :date. Open that day to add slots to it.',
                'delivery-date-array' => 'Lieferdaten müssen als gültige Liste angegeben werden.',
                'delivery-date-each' => 'Jeder Eintrag für Lieferdatum ist erforderlich.',
                'delivery-date-required' => 'Mindestens ein Lieferdatum auswählen.',
                'delivery-day-array' => 'Liefertage müssen als gültige Liste angegeben werden.',
                'delivery-day-each' => 'Jeder Eintrag für Liefertag ist erforderlich.',
                'delivery-day-required' => 'Mindestens einen Liefertag auswählen.',
                'end-time-array' => 'Endzeiten müssen als gültige Liste angegeben werden.',
                'end-time-each' => 'Bitte Endzeit für jedes Lieferzeitfenster angeben.',
                'end-time-required' => 'Endzeit ist für jedes Lieferzeitfenster erforderlich.',
                'minimum-time-required' => 'Bitte Mindestvorbereitungszeit vor der Lieferung angeben.',
                'not-found' => 'That delivery time slot no longer exists.',
                'overlap' => 'This overlaps an existing slot (:start–:end) on the same date.',
                'overlap-short' => 'Overlaps an existing slot.',
                'past-date' => 'The delivery date cannot be in the past.',
                'past-delete' => 'A slot whose delivery date has already passed cannot be deleted.',
                'past-edit' => 'A slot whose delivery date has already passed cannot be edited.',
                'quota-array' => 'Kontingente müssen als gültige Liste angegeben werden.',
                'quota-below-booked' => 'Quota cannot be lower than the :booked booking(s) already taken on this slot.',
                'quota-each' => 'Jedes Lieferzeitfenster muss einen Kontingentwert haben.',
                'quota-min' => 'Kontingent muss mindestens 1 für jedes Lieferzeitfenster sein.',
                'quota-numeric' => 'Kontingentwerte müssen numerisch sein.',
                'quota-required' => 'Kontingent ist für jedes Zeitfenster erforderlich.',
                'start-time-array' => 'Startzeiten müssen als gültige Liste angegeben werden.',
                'start-time-each' => 'Bitte Startzeit für jedes Lieferzeitfenster angeben.',
                'start-time-error' => 'Startzeit muss für denselben Liefertag unterschiedlich sein.',
                'start-time-required' => 'Startzeit ist für jedes Lieferzeitfenster erforderlich.',
                'status-array' => 'Status müssen als gültige Liste angegeben werden.',
                'status-each' => 'Jedes Lieferzeitfenster muss einen Status (aktiv/inaktiv) haben.',
                'status-required' => 'Status ist für jedes Lieferzeitfenster erforderlich.',
            ],

            'generator' => [
                'create' => 'Create Slots',
                'date' => 'Delivery Date',
            ],

            'minimum-required-time' => [
                'hint' => 'Applies to every slot. Orders placed fewer than this many days before a delivery date cannot use that slot.',
                'info' => 'Geben Sie die Anzahl der Tage ein, z.B.: 5. \\\\\"Null\\\\\" bedeutet aktueller Tag',
                'minimum-time-exception' => 'Die Mindestzeit muss zwischen 1 und 7 liegen',
                'save' => 'Save',
                'title' => 'Mindesttage für die Bearbeitung der Sendung',
            ],
        ],

        'emails' => [
            'dear' => 'Sehr geehrte/r :admin_name',

            'orders' => [
                'billing-address' => 'Rechnungsadresse',
                'carrier' => 'Versanddienst',
                'contact' => 'Kontakt',
                'discount' => 'Rabatt',
                'excl-tax' => 'Ohne MwSt.: ',
                'grand-total' => 'Gesamtsumme',
                'name' => 'Name',
                'payment' => 'Zahlung',
                'price' => 'Preis',
                'qty' => 'Menge',
                'shipping' => 'Versand',
                'shipping-address' => 'Lieferadresse',
                'shipping-handling' => 'Versandkosten',
                'shipping-handling-excl-tax' => 'Versandkosten (ohne MwSt.)',
                'shipping-handling-incl-tax' => 'Versandkosten (inkl. MwSt.)',
                'sku' => 'Artikelnummer',
                'subtotal' => 'Zwischensumme',
                'subtotal-excl-tax' => 'Zwischensumme (ohne MwSt.)',
                'subtotal-incl-tax' => 'Zwischensumme (inkl. MwSt.)',
                'tax' => 'MwSt.',
                'tracking-number' => 'Sendungsnummer : :tracking_number',

                'canceled' => [
                    'greeting' => 'Sie haben Bestellung :order_id am :created_at storniert',
                    'subject' => 'Bestellung storniert',
                    'summary' => 'Bestellübersicht',
                    'title' => 'Bestellung storniert!',
                ],

                'created' => [
                    'greeting' => 'Sie haben eine neue Bestellung :order_id am :created_at',
                    'subject' => 'Neue Bestellbestätigung',
                    'summary' => 'Bestellübersicht',
                    'title' => 'Bestellung bestätigt!',
                ],

                'inventory-source' => [
                    'greeting' => 'Sie haben Bestellung :order_id am :created_at versandt',
                    'subject' => 'Neue Versandbestätigung',
                    'summary' => 'Versandübersicht',
                    'title' => 'Bestellung versandt!',
                ],

                'invoiced' => [
                    'greeting' => 'Ihre Rechnung #:invoice_id für Bestellung :order_id wurde am :created_at erstellt',
                    'subject' => 'Neue Rechnung bestätigt',
                    'summary' => 'Rechnungsübersicht',
                    'title' => 'Rechnung bestätigt!',
                ],

                'refunded' => [
                    'greeting' => 'Sie haben Bestellung :order_id am :created_at erstattet',
                    'subject' => 'Neue Rückerstattung bestätigt',
                    'summary' => 'Rückerstattungsübersicht',
                    'title' => 'Bestellung erstattet!',
                ],

                'shipped' => [
                    'greeting' => 'Sie haben Bestellung :order_id am :created_at versandt',
                    'subject' => 'Neue Versandbestätigung',
                    'summary' => 'Versandübersicht',
                    'title' => 'Bestellung versandt!',
                ],
            ],
        ],

        'system' => [
            'display-time-format' => 'Zeitformat anzeigen',
            'display-total-days' => 'Gesamttage anzeigen',
            'enable' => 'Aktivieren',
            'error-message' => 'Fehlermeldung',
            'minimum-time' => 'Mindestzeit für die Bestellabwicklung',
            'success-message' => ':name erfolgreich gespeichert.',
            'total-days-info' => 'Geben Sie die Anzahl der Tage ein, z.B.: 7',

            'delivery-time-setting' => [
                'info' => 'Das Lieferzeitfenster ermöglicht es Kunden, bevorzugte Zeitfenster für Lieferungen oder Dienstleistungen auszuwählen.',
                'title' => 'Lieferzeiteinstellung',
            ],

            'delivery-time-slot' => [
                'info' => 'Lieferzeitfenster.',
                'title' => 'Lieferzeitfenster',
            ],

            'setting' => [
                'info' => 'Konfigurieren Sie Einstellungen und Fehlermeldungen für das Lieferzeitfenster-Modul.',
                'title' => 'Einstellungen',
            ],
        ],

        'zipcode' => [
            'back-btn' => 'Zurück',
            'create-success' => 'PLZ erfolgreich erstellt.',
            'delete-success' => 'PLZ erfolgreich gelöscht.',
            'update-success' => 'PLZ erfolgreich aktualisiert.',

            'create' => [
                'save-btn' => 'PLZ speichern',
                'success' => 'PLZ erfolgreich erstellt.',
                'title' => 'Lieferzeitfenster-Postleitzahl erstellen',
                'zip-from' => 'PLZ von',
                'zip-to' => 'PLZ bis',

                'status' => [
                    'title' => 'Status',

                    'options' => [
                        'active' => 'Aktiv',
                        'inactive' => 'Inaktiv',
                    ],
                ],
            ],

            'edit' => [
                'save-btn' => 'PLZ aktualisieren',
                'title' => 'PLZ bearbeiten',
                'update-success' => 'PLZ erfolgreich aktualisiert.',
                'zip-from' => 'PLZ von',
                'zip-to' => 'PLZ bis',

                'status' => [
                    'title' => 'Status',

                    'options' => [
                        'active' => 'Aktiv',
                        'inactive' => 'Inaktiv',
                    ],
                ],
            ],

            'index' => [
                'create-btn' => 'Neu erstellen',
                'title' => 'Postleitzahlen',

                'datagrid' => [
                    'delete' => 'Löschen',
                    'edit' => 'Bearbeiten',
                    'id' => 'ID',
                    'zip-from' => 'PLZ von',
                    'zip-to' => 'PLZ bis',

                    'status' => [
                        'title' => 'Status',

                        'options' => [
                            'active' => 'Aktiv',
                            'inactive' => 'Inaktiv',
                        ],
                    ],
                ],
            ],
        ],
    ],

    'shop' => [
        'no-slots' => 'Delivery is not available for this zip code.',
        'tracking-number' => 'Sendungsnummer',

        'checkout' => [
            'admin' => 'Admin',
            'choose-date' => 'Choose a date',
            'choose-time' => 'Choose a time',
            'date-day' => 'Tag/Datum',
            'full' => 'Full',
            'message' => 'Kein Zeitfenster verfügbar.',
            'no-times' => 'No delivery windows left on this date.',
            'select-slot' => 'Please select a delivery slot to continue.',
            'selected' => 'Selected:',
            'seller' => 'Verkäufer',
            'shipping-method-required' => 'Das Feld \\\\\"Versandart\\\\\" ist erforderlich.',
            'slots-left' => 'left',
            'time' => 'Zeit',
            'time-slots' => 'Lieferzeitfenster',
        ],

        'customers' => [
            'account' => [
                'orders' => [
                    'delivery-date-day' => 'Lieferdatum/-tag',
                    'delivery-time' => 'Lieferzeit',
                ],
            ],
        ],

        'delivery-time-slot' => [
            'delivery-time-configuration' => 'Lieferzeit-Konfiguration',
            'save-btn' => 'Speichern',
            'title' => 'Lieferzeitfenster',
        ],

        'emails' => [
            'dear' => 'Sehr geehrte/r :customer_name',

            'customer' => [
                'time-slots' => 'Zeitfenster',
            ],

            'orders' => [
                'billing-address' => 'Rechnungsadresse',
                'carrier' => 'Versanddienst',
                'contact' => 'Kontakt',
                'delivery-time-slot' => 'Lieferzeitfenster',
                'delivery-time-slot-details' => ':date - :start bis :end (:day)',
                'discount' => 'Rabatt',
                'excl-tax' => 'Ohne MwSt.: ',
                'grand-total' => 'Gesamtsumme',
                'name' => 'Name',
                'payment' => 'Zahlung',
                'price' => 'Preis',
                'qty' => 'Menge',
                'shipping' => 'Versand',
                'shipping-address' => 'Lieferadresse',
                'shipping-handling' => 'Versandkosten',
                'shipping-handling-excl-tax' => 'Versandkosten (ohne MwSt.)',
                'shipping-handling-incl-tax' => 'Versandkosten (inkl. MwSt.)',
                'sku' => 'Artikelnummer',
                'subtotal' => 'Zwischensumme',
                'subtotal-excl-tax' => 'Zwischensumme (ohne MwSt.)',
                'subtotal-incl-tax' => 'Zwischensumme (inkl. MwSt.)',
                'tax' => 'MwSt.',
                'tracking-number' => 'Sendungsnummer : :tracking_number',

                'canceled' => [
                    'greeting' => 'Ihre Bestellung :order_id wurde am :created_at storniert',
                    'subject' => 'Bestellung storniert',
                    'summary' => 'Bestellübersicht',
                    'title' => 'Bestellung storniert!',
                ],

                'commented' => [
                    'subject' => 'Neuer Kommentar hinzugefügt',
                    'title' => 'Neuer Kommentar zu Ihrer Bestellung :order_id am :created_at hinzugefügt',
                ],

                'created' => [
                    'greeting' => 'Vielen Dank für Ihre Bestellung :order_id am :created_at',
                    'subject' => 'Neue Bestellbestätigung',
                    'summary' => 'Bestellübersicht',
                    'title' => 'Bestellung bestätigt!',
                ],

                'invoiced' => [
                    'greeting' => 'Ihre Rechnung #:invoice_id für Bestellung :order_id wurde am :created_at erstellt',
                    'subject' => 'Neue Rechnung bestätigt',
                    'summary' => 'Rechnungsübersicht',
                    'title' => 'Rechnung bestätigt!',
                ],

                'refunded' => [
                    'greeting' => 'Eine Rückerstattung für Bestellung :order_id wurde am :created_at eingeleitet',
                    'subject' => 'Neue Rückerstattung bestätigt',
                    'summary' => 'Rückerstattungsübersicht',
                    'title' => 'Bestellung erstattet!',
                ],

                'shipped' => [
                    'greeting' => 'Ihre Bestellung :order_id wurde am :created_at versandt',
                    'subject' => 'Neue Versandbestätigung',
                    'summary' => 'Versandübersicht',
                    'title' => 'Bestellung versandt!',
                ],
            ],
        ],

        'product' => [
            'delivery' => [
                'available-slots' => 'Verfügbare Lieferzeitfenster',
                'check-availability' => 'Verfügbarkeit prüfen',
                'checking' => 'Wird geprüft...',
                'date-day' => 'Datum',
                'delivery-slot-check' => 'Lieferverfügbarkeit prüfen',
                'enter-zipcode' => 'Postleitzahl eingeben',
                'loading-slots' => 'Verfügbare Lieferzeitfenster werden geladen...',
                'no-slots' => 'Für dieses Gebiet sind keine Lieferzeitfenster verfügbar.',
                'time-slots' => 'Verfügbare Zeitfenster',
                'title' => 'Lieferzeitfenster',
                'zipcode-placeholder' => 'z.B.: 123456',
            ],
        ],
    ],
];
