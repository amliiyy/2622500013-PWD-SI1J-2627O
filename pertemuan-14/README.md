# PWD – Pertemuan 14 (UPDATE II)

## Identitas Pengembangan

- Nama: Amalia Halwa
- NIM: 2622500013
- Mata kuliah: Pemrograman Web Dasar
- Pertemuan: 14
- Topik: CRUD – UPDATE II: Validasi dan Penyimpanan Perubahan Data
- Direktori pengembangan: `pertemuan-14/`
- Baseline: Kode final P13

## Ruang Lingkup P14

Pengembangan P14 melanjutkan aplikasi P13 dengan menambahkan proses validasi dan penyimpanan perubahan data melalui operasi UPDATE pada tabel `tbl_kontak_2622500013`.

Ruang lingkup pengembangan meliputi:

1. Pemrosesan formulir edit menggunakan metode POST.
2. Validasi primary key dan data masukan di sisi peladen.
3. Normalisasi masukan sebelum penyimpanan.
4. Penyimpanan perubahan menggunakan MySQLi Prepared Statement.
5. Penerapan PRG dan flash message berbasis session.
6. Pemertahanan nilai masukan ketika validasi atau UPDATE tidak berhasil.
7. Pengujian UPDATE dan verifikasi hasil melalui READ.
8. Dokumentasi dan pengelolaan perkembangan kode menggunakan Git/GitHub.

Operasi CREATE dan READ dari P13 tetap dipertahankan. Operasi DELETE tidak termasuk dalam pembahasan P14.

## Catatan Tahapan Pengembangan

**Tahap A – Pendahuluan**

- Posisi P14: Melanjutkan proses UPDATE dari pemilihan data dan formulir edit pada P13.
- Fokus pengembangan: Validasi dan penyimpanan perubahan data.
- Status: Ruang lingkup pengembangan telah dipahami.
- Perubahan kode: Belum dilakukan pada tahap ini.

## B.1 Pemeriksaan Artefak P13

- Direktori sumber: `pertemuan-13/`
- Status aplikasi: Dapat dijalankan
- Tampilan profil dan navigasi: Berfungsi
- Fitur READ: Data berhasil ditampilkan
- Formulir edit: Data record berhasil ditampilkan
- Fitur CREATE: Berhasil

**Catatan hasil pemeriksaan:**

Aplikasi P13 dapat diakses melalui localhost, daftar data kontak ditampilkan, formulir edit menampilkan data record yang dipilih, dan formulir tambah tetap dapat digunakan.

**Status pemeriksaan:** Berhasil

**Catatan kendala:**

Foto profil awalnya tidak tampil karena `img` berupa file kosong, bukan direktori. Kendala diperbaiki pada salinan P14 dengan membuat direktori `img/` dan menyalin `foto-profil.jpg` dari artefak pertemuan sebelumnya.

## B.2 Pemeriksaan Struktur Direktori dan Lingkungan Pengembangan

**Lokasi direktori proyek:**
`C:\laragon\www\pwb\2627o\si1j\2622500013-PWD-SI1J-2627O\pertemuan-14\`

**Hasil pemeriksaan struktur direktori:**
- `index.php`: Tersedia
- `fungsi.php`: Tersedia
- `koneksi.php`: Tersedia
- `script.js`: Tersedia
- `style.css`: Tersedia
- `README.md`: Tersedia
- `database p13.sql`: Tidak tersedia, sesuai ketentuan penyalinan artefak P13
- Direktori `img/` dan berkas `foto-profil.jpg`: Tersedia

**Hasil pemeriksaan layanan:**
- Apache: Berjalan
- MySQL: Berjalan

**Alamat aplikasi P14:**
`http://localhost/pwb/2627o/si1j/2622500013-PWD-SI1J-2627O/pertemuan-14/`

**Hasil pengujian aplikasi:**
- Halaman utama: Dapat diakses
- Tampilan profil dan navigasi: Sesuai
- Penyajian data kontak: Data berhasil ditampilkan

**Catatan hasil pemeriksaan:**

Struktur direktori P14 sesuai susunan modul, layanan Apache dan MySQL berjalan, aplikasi dapat diakses melalui peramban, foto profil tampil, dan data kontak berhasil ditampilkan.

**Status pemeriksaan:** Berhasil

**Catatan kendala:**

Awalnya hasil penyalinan membentuk direktori `pertemuan-14` ganda dan direktori `img/` berupa file kosong. Kedua kendala telah diperbaiki.

## B.3 Pemeriksaan Basis Data dan Tabel Kontak

- Nama basis data: `db_pwd_2622500013`
- Nama tabel: `tbl_kontak_2622500013`
- Atribut primary key: `id`
- Tipe data `id`: `INT`
- `AUTO_INCREMENT`: Ya
- Jumlah record saat pemeriksaan: 8
- Record yang tersedia untuk pengujian: ID 1 sampai 8

**Hasil pemeriksaan:**
- Basis data tersedia: Ya
- Tabel kontak tersedia: Ya
- Struktur atribut sesuai: Ya
- Primary key dan `AUTO_INCREMENT` sesuai: Ya
- Record kontak tersedia: Ya

**Catatan hasil pemeriksaan:**

Basis data dan tabel kontak tersedia di phpMyAdmin. Atribut `id` bertipe INT, menjadi primary key, dan menggunakan AUTO_INCREMENT. Atribut nama, email, semester, tanggal, jenis_pesan, minat, prodi, dan pesan sesuai struktur P13. Terdapat 8 record dengan ID 1 sampai 8 yang dapat digunakan sebagai data uji.

**Status pemeriksaan:** Berhasil

**Catatan kendala:** Tidak ada.

## C. Pemahaman Alur Validasi dan Penyimpanan Perubahan Data

Materi yang telah dipelajari:
1. Alur UPDATE tahap kedua.
2. Pengiriman data formulir edit menggunakan POST.
3. Pemeriksaan metode permintaan dan aksi formulir.
4. Validasi primary key sebelum UPDATE.
5. Normalisasi dan validasi data masukan.
6. Penyimpanan perubahan menggunakan MySQLi Prepared Statement.
7. Pola Post-Redirect-Get (PRG) dan flash message.
8. Pemertahanan nilai masukan menggunakan session.
9. Verifikasi perubahan melalui operasi READ.

**Hasil pemahaman:**

Proses UPDATE P14 diawali dari formulir edit yang mengirimkan data perubahan, nilai aksi `update`, dan primary key melalui POST. Peladen memeriksa metode permintaan, aksi formulir, dan primary key, kemudian menormalisasi serta memvalidasi data masukan. Setelah record dipastikan tersedia, perubahan disimpan menggunakan kueri UPDATE dengan MySQLi Prepared Statement dan kondisi WHERE berdasarkan primary key. Pola PRG dan flash message digunakan untuk menyampaikan hasil pemrosesan, sedangkan nilai masukan dipertahankan melalui session apabila validasi atau UPDATE gagal. Keberhasilan perubahan diverifikasi melalui operasi READ.

**Status pembelajaran:** Selesai

**Perubahan kode:** Belum ada pada tahap C. Pembahasan bagian C berfokus pada pemahaman konsep dan alur pengembangan P14.
## D.1 Pemeriksaan Struktur Formulir Edit
- Berkas yang diperiksa: `index.php`
- Elemen formulir: `#contactForm`
- Metode formulir: `POST`
- Tujuan pengiriman: `index.php`
- Pencegahan pengiriman pada mode edit: Tidak ditemukan, pengiriman formulir edit sudah aktif dari baseline
- Data lama pada formulir edit: Ditampilkan
- Tombol formulir tambah: Tersedia

**Hasil pemeriksaan aktual:**
Formulir menggunakan metode POST dengan tujuan `index.php`. Data lama ditampilkan pada mode edit. Struktur awal belum membedakan class mode formulir dan belum mengirimkan nilai aksi, sehingga disesuaikan pada D.2 dan D.3.

**Status pemeriksaan:** Selesai

## D.2 Mengaktifkan Pengiriman Formulir Edit
- Berkas: `index.php`
- Lokasi perubahan: Elemen pembuka `#contactForm`
- Metode pengiriman: `POST`
- Atribut `onsubmit="return false;"`: Sudah dihapus

**Hasil pemeriksaan aktual:**
Elemen pembuka formulir menggunakan class `form-edit` pada mode edit dan `form-tambah` pada mode tambah. Atribut `data-validation="contact"` hanya diterapkan pada mode tambah. Formulir edit dapat dikirim menggunakan metode POST.

**Status:** Selesai

**Catatan:** Pengiriman formulir telah diaktifkan. Informasi aksi dan primary key ditambahkan pada tahap berikutnya.

## D.3 Pengiriman Aksi dan Primary Key
**Hasil pemeriksaan:**
- Mode edit dengan record ditemukan: Mengirimkan `aksi=update` dan hidden `id` sesuai primary key record
- Mode tambah: Mengirimkan `aksi=tambah`
- Mode edit dengan record tidak ditemukan: Tidak mengirimkan aksi update maupun primary key

**Catatan hasil pemeriksaan:**
Input tersembunyi diletakkan setelah elemen pembuka formulir. Nilai `id` diambil dari `$dataEdit["id"]` dan diamankan menggunakan `bersihkan()`.

**Status:** Selesai
**Catatan kendala:** Tidak ada.

## D.4 Pemisahan Tombol Formulir Tambah dan Edit
**Hasil pemeriksaan formulir tambah:**
- Tombol Kirim: Ditampilkan
- Tombol Batal: Ditampilkan

**Hasil pemeriksaan formulir edit:**
- Tombol Simpan Perubahan: Ditampilkan
- Tautan Batal: Ditampilkan
- Tujuan tautan Batal: Sesuai, menuju `index.php#contact`

**Hasil pemeriksaan record tidak ditemukan:**
- Tombol pengiriman formulir: Tidak ditampilkan

**Catatan hasil pengujian:**
Mode tambah menampilkan tombol Kirim dan Batal. Mode edit ID 7 menampilkan tombol Simpan Perubahan dan tautan Batal. Mode edit ID 999 tidak menampilkan tombol pengiriman formulir.

**Status:** Selesai
**Catatan kendala:** Tidak ada.