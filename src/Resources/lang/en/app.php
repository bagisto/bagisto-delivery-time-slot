<?php

return [
    'admin' => [
        'acl' => [
            'create' => 'Create',
            'delete' => 'Delete',
            'edit' => 'Edit',
            'index' => 'Create',
            'manage' => 'Create & Edit',
            'settings' => 'Settings',
            'view' => 'View',
        ],

        'datagrid' => [
            'action' => 'Actions',
            'allowed-orders' => 'Allowed Orders',
            'billed-to' => 'Billed To',
            'customer-name' => 'Customer Name',
            'delivery-date' => 'Delivery Date',
            'delivery-day' => 'Delivery Day',
            'delivery-orders' => 'Delivery Orders',
            'delivery-time-from' => 'Delivery Time From',
            'delivery-time-slots' => 'Delivery Time Slots',
            'delivery-time-to' => 'Delivery Time To',
            'end-time' => 'End Time',
            'guest' => 'Guest',
            'order' => 'Order#',
            'order-id' => 'Order ID',
            'per-page' => 'Per Page',
            'select-action' => 'Select Action',
            'seller-name' => 'Seller Name',
            'shipped-to' => 'Shipped To',
            'start-time' => 'Start Time',

            'status' => [
                'canceled' => 'Canceled',
                'closed' => 'Closed',
                'completed' => 'Completed',
                'fraud' => 'Fraud',
                'pending' => 'Pending',
                'pending-payment' => 'Pending Payment',
                'processing' => 'Processing',
                'title' => 'Status',
            ],
        ],

        'delivery-time-slot' => [
            'action' => 'Action',
            'activate' => 'Activate',
            'active' => 'Active',
            'add-slot' => 'Add Slot',
            'admin-delivery-time-slots' => 'Admin Delivery Time Slots',
            'back-btn' => 'Back',
            'booked-locked' => 'Has bookings — deactivate instead of deleting',
            'booked-of' => ':booked of :quota booked',
            'cancel' => 'Cancel',
            'create-error' => 'Please create delivery time slots before deleting.',
            'create-failed' => 'Delivery Time Slots not created.Please fill all the fields.',
            'create-success' => 'Delivery Time Slots Created Successfully.',
            'date' => 'Date',
            'day' => 'Day',
            'day-saved' => 'Delivery day saved. Add its time slots below.',
            'deactivate' => 'Deactivate',
            'delete-confirm' => 'Are you sure you want to delete this slot?',
            'delete-failed' => 'Delivery Time Slots not deleted.',
            'delete-success' => 'Delivery Time Slots deleted Successfully.',
            'delivery-date-day' => 'Delivery Date/Day',
            'delivery-date-error' => 'Date and day doesn\'t match',
            'delivery-orders' => 'Delivery Orders',
            'delivery-slots' => 'Delivery Slots',
            'delivery-time' => 'Delivery-Time',
            'delivery-time-slots' => 'Delivery Time Slots',
            'disable' => 'Disable',
            'edit' => 'Edit',
            'enable' => 'Enable',
            'end-time' => 'End Time',
            'end-time-exception' => '*End time should be greater than Start time',
            'from' => 'From',
            'full' => 'Full',
            'general' => 'General',
            'inactive' => 'Inactive',
            'minimum-time-updated' => 'Minimum required time updated for all slots.',
            'no-capacity' => 'No capacity — not bookable',
            'no-slots' => 'No delivery time slots have been created yet.',
            'past' => 'Past',
            'past-locked' => 'Past dates are locked and cannot be edited.',
            'quota' => 'Quota',
            'quota-hint' => 'Leave blank for 0. A slot with a quota of 0 accepts no bookings.',
            'quota-placeholder' => 'Quota',
            'quotas' => 'Quotas',
            'save-btn' => 'Save Time Slots',
            'save-row' => 'Save',
            'saving' => 'Saving…',
            'select-date' => 'Select Date',
            'selected-count' => ':count selected',
            'settings' => 'Settings',
            'slot-count' => ':count slot(s)',
            'start-time' => 'Start Time',
            'start-time-exception' => '*Start time should be less than end time',
            'status' => 'Status',
            'status-updated' => 'Status updated for :count slot(s).',
            'time-slots' => 'Time Slots',
            'title' => 'Delivery Time Slot',
            'to' => 'To',
            'today' => 'Today',
            'unsaved' => 'Unsaved',
            'update-success' => 'Delivery time slot updated successfully.',

            'btn' => [
                'add-time-slot' => 'Add Time Slot',
                'delete' => 'Delete',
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
                'booked' => 'Bookings',
                'slots' => 'Slots',
            ],

            'days' => [
                'friday' => 'Friday',
                'monday' => 'Monday',
                'saturday' => 'Saturday',
                'sunday' => 'Sunday',
                'thursday' => 'Thursday',
                'tuesday' => 'Tuesday',
                'wednesday' => 'Wednesday',
            ],

            'errors' => [
                'already-created' => 'Delivery Time Slot Already created.',
                'booked-delete' => 'A slot that already has bookings cannot be deleted. Set it to Inactive instead so it stops being offered at checkout.',
                'date-booked' => 'This day has bookings, so its date cannot be changed. Customers have already chosen it at checkout.',
                'date-taken' => 'Slots already exist on :date. Open that day to add slots to it.',
                'delivery-date-array' => 'Delivery dates must be provided in a valid list.',
                'delivery-date-each' => 'Each delivery date entry is required.',
                'delivery-date-required' => 'At least one delivery date must be selected.',
                'delivery-day-array' => 'Delivery days must be provided in a valid list.',
                'delivery-day-each' => 'Each delivery day entry is required.',
                'delivery-day-required' => 'At least one delivery day must be selected.',
                'end-time-array' => 'End times must be provided in a valid list.',
                'end-time-each' => 'Please provide an end time for every delivery slot.',
                'end-time-required' => 'End time is required for each delivery slot.',
                'minimum-time-required' => 'Please specify the minimum preparation time before delivery.',
                'not-found' => 'That delivery time slot no longer exists.',
                'overlap' => 'This overlaps an existing slot (:start–:end) on the same date.',
                'overlap-short' => 'Overlaps an existing slot.',
                'past-date' => 'The delivery date cannot be in the past.',
                'past-delete' => 'A slot whose delivery date has already passed cannot be deleted.',
                'past-edit' => 'A slot whose delivery date has already passed cannot be edited.',
                'quota-array' => 'Delivery quotas must be provided in a valid list.',
                'quota-below-booked' => 'Quota cannot be lower than the :booked booking(s) already taken on this slot.',
                'quota-each' => 'Each delivery slot must have a quota value.',
                'quota-min' => 'Quota must be at least 1 per delivery slot.',
                'quota-numeric' => 'Quota values must be numbers only.',
                'quota-required' => 'Delivery quota is required for each time slot.',
                'start-time-array' => 'Start times must be provided in a valid list.',
                'start-time-each' => 'Please provide a start time for every delivery slot.',
                'start-time-error' => 'Start time should be different for the same delivery day.',
                'start-time-required' => 'Start time is required for each delivery slot.',
                'status-array' => 'Statuses must be provided in a valid list.',
                'status-each' => 'Each delivery slot must have a status (active/inactive).',
                'status-required' => 'Status is required for each delivery slot.',
            ],

            'generator' => [
                'create' => 'Create Slots',
                'date' => 'Delivery Date',
            ],

            'minimum-required-time' => [
                'hint' => 'Applies to every slot. Orders placed fewer than this many days before a delivery date cannot use that slot.',
                'info' => 'Enter number of days, e.g: 5. And \\\\\"zero\\\\\" will consider as current day',
                'minimum-time-exception' => 'The minimum required time must be  between 1 and 7',
                'save' => 'Save',
                'title' => 'Minimum days required in order processing for shipment',
            ],
        ],

        'emails' => [
            'dear' => 'Dear :admin_name',

            'orders' => [
                'billing-address' => 'Billing Address',
                'carrier' => 'Carrier',
                'contact' => 'Contact',
                'discount' => 'Discount',
                'excl-tax' => 'Excl. Tax: ',
                'grand-total' => 'Grand Total',
                'name' => 'Name',
                'payment' => 'Payment',
                'price' => 'Price',
                'qty' => 'Qty',
                'shipping' => 'Shipping',
                'shipping-address' => 'Shipping Address',
                'shipping-handling' => 'Shipping Handling',
                'shipping-handling-excl-tax' => 'Shipping Handling (Excl. Tax)',
                'shipping-handling-incl-tax' => 'Shipping Handling (Incl. Tax)',
                'sku' => 'SKU',
                'subtotal' => 'Subtotal',
                'subtotal-excl-tax' => 'Subtotal (Excl. Tax)',
                'subtotal-incl-tax' => 'Subtotal (Incl. Tax)',
                'tax' => 'Tax',
                'tracking-number' => 'Tracking Number : :tracking_number',

                'canceled' => [
                    'greeting' => 'You have canceled the order :order_id placed on :created_at',
                    'subject' => 'New Order Canceled',
                    'summary' => 'Summary of Order',
                    'title' => 'Order Canceled!',
                ],

                'created' => [
                    'greeting' => 'You have a new Order :order_id placed on :created_at',
                    'subject' => 'New Order Confirmation',
                    'summary' => 'Summary of Order',
                    'title' => 'Order Confirmation!',
                ],

                'inventory-source' => [
                    'greeting' => 'You have shipped the order :order_id placed on :created_at',
                    'subject' => 'New Shipment Confirmation',
                    'summary' => 'Summary of Shipment',
                    'title' => 'Order Shipped!',
                ],

                'invoiced' => [
                    'greeting' => 'Your invoice #:invoice_id for order :order_id created on :created_at',
                    'subject' => 'New Invoice Confirmation',
                    'summary' => 'Summary of Invoice',
                    'title' => 'Invoice Confirmation!',
                ],

                'refunded' => [
                    'greeting' => 'You have refunded for order :order_id placed on :created_at',
                    'subject' => 'New Refund Confirmation',
                    'summary' => 'Summary of Refund',
                    'title' => 'Order Refunded!',
                ],

                'shipped' => [
                    'greeting' => 'You have shipped the order :order_id placed on :created_at',
                    'subject' => 'New Shipment Confirmation',
                    'summary' => 'Summary of Shipment',
                    'title' => 'Order Shipped!',
                ],
            ],
        ],

        'system' => [
            'display-time-format' => 'Display Time Format',
            'display-total-days' => 'Display Total Days',
            'enable' => 'Enable',
            'error-message' => 'Error Message',
            'minimum-time' => 'Minimum Required Time in Order Process',
            'success-message' => ':name Saved successfully.',
            'total-days-info' => 'Enter number of days, e.g: 7',

            'delivery-time-setting' => [
                'info' => 'Delivery Time-slot allows customers to select their preferred time slots for delivery or services based on their availability or convenience.',
                'title' => 'Delivery Time Setting',
            ],

            'delivery-time-slot' => [
                'info' => 'Delivery Time Slot.',
                'title' => 'Delivery Time Slot',
            ],

            'setting' => [
                'info' => 'Set configuration setting and error messages for Delivery Time Slot module.',
                'title' => 'Settings',
            ],
        ],

        'zipcode' => [
            'back-btn' => 'Back',
            'create-success' => 'Zip Code created successfully.',
            'delete-success' => 'Zip Code deleted successfully.',
            'update-success' => 'Zip Code updated successfully.',

            'create' => [
                'save-btn' => 'Save Zip Code',
                'success' => 'Delivery Time Slot Zip Code created successfully.',
                'title' => 'Create Delivery Time Slot Zip Code',
                'zip-from' => 'Zip From',
                'zip-to' => 'Zip To',

                'status' => [
                    'title' => 'Status',

                    'options' => [
                        'active' => 'Active',
                        'inactive' => 'Inactive',
                    ],
                ],
            ],

            'edit' => [
                'save-btn' => 'Update Zip Code',
                'title' => 'Edit Zip Code',
                'update-success' => 'Zip Code updated successfully.',
                'zip-from' => 'Zip From',
                'zip-to' => 'Zip To',

                'status' => [
                    'title' => 'Status',

                    'options' => [
                        'active' => 'Active',
                        'inactive' => 'Inactive',
                    ],
                ],
            ],

            'index' => [
                'create-btn' => 'Create New',
                'title' => 'Zip Codes',

                'datagrid' => [
                    'delete' => 'Delete',
                    'edit' => 'Edit',
                    'id' => 'ID',
                    'zip-from' => 'Zip From',
                    'zip-to' => 'Zip To',

                    'status' => [
                        'title' => 'Status',

                        'options' => [
                            'active' => 'Active',
                            'inactive' => 'Inactive',
                        ],
                    ],
                ],
            ],
        ],
    ],

    'shop' => [
        'no-slots' => 'Delivery is not available for this zip code.',
        'tracking-number' => 'Tracking Number',

        'checkout' => [
            'admin' => 'Admin',
            'choose-date' => 'Choose a date',
            'choose-time' => 'Choose a time',
            'date-day' => 'Day/Date',
            'full' => 'Full',
            'message' => 'No Time Slot available.',
            'no-times' => 'No delivery windows left on this date.',
            'select-slot' => 'Please select a delivery slot to continue.',
            'selected' => 'Selected:',
            'seller' => 'Seller',
            'shipping-method-required' => 'The \\\\\"Shipping Method\\\\\" field is required.',
            'slots-left' => 'left',
            'time' => 'Time',
            'time-slots' => 'Delivery Time Slots',
        ],

        'customers' => [
            'account' => [
                'orders' => [
                    'delivery-date-day' => 'Delivery Date/Day',
                    'delivery-time' => 'Delivery Time',
                ],
            ],
        ],

        'delivery-time-slot' => [
            'delivery-time-configuration' => 'Time Delivery Configuration',
            'save-btn' => 'Save',
            'title' => 'Delivery Time Slot',
        ],

        'emails' => [
            'dear' => 'Dear :customer_name',

            'customer' => [
                'time-slots' => 'Time Slots',
            ],

            'orders' => [
                'billing-address' => 'Billing Address',
                'carrier' => 'Carrier',
                'contact' => 'Contact',
                'delivery-time-slot' => 'Delivery Time Slot',
                'delivery-time-slot-details' => ':date - :start to :end (:day)',
                'discount' => 'Discount',
                'excl-tax' => 'Excl. Tax: ',
                'grand-total' => 'Grand Total',
                'name' => 'Name',
                'payment' => 'Payment',
                'price' => 'Price',
                'qty' => 'Qty',
                'shipping' => 'Shipping',
                'shipping-address' => 'Shipping Address',
                'shipping-handling' => 'Shipping Handling',
                'shipping-handling-excl-tax' => 'Shipping Handling (Excl. Tax)',
                'shipping-handling-incl-tax' => 'Shipping Handling (Incl. Tax)',
                'sku' => 'SKU',
                'subtotal' => 'Subtotal',
                'subtotal-excl-tax' => 'Subtotal (Excl. Tax)',
                'subtotal-incl-tax' => 'Subtotal (Incl. Tax)',
                'tax' => 'Tax',
                'tracking-number' => 'Tracking Number : :tracking_number',

                'canceled' => [
                    'greeting' => 'Your Order :order_id placed on :created_at has been canceled',
                    'subject' => 'New Order Canceled',
                    'summary' => 'Summary of Order',
                    'title' => 'Order Canceled!',
                ],

                'commented' => [
                    'subject' => 'New comment Added',
                    'title' => 'New comment added to your order :order_id placed on :created_at',
                ],

                'created' => [
                    'greeting' => 'Thanks for your Order :order_id placed on :created_at',
                    'subject' => 'New Order Confirmation',
                    'summary' => 'Summary of Order',
                    'title' => 'Order Confirmation!',
                ],

                'invoiced' => [
                    'greeting' => 'Your invoice #:invoice_id for Order :order_id created on :created_at',
                    'subject' => 'New Invoice Confirmation',
                    'summary' => 'Summary of Invoice',
                    'title' => 'Invoice Confirmation!',
                ],

                'refunded' => [
                    'greeting' => 'Refund has been initiated for the :order_id placed on :created_at',
                    'subject' => 'New Refund Confirmation',
                    'summary' => 'Summary of Refund',
                    'title' => 'Order Refunded!',
                ],

                'shipped' => [
                    'greeting' => 'Your order :order_id placed on :created_at has been shipped',
                    'subject' => 'New Shipment Confirmation',
                    'summary' => 'Summary of Shipment',
                    'title' => 'Order Shipped!',
                ],
            ],
        ],

        'product' => [
            'delivery' => [
                'available-slots' => 'Available Delivery Slots',
                'check-availability' => 'Check Availability',
                'checking' => 'Checking...',
                'date-day' => 'Date',
                'delivery-slot-check' => 'Check Delivery Availability',
                'enter-zipcode' => 'Enter your Zipcode',
                'loading-slots' => 'Loading available delivery slots...',
                'no-slots' => 'No delivery slots available for this area.',
                'time-slots' => 'Available Time Slots',
                'title' => 'Delivery Time Slots',
                'zipcode-placeholder' => 'e.g. 123456',
            ],
        ],
    ],
];
