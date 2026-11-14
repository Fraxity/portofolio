<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Profile extends Model
{
    protected $fillable = [
        'full_name', 'nickname', 'photo', 'class', 'competency', 'tagline',
        'bio', 'cv_summary', 'birth_place', 'birth_date', 'address', 'interests', 'career_goal',
        'email', 'phone', 'github', 'instagram', 'linkedin', 'cv_file',
    ];

    protected $casts = [
        'birth_date' => 'date',
    ];

    public function getPhotoUrlAttribute(): string
    {
        if ($this->photo) {
            if (Storage::disk('public')->exists('assets/img/' . $this->photo)) {
                return asset('storage/assets/img/' . $this->photo);
            }
            if (file_exists(public_path('assets/img/' . $this->photo))) {
                return asset('assets/img/' . $this->photo);
            }
        }

        return 'https://ui-avatars.com/api/?name=' . urlencode($this->full_name ?? 'Profile') . '&background=22c55e&color=ffffff&size=400';
    }

    public function getCvUrlAttribute(): ?string
    {
        if ($this->cv_file && Storage::disk('public')->exists('assets/cv/' . $this->cv_file)) {
            return asset('storage/assets/cv/' . $this->cv_file);
        }

        return null;
    }

    public function getPhoneDisplayAttribute(): ?string
    {
        if (! $this->phone) {
            return null;
        }

        $digits = preg_replace('/\D/', '', $this->phone);

        if (str_starts_with($digits, '62') && strlen($digits) >= 11) {
            $local = substr($digits, 2);

            return '+62 ' . substr($local, 0, 3) . '-' . substr($local, 3, 4) . '-' . substr($local, 7);
        }

        return $this->phone;
    }
}
