<?php

return [
    'admin' => [
        'acl' => [
            'create' => 'ایجاد',
            'delete' => 'حذف',
            'edit' => 'ویرایش',
            'index' => 'ایجاد',
            'manage' => 'Create & Edit',
            'settings' => 'تنظیمات',
            'view' => 'مشاهده',
        ],

        'datagrid' => [
            'action' => 'اقدامات',
            'allowed-orders' => 'سفارش‌های مجاز',
            'billed-to' => 'صورت‌حساب به',
            'customer-name' => 'نام مشتری',
            'delivery-date' => 'تاریخ تحویل',
            'delivery-day' => 'روز تحویل',
            'delivery-orders' => 'سفارش‌های تحویل',
            'delivery-time-from' => 'زمان تحویل از',
            'delivery-time-slots' => 'بازه‌های زمانی تحویل',
            'delivery-time-to' => 'زمان تحویل تا',
            'end-time' => 'زمان پایان',
            'guest' => 'مهمان',
            'order' => 'سفارش#',
            'order-id' => 'شناسه سفارش',
            'per-page' => 'برای هر صفحه',
            'select-action' => 'انتخاب عملیات',
            'seller-name' => 'نام فروشنده',
            'shipped-to' => 'ارسال به',
            'start-time' => 'زمان شروع',

            'status' => [
                'canceled' => 'لغو شده',
                'closed' => 'بسته شده',
                'completed' => 'تکمیل شده',
                'fraud' => 'تقلب',
                'pending' => 'در انتظار',
                'pending-payment' => 'در انتظار پرداخت',
                'processing' => 'در حال پردازش',
                'title' => 'وضعیت',
            ],
        ],

        'delivery-time-slot' => [
            'action' => 'اقدام',
            'activate' => 'Activate',
            'active' => 'Active',
            'add-slot' => 'Add Slot',
            'admin-delivery-time-slots' => 'بازه‌های زمانی تحویل مدیر',
            'back-btn' => 'بازگشت',
            'booked-locked' => 'Has bookings — deactivate instead of deleting',
            'booked-of' => ':booked of :quota booked',
            'cancel' => 'Cancel',
            'create-error' => 'لطفاً قبل از حذف، بازه‌های زمانی تحویل را ایجاد کنید.',
            'create-failed' => 'بازه‌های زمانی تحویل ایجاد نشد. لطفاً تمام فیلدها را پر کنید.',
            'create-success' => 'بازه‌های زمانی تحویل با موفقیت ایجاد شد.',
            'date' => 'Date',
            'day' => 'روز',
            'day-saved' => 'روز تحویل ذخیره شد. بازه‌های زمانی آن را در زیر اضافه کنید.',
            'deactivate' => 'Deactivate',
            'delete-confirm' => 'آیا مطمئن هستید که می‌خواهید این بازه را حذف کنید؟',
            'delete-failed' => 'بازه‌های زمانی تحویل حذف نشد.',
            'delete-success' => 'بازه‌های زمانی تحویل با موفقیت حذف شد.',
            'delivery-date-day' => 'تاریخ/روز تحویل',
            'delivery-date-error' => 'تاریخ و روز مطابقت ندارند',
            'delivery-orders' => 'سفارش‌های تحویل',
            'delivery-slots' => 'بازه‌های تحویل',
            'delivery-time' => 'زمان تحویل',
            'delivery-time-slots' => 'بازه‌های زمانی تحویل',
            'disable' => 'غیرفعال',
            'edit' => 'Edit',
            'enable' => 'فعال',
            'end-time' => 'زمان پایان',
            'end-time-exception' => '*زمان پایان باید بزرگ‌تر از زمان شروع باشد',
            'from' => 'From',
            'full' => 'Full',
            'general' => 'عمومی',
            'inactive' => 'Inactive',
            'minimum-time-updated' => 'Minimum required time updated for all slots.',
            'no-capacity' => 'No capacity — not bookable',
            'no-slots' => 'No delivery time slots have been created yet.',
            'past' => 'Past',
            'past-locked' => 'Past dates are locked and cannot be edited.',
            'quota' => 'Quota',
            'quota-hint' => 'Leave blank for 0. A slot with a quota of 0 accepts no bookings.',
            'quota-placeholder' => 'Quota',
            'quotas' => 'سهمیه‌ها',
            'save-btn' => 'ذخیره بازه‌های زمانی',
            'save-row' => 'Save',
            'saving' => 'Saving…',
            'select-date' => 'انتخاب تاریخ',
            'selected-count' => ':count selected',
            'settings' => 'تنظیمات',
            'slot-count' => ':count slot(s)',
            'start-time' => 'زمان شروع',
            'start-time-exception' => '*زمان شروع باید کمتر از زمان پایان باشد',
            'status' => 'وضعیت',
            'status-updated' => 'Status updated for :count slot(s).',
            'time-slots' => 'بازه‌های زمانی',
            'title' => 'بازه زمانی تحویل',
            'to' => 'To',
            'today' => 'Today',
            'unsaved' => 'Unsaved',
            'update-success' => 'Delivery time slot updated successfully.',

            'btn' => [
                'add-time-slot' => 'افزودن بازه زمانی',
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
                'booked' => 'رزروها',
                'slots' => 'بازه‌ها',
            ],

            'days' => [
                'friday' => 'جمعه',
                'monday' => 'دوشنبه',
                'saturday' => 'شنبه',
                'sunday' => 'یکشنبه',
                'thursday' => 'پنج‌شنبه',
                'tuesday' => 'سه‌شنبه',
                'wednesday' => 'چهارشنبه',
            ],

            'errors' => [
                'already-created' => 'بازه زمانی تحویل قبلاً ایجاد شده است.',
                'booked-delete' => 'A slot that already has bookings cannot be deleted. Set it to Inactive instead so it stops being offered at checkout.',
                'date-booked' => 'This day has bookings, so its date cannot be changed. Customers have already chosen it at checkout.',
                'date-taken' => 'Slots already exist on :date. Open that day to add slots to it.',
                'delivery-date-array' => 'تاریخ‌های تحویل باید در یک لیست معتبر ارائه شوند.',
                'delivery-date-each' => 'هر ورودی تاریخ تحویل الزامی است.',
                'delivery-date-required' => 'حداقل یک تاریخ تحویل باید انتخاب شود.',
                'delivery-day-array' => 'روزهای تحویل باید در یک لیست معتبر ارائه شوند.',
                'delivery-day-each' => 'هر ورودی روز تحویل الزامی است.',
                'delivery-day-required' => 'حداقل یک روز تحویل باید انتخاب شود.',
                'end-time-array' => 'زمان‌های پایان باید در یک لیست معتبر ارائه شوند.',
                'end-time-each' => 'لطفاً زمان پایان را برای هر بازه تحویل ارائه دهید.',
                'end-time-required' => 'زمان پایان برای هر بازه تحویل الزامی است.',
                'minimum-time-required' => 'لطفاً حداقل زمان آماده‌سازی قبل از تحویل را مشخص کنید.',
                'not-found' => 'That delivery time slot no longer exists.',
                'overlap' => 'This overlaps an existing slot (:start–:end) on the same date.',
                'overlap-short' => 'Overlaps an existing slot.',
                'past-date' => 'The delivery date cannot be in the past.',
                'past-delete' => 'A slot whose delivery date has already passed cannot be deleted.',
                'past-edit' => 'A slot whose delivery date has already passed cannot be edited.',
                'quota-array' => 'سهمیه‌های تحویل باید در یک لیست معتبر ارائه شوند.',
                'quota-below-booked' => 'Quota cannot be lower than the :booked booking(s) already taken on this slot.',
                'quota-each' => 'هر بازه تحویل باید دارای مقدار سهمیه باشد.',
                'quota-min' => 'سهمیه باید حداقل ۱ برای هر بازه تحویل باشد.',
                'quota-numeric' => 'مقادیر سهمیه باید فقط عددی باشند.',
                'quota-required' => 'سهمیه تحویل برای هر بازه زمانی الزامی است.',
                'start-time-array' => 'زمان‌های شروع باید در یک لیست معتبر ارائه شوند.',
                'start-time-each' => 'لطفاً زمان شروع را برای هر بازه تحویل ارائه دهید.',
                'start-time-error' => 'زمان شروع برای همان روز تحویل باید متفاوت باشد.',
                'start-time-required' => 'زمان شروع برای هر بازه تحویل الزامی است.',
                'status-array' => 'وضعیت‌ها باید در یک لیست معتبر ارائه شوند.',
                'status-each' => 'هر بازه تحویل باید دارای وضعیت (فعال/غیرفعال) باشد.',
                'status-required' => 'وضعیت برای هر بازه تحویل الزامی است.',
            ],

            'generator' => [
                'create' => 'Create Slots',
                'date' => 'Delivery Date',
            ],

            'minimum-required-time' => [
                'hint' => 'Applies to every slot. Orders placed fewer than this many days before a delivery date cannot use that slot.',
                'info' => 'تعداد روزها را وارد کنید، مثال: ۵. و \\\\\"صفر\\\\\" به عنوان روز جاری در نظر گرفته می‌شود',
                'minimum-time-exception' => 'حداقل زمان مورد نیاز باید بین ۱ تا ۷ باشد',
                'save' => 'Save',
                'title' => 'حداقل روزهای مورد نیاز برای پردازش سفارش برای ارسال',
            ],
        ],

        'emails' => [
            'dear' => 'عزیز :admin_name',

            'orders' => [
                'billing-address' => 'آدرس صورت‌حساب',
                'carrier' => 'حامل',
                'contact' => 'تماس',
                'discount' => 'تخفیف',
                'excl-tax' => 'بدون مالیات: ',
                'grand-total' => 'مجموع کل',
                'name' => 'نام',
                'payment' => 'پرداخت',
                'price' => 'قیمت',
                'qty' => 'تعداد',
                'shipping' => 'ارسال',
                'shipping-address' => 'آدرس ارسال',
                'shipping-handling' => 'هزینه ارسال',
                'shipping-handling-excl-tax' => 'هزینه ارسال (بدون مالیات)',
                'shipping-handling-incl-tax' => 'هزینه ارسال (با مالیات)',
                'sku' => 'کد محصول',
                'subtotal' => 'جمع فرعی',
                'subtotal-excl-tax' => 'جمع فرعی (بدون مالیات)',
                'subtotal-incl-tax' => 'جمع فرعی (با مالیات)',
                'tax' => 'مالیات',
                'tracking-number' => 'شماره پیگیری: :tracking_number',

                'canceled' => [
                    'greeting' => 'شما سفارش :order_id ثبت شده در :created_at را لغو کرده‌اید',
                    'subject' => 'لغو سفارش جدید',
                    'summary' => 'خلاصه سفارش',
                    'title' => 'سفارش لغو شد!',
                ],

                'created' => [
                    'greeting' => 'شما یک سفارش جدید دارید :order_id ثبت شده در :created_at',
                    'subject' => 'تأیید سفارش جدید',
                    'summary' => 'خلاصه سفارش',
                    'title' => 'تأیید سفارش!',
                ],

                'inventory-source' => [
                    'greeting' => 'شما سفارش :order_id ثبت شده در :created_at را ارسال کرده‌اید',
                    'subject' => 'تأیید ارسال جدید',
                    'summary' => 'خلاصه ارسال',
                    'title' => 'سفارش ارسال شد!',
                ],

                'invoiced' => [
                    'greeting' => 'فاکتور شما #:invoice_id برای سفارش :order_id ایجاد شده در :created_at',
                    'subject' => 'تأیید فاکتور جدید',
                    'summary' => 'خلاصه فاکتور',
                    'title' => 'تأیید فاکتور!',
                ],

                'refunded' => [
                    'greeting' => 'شما برای سفارش :order_id ثبت شده در :created_at بازپرداخت کرده‌اید',
                    'subject' => 'تأیید بازپرداخت جدید',
                    'summary' => 'خلاصه بازپرداخت',
                    'title' => 'سفارش بازپرداخت شد!',
                ],

                'shipped' => [
                    'greeting' => 'شما سفارش :order_id ثبت شده در :created_at را ارسال کرده‌اید',
                    'subject' => 'تأیید ارسال جدید',
                    'summary' => 'خلاصه ارسال',
                    'title' => 'سفارش ارسال شد!',
                ],
            ],
        ],

        'system' => [
            'display-time-format' => 'فرمت نمایش زمان',
            'display-total-days' => 'نمایش مجموع روزها',
            'enable' => 'فعال',
            'error-message' => 'پیام خطا',
            'minimum-time' => 'حداقل زمان مورد نیاز در فرآیند سفارش',
            'success-message' => ':name با موفقیت ذخیره شد.',
            'total-days-info' => 'تعداد روزها را وارد کنید، مثال: ۷',

            'delivery-time-setting' => [
                'info' => 'بازه زمانی تحویل به مشتریان امکان می‌دهد تا بازه‌های زمانی مورد نظر خود را برای تحویل یا خدمات بر اساس دسترسی یا راحتی خود انتخاب کنند.',
                'title' => 'تنظیمات زمان تحویل',
            ],

            'delivery-time-slot' => [
                'info' => 'بازه زمانی تحویل.',
                'title' => 'بازه زمانی تحویل',
            ],

            'setting' => [
                'info' => 'تنظیم پیکربندی و پیام‌های خطا برای ماژول بازه زمانی تحویل.',
                'title' => 'تنظیمات',
            ],
        ],

        'zipcode' => [
            'back-btn' => 'بازگشت',
            'create-success' => 'کد پستی با موفقیت ایجاد شد.',
            'delete-success' => 'کد پستی با موفقیت حذف شد.',
            'update-success' => 'کد پستی با موفقیت به‌روزرسانی شد.',

            'create' => [
                'save-btn' => 'ذخیره کد پستی',
                'success' => 'کد پستی بازه زمانی تحویل با موفقیت ایجاد شد.',
                'title' => 'ایجاد کد پستی بازه زمانی تحویل',
                'zip-from' => 'کد پستی از',
                'zip-to' => 'کد پستی تا',

                'status' => [
                    'title' => 'وضعیت',

                    'options' => [
                        'active' => 'فعال',
                        'inactive' => 'غیرفعال',
                    ],
                ],
            ],

            'edit' => [
                'save-btn' => 'به‌روزرسانی کد پستی',
                'title' => 'ویرایش کد پستی',
                'update-success' => 'کد پستی با موفقیت به‌روزرسانی شد.',
                'zip-from' => 'کد پستی از',
                'zip-to' => 'کد پستی تا',

                'status' => [
                    'title' => 'وضعیت',

                    'options' => [
                        'active' => 'فعال',
                        'inactive' => 'غیرفعال',
                    ],
                ],
            ],

            'index' => [
                'create-btn' => 'ایجاد جدید',
                'title' => 'کدهای پستی',

                'datagrid' => [
                    'delete' => 'حذف',
                    'edit' => 'ویرایش',
                    'id' => 'شناسه',
                    'zip-from' => 'کد پستی از',
                    'zip-to' => 'کد پستی تا',

                    'status' => [
                        'title' => 'وضعیت',

                        'options' => [
                            'active' => 'فعال',
                            'inactive' => 'غیرفعال',
                        ],
                    ],
                ],
            ],
        ],
    ],

    'shop' => [
        'no-slots' => 'Delivery is not available for this zip code.',
        'tracking-number' => 'شماره پیگیری',

        'checkout' => [
            'admin' => 'مدیر',
            'choose-date' => 'Choose a date',
            'choose-time' => 'Choose a time',
            'date-day' => 'روز/تاریخ',
            'full' => 'Full',
            'message' => 'هیچ بازه زمانی در دسترس نیست.',
            'no-times' => 'No delivery windows left on this date.',
            'select-slot' => 'Please select a delivery slot to continue.',
            'selected' => 'Selected:',
            'seller' => 'فروشنده',
            'shipping-method-required' => 'فیلد \\\\\"روش ارسال\\\\\" الزامی است.',
            'slots-left' => 'left',
            'time' => 'زمان',
            'time-slots' => 'بازه‌های زمانی تحویل',
        ],

        'customers' => [
            'account' => [
                'orders' => [
                    'delivery-date-day' => 'تاریخ/روز تحویل',
                    'delivery-time' => 'زمان تحویل',
                ],
            ],
        ],

        'delivery-time-slot' => [
            'delivery-time-configuration' => 'پیکربندی زمان تحویل',
            'save-btn' => 'ذخیره',
            'title' => 'بازه زمانی تحویل',
        ],

        'emails' => [
            'dear' => 'عزیز :customer_name',

            'customer' => [
                'time-slots' => 'بازه‌های زمانی',
            ],

            'orders' => [
                'billing-address' => 'آدرس صورت‌حساب',
                'carrier' => 'حامل',
                'contact' => 'تماس',
                'delivery-time-slot' => 'بازه زمانی تحویل',
                'delivery-time-slot-details' => ':date - :start تا :end (:day)',
                'discount' => 'تخفیف',
                'excl-tax' => 'بدون مالیات: ',
                'grand-total' => 'مجموع کل',
                'name' => 'نام',
                'payment' => 'پرداخت',
                'price' => 'قیمت',
                'qty' => 'تعداد',
                'shipping' => 'ارسال',
                'shipping-address' => 'آدرس ارسال',
                'shipping-handling' => 'هزینه ارسال',
                'shipping-handling-excl-tax' => 'هزینه ارسال (بدون مالیات)',
                'shipping-handling-incl-tax' => 'هزینه ارسال (با مالیات)',
                'sku' => 'کد محصول',
                'subtotal' => 'جمع فرعی',
                'subtotal-excl-tax' => 'جمع فرعی (بدون مالیات)',
                'subtotal-incl-tax' => 'جمع فرعی (با مالیات)',
                'tax' => 'مالیات',
                'tracking-number' => 'شماره پیگیری: :tracking_number',

                'canceled' => [
                    'greeting' => 'سفارش شما :order_id ثبت شده در :created_at لغو شده است',
                    'subject' => 'لغو سفارش جدید',
                    'summary' => 'خلاصه سفارش',
                    'title' => 'سفارش لغو شد!',
                ],

                'commented' => [
                    'subject' => 'نظر جدید اضافه شد',
                    'title' => 'نظر جدید به سفارش شما :order_id ثبت شده در :created_at اضافه شد',
                ],

                'created' => [
                    'greeting' => 'با تشکر از سفارش شما :order_id ثبت شده در :created_at',
                    'subject' => 'تأیید سفارش جدید',
                    'summary' => 'خلاصه سفارش',
                    'title' => 'تأیید سفارش!',
                ],

                'invoiced' => [
                    'greeting' => 'فاکتور شما #:invoice_id برای سفارش :order_id ایجاد شده در :created_at',
                    'subject' => 'تأیید فاکتور جدید',
                    'summary' => 'خلاصه فاکتور',
                    'title' => 'تأیید فاکتور!',
                ],

                'refunded' => [
                    'greeting' => 'بازپرداخت برای سفارش :order_id ثبت شده در :created_at آغاز شده است',
                    'subject' => 'تأیید بازپرداخت جدید',
                    'summary' => 'خلاصه بازپرداخت',
                    'title' => 'سفارش بازپرداخت شد!',
                ],

                'shipped' => [
                    'greeting' => 'سفارش شما :order_id ثبت شده در :created_at ارسال شده است',
                    'subject' => 'تأیید ارسال جدید',
                    'summary' => 'خلاصه ارسال',
                    'title' => 'سفارش ارسال شد!',
                ],
            ],
        ],

        'product' => [
            'delivery' => [
                'available-slots' => 'بازه‌های زمانی تحویل موجود',
                'check-availability' => 'بررسی دسترسی',
                'checking' => 'در حال بررسی...',
                'date-day' => 'تاریخ',
                'delivery-slot-check' => 'بررسی دسترسی تحویل',
                'enter-zipcode' => 'کد پستی خود را وارد کنید',
                'loading-slots' => 'در حال بارگذاری بازه‌های زمانی تحویل موجود...',
                'no-slots' => 'هیچ بازه زمانی تحویلی برای این منطقه در دسترس نیست.',
                'time-slots' => 'بازه‌های زمانی موجود',
                'title' => 'بازه‌های زمانی تحویل',
                'zipcode-placeholder' => 'مثال: ۱۲۳۴۵۶',
            ],
        ],
    ],
];
