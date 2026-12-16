<?php

return [
    'admin' => [
        'acl' => [
            'create' => 'Создать',
            'delete' => 'Удалить',
            'edit' => 'Редактировать',
            'index' => 'Создать',
            'manage' => 'Create & Edit',
            'settings' => 'Настройки',
            'view' => 'Просмотр',
        ],

        'datagrid' => [
            'action' => 'Действия',
            'allowed-orders' => 'Разрешённые заказы',
            'billed-to' => 'Счёт выставлен',
            'customer-name' => 'Имя клиента',
            'delivery-date' => 'Дата доставки',
            'delivery-day' => 'День доставки',
            'delivery-orders' => 'Заказы на доставку',
            'delivery-time-from' => 'Время доставки с',
            'delivery-time-slots' => 'Временные интервалы доставки',
            'delivery-time-to' => 'Время доставки по',
            'end-time' => 'Время окончания',
            'guest' => 'Гость',
            'order' => 'Заказ#',
            'order-id' => 'ID заказа',
            'per-page' => 'На страницу',
            'select-action' => 'Выбрать действие',
            'seller-name' => 'Имя продавца',
            'shipped-to' => 'Отправлено',
            'start-time' => 'Время начала',

            'status' => [
                'canceled' => 'Отменено',
                'closed' => 'Закрыто',
                'completed' => 'Завершено',
                'fraud' => 'Мошенничество',
                'pending' => 'В ожидании',
                'pending-payment' => 'Ожидание оплаты',
                'processing' => 'Обработка',
                'title' => 'Статус',
            ],
        ],

        'delivery-time-slot' => [
            'action' => 'Действие',
            'activate' => 'Activate',
            'active' => 'Active',
            'add-slot' => 'Add Slot',
            'admin-delivery-time-slots' => 'Временные интервалы доставки администратора',
            'back-btn' => 'Назад',
            'booked-locked' => 'Has bookings — deactivate instead of deleting',
            'booked-of' => ':booked of :quota booked',
            'cancel' => 'Cancel',
            'create-error' => 'Создайте временные интервалы доставки перед удалением.',
            'create-failed' => 'Временные интервалы доставки не созданы. Заполните все поля.',
            'create-success' => 'Временные интервалы доставки успешно созданы.',
            'date' => 'Date',
            'day' => 'День',
            'day-saved' => 'День доставки сохранён. Добавьте его временные слоты ниже.',
            'deactivate' => 'Deactivate',
            'delete-confirm' => 'Вы уверены, что хотите удалить этот интервал?',
            'delete-failed' => 'Временные интервалы доставки не удалены.',
            'delete-success' => 'Временные интервалы доставки успешно удалены.',
            'delivery-date-day' => 'Дата/день доставки',
            'delivery-date-error' => 'Дата и день не совпадают',
            'delivery-orders' => 'Заказы на доставку',
            'delivery-slots' => 'Интервалы доставки',
            'delivery-time' => 'Время доставки',
            'delivery-time-slots' => 'Временные интервалы доставки',
            'disable' => 'Отключить',
            'edit' => 'Edit',
            'enable' => 'Включить',
            'end-time' => 'Время окончания',
            'end-time-exception' => '*Время окончания должно быть позже времени начала',
            'from' => 'From',
            'full' => 'Full',
            'general' => 'Общие',
            'inactive' => 'Inactive',
            'minimum-time-updated' => 'Minimum required time updated for all slots.',
            'no-capacity' => 'No capacity — not bookable',
            'no-slots' => 'No delivery time slots have been created yet.',
            'past' => 'Past',
            'past-locked' => 'Past dates are locked and cannot be edited.',
            'quota' => 'Quota',
            'quota-hint' => 'Leave blank for 0. A slot with a quota of 0 accepts no bookings.',
            'quota-placeholder' => 'Quota',
            'quotas' => 'Квоты',
            'save-btn' => 'Сохранить временные интервалы',
            'save-row' => 'Save',
            'saving' => 'Saving…',
            'select-date' => 'Выбрать дату',
            'selected-count' => ':count selected',
            'settings' => 'Настройки',
            'slot-count' => ':count slot(s)',
            'start-time' => 'Время начала',
            'start-time-exception' => '*Время начала должно быть раньше времени окончания',
            'status' => 'Статус',
            'status-updated' => 'Status updated for :count slot(s).',
            'time-slots' => 'Временные слоты',
            'title' => 'Временной интервал доставки',
            'to' => 'To',
            'today' => 'Today',
            'unsaved' => 'Unsaved',
            'update-success' => 'Delivery time slot updated successfully.',

            'btn' => [
                'add-time-slot' => 'Добавить временной интервал',
                'delete' => 'Удалить',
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
                'booked' => 'Бронирования',
                'slots' => 'Слоты',
            ],

            'days' => [
                'friday' => 'Пятница',
                'monday' => 'Понедельник',
                'saturday' => 'Суббота',
                'sunday' => 'Воскресенье',
                'thursday' => 'Четверг',
                'tuesday' => 'Вторник',
                'wednesday' => 'Среда',
            ],

            'errors' => [
                'already-created' => 'Временной интервал доставки уже создан.',
                'booked-delete' => 'A slot that already has bookings cannot be deleted. Set it to Inactive instead so it stops being offered at checkout.',
                'date-booked' => 'This day has bookings, so its date cannot be changed. Customers have already chosen it at checkout.',
                'date-taken' => 'Slots already exist on :date. Open that day to add slots to it.',
                'delivery-date-array' => 'Даты доставки должны быть предоставлены в виде корректного списка.',
                'delivery-date-each' => 'Каждая запись даты доставки обязательна.',
                'delivery-date-required' => 'Необходимо выбрать хотя бы одну дату доставки.',
                'delivery-day-array' => 'Дни доставки должны быть предоставлены в виде корректного списка.',
                'delivery-day-each' => 'Каждая запись дня доставки обязательна.',
                'delivery-day-required' => 'Необходимо выбрать хотя бы один день доставки.',
                'end-time-array' => 'Времена окончания должны быть предоставлены в виде корректного списка.',
                'end-time-each' => 'Укажите время окончания для каждого интервала доставки.',
                'end-time-required' => 'Время окончания обязательно для каждого интервала доставки.',
                'minimum-time-required' => 'Укажите минимальное время подготовки перед доставкой.',
                'not-found' => 'That delivery time slot no longer exists.',
                'overlap' => 'This overlaps an existing slot (:start–:end) on the same date.',
                'overlap-short' => 'Overlaps an existing slot.',
                'past-date' => 'The delivery date cannot be in the past.',
                'past-delete' => 'A slot whose delivery date has already passed cannot be deleted.',
                'past-edit' => 'A slot whose delivery date has already passed cannot be edited.',
                'quota-array' => 'Квоты доставки должны быть предоставлены в виде корректного списка.',
                'quota-below-booked' => 'Quota cannot be lower than the :booked booking(s) already taken on this slot.',
                'quota-each' => 'Каждый интервал доставки должен иметь значение квоты.',
                'quota-min' => 'Квота должна быть не менее 1 для каждого интервала доставки.',
                'quota-numeric' => 'Значения квоты должны быть только числами.',
                'quota-required' => 'Квота доставки обязательна для каждого временного интервала.',
                'start-time-array' => 'Времена начала должны быть предоставлены в виде корректного списка.',
                'start-time-each' => 'Укажите время начала для каждого интервала доставки.',
                'start-time-error' => 'Время начала должно быть разным для одного и того же дня доставки.',
                'start-time-required' => 'Время начала обязательно для каждого интервала доставки.',
                'status-array' => 'Статусы должны быть предоставлены в виде корректного списка.',
                'status-each' => 'Каждый интервал доставки должен иметь статус (активный/неактивный).',
                'status-required' => 'Статус обязателен для каждого интервала доставки.',
            ],

            'generator' => [
                'create' => 'Create Slots',
                'date' => 'Delivery Date',
            ],

            'minimum-required-time' => [
                'hint' => 'Applies to every slot. Orders placed fewer than this many days before a delivery date cannot use that slot.',
                'info' => 'Введите количество дней, например: 5. \\\\\"Ноль\\\\\" означает текущий день',
                'minimum-time-exception' => 'Минимальное необходимое время должно быть от 1 до 7',
                'save' => 'Save',
                'title' => 'Минимальное количество дней, необходимых для обработки заказа перед отправкой',
            ],
        ],

        'emails' => [
            'dear' => 'Уважаемый(ая) :admin_name',

            'orders' => [
                'billing-address' => 'Платёжный адрес',
                'carrier' => 'Перевозчик',
                'contact' => 'Контакт',
                'discount' => 'Скидка',
                'excl-tax' => 'Без налога: ',
                'grand-total' => 'Общая сумма',
                'name' => 'Имя',
                'payment' => 'Оплата',
                'price' => 'Цена',
                'qty' => 'Кол-во',
                'shipping' => 'Доставка',
                'shipping-address' => 'Адрес доставки',
                'shipping-handling' => 'Обработка доставки',
                'shipping-handling-excl-tax' => 'Обработка доставки (без налога)',
                'shipping-handling-incl-tax' => 'Обработка доставки (с налогом)',
                'sku' => 'Артикул',
                'subtotal' => 'Подитог',
                'subtotal-excl-tax' => 'Подитог (без налога)',
                'subtotal-incl-tax' => 'Подитог (с налогом)',
                'tax' => 'Налог',
                'tracking-number' => 'Номер отслеживания: :tracking_number',

                'canceled' => [
                    'greeting' => 'Вы отменили заказ :order_id, размещённый :created_at',
                    'subject' => 'Новый заказ отменён',
                    'summary' => 'Сводка заказа',
                    'title' => 'Заказ отменён!',
                ],

                'created' => [
                    'greeting' => 'У вас новый заказ :order_id, размещённый :created_at',
                    'subject' => 'Подтверждение нового заказа',
                    'summary' => 'Сводка заказа',
                    'title' => 'Подтверждение заказа!',
                ],

                'inventory-source' => [
                    'greeting' => 'Вы отправили заказ :order_id, размещённый :created_at',
                    'subject' => 'Подтверждение новой отправки',
                    'summary' => 'Сводка отправки',
                    'title' => 'Заказ отправлен!',
                ],

                'invoiced' => [
                    'greeting' => 'Ваш счёт #:invoice_id для заказа :order_id, созданный :created_at',
                    'subject' => 'Подтверждение нового счёта',
                    'summary' => 'Сводка счёта',
                    'title' => 'Подтверждение счёта!',
                ],

                'refunded' => [
                    'greeting' => 'Вы вернули средства за заказ :order_id, размещённый :created_at',
                    'subject' => 'Подтверждение нового возврата',
                    'summary' => 'Сводка возврата',
                    'title' => 'Заказ возвращён!',
                ],

                'shipped' => [
                    'greeting' => 'Вы отправили заказ :order_id, размещённый :created_at',
                    'subject' => 'Подтверждение новой отправки',
                    'summary' => 'Сводка отправки',
                    'title' => 'Заказ отправлен!',
                ],
            ],
        ],

        'system' => [
            'display-time-format' => 'Формат отображения времени',
            'display-total-days' => 'Отображать общее количество дней',
            'enable' => 'Включить',
            'error-message' => 'Сообщение об ошибке',
            'minimum-time' => 'Минимальное необходимое время для обработки заказа',
            'success-message' => ':name успешно сохранено.',
            'total-days-info' => 'Введите количество дней, например: 7',

            'delivery-time-setting' => [
                'info' => 'Временной интервал доставки позволяет клиентам выбирать предпочтительные временные интервалы для доставки или услуг в зависимости от их доступности или удобства.',
                'title' => 'Настройка времени доставки',
            ],

            'delivery-time-slot' => [
                'info' => 'Временной интервал доставки.',
                'title' => 'Временной интервал доставки',
            ],

            'setting' => [
                'info' => 'Установите настройки конфигурации и сообщения об ошибках для модуля временных интервалов доставки.',
                'title' => 'Настройки',
            ],
        ],

        'zipcode' => [
            'back-btn' => 'Назад',
            'create-success' => 'Почтовый индекс успешно создан.',
            'delete-success' => 'Почтовый индекс успешно удалён.',
            'update-success' => 'Почтовый индекс успешно обновлён.',

            'create' => [
                'save-btn' => 'Сохранить почтовый индекс',
                'success' => 'Почтовый индекс для временного интервала доставки успешно создан.',
                'title' => 'Создать почтовый индекс для временного интервала доставки',
                'zip-from' => 'Индекс с',
                'zip-to' => 'Индекс по',

                'status' => [
                    'title' => 'Статус',

                    'options' => [
                        'active' => 'Активный',
                        'inactive' => 'Неактивный',
                    ],
                ],
            ],

            'edit' => [
                'save-btn' => 'Обновить почтовый индекс',
                'title' => 'Редактировать почтовый индекс',
                'update-success' => 'Почтовый индекс успешно обновлён.',
                'zip-from' => 'Индекс с',
                'zip-to' => 'Индекс по',

                'status' => [
                    'title' => 'Статус',

                    'options' => [
                        'active' => 'Активный',
                        'inactive' => 'Неактивный',
                    ],
                ],
            ],

            'index' => [
                'create-btn' => 'Создать новый',
                'title' => 'Почтовые индексы',

                'datagrid' => [
                    'delete' => 'Удалить',
                    'edit' => 'Редактировать',
                    'id' => 'ID',
                    'zip-from' => 'Индекс с',
                    'zip-to' => 'Индекс по',

                    'status' => [
                        'title' => 'Статус',

                        'options' => [
                            'active' => 'Активный',
                            'inactive' => 'Неактивный',
                        ],
                    ],
                ],
            ],
        ],
    ],

    'shop' => [
        'no-slots' => 'Delivery is not available for this zip code.',
        'tracking-number' => 'Номер отслеживания',

        'checkout' => [
            'admin' => 'Администратор',
            'choose-date' => 'Choose a date',
            'choose-time' => 'Choose a time',
            'date-day' => 'День/Дата',
            'full' => 'Full',
            'message' => 'Нет доступных временных интервалов.',
            'no-times' => 'No delivery windows left on this date.',
            'select-slot' => 'Please select a delivery slot to continue.',
            'selected' => 'Selected:',
            'seller' => 'Продавец',
            'shipping-method-required' => 'Поле \\\\\"Способ доставки\\\\\" обязательно.',
            'slots-left' => 'left',
            'time' => 'Время',
            'time-slots' => 'Временные интервалы доставки',
        ],

        'customers' => [
            'account' => [
                'orders' => [
                    'delivery-date-day' => 'Дата/день доставки',
                    'delivery-time' => 'Время доставки',
                ],
            ],
        ],

        'delivery-time-slot' => [
            'delivery-time-configuration' => 'Настройка времени доставки',
            'save-btn' => 'Сохранить',
            'title' => 'Временной интервал доставки',
        ],

        'emails' => [
            'dear' => 'Уважаемый(ая) :customer_name',

            'customer' => [
                'time-slots' => 'Временные интервалы',
            ],

            'orders' => [
                'billing-address' => 'Платёжный адрес',
                'carrier' => 'Перевозчик',
                'contact' => 'Контакт',
                'delivery-time-slot' => 'Временной интервал доставки',
                'delivery-time-slot-details' => ':date - с :start до :end (:day)',
                'discount' => 'Скидка',
                'excl-tax' => 'Без налога: ',
                'grand-total' => 'Общая сумма',
                'name' => 'Имя',
                'payment' => 'Оплата',
                'price' => 'Цена',
                'qty' => 'Кол-во',
                'shipping' => 'Доставка',
                'shipping-address' => 'Адрес доставки',
                'shipping-handling' => 'Обработка доставки',
                'shipping-handling-excl-tax' => 'Обработка доставки (без налога)',
                'shipping-handling-incl-tax' => 'Обработка доставки (с налогом)',
                'sku' => 'Артикул',
                'subtotal' => 'Подитог',
                'subtotal-excl-tax' => 'Подитог (без налога)',
                'subtotal-incl-tax' => 'Подитог (с налогом)',
                'tax' => 'Налог',
                'tracking-number' => 'Номер отслеживания: :tracking_number',

                'canceled' => [
                    'greeting' => 'Ваш заказ :order_id, размещённый :created_at, был отменён',
                    'subject' => 'Новый заказ отменён',
                    'summary' => 'Сводка заказа',
                    'title' => 'Заказ отменён!',
                ],

                'commented' => [
                    'subject' => 'Добавлен новый комментарий',
                    'title' => 'Новый комментарий добавлен к вашему заказу :order_id, размещённому :created_at',
                ],

                'created' => [
                    'greeting' => 'Спасибо за ваш заказ :order_id, размещённый :created_at',
                    'subject' => 'Подтверждение нового заказа',
                    'summary' => 'Сводка заказа',
                    'title' => 'Подтверждение заказа!',
                ],

                'invoiced' => [
                    'greeting' => 'Ваш счёт #:invoice_id для заказа :order_id, созданный :created_at',
                    'subject' => 'Подтверждение нового счёта',
                    'summary' => 'Сводка счёта',
                    'title' => 'Подтверждение счёта!',
                ],

                'refunded' => [
                    'greeting' => 'Возврат инициирован для заказа :order_id, размещённого :created_at',
                    'subject' => 'Подтверждение нового возврата',
                    'summary' => 'Сводка возврата',
                    'title' => 'Заказ возвращён!',
                ],

                'shipped' => [
                    'greeting' => 'Ваш заказ :order_id, размещённый :created_at, отправлен',
                    'subject' => 'Подтверждение новой отправки',
                    'summary' => 'Сводка отправки',
                    'title' => 'Заказ отправлен!',
                ],
            ],
        ],

        'product' => [
            'delivery' => [
                'available-slots' => 'Доступные интервалы доставки',
                'check-availability' => 'Проверить доступность',
                'checking' => 'Проверка...',
                'date-day' => 'Дата',
                'delivery-slot-check' => 'Проверить доступность доставки',
                'enter-zipcode' => 'Введите ваш почтовый индекс',
                'loading-slots' => 'Загрузка доступных временных интервалов доставки...',
                'no-slots' => 'Нет доступных временных интервалов доставки для этого региона.',
                'time-slots' => 'Доступные временные интервалы',
                'title' => 'Временные интервалы доставки',
                'zipcode-placeholder' => 'например, 123456',
            ],
        ],
    ],
];
