# Product Requirements Document (PRD)

**Nama Proyek:** Sistem Manajemen Katalog Jasa Digital
**Platform:** Web Application
**Tech Stack:** CodeIgniter 4 (CI4), Tailwind CSS, Vanilla JavaScript (Fetch)

## 1. Ringkasan Eksekutif (Executive Summary)

Proyek ini bertujuan untuk membangun sebuah sistem pengelola katalog layanan digital berbasis web yang beroperasi dalam satu halaman utama (*Single-Page Interface*). Aplikasi ini dirancang untuk mempercepat proses administrasi layanan (seperti *coding web/mobile app*, *UI/UX design*, hingga penjualan *template*) melalui fitur CRUD yang terintegrasi di satu tempat tanpa perlu berpindah-pindah halaman.

## 2. Tujuan (Objectives)

* Menyediakan antarmuka tunggal untuk mengelola seluruh data katalog jasa.
* Meminimalkan waktu yang dihabiskan untuk menambah, mengubah, atau menghapus status aktif/non-aktif layanan.
* Menyajikan *user interface* yang modern, responsif, dan rapi menggunakan Tailwind CSS.

## 3. Pengguna Sasaran (Target User)

* **Admin / Pemilik Bisnis:** Pengguna yang memiliki akses penuh untuk memperbarui daftar layanan, mengubah harga, dan mengatur ketersediaan layanan digital yang ditawarkan kepada klien.

## 4. Kebutuhan Fungsional (Functional Requirements)

Aplikasi akan berpusat pada **Satu Halaman Utama (Dashboard/Catalog Manager)** dengan fitur berikut:

* **Read (Tabel Data):**
  * Menampilkan daftar semua jasa digital.
  * Kolom yang ditampilkan: Nama Layanan, Kategori (mis. *Web Dev, Mobile App, UI/UX, Template*), Harga, Deskripsi Singkat, Status (Aktif/Tidak Aktif), dan Aksi.
  * Fitur *sorting* dan *searching* sederhana untuk mencari layanan dengan cepat.
* **Create (Form Tambah Data):**
  * Formulir input yang berada berdampingan atau di bagian atas tabel.
  * Input: `Nama Layanan`, `Kategori`, `Harga`, `Status` (Dropdown: Aktif/Non-aktif), dan `Deskripsi`.
  * Validasi input (wajib isi) di sisi *client* dan *server* (CI4 Validation).
* **Update (Edit Data & Status):**
  * Tombol "Edit" pada setiap baris tabel. Ketika diklik, data pada baris tersebut akan langsung mengisi Form yang ada di halaman yang sama.
  * Tombol *toggle* cepat atau *switch* untuk mengubah status layanan dari "Aktif" menjadi "Tidak Aktif" (atau sebaliknya) tanpa harus membuka form edit penuh.
* **Delete (Hapus Data):**
  * Tombol "Hapus" pada setiap baris dengan konfirmasi *pop-up* (misalnya menggunakan *SweetAlert* atau *native confirm browser*) agar data tidak terhapus secara tidak sengaja.

## 5. Kebutuhan Non-Fungsional (Non-Functional Requirements)

* **Performa:** Penggunaan AJAX (Fetch API atau jQuery) sangat disarankan untuk proses CRUD agar halaman tidak perlu melakukan *reload* (refresh) setiap kali admin menyimpan atau menghapus data.
* **UI/UX:** Menggunakan Tailwind CSS untuk tata letak yang responsif. Desain harus bersih dengan pembagian *layout* yang jelas antara area Form dan area Tabel.
* **Keamanan:** Implementasi perlindungan CSRF (Cross-Site Request Forgery) bawaan dari CI4 pada setiap *request* form dan AJAX.

## 6. Struktur Tata Letak Halaman (UI Layout)

Halaman utama dapat dibagi menjadi dua *section* utama (bisa diatur *grid* kiri-kanan untuk desktop, dan atas-bawah untuk *mobile*):

1. **Sisi Kiri / Atas (Area Form):** Berisi panel dengan *form fields* dan tombol "Simpan" / "Batal Edit". Panel ini bersifat dinamis (berfungsi sebagai *Form Tambah* secara *default*, dan berubah menjadi *Form Edit* ketika tombol edit pada tabel diklik).
2. **Sisi Kanan / Bawah (Area Data):** Menampilkan tabel yang berisi daftar layanan, dilengkapi dengan *badge* warna dari Tailwind (misal: Hijau untuk Aktif, Abu-abu untuk Non-aktif) dan tombol aksi.

## 7. Model Data (Struktur Database)

Tabel utama yang dibutuhkan (misalnya bernama `services`):

| Nama Kolom      | Tipe Data          | Keterangan                                 |
| :-------------- | :----------------- | :----------------------------------------- |
| `id`          | INT (Primary, A.I) | ID unik layanan                            |
| `name`        | VARCHAR(150)       | Nama layanan digital                       |
| `category`    | VARCHAR(100)       | Kategori layanan digital                   |
| `description` | TEXT               | Penjelasan layanan                         |
| `price`       | DECIMAL/INT        | Harga layanan                              |
| `is_active`   | BOOLEAN/TINYINT    | `1` untuk Aktif, `0` untuk Tidak Aktif |
| `created_at`  | DATETIME           | *Timestamp* CI4                          |
| `updated_at`  | DATETIME           | *Timestamp* CI4                          |
