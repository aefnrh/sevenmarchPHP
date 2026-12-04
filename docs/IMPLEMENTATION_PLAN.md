# RENCANA IMPLEMENTASI - Six Phases

## Tahap 1: Analisis & Struktur (SELESAI)

**Dokumen yang telah dibuat:**
- `docs/ARCHITECTURE.md` — Arsitektur teknis, pola desain, keamanan
- `docs/ERD.md` — Rancangan database relasional lengkap
- `docs/IMPLEMENTATION_PLAN.md` — Rencana implementasi 6 tahap (ini)
- `docs/ROUTE_PLAN.md` — Struktur routing aplikasi

**Analisis repository:** Repository kosong (greenfield), tidak ada kode atau aset yang perlu dipertahankan.

**Analisis website referensi:** https://sevenmarchpetcare.vercel.app/
- Warna primer: hijau pet care (nature green), aksen putih dan abu-abu
- Navigasi: Beranda, Informasi, Layanan, Dokter, Kontak, Reservasi, Login
- Jam operasional: 07.00 - 19.30
- Alamat: Jl. Pramuka No. 101, Purwawinangun, Kuningan, Jawa Barat
- WhatsApp: 0877 8446 1160

---

## Tahap 2: Database & Autentikasi

**Target:** Aplikasi dapat dijalankan, login admin/dokter bekerja, role-based middleware aktif.

**Tugas:**
1. Install Laravel + Tailwind CSS + Vite
2. Konfigurasi `.env` database MySQL
3. Buat migration semua tabel (users, roles, customers, pets, doctors, services, reservations, medical_records, schedules, activity_logs)
4. Buat model dengan Eloquent relationships
5. Buat seeder untuk role, layanan awal, dokter default, admin default
6. Implementasi login (admin & dokter) dengan Laravel Breeze atau custom auth
7. Implementasi middleware: `role:admin`, `role:dokter`
8. Implementasi Laravel Policies untuk Reservation dan MedicalRecord
9. Implementasi ActivityLog observer
10. Uji coba login dan pembatasan akses berdasarkan role

**Kriteria kelulusan tahap 2:**
- Admin dan dokter dapat login dengan masing-masing role
- Dokter tidak dapat akses route admin (`/admin/*`)
- Admin tidak dapat mengakses fitur klinis dokter
- Semua migration dapat dijalankan (`php artisan migrate`)
- Seeder berhasil mengisi data awal

---

## Tahap 3: Modul Administrasi

**Target:** Admin dapat mengelola semua data operasional melalui dashboard.

**Tugas:**
1. Layout dashboard admin (sidebar, navbar, stats cards)
2. Dashboard admin: total customer, pet, reservation hari ini, menunggu konfirmasi, selesai, jumlah dokter, reservasi terbaru, jadwal hari ini, aktivitas terbaru
3. CRUD Customer (create, read, update, soft delete, search by name/phone/register/pet name)
4. CRUD Pet (create, read, update, soft delete, filter by customer)
5. CRUD Doctor (create, read, update, soft delete, manage account)
6. CRUD Service (create, read, update, soft delete)
7. CRUD Schedule (jadwal praktik dokter per hari)
8. Manajemen reservasi (lihat semua, ubah status, konfirmasi)
9. Pencarian cepat customer (nama, telepon, register, nama hewan)
10. Halaman laporan (customer, reservasi, pemeriksaan)

**Kriteria kelulusan tahap 3:**
- Admin dapat melakukan CRUD semua data master
- Pencarian customer mengembalikan data beserta hewannya
- Status reservasi dapat diubah oleh admin
- Semua form memiliki validasi dan flash message

---

## Tahap 4: Modul Reservasi

**Target:** Dua metode reservasi (website dan admin) terintegrasi dalam satu tabel.

**Tugas:**
1. Halaman reservasi publik (tanpa login)
2. Form reservasi website: identitas pemilik, info hewan, layanan, dokter, tanggal/waktu, keluhan
3. Generate nomor reservasi otomatis (RSV-YYYYMMDD-XXX)
4. Simpan reservasi dengan status `menunggu_konfirmasi`
5. Redirect ke WhatsApp dengan pesan terisi otomatis
6. Halaman konfirmasi reservasi untuk admin (ubah status ke dikonfirmasi/dijadwalkan)
7. Reservasi manual oleh admin (pilih customer existing atau buat baru, pilih hewan atau buat baru, input reservasi, tetapkan dokter & jadwal)
8. Database transaction untuk reservasi manual yang melibatkan customer + pet + reservation
9. Integrasi WhatsApp Click-to-Chat untuk notifikasi admin
10. Validasi: tidak ada duplikasi customer by phone, reservasi tidak bentrok jadwal dokter

**Kriteria kelulusan tahap 4:**
- Pelanggan dapat reservasi melalui website tanpa login
- Nomor reservasi dihasilkan dan ditampilkan
- Pesan WhatsApp otomatis terisi lengkap
- Admin dapat melihat reservasi menunggu konfirmasi dan mengonfirmasi
- Reservasi manual disimpan di tabel yang sama dengan website
- Admin dapat membuat customer + hewan baru dalam satu alur reservasi

---

## Tahap 5: Modul Dokter

**Target:** Dokter dapat mengelola jadwal, pasien, dan rekam medis.

**Tugas:**
1. Layout dashboard dokter (sidebar terpisah dari admin)
2. Dashboard dokter: pasien hari ini, menunggu pemeriksaan, sedang diperiksa, selesai, jadwal praktik, pasien terbaru
3. Jadwal pemeriksaan dokter (reservasi yang ditugaskan kepadanya)
4. Daftar pasien (lihat customer & pet yang terkait dengan reservasinya)
5. Detail hewan dengan riwayat rekam medis
6. Input rekam medis: berat, suhu, keluhan, hasil pemeriksaan, diagnosis, tindakan, resep, catatan, jadwal kontrol
7. Riwayat pemeriksaan yang pernah ditangani dokter
8. Pembatasan: dokter hanya lihat reservation & medical record yang ditugaskan kepadanya
9. Validasi: hanya dokter yang dapat membuat medical record
10. Admin dapat melihat medical record tetapi tidak dapat mengubah diagnosis

**Kriteria kelulusan tahap 5:**
- Dokter hanya dapat lihat reservation yang ditugaskan kepadanya
- Dokter dapat membuat medical record untuk reservation miliknya
- Admin tidak dapat mengedit diagnosis medical record
- Riwayat medis tidak tertimpa (setiap pemeriksaan = record baru)
- Dokter dapat melihat riwayat medis hewan sebelum pemeriksaan

---

## Tahap 6: Laporan, Pengujian & Penyempurnaan

**Target:** Aplikasi siap digunakan dengan laporan operasional dan uji coba lengkap.

**Tugas:**
1. Laporan pelanggan (export/cetak, filter tanggal)
2. Laporan reservasi (status, tanggal, dokter)
3. Laporan pemeriksaan/rekam medis (per dokter, per tanggal)
4. Audit log halaman (aktivitas terbaru, siapa, kapan, apa)
5. Uji coba black box semua fitur
6. Uji coba autentikasi (login, logout, role restriction)
7. Uji coba hak akses (dokter tidak dapat ubah data admin, admin tidak dapat ubah diagnosis)
8. Uji coba input customer, hewan, reservasi website, reservasi manual, rekam medis
9. Uji coba integrasi database (foreign key, cascade, transaction)
10. Uji coba pencarian customer
11. Uji coba integrasi WhatsApp (format pesan)
12. Responsive design (mobile & desktop)
13. Dokumentasi instalasi & konfigurasi

**Kriteria kelulusan tahap 6:**
- Semua pengujian black box lulus
- Tidak ada kerusakan hak akses (role-based)
- Laporan dapat dicetak/diexport
- Dokumentasi lengkap tersedia
- Aplikasi siap untuk deployment

---

## Estimasi Waktu

| Tahap | Estimasi | Fokus Utama |
|-------|----------|-------------|
| 1 | 1 hari | Analisis, ERD, arsitektur |
| 2 | 3 hari | Database, auth, middleware, policy |
| 3 | 5 hari | CRUD admin, dashboard admin |
| 4 | 4 hari | Reservasi website + manual, WhatsApp |
| 5 | 4 hari | Dashboard dokter, rekam medis |
| 6 | 3 hari | Laporan, testing, dokumentasi |
| **Total** | **20 hari** | **Aplikasi siap produksi** |