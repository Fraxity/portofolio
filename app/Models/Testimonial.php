<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Testimonial extends Model
{
    protected $fillable = [
        'name', 'role', 'type', 'message', 'photo', 'rating', 'is_featured',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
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

        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=22c55e&color=ffffff&size=200';
    }

    public function getTypeLabelAttribute(): string
    {
        return [
            'teacher' => 'Guru Pembimbing',
            'friend' => 'Teman',
            'user' => 'Pengguna',
            'plk' => 'Tempat PLK',
        ][$this->type] ?? $this->type;
    }
}
