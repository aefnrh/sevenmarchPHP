# RENCANA ROUTING - Seven March Pet Care

## Route Groups

### 1. Public Routes (Tanpa Login)
```
GET    /                              → Public\HomeController@index
GET    /informasi                     → Public\InfoController@index
GET    /layanan                       → Public\ServiceController@index
GET    /dokter                        → Public\DoctorController@index
GET    /kontak                        → Public\ContactController@index
GET    /reservasi                     → Public\ReservationController@create
POST   /reservasi                     → Public\ReservationController@store
GET    /reservasi/{number}/confirm    → Public\ReservationController@confirmPage
GET    /login                         → Auth\LoginController@showLoginForm
POST   /login                         → Auth\LoginController@login
```

### 2. Auth Routes (Login/Logout)
```
POST   /logout                        → Auth\LoginController@logout (middleware auth)
```

### 3. Admin Routes (Middleware: auth, role:admin)
```
GET    /admin                         → Admin\DashboardController@index

-- Customer Management
GET    /admin/customers               → Admin\CustomerController@index
GET    /admin/customers/create        → Admin\CustomerController@create
POST   /admin/customers               → Admin\CustomerController@store
GET    /admin/customers/{id}          → Admin\CustomerController@show
GET    /admin/customers/{id}/edit     → Admin\CustomerController@edit
PUT    /admin/customers/{id}          → Admin\CustomerController@update
DELETE /admin/customers/{id}          → Admin\CustomerController@destroy

-- Pet Management
GET    /admin/pets                    → Admin\PetController@index
GET    /admin/pets/create             → Admin\PetController@create
POST   /admin/pets                    → Admin\PetController@store
GET    /admin/pets/{id}               → Admin\PetController@show
GET    /admin/pets/{id}/edit          → Admin\PetController@edit
PUT    /admin/pets/{id}               → Admin\PetController@update
DELETE /admin/pets/{id}               → Admin\PetController@destroy

-- Doctor Management
GET    /admin/doctors                 → Admin\DoctorController@index
GET    /admin/doctors/create          → Admin\DoctorController@create
POST   /admin/doctors                 → Admin\DoctorController@store
GET    /admin/doctors/{id}            → Admin\DoctorController@show
GET    /admin/doctors/{id}/edit       → Admin\DoctorController@edit
PUT    /admin/doctors/{id}            → Admin\DoctorController@update
DELETE /admin/doctors/{id}            → Admin\DoctorController@destroy

-- Service Management
GET    /admin/services                → Admin\ServiceController@index
... (CRUD sama seperti di atas)

-- Schedule Management
GET    /admin/schedules               → Admin\ScheduleController@index
POST   /admin/schedules               → Admin\ScheduleController@store
PUT    /admin/schedules/{id}          → Admin\ScheduleController@update
DELETE /admin/schedules/{id}          → Admin\ScheduleController@destroy

-- Reservation Management
GET    /admin/reservations            → Admin\ReservationController@index
GET    /admin/reservations/create     → Admin\ReservationController@create (manual booking)
POST   /admin/reservations            → Admin\ReservationController@store
GET    /admin/reservations/{id}       → Admin\ReservationController@show
PUT    /admin/reservations/{id}/status→ Admin\ReservationController@updateStatus
DELETE /admin/reservations/{id}       → Admin\ReservationController@destroy

-- Medical Record Management (Admin view only)
GET    /admin/medical-records         → Admin\MedicalRecordController@index
GET    /admin/medical-records/{id}    → Admin\MedicalRecordController@show

-- Reports
GET    /admin/reports/customers       → Admin\ReportController@customers
GET    /admin/reports/reservations    → Admin\ReportController@reservations
GET    /admin/reports/medical         → Admin\ReportController@medical

-- Settings
GET    /admin/settings                → Admin\SettingsController@index

### 4. Doctor Routes (Middleware: auth, role:dokter)
```
GET    /doctor                        → Doctor\DashboardController@index

-- Schedule
GET    /doctor/schedule               → Doctor\ScheduleController@index

-- Patients
GET    /doctor/patients               → Doctor\PatientController@index
GET    /doctor/patients/{petId}       → Doctor\PatientController@show (detail hewan + riwayat)

-- Medical Records
GET    /doctor/medical-records        → Doctor\MedicalRecordController@index
GET    /doctor/medical-records/create → Doctor\MedicalRecordController@create
POST   /doctor/medical-records        → Doctor\MedicalRecordController@store
GET    /doctor/medical-records/{id}   → Doctor\MedicalRecordController@show
PUT    /doctor/medical-records/{id}   → Doctor\MedicalRecordController@update (own records only)

-- Profile
GET    /doctor/profile                → Doctor\ProfileController@show
PUT    /doctor/profile                → Doctor\ProfileController@update
```

## Middleware Stack

| Middleware | Tujuan | Diterapkan pada |
|------------|--------|-----------------|
| `auth` | User harus login | Semua route admin & doctor |
| `role:admin` | Hanya admin | `/admin/*` |
| `role:dokter` | Hanya dokter | `/doctor/*` |
| `doctor.ownership` | Dokter hanya akses own reservation/medical record | `/doctor/reservations/*`, `/doctor/medical-records/*` |
| `guest` | User belum login | `/login`, `/register` |
| `csrf` | CSRF protection | Semua POST/PUT/DELETE |

## Named Routes (Contoh)

- `admin.dashboard`
- `admin.customers.index`
- `admin.customers.store`
- `admin.pets.index`
- `admin.doctors.index`
- `admin.services.index`
- `admin.reservations.index`
- `admin.reservations.update-status`
- `admin.medical-records.index`
- `admin.reports.customers`
- `doctor.dashboard`
- `doctor.schedule.index`
- `doctor.patients.index`
- `doctor.medical-records.index`
- `doctor.medical-records.store`
- `public.home`
- `public.reservation.create`
- `public.reservation.store`