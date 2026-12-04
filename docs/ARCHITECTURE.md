# ARSITEKTUR TEKNIS - Seven March Pet Care Information System

## 1. Ringkasan Teknologi

| Komponen | Teknologi | Versi / Catatan |
|----------|-----------|-----------------|
| Backend Framework | Laravel | Latest stable (PHP 8.2+) |
| Frontend Templating | Laravel Blade | Built-in |
| CSS Framework | Tailwind CSS | Via Laravel Mix / Vite |
| JavaScript | Vanilla JS + Alpine.js | Lightweight interactivity |
| Database | MySQL | 5.7 / 8.0+ |
| Authentication | Laravel Breeze / Fortify | Custom guard with roles |
| Authorization | Laravel Gates + Policies | Role-based access control |
| Icons | Lucide Icons | SVG via CDN or npm |
| WhatsApp | WhatsApp Click-to-Chat API | `https://wa.me/6287784461160?text=...` |
| Environment | XAMPP | Local development |
| Version Control | Git + GitHub | Source code management |

## 2. Struktur Folder Aplikasi (Laravel Standard)

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Auth/
│   │   ├── Admin/
│   │   │   ├── DashboardController.php
│   │   │   ├── CustomerController.php
│   │   │   ├── PetController.php
│   │   │   ├── DoctorController.php
│   │   │   ├── ServiceController.php
│   │   │   ├── ReservationController.php
│   │   │   ├── ScheduleController.php
│   │   │   ├── MedicalRecordController.php
│   │   │   └── ReportController.php
│   │   ├── Doctor/
│   │   │   ├── DashboardController.php
│   │   │   ├── PatientController.php
│   │   │   ├── ScheduleController.php
│   │   │   └── MedicalRecordController.php
│   │   └── Public/
│   │       ├── HomeController.php
│   │       ├── ServiceController.php
│   │       ├── DoctorController.php
│   │       ├── ReservationController.php
│   │       └── ContactController.php
│   ├── Middleware/
│   │   ├── RoleMiddleware.php
│   │   └── DoctorOwnershipMiddleware.php
│   └── Requests/
│       ├── CustomerRequest.php
│       ├── PetRequest.php
│   ├── ReservationRequest.php
│   ├── MedicalRecordRequest.php
│   └── DoctorRequest.php
├── Models/
│   ├── User.php
│   ├── Role.php
│   ├── Customer.php
│   ├── Pet.php
│   ├── Doctor.php
│   ├── Service.php
│   ├── Reservation.php
│   ├── MedicalRecord.php
│   ├── Schedule.php
│   └── ActivityLog.php
├── Services/
│   ├── ReservationService.php
│   ├── WhatsAppService.php
│   ├── MedicalRecordService.php
│   └── ReportService.php
├── Policies/
│   ├── ReservationPolicy.php
│   ├── MedicalRecordPolicy.php
│   └── PetPolicy.php
└── Observers/
    └── ActivityLogObserver.php

config/
├── app.php
└── auth.php

database/
├── migrations/
├── seeders/
└── factories/

resources/
├── views/
│   ├── layouts/
│   │   ├── app.blade.php          (Public layout)
│   │   ├── admin.blade.php        (Admin dashboard layout)
│   │   └── doctor.blade.php       (Doctor dashboard layout)
│   ├── public/
│   │   ├── home.blade.php
│   │   ├── services.blade.php
│   │   ├── doctors.blade.php
│   │   ├── contact.blade.php
│   │   ├── reservation.blade.php
│   │   └── login.blade.php
│   ├── admin/
│   │   ├── dashboard.blade.php
│   │   ├── customers/
│   │   ├── pets/
│   │   ├── doctors/
│   │   ├── services/
│   │   ├── reservations/
│   │   ├── schedules/
│   │   ├── medical-records/
│   │   └── reports/
│   └── doctor/
│       ├── dashboard.blade.php
│       ├── schedules.blade.php
│       ├── patients.blade.php
│       ├── medical-records.blade.php
│       └── profile.blade.php
├── css/
└── js/

routes/
├── web.php
└── api.php (if needed)

tests/
├── Feature/
└── Unit/
```

## 3. Pola Desain (Design Patterns)

| Pola | Penerapan |
|------|-----------|
| MVC | Controller → Model → Blade View |
| Service Layer | Logika bisnis kompleks di Service class (reservasi, rekam medis, WhatsApp) |
| Repository Pattern (opsional) | Untuk query kompleks pada laporan |
| Form Request | Validasi input terpusat di `app/Http/Requests/` |
| Policy | Otorisasi berbasis model (dokter hanya lihat own reservations) |
| Observer | Activity log otomatis pada model penting |
| Soft Delete | Data tidak benar-benar dihapus, hanya ditandai `deleted_at` |
| Database Transaction | Proses multi-tabel (reservasi + pelanggan + hewan) |

## 4. Keamanan

- **Authentication**: Laravel built-in auth dengan password hashing (bcrypt)
- **Authorization**: Middleware `role:admin` dan `role:dokter`, plus Policy untuk ownership
- **CSRF**: Laravel CSRF token otomatis pada semua form POST
- **SQL Injection**: Eloquent ORM dengan parameter binding (tidak ada query mentah)
- **XSS**: Blade `{{ }}` escaping otomatis, `{!! !!}` hanya dipercaya
- **Session Security**: Secure cookie, HTTPS di production, session timeout
- **Audit Log**: Semua aksi penting dicatat di `activity_logs`
- **Medical Record Protection**: Dokter tidak dapat mengedit diagnosis dokter lain, admin tidak dapat mengubah diagnosis

## 5. Integrasi WhatsApp

- Nomor WhatsApp referensi: `0877 8446 1160` (dari website referensi)
- Format: `https://wa.me/6287784461160?text=urlencoded(message)`
- Pesan berisi: nomor reservasi, nama pemilik, nama hewan, layanan, dokter, tanggal, keluhan
- Hanya untuk konfirmasi, reservasi website otomatis berstatus `menunggu_konfirmasi`

## 6. Convensi Penamaan

- Tabel: jamak, snake_case (`customers`, `pets`, `medical_records`)
- Model: tunggal, StudlyCase (`Customer`, `Pet`, `MedicalRecord`)
- Controller: `XxxController`
- Route: `admin.customers.index`, `doctor.reservations.show`
- View: `admin.customers.index`, `doctor.dashboard`
- Migration: `create_xxxs_table`
- Status reservasi (snake_case): `menunggu_konfirmasi`, `dikonfirmasi`, `dijadwalkan`, `sedang_diperiksa`, `selesai`, `dibatalkan`

## 7. Requirement Minimum Server

- PHP 8.2+
- Composer
- MySQL 5.7 / 8.0
- Node.js + NPM (untuk Tailwind/Vite)
- Extensi PHP: `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `fileinfo`, `gd`
