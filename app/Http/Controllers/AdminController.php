<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Skill;
use App\Models\Project;

class AdminController extends Controller
{
    // --- MANAJEMEN CRUD SKILLS ---
    public function skillsIndex()
    {
        $skills = Skill::all();
        return view('admin.skills', compact('skills'));
    }

    public function skillsStore(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'category' => 'required'
        ]);

        $skill = new Skill();
        $skill->name = $request->name;
        $skill->category = $request->category;
        $skill->save();

        return back();
    }

    public function skillsUpdate(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'category' => 'required'
        ]);

        $skill = Skill::findOrFail($id);
        $skill->name = $request->name;
        $skill->category = $request->category;
        $skill->save();

        return back();
    }

    public function skillsDelete($id)
    {
        $skill = Skill::findOrFail($id);
        $skill->delete();
        return back();
    }

// --- MANAJEMEN CRUD PROJECTS ---
    public function projectsIndex()
    {
        $projects = Project::all();
        return view('admin.projects', compact('projects'));
    }

    public function projectsStore(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048', // Validasi file gambar maks 2MB
            'github_link' => 'nullable'
        ]);

        $project = new Project();
        $project->title = $request->title;
        $project->description = $request->description;
        $project->github_link = $request->github_link ?? '';

        // PROSES UPLOAD GAMBAR
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            // Membuat nama file unik (contoh: 171654321.png)
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            // Simpan fisik file ke folder: storage/app/public/assets/img
            $image->storeAs('assets/img', $imageName, 'public');
            // Masukkan hanya nama filenya ke database
            $project->image = $imageName;
        } else {
            $project->image = '';
        }

        $project->save();
        return back();
    }

    public function projectsUpdate(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Boleh kosong jika tidak ingin ganti gambar
            'github_link' => 'nullable'
        ]);

        $project = Project::findOrFail($id);
        $project->title = $request->title;
        $project->description = $request->description;
        $project->github_link = $request->github_link ?? '';

        // PROSES UPDATE GAMBAR BARU
        if ($request->hasFile('image')) {
            // 1. Hapus gambar lama dari folder jika ada gambar baru yang masuk
            if ($project->image && \Illuminate\Support\Facades\Storage::disk('public')->exists('assets/img/' . $project->image)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete('assets/img/' . $project->image);
            }

            // 2. Upload gambar baru
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->storeAs('assets/img', $imageName, 'public');
            $project->image = $imageName;
        }

        $project->save();
        return back();
    }

    public function projectsDelete($id)
    {
        $project = Project::findOrFail($id);

        // PROSES HAPUS FILE FISIK GAMBAR DI STORAGE SEBELUM DATA DI DATABASE DIHAPUS
        if ($project->image && \Illuminate\Support\Facades\Storage::disk('public')->exists('assets/img/' . $project->image)) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete('assets/img/' . $project->image);
        }

        $project->delete();
        return back();
    }
}