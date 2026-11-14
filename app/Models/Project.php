<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Project extends Model
{
    protected $fillable = [
        'title', 'description', 'image', 'github_link', 'demo_link',
        'problem', 'goal', 'tech_stack', 'role', 'features',
        'documentation', 'detail', 'user_feedback',
    ];

    public function getImageUrlAttribute(): string
    {
        if ($this->image) {
            if (Storage::disk('public')->exists('assets/img/' . $this->image)) {
                return asset('storage/assets/img/' . $this->image);
            }
            if (file_exists(public_path('assets/img/' . $this->image))) {
                return asset('assets/img/' . $this->image);
            }
        }

        return 'https://via.placeholder.com/800x450/1e293b/ffffff?text=Image+Coming+Soon';
    }

    public function getFeaturesListAttribute(): array
    {
        if (! $this->features) {
            return [];
        }

        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $this->features))));
    }
}