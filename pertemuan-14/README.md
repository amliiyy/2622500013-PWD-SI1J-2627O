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

## E.1 Pemeriksaan Metode Permintaan
- Berkas: `index.php`
- Pemeriksaan: `$_SERVER["REQUEST_METHOD"] === "POST"`
- Kondisi pemeriksaan: Tetap tersedia

**Hasil pemeriksaan aktual:**
Blok pemrosesan formulir tetap diawali pemeriksaan metode POST sebelum kode pengambilan dan pemrosesan data formulir. Tidak ada pemeriksaan metode POST baru yang ditambahkan.

**Status:** Selesai
**Catatan kendala:** Tidak ada.

## E.2 Pemeriksaan Aksi Formulir
- Berkas: `index.php`
- Variabel aksi: `$aksi`
- Nilai yang diizinkan: `tambah` dan `update`
- Pemeriksaan menggunakan: `in_array()`
- Penanganan aksi tidak valid: Session, redirect, dan `exit`.

**Hasil pemeriksaan aktual:**
Kode pemeriksaan aksi ditempatkan di dalam blok POST sebelum pengambilan data formulir. Nilai `$aksi` diambil dari hidden input `aksi_form`, yang bernilai `tambah` pada mode tambah dan `update` pada mode edit, sehingga sesuai dengan nilai yang diizinkan. Aksi di luar kedua nilai tersebut ditolak melalui session, redirect, dan `exit`.

**Status:** Selesai
**Catatan kendala:** Tidak ada.

## E.3 Validasi Primary Key
- Berkas: `index.php`
- Variabel masukan: `$idInput`
- Variabel hasil validasi: `$idUpdate`
- Sumber nilai: `$_POST["id"]`
- Fungsi validasi: `FILTER_VALIDATE_INT`
- Batas minimum: `1`
- Penanganan primary key tidak valid: Session, redirect, dan `exit`.

**Hasil pemeriksaan aktual:**

Kode validasi primary key berada setelah pemeriksaan aksi dan sebelum pemrosesan data formulir, dan hanya dijalankan untuk aksi `update`, bukan untuk aksi `tambah`. Nilai dari `$_POST["id"]` divalidasi sebagai integer dengan batas minimum 1, hasilnya disimpan di `$idUpdate` untuk pemeriksaan keberadaan record dan penyimpanan UPDATE. Primary key yang tidak valid ditangani melalui session, redirect, dan `exit`.

**Status:** Selesai

## E.4 Pemeriksaan Penanganan Permintaan Tidak Valid
**Hasil pemeriksaan kode:**

- Aksi formulir tidak valid: Ditangani
- Primary key tidak valid: Ditangani
- Pesan kesalahan disimpan melalui session: Ya
- Redirect dilakukan: Ya
- Pemrosesan dihentikan menggunakan `exit`: Ya
- Urutan pemeriksaan: Sesuai

**Catatan hasil pemeriksaan:**

Struktur awal blok POST tersusun berurutan: pemeriksaan metode POST, pengambilan dan pemeriksaan aksi formulir menggunakan `in_array()`, lalu validasi primary key khusus aksi `update`. Setiap kondisi tidak valid menyimpan pesan kesalahan melalui session, melakukan redirect, dan diikuti `exit` sehingga pemrosesan tidak berlanjut ke pengambilan data formulir.

**Status:** Selesai

**Catatan kendala:**

Tidak ada.

## F.1 Pengambilan Data Masukan Formulir
- Berkas: `index.php`
- Sumber data: `$_POST`
- Data teks: nama, email, semester, tanggal, jenis pesan, program studi, dan pesan.
- Data checkbox: `minat`
- Pemeriksaan tipe data: `is_string()` dan `is_array()`
- Pembatasan pilihan checkbox: `HTML` dan `CSS`
- Penghapusan pilihan ganda: `array_unique()`

**Hasil pemeriksaan aktual:**

Seluruh elemen formulir diambil melalui `$_POST`. Data teks diperiksa menggunakan `is_string()` dan dibersihkan dengan `trim()`, sedangkan data checkbox `minat` diperiksa sebagai larik menggunakan `is_array()`, dibatasi hanya pada nilai `HTML` dan `CSS`, dan pilihan gandanya dihilangkan menggunakan `array_unique()`. Pengambilan data ini dipakai bersama untuk aksi `tambah` maupun `update`.

**Status:** Selesai

**Catatan kendala:**

Tidak ada.

## F.2 Normalisasi Data Masukan
- Normalisasi teks: `trim()`
- Pembatasan checkbox: `in_array()` dengan nilai `HTML` dan `CSS`
- Penghapusan duplikasi: `array_unique()`
- Penyusunan ulang indeks: `array_values()`

**Hasil pemeriksaan aktual:**

Data teks dinormalisasi menggunakan `trim()` untuk menghilangkan spasi di awal dan akhir. Nilai checkbox `minat` dibatasi hanya pada `HTML` dan `CSS` menggunakan `in_array()`, duplikasinya dihilangkan dengan `array_unique()`, dan indeks lariknya disusun ulang menggunakan `array_values()` sebelum divalidasi dan disimpan.

**Status:** Selesai

**Catatan kendala:**

Tidak ada.

## F.3 Validasi Data Masukan
Validasi sisi peladen telah disesuaikan untuk memeriksa nama, email, semester, tanggal, jenis pesan, minat, program studi, dan pesan.

**Hasil pemeriksaan aktual:**

- Nama: Sesuai
- Email: Sesuai
- Semester: Sesuai
- Tanggal: Sesuai
- Jenis pesan: Sesuai
- Minat: Sesuai
- Program studi: Sesuai
- Pesan: Sesuai

**Status:** Selesai

**Catatan kendala:**

Tidak ada.

## F.4 Penyusunan Nilai Masukan
- Nama larik: `$oldInput`
- Jumlah elemen: 8
- Data yang disimpan: nama, email, semester, tanggal, jenis pesan, minat, program studi, dan pesan.

**Hasil pemeriksaan aktual:**

Larik `$oldInput` berisi delapan elemen sesuai jumlah elemen formulir, dengan nama kunci yang sama dengan nama elemen formulir. Nilai `minat` disimpan sebagai larik, sedangkan tujuh elemen lainnya disimpan sebagai teks, sehingga seluruh nilai masukan siap dipertahankan apabila terjadi kesalahan validasi.

**Status:** Selesai

**Catatan kendala:**

Tidak ada.
## F.5 Penanganan Kesalahan Validasi

- Pemeriksaan kesalahan: `count($errors) > 0`
- Session pesan kesalahan: `$_SESSION["form_errors"]`
- Session nilai masukan: `$_SESSION["old_input"]`
- Penghapusan pesan keberhasilan sebelumnya: `unset($_SESSION["status_validasi"])`
- Proses penyimpanan hanya dilanjutkan jika tidak terdapat kesalahan.

**Hasil pemeriksaan aktual:**
Apabila terdapat kesalahan validasi, pesan kesalahan disimpan ke `$_SESSION["form_errors"]` dan nilai masukan disimpan ke `$_SESSION["old_input"]`, sedangkan pesan keberhasilan sebelumnya dihapus. Proses penyimpanan, baik CREATE maupun UPDATE, hanya dilanjutkan apabila tidak terdapat kesalahan validasi.

**Status:** Selesai

**Catatan kendala:**
Tidak ada.

## G.1 Pemeriksaan Keberadaan Record

- Berkas: `index.php`
- Variabel kueri: `$sqlCek`
- Tabel: `tbl_kontak_2622500013`
- Kondisi pencarian: `WHERE id = ?`
- Variabel statement: `$stmtCek`
- Variabel hasil pemeriksaan: `$recordAda`
- Parameter: `$idUpdate`
- Tipe parameter: `i`

**Hasil pemeriksaan aktual:**
Sebelum UPDATE dijalankan, keberadaan record diperiksa menggunakan kueri SELECT dengan kondisi `WHERE id = ?`. Nilai `$idUpdate` diikat sebagai parameter bertipe integer (`i`), dan hasil pemeriksaannya disimpan pada `$recordAda`.

**Status:** Selesai

**Catatan kendala:**
Tidak ada.

## G.2 Penyusunan Kueri UPDATE

- Nama tabel: `tbl_kontak_2622500013`
- Variabel kueri: `$sqlUpdate`
- Jumlah atribut yang diperbarui: 8
- Kondisi record: `WHERE id = ?`
- Penggabungan pilihan minat: `implode(", ", $minatValid)`

**Hasil pemeriksaan aktual:**
Kueri UPDATE memperbarui delapan atribut data kontak pada tabel `tbl_kontak_2622500013` dengan kondisi `WHERE id = ?`, sehingga hanya record dengan primary key yang sesuai yang diubah. Pilihan checkbox minat digabungkan menjadi satu teks menggunakan `implode(", ", $minatValid)` sebelum disimpan.

**Status:** Selesai

**Catatan kendala:**
Tidak ada.

## G.3 Persiapan Kueri UPDATE

- Fungsi: `mysqli_prepare()`
- Koneksi: `$koneksi`
- Kueri: `$sqlUpdate`
- Variabel statement: `$stmtUpdate`

**Hasil pemeriksaan aktual:**
Kueri UPDATE disiapkan menggunakan `mysqli_prepare()` dengan koneksi `$koneksi` dan kueri `$sqlUpdate`. Hasil persiapannya disimpan pada `$stmtUpdate` untuk digunakan pada pengikatan parameter dan eksekusi.

**Status:** Selesai

## G.4 Pengikatan Parameter UPDATE

- Fungsi: `mysqli_stmt_bind_param()`
- Statement: `$stmtUpdate`
- String tipe: `ssisssssi`
- Jumlah parameter: 9
- Primary key: `$idUpdate`

**Hasil pemeriksaan aktual:**
Sembilan parameter diikat ke placeholder kueri UPDATE dengan string tipe `ssisssssi`, terdiri dari delapan nilai atribut dan satu primary key `$idUpdate` bertipe integer. Urutan variabel yang diikat sesuai dengan urutan placeholder pada `$sqlUpdate`.

**Status:** Selesai

## G.5 Eksekusi Kueri UPDATE

- Fungsi eksekusi: `mysqli_stmt_execute()`
- Statement: `$stmtUpdate`
- Pesan keberhasilan: `$_SESSION["status_validasi"]`
- Pesan kegagalan: `$_SESSION["form_errors"]`
- Pemertahanan nilai masukan: `$_SESSION["old_input"]`
- Penutupan statement: `mysqli_stmt_close()`

**Hasil pemeriksaan aktual:**
Kueri UPDATE dijalankan menggunakan `mysqli_stmt_execute()` setelah parameter diikat. Apabila berhasil, pesan keberhasilan disimpan pada `$_SESSION["status_validasi"]` serta pesan kesalahan dan nilai masukan sebelumnya dihapus. Apabila gagal, pesan kesalahan disimpan pada `$_SESSION["form_errors"]` dan nilai masukan dipertahankan melalui `$_SESSION["old_input"]`. Statement ditutup menggunakan `mysqli_stmt_close()`.

**Status:** Selesai

## G.6 Penanganan Hasil dan Kegagalan UPDATE

**Hasil pemeriksaan kode:**

- Record tidak ditemukan atau tidak dapat diperiksa: Ditangani
- Kueri UPDATE gagal disiapkan: Ditangani
- Eksekusi UPDATE gagal: Ditangani
- Eksekusi UPDATE berhasil: Ditangani
- Nilai masukan dipertahankan ketika gagal: Ya
- Statement ditutup: Ya
- Kode CREATE P13 tetap dipertahankan: Ya

**Catatan hasil pemeriksaan:**
Cabang UPDATE menangani record yang tidak ditemukan, kegagalan persiapan statement, kegagalan eksekusi, dan keberhasilan eksekusi. Pada setiap kegagalan, pesan kesalahan dan nilai masukan disimpan ke session. Kode CREATE dari P13 tetap dipertahankan pada cabang aksi tambah.

**Status:** Selesai

**Catatan kendala:**
Tidak ada.

## H.1 Memahami Pola PRG

- Metode pengiriman formulir: POST
- Metode setelah redirect: GET
- Fungsi redirect: `header()`
- Penghentian pemrosesan: `exit`
- Penyimpanan pesan sementara: Session

**Hasil pemeriksaan aktual:**
Formulir dikirim menggunakan metode POST, kemudian aplikasi melakukan redirect menggunakan `header()` yang diikuti `exit`, sehingga peramban memuat halaman kembali dengan metode GET. Pesan hasil pemrosesan disimpan sementara melalui session dan ditampilkan setelah redirect, sehingga pemuatan ulang halaman tidak mengirim ulang data formulir.

**Status:** Selesai

## H.2 Penentuan Tujuan Redirect

- Variabel pemeriksaan: `$updateGagal`
- Kondisi: Aksi `update` dan terdapat pesan kesalahan.
- Tujuan ketika UPDATE gagal: `index.php?id={id}#contact`
- Tujuan ketika UPDATE berhasil: `index.php#contact`
- Fungsi redirect: `header()`
- Penghentian pemrosesan: `exit`

**Hasil pemeriksaan aktual:**
Variabel `$updateGagal` bernilai benar apabila aksi formulir adalah `update` dan terdapat pesan kesalahan pada session. Apabila UPDATE gagal, peramban diarahkan ke `index.php?id={id}#contact` agar tetap berada pada konteks edit record yang sama. Apabila berhasil, peramban diarahkan ke `index.php#contact`. Redirect dilakukan menggunakan `header()` dan diikuti `exit`.

**Status:** Selesai

**Catatan kendala:**
Tidak ada.

## H.3 Pemertahanan Konteks Edit

**Hasil pemeriksaan kode:**

- Kondisi kegagalan UPDATE: Sesuai
- Primary key disertakan pada tujuan redirect ketika gagal: Ya
- Tujuan redirect ketika gagal: `index.php?id={id}#contact`
- Tujuan redirect ketika berhasil: `index.php#contact`

**Catatan hasil pemeriksaan:**
Kondisi `$updateGagal` mencakup seluruh kegagalan yang menyimpan pesan pada `$_SESSION["form_errors"]`, meliputi kegagalan validasi, record tidak ditemukan, kegagalan persiapan statement, dan kegagalan eksekusi UPDATE. Primary key `$idUpdate` disertakan pada tujuan redirect ketika gagal, sehingga pengguna kembali ke formulir edit record yang sama.

**Status:** Selesai

## H.4 Penampilan Flash Message

- Variabel pesan kesalahan: `$errors`
- Variabel pesan keberhasilan: `$statusValidasi`
- Tampilan pesan kesalahan: `form-feedback-error`
- Tampilan pesan keberhasilan: `form-feedback-success`
- Fungsi penanganan keluaran: `bersihkan()`

**Hasil pemeriksaan aktual:**

- Pesan kesalahan: Tersedia
- Pesan keberhasilan: Tersedia
- Posisi pesan: Sebelum formulir

**Status:** Selesai

## H.5 Pengelolaan Flash Message dan Session

**Hasil pemeriksaan aktual:**

- Pengambilan `form_errors`: Sesuai
- Pengambilan `status_validasi`: Sesuai
- Pengambilan `old_input`: Sesuai
- Pemeriksaan `hasOldInput`: Sesuai
- Pengambilan `blokir_form`: Sesuai
- Penghapusan session setelah diambil: Sesuai

**Status:** Selesai

**Catatan kendala:**
Tidak ada.

## I.1 Penyimpanan Nilai Masukan ke Session

**Hasil pemeriksaan kode:**

- Validasi gagal: Tersedia
- Record tidak ditemukan: Tersedia
- Kueri UPDATE gagal disiapkan: Tersedia
- Eksekusi UPDATE gagal: Tersedia

**Catatan hasil pemeriksaan:**
Variabel `$oldInput` disimpan ke `$_SESSION["old_input"]` pada seluruh kondisi kegagalan, yaitu kegagalan validasi, record tidak ditemukan, kegagalan persiapan kueri UPDATE, dan kegagalan eksekusi UPDATE, sehingga nilai masukan pengguna tidak hilang.

**Status pemeriksaan:** Sesuai

**Catatan kendala:**
Tidak ada.

## I.2 Pengambilan Nilai Masukan dari Session

**Hasil pemeriksaan kode:**

- Pengambilan `$oldInput`: Sesuai
- Deklarasi `$hasOldInput`: Sesuai
- Penghapusan `$_SESSION["old_input"]`: Sesuai
- Urutan penempatan kode: Sesuai

**Catatan hasil pemeriksaan:**
Nilai `$oldInput` diambil kembali dari session setelah redirect, keberadaannya diperiksa melalui `$hasOldInput`, dan `$_SESSION["old_input"]` dihapus setelah diambil. Ketiganya ditempatkan sebelum penentuan sumber nilai formulir.

**Status pemeriksaan:** Sesuai

**Catatan kendala:**
Tidak ada.

## I.3 Penentuan Sumber Nilai Formulir

**Hasil pemeriksaan kode:**

- `$nilaiForm` menggunakan `$dataEdit` ketika record ditemukan dan tidak terdapat old input: Sesuai
- `$nilaiForm` menggunakan `$oldInput` ketika old input tersedia: Sesuai
- `$minatForm` menggunakan sumber nilai yang sesuai: Sesuai

**Catatan hasil pemeriksaan:**
Sumber nilai formulir ditentukan berdasarkan `$hasOldInput`. Apabila record ditemukan dan tidak terdapat masukan sebelumnya, formulir menampilkan data dari basis data melalui `$dataEdit`. Apabila masukan sebelumnya tersedia, formulir menampilkan `$oldInput`, dan `$minatForm` mengikuti sumber nilai yang sama.

**Status pemeriksaan:** Sesuai

**Catatan kendala:**
Tidak ada.

## I.4 Pengujian Pemertahanan Nilai Formulir

**Data record yang diuji:**

- ID record: 7
- Nama: Amalia Halwa

**Hasil pengujian:**

| Elemen formulir | Hasil tampilan |
| --- | --- |
| Nama | Sesuai |
| Email | Sesuai |
| Semester | Sesuai |
| Tanggal | Sesuai |
| Radio jenis pesan | Sesuai |
| Checkbox minat | Sesuai |
| Select program studi | Sesuai |
| Pesan | Sesuai |

**Catatan hasil pengujian:**
Pengujian dilakukan dengan mengubah nama menjadi satu huruf sehingga validasi gagal. Setelah redirect, nama yang dikirim tetap ditampilkan kembali pada formulir edit beserta nilai elemen lainnya, dan formulir tetap berada pada mode edit record yang sama.

**Status pengujian:** Berhasil

**Catatan kendala:**
Tidak ada.

## I.5 Pengujian Primary Key dan Record Tidak Ditemukan

**Hasil pengujian primary key tidak valid:**

- ID yang diuji: [0]
- Pesan kesalahan: Ditampilkan
- Formulir: Diblokir

**Hasil pengujian record tidak ditemukan:**

- ID yang diuji: 999
- Pesan kesalahan: Ditampilkan
- Formulir edit: Tidak ditampilkan
- Tombol Simpan Perubahan: Tidak ditampilkan

**Catatan hasil pengujian:**
Primary key yang tidak valid menghasilkan pesan kesalahan dan formulir diblokir. ID positif yang tidak memiliki record menghasilkan pesan bahwa data tidak ditemukan, dan tombol Simpan Perubahan tidak tersedia sehingga UPDATE tidak dapat dikirimkan.

**Status pengujian:** Berhasil

**Catatan kendala:**
Tidak ada.

## J.1 Memastikan Pemisahan Aksi Formulir

**Hasil pemeriksaan formulir tambah:**

- Nilai `aksi`: tambah
- Primary key: Tidak dikirimkan

**Hasil pemeriksaan formulir edit:**

- Nilai `aksi`: update
- Primary key: 7

**Hasil pemeriksaan record tidak ditemukan:**

- Aksi UPDATE: Tidak dikirimkan
- Primary key UPDATE: Tidak dikirimkan

**Catatan hasil pemeriksaan:**
Formulir tambah mengirimkan nilai `aksi` sebesar `tambah` tanpa primary key, sedangkan formulir edit mengirimkan nilai `aksi` sebesar `update` beserta primary key record yang diedit. Apabila record tidak ditemukan, aksi UPDATE dan primary key tidak dikirimkan.

**Status:** Selesai

## J.2 Memastikan Formulir Edit Berdasarkan Record

**Hasil pemeriksaan record ditemukan:**

- Data awal formulir: Ditampilkan
- Tombol Simpan Perubahan: Ditampilkan
- Tautan Batal: Ditampilkan

**Hasil pemeriksaan record tidak ditemukan:**

- Pesan data tidak ditemukan: Ditampilkan
- Tombol pengiriman formulir: Tidak ditampilkan

**Hasil pemeriksaan mode tambah:**

- Tombol Kirim: Ditampilkan
- Tombol Batal: Ditampilkan

**Catatan hasil pengujian:**
Formulir edit hanya dapat mengirimkan UPDATE apabila record ditemukan, ditandai dengan tampilnya data awal, tombol Simpan Perubahan, dan tautan Batal. Apabila record tidak ditemukan, pesan ditampilkan dan tombol pengiriman tidak tersedia. Mode tambah tetap menampilkan tombol Kirim dan Batal.

**Status:** Selesai

## J.3 Menerapkan dan Menguji Kondisi Penampilan Formulir

- Kondisi penampilan: `if (!$blokirForm)`
- Pengujian kondisi normal: Formulir ditampilkan
- Pengujian sementara `$blokirForm = true`: Formulir disembunyikan
- Setelah perintah sementara dihapus: Formulir ditampilkan
- Perintah pengujian sementara: Sudah dihapus

**Catatan hasil pengujian:**
Penampilan formulir dibungkus kondisi `if (!$blokirForm)`. Pada kondisi normal formulir ditampilkan, ketika `$blokirForm` bernilai `true` formulir disembunyikan, dan setelah perintah pengujian sementara dihapus formulir kembali ditampilkan seperti semula.

**Status:** Selesai

## J.4 Memverifikasi Hasil UPDATE melalui READ

**Data record yang diuji:**

- ID record: 7
- Nama sebelum UPDATE: Amalia Halwa x
- Nama setelah UPDATE: Amalia Halwa

**Hasil pengujian:**

- Proses UPDATE: Berhasil
- Pesan keberhasilan: Ditampilkan
- Data terbaru pada READ: Ditampilkan
- Kesesuaian data hasil READ: Sesuai

**Catatan hasil pengujian:**
Record diubah melalui formulir edit dan dikirim menggunakan tombol Simpan Perubahan. Setelah redirect, pesan keberhasilan ditampilkan dan data terbaru pada daftar kontak (READ) sesuai dengan perubahan yang dikirimkan.

**Status:** Berhasil

**Catatan kendala:**
Tidak ada.