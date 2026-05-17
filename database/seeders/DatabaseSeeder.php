<?php

namespace Database\Seeders;

use App\Models\Form;
use App\Models\FormAnswer;
use App\Models\FormField;
use App\Models\FormResponse;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ==========================================
        // ADMIN ACCOUNTS
        // ==========================================
        User::create([
            'name'              => 'Administrator',
            'email'             => 'admin@formulirku.com',
            'password'          => Hash::make('admin123'),
            'role'              => 'admin',
            'email_verified_at' => now(),
        ]);

        User::create([
            'name'              => 'Super Admin',
            'email'             => 'superadmin@formulirku.com',
            'password'          => Hash::make('admin123'),
            'role'              => 'admin',
            'email_verified_at' => now(),
        ]);

        // ==========================================
        // USER ACCOUNTS
        // ==========================================
        $demo  = User::create(['name' => 'Demo User',        'email' => 'user@formulirku.com',  'password' => Hash::make('user123'),  'role' => 'user', 'email_verified_at' => now()]);
        $budi  = User::create(['name' => 'Budi Santoso',     'email' => 'budi@gmail.com',        'password' => Hash::make('password'), 'role' => 'user', 'email_verified_at' => now()]);
        $siti  = User::create(['name' => 'Siti Rahayu',      'email' => 'siti@gmail.com',        'password' => Hash::make('password'), 'role' => 'user', 'email_verified_at' => now()]);
        $andi  = User::create(['name' => 'Andi Prasetyo',    'email' => 'andi@gmail.com',        'password' => Hash::make('password'), 'role' => 'user', 'email_verified_at' => now()]);
        $rizky = User::create(['name' => 'Rizky Firmansyah', 'email' => 'rizky@gmail.com',       'password' => Hash::make('password'), 'role' => 'user', 'email_verified_at' => now()]);

        // ── DEMO USER: 3 form ──────────────────────────────────────────────

        // Form D1: Feedback Produk (google style)
        $fd1 = $this->createForm($demo->id, [
            'title'       => 'Feedback Produk FormulirKu',
            'description' => 'Bantu kami tahu pengalaman Anda menggunakan FormulirKu.',
            'style'       => 'google',
            'created_at'  => now()->subDays(12),
        ]);
        $fd1f = $this->createFields($fd1, [
            ['type' => 'text',     'label' => 'Nama Anda',                       'required' => false, 'order' => 1, 'placeholder' => 'Boleh anonim'],
            ['type' => 'radio',    'label' => 'Seberapa mudah membuat formulir?', 'required' => true,  'order' => 2, 'options' => ['Sangat Mudah', 'Mudah', 'Cukup', 'Sulit', 'Sangat Sulit']],
            ['type' => 'checkbox', 'label' => 'Fitur favorit Anda',              'required' => false, 'order' => 3, 'options' => ['Form Builder', 'Tampilan Typeform', 'Export Excel', 'Export PDF', 'Statistik Response']],
            ['type' => 'radio',    'label' => 'Apakah Anda akan rekomendasikan?', 'required' => true,  'order' => 4, 'options' => ['Pasti', 'Mungkin', 'Tidak']],
            ['type' => 'textarea', 'label' => 'Saran untuk kami',                'required' => false, 'order' => 5, 'placeholder' => 'Tulis saran Anda...'],
        ]);
        $this->createResponses($fd1, $fd1f, [
            ['Arif',      null, ['Arif',      'Sangat Mudah', 'Form Builder,Export Excel',                    'Pasti',   'Tambah fitur kolaborasi tim dong!']],
            ['Hana',      null, ['Hana',      'Mudah',        'Tampilan Typeform',                            'Pasti',   '']],
            ['',          null, ['',           'Cukup',        'Export PDF',                                  'Mungkin', 'UI agak bingung awalnya tapi lama-lama oke']],
            ['Wahyu',     null, ['Wahyu',      'Mudah',        'Form Builder,Tampilan Typeform,Export Excel',  'Pasti',   'Mantap! Terus update ya']],
            ['Rina Sari', null, ['Rina Sari',  'Sangat Mudah', 'Statistik Response',                         'Pasti',   'Coba tambah notifikasi email tiap ada response baru']],
        ]);

        // Form D2: Pendaftaran Kelas Online (typeform style)
        $fd2 = $this->createForm($demo->id, [
            'title'       => 'Pendaftaran Kelas Online PHP & Laravel',
            'description' => 'Daftarkan diri Anda ke kelas intensif PHP & Laravel 30 hari. Kuota terbatas!',
            'style'       => 'typeform',
            'bg_color'    => '#0f172a',
            'text_color'  => '#f8fafc',
            'accent_color'=> '#38bdf8',
            'button_color'=> '#0284c7',
            'created_at'  => now()->subDays(7),
        ]);
        $fd2f = $this->createFields($fd2, [
            ['type' => 'text',   'label' => 'Nama Lengkap',          'required' => true,  'order' => 1, 'placeholder' => 'Nama sesuai KTP'],
            ['type' => 'email',  'label' => 'Email Aktif',            'required' => true,  'order' => 2, 'placeholder' => 'email@contoh.com'],
            ['type' => 'text',   'label' => 'No. WhatsApp',           'required' => true,  'order' => 3, 'placeholder' => '08xxxxxxxxxx'],
            ['type' => 'radio',  'label' => 'Level Pemrograman Anda', 'required' => true,  'order' => 4, 'options' => ['Pemula (0-6 bulan)', 'Menengah (6 bln - 2 thn)', 'Mahir (> 2 thn)']],
            ['type' => 'select', 'label' => 'Kelas yang diminati',    'required' => true,  'order' => 5, 'options' => ['PHP Native Dasar', 'Laravel Beginner', 'Laravel Advanced', 'Full Stack (PHP + Vue.js)']],
            ['type' => 'radio',  'label' => 'Waktu belajar per hari', 'required' => true,  'order' => 6, 'options' => ['< 1 jam', '1-2 jam', '2-4 jam', '> 4 jam']],
        ]);
        $this->createResponses($fd2, $fd2f, [
            ['Dika Pratama',   'dika@gmail.com',    ['Dika Pratama',   'dika@gmail.com',    '081234111111', 'Pemula (0-6 bulan)',       'Laravel Beginner',          '1-2 jam']],
            ['Mega Wulandari', 'mega@yahoo.com',    ['Mega Wulandari', 'mega@yahoo.com',    '082345222222', 'Menengah (6 bln - 2 thn)', 'Laravel Advanced',          '2-4 jam']],
            ['Bagas Eko',      'bagas@hotmail.com', ['Bagas Eko',      'bagas@hotmail.com', '083456333333', 'Pemula (0-6 bulan)',       'PHP Native Dasar',          '< 1 jam']],
            ['Laila Nurfitri', 'laila@gmail.com',   ['Laila Nurfitri', 'laila@gmail.com',   '084567444444', 'Mahir (> 2 thn)',          'Full Stack (PHP + Vue.js)', '> 4 jam']],
            ['Tono Susilo',    'tono@gmail.com',    ['Tono Susilo',    'tono@gmail.com',    '085678555555', 'Menengah (6 bln - 2 thn)', 'Laravel Beginner',          '1-2 jam']],
        ]);

        // Form D3: Absensi Harian (google, closed)
        $fd3 = $this->createForm($demo->id, [
            'title'            => 'Absensi Harian Tim Remote',
            'description'      => 'Form check-in harian untuk tim yang bekerja remote.',
            'style'            => 'google',
            'bg_color'         => '#f0fdf4',
            'text_color'       => '#14532d',
            'accent_color'     => '#16a34a',
            'button_color'     => '#15803d',
            'accept_responses' => false,
            'created_at'       => now()->subDays(30),
        ]);
        $fd3f = $this->createFields($fd3, [
            ['type' => 'text',    'label' => 'Nama',                   'required' => true, 'order' => 1],
            ['type' => 'select',  'label' => 'Status Hari Ini',         'required' => true, 'order' => 2, 'options' => ['WFH', 'WFO', 'Sakit', 'Izin', 'Cuti']],
            ['type' => 'text',    'label' => 'Jam Mulai Kerja',         'required' => true, 'order' => 3, 'placeholder' => '08:00'],
            ['type' => 'textarea','label' => 'Rencana Kerja Hari Ini',  'required' => true, 'order' => 4, 'placeholder' => 'List task yang akan dikerjakan'],
        ]);
        $this->createResponses($fd3, $fd3f, [
            ['Arif S', null, ['Arif S', 'WFH',   '08.00', 'Deploy fitur baru, review PR, meeting standup']],
            ['Budi',   null, ['Budi',   'WFO',   '08.30', 'Fixing bug production, koordinasi dengan klien']],
            ['Siti',   null, ['Siti',   'WFH',   '07.45', 'Design mockup halaman dashboard baru']],
            ['Andi',   null, ['Andi',   'Sakit', '-',     'Izin sakit, ada pengganti dari tim lain']],
            ['Rizky',  null, ['Rizky',  'WFH',   '09.00', 'Testing fitur checkout, QA sprint 3']],
        ]);

        // ── BUDI: 2 form ──────────────────────────────────────────────────

        $fb1 = $this->createForm($budi->id, [
            'title'       => 'Pendaftaran Peserta Webinar Laravel 2025',
            'description' => 'Daftarkan diri Anda untuk mengikuti webinar eksklusif Laravel 2025. Terbatas 100 peserta!',
            'style'       => 'google',
            'created_at'  => now()->subDays(20),
        ]);
        $fb1f = $this->createFields($fb1, [
            ['type' => 'text',     'label' => 'Nama Lengkap',        'required' => true,  'order' => 1, 'placeholder' => 'Masukkan nama lengkap Anda'],
            ['type' => 'email',    'label' => 'Alamat Email',         'required' => true,  'order' => 2, 'placeholder' => 'contoh@email.com'],
            ['type' => 'text',     'label' => 'Nomor WhatsApp',       'required' => true,  'order' => 3, 'placeholder' => '08xxxxxxxxxx'],
            ['type' => 'select',   'label' => 'Profesi',              'required' => true,  'order' => 4, 'options' => ['Mahasiswa', 'Developer', 'Desainer', 'Pengusaha', 'Lainnya']],
            ['type' => 'radio',    'label' => 'Pengalaman Laravel',   'required' => true,  'order' => 5, 'options' => ['Belum pernah', '< 1 tahun', '1-3 tahun', '> 3 tahun']],
            ['type' => 'textarea', 'label' => 'Harapan dari Webinar', 'required' => false, 'order' => 6, 'placeholder' => 'Tuliskan harapan Anda...'],
        ]);
        $this->createResponses($fb1, $fb1f, [
            ['Ahmad Fauzi',   'ahmad@gmail.com',  ['Ahmad Fauzi',   'ahmad@gmail.com',  '081234567890', 'Developer', '1-3 tahun',    'Ingin belajar fitur terbaru Laravel']],
            ['Linda Sari',    'linda@gmail.com',  ['Linda Sari',    'linda@gmail.com',  '082345678901', 'Mahasiswa', 'Belum pernah', 'Belajar dari nol tentang Laravel']],
            ['Hendra Wijaya', 'hendra@gmail.com', ['Hendra Wijaya', 'hendra@gmail.com', '083456789012', 'Pengusaha', '< 1 tahun',   'Mau bikin sistem internal perusahaan']],
            ['Fajar Setiawan','fajar@yahoo.com',  ['Fajar Setiawan','fajar@yahoo.com',  '084567890123', 'Developer', '> 3 tahun',   'Deep dive ke Livewire & Filament']],
        ]);

        $fb2 = $this->createForm($budi->id, [
            'title'       => 'Survey Kepuasan Pelanggan',
            'description' => 'Bantu kami meningkatkan layanan dengan mengisi survey singkat ini.',
            'style'       => 'typeform',
            'bg_color'    => '#1e1b4b',
            'text_color'  => '#ffffff',
            'accent_color'=> '#a78bfa',
            'button_color'=> '#7c3aed',
            'created_at'  => now()->subDays(10),
        ]);
        $fb2f = $this->createFields($fb2, [
            ['type' => 'text',     'label' => 'Nama Anda',                                'required' => false, 'order' => 1, 'placeholder' => 'Boleh anonim'],
            ['type' => 'radio',    'label' => 'Seberapa puas Anda dengan layanan kami?',  'required' => true,  'order' => 2, 'options' => ['Sangat Puas', 'Puas', 'Cukup', 'Tidak Puas', 'Sangat Tidak Puas']],
            ['type' => 'checkbox', 'label' => 'Apa yang paling Anda sukai?',             'required' => false, 'order' => 3, 'options' => ['Kecepatan Layanan', 'Kualitas Produk', 'Harga Terjangkau', 'Pelayanan CS', 'Kemudahan Pemesanan']],
            ['type' => 'number',   'label' => 'Nilai 1-10 untuk kami',                    'required' => true,  'order' => 4, 'placeholder' => '1 - 10'],
            ['type' => 'textarea', 'label' => 'Saran atau kritik Anda',                   'required' => false, 'order' => 5, 'placeholder' => 'Tulis saran Anda di sini...'],
        ]);
        $this->createResponses($fb2, $fb2f, [
            ['',           null, ['',           'Sangat Puas', 'Kecepatan Layanan,Harga Terjangkau', '9',  'Pertahankan terus!']],
            ['Ratna Dewi', null, ['Ratna Dewi', 'Puas',        'Kualitas Produk',                   '8',  'Tolong tambah metode pembayaran']],
            ['Joko Susilo', null,['Joko Susilo','Cukup',        'Pelayanan CS',                     '6',  'CS kurang responsif di malam hari']],
            ['Mega Putri',  null,['Mega Putri', 'Sangat Puas', 'Kecepatan Layanan,Kualitas Produk', '10', '']],
            ['',            null,['',           'Tidak Puas',  'Harga Terjangkau',                  '4',  'Pengiriman terlalu lama']],
        ]);

        // ── SITI: 1 form ──────────────────────────────────────────────────

        $fs1 = $this->createForm($siti->id, [
            'title'       => 'Formulir Pendaftaran Lomba Essay Nasional',
            'description' => 'Pendaftaran peserta Lomba Essay Nasional 2025 tingkat mahasiswa se-Indonesia.',
            'style'       => 'google',
            'bg_color'    => '#f0fdf4',
            'text_color'  => '#14532d',
            'accent_color'=> '#16a34a',
            'button_color'=> '#15803d',
            'created_at'  => now()->subDays(5),
        ]);
        $fs1f = $this->createFields($fs1, [
            ['type' => 'text',   'label' => 'Nama Lengkap',    'required' => true, 'order' => 1],
            ['type' => 'email',  'label' => 'Email Aktif',      'required' => true, 'order' => 2],
            ['type' => 'text',   'label' => 'Asal Universitas', 'required' => true, 'order' => 3],
            ['type' => 'text',   'label' => 'Program Studi',    'required' => true, 'order' => 4],
            ['type' => 'number', 'label' => 'Semester',         'required' => true, 'order' => 5],
            ['type' => 'text',   'label' => 'Judul Essay',      'required' => true, 'order' => 6],
            ['type' => 'radio',  'label' => 'Tema Essay',       'required' => true, 'order' => 7, 'options' => ['Teknologi & Inovasi', 'Lingkungan Hidup', 'Pendidikan', 'Ekonomi Kreatif', 'Kesehatan Masyarakat']],
        ]);
        $this->createResponses($fs1, $fs1f, [
            ['Ahmad Zaki',    'zaki@ui.ac.id',    ['Ahmad Zaki',    'zaki@ui.ac.id',    'Universitas Indonesia',   'Ilmu Komputer',       '5', 'AI untuk Masa Depan Pendidikan', 'Teknologi & Inovasi']],
            ['Putri Amalia',  'putri@ugm.ac.id',  ['Putri Amalia',  'putri@ugm.ac.id',  'Universitas Gadjah Mada', 'Teknik Lingkungan',   '3', 'Krisis Air Bersih di 2050',      'Lingkungan Hidup']],
            ['Bagas Nugroho', 'bagas@its.ac.id',  ['Bagas Nugroho', 'bagas@its.ac.id',  'ITS Surabaya',            'Teknik Industri',     '7', 'Optimasi Rantai Pasok UMKM',     'Ekonomi Kreatif']],
            ['Sari Novita',   'sari@unair.ac.id', ['Sari Novita',   'sari@unair.ac.id', 'Universitas Airlangga',   'Kesehatan Masyarakat','4', 'Peran Puskesmas di Era Digital', 'Kesehatan Masyarakat']],
        ]);

        // ── ANDI: 1 form (inactive) ────────────────────────────────────────

        $this->createForm($andi->id, [
            'title'            => 'Kuis Pengetahuan Umum',
            'description'      => 'Uji pengetahuan umum Anda dalam 5 pertanyaan singkat!',
            'style'            => 'typeform',
            'bg_color'         => '#0f172a',
            'text_color'       => '#f8fafc',
            'accent_color'     => '#38bdf8',
            'button_color'     => '#0284c7',
            'is_active'        => false,
            'accept_responses' => false,
            'created_at'       => now()->subDays(30),
        ]);

        // ── RIZKY: 1 form ──────────────────────────────────────────────────

        $fr1 = $this->createForm($rizky->id, [
            'title'       => 'Form Pemesanan Katering',
            'description' => 'Pesan paket katering untuk acara Anda. Kami siap melayani 50-500 orang.',
            'style'       => 'google',
            'bg_color'    => '#fff7ed',
            'text_color'  => '#431407',
            'accent_color'=> '#ea580c',
            'button_color'=> '#c2410c',
            'created_at'  => now()->subDays(3),
        ]);
        $fr1f = $this->createFields($fr1, [
            ['type' => 'text',     'label' => 'Nama Pemesan',   'required' => true,  'order' => 1],
            ['type' => 'text',     'label' => 'No. Telepon',     'required' => true,  'order' => 2],
            ['type' => 'text',     'label' => 'Nama Acara',      'required' => true,  'order' => 3],
            ['type' => 'text',     'label' => 'Tanggal Acara',   'required' => true,  'order' => 4, 'placeholder' => 'DD/MM/YYYY'],
            ['type' => 'text',     'label' => 'Lokasi Acara',    'required' => true,  'order' => 5],
            ['type' => 'number',   'label' => 'Jumlah Tamu',     'required' => true,  'order' => 6, 'placeholder' => 'Minimal 50 orang'],
            ['type' => 'select',   'label' => 'Paket Katering',  'required' => true,  'order' => 7, 'options' => ['Paket Nasi Box (Rp 35.000/pax)', 'Paket Prasmanan Hemat (Rp 75.000/pax)', 'Paket Prasmanan Premium (Rp 150.000/pax)', 'Paket Fine Dining (Rp 300.000/pax)']],
            ['type' => 'textarea', 'label' => 'Catatan Khusus',  'required' => false, 'order' => 8, 'placeholder' => 'Alergi makanan, permintaan khusus, dll.'],
        ]);
        $this->createResponses($fr1, $fr1f, [
            ['Hana Permata',     null, ['Hana Permata',     '087712345678', 'Pernikahan Hana & Dika', '14/06/2025', 'Gedung Graha Pertiwi Cilegon', '200', 'Paket Prasmanan Premium (Rp 150.000/pax)', 'Mohon siapkan menu tanpa babi']],
            ['PT. Maju Bersama', null, ['PT. Maju Bersama', '02112345678',  'Family Gathering',       '22/06/2025', 'Pantai Anyer Resort',          '150', 'Paket Prasmanan Hemat (Rp 75.000/pax)',    '']],
            ['Yayan Ruhiyan',    null, ['Yayan Ruhiyan',    '081398765432', 'Syukuran Wisuda',        '30/05/2025', 'Rumah Jl. Sudirman No. 12',    '80',  'Paket Nasi Box (Rp 35.000/pax)',           'Tolong sertakan minuman teh botol']],
        ]);

        // ==========================================
        // SUMMARY
        // ==========================================
        $this->command->info('');
        $this->command->info('✅ Seeder selesai!');
        $this->command->table(
            ['Role', 'Email', 'Password', 'Form'],
            [
                ['Admin', 'admin@formulirku.com',      'admin123', '-'],
                ['Admin', 'superadmin@formulirku.com', 'admin123', '-'],
                ['User',  'user@formulirku.com',       'user123',  '3 form'],
                ['User',  'budi@gmail.com',             'password', '2 form'],
                ['User',  'siti@gmail.com',             'password', '1 form'],
                ['User',  'andi@gmail.com',             'password', '1 form (inactive)'],
                ['User',  'rizky@gmail.com',            'password', '1 form'],
            ]
        );
    }

    // ==========================================
    // PRIVATE HELPERS
    // ==========================================

    private function createForm(int $userId, array $data): Form
    {
        return Form::create(array_merge([
            'user_id'              => $userId,
            'slug'                 => Str::slug($data['title'] ?? 'form') . '-' . Str::random(6),
            'style'                => 'google',
            'bg_color'             => '#ffffff',
            'text_color'           => '#111827',
            'accent_color'         => '#6366f1',
            'button_color'         => '#6366f1',
            'is_active'            => true,
            'accept_responses'     => true,
            'confirmation_message' => 'Terima kasih! Jawaban Anda telah diterima.',
        ], $data));
    }

    private function createFields(Form $form, array $fields): array
    {
        $models = [];
        foreach ($fields as $field) {
            $models[] = FormField::create([
                'form_id'     => $form->id,
                'type'        => $field['type'],
                'label'       => $field['label'],
                'placeholder' => $field['placeholder'] ?? null,
                'required'    => $field['required'],
                'order'       => $field['order'],
                // PENTING: pass array langsung — jangan json_encode() manual.
                // Model sudah punya cast 'options' => 'array', Laravel otomatis encode.
                // Kalau json_encode() dulu, tersimpan sebagai double-encoded string
                // dan saat di-foreach di blade error "foreach argument must be array|object".
                'options'     => $field['options'] ?? null,
            ]);
        }
        return $models;
    }

    private function createResponses(Form $form, array $fieldModels, array $respondents): void
    {
        foreach ($respondents as [$name, $email, $answers]) {
            $response = FormResponse::create([
                'form_id'          => $form->id,
                'respondent_name'  => $name ?: null,
                'respondent_email' => $email,
                'ip_address'       => rand(100, 200) . '.' . rand(1, 255) . '.' . rand(1, 255) . '.' . rand(1, 255),
                'user_agent'       => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)',
                'created_at'       => now()->subDays(rand(0, 10))->subHours(rand(0, 23)),
            ]);
            foreach ($fieldModels as $i => $field) {
                FormAnswer::create([
                    'form_response_id' => $response->id,
                    'form_field_id'    => $field->id,
                    'value'            => $answers[$i] ?? '',
                ]);
            }
        }
    }
}
