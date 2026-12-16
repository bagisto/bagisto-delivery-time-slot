<?php

return [
    'admin' => [
        'acl' => [
            'create' => 'बनाएँ',
            'delete' => 'हटाएँ',
            'edit' => 'संपादित करें',
            'index' => 'बनाएँ',
            'manage' => 'Create & Edit',
            'settings' => 'सेटिंग्स',
            'view' => 'देखें',
        ],

        'datagrid' => [
            'action' => 'कार्रवाइयाँ',
            'allowed-orders' => 'अनुमत ऑर्डर',
            'billed-to' => 'बिल किया गया',
            'customer-name' => 'ग्राहक का नाम',
            'delivery-date' => 'डिलीवरी तिथि',
            'delivery-day' => 'डिलीवरी दिन',
            'delivery-orders' => 'डिलीवरी ऑर्डर',
            'delivery-time-from' => 'डिलीवरी समय से',
            'delivery-time-slots' => 'डिलीवरी समय स्लॉट',
            'delivery-time-to' => 'डिलीवरी समय तक',
            'end-time' => 'समाप्ति समय',
            'guest' => 'अतिथि',
            'order' => 'ऑर्डर#',
            'order-id' => 'ऑर्डर आईडी',
            'per-page' => 'प्रति पृष्ठ',
            'select-action' => 'कार्रवाई चुनें',
            'seller-name' => 'विक्रेता का नाम',
            'shipped-to' => 'शिप किया गया',
            'start-time' => 'प्रारंभ समय',

            'status' => [
                'canceled' => 'रद्द हुआ',
                'closed' => 'बंद हुआ',
                'completed' => 'पूरा हुआ',
                'fraud' => 'धोखाधड़ी',
                'pending' => 'बेकारी',
                'pending-payment' => 'बकाया भुगतान',
                'processing' => 'प्रोसेसिंग',
                'title' => 'स्थिति',
            ],
        ],

        'delivery-time-slot' => [
            'action' => 'कार्रवाई',
            'activate' => 'Activate',
            'active' => 'Active',
            'add-slot' => 'Add Slot',
            'admin-delivery-time-slots' => 'प्रशासक डिलीवरी समय स्लॉट',
            'back-btn' => 'वापस',
            'booked-locked' => 'Has bookings — deactivate instead of deleting',
            'booked-of' => ':booked of :quota booked',
            'cancel' => 'Cancel',
            'create-error' => 'कृपया हटाने से पहले डिलीवरी समय स्लॉट बनाएं।',
            'create-failed' => 'डिलीवरी समय स्लॉट बनाए नहीं गए। कृपया सभी फ़ील्ड भरें।',
            'create-success' => 'डिलीवरी समय स्लॉट सफलतापूर्वक बनाए गए।',
            'date' => 'Date',
            'day' => 'दिन',
            'day-saved' => 'डिलीवरी का दिन सहेजा गया। नीचे इसके समय स्लॉट जोड़ें।',
            'deactivate' => 'Deactivate',
            'delete-confirm' => 'क्या आप वाकई इस स्लॉट को हटाना चाहते हैं?',
            'delete-failed' => 'डिलीवरी समय स्लॉट हटाए नहीं गए।',
            'delete-success' => 'डिलीवरी समय स्लॉट सफलतापूर्वक हटाए गए।',
            'delivery-date-day' => 'डिलीवरी तिथि/दिन',
            'delivery-date-error' => 'तिथि और दिन मेल नहीं खाते',
            'delivery-orders' => 'डिलीवरी ऑर्डर',
            'delivery-slots' => 'डिलीवरी स्लॉट',
            'delivery-time' => 'डिलीवरी समय',
            'delivery-time-slots' => 'डिलीवरी समय स्लॉट',
            'disable' => 'अक्षम करें',
            'edit' => 'Edit',
            'enable' => 'सक्षम करें',
            'end-time' => 'समाप्ति समय',
            'end-time-exception' => '*समाप्ति समय प्रारंभ समय से अधिक होना चाहिए',
            'from' => 'From',
            'full' => 'Full',
            'general' => 'सामान्य',
            'inactive' => 'Inactive',
            'minimum-time-updated' => 'Minimum required time updated for all slots.',
            'no-capacity' => 'No capacity — not bookable',
            'no-slots' => 'No delivery time slots have been created yet.',
            'past' => 'Past',
            'past-locked' => 'Past dates are locked and cannot be edited.',
            'quota' => 'Quota',
            'quota-hint' => 'Leave blank for 0. A slot with a quota of 0 accepts no bookings.',
            'quota-placeholder' => 'Quota',
            'quotas' => 'कोटा',
            'save-btn' => 'समय स्लॉट सहेजें',
            'save-row' => 'Save',
            'saving' => 'Saving…',
            'select-date' => 'तिथि चुनें',
            'selected-count' => ':count selected',
            'settings' => 'सेटिंग्स',
            'slot-count' => ':count slot(s)',
            'start-time' => 'प्रारंभ समय',
            'start-time-exception' => '*प्रारंभ समय समाप्ति समय से कम होना चाहिए',
            'status' => 'स्थिति',
            'status-updated' => 'Status updated for :count slot(s).',
            'time-slots' => 'समय स्लॉट',
            'title' => 'डिलीवरी समय स्लॉट',
            'to' => 'To',
            'today' => 'Today',
            'unsaved' => 'Unsaved',
            'update-success' => 'Delivery time slot updated successfully.',

            'btn' => [
                'add-time-slot' => 'समय स्लॉट जोड़ें',
                'delete' => 'हटाएं',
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
                'booked' => 'बुकिंग',
                'slots' => 'स्लॉट',
            ],

            'days' => [
                'friday' => 'शुक्रवार',
                'monday' => 'सोमवार',
                'saturday' => 'शनिवार',
                'sunday' => 'रविवार',
                'thursday' => 'गुरुवार',
                'tuesday' => 'मंगलवार',
                'wednesday' => 'बुधवार',
            ],

            'errors' => [
                'already-created' => 'डिलीवरी समय स्लॉट पहले से बनाया गया है।',
                'booked-delete' => 'A slot that already has bookings cannot be deleted. Set it to Inactive instead so it stops being offered at checkout.',
                'date-booked' => 'This day has bookings, so its date cannot be changed. Customers have already chosen it at checkout.',
                'date-taken' => 'Slots already exist on :date. Open that day to add slots to it.',
                'delivery-date-array' => 'डिलीवरी तिथियां एक मान्य सूची में प्रदान की जानी चाहिए।',
                'delivery-date-each' => 'प्रत्येक डिलीवरी तिथि प्रविष्टि आवश्यक है।',
                'delivery-date-required' => 'कम से कम एक डिलीवरी तिथि का चयन आवश्यक है।',
                'delivery-day-array' => 'डिलीवरी दिन एक मान्य सूची में प्रदान किए जाने चाहिए।',
                'delivery-day-each' => 'प्रत्येक डिलीवरी दिन प्रविष्टि आवश्यक है।',
                'delivery-day-required' => 'कम से कम एक डिलीवरी दिन का चयन आवश्यक है।',
                'end-time-array' => 'समाप्ति समय एक मान्य सूची में प्रदान किए जाने चाहिए।',
                'end-time-each' => 'कृपया प्रत्येक डिलीवरी स्लॉट के लिए समाप्ति समय प्रदान करें।',
                'end-time-required' => 'प्रत्येक डिलीवरी स्लॉट के लिए समाप्ति समय आवश्यक है।',
                'minimum-time-required' => 'कृपया डिलीवरी से पहले न्यूनतम तैयारी समय निर्दिष्ट करें।',
                'not-found' => 'That delivery time slot no longer exists.',
                'overlap' => 'This overlaps an existing slot (:start–:end) on the same date.',
                'overlap-short' => 'Overlaps an existing slot.',
                'past-date' => 'The delivery date cannot be in the past.',
                'past-delete' => 'A slot whose delivery date has already passed cannot be deleted.',
                'past-edit' => 'A slot whose delivery date has already passed cannot be edited.',
                'quota-array' => 'डिलीवरी कोटा एक मान्य सूची में प्रदान किए जाने चाहिए।',
                'quota-below-booked' => 'Quota cannot be lower than the :booked booking(s) already taken on this slot.',
                'quota-each' => 'प्रत्येक डिलीवरी स्लॉट में कोटा मूल्य होना चाहिए।',
                'quota-min' => 'प्रत्येक डिलीवरी स्लॉट के लिए कोटा कम से कम 1 होना चाहिए।',
                'quota-numeric' => 'कोटा मूल्य केवल संख्याएँ होनी चाहिए।',
                'quota-required' => 'प्रत्येक समय स्लॉट के लिए डिलीवरी कोटा आवश्यक है।',
                'start-time-array' => 'प्रारंभ समय एक मान्य सूची में प्रदान किए जाने चाहिए।',
                'start-time-each' => 'कृपया प्रत्येक डिलीवरी स्लॉट के लिए प्रारंभ समय प्रदान करें।',
                'start-time-error' => 'एक ही डिलीवरी दिन के लिए प्रारंभ समय अलग होना चाहिए।',
                'start-time-required' => 'प्रत्येक डिलीवरी स्लॉट के लिए प्रारंभ समय आवश्यक है।',
                'status-array' => 'स्थितियाँ एक मान्य सूची में प्रदान की जानी चाहिए।',
                'status-each' => 'प्रत्येक डिलीवरी स्लॉट में स्थिति (सक्रिय/निष्क्रिय) होनी चाहिए।',
                'status-required' => 'प्रत्येक डिलीवरी स्लॉट के लिए स्थिति आवश्यक है।',
            ],

            'generator' => [
                'create' => 'Create Slots',
                'date' => 'Delivery Date',
            ],

            'minimum-required-time' => [
                'hint' => 'Applies to every slot. Orders placed fewer than this many days before a delivery date cannot use that slot.',
                'info' => 'दिनों की संख्या दर्ज करें, उदाहरण: 5। और \\\\\"शून्य\\\\\" को वर्तमान दिन के रूप में माना जाएगा',
                'minimum-time-exception' => 'न्यूनतम आवश्यक समय 1 और 7 के बीच होना चाहिए',
                'save' => 'Save',
                'title' => 'शिपमेंट के लिए ऑर्डर प्रोसेसिंग में न्यूनतम आवश्यक दिन',
            ],
        ],

        'emails' => [
            'dear' => 'प्रिय :admin_name',

            'orders' => [
                'billing-address' => 'बिलिंग पता',
                'carrier' => 'वाहक',
                'contact' => 'संपर्क',
                'discount' => 'छूट',
                'excl-tax' => 'कर को छोड़कर: ',
                'grand-total' => 'कुल योग',
                'name' => 'नाम',
                'payment' => 'भुगतान',
                'price' => 'मूल्य',
                'qty' => 'मात्रा',
                'shipping' => 'शिपिंग',
                'shipping-address' => 'शिपिंग पता',
                'shipping-handling' => 'शिपिंग हैंडलिंग',
                'shipping-handling-excl-tax' => 'शिपिंग हैंडलिंग (कर को छोड़कर)',
                'shipping-handling-incl-tax' => 'शिपिंग हैंडलिंग (कर सहित)',
                'sku' => 'SKU',
                'subtotal' => 'उप-योग',
                'subtotal-excl-tax' => 'उप-योग (कर को छोड़कर)',
                'subtotal-incl-tax' => 'उप-योग (कर सहित)',
                'tax' => 'कर',
                'tracking-number' => 'ट्रैकिंग नंबर: :tracking_number',

                'canceled' => [
                    'greeting' => 'आपने ऑर्डर :order_id को रद्द किया है, जो :created_at को दिया गया था',
                    'subject' => 'नया ऑर्डर रद्द',
                    'summary' => 'ऑर्डर का सारांश',
                    'title' => 'ऑर्डर रद्द!',
                ],

                'created' => [
                    'greeting' => 'आपके पास एक नया ऑर्डर :order_id है, जो :created_at को दिया गया',
                    'subject' => 'नया ऑर्डर पुष्टिकरण',
                    'summary' => 'ऑर्डर का सारांश',
                    'title' => 'ऑर्डर पुष्टिकरण!',
                ],

                'inventory-source' => [
                    'greeting' => 'आपने ऑर्डर :order_id को शिप किया है, जो :created_at को दिया गया था',
                    'subject' => 'नया शिपमेंट पुष्टिकरण',
                    'summary' => 'शिपमेंट का सारांश',
                    'title' => 'ऑर्डर शिप किया गया!',
                ],

                'invoiced' => [
                    'greeting' => 'आपका चालान #:invoice_id ऑर्डर :order_id के लिए, जो :created_at को बनाया गया',
                    'subject' => 'नया चालान पुष्टिकरण',
                    'summary' => 'चालान का सारांश',
                    'title' => 'चालान पुष्टिकरण!',
                ],

                'refunded' => [
                    'greeting' => 'आपने ऑर्डर :order_id के लिए रिफंड किया है, जो :created_at को दिया गया था',
                    'subject' => 'नया रिफंड पुष्टिकरण',
                    'summary' => 'रिफंड का सारांश',
                    'title' => 'ऑर्डर रिफंड किया गया!',
                ],

                'shipped' => [
                    'greeting' => 'आपने ऑर्डर :order_id को शिप किया है, जो :created_at को दिया गया था',
                    'subject' => 'नया शिपमेंट पुष्टिकरण',
                    'summary' => 'शिपमेंट का सारांश',
                    'title' => 'ऑर्डर शिप किया गया!',
                ],
            ],
        ],

        'system' => [
            'display-time-format' => 'समय प्रारूप प्रदर्शित करें',
            'display-total-days' => 'कुल दिन प्रदर्शित करें',
            'enable' => 'सक्षम करें',
            'error-message' => 'त्रुटि संदेश',
            'minimum-time' => 'ऑर्डर प्रोसेस में न्यूनतम आवश्यक समय',
            'success-message' => ':name सफलतापूर्वक सहेजा गया।',
            'total-days-info' => 'दिनों की संख्या दर्ज करें, उदाहरण: 7',

            'delivery-time-setting' => [
                'info' => 'डिलीवरी समय-स्लॉट ग्राहकों को उनकी उपलब्धता या सुविधा के आधार पर डिलीवरी या सेवाओं के लिए पसंदीदा समय स्लॉट चुनने की अनुमति देता है।',
                'title' => 'डिलीवरी समय सेटिंग',
            ],

            'delivery-time-slot' => [
                'info' => 'डिलीवरी समय स्लॉट।',
                'title' => 'डिलीवरी समय स्लॉट',
            ],

            'setting' => [
                'info' => 'डिलीवरी समय स्लॉट मॉड्यूल के लिए कॉन्फ़िगरेशन सेटिंग और त्रुटि संदेश सेट करें।',
                'title' => 'सेटिंग्स',
            ],
        ],

        'zipcode' => [
            'back-btn' => 'पीछे जाएँ',
            'create-success' => 'पिन कोड सफलतापूर्वक बनाया गया।',
            'delete-success' => 'पिन कोड सफलतापूर्वक हटाया गया।',
            'update-success' => 'पिन कोड सफलतापूर्वक अपडेट किया गया।',

            'create' => [
                'save-btn' => 'पिन कोड सहेजें',
                'success' => 'डिलीवरी समय स्लॉट पिन कोड सफलतापूर्वक बनाया गया।',
                'title' => 'डिलीवरी समय स्लॉट पिन कोड बनाएं',
                'zip-from' => 'पिन से',
                'zip-to' => 'पिन तक',

                'status' => [
                    'title' => 'स्थिति',

                    'options' => [
                        'active' => 'सक्रिय',
                        'inactive' => 'निष्क्रिय',
                    ],
                ],
            ],

            'edit' => [
                'save-btn' => 'पिन कोड अपडेट करें',
                'title' => 'पिन कोड संपादित करें',
                'update-success' => 'पिन कोड सफलतापूर्वक अपडेट किया गया।',
                'zip-from' => 'पिन से',
                'zip-to' => 'पिन तक',

                'status' => [
                    'title' => 'स्थिति',

                    'options' => [
                        'active' => 'सक्रिय',
                        'inactive' => 'निष्क्रिय',
                    ],
                ],
            ],

            'index' => [
                'create-btn' => 'नया बनाएं',
                'title' => 'पिन कोड',

                'datagrid' => [
                    'delete' => 'हटाएं',
                    'edit' => 'संपादित करें',
                    'id' => 'आईडी',
                    'zip-from' => 'पिन से',
                    'zip-to' => 'पिन तक',

                    'status' => [
                        'title' => 'स्थिति',

                        'options' => [
                            'active' => 'सक्रिय',
                            'inactive' => 'निष्क्रिय',
                        ],
                    ],
                ],
            ],
        ],
    ],

    'shop' => [
        'no-slots' => 'Delivery is not available for this zip code.',
        'tracking-number' => 'ट्रैकिंग नंबर',

        'checkout' => [
            'admin' => 'प्रशासक',
            'choose-date' => 'Choose a date',
            'choose-time' => 'Choose a time',
            'date-day' => 'दिन/तिथि',
            'full' => 'Full',
            'message' => 'कोई समय स्लॉट उपलब्ध नहीं है।',
            'no-times' => 'No delivery windows left on this date.',
            'select-slot' => 'Please select a delivery slot to continue.',
            'selected' => 'Selected:',
            'seller' => 'विक्रेता',
            'shipping-method-required' => '\\\\\"शिपिंग विधि\\\\\" फ़ील्ड आवश्यक है।',
            'slots-left' => 'left',
            'time' => 'समय',
            'time-slots' => 'डिलीवरी समय स्लॉट',
        ],

        'customers' => [
            'account' => [
                'orders' => [
                    'delivery-date-day' => 'डिलीवरी तिथि/दिन',
                    'delivery-time' => 'डिलीवरी समय',
                ],
            ],
        ],

        'delivery-time-slot' => [
            'delivery-time-configuration' => 'समय डिलीवरी कॉन्फ़िगरेशन',
            'save-btn' => 'सहेजें',
            'title' => 'डिलीवरी समय स्लॉट',
        ],

        'emails' => [
            'dear' => 'प्रिय :customer_name',

            'customer' => [
                'time-slots' => 'समय स्लॉट',
            ],

            'orders' => [
                'billing-address' => 'बिलिंग पता',
                'carrier' => 'वाहक',
                'contact' => 'संपर्क',
                'delivery-time-slot' => 'डिलीवरी समय स्लॉट',
                'delivery-time-slot-details' => ':date - :start से :end (:day)',
                'discount' => 'छूट',
                'excl-tax' => 'कर को छोड़कर: ',
                'grand-total' => 'कुल योग',
                'name' => 'नाम',
                'payment' => 'भुगतान',
                'price' => 'मूल्य',
                'qty' => 'मात्रा',
                'shipping' => 'शिपिंग',
                'shipping-address' => 'शिपिंग पता',
                'shipping-handling' => 'शिपिंग हैंडलिंग',
                'shipping-handling-excl-tax' => 'शिपिंग हैंडलिंग (कर को छोड़कर)',
                'shipping-handling-incl-tax' => 'शिपिंग हैंडलिंग (कर सहित)',
                'sku' => 'SKU',
                'subtotal' => 'उप-योग',
                'subtotal-excl-tax' => 'उप-योग (कर को छोड़कर)',
                'subtotal-incl-tax' => 'उप-योग (कर सहित)',
                'tax' => 'कर',
                'tracking-number' => 'ट्रैकिंग नंबर: :tracking_number',

                'canceled' => [
                    'greeting' => 'आपका ऑर्डर :order_id, जो :created_at को दिया गया था, रद्द कर दिया गया है',
                    'subject' => 'नया ऑर्डर रद्द',
                    'summary' => 'ऑर्डर का सारांश',
                    'title' => 'ऑर्डर रद्द!',
                ],

                'commented' => [
                    'subject' => 'नया टिप्पणी जोड़ा गया',
                    'title' => 'आपके ऑर्डर :order_id, जो :created_at को दिया गया था, में नया टिप्पणी जोड़ा गया',
                ],

                'created' => [
                    'greeting' => 'आपके ऑर्डर :order_id के लिए धन्यवाद, जो :created_at को दिया गया',
                    'subject' => 'नया ऑर्डर पुष्टिकरण',
                    'summary' => 'ऑर्डर का सारांश',
                    'title' => 'ऑर्डर पुष्टिकरण!',
                ],

                'invoiced' => [
                    'greeting' => 'आपका चालान #:invoice_id ऑर्डर :order_id के लिए, जो :created_at को बनाया गया',
                    'subject' => 'नया चालान पुष्टिकरण',
                    'summary' => 'चालान का सारांश',
                    'title' => 'चालान पुष्टिकरण!',
                ],

                'refunded' => [
                    'greeting' => 'ऑर्डर :order_id के लिए रिफंड शुरू किया गया है, जो :created_at को दिया गया था',
                    'subject' => 'नया रिफंड पुष्टिकरण',
                    'summary' => 'रिफंड का सारांश',
                    'title' => 'ऑर्डर रिफंड किया गया!',
                ],

                'shipped' => [
                    'greeting' => 'आपका ऑर्डर :order_id, जो :created_at को दिया गया था, शिप कर दिया गया है',
                    'subject' => 'नया शिपमेंट पुष्टिकरण',
                    'summary' => 'शिपमेंट का सारांश',
                    'title' => 'ऑर्डर शिप किया गया!',
                ],
            ],
        ],

        'product' => [
            'delivery' => [
                'available-slots' => 'उपलब्ध डिलीवरी स्लॉट',
                'check-availability' => 'उपलब्धता जांचें',
                'checking' => 'जांच हो रही है...',
                'date-day' => 'तिथि',
                'delivery-slot-check' => 'डिलीवरी उपलब्धता जांचें',
                'enter-zipcode' => 'अपना पिनकोड दर्ज करें',
                'loading-slots' => 'उपलब्ध डिलीवरी स्लॉट लोड हो रहे हैं...',
                'no-slots' => 'इस क्षेत्र के लिए कोई डिलीवरी स्लॉट उपलब्ध नहीं है।',
                'time-slots' => 'उपलब्ध समय स्लॉट',
                'title' => 'डिलीवरी समय स्लॉट',
                'zipcode-placeholder' => 'उदाहरण: 123456',
            ],
        ],
    ],
];
