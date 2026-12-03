# Skenario Use Case — Sistem Informasi Absensi Pegawai PPPK

> Disusun dari SRS-001..011 (Tabel 4.1) dan kondisi aktual kode (`MODEL_SOURCE.md`). Nomor tabel diberikan saat dimasukkan ke laporan (bagian 4.4.3). Kolom "Referensi kode" adalah catatan kerja, hapus sebelum dikumpulkan.


## Skenario Use Case: Autentikasi Pengguna (SRS-001)

| Atribut | Keterangan |
| --- | --- |
| Aktor | Pegawai PPPK, Administrator, Kepala Bidang, Kepala Dinas |
| Deskripsi | Pengguna masuk ke sistem dengan email dan kata sandi, lalu keluar dari sistem. Hak akses ditentukan oleh peran akun. |
| Prakondisi | Akun sudah dibuat oleh Administrator dan berstatus aktif. |
| Pascakondisi | Sesi aktif dan pengguna berada di Dashboard sesuai perannya; atau sesi berakhir setelah logout. |
| Referensi kode | `routes/auth.php; AuthenticatedSessionController; LoginRequest@authenticate` |

**Alur utama**

| No | Aksi Aktor | Respon Sistem |
| --- | --- | --- |
| 1 | Membuka halaman login. | Menampilkan formulir login. |
| 2 | Mengisi email dan kata sandi, lalu menekan tombol masuk. | Memvalidasi kredensial dan memeriksa status aktif akun. |
| 3 | - | Membuat sesi dan mengarahkan pengguna ke Dashboard. |
| 4 | Menekan tombol keluar (logout). | Mengakhiri sesi dan kembali ke halaman login. |

**Alur alternatif**

| Kode | Kondisi | Respon Sistem |
| --- | --- | --- |
| A1 | Email atau kata sandi salah. | Menampilkan pesan gagal dan tetap di halaman login. |
| A2 | Akun berstatus nonaktif (is_active = false). | Menolak login dan menampilkan pesan. |
| A3 | Membuka halaman terproteksi tanpa login. | Mengalihkan ke halaman login. |
| A4 | Membuka halaman di luar hak akses peran. | Menolak akses. |

## Skenario Use Case: Dashboard (SRS-002)

| Atribut | Keterangan |
| --- | --- |
| Aktor | Pegawai PPPK, Administrator, Kepala Bidang, Kepala Dinas |
| Deskripsi | Menampilkan ringkasan statistik sesuai peran dan cakupan data pengguna. |
| Prakondisi | Pengguna sudah login. |
| Pascakondisi | Ringkasan ditampilkan sesuai peran. |
| Referensi kode | `DashboardController@index; view dashboard` |

**Alur utama**

| No | Aksi Aktor | Respon Sistem |
| --- | --- | --- |
| 1 | Login atau memilih menu Dashboard. | Menentukan peran pengguna dan mengambil data sesuai cakupan. |
| 2 | - | Pegawai PPPK: status presensi hari ini dan rekap pribadi. Administrator: rekap global. Kepala Bidang: kehadiran dan pengajuan pegawai di unitnya. Kepala Dinas: kehadiran seluruh pegawai (hanya lihat). |
| 3 | Melihat ringkasan. | - |

**Alur alternatif**

| Kode | Kondisi | Respon Sistem |
| --- | --- | --- |
| A1 | Kepala Bidang belum ditetapkan pada unit mana pun. | Tidak ada data unit yang ditampilkan. |
| A2 | Kepala Dinas membuka dashboard. | Tidak ada tombol kelola data; tampilan hanya baca. |

## Skenario Use Case: Kelola Data Pegawai & Unit Kerja (SRS-003)

| Atribut | Keterangan |
| --- | --- |
| Aktor | Administrator |
| Deskripsi | Administrator mengelola data master pegawai PPPK dan unit kerja, termasuk penanda unit dinas lapangan dan penetapan Kepala Bidang tiap unit. |
| Prakondisi | Administrator sudah login. |
| Pascakondisi | Data pegawai atau unit tersimpan, berubah, dinonaktifkan, atau dihapus. |
| Referensi kode | `EmployeeController; UnitController; migrasi employees, units` |

**Alur utama**

| No | Aksi Aktor | Respon Sistem |
| --- | --- | --- |
| 1 | Memilih menu Data Pegawai atau Unit Kerja. | Menampilkan daftar data. |
| 2 | Memilih tambah dan mengisi formulir. Pegawai: NIP, nomor PPPK, nama, jabatan, unit, foto. Unit: kode, nama, alamat, penanda dinas lapangan, Kepala Bidang. | Memvalidasi masukan. |
| 3 | Menyimpan data. | Menyimpan ke basis data dan menampilkan pesan berhasil. |
| 4 | Mengubah, mengaktifkan/menonaktifkan, atau menghapus data. | Memperbarui data sesuai aksi. |

**Alur alternatif**

| Kode | Kondisi | Respon Sistem |
| --- | --- | --- |
| A1 | NIP atau kode unit sudah dipakai. | Validasi gagal dan data tidak disimpan. |
| A2 | Menghapus pegawai. | Data presensi dan pengajuan pegawai ikut terhapus (relasi cascade); untuk mempertahankan riwayat gunakan nonaktifkan. |

## Skenario Use Case: Kelola Akun & Hak Akses (SRS-004)

| Atribut | Keterangan |
| --- | --- |
| Aktor | Administrator |
| Deskripsi | Administrator membuat, mengubah, mengaktifkan/menonaktifkan, dan menghapus akun serta menetapkan peran (pppk, admin, kepala_bidang, kepala_dinas). |
| Prakondisi | Administrator sudah login. |
| Pascakondisi | Akun tersimpan dengan peran dan status aktif yang ditetapkan; aksi tercatat di audit log. |
| Referensi kode | `UserController; AuditLog::record` |

**Alur utama**

| No | Aksi Aktor | Respon Sistem |
| --- | --- | --- |
| 1 | Memilih menu Kelola Akun. | Menampilkan daftar akun. |
| 2 | Memilih tambah akun dan mengisi nama, email, kata sandi, dan peran. | Memvalidasi masukan dan menyimpan kata sandi ter-hash. |
| 3 | Mengaktifkan atau menonaktifkan akun. | Memperbarui is_active. |
| 4 | - | Mencatat aksi ke audit_logs. |

**Alur alternatif**

| Kode | Kondisi | Respon Sistem |
| --- | --- | --- |
| A1 | Email sudah terdaftar. | Validasi gagal. |
| A2 | Akun dinonaktifkan. | Akun tersebut tidak dapat login. |

## Skenario Use Case: Kelola Jam Kerja & Geofencing (SRS-005)

| Atribut | Keterangan |
| --- | --- |
| Aktor | Administrator |
| Deskripsi | Administrator mengatur jadwal jam kerja serta lokasi kantor beserta radius toleransi presensi (geofencing). |
| Prakondisi | Administrator sudah login; unit kerja sudah ada. |
| Pascakondisi | Jadwal kerja dan lokasi kantor tersimpan dan dipakai pada penentuan status presensi. |
| Referensi kode | `WorkScheduleController; OfficeLocationController` |

**Alur utama**

| No | Aksi Aktor | Respon Sistem |
| --- | --- | --- |
| 1 | Memilih menu Jam Kerja atau Lokasi Kantor. | Menampilkan daftar. |
| 2 | Jam kerja: mengisi nama, jam masuk, jam pulang, toleransi terlambat (bawaan 15 menit), dan hari aktif. | Memvalidasi dan menyimpan jadwal. |
| 3 | Lokasi kantor: memilih unit, mengisi nama, alamat, latitude, longitude, dan radius (bawaan 100 meter). | Memvalidasi dan menyimpan lokasi. |
| 4 | Mengaktifkan atau menonaktifkan data. | Memperbarui status. |

**Alur alternatif**

| Kode | Kondisi | Respon Sistem |
| --- | --- | --- |
| A1 | Masukan tidak valid (misalnya jam atau koordinat kosong). | Validasi gagal dan data tidak disimpan. |

## Skenario Use Case: Presensi Harian (SRS-006)

| Atribut | Keterangan |
| --- | --- |
| Aktor | Pegawai PPPK |
| Deskripsi | Pegawai melakukan presensi masuk dan pulang dengan validasi lokasi GPS dan selfie langsung. Unit dinas lapangan dan presensi di luar radius dicatat sebagai dinas. |
| Prakondisi | Pegawai sudah login dan akunnya terhubung ke data pegawai; lokasi kantor unit tersedia; izin lokasi dan kamera diberikan pada perangkat. |
| Pascakondisi | Presensi tersimpan (status, jam, koordinat, akurasi, jarak, selfie, IP, perangkat), jejak lokasi tercatat, dan aksi masuk audit log. |
| Referensi kode | `AttendanceController@checkIn/checkOut; calculateDistance (Haversine)` |

**Alur utama**

| No | Aksi Aktor | Respon Sistem |
| --- | --- | --- |
| 1 | Membuka halaman Presensi. | Menampilkan status presensi hari ini dan unit kerja. |
| 2 | Memilih unit kerja dan mengambil selfie langsung dari kamera. | Membaca koordinat GPS dari perangkat. |
| 3 | Menekan tombol presensi masuk. | Menghitung jarak ke kantor dengan Haversine di sisi server. |
| 4 | - | Menentukan status: dinas, terlambat, atau hadir (lihat alur alternatif). |
| 5 | - | Menyimpan presensi, jejak lokasi, selfie, dan audit log, lalu menampilkan hasil. |
| 6 | Pada sore hari menekan presensi pulang. | Menyimpan jam pulang, koordinat, jarak, dan selfie pulang. |

**Alur alternatif**

| Kode | Kondisi | Respon Sistem |
| --- | --- | --- |
| A1 | Unit kerja berstatus dinas lapangan. | Status otomatis dinas (sharelok GPS) tanpa batas radius. |
| A2 | Unit reguler dan jarak lebih besar dari radius kantor. | Status dinas (luar radius). |
| A3 | Di dalam radius dan melewati jam masuk ditambah toleransi. | Status terlambat. |
| A4 | Di dalam radius dan tidak melewati batas, atau jadwal kerja tidak ada. | Status hadir. |
| A5 | Presensi hari ini sudah ada. | Tidak membuat catatan baru (satu catatan per pegawai per tanggal). |

## Skenario Use Case: Riwayat Presensi (SRS-007)

| Atribut | Keterangan |
| --- | --- |
| Aktor | Pegawai PPPK |
| Deskripsi | Pegawai melihat riwayat presensi pribadi beserta detail waktu, koordinat pada peta, dan foto selfie. |
| Prakondisi | Pegawai sudah login dan terhubung ke data pegawai. |
| Pascakondisi | Riwayat dan detail presensi pribadi ditampilkan. |
| Referensi kode | `AttendanceHistoryController@index/show` |

**Alur utama**

| No | Aksi Aktor | Respon Sistem |
| --- | --- | --- |
| 1 | Memilih menu Riwayat Presensi. | Menampilkan daftar presensi pribadi (tanggal, jam, status). |
| 2 | Memilih satu presensi. | Menampilkan jam masuk/pulang, koordinat di peta, jarak, dan selfie. |

**Alur alternatif**

| Kode | Kondisi | Respon Sistem |
| --- | --- | --- |
| A1 | Belum ada presensi. | Menampilkan daftar kosong. |

## Skenario Use Case: Pengajuan Izin / Sakit / Cuti (SRS-008)

| Atribut | Keterangan |
| --- | --- |
| Aktor | Pegawai PPPK |
| Deskripsi | Pegawai mengajukan izin, sakit, cuti (kode juga mendukung jenis dinas) dengan tanggal, alasan, dan dokumen pendukung, serta memantau statusnya. |
| Prakondisi | Pegawai sudah login dan terhubung ke data pegawai. |
| Pascakondisi | Pengajuan tersimpan dengan status menunggu dan dapat dipantau pegawai. |
| Referensi kode | `Employee\LeaveRequestController@store` |

**Alur utama**

| No | Aksi Aktor | Respon Sistem |
| --- | --- | --- |
| 1 | Memilih menu Pengajuan. | Menampilkan daftar pengajuan dan statusnya. |
| 2 | Memilih buat pengajuan dan mengisi jenis, tanggal mulai, tanggal selesai, alasan, serta dokumen (opsional). | Memvalidasi masukan. |
| 3 | Mengirim pengajuan. | Menyimpan pengajuan dengan status menunggu. |
| 4 | Membuka detail pengajuan. | Menampilkan status (menunggu, disetujui, ditolak) dan alasan penolakan bila ada. |

**Alur alternatif**

| Kode | Kondisi | Respon Sistem |
| --- | --- | --- |
| A1 | Tanggal selesai sebelum tanggal mulai. | Validasi gagal. |
| A2 | Dokumen bukan pdf/jpg/jpeg/png atau lebih dari 2 MB. | Validasi gagal. |
| A3 | Akun tidak terhubung ke data pegawai. | Pengajuan ditolak. |

## Skenario Use Case: Verifikasi Pengajuan (SRS-009)

| Atribut | Keterangan |
| --- | --- |
| Aktor | Kepala Bidang, Administrator |
| Deskripsi | Kepala Bidang menyetujui atau menolak pengajuan pegawai di unitnya. Administrator memeriksa kelengkapan dan mencatat pengajuan yang disetujui ke rekap kehadiran. |
| Prakondisi | Pengajuan berstatus menunggu; Kepala Bidang ditetapkan sebagai kepala unit pegawai tersebut. |
| Pascakondisi | Pengajuan berstatus disetujui atau ditolak; bila disetujui dan sudah dicatat, presensi pada rentang tanggal terisi sesuai jenis pengajuan. |
| Referensi kode | `Admin\LeaveRequestController@approve/reject/check` |

**Alur utama**

| No | Aksi Aktor | Respon Sistem |
| --- | --- | --- |
| 1 | Kepala Bidang membuka daftar pengajuan. | Menampilkan pengajuan pegawai di unit yang dikepalai. |
| 2 | Kepala Bidang membuka detail dan meninjau data serta dokumen. | Menampilkan detail pengajuan. |
| 3 | Kepala Bidang menekan Setujui. | Mengubah status menjadi disetujui, mengisi approved_by dan approved_at, mencatat audit log. |
| 4 | Administrator membuka detail pengajuan yang disetujui, memeriksa kelengkapan, lalu menekan periksa/catat. | Mengisi checked_by dan checked_at, lalu membuat atau memperbarui presensi tiap tanggal pada rentang dengan status sesuai jenis, serta mencatat audit log. |

**Alur alternatif**

| Kode | Kondisi | Respon Sistem |
| --- | --- | --- |
| A1 | Kepala Bidang menekan Tolak (alasan opsional, maksimal 500 karakter). | Status menjadi ditolak, alasan tersimpan, tidak dicatat ke presensi. |
| A2 | Pengajuan berasal dari unit yang bukan dikepalai pengguna. | Akses ditolak (403). |
| A3 | Administrator memeriksa saat status masih menunggu. | Hanya checked_by dan checked_at terisi; pencatatan ke presensi baru terjadi bila diperiksa lagi setelah disetujui. |
| A4 | Pengajuan berstatus ditolak. | Tombol periksa tidak tersedia untuk Administrator. |

## Skenario Use Case: Monitoring Presensi (SRS-010)

| Atribut | Keterangan |
| --- | --- |
| Aktor | Administrator, Kepala Bidang, Kepala Dinas |
| Deskripsi | Melihat presensi harian (status, jam, foto, jarak), sebaran posisi pada peta, dan rekap bulanan. Kepala Bidang terbatas pada unitnya. |
| Prakondisi | Pengguna sudah login dengan peran yang berhak. |
| Pascakondisi | Data presensi ditampilkan sesuai cakupan peran; tidak ada data yang diubah. |
| Referensi kode | `AttendanceMonitoringController; GpsMonitoringController; RecapController` |

**Alur utama**

| No | Aksi Aktor | Respon Sistem |
| --- | --- | --- |
| 1 | Memilih menu Monitoring Presensi. | Menampilkan daftar presensi sesuai cakupan peran. |
| 2 | Memilih satu presensi. | Menampilkan detail (jam, status, jarak, selfie). |
| 3 | Memilih Peta GPS. | Menampilkan sebaran posisi presensi pada peta interaktif (Leaflet). |
| 4 | Memilih Rekap. | Menampilkan rekap kehadiran bulanan. |

**Alur alternatif**

| Kode | Kondisi | Respon Sistem |
| --- | --- | --- |
| A1 | Pengguna adalah Kepala Bidang. | Data dibatasi pada unit yang dikepalai. |
| A2 | Belum ada presensi pada periode dipilih. | Menampilkan data kosong. |

## Skenario Use Case: Laporan Presensi (SRS-011)

| Atribut | Keterangan |
| --- | --- |
| Aktor | Administrator, Kepala Bidang, Kepala Dinas |
| Deskripsi | Menyaring riwayat presensi berdasarkan rentang tanggal, unit kerja, atau pegawai, lalu mengunduh laporan PDF dan Excel. |
| Prakondisi | Pengguna sudah login dengan peran yang berhak. |
| Pascakondisi | Laporan terunduh sesuai filter dan cakupan peran. |
| Referensi kode | `ReportController@index/exportPdf/exportExcel` |

**Alur utama**

| No | Aksi Aktor | Respon Sistem |
| --- | --- | --- |
| 1 | Memilih menu Laporan Presensi. | Menampilkan formulir filter. |
| 2 | Mengisi filter tanggal, unit, atau pegawai. | Menampilkan data hasil saringan. |
| 3 | Memilih ekspor PDF atau Excel. | Membuat berkas dan mengunduhkannya. |

**Alur alternatif**

| Kode | Kondisi | Respon Sistem |
| --- | --- | --- |
| A1 | Pengguna adalah Kepala Bidang. | Filter dan data dibatasi pada unit yang dikepalai. |
| A2 | Tidak ada data pada filter. | Laporan kosong. |
