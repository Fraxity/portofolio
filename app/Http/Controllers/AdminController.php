<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Skill;
use App\Models\Project;
use App\Models\Profile;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Certificate;
use App\Models\Testimonial;
use App\Models\Post;

class AdminController extends Controller
{
    private function uploadFile($file, string $folder): string
    {
        $name = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $file->storeAs($folder, $name, 'public');

        return $name;
    }

    private function deleteFile(string $folder, ?string $name): void
    {
        if ($name && Storage::disk('public')->exists($folder . '/' . $name)) {
            Storage::disk('public')->delete($folder . '/' . $name);
        }
    }

    public function dashboard()
    {
        $stats = [
            'projects' => Project::count(),
            'skills' => Skill::count(),
            'certificates' => Certificate::count(),
            'experiences' => Experience::count(),
            'testimonials' => Testimonial::count(),
            'posts' => Post::count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }

    // --- PROFIL ---
    public function profileEdit()
    {
        $profile = Profile::first() ?? new Profile();

        return view('admin.profile', compact('profile'));
    }

    public function profileUpdate(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:150',
            'nickname' => 'nullable|string|max:100',
            'class' => 'nullable|string|max:50',
            'competency' => 'nullable|string|max:150',
            'tagline' => 'nullable|string|max:200',
            'bio' => 'nullable|string',
            'cv_summary' => 'nullable|string',
            'birth_place' => 'nullable|string|max:100',
            'birth_date' => 'nullable|date',
            'address' => 'nullable|string|max:255',
            'interests' => 'nullable|string',
            'career_goal' => 'nullable|string',
            'email' => 'nullable|email|max:150',
            'phone' => 'nullable|string|max:30',
            'github' => 'nullable|string|max:255',
            'instagram' => 'nullable|string|max:255',
            'linkedin' => 'nullable|string|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
            'cv_file' => 'nullable|file|mimes:pdf,doc,docx|max:8192',
        ]);

        $profile = Profile::first() ?? new Profile();

        if ($request->hasFile('photo')) {
            $this->deleteFile('assets/img', $profile->photo);
            $validated['photo'] = $this->uploadFile($request->file('photo'), 'assets/img');
        }

        if ($request->hasFile('cv_file')) {
            $this->deleteFile('assets/cv', $profile->cv_file);
            $validated['cv_file'] = $this->uploadFile($request->file('cv_file'), 'assets/cv');
        }

        $profile->fill($validated)->save();

        return back()->with('success', 'Informasi profil berhasil disimpan.');
    }

    // --- MANAJEMEN CRUD SKILLS ---
    public function skillsIndex()
    {
        $skills = Skill::orderBy('type')->orderByDesc('percentage')->get();

        return view('admin.skills', compact('skills'));
    }

    public function skillsStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'category' => 'required|string|max:50',
            'percentage' => 'required|integer|min:0|max:100',
            'type' => 'required|in:hard,soft',
        ]);

        Skill::create($validated);

        return back()->with('success', 'Skill berhasil ditambahkan.');
    }

    public function skillsUpdate(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'category' => 'required|string|max:50',
            'percentage' => 'required|integer|min:0|max:100',
            'type' => 'required|in:hard,soft',
        ]);

        Skill::findOrFail($id)->update($validated);

        return back()->with('success', 'Skill berhasil diperbarui.');
    }

    public function skillsDelete($id)
    {
        Skill::findOrFail($id)->delete();

        return back()->with('success', 'Skill berhasil dihapus.');
    }

    // --- MANAJEMEN CRUD PROJECTS ---
    public function projectsIndex()
    {
        $projects = Project::latest()->get();

        return view('admin.projects', compact('projects'));
    }

    public function projectsEdit($id)
    {
        $project = Project::findOrFail($id);

        return view('admin.project-edit', compact('project'));
    }

    public function projectsStore(Request $request)
    {
        $validated = $this->validateProject($request, true);

        if ($request->hasFile('image')) {
            $validated['image'] = $this->uploadFile($request->file('image'), 'assets/img');
        }

        Project::create($validated);

        return back()->with('success', 'Proyek berhasil ditambahkan.');
    }

    public function projectsUpdate(Request $request, $id)
    {
        $project = Project::findOrFail($id);
        $validated = $this->validateProject($request, false);

        if ($request->hasFile('image')) {
            $this->deleteFile('assets/img', $project->image);
            $validated['image'] = $this->uploadFile($request->file('image'), 'assets/img');
        }

        $project->update($validated);

        return back()->with('success', 'Proyek berhasil diperbarui.');
    }

    public function projectsDelete($id)
    {
        $project = Project::findOrFail($id);
        $this->deleteFile('assets/img', $project->image);
        $project->delete();

        return back()->with('success', 'Proyek berhasil dihapus.');
    }

    private function validateProject(Request $request, bool $imageRequired): array
    {
        $rules = [
            'title' => 'required|string|max:150',
            'description' => 'required|string',
            'problem' => 'nullable|string',
            'goal' => 'nullable|string',
            'tech_stack' => 'nullable|string|max:255',
            'role' => 'nullable|string|max:150',
            'features' => 'nullable|string',
            'github_link' => 'nullable|string|max:255',
            'demo_link' => 'nullable|string|max:255',
            'documentation' => 'nullable|string',
            'detail' => 'nullable|string',
            'user_feedback' => 'nullable|string',
            'image' => ($imageRequired ? 'required' : 'nullable') . '|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
        ];

        return $request->validate($rules);
    }

    // --- MANAJEMEN SERTIFIKAT & PRESTASI ---
    public function certificatesIndex()
    {
        $certificates = Certificate::latest()->get();

        return view('admin.certificates', compact('certificates'));
    }

    public function certificatesStore(Request $request)
    {
        $validated = $this->validateCertificate($request, true);

        if ($request->hasFile('image')) {
            $validated['image'] = $this->uploadFile($request->file('image'), 'assets/img');
        }

        Certificate::create($validated);

        return back()->with('success', 'Sertifikat/prestasi berhasil ditambahkan.');
    }

    public function certificatesUpdate(Request $request, $id)
    {
        $certificate = Certificate::findOrFail($id);
        $validated = $this->validateCertificate($request, false);

        if ($request->hasFile('image')) {
            $this->deleteFile('assets/img', $certificate->image);
            $validated['image'] = $this->uploadFile($request->file('image'), 'assets/img');
        }

        $certificate->update($validated);

        return back()->with('success', 'Sertifikat/prestasi berhasil diperbarui.');
    }

    public function certificatesDelete($id)
    {
        $certificate = Certificate::findOrFail($id);
        $this->deleteFile('assets/img', $certificate->image);
        $certificate->delete();

        return back()->with('success', 'Sertifikat/prestasi berhasil dihapus.');
    }

    private function validateCertificate(Request $request, bool $imageRequired): array
    {
        return $request->validate([
            'title' => 'required|string|max:150',
            'type' => 'required|in:certificate,achievement',
            'issuer' => 'nullable|string|max:150',
            'issued_at' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'image' => ($imageRequired ? 'required' : 'nullable') . '|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
        ]);
    }

    // --- MANAJEMEN PENGALAMAN ---
    public function experiencesIndex()
    {
        $experiences = Experience::latest()->get();

        return view('admin.experiences', compact('experiences'));
    }

    public function experiencesStore(Request $request)
    {
        $validated = $this->validateExperience($request);

        if ($request->hasFile('image')) {
            $validated['image'] = $this->uploadFile($request->file('image'), 'assets/img');
        }

        Experience::create($validated);

        return back()->with('success', 'Pengalaman berhasil ditambahkan.');
    }

    public function experiencesUpdate(Request $request, $id)
    {
        $experience = Experience::findOrFail($id);
        $validated = $this->validateExperience($request);

        if ($request->hasFile('image')) {
            $this->deleteFile('assets/img', $experience->image);
            $validated['image'] = $this->uploadFile($request->file('image'), 'assets/img');
        }

        $experience->update($validated);

        return back()->with('success', 'Pengalaman berhasil diperbarui.');
    }

    public function experiencesDelete($id)
    {
        $experience = Experience::findOrFail($id);
        $this->deleteFile('assets/img', $experience->image);
        $experience->delete();

        return back()->with('success', 'Pengalaman berhasil dihapus.');
    }

    private function validateExperience(Request $request): array
    {
        return $request->validate([
            'title' => 'required|string|max:150',
            'type' => 'required|in:work,plk,organization,competition',
            'place' => 'nullable|string|max:150',
            'role' => 'nullable|string|max:150',
            'start_date' => 'nullable|string|max:50',
            'end_date' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
        ]);
    }

    // --- MANAJEMEN TESTIMONI ---
    public function testimonialsIndex()
    {
        $testimonials = Testimonial::latest()->get();

        return view('admin.testimonials', compact('testimonials'));
    }

    public function testimonialsStore(Request $request)
    {
        $validated = $this->validateTestimonial($request);
        $validated['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('photo')) {
            $validated['photo'] = $this->uploadFile($request->file('photo'), 'assets/img');
        }

        Testimonial::create($validated);

        return back()->with('success', 'Testimoni berhasil ditambahkan.');
    }

    public function testimonialsUpdate(Request $request, $id)
    {
        $testimonial = Testimonial::findOrFail($id);
        $validated = $this->validateTestimonial($request);
        $validated['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('photo')) {
            $this->deleteFile('assets/img', $testimonial->photo);
            $validated['photo'] = $this->uploadFile($request->file('photo'), 'assets/img');
        }

        $testimonial->update($validated);

        return back()->with('success', 'Testimoni berhasil diperbarui.');
    }

    public function testimonialsDelete($id)
    {
        $testimonial = Testimonial::findOrFail($id);
        $this->deleteFile('assets/img', $testimonial->photo);
        $testimonial->delete();

        return back()->with('success', 'Testimoni berhasil dihapus.');
    }

    private function validateTestimonial(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:150',
            'role' => 'nullable|string|max:150',
            'type' => 'required|in:teacher,friend,user,plk',
            'message' => 'required|string',
            'rating' => 'nullable|integer|min:1|max:5',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
        ]);
    }

    // --- MANAJEMEN BLOG / ARTIKEL ---
    public function postsIndex()
    {
        $posts = Post::latest()->get();

        return view('admin.posts', compact('posts'));
    }

    public function postsEdit($id)
    {
        $post = Post::findOrFail($id);

        return view('admin.post-edit', compact('post'));
    }

    public function postsStore(Request $request)
    {
        $validated = $this->validatePost($request);
        $validated['slug'] = Post::uniqueSlug($validated['title']);
        $validated['is_published'] = $request->boolean('is_published');
        $validated['published_at'] = $validated['published_at'] ?: now();

        if ($request->hasFile('image')) {
            $validated['image'] = $this->uploadFile($request->file('image'), 'assets/img');
        }

        Post::create($validated);

        return back()->with('success', 'Artikel berhasil ditambahkan.');
    }

    public function postsUpdate(Request $request, $id)
    {
        $post = Post::findOrFail($id);
        $validated = $this->validatePost($request);
        $validated['slug'] = Post::uniqueSlug($validated['title'], $post->id);
        $validated['is_published'] = $request->boolean('is_published');
        $validated['published_at'] = $validated['published_at'] ?: $post->published_at ?: now();

        if ($request->hasFile('image')) {
            $this->deleteFile('assets/img', $post->image);
            $validated['image'] = $this->uploadFile($request->file('image'), 'assets/img');
        }

        $post->update($validated);

        return back()->with('success', 'Artikel berhasil diperbarui.');
    }

    public function postsDelete($id)
    {
        $post = Post::findOrFail($id);
        $this->deleteFile('assets/img', $post->image);
        $post->delete();

        return back()->with('success', 'Artikel berhasil dihapus.');
    }

    private function validatePost(Request $request): array
    {
        return $request->validate([
            'title' => 'required|string|max:200',
            'excerpt' => 'nullable|string|max:300',
            'content' => 'required|string',
            'published_at' => 'nullable|date',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
        ]);
    }
}
