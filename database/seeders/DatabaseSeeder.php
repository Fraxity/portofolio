<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Skill;
use App\Models\Project;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Login Admin
        User::create([
            'name' => 'aprid', 
            'email' => 'admin@portofolio.local',
            'password' => Hash::make('12345678'),
        ]);

        // 2. Data Skills Lengkap (Web Dev, Game Dev, & 3D Modeling)
        // Kategori: Language
        Skill::create(['name' => 'HTML', 'category' => 'Language']);
        Skill::create(['name' => 'CSS', 'category' => 'Language']);
        Skill::create(['name' => 'PHP', 'category' => 'Language']);
        Skill::create(['name' => 'SQL', 'category' => 'Language']);

        // Kategori: Framework
        Skill::create(['name' => 'Tailwind CSS', 'category' => 'Framework']);
        Skill::create(['name' => 'Bootstrap', 'category' => 'Framework']);
        Skill::create(['name' => 'Laravel', 'category' => 'Framework']);

        // Kategori: Tools/Software
        Skill::create(['name' => 'VS Code', 'category' => 'Tools/Software']);
        Skill::create(['name' => 'GitHub', 'category' => 'Tools/Software']);
        Skill::create(['name' => 'Blender (3D Modeling)', 'category' => 'Tools/Software']);
        Skill::create(['name' => 'Roblox Studio', 'category' => 'Tools/Software']);


        Project::create([
            'title' => 'Nova LMS',
            'description' => 'Platform manajemen pembelajaran berbasis web yang dirancang kolaboratif untuk kebutuhan edukasi modern.',
            'image' => 'nova-lms.png',
            'github_link' => 'https://github.com/ZEROX-CX/NOVA',
        ]);

        Project::create([
            'title' => 'Web Infografis Sejarah',
            'description' => 'Platform web interaktif yang menyajikan data infografis sejarah secara visual, responsif, dan menarik bagi pengguna.',
            'image' => 'infografis.png',
            'github_link' => 'https://github.com/ZEROX-CX/Infografis',
        ]);

    }
}