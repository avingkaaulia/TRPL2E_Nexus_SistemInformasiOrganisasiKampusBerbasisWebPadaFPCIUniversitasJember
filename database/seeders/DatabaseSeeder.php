<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Data awal supaya instalasi baru langsung bisa dipakai tanpa dump SQL.
     * Seeder aman dijalankan ulang karena memakai updateOrInsert / pengecekan data.
     */
    public function run()
    {
        $this->seedRoles();
        $this->seedKategori();
        $this->seedMenu();
        $this->seedKontak();
        $this->seedDivisi();
        $this->seedPendaftaran();

        // Akun contoh hanya dibuat di lingkungan lokal / testing, tidak di produksi.
        if (!app()->environment('production')) {
            $this->seedAkunContoh();
        }
    }

    private function seedRoles()
    {
        DB::table('roles')->updateOrInsert(['id_role' => 1], ['nama_role' => 'admin']);
        DB::table('roles')->updateOrInsert(['id_role' => 2], ['nama_role' => 'anggota']);
    }

    private function seedKategori()
    {
        // Urutan penting: 'writings' harus berada di id 4 (dipakai sebagai cadangan di WritingsController).
        $utama = ['about', 'event', 'program', 'writings', 'carousel', 'carousel_home', 'carousel_about',
                  'carousel_kegiatan', 'carousel_writings', 'carousel_contact'];
        foreach ($utama as $i => $nama) {
            DB::table('post_category')->updateOrInsert(
                ['id_category' => $i + 1],
                ['category_name' => $nama, 'parent_id' => null]
            );
        }

        $idWritings = DB::table('post_category')->where('category_name', 'writings')->value('id_category');
        $idEvent = DB::table('post_category')->where('category_name', 'event')->value('id_category');
        $idProgram = DB::table('post_category')->where('category_name', 'program')->value('id_category');

        $sub = [
            [$idWritings, ['Foreign Policy', 'Economy', 'Security', 'Technology', 'Open Submission']],
            [$idEvent, ['Event Reguler', 'Event Unggulan']],
            [$idProgram, ['Sedang Berlangsung', 'Sedang Direncanakan', 'Selesai']],
        ];
        foreach ($sub as [$parent, $namaSub]) {
            foreach ($namaSub as $nama) {
                DB::table('post_category')->updateOrInsert(
                    ['category_name' => $nama, 'parent_id' => $parent],
                    ['category_name' => $nama, 'parent_id' => $parent]
                );
            }
        }
    }

    private function seedMenu()
    {
        if (DB::table('menu')->count() > 0) {
            return;
        }
        DB::table('menu')->insert([
            ['menu_label' => 'Home', 'id_menu_parent' => 0, 'link' => '/'],
            ['menu_label' => 'About', 'id_menu_parent' => 0, 'link' => '/about'],
            ['menu_label' => 'Writings', 'id_menu_parent' => 0, 'link' => '/writings'],
            ['menu_label' => 'Events & Programs', 'id_menu_parent' => 0, 'link' => '/events'],
            ['menu_label' => 'Contact', 'id_menu_parent' => 0, 'link' => '/contact'],
        ]);
    }

    private function seedKontak()
    {
        if (DB::table('contact')->count() > 0) {
            return;
        }
        DB::table('contact')->insert([
            'email' => 'fpci.unej@gmail.com',
            'no_hp' => '',
            'alamat' => 'Jl. Kalimantan No.37, Tegal Boto Lor, Sumbersari, Kabupaten Jember, Jawa Timur 68121',
            'instagram' => 'https://www.instagram.com/fpciunej',
        ]);
    }

    private function seedDivisi()
    {
        foreach (['Badan Pengurus Harian', 'Hubungan Masyarakat', 'Riset dan Kajian', 'Event dan Program'] as $nama) {
            DB::table('divisi')->updateOrInsert(['nama_divisi' => $nama], ['nama_divisi' => $nama]);
        }
    }

    private function seedPendaftaran()
    {
        DB::table('pendaftaran_config')->updateOrInsert(['id_config' => 1], [
            'is_open' => 0,
            'welcome_text' => 'Selamat datang calon anggota FPCI UNEJ. Isi data diri Anda dengan lengkap dan benar.',
            'closing_text' => 'Pendaftaran sedang ditutup.',
            'updated_at' => now(),
        ]);

        if (DB::table('form_fields')->count() === 0) {
            DB::table('form_fields')->insert([
                ['field_name' => 'nama', 'field_label' => 'Nama Lengkap', 'field_type' => 'text', 'is_required' => 1, 'placeholder' => 'Masukkan nama lengkap Anda', 'sort_order' => 1, 'is_active' => 1],
                ['field_name' => 'email', 'field_label' => 'Email', 'field_type' => 'email', 'is_required' => 1, 'placeholder' => 'email@example.com', 'sort_order' => 2, 'is_active' => 1],
                ['field_name' => 'nim', 'field_label' => 'NIM', 'field_type' => 'text', 'is_required' => 1, 'placeholder' => 'Masukkan NIM Anda', 'sort_order' => 3, 'is_active' => 1],
                ['field_name' => 'no_hp', 'field_label' => 'No. HP / WhatsApp', 'field_type' => 'tel', 'is_required' => 1, 'placeholder' => '08xxxxxxxxxx', 'sort_order' => 4, 'is_active' => 1],
            ]);
        }

        if (DB::table('jenis_berkas')->count() === 0) {
            DB::table('jenis_berkas')->insert([
                ['nama_jenis' => 'Pas Foto', 'is_required' => 1, 'file_type' => 'jpg,png', 'max_size' => 2048],
                ['nama_jenis' => 'KTM', 'is_required' => 1, 'file_type' => 'jpg,png,pdf', 'max_size' => 2048],
                ['nama_jenis' => 'CV', 'is_required' => 0, 'file_type' => 'pdf', 'max_size' => 5120],
            ]);
        }
    }

    private function seedAkunContoh()
    {
        $akun = [
            ['username' => 'admin', 'email' => 'admin@fpci.test', 'nama' => 'Admin FPCI', 'id_role' => 1],
            ['username' => 'anggota', 'email' => 'anggota@fpci.test', 'nama' => 'Anggota FPCI', 'id_role' => 2],
        ];
        foreach ($akun as $a) {
            if (!DB::table('users')->where('email', $a['email'])->exists()) {
                DB::table('users')->insert($a + [
                    'password' => Hash::make('password123'),
                    'tanggal_daftar' => now()->toDateString(),
                ]);
            }
        }
    }
}
