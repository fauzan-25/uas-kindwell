# KindWell - E-Kesehatan Ibu & Anak

![KindWell](https://img.shields.io/badge/version-1.0.0-blue.svg)
![PHP](https://img.shields.io/badge/PHP-7.4+-purple.svg)

## 📋 Deskripsi Proyek

**KindWell** adalah aplikasi web berbasis RESTful API untuk manajemen kesehatan ibu dan anak. Sistem ini memisahkan backend (API) dan frontend (client) dengan arsitektur modern, menggunakan JWT authentication, dan menyediakan fitur CRUD lengkap untuk manajemen pasien, kunjungan, dan artikel edukasi.

### Tujuan
- ✅ Memberikan akses edukasi kesehatan ibu & anak
- ✅ Mempermudah pencatatan kunjungan dan pemeriksaan
- ✅ Mendukung digitalisasi layanan kesehatan
- ✅ Implementasi RESTful API modern dengan JWT authentication

---

## 🚀 Fitur Utama

### Backend (RESTful API)
- ✅ **25+ API Endpoints** dengan routing RESTful
- ✅ **JWT Authentication** (Access Token + Refresh Token)
- ✅ **CRUD Operations** untuk Users, Patients, Visits, Articles
- ✅ **Role-Based Access Control** (Admin/Bidan dan Ibu/Pasien)
- ✅ **Input Validation** dengan middleware
- ✅ **Error Handling** dengan HTTP Status Codes
- ✅ **JSON Response** format standar
- ✅ **Pagination** untuk data besar
- ✅ **Search Functionality** untuk patients dan articles

### Frontend (Client Web)
- ✅ **Pure HTML/CSS/JavaScript** (No PHP di client)
- ✅ **Modern UI** dengan gradient design dan animations
- ✅ **Responsive Design** (Mobile, Tablet, Desktop)
- ✅ **Dashboard** dengan statistik real-time
- ✅ **CRUD Interface** dengan modal untuk create/edit
- ✅ **Toast Notifications** untuk feedback
- ✅ **Client-side Validation**
- ✅ **Auto Token Management**

---

## 🛠️ Teknologi yang Digunakan

### Backend
- **PHP Native** (7.4+)
- **MySQL/MariaDB** untuk database
- **JWT** untuk authentication
- **PDO** dengan Prepared Statements
- **Apache** dengan mod_rewrite

### Frontend
- **HTML5** Semantic
- **CSS3** (Flexbox/Grid, Gradients, Animations)
- **JavaScript** (ES6+, Fetch API)
- **LocalStorage** untuk token management

---

## 📁 Struktur Proyek

```
kind-well/
├── server/                      # Backend API
│   ├── api/
│   │   ├── JWT.php             # JWT token handler
│   │   ├── Response.php        # JSON response helper
│   │   └── Router.php          # API routing
│   ├── config/
│   │   ├── db.php              # Database connection
│   │   └── constants.php       # App constants
│   ├── controllers/
│   │   ├── AuthController.php  # Authentication
│   │   ├── UserController.php  # User management
│   │   ├── PatientController.php
│   │   ├── VisitController.php
│   │   ├── ArticleController.php
│   │   └── DashboardController.php
│   ├── middleware/
│   │   ├── AuthMiddleware.php  # JWT verification
│   │   └── ValidationMiddleware.php
│   ├── models/
│   │   ├── User.php
│   │   ├── Patient.php
│   │   ├── Visit.php
│   │   └── Article.php
│   ├── .htaccess               # Apache rewrite rules
│   └── index.php               # API entry point
│
├── clients/                     # Frontend Client
│   ├── js/
│   │   ├── api-client.js       # API communication
│   │   ├── auth.js             # Authentication utilities
│   │   └── ui-utils.js         # UI helpers
│   ├── views/
│   │   ├── auth/
│   │   │   ├── login.html
│   │   │   └── register.html
│   │   ├── dashboard/
│   │   │   └── dashboard.html
│   │   ├── patients/
│   │   │   └── index.html
│   │   ├── visits/
│   │   │   └── index.html
│   │   └── articles/
│   │       └── index.html
│   ├── assets/
│   │   └── css/
│   │       └── style.css
│   └── index.html              # Landing page
│
├── schema.sql                   # Database schema
├── API_DOCUMENTATION.md         # API documentation
└── README.md                    # This file
```

---

## 📦 Instalasi

### Prerequisites
- XAMPP/Laragon (Apache + MySQL + PHP 7.4+)
- Web browser modern (Chrome, Firefox, Edge)
- Text editor (VS Code, Sublime, dll)

### Langkah Instalasi

1. **Clone/Download Project**
   ```bash
   # Clone ke folder htdocs XAMPP
   cd C:\xampp\htdocs
   git clone <repository-url> kind-well
   
   # Atau download dan extract ke C:\xampp\htdocs\kind-well
   ```

2. **Setup Database**
   - Buka phpMyAdmin (http://localhost/phpmyadmin)
   - Import file `schema.sql`
   - Database `kindwell` akan otomatis dibuat

3. **Konfigurasi Database** (Opsional)
   - Edit `server/config/db.php` jika perlu ubah kredensial database
   ```php
   $host = 'localhost';
   $dbname = 'kindwell';
   $username = 'root';
   $password = '';
   ```

4. **Start Server**
   - Jalankan Apache dan MySQL di XAMPP Control Panel
   - Pastikan Apache berjalan di port 80

5. **Akses Aplikasi**
   - Frontend: http://localhost/kind-well/clients/index.html
   - API Base URL: http://localhost/kind-well/server

---

## 🎯 Cara Penggunaan

### 1. Register Akun
- Buka http://localhost/kind-well/clients/index.html
- Klik "Daftar Sekarang"
- Isi form registrasi (pilih role: Ibu atau Bidan)
- Klik "Daftar"

### 2. Login
- Klik "Masuk" di halaman utama
- Masukkan email dan password
- Sistem akan redirect ke dashboard

### 3. Dashboard
- Lihat statistik total pasien, kunjungan, artikel
- Akses menu navigasi untuk CRUD operations

### 4. Manajemen Data (Admin/Bidan)
- **Pasien**: Tambah, edit, hapus data pasien
- **Kunjungan**: Catat pemeriksaan dengan data kesehatan
- **Artikel**: Buat dan kelola artikel edukasi

---

## 🔐 API Testing

### Menggunakan Postman

1. **Health Check**
   ```
   GET http://localhost/kind-well/server/api/health
   ```

2. **Register**
   ```
   POST http://localhost/kind-well/server/api/auth/register
   Body (JSON):
   {
     "name": "Test User",
     "email": "test@example.com",
     "password": "password123",
     "role": "bidan"
   }
   ```

3. **Login**
   ```
   POST http://localhost/kind-well/server/api/auth/login
   Body (JSON):
   {
     "email": "test@example.com",
     "password": "password123"
   }
   ```
   Copy token dari response

4. **Get Patients** (dengan token)
   ```
   GET http://localhost/kind-well/server/api/patients
   Headers:
   Authorization: Bearer <your_token_here>
   ```

Lihat [API_DOCUMENTATION.md](API_DOCUMENTATION.md) untuk dokumentasi lengkap semua endpoints.

---

## 📊 Database Schema

### Tables
- **users**: User accounts (id, name, email, password, role)
- **patients**: Patient data (id, name, nik, age, address, phone)
- **visits**: Visit records (id, patient_id, visit_date, weight, blood_pressure, notes)
- **articles**: Educational articles (id, title, content, author_id, image)

---

## 🔒 Keamanan

- ✅ **JWT Authentication** dengan expiry time
- ✅ **Password Hashing** menggunakan `password_hash()`
- ✅ **Prepared Statements** untuk prevent SQL Injection
- ✅ **Input Validation** di client dan server
- ✅ **CORS Headers** untuk API security
- ✅ **Role-Based Access Control**

---

## 👥 Tim Pengembang

- **Frontend**: Azizah, Fauzan, Destri
- **Backend**: Dimas Aprilino, Elghiariel, Dinda
- **Style CSS**: Fauzan
- **Refactoring to RESTful API**: Full Team

---

## 📝 Lisensi

Project ini dibuat untuk kebutuhan pembelajaran dan pengembangan.

---

## 📞 Support

Jika ada pertanyaan atau issues, silakan hubungi tim pengembang atau buat issue di repository.

---

## 🎓 Catatan Proyek UAS

### Spesifikasi yang Dipenuhi:

✅ **Arsitektur RESTful API** dengan pemisahan client-server  
✅ **Format Response JSON** untuk semua endpoint  
✅ **HTTP Methods**: GET, POST, PUT, DELETE  
✅ **Autentikasi JWT** dengan access & refresh token  
✅ **Validasi Data** di client dan server  
✅ **Error Handling** dengan HTTP Status Codes  
✅ **Dokumentasi API** lengkap dengan contoh request/response  
✅ **CRUD Operations** untuk semua entitas  
✅ **Frontend** pure HTML/CSS/JavaScript  
✅ **Database** relasional dengan foreign keys  

### Fitur Tambahan:
- Dashboard dengan statistik real-time
- Search functionality
- Pagination
- Role-based access control
- Modern UI dengan animations
- Responsive design
- Toast notifications

---

**KindWell** - Mendukung Kesehatan Ibu & Anak dengan Teknologi Modern 🤱
