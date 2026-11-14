<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Skill;
use App\Models\Project;
use App\Models\Profile;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Certificate;
use App\Models\Post;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Login Admin
        User::firstOrCreate(
            ['name' => 'aprid'],
            [
                'email' => 'admin@portofolio.local',
                'password' => Hash::make('12345678'),
            ]
        );

        // 2. Profil
        Profile::updateOrCreate(
            ['id' => 1],
            [
                'full_name' => 'Apri Mahardika',
                'nickname' => 'Apri',
                'photo' => 'img-diri-2026.jpeg',
                'class' => 'XII',
                'competency' => 'PPLG (Pengembangan Perangkat Lunak & Gim)',
                'tagline' => 'FrontEnd Developer',
                'bio' => 'Siswa SMKN 2 Banjarmasin jurusan PPLG yang berfokus pada FrontEnd Development. Berpengalaman membangun antarmuka website yang responsif, interaktif, dan mudah digunakan menggunakan HTML, CSS, JavaScript, serta Tailwind CSS. Terbiasa mengubah desain menjadi komponen UI yang rapi, menjaga konsistensi tampilan di berbagai ukuran layar, dan terlibat dalam pengembangan beberapa proyek website.',
                'cv_summary' => 'Saya adalah seorang siswa SMK jurusan Pengembangan Perangkat Lunak dan Gim yang memiliki pengalaman dalam mengembangkan website menggunakan HTML, CSS, PHP, MySQL, dan Laravel, lengkap dengan fitur database CRUD serta sistem autentikasi.',
                'birth_place' => 'Banjarmasin',
                'birth_date' => '2008-04-17',
                'address' => 'Jl. Yos Sudarso Gg. 2 No. 110',
                'interests' => 'FrontEnd Development, Web Development, UI/UX, JavaScript, Tailwind CSS, Laravel.',
                'career_goal' => 'Menjadi FrontEnd Developer profesional yang mampu membangun antarmuka web modern, responsif, dan mudah digunakan.',
                'email' => 'apridikam2000@gmail.com',
                'phone' => '6287764040880',
                'github' => 'https://github.com/Fraxity',
                'instagram' => 'https://www.instagram.com/aprimahardika',
                'linkedin' => 'https://www.linkedin.com/in/apri-mahardika-57828b411/',
                'cv_file' => 'cv-apri-mahardika.pdf',
            ]
        );

        // 3. Riwayat Pendidikan
        $educations = [
            ['school' => 'SMKN 2 Banjarmasin', 'major' => 'Website Development', 'start_year' => '2024', 'end_year' => '2027', 'description' => 'Menempuh pendidikan kejuruan di bidang Pengembangan Perangkat Lunak dan Gim dengan fokus pada pengembangan website.', 'is_current' => true, 'sort_order' => 1],
            ['school' => 'SMPIT Nurul Fikri Banjarmasin', 'major' => null, 'start_year' => '2021', 'end_year' => '2024', 'description' => 'Pendidikan menengah pertama.', 'is_current' => false, 'sort_order' => 2],
            ['school' => 'SDIT Nurul Fikri Banjarmasin', 'major' => null, 'start_year' => '2015', 'end_year' => '2021', 'description' => 'Pendidikan dasar.', 'is_current' => false, 'sort_order' => 3],
        ];
        foreach ($educations as $education) {
            Education::updateOrCreate(['school' => $education['school']], $education);
        }

        // 4. Pengalaman Kerja, PLK, Organisasi, Lomba
        $experiences = [
            [
                'title' => 'NOVA',
                'type' => 'work',
                'place' => 'NOVA',
                'role' => 'FrontEnd Developer',
                'start_date' => 'September 2025',
                'end_date' => 'Juni 2026',
                'description' => 'Mengembangkan website LMS (Learning Management System) dengan fokus pada antarmuka pengguna yang responsif, komponen interaktif, dan pengalaman pengguna yang mudah digunakan.',
            ],
            [
                'title' => 'Webtera',
                'type' => 'work',
                'place' => 'Webtera',
                'role' => 'FrontEnd Developer',
                'start_date' => 'Juli 2026',
                'end_date' => 'September 2026',
                'description' => 'Mengembangkan app workspace Webtera dengan fokus pada tampilan antarmuka, komponen interaktif, dan pengalaman pengguna.',
            ],
            [
                'title' => 'Praktik Kerja Lapangan (PLK)',
                'type' => 'plk',
                'place' => 'Industri Mitra SMKN 2 Banjarmasin',
                'role' => 'FrontEnd Developer Intern',
                'start_date' => '2025',
                'end_date' => '2025',
                'description' => 'Mengerjakan antarmuka pengguna, komponen responsif, dan membantu proses integrasi API pada proyek aplikasi web.',
            ],
            [
                'title' => 'Anggota Divisi Teknologi',
                'type' => 'organization',
                'place' => 'Organisasi Sekolah',
                'role' => 'Anggota',
                'start_date' => '2024',
                'end_date' => 'Sekarang',
                'description' => 'Membantu perencanaan dan pelaksanaan kegiatan sekolah yang berhubungan dengan teknologi dan pengembangan web.',
            ],
            [
                'title' => 'Lomba Web Development',
                'type' => 'competition',
                'place' => 'Tingkat Kota/Kabupaten',
                'role' => 'FrontEnd Developer',
                'start_date' => '2025',
                'end_date' => '2025',
                'description' => 'Mengikuti kompetisi pengembangan web dan menyusun antarmuka aplikasi berbasis kebutuhan pengguna.',
            ],
        ];
        foreach ($experiences as $experience) {
            Experience::updateOrCreate(['title' => $experience['title']], $experience);
        }

        // 5. Sertifikat dan Prestasi
        $certificates = [
            [
                'title' => 'Sertifikat Praktik Kerja Lapangan',
                'type' => 'certificate',
                'issuer' => 'Industri Mitra',
                'issued_at' => '2025',
                'image' => 'sertifikat-plk-2025.svg',
                'description' => 'Bukti pelaksanaan Praktik Kerja Lapangan di bidang pengembangan antarmuka web.',
            ],
            [
                'title' => 'Juara Lomba Web Development',
                'type' => 'achievement',
                'issuer' => 'Penyelenggara Lomba',
                'issued_at' => '2025',
                'image' => 'juara-web-development-2025.svg',
                'description' => 'Prestasi dalam kompetisi pengembangan web tingkat kota/kabupaten.',
            ],
            [
                'title' => 'Sertifikat Frontend Web Development',
                'type' => 'certificate',
                'issuer' => 'Platform Pembelajaran Online',
                'issued_at' => '2025',
                'image' => 'sertifikat-frontend-2025.svg',
                'description' => 'Sertifikat penyelesaian kelas pengembangan antarmuka web menggunakan HTML, CSS, JavaScript, dan Tailwind CSS.',
            ],
        ];
        foreach ($certificates as $certificate) {
            Certificate::updateOrCreate(['title' => $certificate['title']], $certificate);
        }

        // 6. Data Skills (Hard skill teknis + soft skill interpersonal)
        $skills = [
            // Hard skill - Frontend
            ['name' => 'Responsive Design', 'category' => 'Frontend', 'percentage' => 90, 'type' => 'hard'],
            ['name' => 'UI Component Development', 'category' => 'Frontend', 'percentage' => 85, 'type' => 'hard'],
            ['name' => 'Frontend Performance', 'category' => 'Frontend', 'percentage' => 75, 'type' => 'hard'],
            // Hard skill - Backend
            ['name' => 'CRUD & Database Operations', 'category' => 'Backend', 'percentage' => 80, 'type' => 'hard'],
            ['name' => 'REST API Integration', 'category' => 'Backend', 'percentage' => 75, 'type' => 'hard'],
            ['name' => 'Authentication & Authorization', 'category' => 'Backend', 'percentage' => 70, 'type' => 'hard'],
            ['name' => 'MySQL', 'category' => 'Backend', 'percentage' => 75, 'type' => 'hard'],
            // Hard skill - UI/UX
            ['name' => 'UI Design', 'category' => 'UI/UX', 'percentage' => 80, 'type' => 'hard'],
            ['name' => 'Wireframing & Prototyping', 'category' => 'UI/UX', 'percentage' => 75, 'type' => 'hard'],
            ['name' => 'UX Research', 'category' => 'UI/UX', 'percentage' => 70, 'type' => 'hard'],
            // Hard skill - Language
            ['name' => 'HTML', 'category' => 'Language', 'percentage' => 90, 'type' => 'hard'],
            ['name' => 'CSS', 'category' => 'Language', 'percentage' => 90, 'type' => 'hard'],
            ['name' => 'JavaScript', 'category' => 'Language', 'percentage' => 80, 'type' => 'hard'],
            ['name' => 'PHP', 'category' => 'Language', 'percentage' => 75, 'type' => 'hard'],
            ['name' => 'SQL', 'category' => 'Language', 'percentage' => 70, 'type' => 'hard'],
            ['name' => 'TypeScript', 'category' => 'Language', 'percentage' => 70, 'type' => 'hard'],
            ['name' => 'Bahasa Inggris', 'category' => 'Language', 'percentage' => 80, 'type' => 'hard'],
            // Hard skill - Tools
            ['name' => 'VS Code', 'category' => 'Tools', 'percentage' => 90, 'type' => 'hard'],
            ['name' => 'Git & GitHub', 'category' => 'Tools', 'percentage' => 80, 'type' => 'hard'],
            ['name' => 'Figma', 'category' => 'Tools', 'percentage' => 75, 'type' => 'hard'],
            ['name' => 'Postman', 'category' => 'Tools', 'percentage' => 70, 'type' => 'hard'],
            ['name' => 'Composer', 'category' => 'Tools', 'percentage' => 70, 'type' => 'hard'],
            // Hard skill - Framework
            ['name' => 'Tailwind CSS', 'category' => 'Framework', 'percentage' => 90, 'type' => 'hard'],
            ['name' => 'Bootstrap', 'category' => 'Framework', 'percentage' => 80, 'type' => 'hard'],
            ['name' => 'Laravel', 'category' => 'Framework', 'percentage' => 75, 'type' => 'hard'],
            ['name' => 'React', 'category' => 'Framework', 'percentage' => 70, 'type' => 'hard'],
            ['name' => 'Inertia.js', 'category' => 'Framework', 'percentage' => 70, 'type' => 'hard'],
            // Soft skill
            ['name' => 'Kerja Sama Tim', 'category' => 'Soft Skill', 'percentage' => 90, 'type' => 'soft'],
            ['name' => 'Kemauan Belajar', 'category' => 'Soft Skill', 'percentage' => 90, 'type' => 'soft'],
            ['name' => 'Komunikasi', 'category' => 'Soft Skill', 'percentage' => 85, 'type' => 'soft'],
            ['name' => 'Problem Solving', 'category' => 'Soft Skill', 'percentage' => 85, 'type' => 'soft'],
            ['name' => 'Kreativitas', 'category' => 'Soft Skill', 'percentage' => 85, 'type' => 'soft'],
            ['name' => 'Disiplin', 'category' => 'Soft Skill', 'percentage' => 85, 'type' => 'soft'],
            ['name' => 'Manajemen Waktu', 'category' => 'Soft Skill', 'percentage' => 80, 'type' => 'soft'],
            ['name' => 'Adaptabilitas', 'category' => 'Soft Skill', 'percentage' => 80, 'type' => 'soft'],
        ];
        $skillNames = collect($skills)->pluck('name')->all();
        Skill::whereNotIn('name', $skillNames)->delete();
        foreach ($skills as $skill) {
            Skill::updateOrCreate(['name' => $skill['name']], $skill);
        }

        // 7. Data Projects
        $projects = [
            [
                'title' => 'Nova LMS',
                'description' => 'Platform manajemen pembelajaran berbasis web dengan antarmuka responsif dan pengalaman pengguna yang mudah digunakan.',
                'problem' => 'Proses belajar mengajar masih tersebar dan sulit dipantau secara terpusat.',
                'goal' => 'Menyediakan platform pembelajaran terpadu dengan tampilan yang mudah digunakan guru dan siswa.',
                'tech_stack' => 'HTML, CSS, JavaScript, Tailwind CSS, Laravel, MySQL',
                'role' => 'FrontEnd Developer',
                'features' => "Antarmuka responsif\nDashboard guru dan siswa\nManajemen kelas dan materi\nManajemen tugas\nIntegrasi API",
                'image' => 'nova-lms.jpeg',
                'github_link' => 'https://github.com/ZEROX-CX/NOVA',
                'demo_link' => null,
                'documentation' => 'Proses dimulai dari analisis kebutuhan, perancangan UI, implementasi antarmuka, lalu pengujian responsivitas dan integrasi dengan API.',
                'detail' => 'Nova LMS adalah proyek kolaboratif yang berfokus pada pengelolaan pembelajaran digital. Saya bertanggung jawab pada bagian frontend, membangun antarmuka responsif, komponen interaktif, serta memastikan pengalaman pengguna tetap nyaman di berbagai perangkat.',
                'user_feedback' => 'Pengguna merasa tampilan lebih rapi, mudah dipahami, dan nyaman digunakan di ponsel.',
            ],
            [
                'title' => 'Web Infografis Sejarah',
                'description' => 'Platform web interaktif yang menyajikan data infografis sejarah secara visual, responsif, dan menarik bagi pengguna.',
                'problem' => 'Materi sejarah terasa membosankan dan sulit dipahami jika hanya berupa teks.',
                'goal' => 'Menyajikan materi sejarah dalam bentuk visual interaktif agar lebih menarik.',
                'tech_stack' => 'HTML, CSS, JavaScript, Tailwind CSS',
                'role' => 'FrontEnd Developer',
                'features' => "Tampilan infografis interaktif\nDesain responsif\nNavigasi materi\nAnimasi ringan",
                'image' => 'infografis.jpeg',
                'github_link' => 'https://github.com/ZEROX-CX/Infografis',
                'demo_link' => null,
                'documentation' => 'Diawali riset konten, pembuatan desain antarmuka, implementasi frontend, kemudian pengujian responsivitas.',
                'detail' => 'Proyek ini berfokus pada penyajian data sejarah secara visual. Saya mengerjakan bagian antarmuka, membangun komponen interaktif, dan memastikan tampilan tetap nyaman di berbagai ukuran layar.',
                'user_feedback' => 'Pengguna menilai tampilan lebih menarik dan materi lebih mudah dipahami.',
            ],
            [
                'title' => 'FinTrack',
                'description' => 'Aplikasi keuangan pribadi (sebelumnya SpendWise) untuk mencatat pemasukan, pengeluaran, anggaran, dan kategori dalam satu dashboard.',
                'problem' => 'Pencatatan keuangan pribadi masih dilakukan manual sehingga sulit melihat arus kas dan mengontrol anggaran bulanan.',
                'goal' => 'Menyediakan aplikasi keuangan pribadi yang memudahkan pencatatan transaksi, pemantauan anggaran, dan visualisasi pengeluaran.',
                'tech_stack' => 'Laravel, Inertia.js, React, TypeScript, Tailwind CSS, MySQL',
                'role' => 'FrontEnd Developer',
                'features' => "Dashboard ringkasan keuangan\nPencatatan pemasukan dan pengeluaran\nKategori transaksi\nAnggaran bulanan per kategori\nGrafik tren dan breakdown pengeluaran\nAutentikasi dan pengaturan akun",
                'image' => 'fintrack.png',
                'github_link' => 'https://github.com/Fraxity/fintrack',
                'demo_link' => null,
                'documentation' => 'Dibangun dengan Laravel dan Inertia.js. Fokus saya pada antarmuka React, komponen form, dashboard, grafik, dan pengalaman pengguna yang responsif.',
                'detail' => 'FinTrack adalah aplikasi keuangan pribadi yang membantu pengguna mencatat pemasukan, pengeluaran, dan anggaran bulanan. Saya mengerjakan antarmuka dashboard, form transaksi, komponen kategori, serta visualisasi data menggunakan React, TypeScript, dan Tailwind CSS, dengan backend Laravel dan Inertia.js.',
                'user_feedback' => null,
            ],
        ];
        foreach ($projects as $project) {
            Project::updateOrCreate(['title' => $project['title']], $project);
        }

        // 8. Testimoni diisi oleh pengunjung melalui form publik.

        // 9. Blog / Artikel
        $posts = [
            [
                'title' => 'Belajar Frontend dari Nol: Langkah Awal yang Saya Lakukan',
                'excerpt' => 'Cerita singkat bagaimana saya memulai belajar frontend, mulai dari HTML dan CSS sampai membuat antarmuka responsif.',
                'content' => "Frontend development adalah bagian yang langsung berinteraksi dengan pengguna. Saya memulai dengan mempelajari HTML untuk struktur halaman, lalu CSS untuk mengatur tampilan dan layout.\n\nSetelah cukup nyaman, saya belajar JavaScript untuk menambahkan interaksi seperti menu mobile, animasi, dan validasi form. Tailwind CSS membantu saya membangun antarmuka lebih cepat karena utility class-nya mudah dipahami.\n\nHal yang paling membantu saya adalah membiasakan diri membuat proyek kecil, membaca dokumentasi, dan mencoba memperbaiki setiap error yang muncul. Dari situ saya mulai memahami cara membuat tampilan yang responsif dan nyaman digunakan.\n\nTips dari saya: mulai dari hal sederhana, konsisten berlatih, dan jangan takut error. Setiap error adalah kesempatan belajar yang paling cepat.",
                'is_published' => true,
                'published_at' => now()->subDays(7),
            ],
            [
                'title' => 'Merancang Database untuk Aplikasi Portofolio',
                'excerpt' => 'Ringkasan proses merancang tabel dan relasi untuk website portofolio yang mudah dikelola.',
                'content' => "Sebelum menulis kode, saya membuat daftar entitas yang dibutuhkan: profil, pendidikan, pengalaman, sertifikat, skill, proyek, testimoni, artikel, dan pesan.\n\nSetiap entitas dipisahkan ke tabelnya sendiri agar data mudah dikelola dan dikembangkan. Relasi antar tabel dibuat sederhana karena konten portofolio umumnya bersifat independen.\n\nSetelah struktur selesai, saya membuat migration dan seeder. Dengan begitu, database bisa dibangun ulang kapan saja hanya dengan satu perintah.\n\nPelajaran pentingnya: desain database yang rapi akan sangat memudahkan pembuatan dashboard admin.",
                'is_published' => true,
                'published_at' => now()->subDays(3),
            ],
            [
                'title' => 'Tips Menyelesaikan Error Coding Saat Deadlock',
                'excerpt' => 'Beberapa kebiasaan yang saya terapkan ketika mentok mengerjakan sebuah bug.',
                'content' => "Saat mentok, hal pertama yang saya lakukan adalah membaca pesan error dengan teliti. Biasanya petunjuknya ada di sana, termasuk file dan baris kode yang bermasalah.\n\nJika masih bingung, saya mencoba menyederhanakan masalah: menonaktifkan sebagian kode, menambahkan log, atau membuat contoh kecil yang bisa direproduksi.\n\nSaya juga terbiasa mencatat solusi yang pernah berhasil agar tidak mengulang proses yang sama. Dokumentasi pribadi ini sangat berguna ketika bug serupa muncul lagi.",
                'is_published' => true,
                'published_at' => now()->subDay(),
            ],
        ];
        $postTitles = collect($posts)->pluck('title')->all();
        Post::whereNotIn('title', $postTitles)->delete();
        foreach ($posts as $post) {
            $post['slug'] = Str::slug($post['title']);
            Post::updateOrCreate(['title' => $post['title']], $post);
        }
    }
}
