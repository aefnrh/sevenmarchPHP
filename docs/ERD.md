# RANCANGAN DATABASE (ERD) - Seven March Pet Care

## 1. Diagram Relasi (Deskripsi Teks)

```
+------------+       1:N       +------------+       1:N       +------------+
|   users    |<--------------->|  doctors   |<--------------->| schedules  |
+------------+                 +------------+                 +------------+
| id (PK)    |                 | id (PK)    |       1:N       +------------+
| name       |                 | user_id (FK)|<-------------->| reservations|
| email      |                 | name       |       1:N       +------------+
| password   |                 | specialization|             |
| role       |                 | license_number|            +------------+
| phone      |                 | phone      |<-------------->| medical_records|
| address    |                 | is_active  |       1:N       |
| ...        |                 +------------+<--------------->+------------+
+------------+                                   N:1        | reservations |
                                                             +------------+
                                                             | id (PK)      |
                                                             | reservation_number|
                                                             | customer_id (FK)|
                                                             | pet_id (FK)   |
                                                             | doctor_id (FK)|
                                                             | service_id (FK)|
                                                             | ...           |
+------------+       1:N       +------------+               +------------+
|  customers |<--------------->|    pets    |<--------------->+------------+
+------------+       1:N       +------------+       1:N       | medical_records|
| id (PK)    |                 | id (PK)    |               +------------+
| register_number|           | customer_id (FK)|          |
| name       |                 | pet_number  |               |
| phone      |                 | name        |               |
| address    |                 | species     |               |
| registered_at|             | breed       |               |
| ...        |                 | gender      |               |
+------------+                 | birth_date  |               |
                               | last_weight |               |
                               | color_marks |               |
                               | ...         |               |
                               +------------+

+------------+       1:N       +------------+
|  services  |<--------------->| reservations|
+------------+               +------------+
| id (PK)    |               | id (PK)     |
| name       |               | ...         |
| description|               +------------+
| price      |
| duration   |
| is_active  |
+------------+

+------------+
| activity_logs|
+------------+
| id (PK)    |
| user_id (FK)|
| action     |
| table_name |
| record_id  |
| old_values (JSON)|
| new_values (JSON)|
| ip_address |
| created_at |
+------------+
```

## 2. Tabel: users, roles, customers, pets

### users
| Kolom | Tipe | Null | Keterangan |
|-------|------|------|------------|
| id | bigIncrements | NO | Primary Key |
| name | string(255) | NO | Nama lengkap |
| email | string(255) | NO, unique | Email login |
| password | string(255) | NO | Hashed (bcrypt) |
| role | enum('admin','dokter') | NO | Role pengguna |
| phone | string(20) | YES | Nomor telepon |
| address | text | YES | Alamat |
| remember_token | string(100) | YES | Laravel remember me |
| timestamps | | YES | created_at, updated_at |
| soft_deletes | | YES | deleted_at |

### customers
| Kolom | Tipe | Null | Keterangan |
|-------|------|------|------------|
| id | bigIncrements | NO | Primary Key |
| register_number | string(20) | NO, unique | Nomor register (REG-0001) |
| name | string(255) | NO | Nama pemilik |
| phone | string(20) | NO, unique | WhatsApp/Telepon |
| address | text | YES | Alamat |
| registered_at | date | NO | Tanggal registrasi |
| user_id | bigInteger | YES, FK→users | Akun user jika ada |
| timestamps | | YES | created_at, updated_at |
| soft_deletes | | YES | deleted_at |

### pets
| Kolom | Tipe | Null | Keterangan |
|-------|------|------|------------|
| id | bigIncrements | NO | Primary Key |
| pet_number | string(20) | NO, unique | Nomor identitas hewan (PET-0001) |
| customer_id | bigInteger | NO, FK→customers | Pemilik hewan |
| name | string(100) | NO | Nama hewan |
| species | enum('anjing','kucing','burung','lainnya') | NO | Jenis hewan |
| breed | string(100) | YES | Ras/breed |
| gender | enum('jantan','betina') | NO | Jenis kelamin |
| birth_date | date | YES | Tanggal lahir |
| estimated_age | string(50) | YES | Perkiraan usia |
| last_weight | decimal(5,2) | YES | Berat badan terakhir (kg) |
| color_marks | string(255) | YES | Warna/ciri khusus |
| registered_at | date | NO | Tanggal registrasi hewan |
| timestamps | | YES | created_at, updated_at |
| soft_deletes | | YES | deleted_at |

### doctors
| Kolom | Tipe | Null | Keterangan |
|-------|------|------|------------|
| id | bigIncrements | NO | Primary Key |
| user_id | bigInteger | NO, FK→users | Akun user dokter |
| name | string(255) | NO | Nama dokter |
| specialization | string(100) | YES | Spesialisasi |
| license_number | string(50) | YES | Nomor SIM/STR |
| phone | string(20) | YES | Kontak dokter |
| is_active | boolean | NO, default 1 | Aktif/Tidak |
| timestamps | | YES | created_at, updated_at |
| soft_deletes | | YES | deleted_at |

### services
| Kolom | Tipe | Null | Keterangan |
|-------|------|------|------------|
| id | bigIncrements | NO | Primary Key |
| name | string(100) | NO | Nama layanan (Grooming, USG, dll) |
| description | text | YES | Deskripsi layanan |
| price | decimal(12,2) | YES | Harga layanan |
| duration | integer | YES | Durasi (menit) |
| is_active | boolean | NO, default 1 | Aktif/Tidak |
| timestamps | | YES | created_at, updated_at |
| soft_deletes | | YES | deleted_at |

### reservations
| Kolom | Tipe | Null | Keterangan |
|-------|------|------|------------|
| id | bigIncrements | NO | Primary Key |
| reservation_number | string(30) | NO, unique | RSV-20240101-001 |
| customer_id | bigInteger | NO, FK→customers | Pemilik hewan |
| pet_id | bigInteger | NO, FK→pets | Hewan yang diperiksa |
| doctor_id | bigInteger | YES, FK→doctors | Dokter penanggung jawab |
| service_id | bigInteger | NO, FK→services | Jenis layanan |
| reservation_date | date | NO | Tanggal kunjungan |
| reservation_time | time | NO | Waktu kunjungan |
| status | enum('menunggu_konfirmasi','dikonfirmasi','dijadwalkan','sedang_diperiksa','selesai','dibatalkan') | NO, default 'menunggu_konfirmasi' | Status reservasi |
| source | enum('website','admin') | NO | Sumber reservasi |
| complaint | text | YES | Keluhan dari pelanggan |
| whatsapp_sent | boolean | NO, default 0 | Apakah WA sudah dikirim |
| confirmed_by | bigInteger | YES, FK→users | Admin yang konfirmasi |
| confirmed_at | timestamp | YES | Waktu konfirmasi |
| timestamps | | YES | created_at, updated_at |
| soft_deletes | | YES | deleted_at |

### medical_records
| Kolom | Tipe | Null | Keterangan |
|-------|------|------|------------|
| id | bigIncrements | NO | Primary Key |
| record_number | string(30) | NO, unique | MR-0001 |
| reservation_id | bigInteger | NO, FK→reservations | Reservasi terkait |
| pet_id | bigInteger | NO, FK→pets | Hewan |
| doctor_id | bigInteger | NO, FK→doctors | Dokter pemeriksa |
| examination_date | date | NO | Tanggal pemeriksaan |
| weight | decimal(5,2) | YES | Berat badan saat pemeriksaan |
| body_temperature | decimal(4,2) | YES | Suhu tubuh (°C) |
| complaint | text | YES | Keluhan |
| examination_result | text | YES | Hasil pemeriksaan |
| diagnosis | text | YES | Diagnosis |
| medical_action | text | YES | Tindakan medis |
| prescription | text | YES | Obat/resep |
| doctor_notes | text | YES | Catatan dokter |
| next_control_date | date | YES | Jadwal kontrol berikutnya |
| created_by | bigInteger | NO, FK→users | Dokter yang membuat |
| updated_by | bigInteger | YES, FK→users | Terakhir diubah oleh |
| timestamps | | YES | created_at, updated_at |
| soft_deletes | | YES | deleted_at |

### schedules
| Kolom | Tipe | Null | Keterangan |
|-------|------|------|------------|
| id | bigIncrements | NO | Primary Key |
| doctor_id | bigInteger | NO, FK→doctors | Dokter |
| day_of_week | enum('senin','selasa','rabu','kamis','jumat','sabtu','minggu') | NO | Hari praktik |
| start_time | time | NO | Jam mulai |
| end_time | time | NO | Jam selesai |
| is_active | boolean | NO, default 1 | Aktif |
| timestamps | | YES | created_at, updated_at |

### activity_logs
| Kolom | Tipe | Null | Keterangan |
|-------|------|------|------------|
| id | bigIncrements | NO | Primary Key |
| user_id | bigInteger | NO, FK→users | Pelaku aksi |
| action | string(50) | NO | create, update, delete, login, confirm, etc. |
| table_name | string(100) | NO | Nama tabel yang diaksi |
| record_id | bigInteger | YES | ID record yang berubah |
| old_values | json | YES | Nilai sebelum diubah |
| new_values | json | YES | Nilai setelah diubah |
| ip_address | string(45) | YES | IP address pelaku |
| created_at | timestamp | YES | Waktu aksi |

## 3. Relasi Eloquent

```php
// User
User hasOne Doctor
User hasMany ActivityLog

// Customer
Customer hasMany Pet
Customer hasMany Reservation

// Pet
Pet belongsTo Customer
Pet hasMany Reservation
Pet hasMany MedicalRecord

// Doctor
Doctor belongsTo User
Doctor hasMany Schedule
Doctor hasMany Reservation (as assigned doctor)
Doctor hasMany MedicalRecord

// Service
Service hasMany Reservation

// Reservation
Reservation belongsTo Customer
Reservation belongsTo Pet
Reservation belongsTo Doctor (optional)
Reservation belongsTo Service
Reservation hasOne MedicalRecord

// MedicalRecord
MedicalRecord belongsTo Reservation
MedicalRecord belongsTo Pet
MedicalRecord belongsTo Doctor
MedicalRecord belongsTo User (creator)

// Schedule
Schedule belongsTo Doctor

// ActivityLog
ActivityLog belongsTo User
```

## 4. Constraint & Integritas

- `customers.phone` UNIQUE — mencegah duplikasi pelanggan
- `customers.register_number` UNIQUE — nomor register unik
- `pets.pet_number` UNIQUE — identitas hewan unik
- `reservations.reservation_number` UNIQUE — nomor reservasi unik
- `medical_records.record_number` UNIQUE — nomor rekam medis unik
- Foreign key dengan `ON DELETE CASCADE` untuk data terkait (kecuali medical_records yang tetap dipertahankan untuk audit)
- Soft delete pada semua tabel operasional
- Validasi: satu hewan hanya satu customer (dikontrol via customer_id FK)

## 5. Index untuk Performa

- `customers(phone)` — pencarian cepat
- `customers(register_number)` — pencarian register
- `pets(customer_id)` — query hewan per pelanggan
- `reservations(customer_id)` — reservasi per pelanggan
- `reservations(pet_id)` — reservasi per hewan
- `reservations(doctor_id)` — jadwal dokter
- `reservations(status)` — filter status
- `reservations(reservation_date)` — reservasi per tanggal
- `medical_records(pet_id)` — riwayat medis per hewan
- `medical_records(doctor_id)` — riwayat dokter
- `activity_logs(user_id)` — log per user
- `activity_logs(created_at)` — log per tanggal