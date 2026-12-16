<?php

return [
    'admin' => [
        'acl' => [
            'create' => 'যোগ করুন',
            'delete' => 'মুছে ফেলুন',
            'edit' => 'সম্পাদনা',
            'index' => 'যোগ করুন',
            'manage' => 'Create & Edit',
            'settings' => 'সেটিংস',
            'view' => 'দেখুন',
        ],

        'datagrid' => [
            'action' => 'অ্যাকশন',
            'allowed-orders' => 'অনুমোদিত অর্ডার',
            'billed-to' => 'বিল করা হয়েছে',
            'customer-name' => 'গ্রাহকের নাম',
            'delivery-date' => 'ডেলিভারি তারিখ',
            'delivery-day' => 'ডেলিভারি দিন',
            'delivery-orders' => 'ডেলিভারি অর্ডার',
            'delivery-time-from' => 'ডেলিভারি সময় থেকে',
            'delivery-time-slots' => 'ডেলিভারি সময় স্লট',
            'delivery-time-to' => 'ডেলিভারি সময় পর্যন্ত',
            'end-time' => 'শেষ সময়',
            'guest' => 'অতিথি',
            'order' => 'অর্ডার#',
            'order-id' => 'অর্ডার আইডি',
            'per-page' => 'প্রতি পৃষ্ঠা',
            'select-action' => 'কার্যক্ষমতা নির্ধারণ করুন',
            'seller-name' => 'বিক্রেতার নাম',
            'shipped-to' => 'শিপ করা হয়েছে',
            'start-time' => 'শুরুর সময়',

            'status' => [
                'canceled' => 'বাতিল',
                'closed' => 'বন্ধ',
                'completed' => 'সম্পন্ন',
                'fraud' => 'প্রতারণা',
                'pending' => 'মুলতুবি',
                'pending-payment' => 'মুলতুবি পেমেন্ট',
                'processing' => 'প্রসেসিং',
                'title' => 'স্থিতি',
            ],
        ],

        'delivery-time-slot' => [
            'action' => 'অ্যাকশন',
            'activate' => 'Activate',
            'active' => 'Active',
            'add-slot' => 'Add Slot',
            'admin-delivery-time-slots' => 'অ্যাডমিন ডেলিভারি সময় স্লট',
            'back-btn' => 'ফিরে যান',
            'booked-locked' => 'Has bookings — deactivate instead of deleting',
            'booked-of' => ':booked of :quota booked',
            'cancel' => 'Cancel',
            'create-error' => 'মুছে ফেলার আগে দয়া করে ডেলিভারি সময় স্লট তৈরি করুন।',
            'create-failed' => 'ডেলিভারি সময় স্লট তৈরি হয়নি। দয়া করে সব ফিল্ড পূরণ করুন।',
            'create-success' => 'ডেলিভারি সময় স্লট সফলভাবে তৈরি হয়েছে।',
            'date' => 'Date',
            'day' => 'দিন',
            'day-saved' => 'ডেলিভারির দিন সংরক্ষিত হয়েছে। নিচে এর সময় স্লট যোগ করুন।',
            'deactivate' => 'Deactivate',
            'delete-confirm' => 'আপনি কি নিশ্চিত এই স্লটটি মুছে ফেলতে চান?',
            'delete-failed' => 'ডেলিভারি সময় স্লট মুছে ফেলা হয়নি।',
            'delete-success' => 'ডেলিভারি সময় স্লট সফলভাবে মুছে ফেলা হয়েছে।',
            'delivery-date-day' => 'ডেলিভারি তারিখ/দিন',
            'delivery-date-error' => 'তারিখ ও দিন মেলে না',
            'delivery-orders' => 'ডেলিভারি অর্ডার',
            'delivery-slots' => 'ডেলিভারি স্লট',
            'delivery-time' => 'ডেলিভারি সময়',
            'delivery-time-slots' => 'ডেলিভারি সময় স্লট',
            'disable' => 'নিষ্ক্রিয়',
            'edit' => 'Edit',
            'enable' => 'সক্রিয়',
            'end-time' => 'শেষ সময়',
            'end-time-exception' => '*শেষ সময় শুরুর সময়ের চেয়ে বেশি হতে হবে',
            'from' => 'From',
            'full' => 'Full',
            'general' => 'সাধারণ',
            'inactive' => 'Inactive',
            'minimum-time-updated' => 'Minimum required time updated for all slots.',
            'no-capacity' => 'No capacity — not bookable',
            'no-slots' => 'No delivery time slots have been created yet.',
            'past' => 'Past',
            'past-locked' => 'Past dates are locked and cannot be edited.',
            'quota' => 'Quota',
            'quota-hint' => 'Leave blank for 0. A slot with a quota of 0 accepts no bookings.',
            'quota-placeholder' => 'Quota',
            'quotas' => 'কোটা',
            'save-btn' => 'সময় স্লট সংরক্ষণ করুন',
            'save-row' => 'Save',
            'saving' => 'Saving…',
            'select-date' => 'তারিখ নির্বাচন করুন',
            'selected-count' => ':count selected',
            'settings' => 'সেটিংস',
            'slot-count' => ':count slot(s)',
            'start-time' => 'শুরুর সময়',
            'start-time-exception' => '*শুরুর সময় শেষ সময়ের চেয়ে কম হতে হবে',
            'status' => 'স্ট্যাটাস',
            'status-updated' => 'Status updated for :count slot(s).',
            'time-slots' => 'সময় স্লট',
            'title' => 'ডেলিভারি সময় স্লট',
            'to' => 'To',
            'today' => 'Today',
            'unsaved' => 'Unsaved',
            'update-success' => 'Delivery time slot updated successfully.',

            'btn' => [
                'add-time-slot' => 'সময় স্লট যোগ করুন',
                'delete' => 'মুছে ফেলুন',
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
                'booked' => 'বুকিং',
                'slots' => 'স্লট',
            ],

            'days' => [
                'friday' => 'শুক্রবার',
                'monday' => 'সোমবার',
                'saturday' => 'শনিবার',
                'sunday' => 'রবিবার',
                'thursday' => 'বৃহস্পতিবার',
                'tuesday' => 'মঙ্গলবার',
                'wednesday' => 'বুধবার',
            ],

            'errors' => [
                'already-created' => 'ডেলিভারি সময় স্লট ইতিমধ্যে তৈরি হয়েছে।',
                'booked-delete' => 'A slot that already has bookings cannot be deleted. Set it to Inactive instead so it stops being offered at checkout.',
                'date-booked' => 'This day has bookings, so its date cannot be changed. Customers have already chosen it at checkout.',
                'date-taken' => 'Slots already exist on :date. Open that day to add slots to it.',
                'delivery-date-array' => 'ডেলিভারি তারিখগুলি সঠিক তালিকায় দিতে হবে।',
                'delivery-date-each' => 'প্রত্যেক ডেলিভারি তারিখ আবশ্যক।',
                'delivery-date-required' => 'কমপক্ষে একটি ডেলিভারি তারিখ নির্বাচন করুন।',
                'delivery-day-array' => 'ডেলিভারি দিনগুলি সঠিক তালিকায় দিতে হবে।',
                'delivery-day-each' => 'প্রত্যেক ডেলিভারি দিন আবশ্যক।',
                'delivery-day-required' => 'কমপক্ষে একটি ডেলিভারি দিন নির্বাচন করুন।',
                'end-time-array' => 'শেষ সময়গুলি সঠিক তালিকায় দিতে হবে।',
                'end-time-each' => 'প্রত্যেক ডেলিভারি স্লটের জন্য শেষ সময় দিন।',
                'end-time-required' => 'প্রত্যেক ডেলিভারি স্লটের জন্য শেষ সময় আবশ্যক।',
                'minimum-time-required' => 'ডেলিভারির আগে ন্যূনতম প্রস্তুতির সময় নির্ধারণ করুন।',
                'not-found' => 'That delivery time slot no longer exists.',
                'overlap' => 'This overlaps an existing slot (:start–:end) on the same date.',
                'overlap-short' => 'Overlaps an existing slot.',
                'past-date' => 'The delivery date cannot be in the past.',
                'past-delete' => 'A slot whose delivery date has already passed cannot be deleted.',
                'past-edit' => 'A slot whose delivery date has already passed cannot be edited.',
                'quota-array' => 'কোটা তালিকা সঠিকভাবে দিতে হবে।',
                'quota-below-booked' => 'Quota cannot be lower than the :booked booking(s) already taken on this slot.',
                'quota-each' => 'প্রত্যেক ডেলিভারি স্লটে কোটা মান থাকতে হবে।',
                'quota-min' => 'প্রত্যেক ডেলিভারি স্লটে কোটা কমপক্ষে ১ হতে হবে।',
                'quota-numeric' => 'কোটা মান শুধুমাত্র সংখ্যা হতে হবে।',
                'quota-required' => 'প্রত্যেক সময় স্লটের জন্য কোটা আবশ্যক।',
                'start-time-array' => 'শুরুর সময়গুলি সঠিক তালিকায় দিতে হবে।',
                'start-time-each' => 'প্রত্যেক ডেলিভারি স্লটের জন্য শুরুর সময় দিন।',
                'start-time-error' => 'একই ডেলিভারি দিনের জন্য শুরুর সময় আলাদা হতে হবে।',
                'start-time-required' => 'প্রত্যেক ডেলিভারি স্লটের জন্য শুরুর সময় আবশ্যক।',
                'status-array' => 'স্ট্যাটাস তালিকা সঠিকভাবে দিতে হবে।',
                'status-each' => 'প্রত্যেক ডেলিভারি স্লটে স্ট্যাটাস (সক্রিয়/নিষ্ক্রিয়) থাকতে হবে।',
                'status-required' => 'প্রত্যেক ডেলিভারি স্লটের জন্য স্ট্যাটাস আবশ্যক।',
            ],

            'generator' => [
                'create' => 'Create Slots',
                'date' => 'Delivery Date',
            ],

            'minimum-required-time' => [
                'hint' => 'Applies to every slot. Orders placed fewer than this many days before a delivery date cannot use that slot.',
                'info' => 'দিনের সংখ্যা লিখুন, যেমন: ৫। এবং \\\\\"শূন্য\\\\\" বর্তমান দিন হিসেবে গণ্য হবে',
                'minimum-time-exception' => 'ন্যূনতম সময় ১ থেকে ৭ এর মধ্যে হতে হবে',
                'save' => 'Save',
                'title' => 'শিপমেন্টের জন্য প্রসেসিংয়ে ন্যূনতম দিন',
            ],
        ],

        'emails' => [
            'dear' => 'প্রিয় :admin_name',

            'orders' => [
                'billing-address' => 'বিলিং ঠিকানা',
                'carrier' => 'ক্যারিয়ার',
                'contact' => 'যোগাযোগ',
                'discount' => 'ডিসকাউন্ট',
                'excl-tax' => 'কর ব্যতীত: ',
                'grand-total' => 'মোট',
                'name' => 'নাম',
                'payment' => 'পেমেন্ট',
                'price' => 'মূল্য',
                'qty' => 'পরিমাণ',
                'shipping' => 'শিপিং',
                'shipping-address' => 'শিপিং ঠিকানা',
                'shipping-handling' => 'শিপিং হ্যান্ডলিং',
                'shipping-handling-excl-tax' => 'শিপিং হ্যান্ডলিং (কর ব্যতীত)',
                'shipping-handling-incl-tax' => 'শিপিং হ্যান্ডলিং (করসহ)',
                'sku' => 'SKU',
                'subtotal' => 'সাবটোটাল',
                'subtotal-excl-tax' => 'সাবটোটাল (কর ব্যতীত)',
                'subtotal-incl-tax' => 'সাবটোটাল (করসহ)',
                'tax' => 'কর',
                'tracking-number' => 'ট্র্যাকিং নম্বর : :tracking_number',

                'canceled' => [
                    'greeting' => 'আপনি :order_id অর্ডার, :created_at তারিখে বাতিল করেছেন',
                    'subject' => 'নতুন অর্ডার বাতিল',
                    'summary' => 'অর্ডারের সারাংশ',
                    'title' => 'অর্ডার বাতিল!',
                ],

                'created' => [
                    'greeting' => 'আপনার নতুন অর্ডার :order_id, :created_at তারিখে এসেছে',
                    'subject' => 'নতুন অর্ডার নিশ্চিতকরণ',
                    'summary' => 'অর্ডারের সারাংশ',
                    'title' => 'অর্ডার নিশ্চিতকরণ!',
                ],

                'inventory-source' => [
                    'greeting' => 'আপনি অর্ডার :order_id, :created_at তারিখে পাঠিয়েছেন',
                    'subject' => 'নতুন শিপমেন্ট নিশ্চিতকরণ',
                    'summary' => 'শিপমেন্টের সারাংশ',
                    'title' => 'অর্ডার পাঠানো হয়েছে!',
                ],

                'invoiced' => [
                    'greeting' => 'আপনার ইনভয়েস #:invoice_id, অর্ডার :order_id, :created_at তারিখে তৈরি হয়েছে',
                    'subject' => 'নতুন ইনভয়েস নিশ্চিতকরণ',
                    'summary' => 'ইনভয়েসের সারাংশ',
                    'title' => 'ইনভয়েস নিশ্চিতকরণ!',
                ],

                'refunded' => [
                    'greeting' => 'আপনি :order_id অর্ডার, :created_at তারিখে ফেরত দিয়েছেন',
                    'subject' => 'নতুন ফেরত নিশ্চিতকরণ',
                    'summary' => 'ফেরতের সারাংশ',
                    'title' => 'অর্ডার ফেরত!',
                ],

                'shipped' => [
                    'greeting' => 'আপনি অর্ডার :order_id, :created_at তারিখে পাঠিয়েছেন',
                    'subject' => 'নতুন শিপমেন্ট নিশ্চিতকরণ',
                    'summary' => 'শিপমেন্টের সারাংশ',
                    'title' => 'অর্ডার পাঠানো হয়েছে!',
                ],
            ],
        ],

        'system' => [
            'display-time-format' => 'সময় ফরম্যাট দেখান',
            'display-total-days' => 'মোট দিন দেখান',
            'enable' => 'সক্রিয়',
            'error-message' => 'ত্রুটির বার্তা',
            'minimum-time' => 'অর্ডার প্রসেসে ন্যূনতম সময়',
            'success-message' => ':name সফলভাবে সংরক্ষিত হয়েছে।',
            'total-days-info' => 'দিনের সংখ্যা লিখুন, যেমন: ৭',

            'delivery-time-setting' => [
                'info' => 'ডেলিভারি সময়-স্লট গ্রাহকদের তাদের সুবিধামত ডেলিভারি বা পরিষেবার জন্য পছন্দের সময় স্লট নির্বাচন করতে দেয়।',
                'title' => 'ডেলিভারি সময় সেটিং',
            ],

            'delivery-time-slot' => [
                'info' => 'ডেলিভারি সময় স্লট।',
                'title' => 'ডেলিভারি সময় স্লট',
            ],

            'setting' => [
                'info' => 'ডেলিভারি সময় স্লট মডিউলের জন্য কনফিগারেশন সেটিং এবং ত্রুটির বার্তা নির্ধারণ করুন।',
                'title' => 'সেটিংস',
            ],
        ],

        'zipcode' => [
            'back-btn' => 'পিছনে যান',
            'create-success' => 'জিপ কোড সফলভাবে তৈরি হয়েছে।',
            'delete-success' => 'জিপ কোড সফলভাবে মুছে ফেলা হয়েছে।',
            'update-success' => 'জিপ কোড সফলভাবে আপডেট হয়েছে।',

            'create' => [
                'save-btn' => 'জিপ কোড সংরক্ষণ করুন',
                'success' => 'ডেলিভারি সময় স্লট জিপ কোড সফলভাবে তৈরি হয়েছে।',
                'title' => 'ডেলিভারি সময় স্লট জিপ কোড তৈরি করুন',
                'zip-from' => 'জিপ থেকে',
                'zip-to' => 'জিপ পর্যন্ত',

                'status' => [
                    'title' => 'স্ট্যাটাস',

                    'options' => [
                        'active' => 'সক্রিয়',
                        'inactive' => 'নিষ্ক্রিয়',
                    ],
                ],
            ],

            'edit' => [
                'save-btn' => 'জিপ কোড আপডেট করুন',
                'title' => 'জিপ কোড সম্পাদনা করুন',
                'update-success' => 'জিপ কোড সফলভাবে আপডেট হয়েছে।',
                'zip-from' => 'জিপ থেকে',
                'zip-to' => 'জিপ পর্যন্ত',

                'status' => [
                    'title' => 'স্ট্যাটাস',

                    'options' => [
                        'active' => 'সক্রিয়',
                        'inactive' => 'নিষ্ক্রিয়',
                    ],
                ],
            ],

            'index' => [
                'create-btn' => 'নতুন তৈরি করুন',
                'title' => 'জিপ কোড',

                'datagrid' => [
                    'delete' => 'মুছে ফেলুন',
                    'edit' => 'সম্পাদনা',
                    'id' => 'আইডি',
                    'zip-from' => 'জিপ থেকে',
                    'zip-to' => 'জিপ পর্যন্ত',

                    'status' => [
                        'title' => 'স্ট্যাটাস',

                        'options' => [
                            'active' => 'সক্রিয়',
                            'inactive' => 'নিষ্ক্রিয়',
                        ],
                    ],
                ],
            ],
        ],
    ],

    'shop' => [
        'no-slots' => 'Delivery is not available for this zip code.',
        'tracking-number' => 'ট্র্যাকিং নম্বর',

        'checkout' => [
            'admin' => 'অ্যাডমিন',
            'choose-date' => 'Choose a date',
            'choose-time' => 'Choose a time',
            'date-day' => 'দিন/তারিখ',
            'full' => 'Full',
            'message' => 'কোনো সময় স্লট পাওয়া যায়নি।',
            'no-times' => 'No delivery windows left on this date.',
            'select-slot' => 'Please select a delivery slot to continue.',
            'selected' => 'Selected:',
            'seller' => 'বিক্রেতা',
            'shipping-method-required' => '\\\\\"শিপিং পদ্ধতি\\\\\" ফিল্ডটি আবশ্যক।',
            'slots-left' => 'left',
            'time' => 'সময়',
            'time-slots' => 'ডেলিভারি সময় স্লট',
        ],

        'customers' => [
            'account' => [
                'orders' => [
                    'delivery-date-day' => 'ডেলিভারি তারিখ/দিন',
                    'delivery-time' => 'ডেলিভারি সময়',
                ],
            ],
        ],

        'delivery-time-slot' => [
            'delivery-time-configuration' => 'সময় ডেলিভারি কনফিগারেশন',
            'save-btn' => 'সংরক্ষণ করুন',
            'title' => 'ডেলিভারি সময় স্লট',
        ],

        'emails' => [
            'dear' => 'প্রিয় :customer_name',

            'customer' => [
                'time-slots' => 'সময় স্লট',
            ],

            'orders' => [
                'billing-address' => 'বিলিং ঠিকানা',
                'carrier' => 'ক্যারিয়ার',
                'contact' => 'যোগাযোগ',
                'delivery-time-slot' => 'ডেলিভারি সময় স্লট',
                'delivery-time-slot-details' => ':date - :start থেকে :end (:day)',
                'discount' => 'ডিসকাউন্ট',
                'excl-tax' => 'কর ব্যতীত: ',
                'grand-total' => 'মোট',
                'name' => 'নাম',
                'payment' => 'পেমেন্ট',
                'price' => 'মূল্য',
                'qty' => 'পরিমাণ',
                'shipping' => 'শিপিং',
                'shipping-address' => 'শিপিং ঠিকানা',
                'shipping-handling' => 'শিপিং হ্যান্ডলিং',
                'shipping-handling-excl-tax' => 'শিপিং হ্যান্ডলিং (কর ব্যতীত)',
                'shipping-handling-incl-tax' => 'শিপিং হ্যান্ডলিং (করসহ)',
                'sku' => 'SKU',
                'subtotal' => 'সাবটোটাল',
                'subtotal-excl-tax' => 'সাবটোটাল (কর ব্যতীত)',
                'subtotal-incl-tax' => 'সাবটোটাল (করসহ)',
                'tax' => 'কর',
                'tracking-number' => 'ট্র্যাকিং নম্বর : :tracking_number',

                'canceled' => [
                    'greeting' => 'আপনার অর্ডার :order_id, :created_at তারিখে বাতিল হয়েছে',
                    'subject' => 'নতুন অর্ডার বাতিল',
                    'summary' => 'অর্ডারের সারাংশ',
                    'title' => 'অর্ডার বাতিল!',
                ],

                'commented' => [
                    'subject' => 'নতুন মন্তব্য যোগ হয়েছে',
                    'title' => 'আপনার অর্ডার :order_id, :created_at তারিখে নতুন মন্তব্য যোগ হয়েছে',
                ],

                'created' => [
                    'greeting' => 'আপনার অর্ডার :order_id, :created_at তারিখে দেওয়া হয়েছে',
                    'subject' => 'নতুন অর্ডার নিশ্চিতকরণ',
                    'summary' => 'অর্ডারের সারাংশ',
                    'title' => 'অর্ডার নিশ্চিতকরণ!',
                ],

                'invoiced' => [
                    'greeting' => 'আপনার ইনভয়েস #:invoice_id, অর্ডার :order_id, :created_at তারিখে তৈরি হয়েছে',
                    'subject' => 'নতুন ইনভয়েস নিশ্চিতকরণ',
                    'summary' => 'ইনভয়েসের সারাংশ',
                    'title' => 'ইনভয়েস নিশ্চিতকরণ!',
                ],

                'refunded' => [
                    'greeting' => ':order_id অর্ডারের জন্য ফেরত শুরু হয়েছে, :created_at তারিখে',
                    'subject' => 'নতুন ফেরত নিশ্চিতকরণ',
                    'summary' => 'ফেরতের সারাংশ',
                    'title' => 'অর্ডার ফেরত!',
                ],

                'shipped' => [
                    'greeting' => 'আপনার অর্ডার :order_id, :created_at তারিখে পাঠানো হয়েছে',
                    'subject' => 'নতুন শিপমেন্ট নিশ্চিতকরণ',
                    'summary' => 'শিপমেন্টের সারাংশ',
                    'title' => 'অর্ডার পাঠানো হয়েছে!',
                ],
            ],
        ],

        'product' => [
            'delivery' => [
                'available-slots' => 'উপলব্ধ ডেলিভারি স্লট',
                'check-availability' => 'উপলব্ধতা পরীক্ষা করুন',
                'checking' => 'পরীক্ষা হচ্ছে...',
                'date-day' => 'তারিখ',
                'delivery-slot-check' => 'ডেলিভারি উপলব্ধতা পরীক্ষা করুন',
                'enter-zipcode' => 'আপনার জিপকোড লিখুন',
                'loading-slots' => 'উপলব্ধ ডেলিভারি স্লট লোড হচ্ছে...',
                'no-slots' => 'এই এলাকায় কোনো ডেলিভারি স্লট নেই।',
                'time-slots' => 'উপলব্ধ সময় স্লট',
                'title' => 'ডেলিভারি সময় স্লট',
                'zipcode-placeholder' => 'যেমন: 123456',
            ],
        ],
    ],
];
