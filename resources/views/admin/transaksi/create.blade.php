<!-- filepath: c:\Users\LENOVO\Documents\semester 7\ugreen\Project-ugreen\resources\views\admin\pesanan\create.blade.php -->
@extends('layouts.admin')

@section('title', 'Tambah Pesanan')

@section('content')
<x-admin.create-form
    :title="'Tambah Pesanan Baru'"
    :description="'Buat pesanan produk PT UGREEN Essential Oil untuk pelanggan atau distributor'"
    :form-action="route('admin.transaksi.index')"
    :form-sections="[
        [
            'title' => 'Informasi Pesanan',
            'fields' => [
                [
                    'type' => 'text',
                    'name' => 'judul_pesanan',
                    'label' => 'Judul Pesanan',
                    'required' => true,
                    'placeholder' => 'Contoh: Pesanan Essential Oil Premium - Jakarta',
                    'maxlength' => 200,
                    'hint' => 'Nama identifikasi pesanan untuk memudahkan pencarian'
                ],
                [
                    'type' => 'select',
                    'name' => 'kategori_produk',
                    'label' => 'Kategori Produk',
                    'required' => true,
                    'placeholder' => 'Pilih Kategori Produk',
                    'options' => [
                        'essential-oil' => 'Essential Oil',
                        'aromatherapy' => 'Aromatherapy Set',
                        'skincare' => 'Skincare Alami',
                        'diffuser' => 'Diffuser & Aksesoris',
                        'paket-bundle' => 'Paket Bundle',
                        'custom-blend' => 'Custom Blend'
                    ]
                ],
                [
                    'type' => 'textarea',
                    'name' => 'deskripsi_pesanan',
                    'label' => 'Deskripsi Pesanan',
                    'required' => true,
                    'rows' => 4,
                    'placeholder' => 'Tuliskan detail lengkap pesanan: jenis produk, jumlah, spesifikasi khusus, dll...',
                    'maxlength' => 1000,
                    'hint' => 'Detail lengkap pesanan untuk memudahkan proses'
                ],
                [
                    'type' => 'number',
                    'name' => 'total_nilai_pesanan',
                    'label' => 'Total Nilai Pesanan (Rp)',
                    'required' => true,
                    'placeholder' => '12500000',
                    'min' => 0,
                    'hint' => 'Masukkan nominal tanpa titik atau koma'
                ]
            ]
        ],
        [
            'title' => 'Informasi Pelanggan/Distributor',
            'fields' => [
                [
                    'type' => 'text',
                    'name' => 'nama_pelanggan',
                    'label' => 'Nama Pelanggan/Perusahaan',
                    'required' => true,
                    'placeholder' => 'Contoh: CV. Aromatherapy Jakarta'
                ],
                [
                    'type' => 'text',
                    'name' => 'kontak_person',
                    'label' => 'Kontak Person',
                    'required' => true,
                    'placeholder' => 'Nama PIC yang dapat dihubungi'
                ],
                [
                    'type' => 'text',
                    'name' => 'nomor_telepon',
                    'label' => 'Nomor Telepon',
                    'required' => true,
                    'placeholder' => '08123456789'
                ],
                [
                    'type' => 'text',
                    'name' => 'email',
                    'label' => 'Email',
                    'required' => false,
                    'placeholder' => 'email@example.com'
                ],
                [
                    'type' => 'textarea',
                    'name' => 'alamat_pengiriman',
                    'label' => 'Alamat Pengiriman',
                    'required' => true,
                    'rows' => 3,
                    'placeholder' => 'Jl. Sudirman No. 123, Jakarta Pusat, DKI Jakarta 10220',
                    'hint' => 'Alamat lengkap untuk pengiriman produk'
                ],
                [
                    'type' => 'select',
                    'name' => 'kota_tujuan',
                    'label' => 'Kota Tujuan',
                    'required' => true,
                    'placeholder' => 'Pilih Kota Tujuan',
                    'options' => [
                        'jakarta' => 'Jakarta',
                        'surabaya' => 'Surabaya',
                        'bandung' => 'Bandung',
                        'medan' => 'Medan',
                        'yogyakarta' => 'Yogyakarta',
                        'semarang' => 'Semarang',
                        'makassar' => 'Makassar',
                        'palembang' => 'Palembang',
                        'denpasar' => 'Denpasar',
                        'balikpapan' => 'Balikpapan',
                        'lainnya' => 'Kota Lainnya'
                    ]
                ]
            ]
        ],
        [
            'title' => 'Detail Produk Pesanan',
            'fields' => [
                [
                    'type' => 'textarea',
                    'name' => 'detail_produk',
                    'label' => 'Rincian Produk',
                    'required' => true,
                    'rows' => 6,
                    'placeholder' => 'Contoh:
• Essential Oil Lavender 10ml - 20 botol @ Rp 200.000 = Rp 4.000.000
• Essential Oil Peppermint 10ml - 15 botol @ Rp 180.000 = Rp 2.700.000
• Diffuser Premium - 5 unit @ Rp 350.000 = Rp 1.750.000
• Ongkos Kirim = Rp 150.000
TOTAL = Rp 8.600.000',
                    'hint' => 'List detail produk dengan jumlah dan harga per item'
                ],
                [
                    'type' => 'text',
                    'name' => 'estimasi_berat',
                    'label' => 'Estimasi Berat Total (Kg)',
                    'required' => false,
                    'placeholder' => '5.5',
                    'hint' => 'Untuk perhitungan ongkos kirim'
                ]
            ]
        ]
    ]"
    :sidebar-sections="[
        [
            'title' => 'Dokumen Pendukung',
            'fields' => [
                [
                    'type' => 'file',
                    'name' => 'dokumen_pesanan',
                    'label' => 'Upload Dokumen (Opsional)',
                    'required' => false,
                    'accept' => '.pdf,.doc,.docx,.jpg,.png',
                    'hint' => 'PDF, DOC, JPG, PNG hingga 10MB<br>PO, Surat permintaan, atau dokumen lain'
                ]
            ]
        ],
        [
            'title' => 'Pengaturan Pesanan',
            'fields' => [
                [
                    'type' => 'select',
                    'name' => 'penerbit_pesanan',
                    'label' => 'Dibuat Oleh',
                    'required' => true,
                    'placeholder' => 'Pilih Staff',
                    'options' => [
                        'humas' => 'Tim Humas',
                        'marketing' => 'Tim Marketing',
                        'admin' => 'Admin',
                        'customer-service' => 'Customer Service',
                        'sales' => 'Tim Sales'
                    ]
                ],
                [
                    'type' => 'datetime-local',
                    'name' => 'tanggal_pesanan',
                    'label' => 'Tanggal Pesanan',
                    'required' => true,
                    'hint' => 'Tanggal pesanan dibuat/diterima'
                ],
                [
                    'type' => 'datetime-local',
                    'name' => 'target_pengiriman',
                    'label' => 'Target Pengiriman',
                    'required' => false,
                    'hint' => 'Estimasi kapan produk akan dikirim'
                ],
                [
                    'type' => 'select',
                    'name' => 'jenis_pengiriman',
                    'label' => 'Jenis Pengiriman',
                    'required' => true,
                    'placeholder' => 'Pilih Jenis Pengiriman',
                    'options' => [
                        'reguler' => 'Pengiriman Reguler (3-5 hari)',
                        'express' => 'Pengiriman Express (1-2 hari)',
                        'same-day' => 'Same Day Delivery',
                        'pickup' => 'Pickup di Kantor',
                        'cargo' => 'Cargo untuk Qty Besar'
                    ]
                ],
                [
                    'type' => 'select',
                    'name' => 'metode_pembayaran',
                    'label' => 'Metode Pembayaran',
                    'required' => true,
                    'placeholder' => 'Pilih Metode Pembayaran',
                    'options' => [
                        'transfer-bank' => 'Transfer Bank',
                        'cash-on-delivery' => 'Cash On Delivery (COD)',
                        'tempo' => 'Pembayaran Tempo (Net 30)',
                        'cash' => 'Cash/Tunai',
                        'credit-card' => 'Credit Card'
                    ]
                ],
                [
                    'type' => 'radio',
                    'name' => 'status_pesanan',
                    'label' => 'Status Pesanan',
                    'value' => 'pending',
                    'options' => [
                        'pending' => [
                            'label' => 'Menunggu Konfirmasi',
                            'description' => 'Pesanan baru, belum dikonfirmasi',
                            'color' => 'text-yellow-600'
                        ],
                        'confirmed' => [
                            'label' => 'Dikonfirmasi',
                            'description' => 'Pesanan sudah dikonfirmasi',
                            'color' => 'text-blue-600'
                        ],
                        'processing' => [
                            'label' => 'Diproses',
                            'description' => 'Sedang mempersiapkan produk',
                            'color' => 'text-purple-600'
                        ]
                    ]
                ],
                [
                    'type' => 'radio',
                    'name' => 'prioritas',
                    'label' => 'Tingkat Prioritas',
                    'value' => 'normal',
                    'options' => [
                        'high' => [
                            'label' => 'Tinggi',
                            'description' => 'Pesanan urgent/VIP',
                            'color' => 'text-red-600'
                        ],
                        'normal' => [
                            'label' => 'Normal',
                            'description' => 'Pesanan reguler',
                            'color' => 'text-gray-600'
                        ],
                        'low' => [
                            'label' => 'Rendah',
                            'description' => 'Tidak terburu-buru',
                            'color' => 'text-gray-400'
                        ]
                    ]
                ],
                [
                    'type' => 'checkbox',
                    'border' => true,
                    'options' => [
                        [
                            'name' => 'is_distributor',
                            'label' => 'Pesanan Distributor',
                            'description' => 'Centang jika ini pesanan untuk distributor/reseller'
                        ],
                        [
                            'name' => 'need_invoice',
                            'label' => 'Perlu Invoice',
                            'description' => 'Generate invoice otomatis setelah pesanan disimpan'
                        ],
                        [
                            'name' => 'send_notification',
                            'label' => 'Kirim Notifikasi',
                            'description' => 'Kirim notifikasi ke customer via email/WhatsApp'
                        ],
                        [
                            'name' => 'include_samples',
                            'label' => 'Sertakan Sample',
                            'description' => 'Tambahkan sample produk lain sebagai bonus'
                        ]
                    ]
                ],
                [
                    'type' => 'textarea',
                    'name' => 'catatan_internal',
                    'label' => 'Catatan Internal',
                    'required' => false,
                    'rows' => 3,
                    'placeholder' => 'Catatan khusus untuk tim internal, instruksi khusus packaging, dll...',
                    'hint' => 'Catatan ini tidak akan dilihat customer'
                ]
            ]
        ]
    ]"
    :action-buttons="[
        [
            'type' => 'submit',
            'text' => 'Konfirmasi Pesanan',
            'value' => 'confirm',
            'class' => 'bg-[#2D4F2B] text-white hover:bg-[#1E3A1C] focus:ring-4 focus:ring-[#2D4F2B]/20',
            'icon' => '<svg class=\'w-5 h-5 inline mr-2\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z\'/></svg>'
        ],
        [
            'type' => 'submit',
            'text' => 'Simpan Draft',
            'value' => 'draft',
            'class' => 'bg-gray-100 text-gray-700 hover:bg-gray-200',
            'icon' => '<svg class=\'w-5 h-5 inline mr-2\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4\'/></svg>'
        ],
        [
            'type' => 'button',
            'text' => 'Generate Invoice',
            'class' => 'bg-blue-100 text-blue-700 hover:bg-blue-200',
            'onclick' => 'generateInvoicePreview()',
            'icon' => '<svg class=\'w-5 h-5 inline mr-2\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z\'/></svg>'
        ],
        [
            'type' => 'button',
            'text' => 'Hitung Ongkir',
            'class' => 'bg-green-100 text-green-700 hover:bg-green-200',
            'onclick' => 'hitungOngkir()',
            'icon' => '<svg class=\'w-5 h-5 inline mr-2\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z\'/></svg>'
        ],
        [
            'type' => 'link',
            'text' => 'Batal',
            'href' => route('admin.transaksi.index'),
            'class' => 'bg-white text-gray-700 border border-gray-300 hover:bg-gray-50'
        ]
    ]"
/>

<script>
// Order specific functions
function generateInvoicePreview() {
    const judulPesanan = document.getElementById('judul_pesanan').value;
    const namaPelanggan = document.getElementById('nama_pelanggan').value;
    const detailProduk = document.getElementById('detail_produk').value;
    const totalNilai = document.getElementById('total_nilai_pesanan').value;

    if (!judulPesanan || !namaPelanggan || !detailProduk || !totalNilai) {
        alert('Mohon lengkapi data pesanan terlebih dahulu untuk generate invoice');
        return;
    }

    const invoiceWindow = window.open('', 'invoice', 'width=800,height=600,scrollbars=yes');
    const invoiceNumber = 'INV-' + new Date().getFullYear() + '-' + String(Date.now()).slice(-6);
    const currentDate = new Date().toLocaleDateString('id-ID');

    invoiceWindow.document.write(`
        <html>
            <head>
<link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
                <title>Invoice Preview: ${invoiceNumber}</title>
                <style>
                    body { font-family: Arial, sans-serif; padding: 20px; }
                    .header { text-align: center; border-bottom: 2px solid #2D4F2B; padding-bottom: 20px; margin-bottom: 30px; }
                    .company-name { color: #2D4F2B; font-size: 24px; font-weight: bold; }
                    .invoice-info { display: flex; justify-content: space-between; margin-bottom: 30px; }
                    .client-info { background: #f8f9fa; padding: 15px; border-radius: 8px; margin-bottom: 20px; }
                    .product-table { width: 100%; border-collapse: collapse; margin: 20px 0; }
                    .product-table th, .product-table td { border: 1px solid #ddd; padding: 12px; text-align: left; }
                    .product-table th { background-color: #2D4F2B; color: white; }
                    .total-row { font-weight: bold; background-color: #f8f9fa; }
                    .footer { margin-top: 40px; font-size: 12px; color: #666; }
                </style>
            </head>
            <body>
                <div class="header">
                    <div class="company-name">PT UGREEN ESSENTIAL OIL</div>
                    <div>Jl. Industri Essential Oil No. 123, Jakarta 12345</div>
                    <div>Telp: (021) 123-4567 | Email: info@ugreen.co.id</div>
                </div>

                <div class="invoice-info">
                    <div>
                        <h3>INVOICE</h3>
                        <strong>No. Invoice: ${invoiceNumber}</strong><br>
                        <strong>Tanggal: ${currentDate}</strong>
                    </div>
                </div>

                <div class="client-info">
                    <h4>Kepada:</h4>
                    <strong>${namaPelanggan}</strong><br>
                    ${document.getElementById('alamat_pengiriman').value}<br>
                    Telp: ${document.getElementById('nomor_telepon').value}
                </div>

                <h4>Detail Pesanan: ${judulPesanan}</h4>
                <div style="white-space: pre-line; background: #f8f9fa; padding: 15px; border-radius: 8px;">
                    ${detailProduk}
                </div>

                <div style="text-align: right; margin-top: 30px; font-size: 18px;">
                    <strong>TOTAL: Rp ${parseInt(totalNilai).toLocaleString('id-ID')}</strong>
                </div>

                <div class="footer">
                    <p><strong>Catatan:</strong></p>
                    <p>• Pembayaran dapat dilakukan melalui transfer bank ke rekening yang tertera</p>
                    <p>• Barang akan dikirim setelah pembayaran dikonfirmasi</p>
                    <p>• Untuk informasi lebih lanjut hubungi customer service kami</p>
                    <br>
                    <p style="text-align: center;"><em>Terima kasih atas kepercayaan Anda kepada PT UGREEN Essential Oil</em></p>
                </div>
            </body>
        </html>
    `);
}

function hitungOngkir() {
    const kotaTujuan = document.getElementById('kota_tujuan').value;
    const estimasiBerat = document.getElementById('estimasi_berat').value;
    const jenisKirim = document.getElementById('jenis_pengiriman').value;

    if (!kotaTujuan) {
        alert('Pilih kota tujuan terlebih dahulu');
        return;
    }

    // Simulasi perhitungan ongkir
    let baseRate = 0;
    switch(kotaTujuan) {
        case 'jakarta': baseRate = 15000; break;
        case 'surabaya': baseRate = 25000; break;
        case 'bandung': baseRate = 18000; break;
        case 'medan': baseRate = 35000; break;
        case 'yogyakarta': baseRate = 22000; break;
        default: baseRate = 30000;
    }

    let multiplier = 1;
    switch(jenisKirim) {
        case 'express': multiplier = 1.5; break;
        case 'same-day': multiplier = 2.5; break;
        case 'cargo': multiplier = 0.8; break;
    }

    const berat = parseFloat(estimasiBerat) || 1;
    const ongkir = Math.ceil((baseRate * multiplier * Math.max(1, berat)) / 1000) * 1000;

    alert(`Estimasi Ongkos Kirim:\nTujuan: ${kotaTujuan.charAt(0).toUpperCase() + kotaTujuan.slice(1)}\nJenis: ${jenisKirim}\nBerat: ${berat} kg\nOngkir: Rp ${ongkir.toLocaleString('id-ID')}`);
}

// Auto format number input
document.addEventListener('DOMContentLoaded', function() {
    const totalInput = document.getElementById('total_nilai_pesanan');
    if (totalInput) {
        totalInput.addEventListener('input', function() {
            // Remove non-numeric characters
            let value = this.value.replace(/[^0-9]/g, '');
            this.value = value;
        });
    }
});
</script>
@endsection
