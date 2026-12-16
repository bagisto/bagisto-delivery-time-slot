<?php

return [
    'admin' => [
        'acl' => [
            'create' => '创建',
            'delete' => '删除',
            'edit' => '编辑',
            'index' => '创建',
            'manage' => 'Create & Edit',
            'settings' => '设置',
            'view' => '查看',
        ],

        'datagrid' => [
            'action' => '操作',
            'allowed-orders' => '允许的订单数',
            'billed-to' => '账单寄给',
            'customer-name' => '客户姓名',
            'delivery-date' => '送货日期',
            'delivery-day' => '送货星期',
            'delivery-orders' => '送货订单',
            'delivery-time-from' => '送货开始时间',
            'delivery-time-slots' => '送货时间段',
            'delivery-time-to' => '送货结束时间',
            'end-time' => '结束时间',
            'guest' => '游客',
            'order' => '订单号',
            'order-id' => '订单ID',
            'per-page' => '每页',
            'select-action' => '选择操作',
            'seller-name' => '卖家名称',
            'shipped-to' => '收货人',
            'start-time' => '开始时间',

            'status' => [
                'canceled' => '已取消',
                'closed' => '已关闭',
                'completed' => '已完成',
                'fraud' => '欺诈',
                'pending' => '待处理',
                'pending-payment' => '待付款',
                'processing' => '处理中',
                'title' => '状态',
            ],
        ],

        'delivery-time-slot' => [
            'action' => '操作',
            'activate' => 'Activate',
            'active' => 'Active',
            'add-slot' => 'Add Slot',
            'admin-delivery-time-slots' => '管理员送货时间段',
            'back-btn' => '返回',
            'booked-locked' => 'Has bookings — deactivate instead of deleting',
            'booked-of' => ':booked of :quota booked',
            'cancel' => 'Cancel',
            'create-error' => '删除前请先创建送货时间段。',
            'create-failed' => '送货时间段未创建，请填写所有字段。',
            'create-success' => '送货时间段创建成功。',
            'date' => 'Date',
            'day' => '天',
            'day-saved' => '配送日已保存。请在下方添加其时间段。',
            'deactivate' => 'Deactivate',
            'delete-confirm' => '您确定要删除此时段吗？',
            'delete-failed' => '送货时间段未删除。',
            'delete-success' => '送货时间段删除成功。',
            'delivery-date-day' => '送货日期/天',
            'delivery-date-error' => '日期与星期不匹配',
            'delivery-orders' => '送货订单',
            'delivery-slots' => '送货时段',
            'delivery-time' => '送货时间',
            'delivery-time-slots' => '送货时间段',
            'disable' => '禁用',
            'edit' => 'Edit',
            'enable' => '启用',
            'end-time' => '结束时间',
            'end-time-exception' => '*结束时间必须大于开始时间',
            'from' => 'From',
            'full' => 'Full',
            'general' => '常规',
            'inactive' => 'Inactive',
            'minimum-time-updated' => 'Minimum required time updated for all slots.',
            'no-capacity' => 'No capacity — not bookable',
            'no-slots' => 'No delivery time slots have been created yet.',
            'past' => 'Past',
            'past-locked' => 'Past dates are locked and cannot be edited.',
            'quota' => 'Quota',
            'quota-hint' => 'Leave blank for 0. A slot with a quota of 0 accepts no bookings.',
            'quota-placeholder' => 'Quota',
            'quotas' => '配额',
            'save-btn' => '保存时间段',
            'save-row' => 'Save',
            'saving' => 'Saving…',
            'select-date' => '选择日期',
            'selected-count' => ':count selected',
            'settings' => '设置',
            'slot-count' => ':count slot(s)',
            'start-time' => '开始时间',
            'start-time-exception' => '*开始时间必须小于结束时间',
            'status' => '状态',
            'status-updated' => 'Status updated for :count slot(s).',
            'time-slots' => '时间段',
            'title' => '送货时间段',
            'to' => 'To',
            'today' => 'Today',
            'unsaved' => 'Unsaved',
            'update-success' => 'Delivery time slot updated successfully.',

            'btn' => [
                'add-time-slot' => '添加时间段',
                'delete' => '删除',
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
                'booked' => '预订',
                'slots' => '时间段',
            ],

            'days' => [
                'friday' => '星期五',
                'monday' => '星期一',
                'saturday' => '星期六',
                'sunday' => '星期日',
                'thursday' => '星期四',
                'tuesday' => '星期二',
                'wednesday' => '星期三',
            ],

            'errors' => [
                'already-created' => '送货时间段已存在。',
                'booked-delete' => 'A slot that already has bookings cannot be deleted. Set it to Inactive instead so it stops being offered at checkout.',
                'date-booked' => 'This day has bookings, so its date cannot be changed. Customers have already chosen it at checkout.',
                'date-taken' => 'Slots already exist on :date. Open that day to add slots to it.',
                'delivery-date-array' => '送货日期必须以有效的列表提供。',
                'delivery-date-each' => '每个送货日期都是必需的。',
                'delivery-date-required' => '至少需要选择一个送货日期。',
                'delivery-day-array' => '送货星期必须以有效的列表提供。',
                'delivery-day-each' => '每个送货星期都是必需的。',
                'delivery-day-required' => '至少需要选择一个送货星期。',
                'end-time-array' => '结束时间必须以有效的列表提供。',
                'end-time-each' => '请为每个时间段提供结束时间。',
                'end-time-required' => '每个时间段都需要结束时间。',
                'minimum-time-required' => '请指定送货前的最短准备时间。',
                'not-found' => 'That delivery time slot no longer exists.',
                'overlap' => 'This overlaps an existing slot (:start–:end) on the same date.',
                'overlap-short' => 'Overlaps an existing slot.',
                'past-date' => 'The delivery date cannot be in the past.',
                'past-delete' => 'A slot whose delivery date has already passed cannot be deleted.',
                'past-edit' => 'A slot whose delivery date has already passed cannot be edited.',
                'quota-array' => '配额必须以有效的列表提供。',
                'quota-below-booked' => 'Quota cannot be lower than the :booked booking(s) already taken on this slot.',
                'quota-each' => '每个时间段必须有配额值。',
                'quota-min' => '每个时间段的配额至少为 1。',
                'quota-numeric' => '配额值必须为数字。',
                'quota-required' => '每个时间段都需要配额。',
                'start-time-array' => '开始时间必须以有效的列表提供。',
                'start-time-each' => '请为每个时间段提供开始时间。',
                'start-time-error' => '同一天的开始时间必须不同。',
                'start-time-required' => '每个时间段都需要开始时间。',
                'status-array' => '状态必须以有效的列表提供。',
                'status-each' => '每个时间段必须有状态（启用/禁用）。',
                'status-required' => '每个时间段都需要状态。',
            ],

            'generator' => [
                'create' => 'Create Slots',
                'date' => 'Delivery Date',
            ],

            'minimum-required-time' => [
                'hint' => 'Applies to every slot. Orders placed fewer than this many days before a delivery date cannot use that slot.',
                'info' => '请输入天数，例如: 5。输入“0”表示当天',
                'minimum-time-exception' => '最少所需时间必须在 1 到 7 之间',
                'save' => 'Save',
                'title' => '订单处理所需的最少天数',
            ],
        ],

        'emails' => [
            'dear' => '尊敬的 :admin_name',

            'orders' => [
                'billing-address' => '账单地址',
                'carrier' => '承运商',
                'contact' => '联系方式',
                'discount' => '折扣',
                'excl-tax' => '不含税: ',
                'grand-total' => '总计',
                'name' => '名称',
                'payment' => '付款',
                'price' => '价格',
                'qty' => '数量',
                'shipping' => '配送',
                'shipping-address' => '送货地址',
                'shipping-handling' => '运费',
                'shipping-handling-excl-tax' => '运费（不含税）',
                'shipping-handling-incl-tax' => '运费（含税）',
                'sku' => 'SKU',
                'subtotal' => '小计',
                'subtotal-excl-tax' => '小计（不含税）',
                'subtotal-incl-tax' => '小计（含税）',
                'tax' => '税费',
                'tracking-number' => '追踪号码 : :tracking_number',

                'canceled' => [
                    'greeting' => '您已取消订单 :order_id ，下单时间 :created_at',
                    'subject' => '新订单取消',
                    'summary' => '订单摘要',
                    'title' => '订单已取消！',
                ],

                'created' => [
                    'greeting' => '您有一个新订单 :order_id ，下单时间 :created_at',
                    'subject' => '新订单确认',
                    'summary' => '订单摘要',
                    'title' => '订单确认！',
                ],

                'inventory-source' => [
                    'greeting' => '您已发货订单 :order_id ，下单时间 :created_at',
                    'subject' => '新发货确认',
                    'summary' => '发货摘要',
                    'title' => '订单已发货！',
                ],

                'invoiced' => [
                    'greeting' => '您的发票 #:invoice_id ，订单号 :order_id ，创建于 :created_at',
                    'subject' => '新发票确认',
                    'summary' => '发票摘要',
                    'title' => '发票确认！',
                ],

                'refunded' => [
                    'greeting' => '您已退款订单 :order_id ，下单时间 :created_at',
                    'subject' => '新退款确认',
                    'summary' => '退款摘要',
                    'title' => '订单已退款！',
                ],

                'shipped' => [
                    'greeting' => '您已发货订单 :order_id ，下单时间 :created_at',
                    'subject' => '新发货确认',
                    'summary' => '发货摘要',
                    'title' => '订单已发货！',
                ],
            ],
        ],

        'system' => [
            'display-time-format' => '显示时间格式',
            'display-total-days' => '显示总天数',
            'enable' => '启用',
            'error-message' => '错误信息',
            'minimum-time' => '订单处理所需最少时间',
            'success-message' => ':name 保存成功。',
            'total-days-info' => '请输入天数，例如: 7',

            'delivery-time-setting' => [
                'info' => '送货时间段允许客户根据自己的时间选择合适的配送时间。',
                'title' => '送货时间设置',
            ],

            'delivery-time-slot' => [
                'info' => '送货时间段。',
                'title' => '送货时间段',
            ],

            'setting' => [
                'info' => '设置送货时间段模块的配置和错误信息。',
                'title' => '设置',
            ],
        ],

        'zipcode' => [
            'back-btn' => '返回',
            'create-success' => '邮编创建成功。',
            'delete-success' => '邮编删除成功。',
            'update-success' => '邮编更新成功。',

            'create' => [
                'save-btn' => '保存邮编',
                'success' => '送货时间段邮编创建成功。',
                'title' => '创建送货时间段邮编',
                'zip-from' => '起始邮编',
                'zip-to' => '结束邮编',

                'status' => [
                    'title' => '状态',

                    'options' => [
                        'active' => '启用',
                        'inactive' => '禁用',
                    ],
                ],
            ],

            'edit' => [
                'save-btn' => '更新邮编',
                'title' => '编辑邮编',
                'update-success' => '邮编更新成功。',
                'zip-from' => '起始邮编',
                'zip-to' => '结束邮编',

                'status' => [
                    'title' => '状态',

                    'options' => [
                        'active' => '启用',
                        'inactive' => '禁用',
                    ],
                ],
            ],

            'index' => [
                'create-btn' => '新建',
                'title' => '邮编',

                'datagrid' => [
                    'delete' => '删除',
                    'edit' => '编辑',
                    'id' => 'ID',
                    'zip-from' => '起始邮编',
                    'zip-to' => '结束邮编',

                    'status' => [
                        'title' => '状态',

                        'options' => [
                            'active' => '启用',
                            'inactive' => '禁用',
                        ],
                    ],
                ],
            ],
        ],
    ],

    'shop' => [
        'no-slots' => 'Delivery is not available for this zip code.',
        'tracking-number' => '追踪号码',

        'checkout' => [
            'admin' => '管理员',
            'choose-date' => 'Choose a date',
            'choose-time' => 'Choose a time',
            'date-day' => '日期/天',
            'full' => 'Full',
            'message' => '没有可用的时间段。',
            'no-times' => 'No delivery windows left on this date.',
            'select-slot' => 'Please select a delivery slot to continue.',
            'selected' => 'Selected:',
            'seller' => '卖家',
            'shipping-method-required' => '“配送方式”字段为必填项。',
            'slots-left' => 'left',
            'time' => '时间',
            'time-slots' => '送货时间段',
        ],

        'customers' => [
            'account' => [
                'orders' => [
                    'delivery-date-day' => '送货日期/天',
                    'delivery-time' => '送货时间',
                ],
            ],
        ],

        'delivery-time-slot' => [
            'delivery-time-configuration' => '送货时间配置',
            'save-btn' => '保存',
            'title' => '送货时间段',
        ],

        'emails' => [
            'dear' => '亲爱的 :customer_name',

            'customer' => [
                'time-slots' => '时间段',
            ],

            'orders' => [
                'billing-address' => '账单地址',
                'carrier' => '承运商',
                'contact' => '联系方式',
                'delivery-time-slot' => '送货时间段',
                'delivery-time-slot-details' => ':date - :start 至 :end (:day)',
                'discount' => '折扣',
                'excl-tax' => '不含税: ',
                'grand-total' => '总计',
                'name' => '名称',
                'payment' => '付款',
                'price' => '价格',
                'qty' => '数量',
                'shipping' => '配送',
                'shipping-address' => '送货地址',
                'shipping-handling' => '运费',
                'shipping-handling-excl-tax' => '运费（不含税）',
                'shipping-handling-incl-tax' => '运费（含税）',
                'sku' => 'SKU',
                'subtotal' => '小计',
                'subtotal-excl-tax' => '小计（不含税）',
                'subtotal-incl-tax' => '小计（含税）',
                'tax' => '税费',
                'tracking-number' => '追踪号码 : :tracking_number',

                'canceled' => [
                    'greeting' => '您的订单 :order_id （下单时间 :created_at）已取消',
                    'subject' => '新订单取消',
                    'summary' => '订单摘要',
                    'title' => '订单已取消！',
                ],

                'commented' => [
                    'subject' => '新增评论',
                    'title' => '您的订单 :order_id （下单时间 :created_at）有新评论',
                ],

                'created' => [
                    'greeting' => '感谢您的订单 :order_id ，下单时间 :created_at',
                    'subject' => '新订单确认',
                    'summary' => '订单摘要',
                    'title' => '订单确认！',
                ],

                'invoiced' => [
                    'greeting' => '您的发票 #:invoice_id ，订单号 :order_id ，创建于 :created_at',
                    'subject' => '新发票确认',
                    'summary' => '发票摘要',
                    'title' => '发票确认！',
                ],

                'refunded' => [
                    'greeting' => '订单 :order_id （下单时间 :created_at）的退款已发起',
                    'subject' => '新退款确认',
                    'summary' => '退款摘要',
                    'title' => '订单已退款！',
                ],

                'shipped' => [
                    'greeting' => '您的订单 :order_id （下单时间 :created_at）已发货',
                    'subject' => '新发货确认',
                    'summary' => '发货摘要',
                    'title' => '订单已发货！',
                ],
            ],
        ],

        'product' => [
            'delivery' => [
                'available-slots' => '可用配送时间段',
                'check-availability' => '检查可用性',
                'checking' => '正在检查...',
                'date-day' => '日期',
                'delivery-slot-check' => '检查配送可用性',
                'enter-zipcode' => '输入您的邮编',
                'loading-slots' => '正在加载可用时间段...',
                'no-slots' => '该地区没有可用的配送时间段。',
                'time-slots' => '可用时间段',
                'title' => '送货时间段',
                'zipcode-placeholder' => '例如 123456',
            ],
        ],
    ],
];
