# Laporan Audit Sistem Informasi Absensi Pegawai PPPK

**Tanggal Audit:** 1 Desember 2026  
**Dokumen Acuan:** [docs/laporan_magang_absensi_pppk.md](laporan_magang_absensi_pppk.md)  
**Basis Kode:** Laravel 12 (`c:/xampp/htdocs/SistemAbsensiP3K`)  
**Aturan Sumber Kebenaran:**
- **Dokumen sebagai target:** aktor, peran (`users.role`), matriks hak akses, dan alur pengajuan/verifikasi izin.
- **Kode sebagai kebenaran:** detail implementasi yang sudah ada (Haversine, penentuan status presensi, `audit_logs`, struktur migrasi aktual).

---

## 1. Matriks Keterlacakan SRS-001 s.d. SRS-011

| Kode | Kebutuhan Fungsional | Status | File Bukti (Path & Baris) | Catatan Audit |
| --- | --- | --- | --- | --- |
| **SRS-001** | Autentikasi Pengguna | **Partial** | `routes/auth.php` (L14–59)<br>`app/Http/Controllers/Auth/AuthenticatedSessionController.php` (L12–47)<br>`app/Http/Middleware/RoleMiddleware.php` (L16–27)<br>`bootstrap/app.php` (L16–18)<br>`resources/views/auth/login.blade.php` (L24–60)<br>`database/migrations/2026_11_25_000001_add_pimpinan_role_to_users_table.php` (L11–14) | Login/logout berfungsi, tetapi role baru mendukung `admin`, `pppk`, `pimpinan` (belum ada `kepala_bidang` & `kepala_dinas`). Rute publik `/register` juga masih terbuka di `routes/auth.php` (L15–18). |
| **SRS-002** | Dashboard | **Partial** | `routes/web.php` (L11–13)<br>`app/Http/Controllers/DashboardController.php` (L17–73)<br>`resources/views/dashboard.blade.php` (L17–337) | Dashboard `pppk` (pribadi) dan global (`admin`) tersedia. Belum ada cabang dashboard untuk `kepala_bidang` (lingkup unitnya). Role `pimpinan` masuk ke cabang `else` milik `admin` dan menampilkan tombol "Kelola Data PPPK" yang mengarah ke rute terlarang (`403`). |
| **SRS-003** | Kelola Data Pegawai & Unit Kerja | **Partial** | `routes/web.php` (L26–41)<br>`app/Http/Controllers/Admin/EmployeeController.php` (L16–250)<br>`app/Http/Controllers/Admin/UnitController.php` (L12–155)<br>`app/Models/Employee.php` (L7–46)<br>`app/Models/Unit.php` (L7–39)<br>`database/migrations/2026_09_15_032124_create_units_table.php` (L14–21)<br>`database/migrations/2026_09_15_032428_create_employees_table.php` (L14–33)<br>`database/migrations/2026_09_18_000001_add_is_dinas_lapangan_to_units_table.php` (L12–18) | CRUD Pegawai PPPK dan Unit Kerja (termasuk `is_dinas_lapangan`) sudah berjalan untuk `admin`. Namun kolom `units.kepala_user_id` serta form penetapan Kepala Bidang tiap unit belum ada. |
| **SRS-004** | Kelola Akun & Hak Akses | **Missing** | `app/Http/Controllers/Admin/EmployeeController.php` (L86–93, L171–183, L213–222)<br>`resources/views/admin/employees/create.blade.php` (L17–80)<br>`resources/views/admin/employees/edit.blade.php` (L17–80)<br>*(Route/controller khusus manajemen akun & role: tidak ditemukan di `routes/web.php`)* | Tidak ada modul terpisah untuk membuat/mengelola akun non-PPPK (`admin`, `kepala_bidang`, `kepala_dinas`) maupun mengubah `users.role`. `EmployeeController` meng-hardcode `'role' => 'pppk'` (L91) dan `toggleStatus` hanya mengubah `employees.status`. |
| **SRS-005** | Kelola Jam Kerja & Geofencing | **Implemented** | `routes/web.php` (L43–59)<br>`app/Http/Controllers/Admin/OfficeLocationController.php` (L12–184)<br>`app/Http/Controllers/Admin/WorkScheduleController.php` (L11–174)<br>`app/Models/OfficeLocation.php` (L7–33)<br>`app/Models/WorkSchedule.php` (L7–37)<br>`database/migrations/2026_09_15_032807_create_work_schedules_table.php` (L14–34)<br>`database/migrations/2026_09_15_070000_add_status_to_work_schedules_table.php` (L12–16)<br>`database/migrations/2026_09_15_032851_create_office_locations_table.php` (L14–34) | CRUD jadwal kerja (jam masuk/pulang, toleransi, hari aktif, status) dan lokasi kantor (lat/lng, radius_meter, status) berjalan penuh untuk `admin`. |
| **SRS-006** | Presensi Harian | **Implemented** | `routes/web.php` (L120–146)<br>`app/Http/Controllers/Employee/AttendanceController.php` (L22–553)<br>`resources/views/employee/attendance/index.blade.php` (L1–1155)<br>`app/Models/Attendance.php` (L7–60)<br>`app/Models/AttendanceLocation.php` (L7–31)<br>`app/Models/AuditLog.php` (L7–43)<br>`database/migrations/2026_09_15_032927_create_attendances_table.php` (L14–58)<br>`database/migrations/2026_09_15_041312_add_distance_to_attendances_table.php` (L12–18)<br>`database/migrations/2026_09_18_000002_add_unit_id_to_attendances_table.php` (L13–21) | Check-in, check-out, reset/absen ulang, pemilihan unit kerja, `is_dinas_lapangan` (sharelok GPS), Haversine server-side, selfie langsung dari kamera, penyimpanan ke `attendance_locations` dan `audit_logs` sudah lengkap. |
| **SRS-007** | Riwayat Presensi | **Implemented** | `routes/web.php` (L148–156)<br>`app/Http/Controllers/Employee/AttendanceHistoryController.php` (L17–138) | Filter bulan/tahun/status, kalender bulanan, dan detail (foto selfie + peta Leaflet) dengan proteksi kepemilikan data (`$attendance->employee_id !== $employee->id` → `403`). |
| **SRS-008** | Pengajuan Izin/Sakit/Cuti | **Implemented** | `routes/web.php` (L158–176)<br>`app/Http/Controllers/Employee/LeaveRequestController.php` (L16–104)<br>`resources/views/employee/leave-requests/create.blade.php` (L22–97)<br>`app/Models/LeaveRequest.php` (L7–39)<br>`database/migrations/2026_09_15_034306_create_leave_requests_table.php` (L14–49) | PPPK dapat mengajukan `izin`, `sakit`, `cuti`, dan `dinas` beserta unggah `dokumen` (PDF/JPG/PNG max 2MB), serta melihat status dan detail pengajuannya. |
| **SRS-009** | Verifikasi Pengajuan | **Divergent** | `routes/web.php` (L61–69, L108–116)<br>`app/Http/Controllers/Admin/LeaveRequestController.php` (L20–158)<br>`resources/views/admin/leave-requests/index.blade.php` (L1–120)<br>`resources/views/admin/leave-requests/show.blade.php` (L112–136) | Di kode, hanya `admin` yang melakukan `approve`/`reject` dan langsung mencatat ke `attendances`. Belum ada peran `kepala_bidang`, pembatasan per unit, maupun mekanisme dua tahap (`checked_by`/`checked_at` oleh Admin + `approved_by`/`approved_at` oleh Kepala Bidang). |
| **SRS-010** | Monitoring Presensi | **Partial** | `routes/web.php` (L73–91)<br>`app/Http/Controllers/Admin/AttendanceMonitoringController.php` (L18–112)<br>`app/Http/Controllers/Admin/GpsMonitoringController.php` (L18–95)<br>`app/Http/Controllers/Admin/RecapController.php` (L15–107)<br>`resources/views/admin/gps-monitoring/index.blade.php` (L1–100) | Monitoring tabel harian, detail selfie/koordinat, peta GPS Leaflet, dan rekap bulanan sudah tersedia untuk `admin` dan `pimpinan`. Peran `kepala_bidang` dengan pembatasan data per unitnya belum ada. |
| **SRS-011** | Laporan Presensi (PDF & Excel) | **Partial** | `routes/web.php` (L93–106)<br>`app/Http/Controllers/Admin/ReportController.php` (L17–189)<br>`resources/views/admin/reports/index.blade.php` (L29–100)<br>`resources/views/admin/reports/pdf.blade.php` (L1–100) | Filter bulan/tahun, unit, dan pegawai tersedia untuk `admin` dan `pimpinan`. Ekspor PDF memakai `barryvdh/laravel-dompdf`, sedangkan `exportExcel` menghasilkan file `.csv` (UTF-8 BOM), bukan `.xlsx`. Pembatasan unit untuk `kepala_bidang` belum ada. |

---

## 2. Audit Peran dan Otorisasi

### Perbandingan Peran Aktual vs Target
- **Peran di kode (`users.role`):** `ENUM('admin', 'pppk', 'pimpinan')` ([migrasi 2026_11_25_000001](file:///c:/xampp/htdocs/SistemAbsensiP3K/database/migrations/2026_11_25_000001_add_pimpinan_role_to_users_table.php#L13)).
- **Peran target di dokumen:** 4 peran yaitu `admin`, `pppk`, `kepala_bidang`, `kepala_dinas`.

### Middleware per Rute (`routes/web.php`)
- `auth`, `verified`: `/dashboard` (L11–13).
- `auth`: `/profile` (L15–19).
- `auth`, `role:admin,pimpinan` (`prefix('admin')`):
  - Sub-grup `role:admin` (L26–70): `admin.employees.*`, `admin.units.*`, `admin.office-locations.*`, `admin.work-schedules.*`, `admin.leave-requests.approve`, `admin.leave-requests.reject`.
  - Grup `role:admin,pimpinan` (L73–116): `admin.attendance-monitoring.index/show`, `admin.gps-monitoring.index`, `admin.recap.index`, `admin.reports.index/export-pdf/export-excel`, `admin.leave-requests.index/show`.
- `auth`, `role:pppk` (L120–178): `attendance.*`, `attendance.history.*`, `leave-requests.*`.

### Evaluasi Batasan Data & Read-Only
1. **Apakah data Kepala Bidang dibatasi per unit?**  
   **Belum.** Role `kepala_bidang` dan relasi `units.kepala_user_id` belum ada di kode, sehingga tidak ada filter query berbasis unit penanggung jawab pada `DashboardController`, `AttendanceMonitoringController`, `GpsMonitoringController`, `RecapController`, `ReportController`, maupun `Admin\LeaveRequestController`.
2. **Apakah Kepala Dinas (`pimpinan`) read-only?**  
   - **Pada rute & controller:** **Ya.** Seluruh rute mutasi (master data dan `approve`/`reject` izin) berada di dalam `Route::middleware('role:admin')` (`routes/web.php` L26–70), sedangkan `pimpinan` hanya dapat mengakses rute `GET` monitoring, rekap, laporan, dan daftar/detail izin (L73–116).
   - **Pada UI Dashboard:** **Belum konsisten.** Di `DashboardController.php` (L60–72) dan `resources/views/dashboard.blade.php` (L233–255), `pimpinan` masuk ke blok `else` milik Administrator sehingga masih melihat lencana "Administrator Utama" dan tombol "Kelola Data PPPK" (yang akan menghasilkan `403` jika diklik). Pada `layouts/sidebar.blade.php` (L173–250) dan `layouts/navigation.blade.php` (L61–74), menu `pimpinan` sudah dipisahkan dan hanya menampilkan menu monitoring/laporan.

---

## 3. Audit Skema Basis Data (Migrasi Aktual vs Tabel 4.3–4.11)

Total migrasi aktual di `database/migrations/` berjumlah **19 berkas** (termasuk `0001_01_01_000000`..`000002` bawaan Laravel serta `2026_11_25_000001_add_pimpinan_role_to_users_table.php`).

| Tabel (Dokumen) | Perbedaan Kolom / Tipe / FK / `onDelete` / Enum di Kode |
| --- | --- |
| `users` (Tabel 4.3) | - Dokumen: `role` VARCHAR(255) dengan nilai `'admin'`, `'pppk'`, `'kepala_bidang'`, `'kepala_dinas'`.<br>- Kode (`2026_09_15_035033` L15, `2026_11_25_000001` L13): `ENUM('admin', 'pppk', 'pimpinan') NOT NULL DEFAULT 'pppk'`. **Kurang:** `'kepala_bidang'`, `'kepala_dinas'`. **Berlebih:** `'pimpinan'`. |
| `employees` (Tabel 4.4) | - `unit_id`: kode memakai `cascadeOnDelete()` (`2026_09_15_032428` L21–23), dokumen menyebut `onDelete: restrict`.<br>- `jabatan`: kode `nullable()` (L28), dokumen tidak menandai NULL.<br>- **Berlebih di kode:** `nomor_pppk` VARCHAR NULL (L26), `foto` VARCHAR NULL (L29).<br>- **Kurang di kode:** `nomor_telepon` VARCHAR NULL, `alamat` TEXT NULL. |
| `units` (Tabel 4.5) | - **Berlebih di kode:** `alamat` TEXT NULL (`2026_09_15_032124` L18).<br>- **Kurang di kode:** `keterangan` TEXT NULL, `kepala_user_id` BIGINT UNSIGNED FK NULL ke `users.id` (`onDelete: set null`). |
| `office_locations` (Tabel 4.6) | - **Berlebih di kode:** `alamat` TEXT NOT NULL (`2026_09_15_032851` L22).<br>- **Berbeda presisi:** kode memakai `DECIMAL(10, 7)` untuk `latitude` & `longitude` (L24–25), dokumen `DECIMAL(10, 8)` & `DECIMAL(11, 8)`. |
| `work_schedules` (Tabel 4.7) | - Struktur kolom sesuai (`2026_09_15_032807` + `2026_09_15_070000`).<br>- **Perbedaan nilai default seeder:** `DatabaseSeeder.php` (L103–104) mengisi `07:30:00` s/d `16:00:00`, sedangkan dokumen menyebut `08:00:00` s/d `15:30:00`. |
| `attendances` (Tabel 4.8) | - Kode (`2026_09_15_032927` + `2026_09_15_041312` + `2026_09_18_000002`) menyimpan lengkap kolom masuk & pulang (`latitude_pulang`, `longitude_pulang`, `accuracy_pulang`, `distance_masuk`, `distance_pulang`), tipe koordinat `DECIMAL(10, 7)`, jarak/akurasi `DECIMAL(10, 2)`, serta `unique(['employee_id', 'tanggal'])` dan `unit_id` (`nullOnDelete`). Dokumen hanya meringkas sebagian nama kolom (`lon_masuk`, `dist_masuk`). |
| `attendance_locations` (Tabel 4.9) | - **Berbeda presisi:** kode memakai `DECIMAL(10, 7)` & `accuracy DECIMAL(10, 2)` (`2026_09_15_033054` L21–25), dokumen `DECIMAL(10,8)/(11,8)` & `DECIMAL(8,2)`. |
| `leave_requests` (Tabel 4.10) | - `jenis`: kode `ENUM('izin', 'sakit', 'cuti', 'dinas')` (`2026_09_15_034306` L21–26), dokumen hanya `'izin', 'sakit', 'cuti'`.<br>- Nama kolom lampiran: kode memakai `dokumen` (L33), dokumen menyebut `surat_pendukung`.<br>- `status`: kode `ENUM('menunggu', 'disetujui', 'ditolak') DEFAULT 'menunggu'` (L35–39), dokumen `'pending', 'approved', 'rejected'`.<br>- **Kurang di kode:** `checked_by`, `checked_at`, `rejection_reason`. |
| `audit_logs` (Tabel 4.11) | - **Berbeda nama & struktur kolom:** kode (`2026_09_15_071217` L14–23) memakai `action`, `model_type`, `model_id`, `details` (JSON). Dokumen menulis `event`, `auditable_type`, `auditable_id`, `old_values`, `new_values`. |

---

## 4. Audit Alur Pengajuan Izin / Sakit / Cuti

1. **Pengajuan oleh Pegawai PPPK:**  
   Dilakukan melalui `Employee\LeaveRequestController::store()` (`L45–85`). Pegawai memilih `jenis` (`izin`, `sakit`, `cuti`, atau `dinas`), mengisi `tanggal_mulai`, `tanggal_selesai`, `alasan`, dan opsional mengunggah `dokumen` (`pdf, jpg, jpeg, png`, maks 2MB ke `storage/app/public/leave-documents`). Record disimpan dengan `status = 'menunggu'`.
2. **Pihak yang dapat melihat / menyetujui / menolak:**  
   - `admin` dan `pimpinan` dapat melihat daftar dan detail (`routes/web.php` L108–116).
   - Hanya `admin` yang dapat memanggil `approve` dan `reject` (`routes/web.php` L61–69).
   - `kepala_bidang` belum ada, sehingga belum ada pemisahan peran antara persetujuan oleh Kepala Bidang (`approved_by`) dan pemeriksaan kelengkapan/pencatatan rekap oleh Admin (`checked_by`).
3. **Perubahan status & sinkronisasi ke rekap presensi:**  
   - Pada `Admin\LeaveRequestController::approve()` (L79–131): status `leave_requests` diubah menjadi `'disetujui'`, `approved_by` diisi `auth()->id()`, dan `approved_at` diisi `Carbon::now()`. Kemudian melalui `CarbonPeriod` (`tanggal_mulai` s/d `tanggal_selesai`), sistem langsung membuat atau memperbarui baris di tabel `attendances` dengan `status = $leaveRequest->jenis`.
   - Karena `RecapController` (L49–65) dan `ReportController` (L74–90) menghitung rekapitulasi dari tabel `attendances`, pengajuan yang disetujui **otomatis masuk ke rekap dan laporan presensi**.
   - Pada `reject()` (L136–158): status diubah menjadi `'ditolak'`, tanpa menyimpan alasan penolakan (`rejection_reason`).
   - Kedua aksi mencatat jejak ke `AuditLog` (`approve_leave` dan `reject_leave`).

---

## 5. Audit Fitur Sistem

- **Geofencing Haversine server-side:** Diimplementasikan di `Employee\AttendanceController::calculateDistance()` (L539–553) menggunakan radius bumi `6371000` meter, dipanggil saat `checkIn()` (L201) dan `checkOut()` (L388).
- **Selfie:** Diambil langsung dari kamera browser (`getUserMedia` → `<canvas>` → `Blob`) pada `resources/views/employee/attendance/index.blade.php` tanpa opsi unggah galeri, divalidasi `required|image|max:2048` di server, lalu disimpan ke `storage/app/public/selfies`.
- **Presensi dinas luar (`is_dinas_lapangan`):** Jika unit yang dipilih memiliki `is_dinas_lapangan = true`, validasi lokasi kantor dan batas radius dilewati (`AttendanceController.php` L191, L216–224), status otomatis `'dinas'` (Sharelok GPS), dan input opsional `lokasi_lapangan` disimpan ke `keterangan`. Catatan tambahan: jika pegawai memilih unit reguler namun check-in di luar `radius_meter`, kode juga otomatis menandai `status = 'dinas'` (L228–231).
- **Peta Leaflet:** Tersedia di halaman presensi pegawai (`employee/attendance/index.blade.php` L870–979), detail riwayat pegawai (`AttendanceHistoryController::show`), detail monitoring harian (`AttendanceMonitoringController::show`), dan peta sebaran GPS (`GpsMonitoringController::index` + `admin/gps-monitoring/index.blade.php`).
- **Laporan PDF & Excel:** `Admin\ReportController` menyediakan `exportPdf()` menggunakan `barryvdh/laravel-dompdf` (L127–137) dan `exportExcel()` (L139–189) yang sebenarnya mengekspor file **`.csv` (UTF-8 BOM)** melalui `StreamedResponse`, bukan file `.xlsx`.
- **`audit_logs`:** Mencatat `check_in`, `check_out`, `attendance_reset` (`AttendanceController.php` L292, L428, L488), `approve_leave`, dan `reject_leave` (`Admin\LeaveRequestController.php` L116, L145). Belum ditemukan halaman/controller antarmuka untuk membaca `audit_logs` dan belum mencatat perubahan master data/akun.
- **Kelola akun dan hak akses:** Belum tersedia modul manajemen akun/role tersendiri (hanya tergabung di CRUD pegawai PPPK).
- **Dashboard per peran:** Baru mendukung tampilan `pppk` dan global (`admin`), belum ada dashboard per unit untuk `kepala_bidang` serta tampilan khusus non-admin untuk `kepala_dinas`.

---

## 6. Audit Non-Fungsional (NFR-001 s.d. NFR-004)

| Kode | Aspek | Hasil Audit di Kode |
| --- | --- | --- |
| **NFR-001** | Performance | Migrasi `2026_09_22_000001_optimize_database_indexes_and_cleanup.php` menambahkan indeks pada `attendances(tanggal, status, unit_id)`, `leave_requests(status, tanggal_mulai, tanggal_selesai)`, dan `audit_logs(action, model_type, model_id, created_at)`. Perhitungan Haversine berjalan di memori PHP ($O(1)$). |
| **NFR-002** | Security | - **CSRF:** Form Blade memakai `@csrf`, dan permintaan AJAX `fetch()` pada `employee/attendance/index.blade.php` (L1052, L1114) mengirim header `X-CSRF-TOKEN` dari `<meta name="csrf-token">`.<br>- **Hash Password:** Memakai `Hash::make()` pada controller/seeder serta cast `'password' => 'hashed'` di `app/Models/User.php` (L47).<br>- **Middleware Role:** `RoleMiddleware` (`role:...`) terdaftar di `bootstrap/app.php` (L17).<br>- **Temuan:** Rute `/register` di `routes/auth.php` (L15–18) masih aktif untuk publik. |
| **NFR-003** | Reliability | Menggunakan validasi input server-side dan `DB::transaction()` pada operasi multi-tabel (`EmployeeController::store/update/destroy` dan `Admin\LeaveRequestController::approve`). |
| **NFR-004** | Usability (Responsif) | Menggunakan Tailwind CSS dengan breakpoint responsif (`sm:`, `md:`, `lg:`), drawer sidebar mobile pada `resources/views/layouts/app.blade.php`, serta penempatan panel kamera selfie dan tombol aksi di kolom pertama agar tampil di atas pada perangkat mobile (`resources/views/employee/attendance/index.blade.php` L194–370). |

---

## 7. Daftar Ketidakcocokan Dokumen vs Kode

### A. Perlu Ubah Kode (mengacu ke target dokumen)
1. **Peran pengguna (`users.role`):** Kode saat ini `admin`, `pppk`, `pimpinan`; target dokumen membutuhkan 4 peran: `admin`, `pppk`, `kepala_bidang`, `kepala_dinas`.
2. **Penetapan Kepala Bidang per unit:** Menambahkan kolom `units.kepala_user_id` (FK ke `users.id`, `nullOnDelete`) beserta relasi di `Unit` dan form pengaturannya di `UnitController`.
3. **Pembatasan data Kepala Bidang per unit:** `DashboardController`, `AttendanceMonitoringController`, `GpsMonitoringController`, `RecapController`, `ReportController`, dan `Admin\LeaveRequestController` belum membatasi query berdasarkan unit yang dikepalai `kepala_bidang`.
4. **Modul Kelola Akun & Hak Akses (SRS-004):** Belum ada controller, route, dan view khusus bagi `admin` untuk membuat/mengelola akun seluruh role (`admin`, `kepala_bidang`, `kepala_dinas`, `pppk`) serta menonaktifkan akun / mengubah role.
5. **Alur Verifikasi Pengajuan dua peran (SRS-009):** Menambahkan kolom `leave_requests.checked_by` dan `checked_at`, memisahkan wewenang `kepala_bidang` (menyetujui/menolak di unitnya → `approved_by`/`approved_at`) dan `admin` (memeriksa kelengkapan & mencatat ke `attendances` → `checked_by`/`checked_at`).
6. **Dashboard `kepala_dinas`:** Memisahkan tampilan `kepala_dinas` dari blok `admin` di `DashboardController` dan `dashboard.blade.php` agar tidak menampilkan tombol "Kelola Data PPPK" yang memicu `403`.

### B. Perlu Ubah Dokumen (mengikuti implementasi aktual kode)
1. **Tabel 4.4 (`employees`):** Kode memiliki kolom `nomor_pppk` dan `foto`, tidak memiliki `nomor_telepon` dan `alamat`, serta FK `unit_id` memakai `cascadeOnDelete` (bukan `restrict`).
2. **Tabel 4.5 (`units`) & 4.6 (`office_locations`):** Di kode, `units` memiliki kolom `alamat` (bukan `keterangan`), dan `office_locations` memiliki kolom `alamat` serta presisi koordinat `DECIMAL(10, 7)`.
3. **Tabel 4.7 (`work_schedules`) & aturan jam kerja:** `DatabaseSeeder.php` memakai `07:30:00`–`16:00:00` (dokumen menyebut `08:00:00`–`15:30:00`).
4. **Tabel 4.10 (`leave_requests`):** Kolom lampiran di kode bernama `dokumen` (bukan `surat_pendukung`), enum `jenis` mencakup `'dinas'`, enum `status` memakai Bahasa Indonesia (`'menunggu'`, `'disetujui'`, `'ditolak'`), dan belum ada kolom `rejection_reason`.
5. **Tabel 4.11 (`audit_logs`):** Nama kolom aktual di kode adalah `action`, `model_type`, `model_id`, `details` (bukan `event`, `auditable_type`, `auditable_id`, `old_values`, `new_values`).
6. **Ekspor Excel (SRS-011):** Implementasi aktual di `ReportController::exportExcel()` menghasilkan berkas `.csv` (UTF-8 BOM) yang dapat dibuka di Excel, bukan format biner `.xlsx`.
7. **Jumlah berkas migrasi (Bab 4.5.1):** Di kode saat ini sudah ada 19 berkas migrasi (dokumen masih menyebut 18 dan masih akan bertambah dengan migrasi baru di Tahap 2).

---

## 8. Daftar Pertanyaan Terbuka untuk Konfirmasi

1. **Urutan Verifikasi Pengajuan (SRS-009):**  
   Alur mana yang diinginkan pada Tahap 2?
   - **Opsi A:** `Pegawai PPPK` mengajukan → `Admin` memeriksa kelengkapan berkas (`checked_by`, `checked_at`) → `Kepala Bidang` menyetujui/menolak (`approved_by`, `approved_at`) → otomatis masuk rekap `attendances`.
   - **Opsi B:** `Pegawai PPPK` mengajukan → `Kepala Bidang` menyetujui/menolak unitnya (`approved_by`, `approved_at`) → `Admin` memeriksa & mencatat ke rekap `attendances` (`checked_by`, `checked_at`).
2. **Keterlibatan Kepala Dinas dalam Pengajuan:**  
   Apakah `kepala_dinas` dipastikan **100% read-only** (hanya memantau dashboard, presensi, peta GPS, rekap, dan laporan), atau ikut menyetujui jenis pengajuan tertentu (misalnya cuti)?
3. **Penamaan Nilai `users.role`:**  
   Apakah migrasi baru mengubah nilai enum `pimpinan` yang sudah ada di DB menjadi `kepala_dinas` serta menambahkan `kepala_bidang` (sehingga menjadi tepat 4 nilai: `admin`, `pppk`, `kepala_bidang`, `kepala_dinas`)?
4. **Rute Pendaftaran Publik (`/register`):**  
   Apakah rute `/register` di `routes/auth.php` perlu dinonaktifkan karena pembuatan akun dikelola oleh Administrator (SRS-004)?
5. **Kolom `rejection_reason` dan `nomor_telepon`/`alamat`:**  
   Apakah kolom `leave_requests.rejection_reason` perlu ditambahkan lewat migrasi baru agar Kepala Bidang/Admin bisa mengisi alasan penolakan, atau penolakan cukup tanpa alasan seperti kode saat ini? Begitu pula untuk `employees.nomor_telepon` & `alamat`.
6. **Format Ekspor Excel:**  
   Apakah format `.csv` (UTF-8 BOM) pada `ReportController::exportExcel()` sudah dianggap memadai, atau perlu diubah ke `.xlsx`?
