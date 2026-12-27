const navToggle = document.getElementById("navToggle");
const navMenu = document.getElementById("navMenu");
navToggle.addEventListener("click", () => {
  const isOpen = navMenu.classList.toggle("nav-open");
  navToggle.setAttribute("aria-expanded", isOpen);
  if (isOpen) {
    navToggle.setAttribute("aria-label", "Tutup navigasi");
  } else {
    navToggle.setAttribute("aria-label", "Buka navigasi");
  }
});
// P12: Validasi formulir kontak di sisi klien.
const contactForm = document.querySelector('[data-validation="contact"]');

if (contactForm) {
  contactForm.addEventListener("submit", (event) => {
    let valid = true;

    const setError = (id, pesan) => {
      const elemen = document.getElementById(id);
      if (elemen) {
        elemen.textContent = pesan;
      }
      if (pesan !== "") {
        valid = false;
      }
    };

    const nama = document.getElementById("nama").value.trim();
    const email = document.getElementById("email").value.trim();
    const semester = document.getElementById("semester").value.trim();
    const tanggal = document.getElementById("tanggal").value.trim();
    const jenisPesan = contactForm.querySelector('input[name="jenis_pesan"]:checked');
    const minat = contactForm.querySelectorAll('input[name="minat[]"]:checked');
    const prodi = document.getElementById("prodi").value;
    const pesan = document.getElementById("pesan").value.trim();

    setError("namaError", (nama.length < 3 || nama.length > 50)
      ? "Nama harus diisi 3 sampai 50 karakter." : "");

    setError("emailError", /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)
      ? "" : "Alamat email tidak valid.");

    const semesterAngka = Number(semester);
    setError("semesterError",
      (semester === "" || !Number.isInteger(semesterAngka) || semesterAngka < 1 || semesterAngka > 14)
      ? "Semester harus berupa angka 1 sampai 14." : "");

    setError("tanggalError", tanggal === ""
      ? "Tanggal kunjungan harus diisi." : "");

    setError("jenisPesanError", jenisPesan
      ? "" : "Pilih jenis pesan.");

    setError("minatError", minat.length === 0
      ? "Pilih minimal satu topik yang diminati." : "");

    setError("prodiError", prodi === ""
      ? "Pilih program studi." : "");

    setError("pesanError", (pesan === "" || pesan.length > 300)
      ? "Pesan harus diisi dan maksimal 300 karakter." : "");

    // P12: Hanya cegah pengiriman jika tidak valid.
    // Jika valid, biarkan formulir terkirim ke PHP.
    if (!valid) {
      event.preventDefault();
    }
  });

  contactForm.addEventListener("input", (event) => {
    const errorId = event.target.id + "Error";
    const elemen = document.getElementById(errorId);
    if (elemen) {
      elemen.textContent = "";
    }
  });
}