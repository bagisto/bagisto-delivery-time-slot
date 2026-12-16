<?php

return [
    'admin' => [
        'acl' => [
            'create' => 'يخلق',
            'delete' => 'حذف',
            'edit' => 'تعديل',
            'index' => 'يخلق',
            'manage' => 'Create & Edit',
            'settings' => 'الإعدادات',
            'view' => 'عرض',
        ],

        'datagrid' => [
            'action' => 'الإجراءات',
            'allowed-orders' => 'الطلبات المسموح بها',
            'billed-to' => 'تمت الفوترة إلى',
            'customer-name' => 'اسم العميل',
            'delivery-date' => 'تاريخ التسليم',
            'delivery-day' => 'يوم التسليم',
            'delivery-orders' => 'طلبات التسليم',
            'delivery-time-from' => 'وقت التسليم من',
            'delivery-time-slots' => 'فترات التسليم',
            'delivery-time-to' => 'وقت التسليم إلى',
            'end-time' => 'وقت الانتهاء',
            'guest' => 'زائر',
            'order' => 'رقم الطلب',
            'order-id' => 'معرف الطلب',
            'per-page' => 'لكل صفحة',
            'select-action' => 'اختر الإجراء',
            'seller-name' => 'اسم البائع',
            'shipped-to' => 'تم الشحن إلى',
            'start-time' => 'وقت البدء',

            'status' => [
                'canceled' => 'تم الإلغاء',
                'closed' => 'مغلق',
                'completed' => 'تم الانتهاء',
                'fraud' => 'احتيال',
                'pending' => 'قيد الانتظار',
                'pending-payment' => 'قيد الدفع',
                'processing' => 'جاري المعالجة',
                'title' => 'الحالة',
            ],
        ],

        'delivery-time-slot' => [
            'action' => 'الإجراء',
            'activate' => 'Activate',
            'active' => 'Active',
            'add-slot' => 'Add Slot',
            'admin-delivery-time-slots' => 'فترات التسليم للمسؤول',
            'back-btn' => 'رجوع',
            'booked-locked' => 'Has bookings — deactivate instead of deleting',
            'booked-of' => ':booked of :quota booked',
            'cancel' => 'Cancel',
            'create-error' => 'يرجى إنشاء فترات التسليم قبل الحذف.',
            'create-failed' => 'لم يتم إنشاء فترات التسليم. يرجى ملء جميع الحقول.',
            'create-success' => 'تم إنشاء فترات التسليم بنجاح.',
            'date' => 'Date',
            'day' => 'اليوم',
            'day-saved' => 'تم حفظ يوم التوصيل. أضف فتراته الزمنية أدناه.',
            'deactivate' => 'Deactivate',
            'delete-confirm' => 'هل أنت متأكد أنك تريد حذف هذه الفترة؟',
            'delete-failed' => 'لم يتم حذف فترات التسليم.',
            'delete-success' => 'تم حذف فترات التسليم بنجاح.',
            'delivery-date-day' => 'تاريخ/يوم التسليم',
            'delivery-date-error' => 'التاريخ واليوم غير متطابقين',
            'delivery-orders' => 'طلبات التسليم',
            'delivery-slots' => 'فترات التسليم',
            'delivery-time' => 'وقت التسليم',
            'delivery-time-slots' => 'فترات التسليم',
            'disable' => 'تعطيل',
            'edit' => 'Edit',
            'enable' => 'تفعيل',
            'end-time' => 'وقت الانتهاء',
            'end-time-exception' => '*يجب أن يكون وقت الانتهاء أكبر من وقت البدء',
            'from' => 'From',
            'full' => 'Full',
            'general' => 'عام',
            'inactive' => 'Inactive',
            'minimum-time-updated' => 'Minimum required time updated for all slots.',
            'no-capacity' => 'No capacity — not bookable',
            'no-slots' => 'No delivery time slots have been created yet.',
            'past' => 'Past',
            'past-locked' => 'Past dates are locked and cannot be edited.',
            'quota' => 'Quota',
            'quota-hint' => 'Leave blank for 0. A slot with a quota of 0 accepts no bookings.',
            'quota-placeholder' => 'Quota',
            'quotas' => 'الحصص',
            'save-btn' => 'حفظ الفترات',
            'save-row' => 'Save',
            'saving' => 'Saving…',
            'select-date' => 'اختر التاريخ',
            'selected-count' => ':count selected',
            'settings' => 'الإعدادات',
            'slot-count' => ':count slot(s)',
            'start-time' => 'وقت البدء',
            'start-time-exception' => '*يجب أن يكون وقت البدء أقل من وقت الانتهاء',
            'status' => 'الحالة',
            'status-updated' => 'Status updated for :count slot(s).',
            'time-slots' => 'الفترات الزمنية',
            'title' => 'فترة التسليم',
            'to' => 'To',
            'today' => 'Today',
            'unsaved' => 'Unsaved',
            'update-success' => 'Delivery time slot updated successfully.',

            'btn' => [
                'add-time-slot' => 'إضافة فترة',
                'delete' => 'حذف',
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
                'booked' => 'الحجوزات',
                'slots' => 'الفترات',
            ],

            'days' => [
                'friday' => 'الجمعة',
                'monday' => 'الاثنين',
                'saturday' => 'السبت',
                'sunday' => 'الأحد',
                'thursday' => 'الخميس',
                'tuesday' => 'الثلاثاء',
                'wednesday' => 'الأربعاء',
            ],

            'errors' => [
                'already-created' => 'تم إنشاء فترة التسليم مسبقًا.',
                'booked-delete' => 'A slot that already has bookings cannot be deleted. Set it to Inactive instead so it stops being offered at checkout.',
                'date-booked' => 'This day has bookings, so its date cannot be changed. Customers have already chosen it at checkout.',
                'date-taken' => 'Slots already exist on :date. Open that day to add slots to it.',
                'delivery-date-array' => 'يجب تقديم تواريخ التسليم في قائمة صحيحة.',
                'delivery-date-each' => 'كل إدخال لتاريخ التسليم مطلوب.',
                'delivery-date-required' => 'يجب اختيار تاريخ تسليم واحد على الأقل.',
                'delivery-day-array' => 'يجب تقديم أيام التسليم في قائمة صحيحة.',
                'delivery-day-each' => 'كل إدخال ليوم التسليم مطلوب.',
                'delivery-day-required' => 'يجب اختيار يوم تسليم واحد على الأقل.',
                'end-time-array' => 'يجب تقديم أوقات الانتهاء في قائمة صحيحة.',
                'end-time-each' => 'يرجى تقديم وقت الانتهاء لكل فترة تسليم.',
                'end-time-required' => 'وقت الانتهاء مطلوب لكل فترة تسليم.',
                'minimum-time-required' => 'يرجى تحديد الحد الأدنى من وقت التحضير قبل التسليم.',
                'not-found' => 'That delivery time slot no longer exists.',
                'overlap' => 'This overlaps an existing slot (:start–:end) on the same date.',
                'overlap-short' => 'Overlaps an existing slot.',
                'past-date' => 'The delivery date cannot be in the past.',
                'past-delete' => 'A slot whose delivery date has already passed cannot be deleted.',
                'past-edit' => 'A slot whose delivery date has already passed cannot be edited.',
                'quota-array' => 'يجب تقديم الحصص في قائمة صحيحة.',
                'quota-below-booked' => 'Quota cannot be lower than the :booked booking(s) already taken on this slot.',
                'quota-each' => 'يجب أن تحتوي كل فترة تسليم على قيمة حصة.',
                'quota-min' => 'يجب أن تكون الحصة على الأقل 1 لكل فترة تسليم.',
                'quota-numeric' => 'يجب أن تكون قيم الحصص أرقامًا فقط.',
                'quota-required' => 'حصة التسليم مطلوبة لكل فترة زمنية.',
                'start-time-array' => 'يجب تقديم أوقات البدء في قائمة صحيحة.',
                'start-time-each' => 'يرجى تقديم وقت البدء لكل فترة تسليم.',
                'start-time-error' => 'يجب أن يكون وقت البدء مختلفًا لنفس يوم التسليم.',
                'start-time-required' => 'وقت البدء مطلوب لكل فترة تسليم.',
                'status-array' => 'يجب تقديم الحالات في قائمة صحيحة.',
                'status-each' => 'يجب أن تحتوي كل فترة تسليم على حالة (نشط/غير نشط).',
                'status-required' => 'الحالة مطلوبة لكل فترة تسليم.',
            ],

            'generator' => [
                'create' => 'Create Slots',
                'date' => 'Delivery Date',
            ],

            'minimum-required-time' => [
                'hint' => 'Applies to every slot. Orders placed fewer than this many days before a delivery date cannot use that slot.',
                'info' => 'أدخل عدد الأيام، مثال: 5. و\\\\\"صفر\\\\\" يعتبر اليوم الحالي',
                'minimum-time-exception' => 'يجب أن يكون الحد الأدنى بين 1 و7',
                'save' => 'Save',
                'title' => 'الحد الأدنى من الأيام المطلوبة لمعالجة الشحنة',
            ],
        ],

        'emails' => [
            'dear' => 'عزيزي :admin_name',

            'orders' => [
                'billing-address' => 'عنوان الفاتورة',
                'carrier' => 'شركة الشحن',
                'contact' => 'الاتصال',
                'discount' => 'خصم',
                'excl-tax' => 'بدون ضريبة: ',
                'grand-total' => 'المجموع الكلي',
                'name' => 'الاسم',
                'payment' => 'الدفع',
                'price' => 'السعر',
                'qty' => 'الكمية',
                'shipping' => 'الشحن',
                'shipping-address' => 'عنوان الشحن',
                'shipping-handling' => 'مصاريف الشحن',
                'shipping-handling-excl-tax' => 'مصاريف الشحن (بدون ضريبة)',
                'shipping-handling-incl-tax' => 'مصاريف الشحن (مع الضريبة)',
                'sku' => 'رمز المنتج',
                'subtotal' => 'المجموع الفرعي',
                'subtotal-excl-tax' => 'المجموع الفرعي (بدون ضريبة)',
                'subtotal-incl-tax' => 'المجموع الفرعي (مع الضريبة)',
                'tax' => 'الضريبة',
                'tracking-number' => 'رقم التتبع : :tracking_number',

                'canceled' => [
                    'greeting' => 'لقد قمت بإلغاء الطلب :order_id في :created_at',
                    'subject' => 'تم إلغاء الطلب',
                    'summary' => 'ملخص الطلب',
                    'title' => 'تم إلغاء الطلب!',
                ],

                'created' => [
                    'greeting' => 'لديك طلب جديد :order_id في :created_at',
                    'subject' => 'تأكيد طلب جديد',
                    'summary' => 'ملخص الطلب',
                    'title' => 'تأكيد الطلب!',
                ],

                'inventory-source' => [
                    'greeting' => 'لقد قمت بشحن الطلب :order_id في :created_at',
                    'subject' => 'تأكيد شحنة جديدة',
                    'summary' => 'ملخص الشحنة',
                    'title' => 'تم شحن الطلب!',
                ],

                'invoiced' => [
                    'greeting' => 'فاتورتك #:invoice_id للطلب :order_id تم إنشاؤها في :created_at',
                    'subject' => 'تأكيد فاتورة جديدة',
                    'summary' => 'ملخص الفاتورة',
                    'title' => 'تأكيد الفاتورة!',
                ],

                'refunded' => [
                    'greeting' => 'لقد قمت باسترداد الطلب :order_id في :created_at',
                    'subject' => 'تأكيد استرداد جديد',
                    'summary' => 'ملخص الاسترداد',
                    'title' => 'تم استرداد الطلب!',
                ],

                'shipped' => [
                    'greeting' => 'لقد قمت بشحن الطلب :order_id في :created_at',
                    'subject' => 'تأكيد شحنة جديدة',
                    'summary' => 'ملخص الشحنة',
                    'title' => 'تم شحن الطلب!',
                ],
            ],
        ],

        'system' => [
            'display-time-format' => 'عرض تنسيق الوقت',
            'display-total-days' => 'عرض إجمالي الأيام',
            'enable' => 'تفعيل',
            'error-message' => 'رسالة الخطأ',
            'minimum-time' => 'الحد الأدنى من الوقت المطلوب في معالجة الطلب',
            'success-message' => ':name تم الحفظ بنجاح.',
            'total-days-info' => 'أدخل عدد الأيام، مثال: 7',

            'delivery-time-setting' => [
                'info' => 'تسمح فترة الوقت للعملاء باختيار الفترات الزمنية المفضلة لديهم للتسليم أو الخدمات بناءً على توفرهم أو راحتهم.',
                'title' => 'إعداد وقت التسليم',
            ],

            'delivery-time-slot' => [
                'info' => 'فترة التسليم.',
                'title' => 'فترة التسليم',
            ],

            'setting' => [
                'info' => 'قم بتعيين إعدادات التكوين ورسائل الخطأ لوحدة فترة التسليم.',
                'title' => 'الإعدادات',
            ],
        ],

        'zipcode' => [
            'back-btn' => 'عودة',
            'create-success' => 'تم إنشاء الرمز البريدي بنجاح.',
            'delete-success' => 'تم حذف الرمز البريدي بنجاح.',
            'update-success' => 'تم تحديث الرمز البريدي بنجاح.',

            'create' => [
                'save-btn' => 'حفظ الرمز البريدي',
                'success' => 'تم إنشاء الرمز البريدي بنجاح.',
                'title' => 'إنشاء رمز بريدي لفترة التسليم',
                'zip-from' => 'من الرمز البريدي',
                'zip-to' => 'إلى الرمز البريدي',

                'status' => [
                    'title' => 'الحالة',

                    'options' => [
                        'active' => 'نشط',
                        'inactive' => 'غير نشط',
                    ],
                ],
            ],

            'edit' => [
                'save-btn' => 'تحديث الرمز البريدي',
                'title' => 'تعديل الرمز البريدي',
                'update-success' => 'تم تحديث الرمز البريدي بنجاح.',
                'zip-from' => 'من الرمز البريدي',
                'zip-to' => 'إلى الرمز البريدي',

                'status' => [
                    'title' => 'الحالة',

                    'options' => [
                        'active' => 'نشط',
                        'inactive' => 'غير نشط',
                    ],
                ],
            ],

            'index' => [
                'create-btn' => 'إنشاء جديد',
                'title' => 'الرموز البريدية',

                'datagrid' => [
                    'delete' => 'حذف',
                    'edit' => 'تعديل',
                    'id' => 'المعرف',
                    'zip-from' => 'من الرمز البريدي',
                    'zip-to' => 'إلى الرمز البريدي',

                    'status' => [
                        'title' => 'الحالة',

                        'options' => [
                            'active' => 'نشط',
                            'inactive' => 'غير نشط',
                        ],
                    ],
                ],
            ],
        ],
    ],

    'shop' => [
        'no-slots' => 'Delivery is not available for this zip code.',
        'tracking-number' => 'رقم التتبع',

        'checkout' => [
            'admin' => 'المسؤول',
            'choose-date' => 'Choose a date',
            'choose-time' => 'Choose a time',
            'date-day' => 'اليوم/التاريخ',
            'full' => 'Full',
            'message' => 'لا توجد فترة زمنية متاحة.',
            'no-times' => 'No delivery windows left on this date.',
            'select-slot' => 'Please select a delivery slot to continue.',
            'selected' => 'Selected:',
            'seller' => 'البائع',
            'shipping-method-required' => 'حقل \\\\\"طريقة الشحن\\\\\" مطلوب.',
            'slots-left' => 'left',
            'time' => 'الوقت',
            'time-slots' => 'فترات التسليم',
        ],

        'customers' => [
            'account' => [
                'orders' => [
                    'delivery-date-day' => 'تاريخ/يوم التسليم',
                    'delivery-time' => 'وقت التسليم',
                ],
            ],
        ],

        'delivery-time-slot' => [
            'delivery-time-configuration' => 'إعدادات وقت التسليم',
            'save-btn' => 'حفظ',
            'title' => 'فترة تسليم',
        ],

        'emails' => [
            'dear' => 'عزيزي :customer_name',

            'customer' => [
                'time-slots' => 'فترات الوقت',
            ],

            'orders' => [
                'billing-address' => 'عنوان الفاتورة',
                'carrier' => 'شركة الشحن',
                'contact' => 'الاتصال',
                'delivery-time-slot' => 'فترة التسليم',
                'delivery-time-slot-details' => ':date - :start إلى :end (:day)',
                'discount' => 'خصم',
                'excl-tax' => 'بدون ضريبة: ',
                'grand-total' => 'المجموع الكلي',
                'name' => 'الاسم',
                'payment' => 'الدفع',
                'price' => 'السعر',
                'qty' => 'الكمية',
                'shipping' => 'الشحن',
                'shipping-address' => 'عنوان الشحن',
                'shipping-handling' => 'مصاريف الشحن',
                'shipping-handling-excl-tax' => 'مصاريف الشحن (بدون ضريبة)',
                'shipping-handling-incl-tax' => 'مصاريف الشحن (مع الضريبة)',
                'sku' => 'رمز المنتج',
                'subtotal' => 'المجموع الفرعي',
                'subtotal-excl-tax' => 'المجموع الفرعي (بدون ضريبة)',
                'subtotal-incl-tax' => 'المجموع الفرعي (مع الضريبة)',
                'tax' => 'الضريبة',
                'tracking-number' => 'رقم التتبع : :tracking_number',

                'canceled' => [
                    'greeting' => 'تم إلغاء طلبك :order_id في :created_at',
                    'subject' => 'تم إلغاء الطلب',
                    'summary' => 'ملخص الطلب',
                    'title' => 'تم إلغاء الطلب!',
                ],

                'commented' => [
                    'subject' => 'تمت إضافة تعليق جديد',
                    'title' => 'تمت إضافة تعليق جديد على طلبك :order_id في :created_at',
                ],

                'created' => [
                    'greeting' => 'شكرًا لطلبك :order_id في :created_at',
                    'subject' => 'تأكيد طلب جديد',
                    'summary' => 'ملخص الطلب',
                    'title' => 'تأكيد الطلب!',
                ],

                'invoiced' => [
                    'greeting' => 'فاتورتك #:invoice_id للطلب :order_id تم إنشاؤها في :created_at',
                    'subject' => 'تأكيد فاتورة جديدة',
                    'summary' => 'ملخص الفاتورة',
                    'title' => 'تأكيد الفاتورة!',
                ],

                'refunded' => [
                    'greeting' => 'تم بدء استرداد للطلب :order_id في :created_at',
                    'subject' => 'تأكيد استرداد جديد',
                    'summary' => 'ملخص الاسترداد',
                    'title' => 'تم استرداد الطلب!',
                ],

                'shipped' => [
                    'greeting' => 'تم شحن طلبك :order_id في :created_at',
                    'subject' => 'تأكيد شحنة جديدة',
                    'summary' => 'ملخص الشحنة',
                    'title' => 'تم شحن الطلب!',
                ],
            ],
        ],

        'product' => [
            'delivery' => [
                'available-slots' => 'فترات التسليم المتاحة',
                'check-availability' => 'تحقق من التوفر',
                'checking' => 'جارٍ التحقق...',
                'date-day' => 'التاريخ',
                'delivery-slot-check' => 'تحقق من توفر التسليم',
                'enter-zipcode' => 'أدخل الرمز البريدي',
                'loading-slots' => 'جارٍ تحميل فترات التسليم المتاحة...',
                'no-slots' => 'لا توجد فترات تسليم متاحة لهذه المنطقة.',
                'time-slots' => 'فترات الوقت المتاحة',
                'title' => 'فترات التسليم',
                'zipcode-placeholder' => 'مثال: 123456',
            ],
        ],
    ],
];
