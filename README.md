# FormulirKu — Form Builder Web App

Platform web untuk membuat formulir online seperti Google Form & Typeform, dilengkapi admin panel, export data, dan dua tampilan form yang elegan.

🌐 **Live Demo:** [demo-formulirku.arifsiddikm.com](https://demo-formulirku.arifsiddikm.com)

---

## Tech Stack

- **Backend:** PHP 8.3+ · Laravel 12
- **Database:** MySQL / SQLite
- **Frontend:** Tailwind CSS CDN · Alpine.js · SweetAlert2
- **Export:** Laravel Excel (Maatwebsite) · DomPDF (Barryvdh)
- **Font:** Plus Jakarta Sans (Google Fonts)

---

## Fitur

**Untuk Pengguna (User)**
- Register & Login akun
- Buat formulir dengan 2 tampilan: **Google Form style** & **Typeform style**
- Tambah field: Text, Number, Email, Textarea, Select, Radio, Checkbox, File, Quote, Cover, Ending
- Kustomisasi warna background, teks, aksen, dan tombol
- Bagikan formulir via link publik (`/f/{slug}`)
- Lihat dan kelola semua response masuk
- Export response ke **Excel (.xlsx)** atau **PDF**
- Edit profil & ganti password

**Admin Panel** (`/admin`)
- Dashboard statistik (total user, form, response + grafik bulanan)
- Kelola semua pengguna (lihat, hapus)
- Kelola semua formulir (lihat, hapus)
- Edit profil admin

**Publik**
- Isi formulir tanpa perlu login
- Halaman thankyou setelah submit
- Halaman khusus jika form tidak aktif / tutup

---

## Instalasi

```bash
# 1. Clone repo
git clone https://github.com/arifsiddikm/formulirku.git
cd formulirku

# 2. Install PHP dependencies
composer install

# 3. Konfigurasi environment
cp file env to .env and setting your password
php artisan key:generate

# 4. Setup database (MySQL)
# Edit .env: DB_CONNECTION=mysql, DB_DATABASE=formulirku, dll.
php artisan migrate
php artisan db:seed

# 5. Storage link
php artisan storage:link

# 6. Jalankan server
php artisan serve
```

Akses di `http://localhost:8000`

---

## Login

**Admin**
```
URL   : http://localhost:8000/admin
Email : admin@formulirku.com
Pass  : admin123
```

**User Demo**
```
URL   : http://localhost:8000/login
Email : user@formulirku.com
Pass  : user123
```

---

## Konfigurasi MySQL

Edit `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=formulirku
DB_USERNAME=root
DB_PASSWORD=
```

Lalu jalankan:
```bash
php artisan migrate
php artisan db:seed
```

---

## Struktur Folder Utama

```
app/
├── Http/Controllers/
│   ├── Admin/AdminController.php
│   ├── Auth/AuthController.php
│   ├── Form/FormController.php
│   ├── DashboardController.php
│   └── UserProfileController.php
├── Models/
│   ├── Form.php · FormField.php
│   └── FormResponse.php · FormAnswer.php
resources/views/
├── layouts/      → app, dashboard, admin
├── forms/        → create, edit, show, responses, partials
├── admin/        → dashboard, users, forms, profile
├── auth/         → login, register
└── dashboard/    → index, profile
routes/web.php
```

---

### Support me on
<a href="https://saweria.co/arifsiddikm" target="_blank"><img src="https://user-images.githubusercontent.com/26188697/180601310-e82c63e4-412b-4c36-b7b5-7ba713c80380.png" alt="Sawer me" height="41" width="174"></a>
