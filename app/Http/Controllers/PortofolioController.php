<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use App\Models\Project;
use App\Models\Profile;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Certificate;
use App\Models\Testimonial;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class PortofolioController extends Controller
{
    private function profile(): Profile
    {
        return Profile::first() ?? new Profile([
            'full_name' => 'Apri Mahardika',
            'nickname' => 'Apri',
            'photo' => 'img-diri-2026.jpeg',
            'class' => 'XII',
            'competency' => 'PPLG (Pengembangan Perangkat Lunak & Gim)',
            'tagline' => 'FrontEnd Developer',
            'bio' => 'Siswa SMKN 2 Banjarmasin jurusan PPLG yang berfokus pada FrontEnd Development. Berpengalaman membangun antarmuka website yang responsif, interaktif, dan mudah digunakan menggunakan HTML, CSS, JavaScript, serta Tailwind CSS. Terbiasa mengubah desain menjadi komponen UI yang rapi, menjaga konsistensi tampilan di berbagai ukuran layar, dan terlibat dalam pengembangan beberapa proyek website.',
            'birth_place' => 'Banjarmasin',
            'address' => 'Jl. Yos Sudarso Gg. 2 No. 110',
            'email' => 'apridikam2000@gmail.com',
            'github' => 'https://github.com/Fraxity',
            'linkedin' => 'https://www.linkedin.com/in/apri-mahardika-57828b411/',
        ]);
    }

    public function home()
    {
        $profile = $this->profile();
        $educations = Education::orderBy('sort_order')->get();
        $experiences = Experience::orderBy('id')->get();

        return view('portofolio.index', compact('profile', 'educations', 'experiences'));
    }

    public function skills()
    {
        $categoryOrder = ['Frontend', 'Backend', 'UI/UX', 'Language', 'Tools', 'Framework'];

        $hardSkills = Skill::where('type', 'hard')
            ->get()
            ->sortBy(function ($skill) use ($categoryOrder) {
                $index = array_search($skill->category, $categoryOrder, true);

                return sprintf('%02d-%03d', $index === false ? 99 : $index, 100 - $skill->percentage);
            })
            ->values();

        $softSkills = Skill::where('type', 'soft')->orderByDesc('percentage')->get();

        return view('portofolio.skills', compact('hardSkills', 'softSkills'));
    }

    public function projects(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $tech = trim((string) $request->query('tech', ''));

        $query = Project::query();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%')
                    ->orWhere('tech_stack', 'like', '%' . $search . '%')
                    ->orWhere('role', 'like', '%' . $search . '%');
            });
        }

        if ($tech !== '') {
            $query->where('tech_stack', 'like', '%' . $tech . '%');
        }

        $projects = $query->latest()->get();

        $techOptions = Project::whereNotNull('tech_stack')
            ->pluck('tech_stack')
            ->flatMap(fn ($stack) => explode(',', $stack))
            ->map(fn ($item) => trim($item))
            ->filter()
            ->unique()
            ->sort()
            ->values();

        return view('portofolio.projects', compact('projects', 'techOptions', 'search', 'tech'));
    }

    public function projectShow(Project $project)
    {
        $others = Project::where('id', '!=', $project->id)->latest()->take(3)->get();

        return view('portofolio.project-detail', compact('project', 'others'));
    }

    public function contact()
    {
        $profile = $this->profile();

        return view('portofolio.contact', compact('profile'));
    }

    public function certificates()
    {
        $certificates = Certificate::latest()->get();

        return view('portofolio.certificates', compact('certificates'));
    }

    public function experiences()
    {
        $experiences = Experience::orderBy('id')->get();
        $grouped = $experiences->groupBy('type');

        return view('portofolio.experiences', compact('experiences', 'grouped'));
    }

    public function testimonials()
    {
        $testimonials = Testimonial::latest()->get();
        $grouped = $testimonials->groupBy('type');

        return view('portofolio.testimonials', compact('testimonials', 'grouped'));
    }

    public function storeTestimonial(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'message' => 'required|string|max:1000',
            'rating' => 'required|integer|min:1|max:5',
        ]);

        Testimonial::create([
            'name' => $validated['name'],
            'message' => $validated['message'],
            'rating' => $validated['rating'],
            'type' => 'user',
            'role' => null,
            'is_featured' => false,
        ]);

        return back()->with('success', 'Terima kasih! Testimoni kamu sudah dikirim.');
    }

    public function blog()
    {
        $posts = Post::published()->latest('published_at')->get();

        return view('portofolio.blog', compact('posts'));
    }

    public function blogShow($slug)
    {
        $post = Post::published()->where('slug', $slug)->firstOrFail();
        $others = Post::published()->where('id', '!=', $post->id)->latest('published_at')->take(3)->get();

        return view('portofolio.blog-detail', compact('post', 'others'));
    }

    public function sendMessage(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'message' => 'required|string|max:2000',
        ]);

        $profile = $this->profile();
        $destination = $profile->email ?: config('mail.from.address');

        try {
            Mail::raw(
                "Nama: {$validated['name']}\nEmail: {$validated['email']}\n\nPesan:\n{$validated['message']}",
                function ($message) use ($destination, $validated) {
                    $message->to($destination)
                        ->replyTo($validated['email'], $validated['name'])
                        ->subject('Pesan Kontak dari ' . $validated['name']);
                }
            );
        } catch (\Throwable $exception) {
            return back()->withInput()->with('error', 'Pesan gagal dikirim. Silakan coba lagi.');
        }

        return redirect()->route('contact')->with('success', 'Terima kasih! Pesan kamu sudah dikirim ke email saya.');
    }

    public function downloadCv()
    {
        $profile = $this->profile();

        if ($profile->cv_file && Storage::disk('public')->exists('assets/cv/' . $profile->cv_file)) {
            return response()->download(
                storage_path('app/public/assets/cv/' . $profile->cv_file),
                'CV-' . str_replace(' ', '-', $profile->full_name) . '.' . pathinfo($profile->cv_file, PATHINFO_EXTENSION)
            );
        }

        return redirect()->route('home')->with('info', 'File CV belum diunggah.');
    }
}
