# Absensi Siswa dengan QR

Satu akun Google guru mengelola data siswa, membuat kartu QR, dan mencatat kehadiran. Siswa cukup membawa kartu saat absensi. Aplikasi mencatat satu kali per NIS setiap hari. Tanggal dan jam mengikuti zona waktu spreadsheet, dengan WITA sebagai setelan awal.

## Komponen

| Komponen | Fungsi |
| --- | --- |
| `Blogger.html` | Halaman Blogger dengan tombol Masuk sebagai guru dan pemindai kamera langsung. |
| `Index.html` | Dashboard guru dengan rekap berdasarkan tanggal, formulir siswa, pemindaian, dan cetak kartu. |
| `Code.gs` | Menu setup di Sheets, pemeriksaan akun Google guru, akses database, dan pencatatan absensi. |
| `Qr.html` | Generator QR 2D yang bekerja di browser tanpa layanan QR eksternal. |
| `appsscript.json` | Manifest dengan runtime V8 dan pengaturan akses khusus akun yang melakukan deploy. |
| `SISWA` | NIS, nama, kelas, kode QR, dan status aktif. |
| `ABSENSI` | Tanggal, jam, NIS, nama, kelas, dan status saat siswa hadir. |

Google menangani proses masuk. Apps Script juga memeriksa apakah email akun aktif cocok dengan akun guru yang ditetapkan saat penyiapan. Penulisan absensi menggunakan penguncian agar dua pemindaian bersamaan tidak membuat dua baris. QR menyimpan kode kartu acak. Nama, NIS, dan kelas tercetak sebagai teks pada kartu.

Apps Script membatasi akses kamera pada halaman HTML-nya. Tombol **Buka kamera** membuka halaman Blogger di tab tersendiri dengan HTTPS. Halaman tersebut meminta izin kamera, membaca QR dari video secara lokal dengan jsQR, dan mengirim kode kartu ke dashboard yang sudah masuk. Cuplikan video tidak diunggah.

## Pasang Google Sheets dan Apps Script

1. Buat Google Spreadsheet dari akun Google guru yang akan menggunakan aplikasi. Akun yang sama dipakai untuk menyiapkan spreadsheet, melakukan deployment, dan masuk melalui Blogger. Jadikan spreadsheet privat.
2. Dari spreadsheet pilih **Ekstensi → Apps Script**. Tempel isi `Code.gs` ke file skrip yang tersedia. Buat dua file HTML bernama `Index` dan `Qr`, lalu tempel isi file yang sesuai.
3. Di **Project Settings**, aktifkan **Show “appsscript.json” manifest file in editor**. Buka manifest, ganti dengan isi `appsscript.json`, lalu simpan.
4. Muat ulang spreadsheet. Pilih **Absensi QR → Siapkan absensi dan akun guru** dan setujui izin Google jika diminta. Menu ini membuat tab `SISWA` dan `ABSENSI`, lalu menampilkan email akun guru yang terhubung.
5. Di Apps Script pilih **Deploy → New deployment → Web app**. Pada **Execute as**, pilih **Me**. Pada **Who has access**, pilih **Only myself (Hanya saya)**. Simpan URL deployment yang berakhiran `/exec`.

## Pasang halaman Blogger

1. Buka [Blogger](https://www.blogger.com/) dan pilih blog Anda. Dari menu kiri klik **Halaman → Halaman baru**. Jika sudah ada halaman Absensi Siswa, buka halaman itu.
2. Isi judul **Absensi Siswa**. Di kiri atas editor, pilih **Tampilan HTML** melalui menu ikon pensil.
3. Buka `Blogger.html` dengan editor teks. Ganti `GANTI_DENGAN_URL_WEB_APP_EXEC` dengan URL Apps Script yang berakhiran `/exec`. Salin seluruh kode ke editor HTML Blogger, termasuk bagian `<script>` di bawahnya.
4. Tetap di tampilan HTML dan klik **Publikasikan** atau **Perbarui**. Klik **Lihat** pada daftar halaman, lalu salin alamat halaman publik. Contohnya `https://nama-blog.blogspot.com/p/absensi-siswa.html`. Gunakan URL `https://` dan buang bagian seperti `?m=1` atau `#…` jika ada.
5. Kembali ke Google Sheets. Muat ulang halaman, lalu klik **Absensi QR → Hubungkan kamera Blogger**. Tempel URL halaman publik dari langkah 4. Buka dashboard Apps Script kembali agar alamat kamera yang baru digunakan.
6. Agar halaman tampil di menu blog, buka **Tata letak → Halaman** lalu pilih halaman **Absensi Siswa**.

## Gunakan dan uji setelah deploy

1. Buka Blogger, klik **Masuk sebagai guru**, lalu masuk dengan akun Google guru jika Google memintanya. Jika akun yang tepat sudah aktif, dashboard langsung terbuka. Uji juga dari akun lain untuk memastikan akses ditolak.
2. Buka **Data siswa → Tambah siswa**, isi NIS, nama lengkap, dan kelas. Klik **Simpan dan buat QR**. Data masuk ke Google Sheets dan kartu langsung terbuka. NIS seperti `00017` disimpan dengan nol di depannya.
3. Pilih **Cetak kartu** atau **Unduh QR PNG**. Kartu yang sudah dibuat bisa dibuka lagi lewat **Lihat kartu** di daftar siswa. Pada pengaturan cetak, matikan header dan footer browser jika muncul. PDF dapat dipilih sebagai tujuan cetak.
4. Di menu **Absensi**, klik **Buka kamera**. Izinkan pop-up jika browser memblokir tab baru. Di tab Blogger, pilih **Izinkan** saat muncul permintaan akses kamera. Arahkan kartu ke pratinjau live. Tunggu pesan **Kehadiran berhasil dicatat**, angkat kartu, lalu klik **Pindai berikutnya** untuk kartu lain. Klik **Tutup kamera** saat selesai.
5. Pindai kartu yang sama dua kali dan pastikan Google Sheets hanya mencatat satu baris pada hari yang sama. Jika memakai alat pindai QR/2D USB, fokuskan kolom kode di dashboard dan pindai dalam mode keyboard. Klik **Catat dari kode** jika alat tidak mengirim Enter.
6. Untuk menonaktifkan kartu, ubah kolom `Aktif` di `SISWA` menjadi `FALSE`. Untuk mengganti kode kartu yang hilang, kosongkan kolom `Kode QR` untuk siswa tersebut, buka kartunya lagi, lalu cetak ulang. Gunakan NIS yang tetap agar rekap lama tetap konsisten.

Jika sekolah menggunakan WIB atau WIT, atur zona waktu dari **File → Setelan** di spreadsheet. Setelah mengubah kode aplikasi, buat versi baru pada deployment yang sama agar URL Blogger tetap berlaku.

## Perbarui versi lama

1. Ganti isi `Code.gs`, `Index.html`, dan `Qr.html` pada proyek Apps Script yang sama. Cocokkan manifest dengan `appsscript.json` dalam paket.
2. Pada **Deploy → Manage deployments**, pilih deployment lama, klik **Edit** (ikon pensil), pilih **New version**, pastikan akses **Only myself**, lalu klik **Deploy**. Gunakan URL `/exec` yang sama.
3. Jika sebelumnya aplikasi memakai kunci akses petugas, jalankan **Siapkan absensi dan akun guru** dengan akun Google guru. Jika akun guru sudah terhubung, langsung lanjut.
4. Perbarui halaman Blogger memakai `Blogger.html` terbaru, lalu jalankan **Hubungkan kamera Blogger** di Google Sheets. Tab siswa, riwayat, dan kartu lama tetap dapat digunakan.

## Jika kamera belum terbuka

| Yang terlihat | Cara memeriksa |
| --- | --- |
| Tombol masih bertuliskan **Pindai dari foto** | Pastikan **New version** sudah dipilih saat memperbarui deployment, lalu buka kembali URL `/exec`. |
| Tombol **Buka kamera** tidak membuka tab | Izinkan pop-up untuk dashboard Apps Script dan coba lagi. |
| Tab Blogger terbuka tetapi hanya menampilkan halaman login | Pastikan seluruh kode `Blogger.html`, termasuk `<script>`, sudah dipublikasikan di URL halaman yang disimpan pada menu **Hubungkan kamera Blogger**. |
| Kamera menampilkan penolakan izin | Buka pengaturan situs untuk domain Blogger, izinkan **Kamera**, lalu klik **Coba aktifkan kamera**. |
