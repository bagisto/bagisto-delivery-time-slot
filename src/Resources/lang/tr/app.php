<?php

return [
    'admin' => [
        'acl' => [
            'create' => 'Yaratmak',
            'delete' => 'Sil',
            'edit' => 'Düzenle',
            'index' => 'Yaratmak',
            'manage' => 'Create & Edit',
            'settings' => 'Ayarlar',
            'view' => 'Görüntüle',
        ],

        'datagrid' => [
            'action' => 'Eylemler',
            'allowed-orders' => 'İzin Verilen Siparişler',
            'billed-to' => 'Faturalandırılan',
            'customer-name' => 'Müşteri Adı',
            'delivery-date' => 'Teslimat Tarihi',
            'delivery-day' => 'Teslimat Günü',
            'delivery-orders' => 'Teslimat Siparişleri',
            'delivery-time-from' => 'Teslimat Zamanı Başlangıç',
            'delivery-time-slots' => 'Teslimat Zaman Aralıkları',
            'delivery-time-to' => 'Teslimat Zamanı Bitiş',
            'end-time' => 'Bitiş Zamanı',
            'guest' => 'Misafir',
            'order' => 'Sipariş #',
            'order-id' => 'Sipariş ID',
            'per-page' => 'Sayfa başına',
            'select-action' => 'Eylem Seç',
            'seller-name' => 'Satıcı Adı',
            'shipped-to' => 'Gönderilen',
            'start-time' => 'Başlangıç Zamanı',

            'status' => [
                'canceled' => 'İptal Edildi',
                'closed' => 'Kapatıldı',
                'completed' => 'Tamamlandı',
                'fraud' => 'Dolandırıcılık',
                'pending' => 'Bekliyor',
                'pending-payment' => 'Ödeme Bekliyor',
                'processing' => 'İşleniyor',
                'title' => 'Durum',
            ],
        ],

        'delivery-time-slot' => [
            'action' => 'Eylem',
            'activate' => 'Activate',
            'active' => 'Active',
            'add-slot' => 'Add Slot',
            'admin-delivery-time-slots' => 'Yönetici Teslimat Zaman Aralıkları',
            'back-btn' => 'Geri',
            'booked-locked' => 'Has bookings — deactivate instead of deleting',
            'booked-of' => ':booked of :quota booked',
            'cancel' => 'Cancel',
            'create-error' => 'Lütfen silmeden önce teslimat zaman aralıkları oluşturun.',
            'create-failed' => 'Teslimat zaman aralıkları oluşturulamadı. Lütfen tüm alanları doldurun.',
            'create-success' => 'Teslimat zaman aralıkları başarıyla oluşturuldu.',
            'date' => 'Date',
            'day' => 'Gün',
            'day-saved' => 'Teslimat günü kaydedildi. Zaman aralıklarını aşağıya ekleyin.',
            'deactivate' => 'Deactivate',
            'delete-confirm' => 'Bu zaman aralığını silmek istediğinizden emin misiniz?',
            'delete-failed' => 'Teslimat zaman aralıkları silinemedi.',
            'delete-success' => 'Teslimat zaman aralıkları başarıyla silindi.',
            'delivery-date-day' => 'Teslimat Tarihi/Günü',
            'delivery-date-error' => 'Tarih ve gün uyuşmuyor',
            'delivery-orders' => 'Teslimat Siparişleri',
            'delivery-slots' => 'Teslimat Aralıkları',
            'delivery-time' => 'Teslimat Zamanı',
            'delivery-time-slots' => 'Teslimat Zaman Aralıkları',
            'disable' => 'Devre Dışı Bırak',
            'edit' => 'Edit',
            'enable' => 'Etkinleştir',
            'end-time' => 'Bitiş Zamanı',
            'end-time-exception' => '*Bitiş zamanı başlangıç zamanından büyük olmalıdır',
            'from' => 'From',
            'full' => 'Full',
            'general' => 'Genel',
            'inactive' => 'Inactive',
            'minimum-time-updated' => 'Minimum required time updated for all slots.',
            'no-capacity' => 'No capacity — not bookable',
            'no-slots' => 'No delivery time slots have been created yet.',
            'past' => 'Past',
            'past-locked' => 'Past dates are locked and cannot be edited.',
            'quota' => 'Quota',
            'quota-hint' => 'Leave blank for 0. A slot with a quota of 0 accepts no bookings.',
            'quota-placeholder' => 'Quota',
            'quotas' => 'Kotalar',
            'save-btn' => 'Zaman Aralıklarını Kaydet',
            'save-row' => 'Save',
            'saving' => 'Saving…',
            'select-date' => 'Tarih Seç',
            'selected-count' => ':count selected',
            'settings' => 'Ayarlar',
            'slot-count' => ':count slot(s)',
            'start-time' => 'Başlangıç Zamanı',
            'start-time-exception' => '*Başlangıç zamanı bitiş zamanından küçük olmalıdır',
            'status' => 'Durum',
            'status-updated' => 'Status updated for :count slot(s).',
            'time-slots' => 'Zaman Aralıkları',
            'title' => 'Teslimat Zaman Aralığı',
            'to' => 'To',
            'today' => 'Today',
            'unsaved' => 'Unsaved',
            'update-success' => 'Delivery time slot updated successfully.',

            'btn' => [
                'add-time-slot' => 'Zaman Aralığı Ekle',
                'delete' => 'Sil',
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
                'booked' => 'Rezervasyonlar',
                'slots' => 'Aralıklar',
            ],

            'days' => [
                'friday' => 'Cuma',
                'monday' => 'Pazartesi',
                'saturday' => 'Cumartesi',
                'sunday' => 'Pazar',
                'thursday' => 'Perşembe',
                'tuesday' => 'Salı',
                'wednesday' => 'Çarşamba',
            ],

            'errors' => [
                'already-created' => 'Teslimat zaman aralığı zaten oluşturulmuş.',
                'booked-delete' => 'A slot that already has bookings cannot be deleted. Set it to Inactive instead so it stops being offered at checkout.',
                'date-booked' => 'This day has bookings, so its date cannot be changed. Customers have already chosen it at checkout.',
                'date-taken' => 'Slots already exist on :date. Open that day to add slots to it.',
                'delivery-date-array' => 'Teslimat tarihleri geçerli bir liste olarak sağlanmalıdır.',
                'delivery-date-each' => 'Her teslimat tarihi girişi zorunludur.',
                'delivery-date-required' => 'En az bir teslimat tarihi seçilmelidir.',
                'delivery-day-array' => 'Teslimat günleri geçerli bir liste olarak sağlanmalıdır.',
                'delivery-day-each' => 'Her teslimat günü girişi zorunludur.',
                'delivery-day-required' => 'En az bir teslimat günü seçilmelidir.',
                'end-time-array' => 'Bitiş zamanları geçerli bir liste olarak sağlanmalıdır.',
                'end-time-each' => 'Lütfen her teslimat zaman aralığı için bir bitiş zamanı belirtin.',
                'end-time-required' => 'Her teslimat zaman aralığı için bitiş zamanı zorunludur.',
                'minimum-time-required' => 'Lütfen teslimattan önce minimum hazırlık süresini belirtin.',
                'not-found' => 'That delivery time slot no longer exists.',
                'overlap' => 'This overlaps an existing slot (:start–:end) on the same date.',
                'overlap-short' => 'Overlaps an existing slot.',
                'past-date' => 'The delivery date cannot be in the past.',
                'past-delete' => 'A slot whose delivery date has already passed cannot be deleted.',
                'past-edit' => 'A slot whose delivery date has already passed cannot be edited.',
                'quota-array' => 'Teslimat kotaları geçerli bir liste olarak sağlanmalıdır.',
                'quota-below-booked' => 'Quota cannot be lower than the :booked booking(s) already taken on this slot.',
                'quota-each' => 'Her teslimat zaman aralığı bir kota değerine sahip olmalıdır.',
                'quota-min' => 'Her teslimat zaman aralığı için kota en az 1 olmalıdır.',
                'quota-numeric' => 'Kota değerleri yalnızca sayısal olmalıdır.',
                'quota-required' => 'Her zaman aralığı için teslimat kotası zorunludur.',
                'start-time-array' => 'Başlangıç zamanları geçerli bir liste olarak sağlanmalıdır.',
                'start-time-each' => 'Lütfen her teslimat zaman aralığı için bir başlangıç zamanı belirtin.',
                'start-time-error' => 'Aynı teslimat günü için başlangıç zamanı farklı olmalıdır.',
                'start-time-required' => 'Her teslimat zaman aralığı için başlangıç zamanı zorunludur.',
                'status-array' => 'Durumlar geçerli bir liste olarak sağlanmalıdır.',
                'status-each' => 'Her teslimat zaman aralığı bir duruma (aktif/pasif) sahip olmalıdır.',
                'status-required' => 'Her teslimat zaman aralığı için durum zorunludur.',
            ],

            'generator' => [
                'create' => 'Create Slots',
                'date' => 'Delivery Date',
            ],

            'minimum-required-time' => [
                'hint' => 'Applies to every slot. Orders placed fewer than this many days before a delivery date cannot use that slot.',
                'info' => 'Gün sayısını girin, örneğin: 5. \\\\\"Sıfır\\\\\" geçerli gün olarak kabul edilir',
                'minimum-time-exception' => 'Minimum gerekli süre 1 ile 7 gün arasında olmalıdır',
                'save' => 'Save',
                'title' => 'Gönderi için sipariş işleminde gereken minimum gün sayısı',
            ],
        ],

        'emails' => [
            'dear' => 'Sayın :admin_name',

            'orders' => [
                'billing-address' => 'Fatura Adresi',
                'carrier' => 'Kargo Şirketi',
                'contact' => 'İletişim',
                'discount' => 'İndirim',
                'excl-tax' => 'Vergi Hariç: ',
                'grand-total' => 'Genel Toplam',
                'name' => 'İsim',
                'payment' => 'Ödeme',
                'price' => 'Fiyat',
                'qty' => 'Adet',
                'shipping' => 'Kargo',
                'shipping-address' => 'Teslimat Adresi',
                'shipping-handling' => 'Kargo ve Taşıma',
                'shipping-handling-excl-tax' => 'Kargo ve Taşıma (Vergi Hariç)',
                'shipping-handling-incl-tax' => 'Kargo ve Taşıma (Vergi Dahil)',
                'sku' => 'Stok Kodu',
                'subtotal' => 'Ara Toplam',
                'subtotal-excl-tax' => 'Arapercentage Toplam (Vergi Hariç)',
                'subtotal-incl-tax' => 'Ara Toplam (Vergi Dahil)',
                'tax' => 'Vergi',
                'tracking-number' => 'Takip Numarası: :tracking_number',

                'canceled' => [
                    'greeting' => ':created_at tarihinde verdiğiniz :order_id numaralı siparişi iptal ettiniz',
                    'subject' => 'Yeni Sipariş İptali',
                    'summary' => 'Sipariş Özeti',
                    'title' => 'Sipariş İptal Edildi!',
                ],

                'created' => [
                    'greeting' => ':created_at tarihinde yeni bir siparişiniz var: :order_id',
                    'subject' => 'Yeni Sipariş Onayı',
                    'summary' => 'Sipariş Özeti',
                    'title' => 'Sipariş Onayı!',
                ],

                'inventory-source' => [
                    'greeting' => ':created_at tarihinde verdiğiniz :order_id numaralı siparişi gönderdiniz',
                    'subject' => 'Yeni Gönderi Onayı',
                    'summary' => 'Gönderi Özeti',
                    'title' => 'Sipariş Gönderildi!',
                ],

                'invoiced' => [
                    'greeting' => ':created_at tarihinde oluşturulan :order_id numaralı sipariş için #:invoice_id numaralı faturanız',
                    'subject' => 'Yeni Fatura Onayı',
                    'summary' => 'Fatura Özeti',
                    'title' => 'Fatura Onayı!',
                ],

                'refunded' => [
                    'greeting' => ':created_at tarihinde verdiğiniz :order_id numaralı sipariş için iade yaptınız',
                    'subject' => 'Yeni İade Onayı',
                    'summary' => 'İade Özeti',
                    'title' => 'Sipariş İade Edildi!',
                ],

                'shipped' => [
                    'greeting' => ':created_at tarihinde verdiğiniz :order_id numaralı siparişi gönderdiniz',
                    'subject' => 'Yeni Gönderi Onayı',
                    'summary' => 'Gönderi Özeti',
                    'title' => 'Sipariş Gönderildi!',
                ],
            ],
        ],

        'system' => [
            'display-time-format' => 'Zaman Formatını Göster',
            'display-total-days' => 'Toplam Günleri Göster',
            'enable' => 'Etkinleştir',
            'error-message' => 'Hata Mesajı',
            'minimum-time' => 'Sipariş İşleminde Gerekli Minimum Süre',
            'success-message' => ':name Başarıyla kaydedildi.',
            'total-days-info' => 'Gün sayısını girin, örneğin: 7',

            'delivery-time-setting' => [
                'info' => 'Teslimat zaman aralığı, müşterilerin uygunluklarına veya rahatlıklarına göre teslimat veya hizmetler için tercih ettikleri zaman aralıklarını seçmelerine olanak tanır.',
                'title' => 'Teslimat Zamanı Ayarları',
            ],

            'delivery-time-slot' => [
                'info' => 'Teslimat Zaman Aralığı.',
                'title' => 'Teslimat Zaman Aralığı',
            ],

            'setting' => [
                'info' => 'Teslimat zaman aralığı modülü için yapılandırma ayarlarını ve hata mesajlarını belirleyin.',
                'title' => 'Ayarlar',
            ],
        ],

        'zipcode' => [
            'back-btn' => 'Geri',
            'create-success' => 'Posta kodu başarıyla oluşturuldu.',
            'delete-success' => 'Posta kodu başarıyla silindi.',
            'update-success' => 'Posta kodu başarıyla güncellendi.',

            'create' => [
                'save-btn' => 'Posta Kodunu Kaydet',
                'success' => 'Teslim Substance zaman aralığı posta kodu başarıyla oluşturuldu.',
                'title' => 'Teslimat Zaman Aralığı Posta Kodu Oluştur',
                'zip-from' => 'Posta Kodu Başlangıç',
                'zip-to' => 'Posta Kodu Bitiş',

                'status' => [
                    'title' => 'Durum',

                    'options' => [
                        'active' => 'Aktif',
                        'inactive' => 'Pasif',
                    ],
                ],
            ],

            'edit' => [
                'save-btn' => 'Posta Kodunu Güncelle',
                'title' => 'Posta Kodunu Düzenle',
                'update-success' => 'Posta kodu başarıyla güncellendi.',
                'zip-from' => 'Posta Kodu Başlangıç',
                'zip-to' => 'Posta Kodu Bitiş',

                'status' => [
                    'title' => 'Durum',

                    'options' => [
                        'active' => 'Aktif',
                        'inactive' => 'Pasif',
                    ],
                ],
            ],

            'index' => [
                'create-btn' => 'Yeni Oluştur',
                'title' => 'Posta Kodları',

                'datagrid' => [
                    'delete' => 'Sil',
                    'edit' => 'Düzenle',
                    'id' => 'ID',
                    'zip-from' => 'Posta Kodu Başlangıç',
                    'zip-to' => 'Posta Kodu Bitiş',

                    'status' => [
                        'title' => 'Durum',

                        'options' => [
                            'active' => 'Aktif',
                            'inactive' => 'Pasif',
                        ],
                    ],
                ],
            ],
        ],
    ],

    'shop' => [
        'no-slots' => 'Delivery is not available for this zip code.',
        'tracking-number' => 'Takip Numarası',

        'checkout' => [
            'admin' => 'Yönetici',
            'choose-date' => 'Choose a date',
            'choose-time' => 'Choose a time',
            'date-day' => 'Gün/Tarih',
            'full' => 'Full',
            'message' => 'Kullanılabilir zaman aralığı yok.',
            'no-times' => 'No delivery windows left on this date.',
            'select-slot' => 'Please select a delivery slot to continue.',
            'selected' => 'Selected:',
            'seller' => 'Satıcı',
            'shipping-method-required' => '\\\\\"Kargo Yöntemi\\\\\" alanı zorunludur.',
            'slots-left' => 'left',
            'time' => 'Zaman',
            'time-slots' => 'Teslimat Zaman Aralıkları',
        ],

        'customers' => [
            'account' => [
                'orders' => [
                    'delivery-date-day' => 'Teslimat Tarihi/Günü',
                    'delivery-time' => 'Teslimat Zamanı',
                ],
            ],
        ],

        'delivery-time-slot' => [
            'delivery-time-configuration' => 'Teslimat Zamanı Yapılandırması',
            'save-btn' => 'Kaydet',
            'title' => 'Teslimat Zaman Aralığı',
        ],

        'emails' => [
            'dear' => 'Sayın :customer_name',

            'customer' => [
                'time-slots' => 'Zaman Aralıkları',
            ],

            'orders' => [
                'billing-address' => 'Fatura Adresi',
                'carrier' => 'Kargo Şirketi',
                'contact' => 'İletişim',
                'delivery-time-slot' => 'Teslimat Zaman Aralığı',
                'delivery-time-slot-details' => ':date - :start ile :end arası (:day)',
                'discount' => 'İndirim',
                'excl-tax' => 'Vergi Hariç: ',
                'grand-total' => 'Genel Toplam',
                'name' => 'İsim',
                'payment' => 'Ödeme',
                'price' => 'Fiyat',
                'qty' => 'Adet',
                'shipping' => 'Kargo',
                'shipping-address' => 'Teslimat Adresi',
                'shipping-handling' => 'Kargo ve Taşıma',
                'shipping-handling-excl-tax' => 'Kargo ve Taşıma (Vergi Hariç)',
                'shipping-handling-incl-tax' => 'Kargo ve Taşıma (Vergi Dahil)',
                'sku' => 'Stok Kodu',
                'subtotal' => 'Ara Toplam',
                'subtotal-excl-tax' => 'Ara Toplam (Vergi Hariç)',
                'subtotal-incl-tax' => 'Ara Toplam (Vergi Dahil)',
                'tax' => 'Vergi',
                'tracking-number' => 'Takip Numarası: :tracking_number',

                'canceled' => [
                    'greeting' => ':created_at tarihinde verdiğiniz :order_id numaralı sipariş iptal edildi',
                    'subject' => 'Yeni Sipariş İptali',
                    'summary' => 'Sipariş Özeti',
                    'title' => 'Sipariş İptal Edildi!',
                ],

                'commented' => [
                    'subject' => 'Yeni Yorum Eklendi',
                    'title' => ':created_at tarihinde verdiğiniz :order_id numaralı siparişinize yeni yorum eklendi',
                ],

                'created' => [
                    'greeting' => ':created_at tarihinde verdiğiniz :order_id numaralı sipariş için teşekkürler',
                    'subject' => 'Yeni Sipariş Onayı',
                    'summary' => 'Sipariş Özeti',
                    'title' => 'Sipariş Onayı!',
                ],

                'invoiced' => [
                    'greeting' => ':created_at tarihinde oluşturulan :order_id numaralı sipariş için #:invoice_id numaralı faturanız',
                    'subject' => 'Yeni Fatura Onayı',
                    'summary' => 'Fatura Özeti',
                    'title' => 'Fatura Onayı!',
                ],

                'refunded' => [
                    'greeting' => ':created_at tarihinde verdiğiniz :order_id numaralı sipariş için iade başlatıldı',
                    'subject' => 'Yeni İade Onayı',
                    'summary' => 'İade Özeti',
                    'title' => 'Sipariş İade Edildi!',
                ],

                'shipped' => [
                    'greeting' => ':created_at tarihinde verdiğiniz :order_id numaralı sipariş gönderildi',
                    'subject' => 'Yeni Gönderi Onayı',
                    'summary' => 'Gönderi Özeti',
                    'title' => 'Sipariş Gönderildi!',
                ],
            ],
        ],

        'product' => [
            'delivery' => [
                'available-slots' => 'Kullanılabilir Teslimat Zaman Aralıkları',
                'check-availability' => 'Uygunluğu Kontrol Et',
                'checking' => 'Kontrol Ediliyor...',
                'date-day' => 'Tarih',
                'delivery-slot-check' => 'Teslimat Uygunluğunu Kontrol Et',
                'enter-zipcode' => 'Posta Kodunuzu Girin',
                'loading-slots' => 'Kullanılabilir teslimat zaman aralıkları yükleniyor...',
                'no-slots' => 'Bu bölge için teslimat zaman aralığı mevcut değil.',
                'time-slots' => 'Kullanılabilir Zaman Aralıkları',
                'title' => 'Teslimat Zaman Aralıkları',
                'zipcode-placeholder' => 'ör. 123456',
            ],
        ],
    ],
];
