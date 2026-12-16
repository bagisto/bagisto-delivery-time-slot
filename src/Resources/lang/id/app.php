<?php

return [
    'admin' => [
        'acl' => [
            'create' => 'Buat',
            'delete' => 'Hapus',
            'edit' => 'Edit',
            'index' => 'Buat',
            'manage' => 'Buat & Edit',
            'settings' => 'Pengaturan',
            'view' => 'Lihat',
        ],

        'datagrid' => [
            'action' => 'Aksi',
            'allowed-orders' => 'Pesanan yang Diizinkan',
            'billed-to' => 'Ditagihkan Kepada',
            'customer-name' => 'Nama Pelanggan',
            'delivery-date' => 'Tanggal Pengiriman',
            'delivery-day' => 'Hari Pengiriman',
            'delivery-orders' => 'Pesanan Pengiriman',
            'delivery-time-from' => 'Waktu Pengiriman Dari',
            'delivery-time-slots' => 'Slot Waktu Pengiriman',
            'delivery-time-to' => 'Waktu Pengiriman Sampai',
            'end-time' => 'Waktu Selesai',
            'guest' => 'Tamu',
            'order' => 'Pesanan#',
            'order-id' => 'ID Pesanan',
            'per-page' => 'Per Halaman',
            'select-action' => 'Pilih Tindakan',
            'seller-name' => 'Nama Penjual',
            'shipped-to' => 'Dikirim Kepada',
            'start-time' => 'Waktu Mulai',

            'status' => [
                'canceled' => 'Dibatalkan',
                'closed' => 'Ditutup',
                'completed' => 'Selesai',
                'fraud' => 'Penipuan',
                'pending' => 'Menunggu',
                'pending-payment' => 'Menunggu Pembayaran',
                'processing' => 'Sedang Diproses',
                'title' => 'Status',
            ],
        ],

        'delivery-time-slot' => [
            'action' => 'Aksi',
            'activate' => 'Aktifkan',
            'active' => 'Aktif',
            'add-slot' => 'Tambah Slot',
            'admin-delivery-time-slots' => 'Slot Waktu Pengiriman Admin',
            'back-btn' => 'Kembali',
            'booked-locked' => 'Sudah ada pemesanan — nonaktifkan, jangan dihapus',
            'booked-of' => ':booked dari :quota terpesan',
            'cancel' => 'Batal',
            'create-error' => 'Silakan buat slot waktu pengiriman sebelum menghapus.',
            'create-failed' => 'Slot Waktu Pengiriman tidak dibuat. Silakan isi semua kolom.',
            'create-success' => 'Slot Waktu Pengiriman Berhasil Dibuat.',
            'date' => 'Tanggal',
            'day' => 'Hari',
            'day-saved' => 'Hari pengiriman disimpan. Tambahkan slot waktunya di bawah.',
            'deactivate' => 'Nonaktifkan',
            'delete-confirm' => 'Apakah Anda yakin ingin menghapus slot ini?',
            'delete-failed' => 'Slot Waktu Pengiriman tidak dihapus.',
            'delete-success' => 'Slot Waktu Pengiriman Berhasil Dihapus.',
            'delivery-date-day' => 'Tanggal/Hari Pengiriman',
            'delivery-date-error' => 'Tanggal dan hari tidak cocok',
            'delivery-orders' => 'Pesanan Pengiriman',
            'delivery-slots' => 'Slot Pengiriman',
            'delivery-time' => 'Waktu Pengiriman',
            'delivery-time-slots' => 'Slot Waktu Pengiriman',
            'disable' => 'Nonaktifkan',
            'edit' => 'Edit',
            'enable' => 'Aktifkan',
            'end-time' => 'Waktu Selesai',
            'end-time-exception' => '*Waktu selesai harus lebih lambat dari waktu mulai',
            'from' => 'Dari',
            'full' => 'Penuh',
            'general' => 'Umum',
            'inactive' => 'Tidak Aktif',
            'minimum-time-updated' => 'Waktu minimum yang diperlukan telah diperbarui untuk semua slot.',
            'no-capacity' => 'Tidak ada kapasitas — tidak dapat dipesan',
            'no-slots' => 'Belum ada slot waktu pengiriman yang dibuat.',
            'past' => 'Sudah Lewat',
            'past-locked' => 'Tanggal yang sudah lewat dikunci dan tidak dapat diedit.',
            'quota' => 'Kuota',
            'quota-hint' => 'Biarkan kosong untuk 0. Slot dengan kuota 0 tidak menerima pemesanan.',
            'quota-placeholder' => 'Kuota',
            'quotas' => 'Kuota',
            'save-btn' => 'Simpan Slot Waktu',
            'save-row' => 'Simpan',
            'saving' => 'Menyimpan…',
            'select-date' => 'Pilih Tanggal',
            'selected-count' => ':count dipilih',
            'settings' => 'Pengaturan',
            'slot-count' => ':count slot',
            'start-time' => 'Waktu Mulai',
            'start-time-exception' => '*Waktu mulai harus lebih awal dari waktu selesai',
            'status' => 'Status',
            'status-updated' => 'Status diperbarui untuk :count slot.',
            'time-slots' => 'Slot Waktu',
            'title' => 'Slot Waktu Pengiriman',
            'to' => 'Sampai',
            'today' => 'Hari Ini',
            'unsaved' => 'Belum Disimpan',
            'update-success' => 'Slot waktu pengiriman berhasil diperbarui.',

            'btn' => [
                'add-time-slot' => 'Tambah Slot Waktu',
                'delete' => 'Hapus',
            ],

            'copy' => [
                'action' => 'Salin ke…',
                'copying' => 'Menyalin…',
                'done' => ':copied slot disalin, :skipped dilewati karena tumpang tindih.',
                'from' => 'Menyalin dari',
                'same-date' => 'Pilih tanggal lain sebagai tujuan salinan.',
                'submit' => 'Salin Slot',
                'summary' => ':count slot akan disalin.',
                'title' => 'Salin Slot',
                'to' => 'Salin ke tanggal',
            ],

            'datagrid' => [
                'booked' => 'Pemesanan',
                'slots' => 'Slot',
            ],

            'days' => [
                'friday' => 'Jumat',
                'monday' => 'Senin',
                'saturday' => 'Sabtu',
                'sunday' => 'Minggu',
                'thursday' => 'Kamis',
                'tuesday' => 'Selasa',
                'wednesday' => 'Rabu',
            ],

            'errors' => [
                'already-created' => 'Slot Waktu Pengiriman sudah dibuat.',
                'booked-delete' => 'Slot yang sudah memiliki pemesanan tidak dapat dihapus. Ubah statusnya menjadi Tidak Aktif agar tidak lagi ditawarkan saat checkout.',
                'date-booked' => 'This day has bookings, so its date cannot be changed. Customers have already chosen it at checkout.',
                'date-taken' => 'Slots already exist on :date. Open that day to add slots to it.',
                'delivery-date-array' => 'Tanggal pengiriman harus diberikan dalam daftar yang valid.',
                'delivery-date-each' => 'Setiap entri tanggal pengiriman wajib diisi.',
                'delivery-date-required' => 'Setidaknya satu tanggal pengiriman harus dipilih.',
                'delivery-day-array' => 'Hari pengiriman harus diberikan dalam daftar yang valid.',
                'delivery-day-each' => 'Setiap entri hari pengiriman wajib diisi.',
                'delivery-day-required' => 'Setidaknya satu hari pengiriman harus dipilih.',
                'end-time-array' => 'Waktu selesai harus diberikan dalam daftar yang valid.',
                'end-time-each' => 'Harap isi waktu selesai untuk setiap slot pengiriman.',
                'end-time-required' => 'Waktu selesai wajib diisi untuk setiap slot pengiriman.',
                'minimum-time-required' => 'Harap tentukan waktu persiapan minimum sebelum pengiriman.',
                'not-found' => 'Slot waktu pengiriman tersebut sudah tidak ada.',
                'overlap' => 'Slot ini tumpang tindih dengan slot yang sudah ada (:start–:end) pada tanggal yang sama.',
                'overlap-short' => 'Tumpang tindih dengan slot yang sudah ada.',
                'past-date' => 'Tanggal pengiriman tidak boleh di masa lalu.',
                'past-delete' => 'Slot yang tanggal pengirimannya sudah lewat tidak dapat dihapus.',
                'past-edit' => 'Slot yang tanggal pengirimannya sudah lewat tidak dapat diedit.',
                'quota-array' => 'Kuota pengiriman harus diberikan dalam daftar yang valid.',
                'quota-below-booked' => 'Kuota tidak boleh lebih rendah dari :booked pemesanan yang sudah ada pada slot ini.',
                'quota-each' => 'Setiap slot pengiriman harus memiliki nilai kuota.',
                'quota-min' => 'Kuota minimal 1 per slot pengiriman.',
                'quota-numeric' => 'Nilai kuota hanya boleh berupa angka.',
                'quota-required' => 'Kuota pengiriman wajib diisi untuk setiap slot waktu.',
                'start-time-array' => 'Waktu mulai harus diberikan dalam daftar yang valid.',
                'start-time-each' => 'Harap isi waktu mulai untuk setiap slot pengiriman.',
                'start-time-error' => 'Waktu mulai harus berbeda untuk hari pengiriman yang sama.',
                'start-time-required' => 'Waktu mulai wajib diisi untuk setiap slot pengiriman.',
                'status-array' => 'Status harus diberikan dalam daftar yang valid.',
                'status-each' => 'Setiap slot pengiriman harus memiliki status (aktif/tidak aktif).',
                'status-required' => 'Status wajib diisi untuk setiap slot pengiriman.',
            ],

            'generator' => [
                'create' => 'Buat Slot',
                'date' => 'Tanggal Pengiriman',
            ],

            'minimum-required-time' => [
                'hint' => 'Berlaku untuk setiap slot. Pesanan yang dibuat kurang dari jumlah hari ini sebelum tanggal pengiriman tidak dapat menggunakan slot tersebut.',
                'info' => 'Masukkan jumlah hari, mis: 5. Dan \\\\\"nol\\\\\" akan dianggap sebagai hari ini',
                'minimum-time-exception' => 'Waktu minimum yang diperlukan harus antara 1 dan 7',
                'save' => 'Simpan',
                'title' => 'Jumlah hari minimum yang diperlukan untuk memproses pesanan sebelum pengiriman',
            ],
        ],

        'emails' => [
            'dear' => 'Kepada Yth. :admin_name',

            'orders' => [
                'billing-address' => 'Alamat Penagihan',
                'carrier' => 'Kurir',
                'contact' => 'Kontak',
                'discount' => 'Diskon',
                'excl-tax' => 'Tidak Termasuk Pajak: ',
                'grand-total' => 'Total Keseluruhan',
                'name' => 'Nama',
                'payment' => 'Pembayaran',
                'price' => 'Harga',
                'qty' => 'Jumlah',
                'shipping' => 'Pengiriman',
                'shipping-address' => 'Alamat Pengiriman',
                'shipping-handling' => 'Biaya Pengiriman',
                'shipping-handling-excl-tax' => 'Biaya Pengiriman (Tidak Termasuk Pajak)',
                'shipping-handling-incl-tax' => 'Biaya Pengiriman (Termasuk Pajak)',
                'sku' => 'SKU',
                'subtotal' => 'Subtotal',
                'subtotal-excl-tax' => 'Subtotal (Tidak Termasuk Pajak)',
                'subtotal-incl-tax' => 'Subtotal (Termasuk Pajak)',
                'tax' => 'Pajak',
                'tracking-number' => 'Nomor Pelacakan : :tracking_number',

                'canceled' => [
                    'greeting' => 'Anda telah membatalkan pesanan :order_id yang dibuat pada :created_at',
                    'subject' => 'Pesanan Baru Dibatalkan',
                    'summary' => 'Ringkasan Pesanan',
                    'title' => 'Pesanan Dibatalkan!',
                ],

                'created' => [
                    'greeting' => 'Anda memiliki pesanan baru :order_id yang dibuat pada :created_at',
                    'subject' => 'Konfirmasi Pesanan Baru',
                    'summary' => 'Ringkasan Pesanan',
                    'title' => 'Konfirmasi Pesanan!',
                ],

                'inventory-source' => [
                    'greeting' => 'Anda telah mengirim pesanan :order_id yang dibuat pada :created_at',
                    'subject' => 'Konfirmasi Pengiriman Baru',
                    'summary' => 'Ringkasan Pengiriman',
                    'title' => 'Pesanan Dikirim!',
                ],

                'invoiced' => [
                    'greeting' => 'Faktur Anda #:invoice_id untuk pesanan :order_id yang dibuat pada :created_at',
                    'subject' => 'Konfirmasi Faktur Baru',
                    'summary' => 'Ringkasan Faktur',
                    'title' => 'Konfirmasi Faktur!',
                ],

                'refunded' => [
                    'greeting' => 'Anda telah mengembalikan dana untuk pesanan :order_id yang dibuat pada :created_at',
                    'subject' => 'Konfirmasi Pengembalian Dana Baru',
                    'summary' => 'Ringkasan Pengembalian Dana',
                    'title' => 'Dana Pesanan Dikembalikan!',
                ],

                'shipped' => [
                    'greeting' => 'Anda telah mengirim pesanan :order_id yang dibuat pada :created_at',
                    'subject' => 'Konfirmasi Pengiriman Baru',
                    'summary' => 'Ringkasan Pengiriman',
                    'title' => 'Pesanan Dikirim!',
                ],
            ],
        ],

        'system' => [
            'display-time-format' => 'Format Tampilan Waktu',
            'display-total-days' => 'Jumlah Hari yang Ditampilkan',
            'enable' => 'Aktifkan',
            'error-message' => 'Pesan Kesalahan',
            'minimum-time' => 'Waktu Minimum yang Diperlukan dalam Proses Pesanan',
            'success-message' => ':name berhasil disimpan.',
            'total-days-info' => 'Masukkan jumlah hari, mis: 7',

            'delivery-time-setting' => [
                'info' => 'Slot Waktu Pengiriman memungkinkan pelanggan memilih slot waktu yang mereka inginkan untuk pengiriman atau layanan sesuai ketersediaan atau kenyamanan mereka.',
                'title' => 'Pengaturan Waktu Pengiriman',
            ],

            'delivery-time-slot' => [
                'info' => 'Slot Waktu Pengiriman.',
                'title' => 'Slot Waktu Pengiriman',
            ],

            'setting' => [
                'info' => 'Atur pengaturan konfigurasi dan pesan kesalahan untuk modul Slot Waktu Pengiriman.',
                'title' => 'Pengaturan',
            ],
        ],

        'zipcode' => [
            'back-btn' => 'Kembali',
            'create-success' => 'Kode Pos berhasil dibuat.',
            'delete-success' => 'Kode Pos berhasil dihapus.',
            'update-success' => 'Kode Pos berhasil diperbarui.',

            'create' => [
                'save-btn' => 'Simpan Kode Pos',
                'success' => 'Kode Pos Slot Waktu Pengiriman berhasil dibuat.',
                'title' => 'Buat Kode Pos Slot Waktu Pengiriman',
                'zip-from' => 'Kode Pos Dari',
                'zip-to' => 'Kode Pos Ke',

                'status' => [
                    'title' => 'Status',

                    'options' => [
                        'active' => 'Aktif',
                        'inactive' => 'Tidak Aktif',
                    ],
                ],
            ],

            'edit' => [
                'save-btn' => 'Perbarui Kode Pos',
                'title' => 'Edit Kode Pos',
                'update-success' => 'Kode Pos berhasil diperbarui.',
                'zip-from' => 'Kode Pos Dari',
                'zip-to' => 'Kode Pos Ke',

                'status' => [
                    'title' => 'Status',

                    'options' => [
                        'active' => 'Aktif',
                        'inactive' => 'Tidak Aktif',
                    ],
                ],
            ],

            'index' => [
                'create-btn' => 'Buat Baru',
                'title' => 'Kode Pos',

                'datagrid' => [
                    'delete' => 'Hapus',
                    'edit' => 'Edit',
                    'id' => 'ID',
                    'zip-from' => 'Kode Pos Dari',
                    'zip-to' => 'Kode Pos Ke',

                    'status' => [
                        'title' => 'Status',

                        'options' => [
                            'active' => 'Aktif',
                            'inactive' => 'Tidak Aktif',
                        ],
                    ],
                ],
            ],
        ],
    ],

    'shop' => [
        'no-slots' => 'Pengiriman tidak tersedia untuk kode pos ini.',
        'tracking-number' => 'Nomor Pelacakan',

        'checkout' => [
            'admin' => 'Admin',
            'choose-date' => 'Pilih tanggal',
            'choose-time' => 'Pilih waktu',
            'date-day' => 'Hari/Tanggal',
            'full' => 'Penuh',
            'message' => 'Tidak ada Slot Waktu yang tersedia.',
            'no-times' => 'Tidak ada lagi rentang waktu pengiriman yang tersisa pada tanggal ini.',
            'select-slot' => 'Silakan pilih slot pengiriman untuk melanjutkan.',
            'selected' => 'Dipilih:',
            'seller' => 'Penjual',
            'shipping-method-required' => 'Kolom \\\\\"Metode Pengiriman\\\\\" wajib diisi.',
            'slots-left' => 'tersisa',
            'time' => 'Waktu',
            'time-slots' => 'Slot Waktu Pengiriman',
        ],

        'customers' => [
            'account' => [
                'orders' => [
                    'delivery-date-day' => 'Tanggal/Hari Pengiriman',
                    'delivery-time' => 'Waktu Pengiriman',
                ],
            ],
        ],

        'delivery-time-slot' => [
            'delivery-time-configuration' => 'Konfigurasi Waktu Pengiriman',
            'save-btn' => 'Simpan',
            'title' => 'Slot Waktu Pengiriman',
        ],

        'emails' => [
            'dear' => 'Kepada :customer_name',

            'customer' => [
                'time-slots' => 'Slot Waktu',
            ],

            'orders' => [
                'billing-address' => 'Alamat Penagihan',
                'carrier' => 'Kurir',
                'contact' => 'Kontak',
                'delivery-time-slot' => 'Slot Waktu Pengiriman',
                'delivery-time-slot-details' => ':date - :start sampai :end (:day)',
                'discount' => 'Diskon',
                'excl-tax' => 'Tidak Termasuk Pajak: ',
                'grand-total' => 'Total Keseluruhan',
                'name' => 'Nama',
                'payment' => 'Pembayaran',
                'price' => 'Harga',
                'qty' => 'Jumlah',
                'shipping' => 'Pengiriman',
                'shipping-address' => 'Alamat Pengiriman',
                'shipping-handling' => 'Biaya Pengiriman',
                'shipping-handling-excl-tax' => 'Biaya Pengiriman (Tidak Termasuk Pajak)',
                'shipping-handling-incl-tax' => 'Biaya Pengiriman (Termasuk Pajak)',
                'sku' => 'SKU',
                'subtotal' => 'Subtotal',
                'subtotal-excl-tax' => 'Subtotal (Tidak Termasuk Pajak)',
                'subtotal-incl-tax' => 'Subtotal (Termasuk Pajak)',
                'tax' => 'Pajak',
                'tracking-number' => 'Nomor Pelacakan : :tracking_number',

                'canceled' => [
                    'greeting' => 'Pesanan Anda :order_id yang dibuat pada :created_at telah dibatalkan',
                    'subject' => 'Pesanan Baru Dibatalkan',
                    'summary' => 'Ringkasan Pesanan',
                    'title' => 'Pesanan Dibatalkan!',
                ],

                'commented' => [
                    'subject' => 'Komentar Baru Ditambahkan',
                    'title' => 'Komentar baru ditambahkan pada pesanan Anda :order_id yang dibuat pada :created_at',
                ],

                'created' => [
                    'greeting' => 'Terima kasih atas pesanan Anda :order_id yang dibuat pada :created_at',
                    'subject' => 'Konfirmasi Pesanan Baru',
                    'summary' => 'Ringkasan Pesanan',
                    'title' => 'Konfirmasi Pesanan!',
                ],

                'invoiced' => [
                    'greeting' => 'Faktur Anda #:invoice_id untuk pesanan :order_id yang dibuat pada :created_at',
                    'subject' => 'Konfirmasi Faktur Baru',
                    'summary' => 'Ringkasan Faktur',
                    'title' => 'Konfirmasi Faktur!',
                ],

                'refunded' => [
                    'greeting' => 'Pengembalian dana telah diproses untuk pesanan :order_id yang dibuat pada :created_at',
                    'subject' => 'Konfirmasi Pengembalian Dana Baru',
                    'summary' => 'Ringkasan Pengembalian Dana',
                    'title' => 'Dana Pesanan Dikembalikan!',
                ],

                'shipped' => [
                    'greeting' => 'Pesanan Anda :order_id yang dibuat pada :created_at telah dikirim',
                    'subject' => 'Konfirmasi Pengiriman Baru',
                    'summary' => 'Ringkasan Pengiriman',
                    'title' => 'Pesanan Dikirim!',
                ],
            ],
        ],

        'product' => [
            'delivery' => [
                'available-slots' => 'Slot Pengiriman Tersedia',
                'check-availability' => 'Cek Ketersediaan',
                'checking' => 'Memeriksa...',
                'date-day' => 'Tanggal',
                'delivery-slot-check' => 'Cek Ketersediaan Pengiriman',
                'enter-zipcode' => 'Masukkan Kode Pos Anda',
                'loading-slots' => 'Memuat slot pengiriman yang tersedia...',
                'no-slots' => 'Tidak ada slot pengiriman yang tersedia untuk area ini.',
                'time-slots' => 'Slot Waktu Tersedia',
                'title' => 'Slot Waktu Pengiriman',
                'zipcode-placeholder' => 'mis. 123456',
            ],
        ],
    ],
];
