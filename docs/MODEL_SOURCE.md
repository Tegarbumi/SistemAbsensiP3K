# Sumber Pemodelan Sistem (`MODEL_SOURCE`)

Dokumen ini disusun secara *read-only* dari kondisi aktual kode program pada `c:/xampp/htdocs/SistemAbsensiP3K` sebagai dasar pembuatan State Machine, Robustness Diagram, Class Diagram, dan ERD.

---

## 1. State Machine Pengajuan Izin / Sakit / Cuti

### Daftar Status
- Enum kolom `leave_requests.status` pada `database/migrations/2026_09_15_034306_create_leave_requests_table.php` (L35–39):
  - `'menunggu'` (status awal / default)
  - `'disetujui'`
  - `'ditolak'`

### Transisi Status, Aktor, Syarat, dan Efek
| Transisi | Aktor (`role`) | Route & Controller@Method | Syarat & Efek di Kode |
| --- | --- | --- | --- |
| `(baru) -> menunggu` | `pppk` | `POST /pengajuan-izin` (`routes/web.php` L140, L188–191) → `Employee\LeaveRequestController@store` (L45–85) | Syarat: `$request->user()->employee` ada (L48–50); validasi `jenis` (`izin,sakit,cuti,dinas`), `tanggal_mulai`, `tanggal_selesai >= tanggal_mulai`, `alasan`, `dokumen` opsional (`pdf,jpg,jpeg,png`, maks 2MB) (L52–58). Efek: simpan record dengan `status = 'menunggu'` (L80). |
| `menunggu -> disetujui` | `kepala_bidang` | `PATCH /admin/pengajuan-izin/{leaveRequest}/approve` (`routes/web.php` L77–81) → `Admin\LeaveRequestController@approve` (L96–126) | Syarat: `$leaveRequest->employee?->unit_id` harus termasuk dalam `$user->managedUnitIds()` (L101–103), jika tidak → `abort(403)`. Efek: `status = 'disetujui'`, `approved_by = $user->id`, `approved_at = now()`, `rejection_reason = null` (L105–110), serta `AuditLog::record('approve_leave')` (L112–122). |
| `menunggu -> ditolak` | `kepala_bidang` | `PATCH /admin/pengajuan-izin/{leaveRequest}/reject` (`routes/web.php` L77, L83–86) → `Admin\LeaveRequestController@reject` (L131–165) | Syarat: `$leaveRequest->employee?->unit_id` harus termasuk dalam `$user->managedUnitIds()` (L136–138); `rejection_reason` opsional (`nullable\|string\|max:500`) (L140–142). Efek: `status = 'ditolak'`, `approved_by = $user->id`, `approved_at = now()`, `rejection_reason` tersimpan (L144–149), serta `AuditLog::record('reject_leave')` (L151–161). |
| *(Pemeriksaan & Catat Rekap)* | `admin` | `PATCH /admin/pengajuan-izin/{leaveRequest}/check` (`routes/web.php` L26, L70–73) → `Admin\LeaveRequestController@check` (L170–224) | Efek: mengisi `checked_by = $user->id`, `checked_at = now()` (L175–178). Jika `$leaveRequest->status === 'disetujui'` (L180), membuat/memperbarui baris `attendances` untuk setiap tanggal pada `CarbonPeriod($tanggal_mulai, $tanggal_selesai)` dengan `status = $leaveRequest->jenis` (L181–205). Mencatat `AuditLog` (`check_and_sync_leave` atau `check_leave`) (L207–216). |

### Apakah Urutan (Kepala Bidang vs Admin) Dipaksa oleh Kode?
- **Tidak dipaksa di level controller/database:**
  - `Admin\LeaveRequestController@approve` (L96–126) **tidak** memeriksa apakah `checked_at` sudah terisi sebelum `kepala_bidang` menyetujui.
  - `Admin\LeaveRequestController@check` (L170–224) dapat dijalankan saat `status === 'menunggu'` (hanya mengisi `checked_by` dan `checked_at`) maupun saat `status === 'disetujui'` (mengisi `checked_by`/`checked_at` sekaligus menyinkronkan ke tabel `attendances`).
  - Pada view `resources/views/admin/leave-requests/show.blade.php`: tombol `Setujui`/`Tolak` milik `kepala_bidang` muncul saat `status === 'menunggu'` (L128), sedangkan tombol pemeriksaan milik `admin` muncul selama `status !== 'ditolak'` (L152).

---

## 2. Pemetaan Robustness per SRS-001 s.d. SRS-011

| SRS | Rute (`routes/web.php` / `auth.php`) | Control (`Controller@method`) | Boundary (`resources/views/...`) | Entity (Model) |
| --- | --- | --- | --- | --- |
| **SRS-001** | `login`, `logout`, `register`, `password.*`, `verification.*` (`routes/auth.php` L14–59) | `Auth\AuthenticatedSessionController@create/store/destroy` (`LoginRequest@authenticate`), `Auth\RegisteredUserController`, `Auth\PasswordController` | `auth.login`, `auth.register`, `auth.forgot-password`, `auth.reset-password` | `User`, `Employee` |
| **SRS-002** | `dashboard` (`routes/web.php` L11–13) | `DashboardController@index` | `dashboard` | `Attendance`, `Employee`, `Unit`, `LeaveRequest`, `User` |
| **SRS-003** | `admin.employees.*`, `admin.employees.toggle-status` (L36–42); `admin.units.*`, `admin.units.toggle-status` (L44–50) | `Admin\EmployeeController@index/create/store/show/edit/update/toggleStatus/destroy`; `Admin\UnitController@index/create/store/edit/update/toggleStatus/destroy` | `admin.employees.{index,create,show,edit}`; `admin.units.{index,create,edit}` | `Employee`, `User`, `Unit` |
| **SRS-004** | `admin.users.*`, `admin.users.toggle-status` (L27–34) | `Admin\UserController@index/create/store/edit/update/toggleStatus/destroy` | `admin.users.{index,create,edit}` | `User`, `AuditLog` |
| **SRS-005** | `admin.office-locations.*`, `toggle-status` (L52–59); `admin.work-schedules.*`, `toggle-status` (L61–68) | `Admin\OfficeLocationController@index/create/store/edit/update/toggleStatus/destroy`; `Admin\WorkScheduleController@index/create/store/edit/update/toggleStatus/destroy` | `admin.office-locations.{index,create,edit}`; `admin.work-schedules.{index,create,edit}` | `OfficeLocation`, `WorkSchedule`, `Unit` |
| **SRS-006** | `attendance.index/status/checkin/checkout/reset` (L143–166) | `Employee\AttendanceController@index/status/checkIn/checkOut/resetAttendance` | `employee.attendance.index` *(endpoint AJAX mengembalikan JSON)* | `Attendance`, `AttendanceLocation`, `OfficeLocation`, `Unit`, `WorkSchedule`, `AuditLog` |
| **SRS-007** | `attendance.history.index/show` (L168–176) | `Employee\AttendanceHistoryController@index/show` | `employee.history.{index,show}` | `Attendance`, `OfficeLocation` |
| **SRS-008** | `leave-requests.index/create/store/show` (L178–196) | `Employee\LeaveRequestController@index/create/store/show` | `employee.leave-requests.{index,create,show}` | `LeaveRequest` |
| **SRS-009** | `admin.leave-requests.index/show/check/approve/reject` (L70–100) | `Admin\LeaveRequestController@index/show/check/approve/reject` | `admin.leave-requests.{index,show}` | `LeaveRequest`, `Attendance`, `AuditLog` |
| **SRS-010** | `admin.attendance-monitoring.index/show` (L103–111); `admin.gps-monitoring.index` (L113–116); `admin.recap.index` (L118–121) | `Admin\AttendanceMonitoringController@index/show`; `Admin\GpsMonitoringController@index`; `Admin\RecapController@index` | `admin.attendance-monitoring.{index,show}`; `admin.gps-monitoring.index`; `admin.recap.index` | `Attendance`, `OfficeLocation`, `Unit`, `Employee` |
| **SRS-011** | `admin.reports.index/export-pdf/export-excel` (L123–136) | `Admin\ReportController@index/exportPdf/exportExcel` | `admin.reports.{index,pdf}` *(ekspor Excel berupa stream CSV)* | `Employee`, `Unit`, `Attendance`, `User` |

---

## 3. Detail Model Eloquent (Atribut dari Migrasi, Relasi, dan Method Penting)

### 1. `User` (`app/Models/User.php`)
- **Atribut (migrasi `0001_01_01_000000`, `2026_09_15_035033`, `2026_11_25_000001`, `2026_12_01_000001`, `2026_12_01_000004`, `2026_12_01_000005`):**
  - `id` (`bigint unsigned PK`), `name` (`varchar(255)`), `nip` (`varchar(50) nullable`), `email` (`varchar(255) unique`), `email_verified_at` (`timestamp nullable`), `password` (`varchar(255)`), `role` (`enum('admin','pppk','kepala_bidang','kepala_dinas') default 'pppk'`), `is_active` (`boolean default true`), `remember_token` (`varchar(100) nullable`), `created_at/updated_at` (`timestamp nullable`).
- **Relasi:** `employee()` (`hasOne` `Employee`), `headedUnits()` (`hasMany` `Unit`, FK `kepala_user_id`).
- **Method penting:** `managedUnitIds(): array` (daftar ID unit yang dikepalai), `roleLabel(): string` (label peran bahasa Indonesia).

### 2. `Employee` (`app/Models/Employee.php`)
- **Atribut (migrasi `2026_09_15_032428`):**
  - `id` (`bigint unsigned PK`), `user_id` (`bigint unsigned FK -> users.id`, `cascadeOnDelete`), `unit_id` (`bigint unsigned FK -> units.id`, `cascadeOnDelete`), `nip` (`varchar(255) unique`), `nomor_pppk` (`varchar(255) nullable`), `nama` (`varchar(255)`), `jabatan` (`varchar(255) nullable`), `foto` (`varchar(255) nullable`), `status` (`boolean default true`), `created_at/updated_at` (`timestamp nullable`).
- **Relasi:** `user()` (`belongsTo` `User`), `unit()` (`belongsTo` `Unit`), `attendances()` (`hasMany` `Attendance`), `leaveRequests()` (`hasMany` `LeaveRequest`).
- **Method penting:** *tidak ditemukan* method bisnis khusus di luar relasi dan `casts()`.

### 3. `Unit` (`app/Models/Unit.php`)
- **Atribut (migrasi `2026_09_15_032124`, `2026_09_18_000001`, `2026_12_01_000002`):**
  - `id` (`bigint unsigned PK`), `kode` (`varchar(255) unique`), `nama` (`varchar(255)`), `alamat` (`text nullable`), `kepala_user_id` (`bigint unsigned FK nullable -> users.id`, `nullOnDelete`), `status` (`boolean default true`), `is_dinas_lapangan` (`boolean default false`), `created_at/updated_at` (`timestamp nullable`).
- **Relasi:** `employees()` (`hasMany` `Employee`), `officeLocations()` (`hasMany` `OfficeLocation`), `attendances()` (`hasMany` `Attendance`), `kepala()` (`belongsTo` `User`, FK `kepala_user_id`).
- **Method penting:** *tidak ditemukan* method bisnis khusus di luar relasi dan `casts()`.

### 4. `OfficeLocation` (`app/Models/OfficeLocation.php`)
- **Atribut (migrasi `2026_09_15_032851`):**
  - `id` (`bigint unsigned PK`), `unit_id` (`bigint unsigned FK -> units.id`, `cascadeOnDelete`), `nama` (`varchar(255)`), `alamat` (`text`), `latitude` (`decimal(10,7)`), `longitude` (`decimal(10,7)`), `radius_meter` (`integer default 100`), `status` (`boolean default true`), `created_at/updated_at` (`timestamp nullable`).
- **Relasi:** `unit()` (`belongsTo` `Unit`).
- **Method penting:** *tidak ditemukan* method bisnis khusus di luar relasi dan `casts()`.

### 5. `WorkSchedule` (`app/Models/WorkSchedule.php`)
- **Atribut (migrasi `2026_09_15_032807`, `2026_09_15_070000`):**
  - `id` (`bigint unsigned PK`), `nama` (`varchar(255)`), `jam_masuk` (`time`), `jam_pulang` (`time`), `toleransi_terlambat` (`integer default 15`), `senin`..`jumat` (`boolean default true`), `sabtu`..`minggu` (`boolean default false`), `status` (`boolean default true`), `created_at/updated_at` (`timestamp nullable`).
- **Relasi & Method penting:** *tidak ditemukan* relasi maupun method bisnis khusus di luar `casts()`.

### 6. `Attendance` (`app/Models/Attendance.php`)
- **Atribut (migrasi `2026_09_15_032927`, `2026_09_15_041312`, `2026_09_18_000002`):**
  - `id` (`bigint unsigned PK`), `employee_id` (`bigint unsigned FK -> employees.id`, `cascadeOnDelete`), `unit_id` (`bigint unsigned FK nullable -> units.id`, `nullOnDelete`), `tanggal` (`date`, unique bersama `employee_id`), `jam_masuk`/`jam_pulang` (`time nullable`), `latitude_masuk`/`longitude_masuk`/`latitude_pulang`/`longitude_pulang` (`decimal(10,7) nullable`), `accuracy_masuk`/`distance_masuk`/`accuracy_pulang`/`distance_pulang` (`decimal(10,2) nullable`), `selfie_masuk`/`selfie_pulang` (`varchar(255) nullable`), `status` (`enum('hadir','terlambat','izin','sakit','dinas','cuti','alpha') default 'hadir'`), `keterangan` (`text nullable`), `ip_address` (`varchar(255) nullable`), `user_agent` (`text nullable`), `created_at/updated_at` (`timestamp nullable`).
- **Relasi:** `employee()` (`belongsTo` `Employee`), `unit()` (`belongsTo` `Unit`), `locations()` (`hasMany` `AttendanceLocation`).
- **Method penting (pada controller terkait):** `Employee\AttendanceController::calculateDistance(float $lat1, float $lon1, float $lat2, float $lon2): float` (`app/Http/Controllers/Employee/AttendanceController.php` L539–553) untuk rumus Haversine (`$earthRadius = 6371000` m).

### 7. `AttendanceLocation` (`app/Models/AttendanceLocation.php`)
- **Atribut (migrasi `2026_09_15_033054`):**
  - `id` (`bigint unsigned PK`), `attendance_id` (`bigint unsigned FK -> attendances.id`, `cascadeOnDelete`), `latitude` (`decimal(10,7)`), `longitude` (`decimal(10,7)`), `accuracy` (`decimal(10,2) nullable`), `recorded_at` (`timestamp`), `created_at/updated_at` (`timestamp nullable`).
- **Relasi:** `attendance()` (`belongsTo` `Attendance`).

### 8. `LeaveRequest` (`app/Models/LeaveRequest.php`)
- **Atribut (migrasi `2026_09_15_034306`, `2026_12_01_000003`):**
  - `id` (`bigint unsigned PK`), `employee_id` (`bigint unsigned FK -> employees.id`, `cascadeOnDelete`), `jenis` (`enum('izin','sakit','cuti','dinas')`), `tanggal_mulai`/`tanggal_selesai` (`date`), `alasan` (`text`), `dokumen` (`varchar(255) nullable`), `status` (`enum('menunggu','disetujui','ditolak') default 'menunggu'`), `approved_by` (`bigint unsigned FK nullable -> users.id`, `nullOnDelete`), `approved_at` (`timestamp nullable`), `checked_by` (`bigint unsigned FK nullable -> users.id`, `nullOnDelete`), `checked_at` (`timestamp nullable`), `rejection_reason` (`text nullable`), `created_at/updated_at` (`timestamp nullable`).
- **Relasi:** `employee()` (`belongsTo` `Employee`), `approver()` (`belongsTo` `User`, FK `approved_by`), `checker()` (`belongsTo` `User`, FK `checked_by`).

### 9. `AuditLog` (`app/Models/AuditLog.php`)
- **Atribut (migrasi `2026_09_15_071217`):**
  - `id` (`bigint unsigned PK`), `user_id` (`bigint unsigned FK nullable -> users.id`, `nullOnDelete`), `action` (`varchar(255)`), `model_type` (`varchar(255) nullable`), `model_id` (`bigint unsigned nullable`), `details` (`json nullable`), `ip_address` (`varchar(45) nullable`), `user_agent` (`text nullable`), `created_at/updated_at` (`timestamp nullable`).
- **Relasi:** `user()` (`belongsTo` `User`).
- **Method penting:** `AuditLog::record(...)` (`app/Models/AuditLog.php` L31–42) untuk mencatat log forensik otomatis beserta IP dan user agent.

---

## 4. Pengecekan Bentrok Migrasi `2026_12_01_000003` dengan `rejection_reason`

- **Hasil cek di kode migrasi:** Pada `database/migrations/2026_09_15_034306_create_leave_requests_table.php` (L14–49) dan migrasi lain sebelum `2026_12_01_000003`, kolom `rejection_reason` **tidak ditemukan**. Oleh karena itu, secara kode migrasi di repository **tidak ada bentrok**.
- **Antisipasi jika DB lokal sudah terlanjur punya kolom manual:** Untuk mencegah error *Duplicate column name* apabila database lokal pernah dimodifikasi manual di luar migrasi, guard berikut dapat digunakan pada `2026_12_01_000003_add_verification_columns_to_leave_requests_table.php`:

```php
if (!Schema::hasColumn('leave_requests', 'checked_by')) {
    $table->foreignId('checked_by')->nullable()->after('approved_at')->constrained('users')->nullOnDelete();
}
if (!Schema::hasColumn('leave_requests', 'checked_at')) {
    $table->timestamp('checked_at')->nullable()->after('checked_by');
}
if (!Schema::hasColumn('leave_requests', 'rejection_reason')) {
    $table->text('rejection_reason')->nullable()->after('checked_at');
}
```

---

## 5. Aturan Penentuan Status Presensi

1. **Saat Check-In (`Employee\AttendanceController@checkIn`, L216–263):**
   - **`dinas` (Unit Dinas Lapangan):** Jika `unit.is_dinas_lapangan === true` (L216–224), status otomatis `'dinas'`.
   - **`dinas` (Luar Radius Unit Reguler):** Jika `is_dinas_lapangan === false` dan jarak Haversine `distance > officeLocation->radius_meter` (L226–231), status otomatis `'dinas'`.
   - **`terlambat`:** Jika di dalam radius (`distance <= radius_meter`), sistem mengambil `WorkSchedule` aktif sesuai hari (`senin`..`minggu`) atau fallback ke jadwal aktif pertama (L246–252). Jika waktu saat ini `> jam_masuk + toleransi_terlambat` (L255–260), status menjadi `'terlambat'`.
   - **`hadir`:** Jika di dalam radius dan tidak melewati batas keterlambatan (atau tidak ada jadwal kerja) (L233).
2. **Saat Pengajuan Disetujui & Dicatat Admin (`Admin\LeaveRequestController@check`, L180–205):**
   - **`izin` / `sakit` / `cuti` / `dinas`:** Jika `leave_requests.status === 'disetujui'`, sistem menyinkronkan setiap hari pada rentang `tanggal_mulai` s/d `tanggal_selesai` ke tabel `attendances` dengan `status = $leaveRequest->jenis`.
3. **Perhitungan `alpha` pada Rekap & Laporan (`RecapController@index` L42–66, `ReportController@getReportData` L67–91):**
   - `alpha` tidak dibuat otomatis lewat scheduler/cron harian (*cron/scheduler auto-alpha tidak ditemukan* di kode), melainkan dihitung secara agregat per bulan pada Rekap/Laporan:
     `alpha = max(0, workingDays - (hadir + terlambat + izin + sakit + cuti + dinas))`, di mana `workingDays` adalah jumlah hari kerja Senin–Jumat (`$date->isWeekday()`) pada bulan terpilih.
