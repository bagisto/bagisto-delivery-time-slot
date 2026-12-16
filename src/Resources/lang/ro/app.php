<?php

return [
    'admin' => [
        'acl' => [
            'create' => 'Creare',
            'delete' => 'Ștergere',
            'edit' => 'Editare',
            'index' => 'Creare',
            'manage' => 'Creare și editare',
            'settings' => 'Setări',
            'view' => 'Vizualizare',
        ],

        'datagrid' => [
            'action' => 'Acțiuni',
            'allowed-orders' => 'Comenzi permise',
            'billed-to' => 'Facturat către',
            'customer-name' => 'Nume client',
            'delivery-date' => 'Data livrării',
            'delivery-day' => 'Ziua livrării',
            'delivery-orders' => 'Comenzi cu livrare programată',
            'delivery-time-from' => 'Ora de livrare de la',
            'delivery-time-slots' => 'Intervale orare de livrare',
            'delivery-time-to' => 'Ora de livrare până la',
            'end-time' => 'Ora de sfârșit',
            'guest' => 'Vizitator',
            'order' => 'Comanda#',
            'order-id' => 'ID comandă',
            'per-page' => 'Pe pagină',
            'select-action' => 'Selectează acțiune',
            'seller-name' => 'Nume vânzător',
            'shipped-to' => 'Livrat către',
            'start-time' => 'Ora de început',

            'status' => [
                'canceled' => 'Anulată',
                'closed' => 'Închisă',
                'completed' => 'Finalizată',
                'fraud' => 'Fraudă',
                'pending' => 'În așteptare',
                'pending-payment' => 'Plată în așteptare',
                'processing' => 'În procesare',
                'title' => 'Stare',
            ],
        ],

        'delivery-time-slot' => [
            'action' => 'Acțiune',
            'activate' => 'Activează',
            'active' => 'Activ',
            'add-slot' => 'Adaugă interval',
            'admin-delivery-time-slots' => 'Intervale orare de livrare (admin)',
            'back-btn' => 'Înapoi',
            'booked-locked' => 'Are rezervări — dezactivați-l în loc să îl ștergeți',
            'booked-of' => ':booked din :quota rezervate',
            'cancel' => 'Anulează',
            'create-error' => 'Vă rugăm să creați intervale orare de livrare înainte de ștergere.',
            'create-failed' => 'Intervalele orare de livrare nu au fost create. Vă rugăm să completați toate câmpurile.',
            'create-success' => 'Intervalele orare de livrare au fost create cu succes.',
            'date' => 'Dată',
            'day' => 'Zi',
            'day-saved' => 'Ziua de livrare a fost salvată. Adăugați mai jos intervalele orare.',
            'deactivate' => 'Dezactivează',
            'delete-confirm' => 'Sigur doriți să ștergeți acest interval?',
            'delete-failed' => 'Intervalele orare de livrare nu au fost șterse.',
            'delete-success' => 'Intervalele orare de livrare au fost șterse cu succes.',
            'delivery-date-day' => 'Data/Ziua livrării',
            'delivery-date-error' => 'Data și ziua nu se potrivesc',
            'delivery-orders' => 'Comenzi cu livrare programată',
            'delivery-slots' => 'Intervale de livrare',
            'delivery-time' => 'Ora livrării',
            'delivery-time-slots' => 'Intervale orare de livrare',
            'disable' => 'Dezactivează',
            'edit' => 'Editează',
            'enable' => 'Activează',
            'end-time' => 'Ora de sfârșit',
            'end-time-exception' => '*Ora de sfârșit trebuie să fie după ora de început',
            'from' => 'De la',
            'full' => 'Complet',
            'general' => 'General',
            'inactive' => 'Inactiv',
            'minimum-time-updated' => 'Timpul minim necesar a fost actualizat pentru toate intervalele.',
            'no-capacity' => 'Fără capacitate — nu se poate rezerva',
            'no-slots' => 'Nu a fost creat încă niciun interval orar de livrare.',
            'past' => 'Trecut',
            'past-locked' => 'Datele trecute sunt blocate și nu pot fi editate.',
            'quota' => 'Cotă',
            'quota-hint' => 'Lăsați gol pentru 0. Un interval cu cota 0 nu acceptă rezervări.',
            'quota-placeholder' => 'Cotă',
            'quotas' => 'Cote',
            'save-btn' => 'Salvează intervalele orare',
            'save-row' => 'Salvează',
            'saving' => 'Se salvează…',
            'select-date' => 'Selectează data',
            'selected-count' => ':count selectate',
            'settings' => 'Setări',
            'slot-count' => ':count interval(e)',
            'start-time' => 'Ora de început',
            'start-time-exception' => '*Ora de început trebuie să fie înainte de ora de sfârșit',
            'status' => 'Stare',
            'status-updated' => 'Starea a fost actualizată pentru :count interval(e).',
            'time-slots' => 'Intervale orare',
            'title' => 'Interval orar de livrare',
            'to' => 'Până la',
            'today' => 'Astăzi',
            'unsaved' => 'Nesalvat',
            'update-success' => 'Intervalul orar de livrare a fost actualizat cu succes.',

            'btn' => [
                'add-time-slot' => 'Adaugă interval orar',
                'delete' => 'Șterge',
            ],

            'copy' => [
                'action' => 'Copiază în…',
                'copying' => 'Se copiază…',
                'done' => ':copied interval(e) copiat(e), :skipped omis(e) din cauza suprapunerii.',
                'from' => 'Se copiază din',
                'same-date' => 'Alegeți o altă dată în care să copiați.',
                'submit' => 'Copiază intervalele',
                'summary' => 'Vor fi copiate :count interval(e).',
                'title' => 'Copiază intervalele',
                'to' => 'Data de destinație',
            ],

            'datagrid' => [
                'booked' => 'Rezervări',
                'slots' => 'Intervale',
            ],

            'days' => [
                'friday' => 'Vineri',
                'monday' => 'Luni',
                'saturday' => 'Sâmbătă',
                'sunday' => 'Duminică',
                'thursday' => 'Joi',
                'tuesday' => 'Marți',
                'wednesday' => 'Miercuri',
            ],

            'errors' => [
                'already-created' => 'Intervalul orar de livrare a fost deja creat.',
                'booked-delete' => 'Un interval care are deja rezervări nu poate fi șters. Setați-l ca Inactiv, astfel încât să nu mai fie oferit la finalizarea comenzii.',
                'date-booked' => 'This day has bookings, so its date cannot be changed. Customers have already chosen it at checkout.',
                'date-taken' => 'Slots already exist on :date. Open that day to add slots to it.',
                'delivery-date-array' => 'Datele de livrare trebuie furnizate într-o listă validă.',
                'delivery-date-each' => 'Fiecare dată de livrare este obligatorie.',
                'delivery-date-required' => 'Trebuie selectată cel puțin o dată de livrare.',
                'delivery-day-array' => 'Zilele de livrare trebuie furnizate într-o listă validă.',
                'delivery-day-each' => 'Fiecare zi de livrare este obligatorie.',
                'delivery-day-required' => 'Trebuie selectată cel puțin o zi de livrare.',
                'end-time-array' => 'Orele de sfârșit trebuie furnizate într-o listă validă.',
                'end-time-each' => 'Vă rugăm să specificați o oră de sfârșit pentru fiecare interval de livrare.',
                'end-time-required' => 'Ora de sfârșit este obligatorie pentru fiecare interval de livrare.',
                'minimum-time-required' => 'Vă rugăm să specificați timpul minim de pregătire înainte de livrare.',
                'not-found' => 'Acest interval orar de livrare nu mai există.',
                'overlap' => 'Acest interval se suprapune cu un interval existent (:start–:end) din aceeași dată.',
                'overlap-short' => 'Se suprapune cu un interval existent.',
                'past-date' => 'Data livrării nu poate fi în trecut.',
                'past-delete' => 'Un interval a cărui dată de livrare a trecut deja nu poate fi șters.',
                'past-edit' => 'Un interval a cărui dată de livrare a trecut deja nu poate fi editat.',
                'quota-array' => 'Cotele de livrare trebuie furnizate într-o listă validă.',
                'quota-below-booked' => 'Cota nu poate fi mai mică decât numărul de rezervări deja efectuate pentru acest interval (:booked).',
                'quota-each' => 'Fiecare interval de livrare trebuie să aibă o valoare pentru cotă.',
                'quota-min' => 'Cota trebuie să fie de cel puțin 1 pentru fiecare interval de livrare.',
                'quota-numeric' => 'Valorile cotelor trebuie să fie exclusiv numere.',
                'quota-required' => 'Cota de livrare este obligatorie pentru fiecare interval orar.',
                'start-time-array' => 'Orele de început trebuie furnizate într-o listă validă.',
                'start-time-each' => 'Vă rugăm să specificați o oră de început pentru fiecare interval de livrare.',
                'start-time-error' => 'Ora de început trebuie să fie diferită pentru aceeași zi de livrare.',
                'start-time-required' => 'Ora de început este obligatorie pentru fiecare interval de livrare.',
                'status-array' => 'Stările trebuie furnizate într-o listă validă.',
                'status-each' => 'Fiecare interval de livrare trebuie să aibă o stare (activ/inactiv).',
                'status-required' => 'Starea este obligatorie pentru fiecare interval de livrare.',
            ],

            'generator' => [
                'create' => 'Creează intervale',
                'date' => 'Data livrării',
            ],

            'minimum-required-time' => [
                'hint' => 'Se aplică fiecărui interval. Comenzile plasate cu mai puțin de acest număr de zile înainte de o dată de livrare nu pot folosi acel interval.',
                'info' => 'Introduceți numărul de zile, de ex.: 5. Iar \\\\\"zero\\\\\" va fi considerat ziua curentă',
                'minimum-time-exception' => 'Timpul minim necesar trebuie să fie între 1 și 7',
                'save' => 'Salvează',
                'title' => 'Numărul minim de zile necesar pentru procesarea comenzii înainte de expediere',
            ],
        ],

        'emails' => [
            'dear' => 'Dragă :admin_name',

            'orders' => [
                'billing-address' => 'Adresa de facturare',
                'carrier' => 'Curier',
                'contact' => 'Contact',
                'discount' => 'Reducere',
                'excl-tax' => 'Fără taxe: ',
                'grand-total' => 'Total general',
                'name' => 'Nume',
                'payment' => 'Plată',
                'price' => 'Preț',
                'qty' => 'Cant.',
                'shipping' => 'Expediere',
                'shipping-address' => 'Adresa de livrare',
                'shipping-handling' => 'Expediere și manipulare',
                'shipping-handling-excl-tax' => 'Expediere și manipulare (fără taxe)',
                'shipping-handling-incl-tax' => 'Expediere și manipulare (cu taxe)',
                'sku' => 'SKU',
                'subtotal' => 'Subtotal',
                'subtotal-excl-tax' => 'Subtotal (fără taxe)',
                'subtotal-incl-tax' => 'Subtotal (cu taxe)',
                'tax' => 'Taxă',
                'tracking-number' => 'Număr de urmărire : :tracking_number',

                'canceled' => [
                    'greeting' => 'Ați anulat comanda :order_id plasată pe :created_at',
                    'subject' => 'Comandă nouă anulată',
                    'summary' => 'Rezumat comandă',
                    'title' => 'Comandă anulată!',
                ],

                'created' => [
                    'greeting' => 'Aveți o comandă nouă :order_id plasată pe :created_at',
                    'subject' => 'Confirmare comandă nouă',
                    'summary' => 'Rezumat comandă',
                    'title' => 'Confirmare comandă!',
                ],

                'inventory-source' => [
                    'greeting' => 'Ați expediat comanda :order_id plasată pe :created_at',
                    'subject' => 'Confirmare expediere nouă',
                    'summary' => 'Rezumat expediere',
                    'title' => 'Comandă expediată!',
                ],

                'invoiced' => [
                    'greeting' => 'Factura dvs. #:invoice_id pentru comanda :order_id creată pe :created_at',
                    'subject' => 'Confirmare factură nouă',
                    'summary' => 'Rezumat factură',
                    'title' => 'Confirmare factură!',
                ],

                'refunded' => [
                    'greeting' => 'Ați efectuat rambursarea pentru comanda :order_id plasată pe :created_at',
                    'subject' => 'Confirmare rambursare nouă',
                    'summary' => 'Rezumat rambursare',
                    'title' => 'Comandă rambursată!',
                ],

                'shipped' => [
                    'greeting' => 'Ați expediat comanda :order_id plasată pe :created_at',
                    'subject' => 'Confirmare expediere nouă',
                    'summary' => 'Rezumat expediere',
                    'title' => 'Comandă expediată!',
                ],
            ],
        ],

        'system' => [
            'display-time-format' => 'Format de afișare a orei',
            'display-total-days' => 'Numărul total de zile afișate',
            'enable' => 'Activează',
            'error-message' => 'Mesaj de eroare',
            'minimum-time' => 'Timp minim necesar pentru procesarea comenzii',
            'success-message' => ':name a fost salvat cu succes.',
            'total-days-info' => 'Introduceți numărul de zile, de ex.: 7',

            'delivery-time-setting' => [
                'info' => 'Intervalul orar de livrare le permite clienților să aleagă intervalele orare preferate pentru livrare sau servicii, în funcție de disponibilitatea sau preferințele lor.',
                'title' => 'Setări pentru ora de livrare',
            ],

            'delivery-time-slot' => [
                'info' => 'Interval orar de livrare.',
                'title' => 'Interval orar de livrare',
            ],

            'setting' => [
                'info' => 'Configurați setările și mesajele de eroare pentru modulul Interval orar de livrare.',
                'title' => 'Setări',
            ],
        ],

        'zipcode' => [
            'back-btn' => 'Înapoi',
            'create-success' => 'Codul poștal a fost creat cu succes.',
            'delete-success' => 'Codul poștal a fost șters cu succes.',
            'update-success' => 'Codul poștal a fost actualizat cu succes.',

            'create' => [
                'save-btn' => 'Salvează codul poștal',
                'success' => 'Codul poștal pentru intervalul orar de livrare a fost creat cu succes.',
                'title' => 'Creează cod poștal pentru intervalul orar de livrare',
                'zip-from' => 'Cod poștal de la',
                'zip-to' => 'Cod poștal până la',

                'status' => [
                    'title' => 'Stare',

                    'options' => [
                        'active' => 'Activ',
                        'inactive' => 'Inactiv',
                    ],
                ],
            ],

            'edit' => [
                'save-btn' => 'Actualizează codul poștal',
                'title' => 'Editează codul poștal',
                'update-success' => 'Codul poștal a fost actualizat cu succes.',
                'zip-from' => 'Cod poștal de la',
                'zip-to' => 'Cod poștal până la',

                'status' => [
                    'title' => 'Stare',

                    'options' => [
                        'active' => 'Activ',
                        'inactive' => 'Inactiv',
                    ],
                ],
            ],

            'index' => [
                'create-btn' => 'Creează nou',
                'title' => 'Coduri poștale',

                'datagrid' => [
                    'delete' => 'Șterge',
                    'edit' => 'Editează',
                    'id' => 'ID',
                    'zip-from' => 'Cod poștal de la',
                    'zip-to' => 'Cod poștal până la',

                    'status' => [
                        'title' => 'Stare',

                        'options' => [
                            'active' => 'Activ',
                            'inactive' => 'Inactiv',
                        ],
                    ],
                ],
            ],
        ],
    ],

    'shop' => [
        'no-slots' => 'Livrarea nu este disponibilă pentru acest cod poștal.',
        'tracking-number' => 'Număr de urmărire',

        'checkout' => [
            'admin' => 'Administrator',
            'choose-date' => 'Alegeți o dată',
            'choose-time' => 'Alegeți o oră',
            'date-day' => 'Zi/Dată',
            'full' => 'Complet',
            'message' => 'Niciun interval orar disponibil.',
            'no-times' => 'Nu mai există intervale de livrare disponibile pentru această dată.',
            'select-slot' => 'Vă rugăm să selectați un interval de livrare pentru a continua.',
            'selected' => 'Selectat:',
            'seller' => 'Vânzător',
            'shipping-method-required' => 'Câmpul \\\\\"Metodă de livrare\\\\\" este obligatoriu.',
            'slots-left' => 'rămase',
            'time' => 'Oră',
            'time-slots' => 'Intervale orare de livrare',
        ],

        'customers' => [
            'account' => [
                'orders' => [
                    'delivery-date-day' => 'Data/Ziua livrării',
                    'delivery-time' => 'Ora livrării',
                ],
            ],
        ],

        'delivery-time-slot' => [
            'delivery-time-configuration' => 'Configurarea orei de livrare',
            'save-btn' => 'Salvează',
            'title' => 'Interval orar de livrare',
        ],

        'emails' => [
            'dear' => 'Dragă :customer_name',

            'customer' => [
                'time-slots' => 'Intervale orare',
            ],

            'orders' => [
                'billing-address' => 'Adresa de facturare',
                'carrier' => 'Curier',
                'contact' => 'Contact',
                'delivery-time-slot' => 'Interval orar de livrare',
                'delivery-time-slot-details' => ':date - de la :start până la :end (:day)',
                'discount' => 'Reducere',
                'excl-tax' => 'Fără taxe: ',
                'grand-total' => 'Total general',
                'name' => 'Nume',
                'payment' => 'Plată',
                'price' => 'Preț',
                'qty' => 'Cant.',
                'shipping' => 'Expediere',
                'shipping-address' => 'Adresa de livrare',
                'shipping-handling' => 'Expediere și manipulare',
                'shipping-handling-excl-tax' => 'Expediere și manipulare (fără taxe)',
                'shipping-handling-incl-tax' => 'Expediere și manipulare (cu taxe)',
                'sku' => 'SKU',
                'subtotal' => 'Subtotal',
                'subtotal-excl-tax' => 'Subtotal (fără taxe)',
                'subtotal-incl-tax' => 'Subtotal (cu taxe)',
                'tax' => 'Taxă',
                'tracking-number' => 'Număr de urmărire : :tracking_number',

                'canceled' => [
                    'greeting' => 'Comanda dvs. :order_id plasată pe :created_at a fost anulată',
                    'subject' => 'Comandă nouă anulată',
                    'summary' => 'Rezumat comandă',
                    'title' => 'Comandă anulată!',
                ],

                'commented' => [
                    'subject' => 'Comentariu nou adăugat',
                    'title' => 'Comentariu nou adăugat la comanda dvs. :order_id plasată pe :created_at',
                ],

                'created' => [
                    'greeting' => 'Mulțumim pentru comanda dvs. :order_id plasată pe :created_at',
                    'subject' => 'Confirmare comandă nouă',
                    'summary' => 'Rezumat comandă',
                    'title' => 'Confirmare comandă!',
                ],

                'invoiced' => [
                    'greeting' => 'Factura dvs. #:invoice_id pentru comanda :order_id creată pe :created_at',
                    'subject' => 'Confirmare factură nouă',
                    'summary' => 'Rezumat factură',
                    'title' => 'Confirmare factură!',
                ],

                'refunded' => [
                    'greeting' => 'Rambursarea a fost inițiată pentru comanda :order_id plasată pe :created_at',
                    'subject' => 'Confirmare rambursare nouă',
                    'summary' => 'Rezumat rambursare',
                    'title' => 'Comandă rambursată!',
                ],

                'shipped' => [
                    'greeting' => 'Comanda dvs. :order_id plasată pe :created_at a fost expediată',
                    'subject' => 'Confirmare expediere nouă',
                    'summary' => 'Rezumat expediere',
                    'title' => 'Comandă expediată!',
                ],
            ],
        ],

        'product' => [
            'delivery' => [
                'available-slots' => 'Intervale de livrare disponibile',
                'check-availability' => 'Verifică disponibilitatea',
                'checking' => 'Se verifică...',
                'date-day' => 'Dată',
                'delivery-slot-check' => 'Verifică disponibilitatea livrării',
                'enter-zipcode' => 'Introduceți codul poștal',
                'loading-slots' => 'Se încarcă intervalele de livrare disponibile...',
                'no-slots' => 'Nu există intervale de livrare disponibile pentru această zonă.',
                'time-slots' => 'Intervale orare disponibile',
                'title' => 'Intervale orare de livrare',
                'zipcode-placeholder' => 'de ex. 123456',
            ],
        ],
    ],
];
