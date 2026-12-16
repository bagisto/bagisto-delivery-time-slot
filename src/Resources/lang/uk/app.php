<?php

return [
    'admin' => [
        'acl' => [
            'create' => 'Створити',
            'delete' => 'Видалити',
            'edit' => 'Редагувати',
            'index' => 'Створити',
            'manage' => 'Create & Edit',
            'settings' => 'Налаштування',
            'view' => 'Перегляд',
        ],

        'datagrid' => [
            'action' => 'Дії',
            'allowed-orders' => 'Дозволені замовлення',
            'billed-to' => 'Виставлено рахунку',
            'customer-name' => 'Ім’я клієнта',
            'delivery-date' => 'Дата доставки',
            'delivery-day' => 'День доставки',
            'delivery-orders' => 'Замовлення на доставку',
            'delivery-time-from' => 'Час доставки від',
            'delivery-time-slots' => 'Часові проміжки доставки',
            'delivery-time-to' => 'Час доставки до',
            'end-time' => 'Час закінчення',
            'guest' => 'Гість',
            'order' => 'Замовлення #',
            'order-id' => 'ID замовлення',
            'per-page' => 'На сторінку',
            'select-action' => 'Вибрати дію',
            'seller-name' => 'Ім’я продавця',
            'shipped-to' => 'Відправлено до',
            'start-time' => 'Час початку',

            'status' => [
                'canceled' => 'Скасовано',
                'closed' => 'Закрито',
                'completed' => 'Завершено',
                'fraud' => 'Шахрайство',
                'pending' => 'В очікуванні',
                'pending-payment' => 'Очікується оплата',
                'processing' => 'Обробка',
                'title' => 'Статус',
            ],
        ],

        'delivery-time-slot' => [
            'action' => 'Дія',
            'activate' => 'Activate',
            'active' => 'Active',
            'add-slot' => 'Add Slot',
            'admin-delivery-time-slots' => 'Часові проміжки доставки адміністратора',
            'back-btn' => 'Назад',
            'booked-locked' => 'Has bookings — deactivate instead of deleting',
            'booked-of' => ':booked of :quota booked',
            'cancel' => 'Cancel',
            'create-error' => 'Будь ласка, створіть часові проміжки доставки перед видаленням.',
            'create-failed' => 'Часові проміжки доставки не створено. Будь ласка, заповніть усі поля.',
            'create-success' => 'Часові проміжки доставки успішно створено.',
            'date' => 'Date',
            'day' => 'День',
            'day-saved' => 'День доставки збережено. Додайте його часові слоти нижче.',
            'deactivate' => 'Deactivate',
            'delete-confirm' => 'Ви впевнені, що хочете видалити цей проміжок?',
            'delete-failed' => 'Часові проміжки доставки не видалено.',
            'delete-success' => 'Часові проміжки доставки успішно видалено.',
            'delivery-date-day' => 'Дата/день доставки',
            'delivery-date-error' => 'Дата і день не збігаються',
            'delivery-orders' => 'Замовлення на доставку',
            'delivery-slots' => 'Часові проміжки доставки',
            'delivery-time' => 'Час доставки',
            'delivery-time-slots' => 'Часові проміжки доставки',
            'disable' => 'Вимкнути',
            'edit' => 'Edit',
            'enable' => 'Увімкнути',
            'end-time' => 'Час закінчення',
            'end-time-exception' => '*Час закінчення має бути більшим за час початку',
            'from' => 'From',
            'full' => 'Full',
            'general' => 'Загальні',
            'inactive' => 'Inactive',
            'minimum-time-updated' => 'Minimum required time updated for all slots.',
            'no-capacity' => 'No capacity — not bookable',
            'no-slots' => 'No delivery time slots have been created yet.',
            'past' => 'Past',
            'past-locked' => 'Past dates are locked and cannot be edited.',
            'quota' => 'Quota',
            'quota-hint' => 'Leave blank for 0. A slot with a quota of 0 accepts no bookings.',
            'quota-placeholder' => 'Quota',
            'quotas' => 'Квоти',
            'save-btn' => 'Зберегти часові проміжки',
            'save-row' => 'Save',
            'saving' => 'Saving…',
            'select-date' => 'Вибрати дату',
            'selected-count' => ':count selected',
            'settings' => 'Налаштування',
            'slot-count' => ':count slot(s)',
            'start-time' => 'Час початку',
            'start-time-exception' => '*Час початку має бути меншим за час закінчення',
            'status' => 'Статус',
            'status-updated' => 'Status updated for :count slot(s).',
            'time-slots' => 'Часові слоти',
            'title' => 'Часовий проміжок доставки',
            'to' => 'To',
            'today' => 'Today',
            'unsaved' => 'Unsaved',
            'update-success' => 'Delivery time slot updated successfully.',

            'btn' => [
                'add-time-slot' => 'Додати часовий проміжок',
                'delete' => 'Видалити',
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
                'booked' => 'Бронювання',
                'slots' => 'Слоти',
            ],

            'days' => [
                'friday' => 'П’ятниця',
                'monday' => 'Понеділок',
                'saturday' => 'Субота',
                'sunday' => 'Неділя',
                'thursday' => 'Четвер',
                'tuesday' => 'Вівторок',
                'wednesday' => 'Середа',
            ],

            'errors' => [
                'already-created' => 'Часовий проміжок доставки вже створено.',
                'booked-delete' => 'A slot that already has bookings cannot be deleted. Set it to Inactive instead so it stops being offered at checkout.',
                'date-booked' => 'This day has bookings, so its date cannot be changed. Customers have already chosen it at checkout.',
                'date-taken' => 'Slots already exist on :date. Open that day to add slots to it.',
                'delivery-date-array' => 'Дати доставки мають бути надані у правильному списку.',
                'delivery-date-each' => 'Кожна дата доставки є обов’язковою.',
                'delivery-date-required' => 'Потрібно вибрати принаймні одну дату доставки.',
                'delivery-day-array' => 'Дні доставки мають бути надані у правильному списку.',
                'delivery-day-each' => 'Кожен день доставки є обов’язковим.',
                'delivery-day-required' => 'Потрібно вибрати принаймні один день доставки.',
                'end-time-array' => 'Часи закінчення мають бути надані у правильному списку.',
                'end-time-each' => 'Будь ласка, вкажіть час закінчення для кожного часового проміжку доставки.',
                'end-time-required' => 'Час закінчення є обов’язковим для кожного часового проміжку доставки.',
                'minimum-time-required' => 'Будь ласка, вкажіть мінімальний час підготовки перед доставкою.',
                'not-found' => 'That delivery time slot no longer exists.',
                'overlap' => 'This overlaps an existing slot (:start–:end) on the same date.',
                'overlap-short' => 'Overlaps an existing slot.',
                'past-date' => 'The delivery date cannot be in the past.',
                'past-delete' => 'A slot whose delivery date has already passed cannot be deleted.',
                'past-edit' => 'A slot whose delivery date has already passed cannot be edited.',
                'quota-array' => 'Квоти доставки мають бути надані у правильному списку.',
                'quota-below-booked' => 'Quota cannot be lower than the :booked booking(s) already taken on this slot.',
                'quota-each' => 'Кожен часовий проміжок доставки повинен мати значення квоти.',
                'quota-min' => 'Квота повинна бути не менше 1 для кожного часового проміжку доставки.',
                'quota-numeric' => 'Значення квоти мають бути лише числовими.',
                'quota-required' => 'Квота доставки є обов’язковою для кожного часового проміжку.',
                'start-time-array' => 'Часи початку мають бути надані у правильному списку.',
                'start-time-each' => 'Будь ласка, вкажіть час початку для кожного часового проміжку доставки.',
                'start-time-error' => 'Час початку має бути різним для одного дня доставки.',
                'start-time-required' => 'Час початку є обов’язковим для кожного часового проміжку доставки.',
                'status-array' => 'Статуси мають бути надані у правильному списку.',
                'status-each' => 'Кожен часовий проміжок доставки повинен мати статус (активний/неактивний).',
                'status-required' => 'Статус є обов’язковим для кожного часового проміжку доставки.',
            ],

            'generator' => [
                'create' => 'Create Slots',
                'date' => 'Delivery Date',
            ],

            'minimum-required-time' => [
                'hint' => 'Applies to every slot. Orders placed fewer than this many days before a delivery date cannot use that slot.',
                'info' => 'Введіть кількість днів, наприклад: 5. \\\\\"Нуль\\\\\" вважатиметься поточним днем',
                'minimum-time-exception' => 'Мінімальний необхідний час має бути від 1 до 7 днів',
                'save' => 'Save',
                'title' => 'Мінімальна кількість днів, необхідних для обробки замовлення перед відправкою',
            ],
        ],

        'emails' => [
            'dear' => 'Шановний(а) :admin_name',

            'orders' => [
                'billing-address' => 'Платіжна адреса',
                'carrier' => 'Перевізник',
                'contact' => 'Контакт',
                'discount' => 'Знижка',
                'excl-tax' => 'Без податку: ',
                'grand-total' => 'Загальна сума',
                'name' => 'Ім’я',
                'payment' => 'Оплата',
                'price' => 'Ціна',
                'qty' => 'Кількість',
                'shipping' => 'Доставка',
                'shipping-address' => 'Адреса доставки',
                'shipping-handling' => 'Доставка та обробка',
                'shipping-handling-excl-tax' => 'Доставка та обробка (без податку)',
                'shipping-handling-incl-tax' => 'Доставка та обробка (з податком)',
                'sku' => 'Артикул',
                'subtotal' => 'Підсумок',
                'subtotal-excl-tax' => 'Підсумок (без податку)',
                'subtotal-incl-tax' => 'Підсумок (з податком)',
                'tax' => 'Податок',
                'tracking-number' => 'Номер відстеження: :tracking_number',

                'canceled' => [
                    'greeting' => 'Ви скасували замовлення :order_id, оформлене :created_at',
                    'subject' => 'Скасування замовлення',
                    'summary' => 'Підсумок замовлення',
                    'title' => 'Замовлення скасовано!',
                ],

                'created' => [
                    'greeting' => 'У вас нове замовлення :order_id, оформлене :created_at',
                    'subject' => 'Підтвердження нового замовлення',
                    'summary' => 'Підсумок замовлення',
                    'title' => 'Підтвердження замовлення!',
                ],

                'inventory-source' => [
                    'greeting' => 'Ви відправили замовлення :order_id, оформлене :created_at',
                    'subject' => 'Підтвердження нової відправки',
                    'summary' => 'Підсумок відправки',
                    'title' => 'Замовлення відправлено!',
                ],

                'invoiced' => [
                    'greeting' => 'Ваш рахунок-фактура #:invoice_id для замовлення :order_id створено :created_at',
                    'subject' => 'Підтвердження нового рахунку-фактури',
                    'summary' => 'Підсумок рахунку-фактури',
                    'title' => 'Підтвердження рахунку-фактури!',
                ],

                'refunded' => [
                    'greeting' => 'Ви повернули кошти для замовлення :order_id, оформленого :created_at',
                    'subject' => 'Підтвердження нового повернення',
                    'summary' => 'Підсумок повернення',
                    'title' => 'Замовлення повернено!',
                ],

                'shipped' => [
                    'greeting' => 'Ви відправили замовлення :order_id, оформлене :created_at',
                    'subject' => 'Підтвердження нової відправки',
                    'summary' => 'Підсумок відправки',
                    'title' => 'Замовлення відправлено!',
                ],
            ],
        ],

        'system' => [
            'display-time-format' => 'Формат відображення часу',
            'display-total-days' => 'Відображати загальну кількість днів',
            'enable' => 'Увімкнути',
            'error-message' => 'Повідомлення про помилку',
            'minimum-time' => 'Мінімальний необхідний час для обробки замовлення',
            'success-message' => ':name Успішно збережено.',
            'total-days-info' => 'Введіть кількість днів, наприклад: 7',

            'delivery-time-setting' => [
                'info' => 'Часовий проміжок доставки дозволяє клієнтам вибирати бажані часові проміжки для доставки або послуг залежно від їхньої доступності чи зручності.',
                'title' => 'Налаштування часу доставки',
            ],

            'delivery-time-slot' => [
                'info' => 'Часовий проміжок доставки.',
                'title' => 'Часовий проміжок доставки',
            ],

            'setting' => [
                'info' => 'Налаштуйте конфігурацію та повідомлення про помилки для модуля часових проміжків доставки.',
                'title' => 'Налаштування',
            ],
        ],

        'zipcode' => [
            'back-btn' => 'Назад',
            'create-success' => 'Поштовий індекс успішно створено.',
            'delete-success' => 'Поштовий індекс успішно видалено.',
            'update-success' => 'Поштовий індекс успішно оновлено.',

            'create' => [
                'save-btn' => 'Зберегти поштовий індекс',
                'success' => 'Поштовий індекс для часового проміжку доставки успішно створено.',
                'title' => 'Створити поштовий індекс для часового проміжку доставки',
                'zip-from' => 'Поштовий індекс від',
                'zip-to' => 'Поштовий індекс до',

                'status' => [
                    'title' => 'Статус',

                    'options' => [
                        'active' => 'Активний',
                        'inactive' => 'Неактивний',
                    ],
                ],
            ],

            'edit' => [
                'save-btn' => 'Оновити поштовий індекс',
                'title' => 'Редагувати поштовий індекс',
                'update-success' => 'Поштовий індекс успішно оновлено.',
                'zip-from' => 'Поштовий індекс від',
                'zip-to' => 'Поштовий індекс до',

                'status' => [
                    'title' => 'Статус',

                    'options' => [
                        'active' => 'Активний',
                        'inactive' => 'Неактивний',
                    ],
                ],
            ],

            'index' => [
                'create-btn' => 'Створити новий',
                'title' => 'Поштові індекси',

                'datagrid' => [
                    'delete' => 'Видалити',
                    'edit' => 'Редагувати',
                    'id' => 'ID',
                    'zip-from' => 'Поштовий індекс від',
                    'zip-to' => 'Поштовий індекс до',

                    'status' => [
                        'title' => 'Статус',

                        'options' => [
                            'active' => 'Активний',
                            'inactive' => 'Неактивний',
                        ],
                    ],
                ],
            ],
        ],
    ],

    'shop' => [
        'no-slots' => 'Delivery is not available for this zip code.',
        'tracking-number' => 'Номер відстеження',

        'checkout' => [
            'admin' => 'Адміністратор',
            'choose-date' => 'Choose a date',
            'choose-time' => 'Choose a time',
            'date-day' => 'День/Дата',
            'full' => 'Full',
            'message' => 'Немає доступних часових проміжків.',
            'no-times' => 'No delivery windows left on this date.',
            'select-slot' => 'Please select a delivery slot to continue.',
            'selected' => 'Selected:',
            'seller' => 'Продавець',
            'shipping-method-required' => 'Поле \\\\\"Спосіб доставки\\\\\" є обов’язковим.',
            'slots-left' => 'left',
            'time' => 'Час',
            'time-slots' => 'Часові проміжки доставки',
        ],

        'customers' => [
            'account' => [
                'orders' => [
                    'delivery-date-day' => 'Дата/день доставки',
                    'delivery-time' => 'Час доставки',
                ],
            ],
        ],

        'delivery-time-slot' => [
            'delivery-time-configuration' => 'Налаштування часу доставки',
            'save-btn' => 'Зберегти',
            'title' => 'Часовий проміжок доставки',
        ],

        'emails' => [
            'dear' => 'Шановний(а) :customer_name',

            'customer' => [
                'time-slots' => 'Часові проміжки',
            ],

            'orders' => [
                'billing-address' => 'Платіжна адреса',
                'carrier' => 'Перевізник',
                'contact' => 'Контакт',
                'delivery-time-slot' => 'Часовий проміжок доставки',
                'delivery-time-slot-details' => ':date - з :start до :end (:day)',
                'discount' => 'Знижка',
                'excl-tax' => 'Без податку: ',
                'grand-total' => 'Загальна сума',
                'name' => 'Ім’я',
                'payment' => 'Оплата',
                'price' => 'Ціна',
                'qty' => 'Кількість',
                'shipping' => 'Доставка',
                'shipping-address' => 'Адреса доставки',
                'shipping-handling' => 'Доставка та обробка',
                'shipping-handling-excl-tax' => 'Доставка та обробка (без податку)',
                'shipping-handling-incl-tax' => 'Доставка та обробка (з податком)',
                'sku' => 'Артикул',
                'subtotal' => 'Підсумок',
                'subtotal-excl-tax' => 'Підсумок (без податку)',
                'subtotal-incl-tax' => 'Підсумок (з податком)',
                'tax' => 'Податок',
                'tracking-number' => 'Номер відстеження: :tracking_number',

                'canceled' => [
                    'greeting' => 'Ваше замовлення :order_id, оформлене :created_at, скасовано',
                    'subject' => 'Скасування замовлення',
                    'summary' => 'Підсумок замовлення',
                    'title' => 'Замовлення скасовано!',
                ],

                'commented' => [
                    'subject' => 'Додано новий коментар',
                    'title' => 'Новий коментар додано до вашого замовлення :order_id, оформленого :created_at',
                ],

                'created' => [
                    'greeting' => 'Дякуємо за ваше замовлення :order_id, оформлене :created_at',
                    'subject' => 'Підтвердження нового замовлення',
                    'summary' => 'Підсумок замовлення',
                    'title' => 'Підтвердження замовлення!',
                ],

                'invoiced' => [
                    'greeting' => 'Ваш рахунок-фактура #:invoice_id для замовлення :order_id створено :created_at',
                    'subject' => 'Підтвердження нового рахунку-фактури',
                    'summary' => 'Підсумок рахунку-фактури',
                    'title' => 'Підтвердження рахунку-фактури!',
                ],

                'refunded' => [
                    'greeting' => 'Повернення коштів ініційовано для замовлення :order_id, оформленого :created_at',
                    'subject' => 'Підтвердження нового повернення',
                    'summary' => 'Підсумок повернення',
                    'title' => 'Замовлення повернено!',
                ],

                'shipped' => [
                    'greeting' => 'Ваше замовлення :order_id, оформлене :created_at, відправлено',
                    'subject' => 'Підтвердження нової відправки',
                    'summary' => 'Підсумок відправки',
                    'title' => 'Замовлення відправлено!',
                ],
            ],
        ],

        'product' => [
            'delivery' => [
                'available-slots' => 'Доступні часові проміжки доставки',
                'check-availability' => 'Перевірити доступність',
                'checking' => 'Перевірка...',
                'date-day' => 'Дата',
                'delivery-slot-check' => 'Перевірити доступність доставки',
                'enter-zipcode' => 'Введіть ваш поштовий індекс',
                'loading-slots' => 'Завантаження доступних часових проміжків доставки...',
                'no-slots' => 'Немає доступних часових проміжків доставки для цього регіону.',
                'time-slots' => 'Доступні часові проміжки',
                'title' => 'Часові проміжки доставки',
                'zipcode-placeholder' => 'наприклад, 123456',
            ],
        ],
    ],
];
