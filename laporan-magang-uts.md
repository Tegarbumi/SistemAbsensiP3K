---
judul: Sistem Informasi Absensi Pegawai PPPK Pada Dinas Kearsipan dan Perpustakaan Daerah Kabupaten Subang
jenis: Laporan UTS Magang MBKM
penulis: Tegar Bumi Ramadhan (D1A230099)
prodi: Sistem Informasi, Fakultas Ilmu Komputer, Universitas Subang
mitra: DISARPUS Kab. Subang
periode_magang: 14 September 2026 - 09 Januari 2027
sumber: UTS_MBKM_D1A230099_TegarBumiRamadhan.docx
cakupan: Cover, Pengesahan, Kata Pengantar, Bab I - Bab IV (sebagian, s.d. 4.4.3 Use Case), Daftar Pustaka
---

**LAPORAN MAGANG / KERJA PRAKTIK**
**KURIKULUM MERDEKA BELAJAR – KAMPUS MERDEKA**

**Perancangan Sistem Informasi Absensi Pegawai Pemerintah dengan Perjanjian Kerja (PPPK) (Studi Kasus : Dinas Kearsipan dan Perpustakaan)**

**Diajukan untuk Memenuhi Persyaratan **

**Program Magang / Praktik Kerja**

**OLEH:**
Tegar Bumi Ramadhan (D1A230099)

**PROGRAM STUDI SISTEM INFORMASI**
**FAKULTAS ILMU KOMPUTER**
**UNIVERSITAS SUBANG**
**2026**

**LEMBAR PENGESAHAN LAPORAN AKHIR**
**MAGANG/KERJA PRAKTIK BERBASIS PROYEK KURIKULUM MERDEKA BELAJAR – KAMPUS MERDEKA(MBKM)**

| **Judul** | **:** | **Sistem Informasi Absensi Pegawai PPPK Pada Dinas Kearsipan dan Perpustakaan Daerah Kabupaten Subang** |
| --- | --- | --- |
| **Nama Mahasiswa** | **:** | **Tegar Bumi Ramadhan (D1A230099)** |
| **Program Studi** | **:** | **Sistem Informasi / Ilmu Komputer** |
| **Mitra Magang** | **:** | **Dinas Kearsipan dan Perpustakaan Kabupaten Subang (DISARPUS Kab. Subang)** |
| **Pembimbing Lapangan** | **:** | **Hani Susan Deffiani, S.Sos.,M.AP** |
| **Dosen Pembimbing** | **: ** | **Rakhmayudhi, M.Kom** |
| **Periode Magang** | **:** | **14 September 2026 s.d. 09 Januari 2027** |
| **Tempat dan Tanggal Pengesahan** | **:** | **Subang, 09 Januari 2027** |

**Menyetujui dan Mengesahkan:**

| Pembimbing Lapangan, **Hani Susan Deffiani, S.Sos.,M.AP** NIP. [197705062006042016] | Dosen Pembimbing, **Rakhmayudhi, M.Kom.** NIDN. [] |
| --- | --- |

Mengetahui,
Ketua Program Studi Sistem Informasi
Fakultas Ilmu Komputer Universitas Subang

**Bagus Ali Akbar, S.Si., M.Kom.**
NIDN. [0410019202]

# KATA PENGANTAR

Puji dan syukur penulis panjatkan ke hadirat Allah SWT, Tuhan Yang Maha Esa, karena atas berkat rahmat, karunia, dan hidayah-Nya, penulis dapat menyelesaikan seluruh rangkaian kegiatan Magang Merdeka Belajar Kampus Merdeka (MBKM) beserta penyusunan Laporan Akhir Magang ini dengan judul "Sistem Informasi Absensi Pegawai PPPK Pada Dinas Kearsipan dan Perpustakaan Daerah Kabupaten Subang".

Penyusunan laporan magang ini ditujukan untuk memenuhi salah satu persyaratan akademik kelulusan Program Magang/Praktik Kerja pada Program Studi Sistem Informasi, Fakultas Ilmu Komputer, Universitas Subang. Melalui program magang ini, penulis mendapatkan kesempatan berharga untuk menerapkan ilmu pengetahuan teknologi informasi yang diperoleh di bangku perkuliahan secara nyata, khususnya dalam menganalisis permasalahan administrasi kepegawaian dan merancang solusi perangkat lunak yang relevan bagi instansi pemerintah daerah.

Keberhasilan pelaksanaan magang dan penyusunan laporan ini tidak lepas dari bimbingan, arahan, dukungan, serta bantuan dari berbagai pihak. Oleh karena itu, dengan penuh kerendahan hati, penulis menyampaikan rasa terima kasih dan penghargaan yang setinggi-tingginya kepada:

- Bapak Rektor Universitas Subang beserta jajaran pimpinan universitas yang telah memfasilitasi program Merdeka Belajar Kampus Merdeka.

- Bapak Dekan Fakultas Ilmu Komputer Universitas Subang beserta jajaran struktural fakultas atas dukungan akademik yang diberikan.

- Bapak Bagus Ali Akbar, S.Si., M.Kom., selaku Ketua Program Studi Sistem Informasi Fakultas Ilmu Komputer Universitas Subang.

- Bapak Rakhmayudhi, M.Kom., selaku Dosen Pembimbing Magang yang senantiasa meluangkan waktu memberikan bimbingan, arahan, masukan, dan motivasi yang sangat berarti bagi penulis selama proses magang dan penulisan laporan.

- Pimpinan Dinas Kearsipan dan Perpustakaan Kabupaten Subang (Drs. Iwan Rudianto, M.Si.) yang telah memberikan izin dan menyambut hangat penulis untuk melaksanakan program magang di instansi.

- Ibu Hani Susan Deffiani, S.Sos., M.AP, selaku Pembimbing Lapangan di Dinas Kearsipan dan Perpustakaan Kabupaten Subang, yang telah memberikan bimbingan, pendampingan, arahan kerja teknis, serta wawasan profesional selama kegiatan magang berlangsung.

- Bapak Agus Supriadi, S.AP., M.M., yang telah memberikan masukan mendalam, diskusi kebutuhan sistem, serta arahan fungsional terkait kebutuhan presensi pegawai.

- Seluruh staf dan pegawai di lingkungan Dinas Kearsipan dan Perpustakaan Kabupaten Subang, khususnya pada Bagian Pengawasan dan Arsip, atas keramahan, kerja sama, dan bantuan data selama penulis menjalankan tugas magang.

- Orang tua dan keluarga tercinta atas doa, motivasi, pengorbanan, dan dukungan moril maupun materil yang tiada henti.

- Rekan-rekan mahasiswa Program Studi Sistem Informasi angkatan 2023 dan semua pihak yang tidak dapat penulis sebutkan satu persatu atas kebersamaan dan bantuan yang telah diberikan.

Penulis menyadari bahwa dalam penyusunan laporan magang ini masih terdapat kekurangan dan keterbatasan. Oleh karena itu, penulis sangat mengharapkan kritik dan saran yang membangun dari pembaca demi perbaikan dan penyempurnaan di masa yang akan datang. Semoga laporan ini dapat memberikan manfaat nyata bagi instansi mitra, civitas akademika Universitas Subang, serta pihak-pihak lain yang memerlukan.

Subang, 01 November 2026
Penulis,

**Tegar Bumi Ramadhan**
NPM. D1A230099

# DAFTAR ISI

> _(Dibuat otomatis di Word; isi ulang setelah laporan final.)_

# DAFTAR GAMBAR

> _(Dibuat otomatis di Word; isi ulang setelah laporan final.)_

# DAFTAR TABEL

> _(Dibuat otomatis di Word; isi ulang setelah laporan final.)_

# DAFTAR LAMPIRAN

> _(Dibuat otomatis di Word; isi ulang setelah laporan final.)_

# BAB I — PENDAHULUAN

## 1.1 Latar Belakang

Dinas Kearsipan dan Perpustakaan Kabupaten Subang (DISARPUS Kab. Subang) merupakan perangkat daerah di lingkungan Pemerintah Kabupaten Subang yang mengemban tugas pokok membantu Bupati dalam menyelenggarakan Urusan Pemerintahan Wajib Non-Pelayanan Dasar di bidang kearsipan dan perpustakaan daerah. Dalam mendukung keberlangsungan pelayanan literasi publik dan pelestarian arsip daerah, instansi didukung oleh aparatur pemerintah, termasuk Pegawai Pemerintah dengan Perjanjian Kerja (PPPK) yang ditempatkan pada berbagai unit kerja dan divisi penugasan, salah satunya Bagian Pengawasan dan Arsip. Saat ini, pencatatan kehadiran (presensi) pegawai PPPK masih dilakukan secara manual berbasis kertas. Setiap pegawai menuliskan identitas diri, NIP, jam kedatangan, dan jam kepulangan, serta membubuhkan tanda tangan fisik pada lembar absensi harian yang disediakan di meja piket atau bagian kepegawaian.

Berdasarkan hasil observasi dan wawancara dengan narasumber kepegawaian, mekanisme manual tersebut menimbulkan sejumlah kendala. Pertama, rekapitulasi kehadiran bulanan tidak efisien karena petugas kepegawaian harus mengumpulkan lembar absensi fisik dari berbagai unit kerja, lalu menghitung jam kerja, keterlambatan, dan ketidakhadiran satu per satu sebelum memasukkannya ke format spreadsheet. Kedua, pencatatan berbasis kertas rentan terhadap manipulasi waktu dan kecurangan, seperti pegawai yang hanya datang untuk menandatangani absensi lalu meninggalkan kantor, atau titip tanda tangan antarrekan kerja. Kerentanan ini muncul karena tidak ada bukti visual dan validasi posisi geografis pegawai saat melakukan presensi. Ketiga, berkas fisik rentan rusak atau hilang, dan pimpinan tidak dapat memantau kehadiran pegawai secara waktu nyata (real-time).

Untuk mengatasi permasalahan tersebut, diperlukan solusi berbasis teknologi informasi yang mengotomatisasi pencatatan kehadiran secara transparan, akurat, dan terverifikasi secara geografis. Melalui kegiatan Magang MBKM ini, penulis mengembangkan Sistem Informasi Absensi Pegawai PPPK pada Dinas Kearsipan dan Perpustakaan Kabupaten Subang. Sistem berbasis web ini mengintegrasikan HTML5 Geolocation API dengan formula Haversine untuk menghitung jarak antara pegawai dan koordinat kantor (geofencing), pengambilan swafoto langsung (live selfie) dari kamera perangkat untuk memastikan keabsahan identitas, presensi khusus dinas luar (sharelok GPS), pengajuan izin/sakit/cuti terintegrasi, serta monitoring interaktif dan pencetakan rekapitulasi laporan berformat PDF bagi administrator.

Pengembangan sistem dilakukan dengan metode Waterfall, yang mengerjakan tahap analisis kebutuhan, desain sistem, dan implementasi. Metode ini dipilih karena kebutuhan sistem, seperti aturan jam kerja, radius lokasi kantor, dan alur pengajuan izin, telah ditetapkan instansi sejak awal sehingga relatif stabil.

## 1.2 Rumusan Masalah

Berdasarkan latar belakang yang telah diuraikan, rumusan masalah dalam pelaksanaan kegiatan magang ini adalah:

- Belum adanya sistem informasi yang mendukung presensi pegawai PPPK di Dinas Kearsipan dan Perpustakaan Kabupaten Subang, sehingga presensi masih dilakukan secara manual menggunakan lembar fisik dan tanda tangan yang kehadirannya tidak dapat diverifikasi secara akurat (lokasi dan keberadaan pegawai) dan rawan manipulasi.

- Pengelolaan izin, sakit, dan cuti serta rekapitulasi presensi akhir bulan masih dilakukan secara manual melalui surat, pesan singkat, dan input ke Excel, sehingga prosesnya memakan waktu, tidak terdokumentasi dengan baik, rawan kesalahan, dan menyulitkan penyajian laporan kepada Kepala Dinas.

## 1.3 Batasan Masalah

Agar ruang lingkup pembahasan dalam laporan magang ini tetap terarah dan fokus pada sasaran yang telah ditetapkan, maka batasan masalah ditentukan sebagai berikut:

<!-- DISESUAIKAN: Menambahkan aktor Pimpinan sesuai arahan revisi seminar UTS bahwa struktur organisasi instansi sangat penting sehingga pimpinan wajib menjadi aktor tersendiri -->
- Ruang Lingkup Pengguna dan Data,** **Sistem ditujukan khusus untuk pencatatan presensi Pegawai Pemerintah dengan Perjanjian Kerja (PPPK) di lingkungan Dinas Kearsipan dan Perpustakaan Daerah Kabupaten Subang, dengan pembagian peran pengguna menjadi tiga, yaitu Administrator (pengelola administrasi kepegawaian), Pegawai PPPK (pelaku pencatatan presensi), dan Pimpinan (melakukan pengawasan, monitoring kehadiran, serta penerimaan laporan evaluasi).

- Sistem dibangun menggunakan bahasa pemrograman PHP versi 8.2 ke atas dengan framework Laravel versi 12.0, basis data relasional MySQL, styling antarmuka menggunakan Tailwind CSS dan Alpine.js, integrasi peta digital menggunakan Leaflet.js dengan sumber peta OpenStreetMap, serta pustaka DOMPDF untuk ekspor laporan.

- Sistem mencakup modul autentikasi pengguna, manajemen data master pegawai, unit kerja, jadwal kerja fleksibel, dan radius lokasi kantor (geofencing), pencatatan presensi masuk dan pulang berbasis verifikasi GPS dan foto selfie, modul presensi fleksibel dinas luar/lapangan (sharelok GPS), modul audit trail log forensik, pengajuan dan persetujuan izin/sakit/cuti dengan unggah berkas pendukung, serta cetak laporan absensi berkala (PDF).

- Sistem tidak terintegrasi langsung dengan perangkat keras biometrik sidik jari (fingerprint scanner hardware) mandiri dan tidak melakukan perhitungan penggajian atau tunjangan kinerja (payroll) secara otomatis.

- Pengembangan sistem menggunakan metode Waterfall dibatasi hanya sampai pada tahap implementasi tidak mencakup pengujian (testing) dan tahap pemeliharaan (maintenance).

## 1.4 Tujuan Magang

Tujuan yang ingin dicapai melalui pelaksanaan program magang MBKM ini adalah:

- Menganalisis proses pencatatan presensi manual beserta kendala operasional yang dihadapi Dinas Kearsipan dan Perpustakaan Kabupaten Subang, serta merancang dan membangun Sistem Informasi Absensi Pegawai PPPK berbasis web dengan metode Waterfall yang memverifikasi kehadiran melalui validasi geolokasi dan swafoto langsung.

- Menyediakan fitur pengajuan dan persetujuan izin/sakit/cuti, pengelolaan jam kerja, serta rekapitulasi laporan presensi otomatis dalam format PDF untuk mempermudah pengelolaan kepegawaian dan pelaporan kepada Kepala Dinas.

## 1.5 Manfaat Magang

Pelaksanaan program magang ini diharapkan dapat memberikan manfaat kepada berbagai pihak terkait, yaitu:

- **Bagi Instansi (DISARPUS Kab. Subang): **Meningkatkan akurasi, transparansi, dan akuntabilitas data kehadiran aparatur PPPK guna menekan praktik kecurangan absensi; menghemat waktu dan tenaga petugas kepegawaian dalam merekapitulasi presensi bulanan; serta memberikan sarana monitoring terpadu berbasis peta digital bagi pimpinan untuk memantau kehadiran pegawai secara real-time.

- **Bagi Universitas (Fakultas Ilmu Komputer, Universitas Subang): **Mempererat kemitraan dan kerja sama strategis antara institusi perguruan tinggi dengan lembaga pemerintah daerah dalam penerapan Tri Dharma Perguruan Tinggi; mengukur relevansi kurikulum Program Studi Sistem Informasi dengan kebutuhan nyata dunia kerja; dan memperkaya repositori karya ilmiah.

- **Bagi Mahasiswa: **Mengasah kompetensi teknis dalam rekayasa perangkat lunak, arsitektur basis data, dan pemrograman web modern menggunakan kerangka kerja Laravel; menumbuhkan sikap profesionalisme, etika kerja, dan komunikasi di lingkungan birokrasi pemerintahan; serta memperoleh pengalaman empiris dalam memecahkan masalah riil.

# BAB II — INSTANSI DAN AKTIVITAS MAGANG

## 2.1 Profil Instansi

### 2.1.1 Gambaran Umum Instansi

Dinas Kearsipan dan Perpustakaan Kabupaten Subang (disingkat DISARPUS Kab. Subang) merupakan unsur pelaksana urusan pemerintahan daerah di Kabupaten Subang, Jawa Barat. Pembentukan instansi ini didasarkan pada peraturan perundang-undangan mengenai penataan perangkat daerah Pemerintah Kabupaten Subang yang diatur lebih lanjut melalui Peraturan Bupati tentang Tugas Pokok, Fungsi, dan Tata Kerja Dinas Kearsipan dan Perpustakaan Kabupaten Subang. Lembaga ini merupakan penggabungan dari urusan kelembagaan perpustakaan daerah dan kearsipan daerah.

Dalam sistem birokrasi daerah, DISARPUS Kab. Subang menyelenggarakan Urusan Pemerintahan Wajib Non-Pelayanan Dasar di bidang kearsipan dan perpustakaan. Adapun tugas pokok instansi adalah membantu Bupati Subang dalam melaksanakan urusan pemerintahan daerah yang menjadi kewenangan kabupaten di bidang kearsipan dan perpustakaan, serta melaksanakan tugas pembantuan yang ditugaskan oleh pemerintah provinsi maupun pemerintah pusat kepada daerah. Ruang lingkup kerja instansi mencakup pelayanan literasi dan minat baca masyarakat melalui pengelolaan perpustakaan daerah, penyelenggaraan perpustakaan keliling, penyelamatan, pemeliharaan, pembinaan tata kelola, dan akuisisi arsip-arsip vital perangkat daerah di lingkungan Pemerintah Kabupaten Subang.

### 2.1.2 Visi dan Misi Instansi

Sebagai perangkat daerah yang berorientasi pelayanan publik dan tata kelola arsip, Dinas Kearsipan dan Perpustakaan Kabupaten Subang menyelaraskan visi kerjanya dengan visi Pemerintah Kabupaten Subang, yaitu:

- **Visi**

"Kearsipan dan Perpustakaan sebagai sumber informasi yang handal menuju Masyarakat Kabupaten Subang maju, sejahtera dan berkarakter."

- **Misi**

Untuk mewujudkan visi tersebut, DISARPUS Kab. Subang menetapkan 4 (empat) misi strategis sebagai berikut:

- Meningkatkan upaya penyelamatan, dan pelestarian arsip yang bernilai guna.

- Mewujudkan kearsipan sebagai pusat informasi dan alat pertanggungjawaban nasional, daerah, maupun instansi.

- Mewujudkan perpustakaan sebagai sarana belajar sepanjang hayat (pusat belajar masyarakat).

- Meningkatkan tata kelola, sarana prasarana, serta profesionalisme pelayanan kearsipan dan perpustakaan secara prima dan akuntabel.

### 2.1.3 Struktur Organisasi

Struktur organisasi Dinas Kearsipan dan Perpustakaan Kabupaten Subang dipimpin oleh seorang Kepala Dinas yang membawahi Sekretariat, Bidang Kearsipan, Bidang Perpustakaan, serta Kelompok Jabatan Fungsional. Pada pelaksanaan program magang ini, penulis ditempatkan secara spesifik pada Bagian Pengawasan dan Arsip.

> 🖼️ **[Gambar 2.2 Struktur Organisasi Dinas Kearsipan dan Perpustakaan Kabupaten Subang]** _(gambar ada di file .docx)_

### 2.1.4 Lokasi dan Lingkungan Tempat Magang

Dinas Kearsipan dan Perpustakaan Kabupaten Subang beralamat di:

- Alamat: Jl. Jend. Achmad Yani (Kompleks Perkantoran Pemkab Subang), Kelurahan Pasirkareumbi, Kecamatan Subang, Kabupaten Subang, Jawa Barat 41215 / 41211.

- Titik Koordinat (Latitude, Longitude): -6.5772, 107.7554

- Google Maps:https://maps.google.com/?cid=351735135708616697

Lingkungan tempat magang berada di kawasan sentra perkantoran Pemerintah Kabupaten Subang yang memiliki akses transportasi strategis dan terpadu. Kompleks dinas dilengkapi dengan ruang kerja administrasi, depo arsip daerah, ruang baca umum perpustakaan, pojok baca digital, dan ruang layanan referensi publik.

> 🖼️ **[Gambar 2.1 Lokasi Tempat Instansi]** _(gambar ada di file .docx)_

## 2.2 Deskripsi Aktivitas Magang

Aktivitas magang MBKM dilaksanakan melalui tahapan berkesinambungan yang meliputi:

- **Tahap Pencarian dan Penerimaan Tempat Magang: **Mahasiswa mengajukan permohonan pelaksanaan magang mandiri melalui surat pengantar resmi yang diterbitkan oleh Fakultas Ilmu Komputer, Universitas Subang, yang ditujukan kepada Kepala Dinas Kearsipan dan Perpustakaan Daerah Kabupaten Subang. Setelah melalui koordinasi administratif dan telaah ketersediaan formasi unit kerja, instansi secara resmi menerima mahasiswa untuk melaksanakan program magang selama satu semester penuh terhitung sejak tanggal 14 September 2026.

- **Tahap Orientasi dan Penempatan Unit Kerja: **Pada minggu pertama magang, mahasiswa diperkenalkan dengan lingkungan kerja, pimpinan instansi, staf kepegawaian, serta aturan kedisiplinan dinas. Mahasiswa ditempatkan pada Bagian Pengawasan dan Arsip di bawah bimbingan Pembimbing Lapangan, Ibu Hani Susan Deffiani, S.Sos., M.AP.

- **Tahap Penentuan Topik Project Magang: **Berdasarkan hasil observasi awal dan arahan dari Pak Agus Supriadi, S.AP., M.M. pada minggu pertama pelaksanaan magang, diidentifikasi kebutuhan mendesak terkait modernisasi presensi aparatur PPPK yang masih manual dan tidak efisien. Maka disepakati topik project magang yang diambil adalah rancang bangun Sistem Informasi Absensi Pegawai PPPK Pada Dinas Kearsipan dan Perpustakaan Daerah Kabupaten Subang.

- **Tahap Pelaksanaan dan Pengerjaan Project: **Pengerjaan project dimulai dengan pengumpulan data melalui wawancara dan telaah berkas fisik absensi, dilanjutkan dengan analisis kebutuhan, pemodelan sistem (UML, dan skema database), penulisan kode program (coding) menggunakan Laravel 12 dan MySQL, integrasi fitur Geolocation dan kamera swafoto, hingga pengujian fungsional aplikasi.

- **Tahap Bimbingan dan Evaluasi: **Mahasiswa melaksanakan kegiatan bimbingan rutin secara berkala dengan Pembimbing Lapangan terkait kesesuaian alur kerja instansi serta berkoordinasi dengan Dosen Pembimbing, Bapak Rakhmayudhi, M.Kom., untuk penelaahan arsitektur teknis dan penyusunan naskah laporan akhir.

## 2.3 Jadwal Pelaksanaan Magang

Program magang MBKM dilaksanakan selama kurun waktu kurang lebih 4 (empat) bulan, dimulai pada tanggal 14 September 2026 dan berakhir pada tanggal 09 Januari 2027. Ketentuan jam operasional kerja yang berlaku di instansi adalah 5 (lima) hari kerja per minggu, terhitung dari hari Senin sampai dengan hari Jumat, dengan alokasi jam kerja mulai pukul 08.00 WIB hingga 15.30 WIB.

Uraian deskriptif pelaksanaan kegiatan magang secara garis besar adalah sebagai berikut:

- **Minggu 1 - Minggu 2 (14 September - 27 September 2026): **Penerimaan mahasiswa, orientasi lingkungan dinas, pengenalan tugas pokok dan fungsi Bagian Pengawasan dan Arsip, observasi langsung mekanisme absensi manual, pengusulan dan penetapan judul project sistem informasi presensi PPPK.

- **Minggu 3 - Minggu 4 (28 September - 11 Oktober 2026): **Analisis kebutuhan fungsional dan non-fungsional sistem, perancangan arsitektur basis data, pembuatan tabel migrasi awal serta perancangan antarmuka awal.

- **Minggu 5 - Minggu 8 (12 Oktober - 08 November 2026): **Bimbingan dengan Bapak Agus Supriadi, S.AP., M.M. terkait alur validasi pegawai (wawancara tanggal 22 Oktober 2026), pengembangan modul autentikasi berbasis role (Admin dan PPPK), pengembangan fitur check-in dan check-out serta integrasi modul kamera selfie.

- **Minggu 9 - Minggu 12 (09 November - 06 Desember 2026): **Pengembangan modul presensi fleksibel dinas luar (sharelok GPS), modul pengajuan izin/sakit/cuti, serta monitoring peta kehadiran pegawai.

- **Minggu 13 - Minggu 16 (07 Desember 2026 - 02 Januari 2027): **Pengembangan modul pelaporan dan rekapitulasi data absensi (ekspor PDF), pengoptimalan indeks basis data, serta pengujian fungsionalitas sistem (Black Box Testing).

- **Minggu 17 (03 Januari - 09 Januari 2027): **Penyusunan draft laporan akhir magang, konsultasi laporan dengan Pembimbing Lapangan dan Dosen Pembimbing, pengesahan dokumen, serta penutupan kegiatan magang di instansi.

# BAB III — LANDASAN TEORI

## 3.1 Sistem Informasi

Sistem informasi merupakan sebuah sistem yang digunakan untuk mengumpulkan, mengolah, menyimpan, dan menyebarkan informasi dalam suatu organisasi. Sistem informasi dapat membantu organisasi untuk meningkatkan efisiensi dan efektivitas operasionalnya, meningkatkan kualitas produk dan layanan, meningkatkan komunikasi serta kolaborasi antar pengelola dan pengguna layanan. Sistem informasi merupakan alat penting yang digunakan untuk mencapai tujuan organisasi dan individu di era digital. Memahami konsep dasar dan manfaatnya merupakan langkah awal untuk memanfaatkannya secara optimal (Adham, 2024).

Selain itu, sistem informasi terdiri dari beberapa komponen yang saling berhubungan dan bekerja secara terintegrasi, yaitu perangkat keras (hardware), perangkat lunak (software), data, prosedur, dan sumber daya manusia. Setiap komponen memiliki peran dalam mendukung proses pengelolaan informasi, mulai dari pengumpulan data, pengolahan, penyimpanan, hingga penyajian informasi kepada pengguna. Penerapan sistem informasi yang didukung oleh kualitas data yang baik dan pengelolaan yang tepat dapat membantu organisasi meningkatkan efisiensi operasional, transparansi, serta akuntabilitas dalam menjalankan aktivitasnya (Akuntabilitas, 2024).

## 3.2 Presensi Pegawai dan Manajemen Kehadiran

Presensi pegawai merupakan bagian dari kegiatan administrasi kepegawaian yang digunakan untuk mencatat dan memantau kehadiran pegawai dalam menjalankan tugasnya. Pengelolaan presensi meliputi pencatatan waktu masuk dan pulang, pengelolaan data izin, serta penyusunan laporan kehadiran. Data presensi tersebut dapat dimanfaatkan oleh pihak pengelola sebagai bahan pemantauan kedisiplinan dan evaluasi kehadiran pegawai. Oleh karena itu, pengelolaan presensi perlu dilakukan secara teratur agar data yang dihasilkan dapat digunakan sebagai informasi yang akurat dalam kegiatan administrasi kepegawaian (Lediwara et al., 2025).

Seiring perkembangan teknologi informasi, proses pencatatan kehadiran dapat dilakukan melalui sistem presensi digital berbasis web maupun perangkat mobile. Sistem tersebut dapat dilengkapi dengan fitur verifikasi wajah dan geolocation untuk membantu memastikan identitas serta lokasi pegawai ketika melakukan presensi. Penelitian Lediwara et al. (2025) menunjukkan bahwa penerapan teknologi face recognition dan geolocation pada sistem presensi digital dapat membantu mengurangi potensi kecurangan, meningkatkan akurasi pencatatan, serta mempercepat proses rekapitulasi data kehadiran. Dengan demikian, penggunaan sistem presensi digital dapat mendukung pengelolaan kehadiran pegawai menjadi lebih efektif dan terstruktur (Lediwara et al., 2025). 

## 3.3 Metode Waterfall

Menurut Sommerville dalam (Vira Adi Kurniyanti, 2022), model Waterfall merupakan model pengembangan perangkat lunak yang membagi proses pengembangan ke dalam beberapa tahapan yang dilakukan secara berurutan. Model ini termasuk pendekatan plan-driven, yaitu proses pengembangan yang direncanakan dan dijadwalkan terlebih dahulu sebelum pembangunan perangkat lunak dimulai. Setiap tahapan menghasilkan dasar bagi pelaksanaan tahapan berikutnya.

> 🖼️ **[Gambar 3.1 Model Waterfall]** _(gambar ada di file .docx)_ — Sumber: Ian Sommerville

 Berdasarkan Gambar 3.1, model Waterfall terdiri dari beberapa tahapan utama yang saling berurutan, yaitu:

- **Analisis Kebutuhan* (Requirement Definition) ***

 Tahap *requirements definition* merupakan proses untuk mengidentifikasi dan menentukan kebutuhan sistem. Pada tahap ini dilakukan pengumpulan informasi mengenai layanan, batasan, tujuan, serta kebutuhan pengguna yang akan menjadi dasar dalam pengembangan sistem (Vira Adi Kurniyanti, 2022).

- **Desain Sistem* (System and Software Design)***

 Tahap perancangan dilakukan dengan menentukan kebutuhan sistem yang akan diterapkan pada perangkat keras maupun perangkat lunak. Pada tahap ini juga ditentukan arsitektur sistem serta komponen dan hubungan antarbagian perangkat lunak yang akan dikembangkan (Vira Adi Kurniyanti, 2022).

- **Implementasi* (Implementation and Unit Testing)***

 Pada tahap ini rancangan perangkat lunak diterapkan ke dalam bentuk program atau unit program. Setiap unit kemudian diuji untuk memastikan bahwa fungsi yang dibuat telah sesuai dengan spesifikasi yang telah ditentukan (Vira Adi Kurniyanti, 2022).

- **Pengujian Sistem (*Integration and System Testing)***

 Tahap ini dilakukan dengan menggabungkan unit-unit program menjadi sebuah sistem yang utuh. Selanjutnya, sistem diuji secara keseluruhan untuk memastikan bahwa kebutuhan perangkat lunak telah terpenuhi sebelum sistem digunakan oleh pengguna (Vira Adi Kurniyanti, 2022).

- **Pemeliharaan dan Pengoprasian *(**Operation and Maintenance)***

Tahap operation and maintenance merupakan tahap ketika sistem mulai dipasang dan digunakan dalam lingkungan sebenarnya. Pemeliharaan dilakukan untuk memperbaiki kesalahan yang belum ditemukan pada tahap sebelumnya, melakukan perbaikan terhadap bagian sistem, serta menyesuaikan layanan sistem apabila terdapat kebutuhan baru (Vira Adi Kurniyanti, 2022).

Secara umum, model *Waterfall* menempatkan setiap tahapan pengembangan secara berurutan. Meskipun demikian, dalam praktik pengembangan perangkat lunak dapat terjadi umpan balik dari satu tahap ke tahap sebelumnya apabila ditemukan permasalahan atau kebutuhan perubahan selama proses pengembangan (Vira Adi Kurniyanti, 2022).

## 3.4 Kerangka Kerja Laravel dan Bahasa Pemrograman PHP

PHP (*Hypertext Preprocessor*) merupakan bahasa pemrograman yang banyak digunakan dalam pengembangan aplikasi berbasis web dan bekerja pada sisi server (*server-side*). Kode PHP diproses oleh server untuk mengelola data serta menghasilkan halaman web yang kemudian dikirimkan kepada pengguna melalui browser. PHP juga dapat digunakan bersama dengan sistem basis data seperti MySQL untuk mendukung pengelolaan dan penyimpanan data dalam aplikasi web. Dalam pengembangannya, PHP dapat digunakan secara langsung (*native*) maupun dengan bantuan *framework* seperti Laravel untuk membuat proses pengembangan aplikasi menjadi lebih terstruktur dan efisien (Endra et al., 2022).

Laravel menyediakan fitur bawaan yang lengkap guna mempercepat dan mengamankan pengembangan aplikasi berskala perusahaan, antara lain:

- ***Routing dan Middleware*: **Pengaturan rute URL fleksibel yang dilengkapi dengan lapisan middleware untuk membatasi hak akses berdasarkan peran pengguna (role-based authorization) (Sinlae et al., 2024).

- ***Eloquent ORM (Object-Relational Mapping):* **Lapisan abstraksi basis data yang memetakan tabel basis data ke dalam kelas model PHP, memudahkan manipulasi data tanpa penulisan kueri SQL manual yang rentan terhadap SQL Injection. (Sinlae et al., 2024)

- ***Blade Templating Engine*: **Mesin templat yang cepat dan ringan untuk menyusun struktur antarmuka web dengan dukungan komponen modular, pewarisan tata letak, dan perlindungan otomatis terhadap serangan XSS. (Sinlae et al., 2024)

- ***Database Migrations*: **Sistem kendali versi basis data yang mendokumentasikan skema tabel secara deklaratif dan dapat dieksekusi secara konsisten di berbagai lingkungan kerja. (Sinlae et al., 2024)

## 3.5 Basis Data Relasional 

Basis data relasional merupakan model penyimpanan data yang mengorganisasikan informasi ke dalam tabel-tabel yang saling berhubungan. Setiap tabel terdiri atas baris (*record*) dan kolom (*attribute*) yang digunakan untuk menyimpan informasi berdasarkan kategori tertentu. Hubungan antartabel dibentuk menggunakan *primary key* sebagai identitas unik suatu data dan *foreign key *sebagai penghubung dengan tabel lainnya. Penerapan model basis data relasional dapat membantu menjaga keteraturan, konsistensi, dan integritas data serta mengurangi terjadinya duplikasi informasi (Siregar et al., 2024).

MySQL merupakan salah satu sistem manajemen basis data relasional (*Relational Database Management System* atau RDBMS) yang digunakan untuk menyimpan, mengelola, dan mengakses data menggunakan bahasa SQL (*Structured Query Language*). MySQL memungkinkan pengembang membuat tabel, mengatur hubungan antartabel, serta melakukan operasi pengolahan data sesuai kebutuhan aplikasi. Penggunaan MySQL dalam pengembangan sistem informasi dapat mendukung pengelolaan data secara terstruktur dan membantu proses pengambilan informasi melalui perintah SQL (Siregar et al., 2024).

## 3.6 Unified Modeling Language (UML) dan Pemodelan Sistem

Unified Modeling Language (UML) merupakan bahasa pemodelan yang digunakan untuk menggambarkan, merancang, dan mendokumentasikan suatu sistem perangkat lunak secara visual. UML membantu pengembang memahami struktur sistem, alur aktivitas, serta hubungan antara pengguna dengan fungsi-fungsi yang tersedia. Penggunaan UML dalam perancangan sistem dapat mempermudah proses analisis kebutuhan dan komunikasi antara pihak yang terlibat dalam pengembangan perangkat lunak (M. Rhifky Wayahdi, 2023).

Dalam perancangan sistem informasi, UML menyediakan berbagai jenis diagram yang memiliki fungsi berbeda sesuai dengan aspek sistem yang ingin digambarkan. Diagram yang digunakan dalam perancangan ini meliputi:

- Use Case Diagram: Menggambarkan hubungan dan interaksi antara aktor atau pengguna dengan fungsi-fungsi yang disediakan oleh sistem. Diagram ini digunakan untuk menjelaskan kebutuhan fungsional berdasarkan sudut pandang pengguna.

- Activity Diagram: Menggambarkan alur aktivitas atau proses kerja dalam sistem, mulai dari aktivitas awal hingga aktivitas berakhir. Diagram ini juga dapat menunjukkan urutan proses dan percabangan berdasarkan kondisi tertentu.

- Class Diagram: Menggambarkan struktur sistem berdasarkan kelas-kelas yang digunakan, termasuk atribut, operasi atau metode, serta hubungan antar kelas. Diagram ini membantu menjelaskan rancangan struktur sistem yang dikembangkan.

- Robustness Diagram: Menggambarkan hubungan antara aktor, objek antarmuka (boundary), objek pengendali (control), dan objek data (entity) dalam suatu skenario proses. Diagram ini digunakan untuk menjembatani analisis kebutuhan dengan perancangan sistem yang lebih terperinci.

# BAB IV — PELAKSANAAN DAN PRODUK MAGANG

## 4.1 Proses Pelaksanaan Magang 

Pelaksanaan kegiatan magang di Dinas Kearsipan dan Perpustakaan Daerah Kabupaten Subang berjalan selama kurun waktu 17 minggu, dimulai sejak tanggal 14 September 2026 hingga 09 Januari 2027. Dalam pelaksanaannya, mahasiswa mengintegrasikan penugasan rutin instansi dengan pengerjaan project rekayasa perangkat lunak sistem absensi.

Secara berkala, mahasiswa menjalani proses bimbingan dan monitoring evaluasi bersama:

- Pembimbing Lapangan (Hani Susan Deffiani, S.sos., M.AP):** **Mendiskusikan kesesuaian sistem dengan alur birokrasi, penyesuaian aturan jam kerja pegawai PPPK (masuk pukul 08.00 WIB dan pulang pukul 15.30 WIB), penentuan batas radius kantor, serta kebijakan kehadiran untuk tugas lapangan/dinas luar. Bimbingan dilakukan setiap minggu di lingkungan kerja Bagian Pengawasan dan Arsip.

- Narasumber Teknis Kepegawaian (Bapak Agus Supriadi, S.AP., M.M.):** **Memberikan penjelasan komprehensif terkait struktur data pegawai PPPK, formulir absensi manual yang selama ini digunakan, dan permasalahan manipulasi tanda tangan kehadiran.

- Dosen Pembimbing (Bapak Rakhmayudhi, M.Kom.):** **Memberikan bimbingan penulisan laporan akademik magang secara bertahap.

## 4.2 Metode Pengumpulan Data

Untuk memastikan bahwa sistem yang dibangun benar-benar menyelesaikan permasalahan nyata di lapangan, metode pengumpulan data primer yang digunakan adalah sebagai berikut:

- **Observasi**

Pengumpulan data dilakukan melalui observasi langsung di lingkungan kerja Dinas Kearsipan dan Perpustakaan Daerah Kabupaten Subang, khususnya pada Bagian Pengawasan dan Arsip. Observasi difokuskan pada pengamatan alur pencatatan presensi fisik harian pegawai PPPK yang masih menggunakan lembaran kertas, interaksi pegawai saat melakukan presensi masuk dan pulang, kendala antrean atau keterlambatan tanda tangan, serta proses rekapitulasi data kehadiran bulanan oleh staf kepegawaian.

- **Wawancara**

Pengumpulan data dilakukan melalui wawancara bersama Bapak Agus Supriadi, S.AP., M.M. pada hari Kamis, 22 Oktober 2026 pukul 09.20 WIB bertempat di kantor DISARPUS Kabupaten Subang. Wawancara ini menggali informasi mendalam mengenai kendala operasional absensi manual, potensi celah kecurangan kehadiran (seperti titip tanda tangan atau ketidaksesuaian waktu kehadiran), kebutuhan alur verifikasi posisi geografis (geofencing), validasi swafoto langsung (live selfie), penanganan presensi tugas luar lapangan, serta mekanisme persetujuan permohonan izin atau sakit.

## 4.3 Analisis Sistem yang Berjalan di Tempat Magang

Sistem pencatatan kehadiran pegawai PPPK yang saat ini berjalan di Dinas Kearsipan dan Perpustakaan Kabupaten Subang masih bersifat konvensional dan manual dengan alur sebagai berikut:

- Setiap pagi hari kerja, pegawai PPPK yang tiba di kantor mendatangi bagian kepegawaian untuk mengambil lembar berkas absensi fisik.

- Pegawai mencari baris data namanya, kemudian menuliskan jam kedatangan secara manual dan membubuhkan tanda tangan fisik.

- Pada sore hari menjelang kepulangan kantor, pegawai kembali mendatangi lembar berkas absensi untuk menuliskan jam pulang dan membubuhkan tanda tangan kedua.

- Jika pegawai berhalangan hadir karena sakit atau izin dinas, pegawai menyampaikan surat izin tertulis atau pemberitahuan lisan/pesan singkat yang rawan hilang dan tidak terdata rapi.

- Pada akhir bulan, petugas kepegawaian mengumpulkan seluruh lembaran absensi fisik dari berbagai bidang/divisi, merekap dan menghitung jumlah hari kehadiran, keterlambatan, dan izin secara manual, kemudian mengetik ulang data rekapitulasi ke dalam lembar kerja Excel untuk dilaporkan kepada Kepala Dinas.

> 🖼️ **[Gambar 4.1 BPMN Sistem Presensi yang Berjalan]** _(gambar ada di file .docx)_

Kelemahan dan Kendala Sistem Manual:

- **Rentan Manipulasi Kehadiran: **Ketiadaan verifikasi visual dan spasial memungkinkan pegawai melakukan manipulasi jam hadir (titip absen atau menandatangani lalu meninggalkan kantor).

- **Inefisiensi Waktu dan Tenaga: **Petugas kepegawaian membutuhkan waktu berhari-hari pada akhir bulan hanya untuk merekapitulasi, menghitung, dan memverifikasi lembaran kertas absensi secara manual.

- **Risiko Kerusakan dan Kehilangan Arsip: **Berkas kertas absensi rentan rusak, tercecer, terkena tumpahan cairan, atau hilang dalam proses pengarsipan.

- **Ketiadaan Pemantauan Waktu Nyata (Real-Time): **Pimpinan instansi tidak dapat memantau secara langsung siapa saja pegawai yang hadir, terlambat, atau tidak masuk pada jam operasional kerja hari berjalan.

## 4.4 Analisis dan Desain Sistem yang Dihasilkan

### 4.4.1 Analisis Kebutuhan Fungsional

<!-- DISESUAIKAN: Menambahkan peran Pimpinan pada kebutuhan fungsional sistem (SRS-001, SRS-002, SRS-008, SRS-009) sesuai revisi seminar UTS -->
Berdasarkan hasil analisis terhadap kebutuhan instansi dan implementasi aktual kode program, kebutuhan fungsional sistem dibagi berdasarkan tiga peran pengguna, yaitu Administrator, Pegawai PPPK, dan Pimpinan.

| **Kode** | **Kebutuhan Fungsional** | **Aktor** | **Deskripsi** |
| --- | --- | --- | --- |
| SRS-001 | Autentikasi Pengguna | Admin, Pegawai, Pimpinan | Melakukan login dan logout akun menggunakan kredensial terenkripsi dengan pembagian hak akses sesuai peran (Admin, Pegawai, dan Pimpinan). |
| SRS-002 | Dashboard | Admin, Pegawai, Pimpinan | Menampilkan ringkasan statistik: rekap global kepegawaian & kehadiran harian untuk Admin dan Pimpinan, serta status presensi hari berjalan & rekap bulanan pribadi untuk Pegawai. |
| SRS-003 | Kelola Data Pegawai & Unit Kerja | Admin | Mengelola data master pegawai PPPK (tambah, ubah, hapus, status aktif) serta data unit kerja termasuk penetapan unit dinas lapangan. |
| SRS-004 | Kelola Jam Kerja | Admin | Mengatur jadwal jam kerja/pulang, toleransi keterlambatan, hari kerja aktif, serta koordinat lokasi kantor dan radius toleransi presensi (*geofencing*). |
| SRS-005 | Presensi Harian | Pegawai | Melakukan presensi masuk (*check-in*) dan presensi pulang (*check-out*) dengan validasi geolokasi GPS, pengambilan swafoto langsung (*selfie*), serta pemilihan unit kerja terkait. |
| SRS-006 | Riwayat Presensi | Pegawai | Melihat riwayat presensi pribadi (waktu, koordinat/peta, foto *selfie*) |
| SRS-007 | Kelola Pengajuan (Izin / Sakit / Cuti) | Pegawai, Admin | Pegawai mengajukan permohonan izin/sakit/cuti disertai tanggal, alasan, dan berkas bukti; Admin memverifikasi serta menyetujui atau menolak pengajuan. |
| SRS-008 | Kelola Presensi | Admin, Pimpinan | Melihat presensi harian (status, jam, foto, jarak kantor) dan memvisualisasikan sebaran posisi presensi pegawai secara langsung pada peta digital interaktif bagi Administrator dan Pimpinan. |
| SRS-009 | Laporan Presensi | Admin, Pimpinan | Menyaring riwayat presensi berdasarkan rentang tanggal, unit kerja, atau pegawai, serta mengunduh/mengekspor laporan dalam format PDF dan Excel bagi Administrator dan Pimpinan. |

### 4.4.2 Analisis Kebutuhan Non Fungsional

<!-- DISESUAIKAN: Perbaikan typo ejaan Reliabillty menjadi Reliability serta penajaman spesifikasi NFR -->
| **Kode** | **Fungsi** | **Deskripsi Spesifikasi Kebutuhan** |
| --- | --- | --- |
| NFR-001 | Performance | Sistem mampu memproses perhitungan jarak pencatatan presensi dengan waktu respons cepat dan didukung indeks basis data. |
| NFR-002 | Security | Sistem menerapkan verifikasi token CSRF pada setiap permintaan yang mengubah data, pembatasan hak akses berbasis middleware role, hashing kata sandi Bcrypt, serta pencatatan audit trail forensik. |
| NFR-003 | Reliability | Sistem memiliki integritas data tinggi dengan transaksi basis data atomik (`DB::transaction`) dan toleransi akurasi GPS adaptif untuk menjamin keandalan pencatatan kehadiran. |
| NFR-004 | Usability | Sistem memiliki antarmuka responsif (mobile-friendly dan desktop), tipografi standar instansi (IBM Plex Sans), dan dukungan tema gelap/terang (Dark/Light mode). |

### 4.4.3 Pemodelan UML (Use Case, Activity, dan Class Diagram)

<!-- DISESUAIKAN: Memperbarui narasi Use Case Diagram dengan menambahkan aktor Pimpinan beserta relasi fungsinya -->
**A. Use Case Diagram: **Use Case Diagram memetakan interaksi fungsionalitas antara tiga aktor utama (Administrator, Pegawai PPPK, dan Pimpinan).

> 🖼️ **[Gambar 4.6 Use Case Diagram Sistem Informasi Absensi Pegawai PPPK]** _(gambar ada di file .docx)_

Use Case Diagram pada Gambar 4.6 menggambarkan interaksi antara tiga aktor, yaitu Pegawai PPPK, Administrator, dan Pimpinan, dengan sembilan fungsionalitas sistem yang bersesuaian dengan kebutuhan fungsional SRS-001 sampai SRS-009. Autentikasi Pengguna dan Dashboard digunakan oleh ketiga aktor, sedangkan Kelola Pengajuan Izin/Sakit/Cuti menjadi titik temu antara pegawai (pemohon) dan administrator (verifikator). Adapun pembagian peran pada diagram adalah sebagai berikut:

- **Pegawai PPPK** melakukan Presensi Harian (masuk dan pulang dengan validasi lokasi GPS dan swafoto langsung), melihat Riwayat Presensi pribadi, serta mengajukan izin, sakit, atau cuti beserta berkas bukti pendukung.

- **Administrator** mengelola Data Pegawai & Unit Kerja, mengatur Jam Kerja (jadwal, toleransi keterlambatan, serta koordinat dan radius kantor), memverifikasi pengajuan dengan menyetujui atau menolaknya, memantau Kelola Presensi harian beserta sebaran posisi pegawai pada peta, dan menyusun Laporan Presensi yang dapat difilter dan diekspor ke format PDF maupun Excel.

- **Pimpinan** memiliki hak akses eksekutif/manajerial untuk melihat Dashboard statistik kepegawaian, memantau Kelola Presensi harian beserta visualisasi sebaran posisi GPS pegawai pada peta digital, serta meninjau dan mengunduh Laporan Presensi berkala (PDF & Excel) sebagai bahan pertanggungjawaban, evaluasi kedisiplinan, dan dasar pengambilan kebijakan kepegawaian.

Pemisahan ini menunjukkan bahwa Pegawai PPPK berperan sebagai pelaku pencatatan kehadiran dan pengajuan, Administrator berperan sebagai pengelola konfigurasi dan verifikator operasional, sedangkan Pimpinan berperan sebagai supervisor eksekutif dan penerima laporan, selaras dengan struktur organisasi instansi pemerintah daerah.

# DAFTAR PUSTAKA

Adham, M. F. (2024). *Analisis Implementasi Sistem Informasi : Studi Literatur*. *5*(1), 264–275.

Akuntabilitas, T. D. (2024). *Peran Sistem Informasi Manajemen Dalam Meningkatkan*. *30*, 97–110.

Endra, R. Y., Aprilinda, Y., Dharmawan, Y. Y., & Ramadhan, W. (2022). *Analisis Perbandingan Bahasa Pemrograman PHP Laravel dengan PHP Native pada Pengembangan Website*. *8*(200), 48–55.

Lediwara, N., Bimorogo, S. D., Heikmakhtiar, A. K., & Reychan, A. (2025). *Pengembangan Sistem Presensi Digital Berbasis Face Recognition dan Geolocation untuk Meningkatkan Efisiensi Kehadiran Pegawai*. 277–286. https://doi.org/10.33364/algoritma/v.22-2.2518

M. Rhifky Wayahdi, F. R. (2023). *Pemodelan Sistem Penerimaan Anggota Baru dengan Unified Modeling Language ( UML ) ( Studi Kasus : Programmer Association of Battuta )*. *12*, 1514–1521.

Sinlae, F., Irwanda, E., Maulana, Z., & Syahputra, V. E. (2024). *Penggunaan Framework Laravel dalam Membangun Aplikasi Website Berbasis PHP*. *2*(2), 119–132.

Siregar, U. K., Sitakar, T. A., Haramain, S., Nur, Z., & Lubis, S. (2024). *Pengembangan database Management system menggunakan My SQL*. *1*(1), 8–12.

Vira Adi Kurniyanti, D. M. (2022). PERBANDINGAN MODEL WATERFALL DENGAN PROTOTYPE PADA PENGEMBANGAN SYSTEM INFORMASI BERBASIS WEBSITE. *JURNAL SYNTAX FUSION*, *2*(08).

22 O
