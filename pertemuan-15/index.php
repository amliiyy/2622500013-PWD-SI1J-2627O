<?php
session_start(); # P12
require_once("fungsi.php");
require_once("koneksi.php"); # P11

// P11
$sql = "SELECT * FROM tbl_kontak_2622500013";
$hasil = mysqli_query($koneksi, $sql);

if (!$hasil) {
  die("Kueri SELECT gagal dijalankan.");
}

$dataKontak = [];
while ($baris = mysqli_fetch_assoc($hasil)) {
  $dataKontak[] = $baris;
}

// P13: Menerima dan memvalidasi ID record melalui GET.
$pesanEdit = "";
$dataEdit = null;

if (isset($_GET["id"])) {
  $idInput = is_string($_GET["id"]) ? trim($_GET["id"]) : "";

  $idValid = filter_var(
    $idInput,
    FILTER_VALIDATE_INT,
    ["options" => ["min_range" => 1]]
  );

  if ($idValid === false) {
    $pesanEdit = "ID data tidak valid.";
  } else {
    // P13: Mengambil satu record berdasarkan ID.
    $sqlEdit = "SELECT * FROM tbl_kontak_2622500013 WHERE id = ?";
    $stmtEdit = mysqli_prepare($koneksi, $sqlEdit);

    if (!$stmtEdit) {
      $pesanEdit = "Kueri pengambilan data gagal disiapkan.";
    } else {
      mysqli_stmt_bind_param($stmtEdit, "i", $idValid);

      if (!mysqli_stmt_execute($stmtEdit)) {
        $pesanEdit = "Kueri pengambilan data gagal dijalankan.";
      } else {
        $hasilEdit = mysqli_stmt_get_result($stmtEdit);

        if ($hasilEdit === false) {
          $pesanEdit = "Hasil pengambilan data gagal dibaca.";
        } else {
          $dataEdit = mysqli_fetch_assoc($hasilEdit);

          if ($dataEdit === null) {
            $pesanEdit = "Data dengan ID tersebut tidak ditemukan.";
          } else {
            $pesanEdit = "Data berhasil ditemukan.";
          }

          mysqli_free_result($hasilEdit);
        }
      }

      mysqli_stmt_close($stmtEdit);
    }
  }
}
// P12: Mengambil dan memvalidasi data formulir.
$errors = [];
if ($_SERVER["REQUEST_METHOD"] === "POST") {

  $nama = is_string($_POST["nama"] ?? null) ? trim($_POST["nama"]) : "";
  $email = is_string($_POST["email"] ?? null) ? trim($_POST["email"]) : "";
  $semesterForm = is_string($_POST["semester"] ?? null) ? trim($_POST["semester"]) : "";
  $tanggal = is_string($_POST["tanggal"] ?? null) ? trim($_POST["tanggal"]) : "";
  $jenisPesan = is_string($_POST["jenis_pesan"] ?? null) ? trim($_POST["jenis_pesan"]) : "";
  $prodi = is_string($_POST["prodi"] ?? null) ? trim($_POST["prodi"]) : "";
  $pesan = is_string($_POST["pesan"] ?? null) ? trim($_POST["pesan"]) : "";

  $minatInput = $_POST["minat"] ?? [];
  $minatValid = [];
  if (is_array($minatInput)) {
    foreach ($minatInput as $pilihan) {
      if (is_string($pilihan) && in_array($pilihan, ["HTML", "CSS"], true)) {
        $minatValid[] = $pilihan;
      }
    }
  }

  
  $aksi = $_POST["aksi"] ?? "";
$idUpdate = filter_var($_POST["id"] ?? null, FILTER_VALIDATE_INT);

// P15: menambahkan aksi hapus
if (!in_array($aksi, ["tambah", "update", "hapus"], true)) {
  $errors[] = "Aksi formulir tidak valid.";
}
        // P15: Memvalidasi primary key sebelum proses DELETE.
        if ($aksi === "hapus") {
            $idInput = is_string($_POST["id"] ?? null) ? trim($_POST["id"]) : "";
            $idHapus = filter_var($idInput, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
            if ($idHapus === false) {
                $_SESSION["form_errors"] = ["ID data tidak valid. Penghapusan tidak dapat dilakukan."];
                unset($_SESSION["status_validasi"], $_SESSION["old_input"]);
            } else {
                $sqlDelete = "DELETE FROM tbl_kontak_2622500013 WHERE id = ?";
                $stmtDelete = mysqli_prepare($koneksi, $sqlDelete);
                if (!$stmtDelete) {
                    $_SESSION["form_errors"] = ["Kueri DELETE gagal disiapkan."];
                    unset($_SESSION["status_validasi"], $_SESSION["old_input"]);
                } else {
                    mysqli_stmt_bind_param($stmtDelete, "i", $idHapus);
                    if (mysqli_stmt_execute($stmtDelete)) {
                        if (mysqli_stmt_affected_rows($stmtDelete) === 1) {
                            $_SESSION["status_validasi"] = "Data berhasil dihapus.";
                            unset($_SESSION["form_errors"], $_SESSION["old_input"]);
                        } else {
                            $_SESSION["form_errors"] = ["Data tidak ditemukan atau tidak ada data yang dihapus."];
                            unset($_SESSION["status_validasi"], $_SESSION["old_input"]);
                        }
                    } else {
                        $_SESSION["form_errors"] = ["Penghapusan data gagal dijalankan."];
                        unset($_SESSION["status_validasi"], $_SESSION["old_input"]);
                    }
                    mysqli_stmt_close($stmtDelete);
                }            }
            header("Location: index.php#contact");
            exit;
        }

if ($aksi === "update" && ($idUpdate === false || $idUpdate < 1)) {
  $errors[] = "ID data yang akan diperbarui tidak valid.";
}
if (strlen($nama) < 3 || strlen($nama) > 50) {
    $errors[] = "Nama harus diisi 3 sampai 50 karakter.";
  }
  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Alamat email tidak valid.";
  }
  $semesterValid = filter_var($semesterForm, FILTER_VALIDATE_INT);
  if ($semesterValid === false || $semesterValid < 1 || $semesterValid > 14) {
    $errors[] = "Semester harus berupa angka 1 sampai 14.";
  }
  $tanggalValid = false;
  if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
    $bagianTanggal = explode("-", $tanggal);
    $tanggalValid = checkdate((int) $bagianTanggal[1], (int) $bagianTanggal[2], (int) $bagianTanggal[0]);
  }
  if (!$tanggalValid) {
    $errors[] = "Tanggal kunjungan tidak valid.";
  }
  if (!in_array($jenisPesan, ["pertanyaan", "saran"], true)) {
    $errors[] = "Jenis pesan tidak valid.";
  }
  if (count($minatValid) === 0) {
    $errors[] = "Pilih minimal satu topik yang diminati.";
  }
  if (!in_array($prodi, ["SI", "TI"], true)) {
    $errors[] = "Program studi tidak valid.";
  }
  if ($pesan === "" || strlen($pesan) > 300) {
    $errors[] = "Pesan harus diisi dan maksimal 300 karakter.";
  }

  $oldInput = [
    "nama" => $nama,
    "email" => $email,
    "semester" => $semesterForm,
    "tanggal" => $tanggal,
    "jenis_pesan" => $jenisPesan,
    "minat" => $minatValid,
    "prodi" => $prodi,
    "pesan" => $pesan
  ];

  if (count($errors) > 0) {
    $_SESSION["form_errors"] = $errors;
    $_SESSION["old_input"] = $oldInput;
    unset($_SESSION["status_validasi"]);
  } else {
   if ($aksi === "update") {
  $query = "UPDATE tbl_kontak_2622500013 SET
    nama = ?, email = ?, semester = ?, tanggal = ?,
    jenis_pesan = ?, minat = ?, prodi = ?, pesan = ?
    WHERE id = ?";
} else {
  $query = "INSERT INTO tbl_kontak_2622500013
    (nama, email, semester, tanggal, jenis_pesan, minat, prodi, pesan)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
}
$stmt = mysqli_prepare($koneksi, $query);
$recordAda = true;
if ($aksi === "update") {
    $sqlCek = "SELECT id FROM tbl_kontak_2622500013 WHERE id = ?";
    $stmtCek = mysqli_prepare($koneksi, $sqlCek);
    $recordAda = false;
    if ($stmtCek) {
        mysqli_stmt_bind_param($stmtCek, "i", $idUpdate);
        if (mysqli_stmt_execute($stmtCek)) {
            $hasilCek = mysqli_stmt_get_result($stmtCek);
            $recordAda = $hasilCek && mysqli_num_rows($hasilCek) === 1;
            if ($hasilCek) mysqli_free_result($hasilCek);
        }
        mysqli_stmt_close($stmtCek);
    }
}$minat = implode(", ", $minatValid);
$stmt = mysqli_prepare($koneksi, $query);
    if ($stmt) {
     if ($aksi === "update") {
  mysqli_stmt_bind_param(
    $stmt,
    "ssisssssi",
    $nama,
    $email,
    $semesterValid,
    $tanggal,
    $jenisPesan,
    $minat,
    $prodi,
    $pesan,
    $idUpdate
  );
} else {
  mysqli_stmt_bind_param(
    $stmt,
    "ssisssss",
    $nama,
    $email,
    $semesterValid,
    $tanggal,
    $jenisPesan,
    $minat,
    $prodi,
    $pesan
  );
}

      if ($recordAda && mysqli_stmt_execute($stmt)) { 
         $_SESSION["status_validasi"] = $aksi === "update" ? "Perubahan data berhasil disimpan." : "Data berhasil disimpan ke database.";
        unset($_SESSION["form_errors"]);
        unset($_SESSION["old_input"]);
        
      } else {
        $_SESSION["form_errors"] = [!$recordAda ? "Data yang akan diubah tidak ditemukan." : "Data gagal disimpan ke database. Silakan coba lagi."];
        $_SESSION["old_input"] = $oldInput;
        unset($_SESSION["status_validasi"]);
      }
      mysqli_stmt_close($stmt);
    } else {
      $_SESSION["form_errors"] = ["Data gagal disimpan ke database. Silakan coba lagi."];
      $_SESSION["old_input"] = $oldInput;
      unset($_SESSION["status_validasi"]);
    }
  }

  header("Location: index.php#contact");
  exit;
}

// P12: Mengambil pesan sementara dari session setelah redirect.
$errors = $_SESSION["form_errors"] ?? [];
$statusValidasi = $_SESSION["status_validasi"] ?? "";
$oldInput = $_SESSION["old_input"] ?? [];

unset($_SESSION["form_errors"]);
unset($_SESSION["status_validasi"]);
unset($_SESSION["old_input"]);

// P13: Menentukan mode formulir dan status record.
$modeEdit = isset($_GET["id"]);
$recordDitemukan = ($dataEdit !== null);

// Menentukan sumber nilai awal formulir.
$nilaiForm = $recordDitemukan ? $dataEdit : $oldInput;

// Mengubah data minat dari database menjadi larik.
$minatForm = $recordDitemukan
    ? array_map("trim", explode(",", $dataEdit["minat"]))
    : ($oldInput["minat"] ?? []);

// P6: PHP dasar dan pemrograman sisi peladen 
// Bagian 1: Variabel dan konstanta 
$nim = "2622500013"; 
$namaMahasiswa = "Amalia Halwa"; 
$programStudi = "SI"; 
$tahunAkademik = "2026/2027"; 
$semester = 2; 
$ipk = 3.75; 
$statusAktif = true; 
$catatanTambahan = null; 
define('NAMA_MATA_KULIAH', 'Pemrograman Web Dasar');
define('PROFIL_GITHUB', 'profil GitHub saya');
// Bagian 2: Operator 
$batasSemester = 8; 
$sisaSemester = $batasSemester - $semester; 
$semesterValid = $semester >= 1 && $semester <= $batasSemester; 
$statusSemester = ($semesterValid && $statusAktif) ? "Sesuai rentang" : "Perlu diperiksa";

// Bagian 3: Percabangan if-elseif-else 
if ($semester < 3) { 
  $keteranganSemester = "Semester awal"; 
} elseif ($semester <= 6) { 
  $keteranganSemester = "Semester menengah"; 
} else { 
  $keteranganSemester = "Semester akhir"; 
} $namaProdi = ($programStudi == "SI") ? "Sistem Informasi" : (($programStudi == "TI") ? "Teknik 
Informatika" : "Lainnya"); 

// Bagian 4: Percabangan switch-case-default 
switch ($programStudi) { 
  case "SI": 
  $fokusProgramStudi = "Sistem informasi dan proses bisnis"; 
    break; 
  case "TI": 
    $fokusProgramStudi = "Komputasi dan pengembangan perangkat lunak"; 
    break; 
  default: 
    $fokusProgramStudi = "Belum ditentukan"; 
} 
?> 
<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Mahasiswa</title>
    <link rel="stylesheet" href="style.css?v=3">
</head>

<body>
    <header>
        <div class="header-top">
            <h1>Profil Mahasiswa</h1>

            <button class="nav-toggle" id="navToggle" type="button" aria-label="Buka navigasi" aria-controls="navMenu"
                aria-expanded="false">
                &#9776;
            </button>
        </div>
        <nav>
            <ul id="navMenu">
                <li><a href="#home">Beranda</a></li>
                <li><a href="#about">Tentang</a></li>
                <li><a href="#contact">Kontak</a></li>
            </ul>
        </nav>

    </header>

    <main>
        <section id="home">
            <h2>Selamat Datang</h2>
            Halo, saya <strong><?php echo $namaMahasiswa; ?></strong>. Saya sedang mempelajari matakuliah 
            <strong><?php print NAMA_MATA_KULIAH; ?></strong> pada tahun akademik <?php echo $tahunAkademik; 
            ?>
            <img src="img/foto-profil.jpg" width="200" height="150" alt="Foto profil Amalia Halwa" />
        </section>

        <section id="about">
            <h2>Tentang Saya</h2>
            <ol>
                <li>Nama: <?php echo $namaMahasiswa; ?></li>
                <li>NIM: <?php echo $nim; ?></li>
                <li>Program Studi: <?php echo $namaProdi . " (" . $programStudi . ")"; ?></li>
                <li>Semester: <?php echo $semester . " (" . $keteranganSemester . ")"; ?></li>
                <li>IPK: <?php echo $ipk; ?></li>
                <li>Status Mahasiswa: <?php echo $statusAktif ? "Aktif" : "Tidak aktif"; ?></li>
                <li>Sisa Semester hingga Batas: <?php echo $sisaSemester; ?></li>
                <li>Pemeriksaan Rentang Semester: <?php echo $statusSemester; ?></li>
        </ol> 
            <article>
                <p>IPK: <?php echo number_format($ipk, 2, ',', '.'); ?></p>
                <h3>Profil Singkat</h3>
                <p>Fokus program studi: <?php echo $fokusProgramStudi; ?></p> 
                <p>Program Studi: <?php echo $namaProdi . " (" . $programStudi . ")"; ?></p> 
                <p>Status mahasiswa: <?php echo $statusAktif ? "Aktif" : "Tidak aktif"; ?></p> 
                <p>Sisa semester hingga batas: <?php echo $sisaSemester; ?></p>
                <p>Semester: <?php echo $semester . " (" . $keteranganSemester . ")"; ?></p> 
                <p>Pemeriksaan rentang semester: <?php echo $statusSemester; ?></p> 
                <p>Saya mahasiswa Program Studi Sistem Informasi.</p>
                <p>Catatan tambahan: <?php echo $catatanTambahan === null ? "Belum ada" : $catatanTambahan; 
                 ?>
                </p> 
                <h3>Target Belajar (Perulangan for)</h3>
                <ol>
                   <?php 
                   // Perulangan for tanpa array; materi larik dibahas pada P9. 
                    for ($i = 1; $i <= 5; $i++) { 
                        echo "<li>Target belajar ke-" . $i . ": "; 
                        switch ($i) { 
                          case 1: 
                            echo "Memahami sintaks dasar PHP."; 
                            break; 
                          case 2: 
                            echo "Menggunakan variabel dan konstanta."; 
                            break; 
                          case 3: 
                            echo "Menerapkan operator dan percabangan."; 
                            break; 
                          case 4: 
                            echo "Menggunakan perulangan for dan while."; 
                            break; 
                        default: 
                            echo "Belum dipetakan"; 
                            break; 
                        } 
                             echo "</li>"; 
                        } 
                         ?> 

                         <h3>Semester (Perulangan while):</h3> 
                        <ol> 
                          <?php 
                          $nomorSemester = 1; 
                          while ($nomorSemester <= 3) { 
                            echo "<li>Semester " . $nomorSemester . "</li>"; 
                            $nomorSemester++; // operator penugasan 
                        } 
                        ?> 
                </ol>
            </article>
        </section>

        <section id="contact">
            <h2>Kontak</h2>
              <?php if ($statusValidasi !== ""): ?>
        <p class="form-feedback form-feedback-success" role="status">
          <?= htmlspecialchars($statusValidasi, ENT_QUOTES, "UTF-8") ?>
        </p>
      <?php endif; ?>

      <?php if (count($errors) > 0): ?>
        <div class="form-feedback form-feedback-error" role="alert">
          <p>Periksa kembali isian berikut:</p>
          <ul>
            <?php foreach ($errors as $error): ?>
              <li><?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <form id="contactForm" class="js-contact-form <?= $modeEdit ? 'form-edit' : 'form-tambah' ?>"
  <?= !$modeEdit ? 'data-validation="contact"' : '' ?>
  action="index.php" method="post" novalidate>
  <?php if ($modeEdit && $recordDitemukan): ?>
    <input type="hidden" name="aksi" value="update" />
    <input type="hidden" name="id" value="<?= bersihkan($dataEdit["id"]); ?>" />
  <?php elseif (!$modeEdit): ?>
    <input type="hidden" name="aksi" value="tambah" />
  <?php endif; ?>
        <div>
          <label for="nama">Nama</label>
          <input type="text" id="nama" name="nama" maxlength="50"
            value="<?= htmlspecialchars($nilaiForm["nama"] ?? "", ENT_QUOTES, "UTF-8") ?>">
          <small class="error-message" id="namaError"></small>
        </div>

        <div>
          <label for="email">Email</label>
          <input type="email" id="email" name="email"
            value="<?= htmlspecialchars($nilaiForm["email"] ?? "", ENT_QUOTES, "UTF-8") ?>">
          <small class="error-message" id="emailError"></small>
        </div>

        <div>
          <label for="semester">Semester</label>
          <input type="number" id="semester" name="semester" min="1" max="14"
            value="<?= htmlspecialchars($nilaiForm["semester"] ?? "", ENT_QUOTES, "UTF-8") ?>">
          <small class="error-message" id="semesterError"></small>
        </div>

        <div>
          <label for="tanggal">Tanggal Kunjungan</label>
          <input type="date" id="tanggal" name="tanggal"
            value="<?= htmlspecialchars($nilaiForm["tanggal"] ?? "", ENT_QUOTES, "UTF-8") ?>">
          <small class="error-message" id="tanggalError"></small>
        </div>

        <fieldset>
          <legend>Jenis Pesan</legend>
          <label>
            <input type="radio" name="jenis_pesan" value="pertanyaan"
              <?= (($nilaiForm["jenis_pesan"] ?? "") === "pertanyaan") ? "checked" : "" ?>>
            Pertanyaan
          </label>
          <label>
            <input type="radio" name="jenis_pesan" value="saran"
              <?= (($nilaiForm["jenis_pesan"] ?? "") === "saran") ? "checked" : "" ?>>
            Saran
          </label>
          <small class="error-message" id="jenisPesanError"></small>
        </fieldset>

        <fieldset>
          <legend>Topik yang Diminati</legend>
          <label>
            <input type="checkbox" name="minat[]" value="HTML"
                          <?= in_array("HTML", $minatForm, true) ? "checked" : "" ?>>
            HTML
          </label>
          <label>
            <input type="checkbox" name="minat[]" value="CSS"
                         <?= in_array("CSS", $minatForm, true) ? "checked" : "" ?>>
            CSS
          </label>
          <small class="error-message" id="minatError"></small>
        </fieldset>

        <div>
          <label for="prodi">Program Studi</label>
          <select id="prodi" name="prodi">
            <option value="">-- Pilih Program Studi --</option>
            <option value="SI" <?= (($nilaiForm["prodi"] ?? "") === "SI") ? "selected" : "" ?>>Sistem Informasi</option>
            <option value="TI" <?= (($nilaiForm["prodi"] ?? "") === "TI") ? "selected" : "" ?>>Teknik Informatika</option>
          </select>
          <small class="error-message" id="prodiError"></small>
        </div>

        <div>
          <label for="pesan">Pesan</label>
          <textarea id="pesan" name="pesan" maxlength="300"><?= htmlspecialchars($nilaiForm["pesan"] ?? "", ENT_QUOTES, "UTF-8") ?></textarea>
          <small class="error-message" id="pesanError"></small>
        </div>

        <?php if ($modeEdit && $recordDitemukan): ?>
  <button type="submit">Simpan Perubahan</button>
  <a href="index.php#contact">Batal</a>
<?php elseif (!$modeEdit): ?>
  <button type="submit">Kirim</button>
  <button type="reset">Batal</button>
<?php endif; ?>
      </form>
            <?php if (isset($_GET["id"]) && $pesanEdit !== ""): ?>
        <p><?= bersihkan($pesanEdit); ?></p>
      <?php endif; ?>

      <h3>Data Kontak dari Basis Data</h3>
      <?php if (count($dataKontak) > 0): ?>
        <ul>
          <?php foreach ($dataKontak as $kontak): ?>
                          <!-- P13 -->
              <p><strong>ID:</strong> <?= bersihkan($kontak["id"] ?? ""); ?></p>
            <p>
              <a href="index.php?id=<?= bersihkan($kontak["id"] ?? ""); ?>#contact">Edit</a>
            </p>
            <form method="post" action="index.php#contact" class="form-delete">
<input type="hidden" name="id" value="<?= bersihkan($kontak["id"] ?? ""); ?>">
              <button type="submit" name="aksi" value="hapus" class="btn-delete" onclick="return confirm('Yakin ingin menghapus data ini?');">Delete</button>
            </form>            <li>
              <strong><?= htmlspecialchars($kontak["nama"] ?? "", ENT_QUOTES, "UTF-8") ?></strong>
              (<?= htmlspecialchars($kontak["email"] ?? "", ENT_QUOTES, "UTF-8") ?>) -
              Semester <?= htmlspecialchars($kontak["semester"] ?? "", ENT_QUOTES, "UTF-8") ?>,
              <?= htmlspecialchars($kontak["prodi"] ?? "", ENT_QUOTES, "UTF-8") ?>,
              <?= htmlspecialchars($kontak["jenis_pesan"] ?? "", ENT_QUOTES, "UTF-8") ?>,
              minat: <?= htmlspecialchars($kontak["minat"] ?? "", ENT_QUOTES, "UTF-8") ?>,
              tanggal: <?= htmlspecialchars($kontak["tanggal"] ?? "", ENT_QUOTES, "UTF-8") ?><br>
              <?= htmlspecialchars($kontak["pesan"] ?? "", ENT_QUOTES, "UTF-8") ?>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php else: ?>
        <p>Belum ada data kontak.</p>
      <?php endif; ?>

        </section>
    </main>
    <footer>
        <p>&copy; <?= date("Y") ?> <?php echo $namaMahasiswa; ?> [<?= $nim ?>]</p>
     </footer>
<script src="script.js"></script> 
</body>
</html>