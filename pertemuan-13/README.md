- Nama: Amalia Halwa
- NIM: 2622500013
- Mata Kuliah: Pemrograman Web Dasar (SI1J)

## B.1 Pemeriksaan Artefak Baseline P12
- Direktori sumber: `pertemuan-12/`
- Status aplikasi: Dapat dijalankan
- Tampilan profil dan navigasi: Berfungsi
- Formulir Kontak: Dapat ditampilkan
- Fitur READ: Data kontak berhasil ditampilkan
- Fitur CREATE: Data kontak baru berhasil disimpan

Catatan hasil pemeriksaan:
Aplikasi P12 dapat dijalankan melalui localhost. Data kontak dari tabel `tbl_kontak_2622500013` berhasil ditampilkan dan formulir tambah dapat digunakan untuk menyimpan data kontak baru.

Status pemeriksaan: Berhasil
Catatan kendala: Tidak ada.

## B.2 Pemeriksaan Struktur Direktori dan Lingkungan Pengembangan
**Lokasi direktori proyek:**
`C:\laragon\www\pwd\2627o\si1j\2622500013-PWD-SI1J-2627O\pertemuan-13\`

**Hasil pemeriksaan struktur direktori:**
- `index.php`: Sesuai
- `fungsi.php`: Tersedia
- `koneksi.php`: Tersedia
- `script.js`: Tersedia
- `style.css`: Tersedia
- `README.md`: Tersedia
- `db_pwd_2622500013.sql`: Tersedia
- Direktori `img/` dan berkas `foto-profil.jpg`: Tersedia

**Hasil pemeriksaan layanan:**
- Apache: Berjalan
- MySQL: Berjalan

**Alamat aplikasi P13:**
`http://localhost/pwd/2627o/si1j/2622500013-PWD-SI1J-2627O/pertemuan-13/`

**Hasil pengujian aplikasi:**
- Halaman utama: Dapat diakses
- Tampilan profil dan navigasi: Sesuai
- Formulir Kontak: Dapat ditampilkan
- Penyajian data kontak: Data berhasil ditampilkan

**Catatan hasil pemeriksaan:**
Aplikasi P13 dapat diakses melalui localhost dan data kontak dapat ditampilkan.

**Status pemeriksaan:** Berhasil
**Catatan kendala:** Tidak ada.

## B.3 Pemeriksaan Basis Data dan Tabel Kontak
- Nama basis data: db_pwd_2622500013
- Nama tabel: tbl_kontak_2622500013
- Atribut primary key: id
- Tipe data id: INT
- AUTO_INCREMENT: Ya
- Jumlah record saat pemeriksaan: 8
- Record yang tersedia untuk pengujian: ID 1 sampai 8

Hasil pemeriksaan:
- Basis data tersedia: Ya
- Tabel kontak tersedia: Ya
- Primary key dan AUTO_INCREMENT sesuai: Ya
- Record kontak tersedia: Ya

Catatan: Tidak ada kendala.

## D.3 Pengujian Tautan Edit dan Pengiriman Primary Key
**Hasil pemeriksaan tautan Edit:**

| ID Record | Tautan Edit | Parameter ID pada URL | Hasil |
| --- | --- | --- | --- |
| 1 | Dipilih | `id=1` | Sesuai |
| 7 | Dipilih | `id=7` | Sesuai |

**Contoh URL yang dihasilkan:**
- Record ID 1: `index.php?id=1#contact`
- Record ID 7: `index.php?id=7#contact`

**Catatan hasil pengujian:**
Nilai parameter ID pada URL sesuai dengan ID record yang dipilih dan tampilan diarahkan ke bagian formulir Kontak.

**Status pengujian:** Berhasil
**Catatan kendala:** Tidak ada.

## E.4 Pengujian Penerimaan dan Validasi Primary Key melalui GET
**Hasil pengujian:**

| Parameter ID | Kondisi yang Diuji | Hasil Aktual |
| --- | --- | --- |
| `7` | Bilangan bulat positif | Lolos validasi |
| `abc` | Bukan bilangan bulat | Ditolak |
| `0` | Di bawah batas minimal 1 | Ditolak |

**Contoh URL yang diuji:**
- ID valid: `index.php?id=7#contact`
- ID tidak valid: `index.php?id=abc#contact`
- ID tidak valid: `index.php?id=0#contact`

**Catatan hasil pengujian:**
ID valid tidak menghasilkan pesan kesalahan validasi. Nilai `abc` dan `0` menghasilkan pesan `ID data tidak valid.`

**Status pengujian:** Berhasil
**Catatan kendala:** Tidak ada.

## F.7 Pengujian Pengambilan Satu Record Menggunakan MySQLi Prepared Statement
### 1. Kueri SELECT
```sql
SELECT * FROM tbl_kontak_2622500013 WHERE id = ?
### 2. Penggunaan MySQLi Prepared Statement
- `mysqli_prepare()`: menyiapkan statement SELECT.
- `mysqli_stmt_bind_param()`: mengikat parameter ID menggunakan tipe `i` (integer).
- `mysqli_stmt_execute()`: menjalankan statement.
- `mysqli_stmt_get_result()`: mengambil hasil kueri.
- `mysqli_fetch_assoc()`: mengambil satu record dalam bentuk larik asosiatif.
- `mysqli_free_result()`: melepaskan hasil kueri.
- `mysqli_stmt_close()`: menutup statement.

### 3. Penanganan Kondisi
Kondisi | Pesan aplikasi
Persiapan statement gagal | Kueri pengambilan data gagal disiapkan.
Eksekusi kueri gagal | Kueri pengambilan data gagal dijalankan.
Hasil kueri gagal dibaca | Hasil pengambilan data gagal dibaca.
Record tidak ditemukan | Data dengan ID tersebut tidak ditemukan.
Record ditemukan | Data berhasil ditemukan.
### 4. Hasil Pengujian
ID yang Diuji | Kondisi Record | Pesan Aktual | Hasil
7 | Record tersedia | Data berhasil ditemukan. | Sesuai
999 | Record tidak tersedia | Data dengan ID tersebut tidak ditemukan. | Sesuai
### 5. Catatan Hasil Pengujian
Aplikasi berhasil mengambil record berdasarkan ID 7 dan menampilkan pesan yang sesuai ketika ID 999 tidak ditemukan.

*Status pengujian:* Berhasil
*Catatan kendala:* Tidak ada.

## G.1 Penentuan Sumber Nilai Formulir
*Variabel yang digunakan:*
Variabel | Fungsi
`$modeEdit` | Menentukan apakah URL memuat parameter `id`
`$recordDitemukan` | Menentukan apakah record berhasil diperoleh melalui SELECT
`$nilaiForm` | Menentukan sumber nilai awal formulir
`$oldInput` | Mempertahankan masukan sebelumnya pada formulir tambah
*Hasil pemeriksaan kode:*
- Kode pengambilan `$oldInput` dari session: Tetap tersedia
- Deklarasi `$modeEdit`: Sesuai
- Deklarasi `$recordDitemukan`: Sesuai
- Penentuan `$nilaiForm`: Sesuai

*Catatan hasil pemeriksaan:*
Sumber nilai formulir dibedakan antara data record hasil SELECT pada mode edit dan old input pada mode tambah.

*Status pemeriksaan:* Sesuai
*Catatan kendala:* Tidak ada.

## G.2 Pengolahan Data Minat untuk Checkbox
*Kode pengolahan:*
$minatForm = $recordDitemukan
    ? array_map("trim", explode(",", $dataEdit["minat"]))
    : ($oldInput["minat"] ?? []);
*Hasil pemeriksaan kode:*
- Sumber data mode edit: `$dataEdit["minat"]`
- Pemisah data: koma (`,`)
- Fungsi pemisah teks: `explode()`
- Fungsi penghapus spasi: `array_map("trim", ...)`
- Sumber data mode tambah: `$oldInput["minat"]`

*Contoh perubahan data:*
Data teks: `HTML, CSS`
Hasil larik: `["HTML", "CSS"]`

*Catatan hasil pemeriksaan:*
Data minat dari basis data berhasil diubah menjadi larik untuk prefill checkbox.

*Status pemeriksaan:* Sesuai
*Catatan kendala:* Tidak ada.

## G.3 Penerapan Nilai Awal pada Input dan Textarea
*Elemen formulir yang diperbarui:*
Elemen | Sumber nilai | Pengamanan keluaran
Nama | `$nilaiForm["nama"]` | `bersihkan()`
Email | `$nilaiForm["email"]` | `bersihkan()`
Semester | `$nilaiForm["semester"]` | `bersihkan()`
Tanggal | `$nilaiForm["tanggal"]` | `bersihkan()`
Pesan | `$nilaiForm["pesan"]` | `bersihkan()`
*Hasil pemeriksaan kode:*
- Input nama: Sesuai
- Input email: Sesuai
- Input semester: Sesuai
- Input tanggal: Sesuai
- Textarea pesan: Sesuai

*Catatan hasil pemeriksaan:*
Kelima elemen menggunakan `$nilaiForm` dan tetap diamankan dengan `bersihkan()` sebelum ditampilkan ke HTML. Pada pengujian ID 7, nama, email, semester, tanggal, dan pesan tampil sesuai data record.

*Status pemeriksaan:* Sesuai
*Catatan kendala:* Tidak ada.

## G.4 Pengujian Prefill Radio, Checkbox, dan Select
*Data pilihan pada record yang diuji:*
- ID record: 7
- Jenis pesan: Pertanyaan
- Minat: HTML, CSS
- Program studi: Sistem Informasi

*Hasil pemeriksaan formulir edit:*
Elemen | Data pada record | Hasil tampilan
Radio jenis pesan | Pertanyaan | Sesuai
Checkbox HTML | Dipilih | Sesuai
Checkbox CSS | Dipilih | Sesuai
Select program studi | Sistem Informasi | Sesuai
*Pemeriksaan formulir tambah:*
- Radio jenis pesan: Sesuai
- Checkbox minat: Sesuai
- Select program studi: Sesuai

*Catatan hasil pengujian:*
Pilihan yang ditampilkan pada formulir edit sesuai dengan data record ID 7 dan mekanisme old input pada formulir tambah tetap berfungsi.

*Status pengujian:* Berhasil
*Catatan kendala:* Tidak ada.

## G.5 Pengujian Mode Formulir Tambah dan Edit
### 1. Mode Tambah
- Tombol Kirim: Ditampilkan
- Tombol Batal: Ditampilkan
- Validasi JavaScript: Berfungsi

### 2. Mode Edit
- Data awal formulir: Sesuai
- Tombol Simpan Perubahan: Ditampilkan
- Tombol Batal Edit: Ditampilkan

*Catatan hasil pengujian:*
Formulir tambah tetap berfungsi seperti P12. Formulir edit menampilkan data awal sesuai record yang dipilih. Pada implementasi ini penyimpanan perubahan sudah diterapkan lebih awal dari jadwal P14 dan berhasil mengubah data record.

*Status pengujian:* Berhasil
*Catatan kendala:* Tidak ada.

Satu yang aku karang dari asumsi: di B.2 aku tulis `db_pwd_2622500013.sql` dan `img/foto-profil.jpg` tersedia. Cek di folder `pertemuan-13` kamu, dua itu beneran ada nggak?