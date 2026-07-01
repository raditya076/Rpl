<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\JobListing;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Buat Akun HRD
        $hrd = User::create([
            'name'     => 'HRD E-Recruitment',
            'email'    => 'hrd@example.com',
            'password' => Hash::make('Password123!'),
            'role'     => 'hr',
        ]);

        // 2. Buat Akun Pelamar
        $pelamar = User::create([
            'name'     => 'Budi Pelamar',
            'email'    => 'pelamar@example.com',
            'password' => Hash::make('Password123!'),
            'role'     => 'pelamar',
        ]);

        // 3. Buat Beberapa Lowongan Pekerjaan Default oleh HRD
        JobListing::create([
            'created_by'  => $hrd->id,
            'title'       => 'Senior Backend Engineer (Laravel)',
            'description' => "KAMI MENCARI SENIOR BACKEND ENGINEER!\n\nTanggung Jawab:\n- Merancang dan membangun arsitektur backend yang kokoh berbasis Laravel.\n- Mengembangkan API yang aman, cepat, dan terstruktur untuk aplikasi mobile/web.\n- Melakukan optimalisasi query database SQLite/MySQL.\n- Memandu developer junior dalam praktek clean code.\n\nPersyaratan:\n- Pengalaman minimal 3 tahun menggunakan Laravel.\n- Menguasai pemodelan database relational dan konsep OOP.\n- Memahami Git workflow dengan baik.\n- Terbiasa menulis automated testing (PHPUnit) menjadi nilai tambah.",
            'type'        => 'full_time',
            'salary_min'  => 8000000,
            'salary_max'  => 15000000,
            'status'      => 'published',
            'deadline'    => now()->addDays(30),
        ]);

        JobListing::create([
            'created_by'  => $hrd->id,
            'title'       => 'UI/UX Designer Intern',
            'description' => "Kesempatan magang bagi calon desainer berbakat untuk belajar langsung dari industri kreatif.\n\nTanggung Jawab:\n- Membuat wireframe, user flow, dan mock-up UI aplikasi.\n- Merancang prototipe interaktif menggunakan Figma.\n- Melakukan riset pengguna (user research) sederhana.\n- Berkolaborasi dengan tim frontend engineer.\n\nPersyaratan:\n- Mahasiswa aktif atau fresh graduate dari jurusan DKV/Ilmu Komputer/sejenis.\n- Menguasai tools Figma secara mendalam.\n- Memiliki portofolio desain UI/UX yang menarik (wajib disertakan).\n- Bersemangat untuk belajar hal baru dan bisa bekerja dalam tim.",
            'type'        => 'internship',
            'salary_min'  => 2000000,
            'salary_max'  => 4000000,
            'status'      => 'published',
            'deadline'    => now()->addDays(15),
        ]);

        JobListing::create([
            'created_by'  => $hrd->id,
            'title'       => 'Front-End React Engineer (Contract)',
            'description' => "Dicari Front-End React Engineer berpengalaman untuk proyek durasi kontrak 6 bulan.\n\nTanggung Jawab:\n- Menerjemahkan desain Figma menjadi komponen UI React/Vite yang responsif.\n- Melakukan integrasi REST API dengan Axios.\n- Memastikan optimasi performa loading halaman web.\n\nPersyaratan:\n- Menguasai React.js, Tailwind CSS, dan Next.js.\n- Pengalaman mengintegrasikan RESTful API.\n- Mampu bergabung segera.",
            'type'        => 'contract',
            'salary_min'  => 6000000,
            'salary_max'  => 9000000,
            'status'      => 'published',
            'deadline'    => now()->addDays(7),
        ]);
    }
}
