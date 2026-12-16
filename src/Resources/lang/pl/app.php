<?php

return [
    'admin' => [
        'acl' => [
            'create' => 'Utwórz',
            'delete' => 'Usuń',
            'edit' => 'Edytuj',
            'index' => 'Utwórz',
            'manage' => 'Create & Edit',
            'settings' => 'Ustawienia',
            'view' => 'Pokaż',
        ],

        'datagrid' => [
            'action' => 'Akcje',
            'allowed-orders' => 'Dozwolone zamówienia',
            'billed-to' => 'Faktura dla',
            'customer-name' => 'Imię klienta',
            'delivery-date' => 'Data dostawy',
            'delivery-day' => 'Dzień dostawy',
            'delivery-orders' => 'Zamówienia dostawy',
            'delivery-time-from' => 'Czas dostawy od',
            'delivery-time-slots' => 'Okna czasowe dostawy',
            'delivery-time-to' => 'Czas dostawy do',
            'end-time' => 'Czas zakończenia',
            'guest' => 'Gość',
            'order' => 'Zamówienie#',
            'order-id' => 'ID zamówienia',
            'per-page' => 'Na stronę',
            'select-action' => 'Wybierz Akcję',
            'seller-name' => 'Nazwa sprzedawcy',
            'shipped-to' => 'Wysłane do',
            'start-time' => 'Czas rozpoczęcia',

            'status' => [
                'canceled' => 'Anulowane',
                'closed' => 'Zamknięte',
                'completed' => 'Zakończone',
                'fraud' => 'Oszustwo',
                'pending' => 'Oczekujące',
                'pending-payment' => 'Oczekująca płatność',
                'processing' => 'W trakcie realizacji',
                'title' => 'Status',
            ],
        ],

        'delivery-time-slot' => [
            'action' => 'Akcja',
            'activate' => 'Activate',
            'active' => 'Active',
            'add-slot' => 'Add Slot',
            'admin-delivery-time-slots' => 'Okna czasowe dostawy administratora',
            'back-btn' => 'Wstecz',
            'booked-locked' => 'Has bookings — deactivate instead of deleting',
            'booked-of' => ':booked of :quota booked',
            'cancel' => 'Cancel',
            'create-error' => 'Najpierw utwórz okna czasowe dostawy przed usunięciem.',
            'create-failed' => 'Okna czasowe dostawy nie zostały utworzone. Wypełnij wszystkie pola.',
            'create-success' => 'Okna czasowe dostawy utworzone pomyślnie.',
            'date' => 'Date',
            'day' => 'Dzień',
            'day-saved' => 'Dzień dostawy zapisany. Dodaj poniżej jego przedziały czasowe.',
            'deactivate' => 'Deactivate',
            'delete-confirm' => 'Czy na pewno chcesz usunąć ten slot?',
            'delete-failed' => 'Okna czasowe dostawy nie zostały usunięte.',
            'delete-success' => 'Okna czasowe dostawy usunięte pomyślnie.',
            'delivery-date-day' => 'Data/dzień dostawy',
            'delivery-date-error' => 'Data i dzień nie zgadzają się',
            'delivery-orders' => 'Zamówienia dostawy',
            'delivery-slots' => 'Sloty dostawy',
            'delivery-time' => 'Czas dostawy',
            'delivery-time-slots' => 'Okna czasowe dostawy',
            'disable' => 'Wyłącz',
            'edit' => 'Edit',
            'enable' => 'Włącz',
            'end-time' => 'Czas zakończenia',
            'end-time-exception' => '*Czas zakończenia powinien być późniejszy niż czas rozpoczęcia',
            'from' => 'From',
            'full' => 'Full',
            'general' => 'Ogólne',
            'inactive' => 'Inactive',
            'minimum-time-updated' => 'Minimum required time updated for all slots.',
            'no-capacity' => 'No capacity — not bookable',
            'no-slots' => 'No delivery time slots have been created yet.',
            'past' => 'Past',
            'past-locked' => 'Past dates are locked and cannot be edited.',
            'quota' => 'Quota',
            'quota-hint' => 'Leave blank for 0. A slot with a quota of 0 accepts no bookings.',
            'quota-placeholder' => 'Quota',
            'quotas' => 'Limity',
            'save-btn' => 'Zapisz okna czasowe',
            'save-row' => 'Save',
            'saving' => 'Saving…',
            'select-date' => 'Wybierz datę',
            'selected-count' => ':count selected',
            'settings' => 'Ustawienia',
            'slot-count' => ':count slot(s)',
            'start-time' => 'Czas rozpoczęcia',
            'start-time-exception' => '*Czas rozpoczęcia powinien być wcześniejszy niż czas zakończenia',
            'status' => 'Status',
            'status-updated' => 'Status updated for :count slot(s).',
            'time-slots' => 'Przedziały czasowe',
            'title' => 'Okno czasowe dostawy',
            'to' => 'To',
            'today' => 'Today',
            'unsaved' => 'Unsaved',
            'update-success' => 'Delivery time slot updated successfully.',

            'btn' => [
                'add-time-slot' => 'Dodaj okno czasowe',
                'delete' => 'Usuń',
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
                'booked' => 'Rezerwacje',
                'slots' => 'Przedziały',
            ],

            'days' => [
                'friday' => 'Piątek',
                'monday' => 'Poniedziałek',
                'saturday' => 'Sobota',
                'sunday' => 'Niedziela',
                'thursday' => 'Czwartek',
                'tuesday' => 'Wtorek',
                'wednesday' => 'Środa',
            ],

            'errors' => [
                'already-created' => 'Okno czasowe dostawy już utworzone.',
                'booked-delete' => 'A slot that already has bookings cannot be deleted. Set it to Inactive instead so it stops being offered at checkout.',
                'date-booked' => 'This day has bookings, so its date cannot be changed. Customers have already chosen it at checkout.',
                'date-taken' => 'Slots already exist on :date. Open that day to add slots to it.',
                'delivery-date-array' => 'Daty dostawy muszą być podane w prawidłowej liście.',
                'delivery-date-each' => 'Każda data dostawy jest wymagana.',
                'delivery-date-required' => 'Wymagana jest przynajmniej jedna data dostawy.',
                'delivery-day-array' => 'Dni dostawy muszą być podane w prawidłowej liście.',
                'delivery-day-each' => 'Każdy dzień dostawy jest wymagany.',
                'delivery-day-required' => 'Wymagany jest przynajmniej jeden dzień dostawy.',
                'end-time-array' => 'Czasy zakończenia muszą być podane w prawidłowej liście.',
                'end-time-each' => 'Podaj czas zakończenia dla każdego slotu dostawy.',
                'end-time-required' => 'Czas zakończenia jest wymagany dla każdego slotu dostawy.',
                'minimum-time-required' => 'Określ minimalny czas przygotowania przed dostawą.',
                'not-found' => 'That delivery time slot no longer exists.',
                'overlap' => 'This overlaps an existing slot (:start–:end) on the same date.',
                'overlap-short' => 'Overlaps an existing slot.',
                'past-date' => 'The delivery date cannot be in the past.',
                'past-delete' => 'A slot whose delivery date has already passed cannot be deleted.',
                'past-edit' => 'A slot whose delivery date has already passed cannot be edited.',
                'quota-array' => 'Limity dostawy muszą być podane w prawidłowej liście.',
                'quota-below-booked' => 'Quota cannot be lower than the :booked booking(s) already taken on this slot.',
                'quota-each' => 'Każdy slot dostawy musi mieć wartość limitu.',
                'quota-min' => 'Limit musi wynosić co najmniej 1 na slot dostawy.',
                'quota-numeric' => 'Wartości limitu muszą być tylko liczbami.',
                'quota-required' => 'Limit dostawy jest wymagany dla każdego okna czasowego.',
                'start-time-array' => 'Czasy rozpoczęcia muszą być podane w prawidłowej liście.',
                'start-time-each' => 'Podaj czas rozpoczęcia dla każdego slotu dostawy.',
                'start-time-error' => 'Czas rozpoczęcia powinien być różny dla tego samego dnia dostawy.',
                'start-time-required' => 'Czas rozpoczęcia jest wymagany dla każdego slotu dostawy.',
                'status-array' => 'Statusy muszą być podane w prawidłowej liście.',
                'status-each' => 'Każdy slot dostawy musi mieć status (aktywny/nieaktywny).',
                'status-required' => 'Status jest wymagany dla każdego slotu dostawy.',
            ],

            'generator' => [
                'create' => 'Create Slots',
                'date' => 'Delivery Date',
            ],

            'minimum-required-time' => [
                'hint' => 'Applies to every slot. Orders placed fewer than this many days before a delivery date cannot use that slot.',
                'info' => 'Wpisz liczbę dni, np.: 5. A \\\\\"zero\\\\\" będzie uznane za bieżący dzień',
                'minimum-time-exception' => 'Minimalny wymagany czas musi wynosić od 1 do 7',
                'save' => 'Save',
                'title' => 'Minimalna liczba dni wymagana do przetwarzania zamówienia na wysyłkę',
            ],
        ],

        'emails' => [
            'dear' => 'Szanowny :admin_name',

            'orders' => [
                'billing-address' => 'Adres rozliczeniowy',
                'carrier' => 'Przewoźnik',
                'contact' => 'Kontakt',
                'discount' => 'Zniżka',
                'excl-tax' => 'Bez podatku: ',
                'grand-total' => 'Suma całkowita',
                'name' => 'Imię',
                'payment' => 'Płatność',
                'price' => 'Cena',
                'qty' => 'Ilość',
                'shipping' => 'Wysyłka',
                'shipping-address' => 'Adres wysyłki',
                'shipping-handling' => 'Koszty wysyłki i obsługi',
                'shipping-handling-excl-tax' => 'Koszty wysyłki i obsługi (bez podatku)',
                'shipping-handling-incl-tax' => 'Koszty wysyłki i obsługi (z podatkiem)',
                'sku' => 'SKU',
                'subtotal' => 'Suma częściowa',
                'subtotal-excl-tax' => 'Suma częściowa (bez podatku)',
                'subtotal-incl-tax' => 'Suma częściowa (z podatkiem)',
                'tax' => 'Podatek',
                'tracking-number' => 'Numer śledzenia: :tracking_number',

                'canceled' => [
                    'greeting' => 'Anulowałeś zamówienie :order_id złożone :created_at',
                    'subject' => 'Nowe zamówienie anulowane',
                    'summary' => 'Podsumowanie zamówienia',
                    'title' => 'Zamówienie anulowane!',
                ],

                'created' => [
                    'greeting' => 'Masz nowe zamówienie :order_id złożone :created_at',
                    'subject' => 'Potwierdzenie nowego zamówienia',
                    'summary' => 'Podsumowanie zamówienia',
                    'title' => 'Potwierdzenie zamówienia!',
                ],

                'inventory-source' => [
                    'greeting' => 'Wysłałeś zamówienie :order_id złożone :created_at',
                    'subject' => 'Potwierdzenie nowej wysyłki',
                    'summary' => 'Podsumowanie wysyłki',
                    'title' => 'Zamówienie wysłane!',
                ],

                'invoiced' => [
                    'greeting' => 'Twoja faktura #:invoice_id dla zamówienia :order_id utworzona :created_at',
                    'subject' => 'Potwierdzenie nowej faktury',
                    'summary' => 'Podsumowanie faktury',
                    'title' => 'Potwierdzenie faktury!',
                ],

                'refunded' => [
                    'greeting' => 'Zwróciłeś zamówienie :order_id złożone :created_at',
                    'subject' => 'Potwierdzenie nowego zwrotu',
                    'summary' => 'Podsumowanie zwrotu',
                    'title' => 'Zamówienie zwrócone!',
                ],

                'shipped' => [
                    'greeting' => 'Wysłałeś zamówienie :order_id złożone :created_at',
                    'subject' => 'Potwierdzenie nowej wysyłki',
                    'summary' => 'Podsumowanie wysyłki',
                    'title' => 'Zamówienie wysłane!',
                ],
            ],
        ],

        'system' => [
            'display-time-format' => 'Format wyświetlania czasu',
            'display-total-days' => 'Wyświetl całkowitą liczbę dni',
            'enable' => 'Włącz',
            'error-message' => 'Komunikat o błędzie',
            'minimum-time' => 'Minimalny wymagany czas w procesie zamówienia',
            'success-message' => ':name Zapisano pomyślnie.',
            'total-days-info' => 'Wpisz liczbę dni, np.: 7',

            'delivery-time-setting' => [
                'info' => 'Okno czasowe dostawy pozwala klientom wybrać preferowane okna czasowe dla dostawy lub usług w zależności od ich dostępności lub wygody.',
                'title' => 'Ustawienia czasu dostawy',
            ],

            'delivery-time-slot' => [
                'info' => 'Okno czasowe dostawy.',
                'title' => 'Okno czasowe dostawy',
            ],

            'setting' => [
                'info' => 'Ustaw konfigurację i komunikaty o błędach dla modułu okna czasowego dostawy.',
                'title' => 'Ustawienia',
            ],
        ],

        'zipcode' => [
            'back-btn' => 'Powrót',
            'create-success' => 'Kod pocztowy utworzony pomyślnie.',
            'delete-success' => 'Kod pocztowy usunięty pomyślnie.',
            'update-success' => 'Kod pocztowy zaktualizowany pomyślnie.',

            'create' => [
                'save-btn' => 'Zapisz kod pocztowy',
                'success' => 'Kod pocztowy dla okna czasowego dostawy utworzony pomyślnie.',
                'title' => 'Utwórz kod pocztowy dla okna czasowego dostawy',
                'zip-from' => 'Kod od',
                'zip-to' => 'Kod do',

                'status' => [
                    'title' => 'Status',

                    'options' => [
                        'active' => 'Aktywny',
                        'inactive' => 'Nieaktywny',
                    ],
                ],
            ],

            'edit' => [
                'save-btn' => 'Zaktualizuj kod pocztowy',
                'title' => 'Edytuj kod pocztowy',
                'update-success' => 'Kod pocztowy zaktualizowany pomyślnie.',
                'zip-from' => 'Kod od',
                'zip-to' => 'Kod do',

                'status' => [
                    'title' => 'Status',

                    'options' => [
                        'active' => 'Aktywny',
                        'inactive' => 'Nieaktywny',
                    ],
                ],
            ],

            'index' => [
                'create-btn' => 'Utwórz nowy',
                'title' => 'Kody pocztowe',

                'datagrid' => [
                    'delete' => 'Usuń',
                    'edit' => 'Edytuj',
                    'id' => 'ID',
                    'zip-from' => 'Kod od',
                    'zip-to' => 'Kod do',

                    'status' => [
                        'title' => 'Status',

                        'options' => [
                            'active' => 'Aktywny',
                            'inactive' => 'Nieaktywny',
                        ],
                    ],
                ],
            ],
        ],
    ],

    'shop' => [
        'no-slots' => 'Delivery is not available for this zip code.',
        'tracking-number' => 'Numer śledzenia',

        'checkout' => [
            'admin' => 'Administrator',
            'choose-date' => 'Choose a date',
            'choose-time' => 'Choose a time',
            'date-day' => 'Dzień/Data',
            'full' => 'Full',
            'message' => 'Brak dostępnych okien czasowych.',
            'no-times' => 'No delivery windows left on this date.',
            'select-slot' => 'Please select a delivery slot to continue.',
            'selected' => 'Selected:',
            'seller' => 'Sprzedawca',
            'shipping-method-required' => 'Pole \\\\\"Metoda wysyłki\\\\\" jest wymagane.',
            'slots-left' => 'left',
            'time' => 'Czas',
            'time-slots' => 'Okna czasowe dostawy',
        ],

        'customers' => [
            'account' => [
                'orders' => [
                    'delivery-date-day' => 'Data/dzień dostawy',
                    'delivery-time' => 'Czas dostawy',
                ],
            ],
        ],

        'delivery-time-slot' => [
            'delivery-time-configuration' => 'Konfiguracja czasu dostawy',
            'save-btn' => 'Zapisz',
            'title' => 'Okno czasowe dostawy',
        ],

        'emails' => [
            'dear' => 'Szanowny :customer_name',

            'customer' => [
                'time-slots' => 'Okna czasowe',
            ],

            'orders' => [
                'billing-address' => 'Adres rozliczeniowy',
                'carrier' => 'Przewoźnik',
                'contact' => 'Kontakt',
                'delivery-time-slot' => 'Okno czasowe dostawy',
                'delivery-time-slot-details' => ':date - :start do :end (:day)',
                'discount' => 'Zniżka',
                'excl-tax' => 'Bez podatku: ',
                'grand-total' => 'Suma całkowita',
                'name' => 'Imię',
                'payment' => 'Płatność',
                'price' => 'Cena',
                'qty' => 'Ilość',
                'shipping' => 'Wysyłka',
                'shipping-address' => 'Adres wysyłki',
                'shipping-handling' => 'Koszty wysyłki i obsługi',
                'shipping-handling-excl-tax' => 'Koszty wysyłki i obsługi (bez podatku)',
                'shipping-handling-incl-tax' => 'Koszty wysyłki i obsługi (z podatkiem)',
                'sku' => 'SKU',
                'subtotal' => 'Suma częściowa',
                'subtotal-excl-tax' => 'Suma częściowa (bez podatku)',
                'subtotal-incl-tax' => 'Suma częściowa (z podatkiem)',
                'tax' => 'Podatek',
                'tracking-number' => 'Numer śledzenia: :tracking_number',

                'canceled' => [
                    'greeting' => 'Twoje zamówienie :order_id złożone :created_at zostało anulowane',
                    'subject' => 'Nowe zamówienie anulowane',
                    'summary' => 'Podsumowanie zamówienia',
                    'title' => 'Zamówienie anulowane!',
                ],

                'commented' => [
                    'subject' => 'Dodano nowy komentarz',
                    'title' => 'Nowy komentarz dodany do Twojego zamówienia :order_id złożonego :created_at',
                ],

                'created' => [
                    'greeting' => 'Dziękujemy za zamówienie :order_id złożone :created_at',
                    'subject' => 'Potwierdzenie nowego zamówienia',
                    'summary' => 'Podsumowanie zamówienia',
                    'title' => 'Potwierdzenie zamówienia!',
                ],

                'invoiced' => [
                    'greeting' => 'Twoja faktura #:invoice_id dla zamówienia :order_id utworzona :created_at',
                    'subject' => 'Potwierdzenie nowej faktury',
                    'summary' => 'Podsumowanie faktury',
                    'title' => 'Potwierdzenie faktury!',
                ],

                'refunded' => [
                    'greeting' => 'Zwrot został zainicjowany dla zamówienia :order_id złożonego :created_at',
                    'subject' => 'Potwierdzenie nowego zwrotu',
                    'summary' => 'Podsumowanie zwrotu',
                    'title' => 'Zamówienie zwrócone!',
                ],

                'shipped' => [
                    'greeting' => 'Twoje zamówienie :order_id złożone :created_at zostało wysłane',
                    'subject' => 'Potwierdzenie nowej wysyłki',
                    'summary' => 'Podsumowanie wysyłki',
                    'title' => 'Zamówienie wysłane!',
                ],
            ],
        ],

        'product' => [
            'delivery' => [
                'available-slots' => 'Dostępne okna czasowe dostawy',
                'check-availability' => 'Sprawdź dostępność',
                'checking' => 'Sprawdzanie...',
                'date-day' => 'Data',
                'delivery-slot-check' => 'Sprawdź dostępność dostawy',
                'enter-zipcode' => 'Wpisz swój kod pocztowy',
                'loading-slots' => 'Ładowanie dostępnych okien czasowych dostawy...',
                'no-slots' => 'Brak dostępnych okien czasowych dla tego obszaru.',
                'time-slots' => 'Dostępne okna czasowe',
                'title' => 'Okna czasowe dostawy',
                'zipcode-placeholder' => 'np. 123456',
            ],
        ],
    ],
];
