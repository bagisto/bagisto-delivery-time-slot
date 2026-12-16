<?php

return [
    'admin' => [
        'acl' => [
            'create' => '作成',
            'delete' => '削除',
            'edit' => '編集',
            'index' => '作成',
            'manage' => 'Create & Edit',
            'settings' => '設定',
            'view' => '表示',
        ],

        'datagrid' => [
            'action' => 'アクション',
            'allowed-orders' => '許可された注文',
            'billed-to' => '請求先',
            'customer-name' => '顧客名',
            'delivery-date' => '配送日',
            'delivery-day' => '配送曜日',
            'delivery-orders' => '配送注文',
            'delivery-time-from' => '配送時間（開始）',
            'delivery-time-slots' => '配送時間帯',
            'delivery-time-to' => '配送時間（終了）',
            'end-time' => '終了時間',
            'guest' => 'ゲスト',
            'order' => '注文#',
            'order-id' => '注文ID',
            'per-page' => 'ページあたり',
            'select-action' => 'アクションを選択',
            'seller-name' => '販売者名',
            'shipped-to' => '配送先',
            'start-time' => '開始時間',

            'status' => [
                'canceled' => 'キャンセル',
                'closed' => '終了',
                'completed' => '完了',
                'fraud' => '詐欺',
                'pending' => '保留中',
                'pending-payment' => '支払い保留中',
                'processing' => '処理中',
                'title' => 'ステータス',
            ],
        ],

        'delivery-time-slot' => [
            'action' => 'アクション',
            'activate' => 'Activate',
            'active' => 'Active',
            'add-slot' => 'Add Slot',
            'admin-delivery-time-slots' => '管理者配送時間帯',
            'back-btn' => '戻る',
            'booked-locked' => 'Has bookings — deactivate instead of deleting',
            'booked-of' => ':booked of :quota booked',
            'cancel' => 'Cancel',
            'create-error' => '削除する前に配送時間帯を作成してください。',
            'create-failed' => '配送時間帯が作成されませんでした。すべてのフィールドを入力してください。',
            'create-success' => '配送時間帯が正常に作成されました。',
            'date' => 'Date',
            'day' => '曜日',
            'day-saved' => '配送日を保存しました。下で時間枠を追加してください。',
            'deactivate' => 'Deactivate',
            'delete-confirm' => 'この時間帯を削除してもよろしいですか？',
            'delete-failed' => '配送時間帯が削除されませんでした。',
            'delete-success' => '配送時間帯が正常に削除されました。',
            'delivery-date-day' => '配送日/曜日',
            'delivery-date-error' => '日付と曜日が一致しません',
            'delivery-orders' => '配送注文',
            'delivery-slots' => '配送枠',
            'delivery-time' => '配送時間',
            'delivery-time-slots' => '配送時間帯',
            'disable' => '無効',
            'edit' => 'Edit',
            'enable' => '有効',
            'end-time' => '終了時間',
            'end-time-exception' => '*終了時間は開始時間よりも遅くする必要があります',
            'from' => 'From',
            'full' => 'Full',
            'general' => '一般',
            'inactive' => 'Inactive',
            'minimum-time-updated' => 'Minimum required time updated for all slots.',
            'no-capacity' => 'No capacity — not bookable',
            'no-slots' => 'No delivery time slots have been created yet.',
            'past' => 'Past',
            'past-locked' => 'Past dates are locked and cannot be edited.',
            'quota' => 'Quota',
            'quota-hint' => 'Leave blank for 0. A slot with a quota of 0 accepts no bookings.',
            'quota-placeholder' => 'Quota',
            'quotas' => '枠',
            'save-btn' => '時間帯を保存',
            'save-row' => 'Save',
            'saving' => 'Saving…',
            'select-date' => '日付を選択',
            'selected-count' => ':count selected',
            'settings' => '設定',
            'slot-count' => ':count slot(s)',
            'start-time' => '開始時間',
            'start-time-exception' => '*開始時間は終了時間よりも早くなければなりません',
            'status' => 'ステータス',
            'status-updated' => 'Status updated for :count slot(s).',
            'time-slots' => '時間枠',
            'title' => '配送時間帯',
            'to' => 'To',
            'today' => 'Today',
            'unsaved' => 'Unsaved',
            'update-success' => 'Delivery time slot updated successfully.',

            'btn' => [
                'add-time-slot' => '時間帯を追加',
                'delete' => '削除',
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
                'booked' => '予約',
                'slots' => '枠',
            ],

            'days' => [
                'friday' => '金曜日',
                'monday' => '月曜日',
                'saturday' => '土曜日',
                'sunday' => '日曜日',
                'thursday' => '木曜日',
                'tuesday' => '火曜日',
                'wednesday' => '水曜日',
            ],

            'errors' => [
                'already-created' => '配送時間帯はすでに作成されています。',
                'booked-delete' => 'A slot that already has bookings cannot be deleted. Set it to Inactive instead so it stops being offered at checkout.',
                'date-booked' => 'This day has bookings, so its date cannot be changed. Customers have already chosen it at checkout.',
                'date-taken' => 'Slots already exist on :date. Open that day to add slots to it.',
                'delivery-date-array' => '配送日は有効なリストで提供する必要があります。',
                'delivery-date-each' => '各配送日エントリが必要です。',
                'delivery-date-required' => '少なくとも1つの配送日を選択する必要があります。',
                'delivery-day-array' => '配送曜日は有効なリストで提供する必要があります。',
                'delivery-day-each' => '各配送曜日エントリが必要です。',
                'delivery-day-required' => '少なくとも1つの配送曜日を選択する必要があります。',
                'end-time-array' => '終了時間は有効なリストで提供する必要があります。',
                'end-time-each' => 'すべての配送枠に終了時間を指定してください。',
                'end-time-required' => '各配送枠に終了時間が必要です。',
                'minimum-time-required' => '配送前の最小準備時間を指定してください。',
                'not-found' => 'That delivery time slot no longer exists.',
                'overlap' => 'This overlaps an existing slot (:start–:end) on the same date.',
                'overlap-short' => 'Overlaps an existing slot.',
                'past-date' => 'The delivery date cannot be in the past.',
                'past-delete' => 'A slot whose delivery date has already passed cannot be deleted.',
                'past-edit' => 'A slot whose delivery date has already passed cannot be edited.',
                'quota-array' => '配送枠は有効なリストで提供する必要があります。',
                'quota-below-booked' => 'Quota cannot be lower than the :booked booking(s) already taken on this slot.',
                'quota-each' => '各配送枠には枠の値が必要です。',
                'quota-min' => '各配送枠の枠は少なくとも1でなければなりません。',
                'quota-numeric' => '枠の値は数字のみでなければなりません。',
                'quota-required' => '各時間帯に配送枠が必要です。',
                'start-time-array' => '開始時間は有効なリストで提供する必要があります。',
                'start-time-each' => 'すべての配送枠に開始時間を指定してください。',
                'start-time-error' => '同じ配送日に対して開始時間が異なる必要があります。',
                'start-time-required' => '各配送枠に開始時間が必要です。',
                'status-array' => 'ステータスは有効なリストで提供する必要があります。',
                'status-each' => '各配送枠にはステータス（有効/無効）が必要です。',
                'status-required' => '各配送枠にステータスが必要です。',
            ],

            'generator' => [
                'create' => 'Create Slots',
                'date' => 'Delivery Date',
            ],

            'minimum-required-time' => [
                'hint' => 'Applies to every slot. Orders placed fewer than this many days before a delivery date cannot use that slot.',
                'info' => '日数を入力してください、例：5。「ゼロ」は当日とみなされます',
                'minimum-time-exception' => '必要な最小時間は1から7の間でなければなりません',
                'save' => 'Save',
                'title' => '発送のための注文処理に必要な最小日数',
            ],
        ],

        'emails' => [
            'dear' => '親愛なる :admin_name 様',

            'orders' => [
                'billing-address' => '請求先住所',
                'carrier' => '配送業者',
                'contact' => '連絡先',
                'discount' => '割引',
                'excl-tax' => '税抜：',
                'grand-total' => '総合計',
                'name' => '名前',
                'payment' => '支払い',
                'price' => '価格',
                'qty' => '数量',
                'shipping' => '配送',
                'shipping-address' => '配送先住所',
                'shipping-handling' => '配送手数料',
                'shipping-handling-excl-tax' => '配送手数料（税抜）',
                'shipping-handling-incl-tax' => '配送手数料（税込）',
                'sku' => 'SKU',
                'subtotal' => '小計',
                'subtotal-excl-tax' => '小計（税抜）',
                'subtotal-incl-tax' => '小計（税込）',
                'tax' => '税金',
                'tracking-number' => '追跡番号：:tracking_number',

                'canceled' => [
                    'greeting' => ':created_at に注文 :order_id をキャンセルしました',
                    'subject' => '新規注文キャンセル',
                    'summary' => '注文の概要',
                    'title' => '注文キャンセル！',
                ],

                'created' => [
                    'greeting' => ':created_at に新しい注文 :order_id があります',
                    'subject' => '新規注文確認',
                    'summary' => '注文の概要',
                    'title' => '注文確認！',
                ],

                'inventory-source' => [
                    'greeting' => ':created_at に注文 :order_id を発送しました',
                    'subject' => '新規発送確認',
                    'summary' => '発送の概要',
                    'title' => '注文発送済み！',
                ],

                'invoiced' => [
                    'greeting' => '注文 :order_id の請求書 #:invoice_id が :created_at に作成されました',
                    'subject' => '新規請求書確認',
                    'summary' => '請求書の概要',
                    'title' => '請求書確認！',
                ],

                'refunded' => [
                    'greeting' => ':created_at に注文 :order_id を返金しました',
                    'subject' => '新規返金確認',
                    'summary' => '返金の概要',
                    'title' => '注文返金済み！',
                ],

                'shipped' => [
                    'greeting' => ':created_at に注文 :order_id を発送しました',
                    'subject' => '新規発送確認',
                    'summary' => '発送の概要',
                    'title' => '注文発送済み！',
                ],
            ],
        ],

        'system' => [
            'display-time-format' => '表示時間形式',
            'display-total-days' => '総日数を表示',
            'enable' => '有効',
            'error-message' => 'エラーメッセージ',
            'minimum-time' => '注文処理に必要な最小時間',
            'success-message' => ':name が正常に保存されました。',
            'total-days-info' => '日数を入力してください、例：7',

            'delivery-time-setting' => [
                'info' => '配送時間帯は、顧客が自身の都合や利便性に基づいて配送やサービスの希望時間帯を選択できるようにします。',
                'title' => '配送時間設定',
            ],

            'delivery-time-slot' => [
                'info' => '配送時間帯。',
                'title' => '配送時間帯',
            ],

            'setting' => [
                'info' => '配送時間帯モジュールの設定とエラーメッセージを設定します。',
                'title' => '設定',
            ],
        ],

        'zipcode' => [
            'back-btn' => '戻る',
            'create-success' => '郵便番号が正常に作成されました。',
            'delete-success' => '郵便番号が正常に削除されました。',
            'update-success' => '郵便番号が正常に更新されました。',

            'create' => [
                'save-btn' => '郵便番号を保存',
                'success' => '配送時間帯の郵便番号が正常に作成されました。',
                'title' => '配送時間帯の郵便番号を作成',
                'zip-from' => '開始郵便番号',
                'zip-to' => '終了郵便番号',

                'status' => [
                    'title' => 'ステータス',

                    'options' => [
                        'active' => '有効',
                        'inactive' => '無効',
                    ],
                ],
            ],

            'edit' => [
                'save-btn' => '郵便番号を更新',
                'title' => '郵便番号を編集',
                'update-success' => '郵便番号が正常に更新されました。',
                'zip-from' => '開始郵便番号',
                'zip-to' => '終了郵便番号',

                'status' => [
                    'title' => 'ステータス',

                    'options' => [
                        'active' => '有効',
                        'inactive' => '無効',
                    ],
                ],
            ],

            'index' => [
                'create-btn' => '新規作成',
                'title' => '郵便番号',

                'datagrid' => [
                    'delete' => '削除',
                    'edit' => '編集',
                    'id' => 'ID',
                    'zip-from' => '開始郵便番号',
                    'zip-to' => '終了郵便番号',

                    'status' => [
                        'title' => 'ステータス',

                        'options' => [
                            'active' => '有効',
                            'inactive' => '無効',
                        ],
                    ],
                ],
            ],
        ],
    ],

    'shop' => [
        'no-slots' => 'Delivery is not available for this zip code.',
        'tracking-number' => '追跡番号',

        'checkout' => [
            'admin' => '管理者',
            'choose-date' => 'Choose a date',
            'choose-time' => 'Choose a time',
            'date-day' => '曜日/日付',
            'full' => 'Full',
            'message' => '利用可能な時間帯がありません。',
            'no-times' => 'No delivery windows left on this date.',
            'select-slot' => 'Please select a delivery slot to continue.',
            'selected' => 'Selected:',
            'seller' => '販売者',
            'shipping-method-required' => '「配送方法」フィールドは必須です。',
            'slots-left' => 'left',
            'time' => '時間',
            'time-slots' => '配送時間帯',
        ],

        'customers' => [
            'account' => [
                'orders' => [
                    'delivery-date-day' => '配送日/曜日',
                    'delivery-time' => '配送時間',
                ],
            ],
        ],

        'delivery-time-slot' => [
            'delivery-time-configuration' => '配送時間設定',
            'save-btn' => '保存',
            'title' => '配送時間帯',
        ],

        'emails' => [
            'dear' => '親愛なる :customer_name 様',

            'customer' => [
                'time-slots' => '時間帯',
            ],

            'orders' => [
                'billing-address' => '請求先住所',
                'carrier' => '配送業者',
                'contact' => '連絡先',
                'delivery-time-slot' => '配送時間帯',
                'delivery-time-slot-details' => ':date - :start～:end (:day)',
                'discount' => '割引',
                'excl-tax' => '税抜：',
                'grand-total' => '総合計',
                'name' => '名前',
                'payment' => '支払い',
                'price' => '価格',
                'qty' => '数量',
                'shipping' => '配送',
                'shipping-address' => '配送先住所',
                'shipping-handling' => '配送手数料',
                'shipping-handling-excl-tax' => '配送手数料（税抜）',
                'shipping-handling-incl-tax' => '配送手数料（税込）',
                'sku' => 'SKU',
                'subtotal' => '小計',
                'subtotal-excl-tax' => '小計（税抜）',
                'subtotal-incl-tax' => '小計（税込）',
                'tax' => '税金',
                'tracking-number' => '追跡番号：:tracking_number',

                'canceled' => [
                    'greeting' => ':created_at にご注文 :order_id がキャンセルされました',
                    'subject' => '新規注文キャンセル',
                    'summary' => '注文の概要',
                    'title' => '注文キャンセル！',
                ],

                'commented' => [
                    'subject' => '新しいコメントが追加されました',
                    'title' => 'ご注文 :order_id (:created_at) に新しいコメントが追加されました',
                ],

                'created' => [
                    'greeting' => ':created_at にご注文 :order_id をありがとうございます',
                    'subject' => '新規注文確認',
                    'summary' => '注文の概要',
                    'title' => '注文確認！',
                ],

                'invoiced' => [
                    'greeting' => '注文 :order_id の請求書 #:invoice_id が :created_at に作成されました',
                    'subject' => '新規請求書確認',
                    'summary' => '請求書の概要',
                    'title' => '請求書確認！',
                ],

                'refunded' => [
                    'greeting' => ':created_at にご注文 :order_id の返金が開始されました',
                    'subject' => '新規返金確認',
                    'summary' => '返金の概要',
                    'title' => '注文返金済み！',
                ],

                'shipped' => [
                    'greeting' => ':created_at にご注文 :order_id が発送されました',
                    'subject' => '新規発送確認',
                    'summary' => '発送の概要',
                    'title' => '注文発送済み！',
                ],
            ],
        ],

        'product' => [
            'delivery' => [
                'available-slots' => '利用可能な配送時間帯',
                'check-availability' => '可用性を確認',
                'checking' => '確認中...',
                'date-day' => '日付',
                'delivery-slot-check' => '配送の可用性を確認',
                'enter-zipcode' => '郵便番号を入力してください',
                'loading-slots' => '利用可能な配送時間帯を読み込み中...',
                'no-slots' => 'この地域では配送時間帯が利用できません。',
                'time-slots' => '利用可能な時間帯',
                'title' => '配送時間帯',
                'zipcode-placeholder' => '例：123456',
            ],
        ],
    ],
];
