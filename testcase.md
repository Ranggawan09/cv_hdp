# DOKUMEN PENGUJIAN BLACK BOX TESTING
**Sistem Informasi Transaksi, Produksi & Pelacakan Pesanan**  
**CV Hari Dua Putra (Percetakan & Sablon Jombang)**

---

## 1. DESKRIPSI PENGUJIAN

Pengujian *black box* dilakukan untuk memastikan setiap *use case* berjalan sebagaimana mestinya tanpa meninjau struktur kode program. Pengujian mencakup sembilan *use case* (UC-1 sampai UC-9) dengan total 54 skenario uji: No. 1 sampai No. 46 untuk UC-1 sampai UC-8, dan No. 47 sampai No. 54 untuk UC-9 (Laporan Penjualan & Keuangan). Data yang dipakai pada pengujian adalah data operasional workshop CV Hari Dua Putra (periode 31 Oktober–14 November 2026, 5 kategori layanan, 7 jenis produk cetak dan sablon, 11 data pelanggan, 13 baris transaksi pesanan, dan 33 riwayat log fase produksi).

---

## 2. TABEL PENGUJIAN BLACK BOX TESTING

### UC-1: Autentikasi Pengguna & Hak Akses (No. 1 – 6)

| No. | Skenario Uji | Langkah Uji | Hasil yang Diharapkan | Hasil Aktual | Status |
| :---: | :--- | :--- | :--- | :--- | :---: |
| 1 | Pengujian login petugas dengan kredensial yang valid | 1. Buka halaman `/login`<br>2. Masukkan email: `admin@cvhari.dua`<br>3. Masukkan password: `password`<br>4. Klik tombol "Masuk" | Sistem berhasil mengautentikasi dan mengalihkan halaman ke Dashboard Admin | Berhasil login, dialihkan ke `/admin/dashboard`, nama admin tampil | Valid (PASS) |
| 2 | Pengujian login dengan kata sandi salah (*Negative*) | 1. Buka halaman `/login`<br>2. Masukkan email: `admin@cvhari.dua`<br>3. Masukkan password: `password_salah123`<br>4. Klik tombol "Masuk" | Sistem menolak login dan menampilkan pesan kesalahan kredensial | Login ditolak, tampil notifikasi kredensial tidak sesuai | Valid (PASS) |
| 3 | Pengujian login dengan form input kosong (*Negative*) | 1. Buka halaman `/login`<br>2. Kosongkan kolom email dan password<br>3. Klik tombol "Masuk" | Sistem memvalidasi bahwa email dan password wajib diisi | Validasi form muncul, proses submit diblokir sistem | Valid (PASS) |
| 4 | Pengujian proteksi akses URL admin tanpa login (*Security*) | 1. Buka browser pada tab incognito<br>2. Akses langsung URL: `http://127.0.0.1:8000/admin/dashboard` | Akses diblokir oleh middleware dan dialihkan otomatis ke halaman login | Pengguna otomatis dialihkan ke halaman `/login` | Valid (PASS) |
| 5 | Pengujian fitur toggle intip kata sandi (*Show/Hide Password*) | 1. Ketik karakter pada kolom kata sandi di halaman login<br>2. Klik tombol ikon mata (*eye icon*) | Tipe input berganti antara `password` (bintang) dan `text` (terbaca) | Karakter password terlihat saat ikon aktif dan tersembunyi saat mati | Valid (PASS) |
| 6 | Pengujian logout petugas dari sistem | 1. Login sebagai admin<br>2. Klik tombol "Logout" pada menu sidebar | Sesi login dihapus dari server dan halaman dialihkan kembali ke `/login` | Sesi berakhir, dialihkan ke `/login` dengan pesan sukses keluar | Valid (PASS) |

---

### UC-2: Menjelajahi Katalog & Detail Produk (No. 7 – 12)

| No. | Skenario Uji | Langkah Uji | Hasil yang Diharapkan | Hasil Aktual | Status |
| :---: | :--- | :--- | :--- | :--- | :---: |
| 7 | Pengujian menampilkan daftar seluruh katalog produk | 1. Buka halaman utama website<br>2. Klik menu "Katalog Produk" (`/katalog`) | Menampilkan daftar seluruh produk dengan kartu, gambar, dan harga satuan | Seluruh produk tampil rapi pada grid layout responsif | Valid (PASS) |
| 8 | Pengujian penyaringan produk berdasarkan kategori | 1. Buka halaman `/katalog`<br>2. Klik tombol kategori "Sablon Kaos" | Menampilkan hanya produk yang termasuk dalam kategori Sablon Kaos | Grid produk terfilter presisi hanya menampilkan produk sablon kaos | Valid (PASS) |
| 9 | Pengujian pencarian produk berdasarkan nama yang valid | 1. Buka `/katalog`<br>2. Ketik kata kunci: `Sticker` pada bar pencarian<br>3. Tekan Enter | Menampilkan produk yang mengandung kata "Sticker" | Produk *Sticker Vinyl / Bontax Die Cut* tampil pada hasil | Valid (PASS) |
| 10 | Pengujian pencarian produk dengan kata kunci tidak ada (*Negative*) | 1. Buka `/katalog`<br>2. Ketik kata kunci sembarang: `xyz999_fiktif`<br>3. Tekan Enter | Sistem menampilkan pesan informatif bahwa produk tidak ditemukan | Tampil pesan *"Tidak ada produk yang cocok dengan pencarian Anda"* | Valid (PASS) |
| 11 | Pengujian kalkulasi otomatis Estimasi Subtotal pada detail produk | 1. Buka detail produk `/katalog/1`<br>2. Ubah kolom kuantitas dari 1 menjadi 10 pcs | Nilai Estimasi Subtotal otomatis terhitung Rp 650.000 secara *real-time* | Box subtotal langsung berubah menjadi Rp 650.000 dengan teks kontras tinggi | Valid (PASS) |
| 12 | Pengujian tombol penambah (+) dan pengurang (-) kuantitas | 1. Buka detail produk `/katalog/1`<br>2. Klik tombol (+) sebanyak 3 kali<br>3. Klik tombol (-) hingga batas minimum | Kuantitas bertambah dan tidak dapat bernilai kurang dari 1 pcs | Angka kuantitas bertambah/berkurang dengan batas minimal 1 pcs | Valid (PASS) |

---

### UC-3: Keranjang Belanja & Unggah Berkas Desain (No. 13 – 19)

| No. | Skenario Uji | Langkah Uji | Hasil yang Diharapkan | Hasil Aktual | Status |
| :---: | :--- | :--- | :--- | :--- | :---: |
| 13 | Pengujian penambahan produk ke keranjang tanpa berkas desain | 1. Buka detail produk<br>2. Masukkan Qty: `5` dan spesifikasi warna/ukuran<br>3. Klik "Tambah ke Keranjang" | Produk tersimpan ke sesi keranjang dan dialihkan ke `/keranjang` | Produk masuk ke keranjang, counter badge bertambah | Valid (PASS) |
| 14 | Pengujian penambahan produk dengan unggah desain valid | 1. Pilih berkas desain ekstensi `.cdr` ukuran 8.5 MB<br>2. Klik "Tambah ke Keranjang" | Berkas terunggah ke storage dan muncul label desain terlampir | File tersimpan di storage dan muncul label *"File Desain Terlampir"* | Valid (PASS) |
| 15 | Pengujian unggah berkas dengan format yang dilarang (*Negative*) | 1. Pilih berkas berformat: `aplikasi_jahat.exe`<br>2. Klik "Tambah ke Keranjang" | Sistem menolak unggahan dan menampilkan pesan error validasi format | Berkas ditolak, tampil error format file tidak didukung | Valid (PASS) |
| 16 | Pengujian batas ukuran berkas melebihi 25 MB (*Boundary Value*) | 1. Pilih berkas desain berukuran 30 MB (`banner.psd`)<br>2. Klik "Tambah ke Keranjang" | Sistem memblokir unggahan yang melebihi batas kapasitas 25 MB | Unggahan diblokir dengan pesan validasi ukuran maksimal 25 MB | Valid (PASS) |
| 17 | Pengujian pembaruan kuantitas produk pada keranjang | 1. Buka halaman `/keranjang`<br>2. Ubah kuantitas item dari 5 menjadi 15 pcs<br>3. Klik tombol update | Subtotal per item dan Total Belanja dikalkulasi ulang secara otomatis | Nilai subtotal dan total belanja terupdate sesuai kuantitas baru | Valid (PASS) |
| 18 | Pengujian penghapusan salah satu item dari keranjang | 1. Buka `/keranjang`<br>2. Klik tombol Hapus (ikon sampah) pada baris item | Item terpilih terhapus dari daftar keranjang belanja | Item berhasil dihapus dan total tagihan keranjang berkurang | Valid (PASS) |
| 19 | Pengujian pengosongan seluruh item keranjang belanja | 1. Buka `/keranjang`<br>2. Klik tombol "Kosongkan Keranjang" | Seluruh item terhapus dan menampilkan pesan keranjang kosong | Keranjang bersih dan menampilkan halaman *"Keranjang Masih Kosong"* | Valid (PASS) |

---

### UC-4: Formulir Checkout & Pemesanan (No. 20 – 25)

| No. | Skenario Uji | Langkah Uji | Hasil yang Diharapkan | Hasil Aktual | Status |
| :---: | :--- | :--- | :--- | :--- | :---: |
| 20 | Pengujian akses checkout saat keranjang kosong (*Negative*) | 1. Pastikan keranjang kosong<br>2. Ketik URL `/checkout` langsung pada browser | Akses dicegah, dialihkan kembali ke halaman katalog produk | Pengguna dialihkan ke `/katalog` dengan notifikasi keranjang kosong | Valid (PASS) |
| 21 | Pengujian checkout sukses dengan data pemesan lengkap | 1. Isi form: Nama `Budi`, WA `081234567890`, Alamat `Ngoro`<br>2. Klik "Konfirmasi & Pesan" | Pesanan tersimpan di DB, kode `ORD-xxx` terbit, WA terpicu | Pesanan tersimpan, nomor unik terbit, masuk ke halaman sukses | Valid (PASS) |
| 22 | Pengujian validasi checkout tanpa nama pemesan (*Negative*) | 1. Kosongkan kolom Nama Pemesan<br>2. Isi nomor WhatsApp<br>3. Klik "Konfirmasi & Pesan" | Sistem memblokir submit dan menampilkan pesan nama wajib diisi | Validasi aktif, tampil notifikasi *"Nama pemesan wajib diisi"* | Valid (PASS) |
| 23 | Pengujian validasi checkout tanpa nomor WhatsApp (*Negative*) | 1. Isi Nama Pemesan<br>2. Kosongkan kolom Nomor WhatsApp<br>3. Klik "Konfirmasi & Pesan" | Sistem memblokir submit dan menampilkan pesan WA wajib diisi | Validasi aktif, tampil notifikasi *"Nomor WhatsApp wajib diisi"* | Valid (PASS) |
| 24 | Pengujian normalisasi otomatis nomor WhatsApp lokal | 1. Masukkan nomor berawalan lokal: `089522143431`<br>2. Selesaikan proses checkout | Sistem mengonversi otomatis ke format internasional `628...` | Nomor di basis data tersimpan presisi dalam format `6289522143431` | Valid (PASS) |
| 25 | Pengujian tombol CTA konfirmasi WhatsApp di halaman sukses | 1. Pada halaman checkout sukses<br>2. Klik tombol "Konfirmasi Pesanan via WhatsApp" | Membuka tautan wa.me dengan template resmi terisi nomor order | WhatsApp Web/App terbuka menuju nomor CS dengan teks pesanan | Valid (PASS) |

---

### UC-5: Pelacakan Pesanan Real-Time (No. 26 – 30)

| No. | Skenario Uji | Langkah Uji | Hasil yang Diharapkan | Hasil Aktual | Status |
| :---: | :--- | :--- | :--- | :--- | :---: |
| 26 | Pengujian pelacakan pesanan dengan nomor order valid | 1. Buka menu `/lacak`<br>2. Masukkan nomor: `ORD-20261109-001`<br>3. Klik tombol "Lacak Pesanan" | Menampilkan progres 4 fase produksi, item pesanan, dan log riwayat | Rincian data pesanan dan linimasa produksi tampil akurat | Valid (PASS) |
| 27 | Pengujian pelacakan pesanan dengan nomor tidak terdaftar (*Negative*) | 1. Buka menu `/lacak`<br>2. Masukkan nomor sembarang: `ORD-99999999-999`<br>3. Klik tombol "Lacak Pesanan" | Sistem menampilkan pesan bahwa nomor pesanan tidak ditemukan | Tampil pesan ramah *"Nomor pesanan tidak ditemukan di database"* | Valid (PASS) |
| 28 | Pengujian pelacakan pesanan dengan form kosong (*Negative*) | 1. Buka menu `/lacak`<br>2. Biarkan kolom nomor pesanan kosong<br>3. Klik tombol "Lacak Pesanan" | Validasi sistem memblokir pencarian dengan form kosong | Muncul pesan validasi *"Nomor pesanan wajib diisi"* | Valid (PASS) |
| 29 | Pengujian visualisasi status alur 4 fase pengerjaan | 1. Buka detail lacak pesanan berstatus "Siap Diambil" | Menampilkan stepper aktif dengan warna Royal Sapphire dan centang | Visual linimasa aktif sesuai status terkini pada basis data | Valid (PASS) |
| 30 | Pengujian cetak nota digital pelacakan mandiri oleh pembeli | 1. Di halaman detail pelacakan pesanan<br>2. Klik tombol "Cetak" | Membuka dialog print peramban dengan layout invoice bersih | Jendela Print Preview muncul rapi siap dicetak atau disimpan PDF | Valid (PASS) |

---

### UC-6: Layanan Notifikasi & Chatbot WhatsApp Gateway (No. 31 – 34)

| No. | Skenario Uji | Langkah Uji | Hasil yang Diharapkan | Hasil Aktual | Status |
| :---: | :--- | :--- | :--- | :--- | :---: |
| 31 | Pengujian pengiriman notifikasi keluar otomatis (*Outbound*) | 1. Buat pesanan baru melalui form checkout web<br>2. Periksa aplikasi WhatsApp nomor pemesan | Pembeli menerima pesan konfirmasi otomatis berisi invoice & link lacak | Pesan WhatsApp otomatis masuk ke HP pembeli melalui gateway Fonnte | Valid (PASS) |
| 32 | Pengujian respons chatbot untuk kueri nomor pesanan valid | 1. Kirim chat dari HP pemesan ke nomor CS:<br>`Halo cek pesanan ORD-20261109-001` | Bot webhook Fonnte membalas otomatis status fase, tagihan, dan link lacak | Bot membalas rincian status pengerjaan secara real-time dari database | Valid (PASS) |
| 33 | Pengujian respons chatbot untuk nomor pesanan tidak terdaftar | 1. Kirim chat ke nomor CS:<br>`Cek status ORD-00000000-000` | Bot membalas bahwa nomor pesanan tidak ditemukan di database | Bot memberi balasan sopan meminta pelanggan memeriksa nomor order | Valid (PASS) |
| 34 | Pengujian respons chatbot untuk pesan sapaan umum pembuka | 1. Kirim pesan sapaan ke nomor CS:<br>`Halo Admin CV Hari Dua Putra` | Bot membalas salam pembuka dan petunjuk format cek pesanan | Bot membalas otomatis panduan layanan konsumen CV HDP | Valid (PASS) |

---

### UC-7: Manajemen Pesanan & Status Produksi Admin (No. 35 – 40)

| No. | Skenario Uji | Langkah Uji | Hasil yang Diharapkan | Hasil Aktual | Status |
| :---: | :--- | :--- | :--- | :--- | :---: |
| 35 | Pengujian menampilkan daftar seluruh pesanan masuk | 1. Login sebagai admin<br>2. Buka menu `/admin/orders` | Tabel memuat data seluruh pesanan pelanggan secara kronologis | Seluruh transaksi tampil lengkap beserta filter status pengerjaan | Valid (PASS) |
| 36 | Pengujian filter daftar pesanan berdasarkan status fase | 1. Klik tombol filter status: "Proses Sablon" | Tabel hanya menampilkan pesanan yang sedang dalam proses sablon | Data pesanan terfilter akurat sesuai status yang dipilih | Valid (PASS) |
| 37 | Pengujian pembaruan fase pengerjaan pesanan | 1. Buka detail pesanan `/admin/orders/{id}`<br>2. Ubah status ke "Finishing"<br>3. Klik tombol Simpan | Status terupdate di DB, riwayat bertambah, notifikasi WA terkirim | Status pesanan terupdate dan riwayat log pengerjaan bertambah | Valid (PASS) |
| 38 | Pengujian pembaruan status pembayaran transaksi | 1. Di detail pesanan, ubah status pembayaran ke "Lunas"<br>2. Klik tombol Update | Status pembayaran berubah hijau Lunas dan sisa tagihan Rp 0 | Badge pembayaran berubah menjadi LUNAS | Valid (PASS) |
| 39 | Pengujian unduh berkas desain asli pesanan pembeli | 1. Pada pesanan yang berlampiran desain<br>2. Klik tombol "Unduh Desain" | Berkas desain pembeli terunduh utuh ke komputer admin | Berkas berhasil didownload tanpa kerusakan data (*file integrity*) | Valid (PASS) |
| 40 | Pengujian pemicu manual kirim notifikasi WhatsApp | 1. Klik tombol "Kirim Update WA" pada detail pesanan | Gateway Fonnte mengirimkan ulang progres pesanan ke WA pembeli | Pesan WhatsApp konfirmasi terkirim ulang ke nomor pelanggan | Valid (PASS) |

---

### UC-8: Manajemen Master Data Produk & Kategori (No. 41 – 46)

| No. | Skenario Uji | Langkah Uji | Hasil yang Diharapkan | Hasil Aktual | Status |
| :---: | :--- | :--- | :--- | :--- | :---: |
| 41 | Pengujian penambahan kategori layanan baru | 1. Buka `/admin/categories`<br>2. Klik Tambah<br>3. Isi Nama: `Bordir Komputer`<br>4. Klik Simpan | Kategori baru tersimpan dan muncul di daftar kategori katalog publik | Kategori baru berhasil ditambahkan dan tampil pada tabel | Valid (PASS) |
| 42 | Pengujian penambahan produk baru dengan unggah foto | 1. Buka `/admin/products/create`<br>2. Isi data produk & upload foto<br>3. Klik Simpan | Produk tersimpan di database dan foto tersimpan di storage | Produk baru berhasil tersimpan dan langsung tampil di katalog publik | Valid (PASS) |
| 43 | Pengujian validasi harga produk bernilai negatif (*BVA*) | 1. Di form tambah produk, masukkan harga: `-25000`<br>2. Klik Simpan | Validasi sistem memblokir input harga bernilai negatif/minus | Sistem menampilkan pesan bahwa harga harus berupa angka positif | Valid (PASS) |
| 44 | Pengujian pengubahan data informasi dan harga produk | 1. Klik tombol Edit pada salah satu produk<br>2. Ubah harga produk menjadi `90000`<br>3. Klik Simpan | Data produk terperbarui dan harga terbaru tampil di katalog publik | Harga produk berhasil terupdate secara real-time | Valid (PASS) |
| 45 | Pengujian penghapusan data produk dari sistem | 1. Klik tombol Hapus pada produk uji coba<br>2. Konfirmasi dialog konfirmasi hapus | Produk terhapus secara permanen dari basis data | Produk terhapus dari daftar admin dan katalog publik | Valid (PASS) |
| 46 | Pengujian menampilkan direktori data pelanggan | 1. Buka menu `/admin/customers` | Menampilkan riwayat nama, nomor WA, dan total akumulasi transaksi | Daftar pelanggan dan riwayat pesanan tampil teratur | Valid (PASS) |

---

### UC-9: Laporan Penjualan & Keuangan (No. 47 – 54)

| No. | Skenario Uji | Langkah Uji | Hasil yang Diharapkan | Hasil Aktual | Status |
| :---: | :--- | :--- | :--- | :--- | :---: |
| 47 | Pengujian menampilkan ringkasan eksekutif omzet | 1. Buka menu `/admin/reports` | Menampilkan 4 kartu ringkasan: Total Penjualan, Lunas, Volume, Dalam Proses | Kartu statistik omzet dan performa kasir tampil presisi | Valid (PASS) |
| 48 | Pengujian filter laporan omzet rentang tanggal kustom | 1. Masukkan Tanggal Mulai: `01/11/2026`<br>2. Masukkan Tanggal Selesai: `14/11/2026`<br>3. Klik Filter | Rekapitulasi omzet dan tabel pesanan disaring sesuai rentang tanggal | Angka omzet dan daftar transaksi tersaring presisi | Valid (PASS) |
| 49 | Pengujian filter cepat preset periode (Bulan Ini) | 1. Buka laporan<br>2. Klik tombol shortcut "Bulan Ini" | Tanggal terisi otomatis periode bulan berjalan dan data disaring | Rekapitulasi omzet bulan berjalan langsung tampil | Valid (PASS) |
| 50 | Pengujian filter cepat preset periode (Tahun Ini) | 1. Buka laporan<br>2. Klik tombol shortcut "Tahun Ini" | Tanggal terisi otomatis periode tahun berjalan dan data disaring | Rekapitulasi omzet tahun berjalan langsung tampil | Valid (PASS) |
| 51 | Pengujian validasi tanggal akhir mendahului tanggal awal (*Negative*) | 1. Isi Tanggal Mulai: `14/11/2026`<br>2. Isi Tanggal Selesai: `01/11/2026`<br>3. Klik Filter | Sistem mendeteksi anomali tanggal dan memberi pesan validasi logis | Muncul notifikasi validasi tanggal tidak logis | Valid (PASS) |
| 52 | Pengujian tampilan tabel rincian transaksi penjualan | 1. Pada halaman laporan yang terfilter<br>2. Periksa tabel transaksi | Menampilkan rincian tanggal, pelanggan, nomor order, total, dan status bayar | Seluruh baris transaksi tampil sesuai periode filter | Valid (PASS) |
| 53 | Pengujian mode tampilan cetak dokumen rekapitulasi formal | 1. Klik tombol "Cetak Laporan / PDF" pada laporan | Tampilan beralih ke layout dokumen cetak resmi berkop surat CV Hari Dua Putra | Layout cetak bersih tanpa elemen navigasi admin | Valid (PASS) |
| 54 | Pengujian cetak dokumen laporan ke format PDF | 1. Di jendela Print Preview browser<br>2. Pilih tujuan "Save as PDF"<br>3. Klik tombol Simpan | Dokumen rekapitulasi penjualan terunduh rapi dalam format PDF formal | Berkas PDF laporan berhasil disimpan dan siap diarsipkan | Valid (PASS) |

---

## 3. KESIMPULAN PENGUJIAN

Berdasarkan keseluruhan **54 skenario uji pada 9 Use Case**:
1. Seluruh fungsi inti (katalog, unggah desain, kalkulasi subtotal, keranjang, checkout, pelacakan pesanan, chatbot WhatsApp, dan laporan keuangan) telah teruji dan berstatus **Valid (PASS)**.
2. Pengujian penanganan kondisi negatif (*Negative Testing*) dan nilai batas (*Boundary Value Analysis*) berjalan efektif menangkal kesalahan masukan pengguna.

**Status Akhir: MEMENUHI SYARAT & SIAP OPERASIONAL (ACCEPTED & PRODUCTION-READY)**
