**LAPORAN MAGANG / KERJA PRAKTIK  
KURIKULUM MERDEKA BELAJAR – KAMPUS MERDEKA**

**Perancangan Sistem Informasi Absensi Pegawai Pemerintah dengan Perjanjian Kerja (PPPK) (Studi Kasus : Dinas Kearsipan dan Perpustakaan)**

<p align="center"><img src="assets/logo-kampus.jpg" width="210" alt="Logo"></p>

**Diajukan untuk Memenuhi Persyaratan**

**Program Magang / Praktik Kerja**

**OLEH:**  
Tegar Bumi Ramadhan (D1A230099)

**PROGRAM STUDI SISTEM INFORMASI  
FAKULTAS ILMU KOMPUTER  
UNIVERSITAS SUBANG  
2026**

**LEMBAR PENGESAHAN LAPORAN AKHIR  
MAGANG/KERJA PRAKTIK BERBASIS PROYEK KURIKULUM MERDEKA BELAJAR – KAMPUS MERDEKA(MBKM)**

| **Judul**                         | **:** | **Sistem Informasi Absensi Pegawai P3K Pada Dinas Kearsipan dan Perpustakaan Daerah Kabupaten Subang** |
|-----------------------------------|-------|--------------------------------------------------------------------------------------------------------|
| **Nama Mahasiswa**                | **:** | **Tegar Bumi Ramadhan (D1A230099)**                                                                    |
| **Program Studi**                 | **:** | **Sistem Informasi / Ilmu Komputer**                                                                   |
| **Mitra Magang**                  | **:** | **Dinas Kearsipan dan Perpustakaan Kabupaten Subang (DISARPUS Kab. Subang)**                           |
| **Pembimbing Lapangan**           | **:** | **Hani Susan Deffiani, S.Sos.,M.AP**                                                                   |
| **Dosen Pembimbing**              | **:** | **Rakhmayudhi, M.Kom**                                                                                 |
| **Periode Magang**                | **:** | **14 September 2026 s.d. 09 Januari 2027**                                                             |
| **Tempat dan Tanggal Pengesahan** | **:** | **Subang, 09 Januari 2027**                                                                            |

**Menyetujui dan Mengesahkan:**

| Pembimbing Lapangan, | Dosen Pembimbing, |
|---|---|
| <br><br><br><br> | <br><br><br><br> |
| **<u>Hani Susan Deffiani, S.Sos.,M.AP</u>**<br>NIP. [197705062006042016] | **<u>Rakhmayudhi, M.Kom.</u>**<br>NIDN. [] |

Mengetahui,  
Ketua Program Studi Sistem Informasi  
Fakultas Ilmu Komputer Universitas Subang  
  
  
  
  
**<u>Bagus Ali Akbar, S.Si., M.Kom.</u>**  
NIDN. \[0410019202\]

# KATA PENGANTAR

Puji dan syukur penulis panjatkan ke hadirat Allah SWT, Tuhan Yang Maha Esa, karena atas berkat rahmat, karunia, dan hidayah-Nya, penulis dapat menyelesaikan seluruh rangkaian kegiatan Magang Merdeka Belajar Kampus Merdeka (MBKM) beserta penyusunan Laporan Akhir Magang ini dengan judul "Sistem Informasi Absensi Pegawai P3K Pada Dinas Kearsipan dan Perpustakaan Daerah Kabupaten Subang".

Penyusunan laporan magang ini ditujukan untuk memenuhi salah satu persyaratan akademik kelulusan Program Magang/Praktik Kerja pada Program Studi Sistem Informasi, Fakultas Ilmu Komputer, Universitas Subang. Melalui program magang ini, penulis mendapatkan kesempatan berharga untuk menerapkan ilmu pengetahuan teknologi informasi yang diperoleh di bangku perkuliahan secara nyata, khususnya dalam menganalisis permasalahan administrasi kepegawaian dan merancang solusi perangkat lunak yang relevan bagi instansi pemerintah daerah.

Keberhasilan pelaksanaan magang dan penyusunan laporan ini tidak lepas dari bimbingan, arahan, dukungan, serta bantuan dari berbagai pihak. Oleh karena itu, dengan penuh kerendahan hati, penulis menyampaikan rasa terima kasih dan penghargaan yang setinggi-tingginya kepada:

1.  Bapak Rektor Universitas Subang beserta jajaran pimpinan universitas yang telah memfasilitasi program Merdeka Belajar Kampus Merdeka.

2.  Bapak Dekan Fakultas Ilmu Komputer Universitas Subang beserta jajaran struktural fakultas atas dukungan akademik yang diberikan.

3.  Bapak Bagus Ali Akbar, S.Si., M.Kom., selaku Ketua Program Studi Sistem Informasi Fakultas Ilmu Komputer Universitas Subang.

4.  Bapak Rakhmayudhi, M.Kom., selaku Dosen Pembimbing Magang yang senantiasa meluangkan waktu memberikan bimbingan, arahan, masukan, dan motivasi yang sangat berarti bagi penulis selama proses magang dan penulisan laporan.

5.  Pimpinan Dinas Kearsipan dan Perpustakaan Kabupaten Subang (Drs. Iwan Rudianto, M.Si.) yang telah memberikan izin dan menyambut hangat penulis untuk melaksanakan program magang di instansi.

6.  Ibu Hani Susan Deffiani, S.Sos., M.AP, selaku Pembimbing Lapangan di Dinas Kearsipan dan Perpustakaan Kabupaten Subang, yang telah memberikan bimbingan, pendampingan, arahan kerja teknis, serta wawasan profesional selama kegiatan magang berlangsung.

7.  Bapak Agus Supriadi, S.AP., M.M., yang telah memberikan masukan mendalam, diskusi kebutuhan sistem, serta arahan fungsional terkait kebutuhan presensi pegawai.

8.  Seluruh staf dan pegawai di lingkungan Dinas Kearsipan dan Perpustakaan Kabupaten Subang, khususnya pada Bagian Pengawasan dan Arsip, atas keramahan, kerja sama, dan bantuan data selama penulis menjalankan tugas magang.

9.  Orang tua dan keluarga tercinta atas doa, motivasi, pengorbanan, dan dukungan moril maupun materil yang tiada henti.

10. Rekan-rekan mahasiswa Program Studi Sistem Informasi angkatan 2023 dan semua pihak yang tidak dapat penulis sebutkan satu persatu atas kebersamaan dan bantuan yang telah diberikan.

Penulis menyadari bahwa dalam penyusunan laporan magang ini masih terdapat kekurangan dan keterbatasan. Oleh karena itu, penulis sangat mengharapkan kritik dan saran yang membangun dari pembaca demi perbaikan dan penyempurnaan di masa yang akan datang. Semoga laporan ini dapat memberikan manfaat nyata bagi instansi mitra, civitas akademika Universitas Subang, serta pihak-pihak lain yang memerlukan.

Subang, 09 Januari 2027  
Penulis,  
  
  
**Tegar Bumi Ramadhan**  
NPM. D1A230099

# DAFTAR TABEL

Tabel 3.1 Contoh Caption Tabel

Tabel 4.1 Matriks Kebutuhan Fungsional Administrator

Tabel 4.2 Matriks Kebutuhan Fungsional Pegawai PPPK

Tabel 4.3 Struktur Tabel users

Tabel 4.4 Struktur Tabel employees

Tabel 4.5 Struktur Tabel units

Tabel 4.6 Struktur Tabel office_locations

Tabel 4.7 Struktur Tabel work_schedules

Tabel 4.8 Struktur Tabel attendances

Tabel 4.9 Struktur Tabel attendance_locations

Tabel 4.10 Struktur Tabel leave_requests

Tabel 4.11 Struktur Tabel audit_logs

Tabel 4.12 Rencana Pengujian Black Box Testing

# DAFTAR LAMPIRAN

Lampiran 1: Logbook Aktivitas Harian Mahasiswa (Form MG-05)

Lampiran 2: Lembar Penilaian Pembimbing Lapangan (Form MG-08)

Lampiran 3: Surat Pengantar dan Kontrak Pelaksanaan Magang (Form MG-02 / MG-04)

Lampiran 4: Dokumentasi Foto Kegiatan Magang dan Bimbingan

Lampiran 5: Tautan Video Pelaksanaan Magang di YouTube

# BAB I PENDAHULUAN

## 1.1 Latar Belakang

Dinas Kearsipan dan Perpustakaan Kabupaten Subang (DISARPUS Kab. Subang) merupakan perangkat daerah di lingkungan Pemerintah Kabupaten Subang yang mengemban tugas pokok membantu Bupati dalam menyelenggarakan Urusan Pemerintahan Wajib Non-Pelayanan Dasar di bidang kearsipan dan perpustakaan daerah. Dalam mendukung keberlangsungan pelayanan literasi publik dan pelestarian arsip daerah, instansi didukung oleh aparatur pemerintah, termasuk Pegawai Pemerintah dengan Perjanjian Kerja (P3K) yang ditempatkan pada berbagai unit kerja dan divisi penugasan, salah satunya Bagian Pengawasan dan Arsip. Saat ini, pencatatan kehadiran (presensi) pegawai P3K masih dilakukan secara manual berbasis kertas. Setiap pegawai menuliskan identitas diri, NIP, jam kedatangan, dan jam kepulangan, serta membubuhkan tanda tangan fisik pada lembar absensi harian yang disediakan di meja piket atau bagian kepegawaian.

Berdasarkan hasil observasi dan wawancara dengan narasumber kepegawaian, mekanisme manual tersebut menimbulkan sejumlah kendala. Pertama, rekapitulasi kehadiran bulanan tidak efisien karena petugas kepegawaian harus mengumpulkan lembar absensi fisik dari berbagai unit kerja, lalu menghitung jam kerja, keterlambatan, dan ketidakhadiran satu per satu sebelum memasukkannya ke format spreadsheet. Kedua, pencatatan berbasis kertas rentan terhadap manipulasi waktu dan kecurangan, seperti pegawai yang hanya datang untuk menandatangani absensi lalu meninggalkan kantor, atau titip tanda tangan antarrekan kerja. Kerentanan ini muncul karena tidak ada bukti visual dan validasi posisi geografis pegawai saat melakukan presensi. Ketiga, berkas fisik rentan rusak atau hilang, dan pimpinan tidak dapat memantau kehadiran pegawai secara waktu nyata (real-time).

Untuk mengatasi permasalahan tersebut, diperlukan solusi berbasis teknologi informasi yang mengotomatisasi pencatatan kehadiran secara transparan, akurat, dan terverifikasi secara geografis. Melalui kegiatan Magang MBKM ini, penulis mengembangkan Sistem Informasi Absensi Pegawai P3K pada Dinas Kearsipan dan Perpustakaan Kabupaten Subang. Sistem berbasis web ini mengintegrasikan HTML5 Geolocation API dengan formula Haversine untuk menghitung jarak antara pegawai dan koordinat kantor (geofencing), pengambilan swafoto langsung (live selfie) dari kamera perangkat untuk memastikan keabsahan identitas, presensi khusus dinas luar (sharelok GPS), pengajuan izin/sakit/cuti terintegrasi, serta monitoring interaktif dan pencetakan rekapitulasi laporan berformat PDF dan Excel bagi administrator.

Pengembangan sistem dilakukan dengan metode Waterfall, yang mengerjakan tahap analisis kebutuhan, desain sistem, implementasi, dan pengujian secara berurutan. Metode ini dipilih karena kebutuhan sistem, seperti aturan jam kerja, radius lokasi kantor, dan alur pengajuan izin, telah ditetapkan instansi sejak awal sehingga relatif stabil.

## 1.2 Rumusan Masalah

Berdasarkan latar belakang yang telah diuraikan, rumusan masalah dalam pelaksanaan kegiatan magang ini adalah:

1.  Belum adanya sistem informasi yang mendukung presensi pegawai P3K di Dinas Kearsipan dan Perpustakaan Kabupaten Subang, sehingga presensi masih dilakukan secara manual menggunakan lembar fisik dan tanda tangan yang kehadirannya tidak dapat diverifikasi secara akurat (lokasi dan keberadaan pegawai) dan rawan manipulasi.

2.  Pengelolaan izin, sakit, dan cuti serta rekapitulasi presensi akhir bulan masih dilakukan secara manual melalui surat, pesan singkat, dan input ke Excel, sehingga prosesnya memakan waktu, tidak terdokumentasi dengan baik, rawan kesalahan, dan menyulitkan penyajian laporan kepada Kepala Dinas.

## 1.3 Batasan Masalah

Agar ruang lingkup pembahasan dalam laporan magang ini tetap terarah dan fokus pada sasaran yang telah ditetapkan, maka batasan masalah ditentukan sebagai berikut:

1.  Ruang Lingkup Pengguna dan Data, Sistem ditujukan khusus untuk pencatatan presensi Pegawai Pemerintah dengan Perjanjian Kerja (P3K) di lingkungan Dinas Kearsipan dan Perpustakaan Daerah Kabupaten Subang, dengan pembagian peran pengguna menjadi dua, yaitu Administrator (pengelola kepegawaian) dan Pegawai PPPK.

2.  Sistem dibangun menggunakan bahasa pemrograman PHP versi 8.2 ke atas dengan framework Laravel versi 12.0, basis data relasional MySQL, styling antarmuka menggunakan Tailwind CSS dan Alpine.js, integrasi peta digital menggunakan Leaflet.js dengan sumber peta OpenStreetMap, serta pustaka DOMPDF untuk ekspor laporan.

3.  Sistem mencakup modul autentikasi pengguna, manajemen data master pegawai, unit kerja, jadwal kerja fleksibel, dan radius lokasi kantor (geofencing), pencatatan presensi masuk dan pulang berbasis verifikasi GPS dan foto selfie, modul presensi fleksibel dinas luar/lapangan (sharelok GPS), modul audit trail log forensik, pengajuan dan persetujuan izin/sakit/cuti dengan unggah berkas pendukung, serta cetak laporan absensi berkala (PDF dan Excel).

4.  Sistem tidak terintegrasi langsung dengan perangkat keras biometrik sidik jari (fingerprint scanner hardware) mandiri dan tidak melakukan perhitungan penggajian atau tunjangan kinerja (payroll) secara otomatis.

5.  Pengujian aplikasi dibatasi pada pengujian fungsionalitas antarmuka dan alur logika sistem menggunakan metode Black Box Testing.

6.  Pengembangan sistem menggunakan metode Waterfall dibatasi hanya sampai pada tahap pengujian (testing) dan tidak mencakup tahap pemeliharaan (maintenance).

## 1.4 Tujuan Magang

Tujuan yang ingin dicapai melalui pelaksanaan program magang MBKM ini adalah:

1.  Menganalisis proses pencatatan presensi manual beserta kendala operasional yang dihadapi Dinas Kearsipan dan Perpustakaan Kabupaten Subang, serta merancang dan membangun Sistem Informasi Absensi Pegawai P3K berbasis web dengan metode Waterfall yang memverifikasi kehadiran melalui validasi geolokasi dan swafoto langsung.

2.  Menyediakan fitur pengajuan dan persetujuan izin/sakit/cuti, pengelolaan jam kerja, serta rekapitulasi laporan presensi otomatis dalam format PDF dan Excel untuk mempermudah pengelolaan kepegawaian dan pelaporan kepada Kepala Dinas.

## 1.5 Manfaat Magang

Pelaksanaan program magang ini diharapkan dapat memberikan manfaat kepada berbagai pihak terkait, yaitu:

1.  **Bagi Instansi (DISARPUS Kab. Subang):** Meningkatkan akurasi, transparansi, dan akuntabilitas data kehadiran aparatur P3K guna menekan praktik kecurangan absensi; menghemat waktu dan tenaga petugas kepegawaian dalam merekapitulasi presensi bulanan; serta memberikan sarana monitoring terpadu berbasis peta digital bagi pimpinan untuk memantau kehadiran pegawai secara real-time.

2.  **Bagi Universitas (Fakultas Ilmu Komputer, Universitas Subang):** Mempererat kemitraan dan kerja sama strategis antara institusi perguruan tinggi dengan lembaga pemerintah daerah dalam penerapan Tri Dharma Perguruan Tinggi; mengukur relevansi kurikulum Program Studi Sistem Informasi dengan kebutuhan nyata dunia kerja; dan memperkaya repositori karya ilmiah.

3.  **Bagi Mahasiswa:** Mengasah kompetensi teknis dalam rekayasa perangkat lunak, arsitektur basis data, dan pemrograman web modern menggunakan kerangka kerja Laravel; menumbuhkan sikap profesionalisme, etika kerja, dan komunikasi di lingkungan birokrasi pemerintahan; serta memperoleh pengalaman empiris dalam memecahkan masalah riil.

# BAB II INSTANSI DAN AKTIVITAS MAGANG

## 2.1 Profil Instansi

### 2.1.1 Gambaran Umum Instansi

Dinas Kearsipan dan Perpustakaan Kabupaten Subang (disingkat DISARPUS Kab. Subang) merupakan unsur pelaksana urusan pemerintahan daerah di Kabupaten Subang, Jawa Barat. Pembentukan instansi ini didasarkan pada peraturan perundang-undangan mengenai penataan perangkat daerah Pemerintah Kabupaten Subang yang diatur lebih lanjut melalui Peraturan Bupati tentang Tugas Pokok, Fungsi, dan Tata Kerja Dinas Kearsipan dan Perpustakaan Kabupaten Subang. Lembaga ini merupakan penggabungan dari urusan kelembagaan perpustakaan daerah dan kearsipan daerah.

Dalam sistem birokrasi daerah, DISARPUS Kab. Subang menyelenggarakan Urusan Pemerintahan Wajib Non-Pelayanan Dasar di bidang kearsipan dan perpustakaan. Adapun tugas pokok instansi adalah membantu Bupati Subang dalam melaksanakan urusan pemerintahan daerah yang menjadi kewenangan kabupaten di bidang kearsipan dan perpustakaan, serta melaksanakan tugas pembantuan yang ditugaskan oleh pemerintah provinsi maupun pemerintah pusat kepada daerah. Ruang lingkup kerja instansi mencakup pelayanan literasi dan minat baca masyarakat melalui pengelolaan perpustakaan daerah, penyelenggaraan perpustakaan keliling, penyelamatan, pemeliharaan, pembinaan tata kelola, dan akuisisi arsip-arsip vital perangkat daerah di lingkungan Pemerintah Kabupaten Subang.

### 2.1.2 Visi dan Misi Instansi

Sebagai perangkat daerah yang berorientasi pelayanan publik dan tata kelola arsip, Dinas Kearsipan dan Perpustakaan Kabupaten Subang menyelaraskan visi kerjanya dengan visi Pemerintah Kabupaten Subang, yaitu:

- **Visi**

> "Kearsipan dan Perpustakaan sebagai sumber informasi yang handal menuju Masyarakat Kabupaten Subang maju, sejahtera dan berkarakter."

- **Misi**

> Untuk mewujudkan visi tersebut, DISARPUS Kab. Subang menetapkan 4 (empat) misi strategis sebagai berikut:

1.  Meningkatkan upaya penyelamatan, dan pelestarian arsip yang bernilai guna.

2.  Mewujudkan kearsipan sebagai pusat informasi dan alat pertanggungjawaban nasional, daerah, maupun instansi.

3.  Mewujudkan perpustakaan sebagai sarana belajar sepanjang hayat (pusat belajar masyarakat).

4.  Meningkatkan tata kelola, sarana prasarana, serta profesionalisme pelayanan kearsipan dan perpustakaan secara prima dan akuntabel.

### 2.1.3 Struktur Organisasi

Struktur organisasi Dinas Kearsipan dan Perpustakaan Kabupaten Subang dipimpin oleh seorang Kepala Dinas yang membawahi Sekretariat, Bidang Kearsipan, Bidang Perpustakaan, serta Kelompok Jabatan Fungsional. Pada pelaksanaan program magang ini, penulis ditempatkan secara spesifik pada Bagian Pengawasan dan Arsip.

![Struktur Organisasi DISARPUS Kab. Subang](assets/struktur-organisasi.png)

***Gambar 2.2 Struktur Organisasi Dinas Kearsipan dan Perpustakaan Kabupaten Subang***

### 2.1.4 Lokasi dan Lingkungan Tempat Magang

Dinas Kearsipan dan Perpustakaan Kabupaten Subang beralamat di:

> • Alamat: Jl. Jend. Achmad Yani (Kompleks Perkantoran Pemkab Subang), Kelurahan Pasirkareumbi, Kecamatan Subang, Kabupaten Subang, Jawa Barat 41215 / 41211.

- Titik Koordinat (Latitude, Longitude): -6.5772, 107.7554

- Google Maps:https://maps.google.com/?cid=351735135708616697

Lingkungan tempat magang berada di kawasan sentra perkantoran Pemerintah Kabupaten Subang yang memiliki akses transportasi strategis dan terpadu. Kompleks dinas dilengkapi dengan ruang kerja administrasi, depo arsip daerah, ruang baca umum perpustakaan, pojok baca digital, dan ruang layanan referensi publik.

![Lokasi Instansi](assets/lokasi-instansi.png)

***Gambar 2.1 Lokasi Tempat Instansi***

## 2.2 Deskripsi Aktivitas Magang

Aktivitas magang MBKM dilaksanakan melalui tahapan berkesinambungan yang meliputi:

1.  **Tahap Pencarian dan Penerimaan Tempat Magang:** Mahasiswa mengajukan permohonan pelaksanaan magang mandiri melalui surat pengantar resmi yang diterbitkan oleh Fakultas Ilmu Komputer, Universitas Subang, yang ditujukan kepada Kepala Dinas Kearsipan dan Perpustakaan Daerah Kabupaten Subang. Setelah melalui koordinasi administratif dan telaah ketersediaan formasi unit kerja, instansi secara resmi menerima mahasiswa untuk melaksanakan program magang selama satu semester penuh terhitung sejak tanggal 14 September 2026.

2.  **Tahap Orientasi dan Penempatan Unit Kerja:** Pada minggu pertama magang, mahasiswa diperkenalkan dengan lingkungan kerja, pimpinan instansi, staf kepegawaian, serta aturan kedisiplinan dinas. Mahasiswa ditempatkan pada Bagian Pengawasan dan Arsip di bawah bimbingan Pembimbing Lapangan, Bapak Henri Radian.

3.  **Tahap Penentuan Topik Project Magang:** Berdasarkan hasil observasi awal dan arahan dari Pak Agus Supriadi, S.AP., M.M. pada minggu pertama pelaksanaan magang, diidentifikasi kebutuhan mendesak terkait modernisasi presensi aparatur P3K yang masih manual dan tidak efisien. Maka disepakati topik project magang yang diambil adalah rancang bangun Sistem Informasi Absensi Pegawai P3K Pada Dinas Kearsipan dan Perpustakaan Daerah Kabupaten Subang.

4.  **Tahap Pelaksanaan dan Pengerjaan Project:** Pengerjaan project dimulai dengan pengumpulan data melalui wawancara dan telaah berkas fisik absensi, dilanjutkan dengan analisis kebutuhan, pemodelan sistem (UML, dan skema database), penulisan kode program (coding) menggunakan Laravel 12 dan MySQL, integrasi fitur Geolocation dan kamera swafoto, hingga pengujian fungsional aplikasi.

5.  **Tahap Bimbingan dan Evaluasi:** Mahasiswa melaksanakan kegiatan bimbingan rutin secara berkala dengan Pembimbing Lapangan terkait kesesuaian alur kerja instansi serta berkoordinasi dengan Dosen Pembimbing, Bapak Rakhmayudhi, M.Kom., untuk penelaahan arsitektur teknis dan penyusunan naskah laporan akhir.

## 2.3 Jadwal Pelaksanaan Magang

Program magang MBKM dilaksanakan selama kurun waktu kurang lebih 4 (empat) bulan, dimulai pada tanggal 14 September 2026 dan berakhir pada tanggal 09 Januari 2027. Ketentuan jam operasional kerja yang berlaku di instansi adalah 5 (lima) hari kerja per minggu, terhitung dari hari Senin sampai dengan hari Jumat, dengan alokasi jam kerja mulai pukul 08.00 WIB hingga 15.30 WIB.

Uraian deskriptif pelaksanaan kegiatan magang secara garis besar adalah sebagai berikut:

1.  **Minggu 1 - Minggu 2 (14 September - 27 September 2026):** Penerimaan mahasiswa, orientasi lingkungan dinas, pengenalan tugas pokok dan fungsi Bagian Pengawasan dan Arsip, observasi langsung mekanisme absensi manual, pengusulan dan penetapan judul project sistem informasi presensi P3K.

2.  **Minggu 3 - Minggu 4 (28 September - 11 Oktober 2026):** Analisis kebutuhan fungsional dan non-fungsional sistem, perancangan arsitektur basis data, pembuatan tabel migrasi awal serta perancangan antarmuka awal.

3.  **Minggu 5 - Minggu 8 (12 Oktober - 08 November 2026):** Bimbingan dengan Bapak Agus Supriadi, S.AP., M.M. terkait alur validasi pegawai (wawancara tanggal 22 Oktober 2026), pengembangan modul autentikasi berbasis role (Admin dan PPPK), pengembangan fitur check-in dan check-out serta integrasi modul kamera selfie.

4.  **Minggu 9 - Minggu 12 (09 November - 06 Desember 2026):** Pengembangan modul presensi fleksibel dinas luar (sharelok GPS), modul pengajuan izin/sakit/cuti, serta monitoring peta kehadiran pegawai.

5.  **Minggu 13 - Minggu 16 (07 Desember 2026 - 02 Januari 2027):** Pengembangan modul pelaporan dan rekapitulasi data absensi (ekspor PDF dan Excel), pengoptimalan indeks basis data, serta pengujian fungsionalitas sistem (Black Box Testing).

6.  **Minggu 17 (03 Januari - 09 Januari 2027):** Penyusunan draft laporan akhir magang, konsultasi laporan dengan Pembimbing Lapangan dan Dosen Pembimbing, pengesahan dokumen, serta penutupan kegiatan magang di instansi.

# BAB III LANDASAN TEORI

## 3.1 Sistem Informasi

Sistem informasi merupakan sebuah sistem yang digunakan untuk mengumpulkan, mengolah, menyimpan, dan menyebarkan informasi dalam suatu organisasi. Sistem informasi dapat membantu organisasi untuk meningkatkan efisiensi dan efektivitas operasionalnya, meningkatkan kualitas produk dan layanan, meningkatkan komunikasi serta kolaborasi antar pengelola dan pengguna layanan. Sistem informasi merupakan alat penting yang digunakan untuk mencapai tujuan organisasi dan individu di era digital. Memahami konsep dasar dan manfaatnya merupakan langkah awal untuk memanfaatkannya secara optimal (Adham, 2024).

Selain itu, sistem informasi terdiri dari beberapa komponen yang saling berhubungan dan bekerja secara terintegrasi, yaitu perangkat keras (hardware), perangkat lunak (software), data, prosedur, dan sumber daya manusia. Setiap komponen memiliki peran dalam mendukung proses pengelolaan informasi, mulai dari pengumpulan data, pengolahan, penyimpanan, hingga penyajian informasi kepada pengguna. Penerapan sistem informasi yang didukung oleh kualitas data yang baik dan pengelolaan yang tepat dapat membantu organisasi meningkatkan efisiensi operasional, transparansi, serta akuntabilitas dalam menjalankan aktivitasnya (Akuntabilitas, 2024).

## 3.2 Presensi Pegawai dan Manajemen Kehadiran

Presensi pegawai merupakan bagian dari kegiatan administrasi kepegawaian yang digunakan untuk mencatat dan memantau kehadiran pegawai dalam menjalankan tugasnya. Pengelolaan presensi meliputi pencatatan waktu masuk dan pulang, pengelolaan data izin, serta penyusunan laporan kehadiran. Data presensi tersebut dapat dimanfaatkan oleh pihak pengelola sebagai bahan pemantauan kedisiplinan dan evaluasi kehadiran pegawai. Oleh karena itu, pengelolaan presensi perlu dilakukan secara teratur agar data yang dihasilkan dapat digunakan sebagai informasi yang akurat dalam kegiatan administrasi kepegawaian (Lediwara et al., 2025).

Seiring perkembangan teknologi informasi, proses pencatatan kehadiran dapat dilakukan melalui sistem presensi digital berbasis web maupun perangkat mobile. Sistem tersebut dapat dilengkapi dengan fitur verifikasi wajah dan geolocation untuk membantu memastikan identitas serta lokasi pegawai ketika melakukan presensi. Penelitian Lediwara et al. (2025) menunjukkan bahwa penerapan teknologi face recognition dan geolocation pada sistem presensi digital dapat membantu mengurangi potensi kecurangan, meningkatkan akurasi pencatatan, serta mempercepat proses rekapitulasi data kehadiran. Dengan demikian, penggunaan sistem presensi digital dapat mendukung pengelolaan kehadiran pegawai menjadi lebih efektif dan terstruktur (Lediwara et al., 2025).

## 3.3 Metode Waterfall

Menurut Sommerville dalam (Vira Adi Kurniyanti, 2022), model Waterfall merupakan model pengembangan perangkat lunak yang membagi proses pengembangan ke dalam beberapa tahapan yang dilakukan secara berurutan. Model ini termasuk pendekatan plan-driven, yaitu proses pengembangan yang direncanakan dan dijadwalkan terlebih dahulu sebelum pembangunan perangkat lunak dimulai. Setiap tahapan menghasilkan dasar bagi pelaksanaan tahapan berikutnya.

![Model Waterfall (Sommerville)](assets/waterfall-sommerville.jpg)

*Sumber: Ian Sommerville*

Berdasarkan Gambar, model Waterfall terdiri dari beberapa tahapan utama yang saling berurutan, yaitu:

1.  **Analisis Kebutuhan *(Requirement Definition) ***

Tahap *requirements definition* merupakan proses untuk mengidentifikasi dan menentukan kebutuhan sistem. Pada tahap ini dilakukan pengumpulan informasi mengenai layanan, batasan, tujuan, serta kebutuhan pengguna yang akan menjadi dasar dalam pengembangan sistem (Vira Adi Kurniyanti, 2022).

2.  **Desain Sistem *(System and Software Design)***

Tahap perancangan dilakukan dengan menentukan kebutuhan sistem yang akan diterapkan pada perangkat keras maupun perangkat lunak. Pada tahap ini juga ditentukan arsitektur sistem serta komponen dan hubungan antarbagian perangkat lunak yang akan dikembangkan (Vira Adi Kurniyanti, 2022).

3.  **Implementasi *(Implementation and Unit Testing)***

Pada tahap ini rancangan perangkat lunak diterapkan ke dalam bentuk program atau unit program. Setiap unit kemudian diuji untuk memastikan bahwa fungsi yang dibuat telah sesuai dengan spesifikasi yang telah ditentukan (Vira Adi Kurniyanti, 2022).

4.  **Pengujian Sistem (*Integration and System Testing)***

Tahap ini dilakukan dengan menggabungkan unit-unit program menjadi sebuah sistem yang utuh. Selanjutnya, sistem diuji secara keseluruhan untuk memastikan bahwa kebutuhan perangkat lunak telah terpenuhi sebelum sistem digunakan oleh pengguna (Vira Adi Kurniyanti, 2022).

5.  **Pemeliharaan dan Pengoprasian *(Operation and Maintenance)***

Tahap *operation and maintenance* merupakan tahap ketika sistem mulai dipasang dan digunakan dalam lingkungan sebenarnya. Pemeliharaan dilakukan untuk memperbaiki kesalahan yang belum ditemukan pada tahap sebelumnya, melakukan perbaikan terhadap bagian sistem, serta menyesuaikan layanan sistem apabila terdapat kebutuhan baru (Vira Adi Kurniyanti, 2022).

Secara umum, model *Waterfall* menempatkan setiap tahapan pengembangan secara berurutan. Meskipun demikian, dalam praktik pengembangan perangkat lunak dapat terjadi umpan balik dari satu tahap ke tahap sebelumnya apabila ditemukan permasalahan atau kebutuhan perubahan selama proses pengembangan (Vira Adi Kurniyanti, 2022).

## 3.4 Kerangka Kerja Laravel dan Bahasa Pemrograman PHP

PHP (*Hypertext Preprocessor*) merupakan bahasa pemrograman yang banyak digunakan dalam pengembangan aplikasi berbasis web dan bekerja pada sisi server (*server-side*). Kode PHP diproses oleh server untuk mengelola data serta menghasilkan halaman web yang kemudian dikirimkan kepada pengguna melalui browser. PHP juga dapat digunakan bersama dengan sistem basis data seperti MySQL untuk mendukung pengelolaan dan penyimpanan data dalam aplikasi web. Dalam pengembangannya, PHP dapat digunakan secara langsung (*native*) maupun dengan bantuan *framework* seperti Laravel untuk membuat proses pengembangan aplikasi menjadi lebih terstruktur dan efisien (Endra et al., 2022).

Laravel menyediakan fitur bawaan yang lengkap guna mempercepat dan mengamankan pengembangan aplikasi berskala perusahaan, antara lain:

1.  ***Routing dan Middleware*:** Pengaturan rute URL fleksibel yang dilengkapi dengan lapisan middleware untuk membatasi hak akses berdasarkan peran pengguna (role-based authorization) (Sinlae et al., 2024).

2.  ***Eloquent ORM (Object-Relational Mapping):*** Lapisan abstraksi basis data yang memetakan tabel basis data ke dalam kelas model PHP, memudahkan manipulasi data tanpa penulisan kueri SQL manual yang rentan terhadap SQL Injection. (Sinlae et al., 2024)

3.  ***Blade Templating Engine*:** Mesin templat yang cepat dan ringan untuk menyusun struktur antarmuka web dengan dukungan komponen modular, pewarisan tata letak, dan perlindungan otomatis terhadap serangan XSS. (Sinlae et al., 2024)

4.  ***Database Migrations*:** Sistem kendali versi basis data yang mendokumentasikan skema tabel secara deklaratif dan dapat dieksekusi secara konsisten di berbagai lingkungan kerja. (Sinlae et al., 2024)

## 3.5 Basis Data Relasional

Basis data relasional merupakan model penyimpanan data yang mengorganisasikan informasi ke dalam tabel-tabel yang saling berhubungan. Setiap tabel terdiri atas baris (*record*) dan kolom (*attribute*) yang digunakan untuk menyimpan informasi berdasarkan kategori tertentu. Hubungan antartabel dibentuk menggunakan *primary key* sebagai identitas unik suatu data dan *foreign key* sebagai penghubung dengan tabel lainnya. Penerapan model basis data relasional dapat membantu menjaga keteraturan, konsistensi, dan integritas data serta mengurangi terjadinya duplikasi informasi (Siregar et al., 2024).

MySQL merupakan salah satu sistem manajemen basis data relasional (*Relational Database Management System* atau RDBMS) yang digunakan untuk menyimpan, mengelola, dan mengakses data menggunakan bahasa SQL (*Structured Query Language*). MySQL memungkinkan pengembang membuat tabel, mengatur hubungan antartabel, serta melakukan operasi pengolahan data sesuai kebutuhan aplikasi. Penggunaan MySQL dalam pengembangan sistem informasi dapat mendukung pengelolaan data secara terstruktur dan membantu proses pengambilan informasi melalui perintah SQL (Siregar et al., 2024).

## 3.6 Unified Modeling Language (UML) dan Pemodelan Sistem

Unified Modeling Language (UML) merupakan bahasa pemodelan yang digunakan untuk menggambarkan, merancang, dan mendokumentasikan suatu sistem perangkat lunak secara visual. UML membantu pengembang memahami struktur sistem, alur aktivitas, serta hubungan antara pengguna dengan fungsi-fungsi yang tersedia. Penggunaan UML dalam perancangan sistem dapat mempermudah proses analisis kebutuhan dan komunikasi antara pihak yang terlibat dalam pengembangan perangkat lunak (M. Rhifky Wayahdi, 2023).

Dalam perancangan sistem informasi, UML menyediakan berbagai jenis diagram yang memiliki fungsi berbeda sesuai dengan aspek sistem yang ingin digambarkan. Diagram yang digunakan dalam perancangan ini meliputi:

1.  Use Case Diagram: Menggambarkan hubungan dan interaksi antara aktor atau pengguna dengan fungsi-fungsi yang disediakan oleh sistem. Diagram ini digunakan untuk menjelaskan kebutuhan fungsional berdasarkan sudut pandang pengguna.

2.  Activity Diagram: Menggambarkan alur aktivitas atau proses kerja dalam sistem, mulai dari aktivitas awal hingga aktivitas berakhir. Diagram ini juga dapat menunjukkan urutan proses dan percabangan berdasarkan kondisi tertentu.

3.  Class Diagram: Menggambarkan struktur sistem berdasarkan kelas-kelas yang digunakan, termasuk atribut, operasi atau metode, serta hubungan antar kelas. Diagram ini membantu menjelaskan rancangan struktur sistem yang dikembangkan.

4.  Robustness Diagram: Menggambarkan hubungan antara aktor, objek antarmuka (boundary), objek pengendali (control), dan objek data (entity) dalam suatu skenario proses. Diagram ini digunakan untuk menjembatani analisis kebutuhan dengan perancangan sistem yang lebih terperinci.

# BAB IV PELAKSANAAN DAN PRODUK MAGANG

## 4.1 Proses Pelaksanaan Magang

Pelaksanaan kegiatan magang di Dinas Kearsipan dan Perpustakaan Daerah Kabupaten Subang berjalan selama kurun waktu 17 minggu, dimulai sejak tanggal 14 September 2026 hingga 09 Januari 2027. Dalam pelaksanaannya, mahasiswa mengintegrasikan penugasan rutin instansi dengan pengerjaan project rekayasa perangkat lunak sistem absensi.

Secara berkala, mahasiswa menjalani proses bimbingan dan monitoring evaluasi bersama:

1.  Pembimbing Lapangan (Hani Susan Deffiani, S.sos., M.AP): Mendiskusikan kesesuaian sistem dengan alur birokrasi, penyesuaian aturan jam kerja pegawai P3K (masuk pukul 08.00 WIB dan pulang pukul 15.30 WIB), penentuan batas radius kantor, serta kebijakan kehadiran untuk tugas lapangan/dinas luar. Bimbingan dilakukan setiap minggu di lingkungan kerja Bagian Pengawasan dan Arsip.

2.  Narasumber Teknis Kepegawaian (Bapak Agus Supriadi, S.AP., M.M.): Memberikan penjelasan komprehensif terkait struktur data pegawai P3K, formulir absensi manual yang selama ini digunakan, dan permasalahan manipulasi tanda tangan kehadiran.

3.  Dosen Pembimbing (Bapak Rakhmayudhi, M.Kom.): Memberikan bimbingan penulisan laporan akademik magang secara bertahap.

## 4.2 Metode Pengumpulan Data

Untuk memastikan bahwa sistem yang dibangun benar-benar menyelesaikan permasalahan nyata di lapangan, metode pengumpulan data primer yang digunakan adalah sebagai berikut:

1.  **Observasi**

Pengumpulan data dilakukan melalui observasi langsung di lingkungan kerja Dinas Kearsipan dan Perpustakaan Daerah Kabupaten Subang, khususnya pada Bagian Pengawasan dan Arsip. Observasi difokuskan pada pengamatan alur pencatatan presensi fisik harian pegawai P3K yang masih menggunakan lembaran kertas, interaksi pegawai saat melakukan presensi masuk dan pulang, kendala antrean atau keterlambatan tanda tangan, serta proses rekapitulasi data kehadiran bulanan oleh staf kepegawaian.

2.  **Wawancara**

Pengumpulan data dilakukan melalui wawancara bersama Bapak Agus Supriadi, S.AP., M.M. pada hari Rabu, 22 Oktober 2026 pukul 09.20 WIB bertempat di kantor DISARPUS Kabupaten Subang. Wawancara ini menggali informasi mendalam mengenai kendala operasional absensi manual, potensi celah kecurangan kehadiran (seperti titip tanda tangan atau ketidaksesuaian waktu kehadiran), kebutuhan alur verifikasi posisi geografis (geofencing), validasi swafoto langsung (live selfie), penanganan presensi tugas luar lapangan, serta mekanisme persetujuan permohonan izin atau sakit.

## 4.3 Analisis Sistem yang Berjalan di Tempat Magang

Sistem pencatatan kehadiran pegawai P3K yang saat ini berjalan di Dinas Kearsipan dan Perpustakaan Kabupaten Subang masih bersifat konvensional dan manual dengan alur sebagai berikut:

1.  Setiap pagi hari kerja, pegawai P3K yang tiba di kantor mendatangi bagian kepegawaian untuk mengambil lembar berkas absensi fisik.

2.  Pegawai mencari baris data namanya, kemudian menuliskan jam kedatangan secara manual dan membubuhkan tanda tangan fisik.

3.  Pada sore hari menjelang kepulangan kantor, pegawai kembali mendatangi lembar berkas absensi untuk menuliskan jam pulang dan membubuhkan tanda tangan kedua.

4.  Jika pegawai berhalangan hadir karena sakit atau izin dinas, pegawai menyampaikan surat izin tertulis atau pemberitahuan lisan/pesan singkat yang rawan hilang dan tidak terdata rapi.

5.  Pada akhir bulan, petugas kepegawaian mengumpulkan seluruh lembaran absensi fisik dari berbagai bidang/divisi, merekap dan menghitung jumlah hari kehadiran, keterlambatan, dan izin secara manual, kemudian mengetik ulang data rekapitulasi ke dalam lembar kerja Excel untuk dilaporkan kepada Kepala Dinas.

![BPMN Sistem Presensi yang Berjalan](assets/bpmn-sistem-berjalan.png)

***Gambar 4.1 BPMN Sistem Presensi yang Berjalan***

Kelemahan dan Kendala Sistem Manual:

1.  **Rentan Manipulasi Kehadiran:** Ketiadaan verifikasi visual dan spasial memungkinkan pegawai melakukan manipulasi jam hadir (titip absen atau menandatangani lalu meninggalkan kantor).

2.  **Inefisiensi Waktu dan Tenaga:** Petugas kepegawaian membutuhkan waktu berhari-hari pada akhir bulan hanya untuk merekapitulasi, menghitung, dan memverifikasi lembaran kertas absensi secara manual.

3.  **Risiko Kerusakan dan Kehilangan Arsip:** Berkas kertas absensi rentan rusak, tercecer, terkena tumpahan cairan, atau hilang dalam proses pengarsipan.

4.  **Ketiadaan Pemantauan Waktu Nyata (Real-Time):** Pimpinan instansi tidak dapat memantau secara langsung siapa saja pegawai yang hadir, terlambat, atau tidak masuk pada jam operasional kerja hari berjalan.

## 4.4 Analisis dan Desain Sistem yang Dihasilkan

### 4.4.1 Analisis Kebutuhan Fungsional

Berdasarkan hasil analisis terhadap kebutuhan instansi dan implementasi aktual kode program, kebutuhan fungsional sistem dibagi berdasarkan dua peran pengguna.

| **Kode** | **Kebutuhan Fungsional**               | **Aktor**      | **Deskripsi**                                                                                                                                                                       |
|----------|----------------------------------------|----------------|-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------|
| SRS-001  | Autentikasi Pengguna                   | Admin, Pegawai | Melakukan login dan logout akun menggunakan kredensial terenkripsi dengan pembagian hak akses sesuai peran (Admin & Pegawai).                                                       |
| SRS-002  | Dashboard                              | Admin, Pegawai | Menampilkan ringkasan statistik: rekap global kepegawaian & kehadiran harian untuk Admin, serta status presensi hari berjalan & rekap bulanan pribadi untuk Pegawai.                |
| SRS-003  | Kelola Data Pegawai & Unit Kerja       | Admin          | Mengelola data master pegawai PPPK (tambah, ubah, hapus, status aktif) serta data unit kerja termasuk penetapan unit dinas lapangan.                                                |
| SRS-004  | Kelola Jam Kerja                       | Admin          | Mengatur jadwal jam kerja/pulang, toleransi keterlambatan, hari kerja aktif, serta koordinat lokasi kantor dan radius toleransi presensi (*geofencing*).                            |
| SRS-005  | Presensi Harian                        | Pegawai        | Melakukan presensi masuk (*check-in*) dan presensi pulang (*check-out*) dengan validasi geolokasi GPS, pengambilan swafoto langsung (*selfie*), serta pemilihan unit kerja terkait. |
| SRS-006  | Riwayat Presensi                       | Pegawai        | Melihat riwayat presensi pribadi (waktu, koordinat/peta, foto *selfie*)                                                                                                             |
| SRS-007  | Kelola Pengajuan (Izin / Sakit / Cuti) | Pegawai, Admin | Pegawai mengajukan permohonan izin/sakit/cuti disertai tanggal, alasan, dan berkas bukti; Admin memverifikasi serta menyetujui atau menolak pengajuan.                              |
| SRS-008  | Kelola Presensi                        | Admin          | Melihat presensi harian (status, jam, foto, jarak kantor) dan memvisualisasikan sebaran posisi presensi pegawai secara langsung pada peta digital interaktif.                       |
| SRS-009  | Laporan Presensi                       | Admin          | Menyaring riwayat presensi berdasarkan rentang tanggal, unit kerja, atau pegawai, serta mengunduh/mengekspor laporan dalam format PDF dan Excel.                                    |

### 4.4.2 Analisis Kebutuhan Non Fungsional

| **Kode** | **Fungsi**  | **Deskripsi Spesifikasi Kebutuhan**                                                                                                                               |
|----------|-------------|-------------------------------------------------------------------------------------------------------------------------------------------------------------------|
| NFR-001  | Performance | Sistem mampu memproses perhitungan jarak pencatatan presensi dengan waktu respons cepat.                                                                          |
| NFR-002  | Security    | Sistem menerapkan verifikasi token CSRF pada setiap permintaan yang mengubah data, pembatasan hak akses berdasarkan peran pengguna, serta enkripsi kata sandi.    |
| NFR-003  | Realibillty | Sistem harus mampu menjalankan proses absensi ketika diakses.                                                                                                     |
| NFR-004  | Usability   | Sistem harus mampu mudah digunakan (usability) oleh pegawai. Sistem dirancang dengan antarmuka responsif agar mudah digunakan melalui smartphone maupun komputer. |

### 4.4.2 Pemodelan UML (Use Case, Activity, dan Class Diagram)

**A. Use Case Diagram:** Use Case Diagram memetakan interaksi fungsionalitas antara dua aktor utama (Administrator dan Pegawai PPPK)

![Use Case Diagram Sistem Informasi Absensi Pegawai P3K](assets/use-case-diagram.svg)

***Gambar 4.6 Use Case Diagram Sistem Informasi Absensi Pegawai P3K***

**B. Activity Diagram:** Activity Diagram memodelkan alur kerja detail pada proses check-in pegawai dengan validasi geofencing serta alur verifikasi pengajuan izin oleh administrator.

> **<tr class="header">** *(placeholder teks pada laporan asli; belum berupa gambar)*
>
> <th>[ ACTIVITY DIAGRAM ]  
> Pegawai: Buka Menu -> Izinkan GPS & Kamera -> Pilih Unit Kerja -> Ambil Selfie -> Submit Form.  
> Sistem: Validasi Input -> Hitung Haversine -> Tentukan Status -> Simpan Foto ke Storage -> Insert Record Presensi -> Catat Audit Log -> Tampilkan Berhasil.  

***Gambar 4.7 Activity Diagram Check-In Presensi dengan Validasi Geofencing***

> **<tr class="header">** *(placeholder teks pada laporan asli; belum berupa gambar)*
>
> <th>[ ACTIVITY DIAGRAM ]  
> Admin: Buka Menu Pengajuan -> Pilih Pengajuan Pending -> Telaah Surat Bukti -> Keputusan (Setujui / Tolak).  
> Sistem: Jika Disetujui -> Update APPROVED & Sinkronisasi Presensi. Jika Ditolak -> Simpan Alasan Penolakan & Update REJECTED.  

***Gambar 4.8 Activity Diagram Verifikasi Pengajuan Izin oleh Administrator***

**C. Class Diagram:** Class Diagram menggambarkan rancangan kelas entitas Model Eloquent dan relasi antar-tabel dalam arsitektur basis data relasional.

> **<tr class="header">** *(placeholder teks pada laporan asli; belum berupa gambar)*
>
> <th>[ CLASS DIAGRAM SISTEM INFORMASI ABSENSI ]  
> Kelas Model: User (1..1) Employee (1..*) Attendance (1..*) AttendanceLocation  
> Unit (1..*) Employee, Unit (1..0..1) OfficeLocation, Unit (1..*) Attendance  
> Employee (1..*) LeaveRequest, User (1..*) LeaveRequest (Approver), User (1..*) AuditLog  

***Gambar 4.9 Class Diagram Sistem Informasi Absensi Pegawai P3K***

### 4.4.3 Rancangan Basis Data

Rancangan basis data relasional disusun untuk menjamin normalisasi, keutuhan referensial, serta performa kueri yang optimal. Rincian struktur tabel disajikan dalam tabel-tabel berikut:

**Tabel 4.3 Struktur Tabel `users`**

| **Nama Kolom**              | **Tipe Data**                 | **Keterangan**                              |
|-----------------------------|-------------------------------|---------------------------------------------|
| **id**                      | BIGINT UNSIGNED (PK, AI)      | Kunci utama identitas akun pengguna.        |
| **name**                    | VARCHAR(255)                  | Nama akun pengguna.                         |
| **email**                   | VARCHAR(255) (UNIQUE)         | Alamat surel untuk login pengguna.          |
| **email_verified_at**       | TIMESTAMP (NULL)              | Waktu verifikasi email.                     |
| **password**                | VARCHAR(255)                  | Kata sandi akun yang di-hash dengan Bcrypt. |
| **role**                    | VARCHAR(255) (DEFAULT 'pppk') | Peran hak akses akun ('admin' atau 'pppk'). |
| **remember_token**          | VARCHAR(100) (NULL)           | Token sesi persisten login pengguna.        |
| **created_at / updated_at** | TIMESTAMP (NULL)              | Jejak waktu pembuatan dan pembaruan data.   |

**Tabel 4.4 Struktur Tabel `employees`**

| **Nama Kolom**              | **Tipe Data**            | **Keterangan**                                             |
|-----------------------------|--------------------------|------------------------------------------------------------|
| **id**                      | BIGINT UNSIGNED (PK, AI) | Kunci utama identitas pegawai.                             |
| **user_id**                 | BIGINT UNSIGNED (FK)     | Relasi kunci asing ke tabel users.id (onDelete: cascade).  |
| **unit_id**                 | BIGINT UNSIGNED (FK)     | Relasi kunci asing ke tabel units.id (onDelete: restrict). |
| **nip**                     | VARCHAR(255) (UNIQUE)    | Nomor Induk Pegawai P3K resmi.                             |
| **nama**                    | VARCHAR(255)             | Nama lengkap pegawai beserta gelar.                        |
| **jabatan**                 | VARCHAR(255)             | Nama jabatan fungsional/penugasan.                         |
| **nomor_telepon**           | VARCHAR(255) (NULL)      | Nomor kontak telepon/WhatsApp pegawai.                     |
| **alamat**                  | TEXT (NULL)              | Alamat domisili tempat tinggal pegawai.                    |
| **status**                  | BOOLEAN (DEFAULT 1)      | Status kepegawaian (1: Aktif, 0: Nonaktif).                |
| **created_at / updated_at** | TIMESTAMP (NULL)         | Waktu pencatatan rekaman data pegawai.                     |

**Tabel 4.5 Struktur Tabel `units`**

| **Nama Kolom**              | **Tipe Data**            | **Keterangan**                                                |
|-----------------------------|--------------------------|---------------------------------------------------------------|
| **id**                      | BIGINT UNSIGNED (PK, AI) | Kunci utama identitas unit kerja.                             |
| **nama**                    | VARCHAR(255)             | Nama bidang/unit (contoh: Bagian Pengawasan dan Arsip).       |
| **kode**                    | VARCHAR(255) (UNIQUE)    | Kode identifikasi unik unit kerja.                            |
| **keterangan**              | TEXT (NULL)              | Uraian tugas atau keterangan unit kerja.                      |
| **status**                  | BOOLEAN (DEFAULT 1)      | Status operasional unit (1: Aktif, 0: Nonaktif).              |
| **is_dinas_lapangan**       | BOOLEAN (DEFAULT 0)      | Bendera penanda unit presensi khusus lapangan (Sharelok GPS). |
| **created_at / updated_at** | TIMESTAMP (NULL)         | Waktu pencatatan data unit.                                   |

**Tabel 4.6 Struktur Tabel `office_locations`**

| **Nama Kolom**              | **Tipe Data**            | **Keterangan**                                                |
|-----------------------------|--------------------------|---------------------------------------------------------------|
| **id**                      | BIGINT UNSIGNED (PK, AI) | Kunci utama lokasi kantor.                                    |
| **unit_id**                 | BIGINT UNSIGNED (FK)     | Relasi kunci asing ke tabel units.id (onDelete: cascade).     |
| **nama**                    | VARCHAR(255)             | Nama sebutan lokasi (contoh: Kantor Utama DISARPUS).          |
| **latitude**                | DECIMAL(10, 8)           | Koordinat garis lintang titik pusat kantor (-6.5772).         |
| **longitude**               | DECIMAL(11, 8)           | Koordinat garis bujur titik pusat kantor (107.7554).          |
| **radius_meter**            | INT                      | Radius jangkauan toleransi presensi dalam meter (misal: 100). |
| **status**                  | BOOLEAN (DEFAULT 1)      | Status keaktifan koordinat kantor.                            |
| **created_at / updated_at** | TIMESTAMP (NULL)         | Waktu pencatatan rekaman koordinat.                           |

**Tabel 4.7 Struktur Tabel `work_schedules`**

| **Nama Kolom**              | **Tipe Data**            | **Keterangan**                                        |
|-----------------------------|--------------------------|-------------------------------------------------------|
| **id**                      | BIGINT UNSIGNED (PK, AI) | Kunci utama aturan jadwal kerja.                      |
| **nama**                    | VARCHAR(255)             | Nama jadwal (contoh: Jam Kerja Reguler Dinas).        |
| **jam_masuk**               | TIME                     | Waktu ketentuan masuk dinas (pukul 08:00:00).         |
| **jam_pulang**              | TIME                     | Waktu ketentuan kepulangan dinas (pukul 15:30:00).    |
| **toleransi_terlambat**     | INT (DEFAULT 15)         | Batas toleransi keterlambatan dalam satuan menit.     |
| **status**                  | BOOLEAN (DEFAULT 1)      | Status aktif jadwal kerja.                            |
| **senin s.d. minggu**       | BOOLEAN (DEFAULT 1/0)    | Flag hari aktif keberlakuan jadwal (Senin-Jumat = 1). |
| **created_at / updated_at** | TIMESTAMP (NULL)         | Waktu pencatatan data jadwal.                         |

**Tabel 4.8 Struktur Tabel `attendances`**

| **Nama Kolom**                   | **Tipe Data**              | **Keterangan**                                                   |
|----------------------------------|----------------------------|------------------------------------------------------------------|
| **id**                           | BIGINT UNSIGNED (PK, AI)   | Kunci utama rekaman presensi.                                    |
| **employee_id**                  | BIGINT UNSIGNED (FK)       | Relasi ke employees.id (onDelete: cascade).                      |
| **unit_id**                      | BIGINT UNSIGNED (FK, NULL) | Relasi ke units.id yang dipilih saat presensi.                   |
| **tanggal**                      | DATE                       | Tanggal pelaksanaan presensi.                                    |
| **jam_masuk / jam_pulang**       | TIME (NULL)                | Jam pencatatan waktu check-in dan check-out.                     |
| **latitude_masuk / lon_masuk**   | DECIMAL (NULL)             | Titik koordinat posisi check-in.                                 |
| **accuracy_masuk / dist_masuk**  | DECIMAL (NULL)             | Akurasi GPS dan jarak terhitung ke kantor saat check-in.         |
| **selfie_masuk / selfie_pulang** | VARCHAR(255) (NULL)        | Jalur berkas foto selfie masuk dan pulang di direktori storage.  |
| **status**                       | ENUM                       | 'hadir', 'terlambat', 'izin', 'sakit', 'dinas', 'cuti', 'alpha'. |
| **keterangan**                   | TEXT (NULL)                | Catatan rincian status kehadiran.                                |
| **ip_address / user_agent**      | VARCHAR/TEXT (NULL)        | Identitas IP dan informasi perangkat.                            |
| **created_at / updated_at**      | TIMESTAMP (NULL)           | Waktu rekaman dibuat dan diperbarui.                             |

**Tabel 4.9 Struktur Tabel `attendance_locations`**

| **Nama Kolom**           | **Tipe Data**            | **Keterangan**                                |
|--------------------------|--------------------------|-----------------------------------------------|
| **id**                   | BIGINT UNSIGNED (PK, AI) | Kunci utama rekaman jejak lokasi.             |
| **attendance_id**        | BIGINT UNSIGNED (FK)     | Relasi ke attendances.id (onDelete: cascade). |
| **latitude / longitude** | DECIMAL(10,8) / (11,8)   | Garis lintang dan bujur posisi terekam.       |
| **accuracy**             | DECIMAL(8, 2) (NULL)     | Tingkat akurasi GPS dalam meter.              |
| **recorded_at**          | TIMESTAMP                | Waktu pencatatan jejak koordinat.             |

**Tabel 4.10 Struktur Tabel `leave_requests`**

| **Nama Kolom**                | **Tipe Data**                            | **Keterangan**                                     |
|-------------------------------|------------------------------------------|----------------------------------------------------|
| **id**                        | BIGINT UNSIGNED (PK, AI)                 | Kunci utama permohonan izin.                       |
| **employee_id**               | BIGINT UNSIGNED (FK)                     | Relasi ke employees.id (onDelete: cascade).        |
| **jenis**                     | ENUM ('izin', 'sakit', 'cuti')           | Kategori jenis ketidakhadiran yang diajukan.       |
| **tanggal_mulai / selesai**   | DATE                                     | Rentang tanggal berlakunya permohonan izin.        |
| **alasan / surat_pendukung**  | TEXT / VARCHAR                           | Alasan izin dan jalur berkas lampiran surat bukti. |
| **status**                    | ENUM ('pending', 'approved', 'rejected') | Status persetujuan pengajuan dispensasi.           |
| **approved_by / approved_at** | BIGINT (FK) / TIMESTAMP                  | Pejabat/Admin pemverifikasi dan waktu keputusan.   |
| **rejection_reason**          | TEXT (NULL)                              | Catatan alasan apabila permohonan ditolak.         |

**Tabel 4.11 Struktur Tabel `audit_logs`**

| **Nama Kolom**              | **Tipe Data**              | **Keterangan**                                            |
|-----------------------------|----------------------------|-----------------------------------------------------------|
| **id**                      | BIGINT UNSIGNED (PK, AI)   | Kunci utama jejak audit.                                  |
| **user_id**                 | BIGINT UNSIGNED (FK, NULL) | Pengguna yang melakukan aksi eksekusi.                    |
| **event**                   | VARCHAR(255)               | Jenis aksi ('check_in', 'check_out', 'attendance_reset'). |
| **auditable_type / id**     | VARCHAR / BIGINT           | Model dan ID dari data yang dimanipulasi.                 |
| **old_values / new_values** | JSON (NULL)                | Perubahan data sebelum dan sesudah aksi dieksekusi.       |
| **ip_address / user_agent** | VARCHAR(45) / TEXT         | Identitas alamat IP dan perangkat pelaksana aksi.         |
| **created_at / updated_at** | TIMESTAMP (NULL)           | Waktu eksekusi aksi audit.                                |

### 4.4.4 Desain Antarmuka Sistem

Desain antarmuka dirancang dengan mengedepankan kemudahan pengguna (user-friendly), tata letak intuitif, serta responsivitas tinggi di berbagai perangkat:

> **<tr class="header">** *(placeholder teks pada laporan asli; belum berupa gambar)*
>
> <th>[ TAMPILAN MOCKUP ANTARMUKA ]  
> Formulir login bersih terpusat dengan logo DISARPUS Kab. Subang, field input email, password dengan ikon mata toggle visibilitas, checkbox Ingat Saya, dan tombol Masuk.  

***Gambar 4.10 Desain Halaman Login Sistem***

> **<tr class="header">** *(placeholder teks pada laporan asli; belum berupa gambar)*
>
> <th>[ TAMPILAN MOCKUP ANTARMUKA ]  
> Dashboard admin memuat ringkasan kartu metrik pegawai aktif, statistik kehadiran hari ini, grafik batang distribusi keterlambatan, tabel log presensi teranyar, toggle Dark/Light mode, dan bilah navigasi samping.  

***Gambar 4.11 Desain Dashboard Administrator***

> **<tr class="header">** *(placeholder teks pada laporan asli; belum berupa gambar)*
>
> <th>[ TAMPILAN MOCKUP ANTARMUKA ]  
> Tabel interaktif data presensi harian dengan avatar thumbnail foto selfie masuk & pulang, nama pegawai, NIP, status kehadiran berlabel warna, jarak meter ke kantor, dan tombol tinjau detail koordinat.  

***Gambar 4.12 Desain Antarmuka Monitoring Presensi Harian***

> **<tr class="header">** *(placeholder teks pada laporan asli; belum berupa gambar)*
>
> <th>[ TAMPILAN MOCKUP ANTARMUKA ]  
> Peta layar penuh Leaflet.js menampilkan titik lokasi setiap pegawai yang presensi hari ini. Marker dapat diklik untuk membuka popup info nama, waktu, status, dan foto selfie.  

***Gambar 4.13 Desain Antarmuka Monitoring GPS Interaktif***

> **<tr class="header">** *(placeholder teks pada laporan asli; belum berupa gambar)*
>
> <th>[ TAMPILAN MOCKUP ANTARMUKA ]  
> Formulir konfigurasi koordinat kantor dilengkapi peta pemilih titik koordinat interaktif (draggable pin) dan pengaturan radius geofence dalam satuan meter.  

***Gambar 4.14 Desain Antarmuka Manajemen Lokasi Kantor dan Geofencing***

> **<tr class="header">** *(placeholder teks pada laporan asli; belum berupa gambar)*
>
> <th>[ TAMPILAN MOCKUP ANTARMUKA ]  
> Tampilan mobile-first presensi: jam digital real-time, dropdown pemilihan unit kerja dinamis, peta mini posisi GPS pegawai, viewport live webcam selfie, tombol Check-In / Check-Out, serta tombol Reset Presensi Hari Ini.  

***Gambar 4.15 Desain Antarmuka Presensi Geolocation dan Kamera Live (Sisi PPPK)***

> **<tr class="header">** *(placeholder teks pada laporan asli; belum berupa gambar)*
>
> <th>[ TAMPILAN MOCKUP ANTARMUKA ]  
> Tabel riwayat kehadiran pribadi dengan filter bulan dan tahun, menampilkan rincian tanggal, jam masuk/pulang, foto selfie, status, dan catatan penugasan.  

***Gambar 4.16 Desain Antarmuka Riwayat Presensi Pegawai PPPK***

> **<tr class="header">** *(placeholder teks pada laporan asli; belum berupa gambar)*
>
> <th>[ TAMPILAN MOCKUP ANTARMUKA ]  
> Formulir pengajuan tidak hadir (izin/sakit/cuti) dengan input tanggal, textarea alasan, file upload surat bukti dokter/dinas, serta tabel riwayat status pengajuan (Pending/Approved/Rejected).  

***Gambar 4.17 Desain Antarmuka Pengajuan Izin / Sakit Pegawai PPPK***

## 4.5 Implementasi Sistem

### 4.5.1 Implementasi Basis Data

Implementasi basis data dilakukan pada lingkungan peladen lokal MySQL/MariaDB menggunakan mekanisme Database Migrations bawaan Laravel 12. Seluruh tabel disusun dengan relasi kunci asing yang ketat untuk menjamin keutuhan referensial (referential integrity).

Perintah eksekusi migrasi dijalankan melalui konsol terminal sebagai berikut:

```bash
php artisan migrate
```

Skema basis data fisik terbentuk secara berurutan meliputi 18 berkas migrasi, termasuk tabel users, units, employees, work_schedules, office_locations, attendances, attendance_locations, leave_requests, audit_logs, serta migrasi optimasi indeks komposit pada kolom employee_id, tanggal, dan status untuk mempercepat pemrosesan data rekapitulasi.

### 4.5.2 Implementasi Pemrograman

**1. Arsitektur MVC dan Rute Terproteksi:** Sistem diimplementasikan menggunakan pola arsitektur MVC (Model-View-Controller). Logika pengontrol dipisahkan ke dalam namespace `App\Http\Controllers\Admin\*` untuk modul administratif dan `App\Http\Controllers\Employee\*` untuk modul operasional presensi pegawai. Rute URL diamankan dengan middleware `role:admin` dan `role:pppk`.

**2. Implementasi Formula Haversine pada Sisi Peladen:** Perhitungan jarak antara titik koordinat GPS pegawai dengan titik pusat kantor dinas diimplementasikan di sisi peladen menggunakan fungsi formula Haversine untuk menjamin keakuratan dan mencegah manipulasi data di sisi browser:

```php
<tr class="header">
<th>private function calculateDistance(float $lat1, float $lon1, float $lat2, float $lon2): float
{
$earthRadius = 6371000; // Radius rata-rata bumi dalam meter
$latDiff = deg2rad($lat2 - $lat1);
$lonDiff = deg2rad($lon2 - $lon1);
$a = sin($latDiff / 2) * sin($latDiff / 2)
+ cos(deg2rad($lat1)) * cos(deg2rad($lat2))
* sin($lonDiff / 2) * sin($lonDiff / 2);
$c = 2 * atan2(sqrt($a), sqrt(1 - $a));
return $earthRadius * $c;
}
```

**3. Penentuan Status dan Penanganan Dinas Lapangan:** Pada proses check-in, sistem secara cerdas memeriksa apakah unit kerja memiliki flag is_dinas_lapangan = true. Jika ya, presensi otomatis berstatus 'dinas' (Sharelok GPS). Jika pegawai presensi di luar radius kantor unit reguler, status dicatat sebagai 'dinas' (luar radius). Jika di dalam radius namun melewati batas toleransi, status dicatat sebagai 'terlambat'. Jika memenuhi seluruh aturan, status dicatat sebagai 'hadir'.

**4. Implementasi Audit Trail Log Forensik:** Setiap aksi sensitif (check-in, check-out, reset absensi) otomatis terekam ke dalam tabel audit_logs lengkap dengan data lama, data baru, alamat IP, dan user agent perangkat.

### 4.5.3 Implementasi Antarmuka Sistem

**1. Kamera Live Selfie:** Pengambilan swafoto memanfaatkan navigator.mediaDevices.getUserMedia yang diproyeksikan ke elemen video dan ditangkap ke elemen canvas untuk menghasilkan file Blob gambar JPEG secara aman.

**2. Peta Geofencing Leaflet.js:** Peta interaktif Leaflet.js menampilkan titik kantor, lingkaran radius toleransi geofence, serta marker posisi GPS pegawai yang terbarui secara asinkron.

**3. Ekspor Laporan PDF dan Excel:** Modul pelaporan memanfaatkan barryvdh/laravel-dompdf untuk menghasilkan dokumen rekapitulasi kehadiran resmi siap cetak berformat PDF dan file spreadsheet Excel untuk pelaporan instansi.

**Tabel 4.12 Rencana Pengujian Black Box Testing**

| **Skenario Pengujian**         | **Aktivitas Uji / Masukan**                                    | **Hasil yang Diharapkan**                                                       | **Status** |
|--------------------------------|----------------------------------------------------------------|---------------------------------------------------------------------------------|------------|
| **Login Admin & Pegawai**      | Input email dan kata sandi yang valid / salah.                 | Sistem berhasil login sesuai role jika benar, dan menampilkan error jika salah. | **Valid**  |
| **Presensi Dalam Radius**      | Check-in pada jarak \<= 100 meter dari kantor.                 | Sistem mencatat presensi dengan status 'hadir' atau 'terlambat'.                | **Valid**  |
| **Presensi Luar Radius**       | Check-in pada jarak \> 100 meter dari kantor unit reguler.     | Sistem menandai status sebagai di luar radius kantor / 'dinas luar'.            | **Valid**  |
| **Presensi Unit Lapangan**     | Check-in dengan memilih unit yang berstatus dinas lapangan.    | Sistem otomatis menetapkan status 'dinas' (Sharelok GPS).                       | **Valid**  |
| **Pengambilan Selfie**         | Menekan tombol ambil foto saat check-in.                       | Kamera mengambil gambar wajah dan mengirimkannya ke storage server.             | **Valid**  |
| **Pengajuan Izin / Cuti**      | Mengisi formulir izin dan mengunggah dokumen surat dokter.     | Pengajuan tersimpan dengan status 'pending' menunggu telaah admin.              | **Valid**  |
| **Verifikasi Izin oleh Admin** | Admin mengklik tombol setujui atau tolak izin.                 | Status permohonan terbarui dan sinkron dengan rekap presensi.                   | **Valid**  |
| **Ekspor Rekap Laporan**       | Memilih rentang tanggal dan mengklik tombol Cetak PDF / Excel. | Dokumen PDF dan file Excel berhasil diunduh dengan data presisi.                | **Valid**  |

# BAB V PENUTUP

## 5.1 Simpulan

Berdasarkan seluruh rangkaian pelaksanaan kegiatan magang MBKM serta perancangan dan pembangunan sistem yang telah diselesaikan pada Dinas Kearsipan dan Perpustakaan Daerah Kabupaten Subang, dapat diambil kesimpulan sebagai berikut:

1.  Sistem pencatatan presensi pegawai P3K yang sebelumnya berjalan secara manual berbasis lembaran berkas kertas memiliki kelemahan signifikan, antara lain inefisiensi waktu saat rekapitulasi data bulanan, risiko kehilangan atau kerusakan arsip kertas, serta rentan terhadap manipulasi kehadiran karena tidak adanya verifikasi spasial dan visual.

2.  Telah berhasil dirancang dan dibangun Sistem Informasi Absensi Pegawai P3K Pada Dinas Kearsipan dan Perpustakaan Daerah Kabupaten Subang berbasis web dengan kerangka kerja Laravel 12 dan basis data MySQL. Sistem ini mengintegrasikan validasi lokasi geografis (geofencing) berbasis algoritma Haversine Formula dan verifikasi foto wajah (live selfie capture) untuk memastikan kehadiran pegawai secara akurat dan objektif.

3.  Sistem menyediakan fungsionalitas manajemen kepegawaian yang komprehensif, mencakup modul presensi fleksibel untuk tugas lapangan (sharelok GPS), manajemen jadwal kerja dan lokasi kantor, modul pengajuan dan verifikasi permohonan izin/sakit/cuti, pemantauan sebaran pegawai melalui peta digital interaktif Leaflet.js, pencatatan jejak audit forensik (Audit Trail Log), serta otomatisasi pencetakan rekapitulasi laporan presensi dalam format PDF dan Excel.

## 5.2 Saran

Untuk pengembangan dan penyempurnaan sistem informasi presensi ini di masa yang akan datang, penulis menyampaikan beberapa saran sebagai berikut:

**1. Bagi Instansi (DISARPUS Kab. Subang):** Disarankan untuk segera melakukan sosialisasi operasional dan uji coba bertahap (pilot project) kepada seluruh pegawai P3K guna membiasakan penggunaan presensi digital sebelum diberlakukan penuh, serta melakukan evaluasi berkala terhadap kekuatan sinyal internet dan akurasi GPS indoor di area gedung depo arsip dan perpustakaan.

**2. Bagi Pengembangan Sistem Selanjutnya:** Mengembangkan teknologi pengenalan wajah cerdas (Face Recognition berbasis AI / TensorFlow.js) pada modul kamera untuk verifikasi biometrik otomatis dan anti-spoofing; menambahkan notifikasi pengingat presensi otomatis via WhatsApp Gateway API / Web Push; serta membangun RESTful API untuk integrasi langsung ke Sistem Informasi Kepegawaian Daerah (SIMPEG) Pemkab Subang.

# DAFTAR PUSTAKA

Adham, M. F. (2024). *Analisis Implementasi Sistem Informasi : Studi Literatur*. *5*(1), 264–275.

Akuntabilitas, T. D. (2024). *Peran Sistem Informasi Manajemen Dalam Meningkatkan*. *30*, 97–110.

Endra, R. Y., Aprilinda, Y., Dharmawan, Y. Y., & Ramadhan, W. (2022). *Analisis Perbandingan Bahasa Pemrograman PHP Laravel dengan PHP Native pada Pengembangan Website*. *8*(200), 48–55.

Lediwara, N., Bimorogo, S. D., Heikmakhtiar, A. K., & Reychan, A. (2025). *Pengembangan Sistem Presensi Digital Berbasis Face Recognition dan Geolocation untuk Meningkatkan Efisiensi Kehadiran Pegawai*. 277–286. https://doi.org/10.33364/algoritma/v.22-2.2518

M. Rhifky Wayahdi, F. R. (2023). *Pemodelan Sistem Penerimaan Anggota Baru dengan Unified Modeling Language ( UML ) ( Studi Kasus : Programmer Association of Battuta )*. *12*, 1514–1521.

Sinlae, F., Irwanda, E., Maulana, Z., & Syahputra, V. E. (2024). *Penggunaan Framework Laravel dalam Membangun Aplikasi Website Berbasis PHP*. *2*(2), 119–132.

Siregar, U. K., Sitakar, T. A., Haramain, S., Nur, Z., & Lubis, S. (2024). *Pengembangan database Management system menggunakan My SQL*. *1*(1), 8–12.

Vira Adi Kurniyanti, D. M. (2022). PERBANDINGAN MODEL WATERFALL DENGAN PROTOTYPE PADA PENGEMBANGAN SYSTEM INFORMASI BERBASIS WEBSITE. *JURNAL SYNTAX FUSION*, *2*(08).

# LAMPIRAN

## Lampiran 1: Logbook Aktivitas Harian Mahasiswa (Form MG-05)

Logbook aktivitas harian mahasiswa mencatat seluruh agenda kegiatan harian selama 17 minggu pelaksanaan magang MBKM, diverifikasi dan diparaf oleh Pembimbing Lapangan Hani Susan Deffiani, S.sos., M.AP.

## Lampiran 2: Lembar Penilaian Pembimbing Lapangan (Form MG-08)

Lembar evaluasi capaian kompetensi, kedisiplinan, integritas, dan penguasaan teknis mahasiswa selama magang yang diisi dan ditandatangani serta dicap stempel dinas.

## Lampiran 3: Surat Pengantar dan Berkas Kontrak Magang (Form MG-02 / MG-04)

Salinan Surat Pengantar Magang dari Fakultas Ilmu Komputer Universitas Subang serta Surat Keputusan Penerimaan dan Perjanjian Magang di DISARPUS Kab. Subang.

## Lampiran 4: Dokumentasi Kegiatan Magang dan Bimbingan

Dokumentasi pelaksanaan kegiatan magang meliputi:  
1. Foto 1: Suasana Pelaksanaan Magang dan Pengamatan Sistem Presensi Manual di Lingkungan Dinas Kearsipan dan Perpustakaan Daerah Kabupaten Subang.

2\. Foto 2: Kegiatan Wawancara Analisis Kebutuhan Sistem bersama Bapak Agus Supriadi, S.AP., M.M. pada tanggal 22 Oktober 2026.  
3. Foto 3: Kegiatan Bimbingan Teknis dan Konsultasi Alur Sistem bersama Pembimbing Lapangan Hani Susan Deffiani, S.sos., M.AP.  
4. Foto 4: Kegiatan Bimbingan Akademik dan Monitoring Laporan bersama Dosen Pembimbing Bapak Rakhmayudhi, M.Kom.

5\. Tangkapan Layar Antarmuka Aplikasi: Halaman Login, Dashboard Admin, Presensi Mobile Geolocation, Monitoring GPS Peta Leaflet, dan Rekapitulasi Laporan PDF.

Video presentasi dan dokumentasi pelaksanaan kegiatan magang MBKM serta demonstrasi sistem informasi presensi P3K:  
  
• Judul Video: Laporan Magang MBKM - Sistem Informasi Absensi Pegawai P3K DISARPUS Subang
