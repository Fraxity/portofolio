<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Experience extends Model
{
    protected $fillable = [
        'title', 'type', 'place', 'role', 'start_date', 'end_date', 'description', 'image',
    ];

    public function getImageUrlAttribute(): ?string
    {
        if ($this->image) {
            if (Storage::disk('public')->exists('assets/img/' . $this->image)) {
                return asset('storage/assets/img/' . $this->image);
            }
            if (file_exists(public_path('assets/img/' . $this->image))) {
                return asset('assets/img/' . $this->image);
            }
        }

        return null;
    }
}
