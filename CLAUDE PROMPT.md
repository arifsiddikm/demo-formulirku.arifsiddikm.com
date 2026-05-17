# CLAUDE PROMPT — FormulirKu (PRD Lengkap)

> Upload file ini + source code ke sesi baru Claude untuk melanjutkan pengembangan dengan konteks penuh.

---

## Identitas Proyek

| Key | Value |
|-----|-------|
| Nama | FormulirKu |
| Konsep | Web form builder — user bisa buat formulir seperti Google Form atau Typeform |
| Demo | https://demo-formulirku.arifsiddikm.com |
| Stack | Laravel 12 · PHP 8.3 · MySQL · Tailwind CSS CDN · Alpine.js · SweetAlert2 |
| Export | Maatwebsite Excel · DomPDF |

---

## Struktur Database

### Tabel `users`
```
id, name, email, email_verified_at, password, role (admin|user), avatar, remember_token, timestamps
```

### Tabel `forms`
```
id, user_id (FK), title, description, slug (unique), style (google|typeform),
cover_image, bg_color, text_color, accent_color, button_color,
is_active (bool), accept_responses (bool), confirmation_message, timestamps
```

### Tabel `form_fields`
```
id, form_id (FK), type (text|number|email|textarea|select|radio|checkbox|file|quote|cover|ending),
label, description, placeholder, required (bool), order (int), options (json), settings (json), timestamps
```

### Tabel `form_responses`
```
id, form_id (FK), respondent_name, respondent_email, ip_address, user_agent, timestamps
```

### Tabel `form_answers`
```
id, form_response_id (FK), form_field_id (FK), value (text), file_path, timestamps
```

---

## Models & Relasi

- `User` → hasMany `Form`
- `Form` → belongsTo `User`, hasMany `FormField`, hasMany `FormResponse`
- `FormField` → belongsTo `Form`
- `FormResponse` → belongsTo `Form`, hasMany `FormAnswer`
- `FormAnswer` → belongsTo `FormResponse`, belongsTo `FormField`

`Form` auto-generate slug dari title + random 6 char saat creating.

---

## Route Structure

```
GET  /                          → landing (home)
GET  /login                     → showLogin
POST /login                     → login
GET  /register                  → showRegister
POST /register                  → register
POST /logout                    → logout

GET  /f/{slug}                  → forms.show   (publik, isi form)
POST /f/{slug}                  → forms.submit
GET  /f/{slug}/thanks           → forms.thankyou

--- middleware: auth ---
GET  /dashboard                 → dashboard
GET  /profile                   → profil user
PUT  /profile                   → update profil
GET  /forms/create              → buat form baru
POST /forms                     → store form
GET  /forms/{form}/edit         → edit form + field builder
PUT  /forms/{form}              → update form
DELETE /forms/{form}            → hapus form
POST /forms/{form}/fields       → save fields (JSON API)
GET  /forms/{form}/responses    → lihat response
GET  /forms/{form}/export/excel → export Excel
GET  /forms/{form}/export/pdf   → export PDF

--- prefix: /admin, middleware: auth + admin ---
GET  /admin                     → admin.dashboard
GET  /admin/users               → admin.users
DELETE /admin/users/{user}      → admin.users.delete
GET  /admin/forms               → admin.forms
DELETE /admin/forms/{form}      → admin.forms.delete
GET  /admin/profile             → admin.profile
PUT  /admin/profile             → admin.profile.update
```

---

## Controllers

### `AuthController`
- `showLogin()` → view `auth.login`
- `login(Request)` → validasi, Auth::attempt, redirect ke dashboard atau admin
- `showRegister()` → view `auth.register`
- `register(Request)` → create user role=user, login, redirect dashboard
- `logout()` → Auth::logout, redirect home

### `DashboardController`
- `index()` → ambil forms milik user, stats, return view `dashboard.index`

### `UserProfileController`
- `show()` → view `dashboard.profile`
- `update(Request)` → update name, email, password (opsional), avatar

### `FormController`
- `create()` → view `forms.create`
- `store(Request)` → validasi, create form, redirect ke edit
- `edit(Form)` → authorize, return view `forms.edit` dengan fields
- `update(Request, Form)` → update setting form
- `destroy(Form)` → hapus form + cascade
- `saveFields(Request, Form)` → terima JSON array fields, sync ke DB
- `show(string $slug)` → tampilkan form publik (cek is_active, accept_responses)
- `submit(Request, string $slug)` → simpan FormResponse + FormAnswer
- `thankyou(string $slug)` → halaman thankyou
- `responses(Form)` → daftar response dengan answers
- `exportExcel(Form)` → download .xlsx via Maatwebsite
- `exportPdf(Form)` → download PDF via DomPDF

### `AdminController`
- `dashboard()` → stats + chart forms per bulan (MySQL-compatible)
- `users(Request)` → list user dengan search + paginate
- `forms(Request)` → list form dengan search + paginate
- `deleteUser(User)` → cek bukan admin, hapus
- `deleteForm(Form)` → hapus
- `profile()` → view `admin.profile`
- `updateProfile(Request)` → update nama, email, password admin

---

## Middleware

### `AdminMiddleware`
```php
if (auth()->check() && auth()->user()->role === 'admin') {
    return $next($request);
}
return redirect('/dashboard');
```
Register di `bootstrap/app.php` dengan alias `admin`.

---

## Views Structure

```
resources/views/
├── landing.blade.php          → halaman publik (hero, fitur, CTA)
├── layouts/
│   ├── app.blade.php          → layout utama (navbar publik + session SweetAlert)
│   ├── dashboard.blade.php    → layout user (sidebar, header)
│   └── admin.blade.php        → layout admin (sidebar dark, header)
├── auth/
│   ├── login.blade.php
│   └── register.blade.php
├── dashboard/
│   ├── index.blade.php        → list form milik user + stats
│   └── profile.blade.php      → edit profil user
├── forms/
│   ├── create.blade.php       → pilih judul + style form
│   ├── edit.blade.php         → field builder drag-drop (JS kompleks)
│   ├── show.blade.php         → redirect ke partial sesuai style
│   ├── responses.blade.php    → tabel response + tombol export
│   ├── thankyou.blade.php
│   ├── closed.blade.php       → accept_responses = false
│   ├── inactive.blade.php     → is_active = false
│   ├── export-pdf.blade.php   → template PDF
│   └── partials/
│       ├── google-view.blade.php    → tampilan isi form ala Google Form
│       ├── typeform-view.blade.php  → tampilan isi form ala Typeform (full screen, satu per satu)
│       └── field-card.blade.php     → card preview field di editor
└── admin/
    ├── dashboard.blade.php    → stats cards + chart
    ├── users.blade.php        → tabel user + search + delete
    ├── forms.blade.php        → tabel form + search + delete
    └── profile.blade.php      → edit profil admin
```

---

## Design System

- **Font:** Plus Jakarta Sans (Google Fonts)
- **Warna utama:** Indigo `#6366f1`
- **Komponen:** Tailwind CSS CDN (tidak ada build step)
- **Alert/Confirm:** SweetAlert2 (CDN)
- **Interaktif:** Alpine.js (CDN)
- **Admin sidebar:** dark (`#111827`), link aktif indigo
- **Form editor:** drag-drop fields, preview real-time, kustomisasi warna per form

---

## Akun Default (setelah `db:seed`)

| Role  | Email                       | Password  |
|-------|-----------------------------|-----------|
| Admin | admin@formulirku.com        | admin123  |
| Admin | superadmin@formulirku.com   | admin123  |
| User  | user@formulirku.com         | user123   |
| User  | budi@gmail.com              | password  |
| User  | siti@gmail.com              | password  |
| User  | andi@gmail.com              | password  |
| User  | dewi@gmail.com              | password  |
| User  | rizky@gmail.com             | password  |

---

## Bug yang Sudah Difix

1. **`Route [admin.profile] not defined`** — Route di dalam `Route::name('admin.')` group tidak boleh pakai nama `admin.profile` lagi, cukup `profile` saja. Jadinya: `->name('profile')` → menghasilkan `admin.profile`. Versi lama salah pakai `->name('admin.profile')` yang menghasilkan `admin.admin.profile`.

---

## Cara Lanjut di Sesi Baru Claude

1. Upload file ZIP source code terbaru
2. Upload file `CLAUDE PROMPT.md` ini
3. Tulis request spesifik, contoh:
   - "Tambahkan fitur duplikat form"
   - "Buat halaman analytics per form"
   - "Tambah field type: rating bintang"
   - "Buat notifikasi email setiap ada response baru"
