<?php

return [
    'admin' => [
        'acl' => [
            'create' => 'צור',
            'delete' => 'מחק',
            'edit' => 'ערוך',
            'index' => 'צור',
            'manage' => 'Create & Edit',
            'settings' => 'הגדרות',
            'view' => 'הצג',
        ],

        'datagrid' => [
            'action' => 'פעולות',
            'allowed-orders' => 'הזמנות מותרות',
            'billed-to' => 'חויב ל-',
            'customer-name' => 'שם הלקוח',
            'delivery-date' => 'תאריך משלוח',
            'delivery-day' => 'יום משלוח',
            'delivery-orders' => 'הזמנות משלוח',
            'delivery-time-from' => 'זמן משלוח מ-',
            'delivery-time-slots' => 'חלונות זמן למשלוח',
            'delivery-time-to' => 'זמן משלוח עד-',
            'end-time' => 'שעת סיום',
            'guest' => 'אורח',
            'order' => 'הזמנה#',
            'order-id' => 'מזהה הזמנה',
            'per-page' => 'לעמוד',
            'select-action' => 'בחר פעולה',
            'seller-name' => 'שם המוכר',
            'shipped-to' => 'נשלח ל-',
            'start-time' => 'שעת התחלה',

            'status' => [
                'canceled' => 'בוטלה',
                'closed' => 'סגורה',
                'completed' => 'הושלמה',
                'fraud' => 'הונאה',
                'pending' => 'ממתינה',
                'pending-payment' => 'תשלום ממתין',
                'processing' => 'מעבדת',
                'title' => 'מצב',
            ],
        ],

        'delivery-time-slot' => [
            'action' => 'פעולה',
            'activate' => 'Activate',
            'active' => 'Active',
            'add-slot' => 'Add Slot',
            'admin-delivery-time-slots' => 'חלונות זמן משלוח למנהל',
            'back-btn' => 'חזרה',
            'booked-locked' => 'Has bookings — deactivate instead of deleting',
            'booked-of' => ':booked of :quota booked',
            'cancel' => 'Cancel',
            'create-error' => 'אנא צור חלונות זמן משלוח לפני המחיקה.',
            'create-failed' => 'חלונות זמן המשלוח לא נוצרו. אנא מלא את כל השדות.',
            'create-success' => 'חלונות זמן המשלוח נוצרו בהצלחה.',
            'date' => 'Date',
            'day' => 'יום',
            'day-saved' => 'יום המשלוח נשמר. הוסף את חלונות הזמן שלו למטה.',
            'deactivate' => 'Deactivate',
            'delete-confirm' => 'האם אתה בטוח שברצונך למחוק חלון זה?',
            'delete-failed' => 'חלונות זמן המשלוח לא נמחקו.',
            'delete-success' => 'חלונות זמן המשלוח נמחקו בהצלחה.',
            'delivery-date-day' => 'תאריך/יום משלוח',
            'delivery-date-error' => 'התאריך והיום אינם תואמים',
            'delivery-orders' => 'הזמנות משלוח',
            'delivery-slots' => 'חלונות משלוח',
            'delivery-time' => 'זמן משלוח',
            'delivery-time-slots' => 'חלונות זמן למשלוח',
            'disable' => 'השבת',
            'edit' => 'Edit',
            'enable' => 'הפעל',
            'end-time' => 'שעת סיום',
            'end-time-exception' => '*שעת הסיום חייבת להיות מאוחרת משעת ההתחלה',
            'from' => 'From',
            'full' => 'Full',
            'general' => 'כללי',
            'inactive' => 'Inactive',
            'minimum-time-updated' => 'Minimum required time updated for all slots.',
            'no-capacity' => 'No capacity — not bookable',
            'no-slots' => 'No delivery time slots have been created yet.',
            'past' => 'Past',
            'past-locked' => 'Past dates are locked and cannot be edited.',
            'quota' => 'Quota',
            'quota-hint' => 'Leave blank for 0. A slot with a quota of 0 accepts no bookings.',
            'quota-placeholder' => 'Quota',
            'quotas' => 'מכסות',
            'save-btn' => 'שמור חלונות זמן',
            'save-row' => 'Save',
            'saving' => 'Saving…',
            'select-date' => 'בחר תאריך',
            'selected-count' => ':count selected',
            'settings' => 'הגדרות',
            'slot-count' => ':count slot(s)',
            'start-time' => 'שעת התחלה',
            'start-time-exception' => '*שעת ההתחלה חייבת להיות מוקדמת משעת הסיום',
            'status' => 'סטטוס',
            'status-updated' => 'Status updated for :count slot(s).',
            'time-slots' => 'חלונות זמן',
            'title' => 'חלון זמן למשלוח',
            'to' => 'To',
            'today' => 'Today',
            'unsaved' => 'Unsaved',
            'update-success' => 'Delivery time slot updated successfully.',

            'btn' => [
                'add-time-slot' => 'הוסף חלון זמן',
                'delete' => 'מחק',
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
                'booked' => 'הזמנות',
                'slots' => 'חלונות',
            ],

            'days' => [
                'friday' => 'שישי',
                'monday' => 'שני',
                'saturday' => 'שבת',
                'sunday' => 'ראשון',
                'thursday' => 'חמישי',
                'tuesday' => 'שלישי',
                'wednesday' => 'רביעי',
            ],

            'errors' => [
                'already-created' => 'חלון זמן המשלוח כבר נוצר.',
                'booked-delete' => 'A slot that already has bookings cannot be deleted. Set it to Inactive instead so it stops being offered at checkout.',
                'date-booked' => 'This day has bookings, so its date cannot be changed. Customers have already chosen it at checkout.',
                'date-taken' => 'Slots already exist on :date. Open that day to add slots to it.',
                'delivery-date-array' => 'תאריכי המשלוח חייבים להינתן ברשימה תקפה.',
                'delivery-date-each' => 'כל רשומ�ת תאריך משלוח נדרשת.',
                'delivery-date-required' => 'יש לבחור לפחות תאריך משלוח אחד.',
                'delivery-day-array' => 'ימי המשלוח חייבים להינתן ברשימה תקפה.',
                'delivery-day-each' => 'כל רשומת יום משלוח נדרשת.',
                'delivery-day-required' => 'יש לבחור לפחות יום משלוח אחד.',
                'end-time-array' => 'שעות הסיום חייבות להינתן ברשימה תקפה.',
                'end-time-each' => 'אנא ספק שעת סיום עבור כל חלון משלוח.',
                'end-time-required' => 'שעת סיום נדרשת עבור כל חלון משלוח.',
                'minimum-time-required' => 'אנא ציין את זמן ההכנה המינימלי לפני המשלוח.',
                'not-found' => 'That delivery time slot no longer exists.',
                'overlap' => 'This overlaps an existing slot (:start–:end) on the same date.',
                'overlap-short' => 'Overlaps an existing slot.',
                'past-date' => 'The delivery date cannot be in the past.',
                'past-delete' => 'A slot whose delivery date has already passed cannot be deleted.',
                'past-edit' => 'A slot whose delivery date has already passed cannot be edited.',
                'quota-array' => 'מכסות המשלוח חייבות להינתן ברשימה תקפה.',
                'quota-below-booked' => 'Quota cannot be lower than the :booked booking(s) already taken on this slot.',
                'quota-each' => 'כל חלון משלוח חייב להכיל ערך מכסה.',
                'quota-min' => 'המכסה חייבת להיות לפחות 1 עבור כל חלון משלוח.',
                'quota-numeric' => 'ערכי המכסה חייבים להיות מספריים בלבד.',
                'quota-required' => 'מכסת משלוח נדרשת עבור כל חלון זמן.',
                'start-time-array' => 'שעות ההתחלה חייבות להינתן ברשימה תקפה.',
                'start-time-each' => 'אנא ספק שעת התחלה עבור כל חלון משלוח.',
                'start-time-error' => 'שעת ההתחלה צריכה להיות שונה עבור אותו יום משלוח.',
                'start-time-required' => 'שעת התחלה נדרשת עבור כל חלון משלוח.',
                'status-array' => 'סטטוסים חייבים להינתן ברשימה תקפה.',
                'status-each' => 'כל חלון משלוח חייב להכיל סטטוס (פעיל/לא פעיל).',
                'status-required' => 'סטטוס נדרש עבור כל חלון משלוח.',
            ],

            'generator' => [
                'create' => 'Create Slots',
                'date' => 'Delivery Date',
            ],

            'minimum-required-time' => [
                'hint' => 'Applies to every slot. Orders placed fewer than this many days before a delivery date cannot use that slot.',
                'info' => 'הזן מספר ימים, לדוגמה: 5. ו-\\\\\"אפס\\\\\" ייחשב כיום הנוכחי',
                'minimum-time-exception' => 'הזמן המינימלי הנדרש חייב להיות בין 1 ל-7',
                'save' => 'Save',
                'title' => 'מספר הימים המינימלי הנדרש לעיבוד הזמנה למשלוח',
            ],
        ],

        'emails' => [
            'dear' => 'יקר/ה :admin_name',

            'orders' => [
                'billing-address' => 'כתובת לחיוב',
                'carrier' => 'מוביל',
                'contact' => 'צור קשר',
                'discount' => 'הנחה',
                'excl-tax' => 'לא כולל מס: ',
                'grand-total' => 'סה\\\\\"כ כללי',
                'name' => 'שם',
                'payment' => 'תשלום',
                'price' => 'מחיר',
                'qty' => 'כמות',
                'shipping' => 'משלוח',
                'shipping-address' => 'כתובת משלוח',
                'shipping-handling' => 'דמי משלוח',
                'shipping-handling-excl-tax' => 'דמי משלוח (לא כולל מס)',
                'shipping-handling-incl-tax' => 'דמי משלוח (כולל מס)',
                'sku' => 'מק\\\\\"ט',
                'subtotal' => 'סיכום ביניים',
                'subtotal-excl-tax' => 'סיכום ביניים (לא כולל מס)',
                'subtotal-incl-tax' => 'סיכום ביניים (כולל מס)',
                'tax' => 'מס',
                'tracking-number' => 'מספר מעקב: :tracking_number',

                'canceled' => [
                    'greeting' => 'ביטלת את ההזמנה :order_id שבוצעה בתאריך :created_at',
                    'subject' => 'ביטול הזמנה חדשה',
                    'summary' => 'סיכום ההזמנה',
                    'title' => 'ההזמנה בוטלה!',
                ],

                'created' => [
                    'greeting' => 'יש לך הזמנה חדשה :order_id שבוצעה בתאריך :created_at',
                    'subject' => 'אישור הזמנה חדשה',
                    'summary' => 'סיכום ההזמנה',
                    'title' => 'אישור הזמנה!',
                ],

                'inventory-source' => [
                    'greeting' => 'שלחת את ההזמנה :order_id שבוצעה בתאריך :created_at',
                    'subject' => 'אישור משלוח חדש',
                    'summary' => 'סיכום המשלוח',
                    'title' => 'ההזמנה נשלחה!',
                ],

                'invoiced' => [
                    'greeting' => 'החשבונית שלך #:invoice_id עבור הזמנה :order_id נוצרה בתאריך :created_at',
                    'subject' => 'אישור חשבונית חדשה',
                    'summary' => 'סיכום החשבונית',
                    'title' => 'אישור חשבונית!',
                ],

                'refunded' => [
                    'greeting' => 'החזרת כסף עבור ההזמנה :order_id שבוצעה בתאריך :created_at',
                    'subject' => 'אישור החזר כספי חדש',
                    'summary' => 'סיכום ההחזר',
                    'title' => 'ההזמנה הוחזרה!',
                ],

                'shipped' => [
                    'greeting' => 'שלחת את ההזמנה :order_id שבוצעה בתאריך :created_at',
                    'subject' => 'אישור משלוח חדש',
                    'summary' => 'סיכום המשלוח',
                    'title' => 'ההזמנה נשלחה!',
                ],
            ],
        ],

        'system' => [
            'display-time-format' => 'פורמט תצוגת זמן',
            'display-total-days' => 'הצג סה\\\\\"כ ימים',
            'enable' => 'הפעל',
            'error-message' => 'הודעת שגיאה',
            'minimum-time' => 'זמן מינימלי נדרש לעיבוד הזמנה',
            'success-message' => ':name נשמר בהצלחה.',
            'total-days-info' => 'הזן מספר ימים, לדוגמה: 7',

            'delivery-time-setting' => [
                'info' => 'חלון זמן המשלוח מאפשר ללקוחות לבחור את חלונות הזמן המועדפים עליהם למשלוח או שירותים בהתבסס על זמינותם או נוחותם.',
                'title' => 'הגדרות זמן משלוח',
            ],

            'delivery-time-slot' => [
                'info' => 'חלון זמן למשלוח.',
                'title' => 'חלון זמן למשלוח',
            ],

            'setting' => [
                'info' => 'הגדר הגדרות תצורה והודעות שגיאה עבור מודול חלון זמן המשלוח.',
                'title' => 'הגדרות',
            ],
        ],

        'zipcode' => [
            'back-btn' => 'חזור',
            'create-success' => 'מיקוד נוצר בהצלחה.',
            'delete-success' => 'מיקוד נמחק בהצלחה.',
            'update-success' => 'מיקוד עודכן בהצלחה.',

            'create' => [
                'save-btn' => 'שמור מיקוד',
                'success' => 'מיקוד לחלון זמן משלוח נוצר בהצלחה.',
                'title' => 'צור מיקוד לחלון זמן משלוח',
                'zip-from' => 'מיקוד מ-',
                'zip-to' => 'מיקוד עד-',

                'status' => [
                    'title' => 'סטטוס',

                    'options' => [
                        'active' => 'פעיל',
                        'inactive' => 'לא פעיל',
                    ],
                ],
            ],

            'edit' => [
                'save-btn' => 'עדכן מיקוד',
                'title' => 'ערוך מיקוד',
                'update-success' => 'מיקוד עודכן בהצלחה.',
                'zip-from' => 'מיקוד מ-',
                'zip-to' => 'מיקוד עד-',

                'status' => [
                    'title' => 'סטטוס',

                    'options' => [
                        'active' => 'פעיל',
                        'inactive' => 'לא פעיל',
                    ],
                ],
            ],

            'index' => [
                'create-btn' => 'צור חדש',
                'title' => 'מיקודים',

                'datagrid' => [
                    'delete' => 'מחק',
                    'edit' => 'ערוך',
                    'id' => 'מזהה',
                    'zip-from' => 'מיקוד מ-',
                    'zip-to' => 'מיקוד עד-',

                    'status' => [
                        'title' => 'סטטוס',

                        'options' => [
                            'active' => 'פעיל',
                            'inactive' => 'לא פעיל',
                        ],
                    ],
                ],
            ],
        ],
    ],

    'shop' => [
        'no-slots' => 'Delivery is not available for this zip code.',
        'tracking-number' => 'מספר מעקב',

        'checkout' => [
            'admin' => 'מנהל',
            'choose-date' => 'Choose a date',
            'choose-time' => 'Choose a time',
            'date-day' => 'יום/תאריך',
            'full' => 'Full',
            'message' => 'אין חלונות זמן זמינים.',
            'no-times' => 'No delivery windows left on this date.',
            'select-slot' => 'Please select a delivery slot to continue.',
            'selected' => 'Selected:',
            'seller' => 'מוכר',
            'shipping-method-required' => 'שדה \\\\\"שיטת משלוח\\\\\" נדרש.',
            'slots-left' => 'left',
            'time' => 'זמן',
            'time-slots' => 'חלונות זמן למשלוח',
        ],

        'customers' => [
            'account' => [
                'orders' => [
                    'delivery-date-day' => 'תאריך/יום משלוח',
                    'delivery-time' => 'זמן משלוח',
                ],
            ],
        ],

        'delivery-time-slot' => [
            'delivery-time-configuration' => 'הגדרת זמן משלוח',
            'save-btn' => 'שמור',
            'title' => 'חלון זמן למשלוח',
        ],

        'emails' => [
            'dear' => 'יקר/ה :customer_name',

            'customer' => [
                'time-slots' => 'חלונות זמן',
            ],

            'orders' => [
                'billing-address' => 'כתובת לחיוב',
                'carrier' => 'מוביל',
                'contact' => 'צור קשר',
                'delivery-time-slot' => 'חלון זמן למשלוח',
                'delivery-time-slot-details' => ':date - :start עד :end (:day)',
                'discount' => 'הנחה',
                'excl-tax' => 'לא כולל מס: ',
                'grand-total' => 'סה\\\\\"כ כללי',
                'name' => 'שם',
                'payment' => 'תשלום',
                'price' => 'מחיר',
                'qty' => 'כמות',
                'shipping' => 'משלוח',
                'shipping-address' => 'כתובת משלוח',
                'shipping-handling' => 'דמי משלוח',
                'shipping-handling-excl-tax' => 'דמי משלוח (לא כולל מס)',
                'shipping-handling-incl-tax' => 'דמי משלוח (כולל מס)',
                'sku' => 'מק\\\\\"ט',
                'subtotal' => 'סיכום ביניים',
                'subtotal-excl-tax' => 'סיכום ביניים (לא כולל מס)',
                'subtotal-incl-tax' => 'סיכום ביניים (כולל מס)',
                'tax' => 'מס',
                'tracking-number' => 'מספר מעקב: :tracking_number',

                'canceled' => [
                    'greeting' => 'הזמנתך :order_id שבוצעה בתאריך :created_at בוטלה',
                    'subject' => 'ביטול הזמנה חדשה',
                    'summary' => 'סיכום ההזמנה',
                    'title' => 'ההזמנה בוטלה!',
                ],

                'commented' => [
                    'subject' => 'תגובה חדשה נוספה',
                    'title' => 'תגובה חדשה נוספה להזמנתך :order_id שבוצעה בתאריך :created_at',
                ],

                'created' => [
                    'greeting' => 'תודה על הזמנתך :order_id שבוצעה בתאריך :created_at',
                    'subject' => 'אישור הזמנה חדשה',
                    'summary' => 'סיכום ההזמנה',
                    'title' => 'אישור הזמנה!',
                ],

                'invoiced' => [
                    'greeting' => 'החשבונית שלך #:invoice_id עבור הזמנה :order_id נוצרה בתאריך :created_at',
                    'subject' => 'אישור חשבונית חדשה',
                    'summary' => 'סיכום החשבונית',
                    'title' => 'אישור חשבונית!',
                ],

                'refunded' => [
                    'greeting' => 'החזר כספי הופעל עבור ההזמנה :order_id שבוצעה בתאריך :created_at',
                    'subject' => 'אישור החזר כספי חדש',
                    'summary' => 'סיכום ההחזר',
                    'title' => 'ההזמנה הוחזרה!',
                ],

                'shipped' => [
                    'greeting' => 'הזמנתך :order_id שבוצעה בתאריך :created_at נשלחה',
                    'subject' => 'אישור משלוח חדש',
                    'summary' => 'סיכום המשלוח',
                    'title' => 'ההזמנה נשלחה!',
                ],
            ],
        ],

        'product' => [
            'delivery' => [
                'available-slots' => 'חלונות זמן משלוח זמינים',
                'check-availability' => 'בדוק זמינות',
                'checking' => 'בודק...',
                'date-day' => 'תאריך',
                'delivery-slot-check' => 'בדיקת זמינות משלוח',
                'enter-zipcode' => 'הזן את המיקוד שלך',
                'loading-slots' => 'טוען חלונות זמן משלוח זמינים...',
                'no-slots' => 'אין חלונות זמן משלוח זמינים לאזור זה.',
                'time-slots' => 'חלונות זמן זמינים',
                'title' => 'חלונות זמן למשלוח',
                'zipcode-placeholder' => 'לדוגמה: 123456',
            ],
        ],
    ],
];
